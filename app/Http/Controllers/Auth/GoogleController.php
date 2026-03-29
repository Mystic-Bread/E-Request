<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Laravel\Socialite\Facades\Socialite;

class GoogleController extends Controller
{
    /**
     * Redirect to Google OAuth.
     */
    public function redirectToGoogle()
    {
        // Check if Google OAuth credentials are configured
        $clientId = config('services.google.client_id');
        $clientSecret = config('services.google.client_secret');
        
        if (empty($clientId) || empty($clientSecret)) {
            return redirect('/login')->with('error', 'Google Sign-In is not configured. Please contact the administrator.');
        }
        
        try {
            return Socialite::driver('google')
                ->redirect();
        } catch (\Exception $e) {
            Log::error('Google redirect error: ' . $e->getMessage());
            return redirect('/login')->with('error', 'Unable to connect to Google. Please try again later.');
        }
    }

    /**
     * Redirect to Google OAuth for email verification (Gmail accounts).
     */
    public function redirectToGoogleVerify()
    {
        // Check if Google OAuth credentials are configured
        $clientId = config('services.google.client_id');
        $clientSecret = config('services.google.client_secret');
        
        if (empty($clientId) || empty($clientSecret)) {
            return redirect()->route('verification.notice')->with('error', 'Google verification is not configured. Please contact the administrator.');
        }
        
        try {
            // Set session flag to indicate this is a verification flow
            session(['google_verification_flow' => true]);
            
            return Socialite::driver('google')
                ->redirect();
        } catch (\Exception $e) {
            Log::error('Google verify redirect error: ' . $e->getMessage());
            return redirect()->route('verification.notice')->with('error', 'Unable to connect to Google. Please try again later.');
        }
    }

    /**
     * Handle Google OAuth callback.
     */
    public function handleGoogleCallback()
    {
        try {
            // Get Google user data
            $googleUser = Socialite::driver('google')->user();
            
            Log::info('Google user data received', [
                'email' => $googleUser->getEmail(),
                'name' => $googleUser->getName(),
                'id' => $googleUser->getId()
            ]);
            
            // Check if user already exists
            $user = User::where('email', $googleUser->getEmail())->first();
            
            if ($user) {
                // Update google_id if not set
                if (!$user->google_id) {
                    $user->google_id = $googleUser->getId();
                }
                
                // Auto-verify email since Google has verified it
                if (!$user->email_verified_at) {
                    $user->email_verified_at = now();
                    $user->email_verification_token = null;
                    $user->email_verification_expires_at = null;
                }
                
                $user->save();
                Auth::login($user);
            } else {
                // Create new user with Google account (already verified by Google)
                $user = User::create([
                    'name' => $googleUser->getName(),
                    'email' => $googleUser->getEmail(),
                    'password' => bcrypt(uniqid()), // Random password since they'll use Google
                    'google_id' => $googleUser->getId(),
                    'email_verified_at' => now(), // Auto-verify since Google verified the email
                    // Note: User may need to complete profile (department, etc.) after login
                ]);
                
                Auth::login($user);
            }
            
            return redirect('/dashboard');
            
        } catch (\Exception $e) {
            // Log the error for debugging
            Log::error('Google OAuth Error: ' . $e->getMessage());
            
            $errorMessage = 'Something went wrong with Google authentication.';
            
            // Provide more specific error messages
            if (str_contains($e->getMessage(), 'client_id')) {
                $errorMessage = 'Google OAuth credentials are not configured properly. Please contact the administrator.';
            } elseif (str_contains($e->getMessage(), 'redirect_uri')) {
                $errorMessage = 'Invalid redirect URI configured for Google OAuth.';
            }
            
            return redirect('/login')->with('error', $errorMessage);
        }
    }
}
