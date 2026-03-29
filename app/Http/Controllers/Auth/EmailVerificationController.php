<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Carbon\Carbon;

class EmailVerificationController extends Controller
{
    /**
     * Show the email verification notice page.
     */
    public function showNotice(Request $request)
    {
        // If user is already verified, redirect to dashboard
        if (Auth::check() && Auth::user()->hasVerifiedEmail()) {
            return redirect()->route('dashboard');
        }

        return view('auth.verify-email-notice', [
            'email' => session('verification_email')
        ]);
    }

    /**
     * Verify the email using the token from the verification link.
     */
    public function verify(Request $request, $token)
    {
        $user = User::where('email_verification_token', $token)->first();

        if (!$user) {
            return redirect()->route('login')->withErrors([
                'email' => 'Invalid verification link. Please try registering again.'
            ]);
        }

        // Check if token has expired (60 minutes)
        if ($user->email_verification_expires_at && Carbon::now()->isAfter($user->email_verification_expires_at)) {
            return redirect()->route('verification.notice')
                ->with('verification_email', $user->email)
                ->withErrors(['email' => 'Verification link has expired. Please request a new one.']);
        }

        // Mark email as verified
        $user->email_verified_at = now();
        $user->email_verification_token = null;
        $user->email_verification_expires_at = null;
        $user->save();

        Log::info('User email verified: ' . $user->email);

        return redirect()->route('login')->with('status', 'Your email has been verified! You can now log in.');
    }

    /**
     * Resend the email verification link.
     */
    public function resend(Request $request)
    {
        $request->validate([
            'email' => 'required|email'
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors(['email' => 'No account found with this email address.']);
        }

        if ($user->hasVerifiedEmail()) {
            return redirect()->route('login')->with('status', 'Email is already verified. Please log in.');
        }

        // Generate new verification token
        $token = Str::random(64);
        $user->email_verification_token = $token;
        $user->email_verification_expires_at = Carbon::now()->addMinutes(60);
        $user->save();

        // Send verification email
        $this->sendVerificationEmail($user, $token);

        return back()->with('status', 'A new verification link has been sent to your email address.');
    }

    /**
     * Send verification email to the user.
     */
    public static function sendVerificationEmail(User $user, $token)
    {
        try {
            $verifyUrl = url('/email/verify/' . $token);
            
            Mail::send('emails.email-verification', [
                'verifyUrl' => $verifyUrl,
                'userName' => $user->name
            ], function ($message) use ($user) {
                $message->to($user->email)
                        ->subject('Verify Your Email - E-Request');
            });

            Log::info('Verification email sent to: ' . $user->email);
        } catch (\Exception $e) {
            Log::error('Failed to send verification email: ' . $e->getMessage());
            throw $e;
        }
    }
}
