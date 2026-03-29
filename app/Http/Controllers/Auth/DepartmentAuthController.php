<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\DepartmentAccount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class DepartmentAuthController extends Controller
{
    /**
     * Show the department login form.
     */
    public function showLoginForm()
    {
        try {
            // Ensure session is properly started
            if (!session()->isStarted()) {
                session()->start();
            }
            
            // Debug: Log authentication status
            Log::info('Department login form requested');
            Log::info('Department guard check: ' . (Auth::guard('department')->check() ? 'true' : 'false'));
            Log::info('Admin guard check: ' . (Auth::guard('registrar_admin')->check() ? 'true' : 'false'));
            Log::info('Web guard check: ' . (Auth::guard('web')->check() ? 'true' : 'false'));
            
            // Only redirect if THIS guard (department) is already authenticated
            // Allow other guards to be authenticated - they can coexist
            if (Auth::guard('department')->check()) {
                Log::info('Department user already authenticated, redirecting to department dashboard');
                return redirect()->route('department.dashboard');
            }
            
            Log::info('Showing department login form');
            return view('auth.department-login');
        } catch (\Exception $e) {
            Log::error('Error displaying department login form: ' . $e->getMessage());
            
            // Try to start a fresh session
            try {
                session()->flush();
                session()->start();
            } catch (\Exception $sessionError) {
                Log::error('Session recovery failed: ' . $sessionError->getMessage());
            }
            
            return view('auth.department-login');
        }
    }

    /**
     * Handle department login.
     */
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $credentials = [
            'email' => $request->username, // Use email field for authentication
            'password' => $request->password,
        ];

        try {
            if (Auth::guard('department')->attempt($credentials, $request->boolean('remember'))) {
                // Safely regenerate session to prevent stale session issues
                try {
                    $request->session()->regenerate();
                } catch (\Exception $e) {
                    // If session regeneration fails, start a new session
                    Log::warning('Session regeneration failed for department login, starting new session: ' . $e->getMessage());
                    $request->session()->start();
                    $request->session()->regenerate();
                }

                // Update last login time
                /** @var \App\Models\DepartmentAccount $account */
                $account = Auth::guard('department')->user();
                $account->update(['last_login_at' => now()]);

                // Clear any intended URL and redirect directly to department dashboard
                $request->session()->forget('url.intended');
                return redirect()->route('department.dashboard');
            }

            throw ValidationException::withMessages([
                'username' => ['The provided credentials do not match our records.'],
            ]);
        } catch (\Exception $e) {
            Log::error('Department login error: ' . $e->getMessage());
            
            // If there's a session error, try to clear and start fresh
            try {
                $request->session()->flush();
                $request->session()->start();
            } catch (\Exception $sessionError) {
                Log::error('Session flush failed: ' . $sessionError->getMessage());
            }
            
            throw ValidationException::withMessages([
                'username' => ['Login failed. Please try again.'],
            ]);
        }
    }

    /**
     * Handle department logout.
     */
    public function logout(Request $request)
    {
        try {
            Auth::guard('department')->logout();

            // Only regenerate CSRF token if no other users are authenticated
            // This prevents session conflicts when multiple users are logged in
            if (!Auth::guard('registrar_admin')->check() && !Auth::guard('web')->check()) {
                $request->session()->regenerateToken();
            }
            
            Log::info('Department user logged out successfully');
        } catch (\Exception $e) {
            Log::error('Department logout error: ' . $e->getMessage());
            // Force logout even if there's an error
            Auth::guard('department')->logout();
        }

        return redirect()->route('department.login');
    }
}
