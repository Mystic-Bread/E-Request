<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    /**
     * Show the login form.
     */
    public function showLoginForm()
    {
        // Debug: Log authentication status
        Log::info('Student login form requested');
        Log::info('Admin guard check: ' . (Auth::guard('registrar_admin')->check() ? 'true' : 'false'));
        Log::info('Department guard check: ' . (Auth::guard('department')->check() ? 'true' : 'false'));
        Log::info('Web guard check: ' . (Auth::guard('web')->check() ? 'true' : 'false'));
        Log::info('Session ID: ' . session()->getId());
        
        // Redirect if student is already authenticated
        if (Auth::guard('web')->check()) {
            Log::info('Student user detected, redirecting to student dashboard');
            return redirect()->route('dashboard');
        }
        
        Log::info('Showing student login form');
        // Show the main login page (for students)
        return view('auth.login');
    }

    /**
     * Handle a login request.
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string|min:8',
        ]);

        $credentials = $request->only('email', 'password');
        $remember = $request->boolean('remember');

        // First check if user exists and credentials are valid
        if (Auth::attempt($credentials, $remember)) {
            $user = Auth::user();
            
            // Check if email is verified
            if (!$user->hasVerifiedEmail()) {
                Auth::logout();
                $request->session()->invalidate();
                
                return redirect()->route('verification.notice')
                    ->with('verification_email', $user->email)
                    ->withErrors(['email' => 'Please verify your email address before logging in.']);
            }
            
            $request->session()->regenerate();
            
            Log::info('User logged in successfully: ' . Auth::id());
            Log::info('Redirecting to dashboard');
            
            return redirect()->intended('/dashboard');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    /**
     * Handle a logout request.
     */
    public function logout(Request $request)
    {
        Log::info('Logout request received');
        Log::info('User ID before logout: ' . (Auth::id() ?? 'null'));
        Log::info('Session ID: ' . $request->session()->getId());
        Log::info('CSRF Token: ' . $request->input('_token'));
        
        try {
            Auth::logout();
            
            // Only regenerate CSRF token if no other users are authenticated
            // This prevents session conflicts when multiple users are logged in
            if (!Auth::guard('registrar_admin')->check() && !Auth::guard('department')->check()) {
                $request->session()->regenerateToken();
            }
        } catch (\Exception $e) {
            Log::error('Student logout error: ' . $e->getMessage());
            // Force logout even if there's an error
            Auth::logout();
        }
        
        Log::info('User logged out successfully');
        
        return redirect('/');
    }

    /**
     * Show the forgot password form.
     */
    public function showForgotPasswordForm()
    {
        return view('auth.forgot-password');
    }

    /**
     * Check if an account is connected to Google.
     * Returns JSON with account type information.
     */
    public function checkAccountType(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return response()->json([
                'exists' => false,
                'message' => 'No account found with this email address.'
            ]);
        }

        $hasGoogleId = !empty($user->google_id);

        return response()->json([
            'exists' => true,
            'has_google_id' => $hasGoogleId,
            'email' => $user->email,
            'message' => $hasGoogleId 
                ? 'This account is connected to Google. Reset link will be sent to your registered email.'
                : 'This account is not connected to Google. Please enter a Gmail address to receive the reset link.'
        ]);
    }

    /**
     * Handle a forgot password request.
     * Always sends reset link to the registered email address.
     */
    public function sendResetLink(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors(['email' => 'No account found with this email address.']);
        }

        // Always send reset link to the registered email
        $status = Password::sendResetLink(
            $request->only('email')
        );

        return $status === Password::RESET_LINK_SENT
            ? back()->with(['status' => 'Password reset link has been sent to ' . $user->email])
            : back()->withErrors(['email' => __($status)]);
    }

    /**
     * Show the reset password form.
     */
    public function showResetPasswordForm(Request $request)
    {
        return view('auth.reset-password', ['request' => $request]);
    }

    /**
     * Handle a reset password request.
     */
    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:8|confirmed',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                $user->forceFill([
                    'password' => Hash::make($password)
                ])->setRememberToken(Str::random(60));

                $user->save();

                event(new PasswordReset($user));
            }
        );

        return $status === Password::PASSWORD_RESET
            ? redirect()->route('login')->with('status', __($status))
            : back()->withErrors(['email' => [__($status)]]);
    }
}
