<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RegistrarAdmin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class RegistrarAuthController extends Controller
{
    public function showLoginForm()
    {
        // Only redirect if THIS guard (registrar_admin) is already authenticated
        // Allow other guards to be authenticated - they can coexist
        if (Auth::guard('registrar_admin')->check()) {
            return redirect()->route('admin.dashboard');
        }
        
        return view('admin.auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $admin = RegistrarAdmin::where('email', $request->email)
            ->where('is_active', true)
            ->first();

        if ($admin && Hash::check($request->password, $admin->password)) {
            Auth::guard('registrar_admin')->login($admin, $request->boolean('remember'));
            
            $request->session()->regenerate();
            
            // Clear any intended URL and redirect directly to admin dashboard
            $request->session()->forget('url.intended');
            return redirect()->route('admin.dashboard');
        }

        throw ValidationException::withMessages([
            'email' => 'The provided credentials do not match our records.',
        ]);
    }

    public function logout(Request $request)
    {
        try {
            Auth::guard('registrar_admin')->logout();
            
            // Only regenerate CSRF token if no other users are authenticated
            // This prevents session conflicts when multiple users are logged in
            if (!Auth::guard('department')->check() && !Auth::guard('web')->check()) {
                $request->session()->regenerateToken();
            }
        } catch (\Exception $e) {
            Log::error('Admin logout error: ' . $e->getMessage());
            // Force logout even if there's an error
            Auth::guard('registrar_admin')->logout();
        }
        
        return redirect()->route('admin.login');
    }
}