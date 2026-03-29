<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Str;
use Carbon\Carbon;

class RegisterController extends Controller
{
    /**
     * Show the registration form.
     */
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    /**
     * Handle a registration request.
     */
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'department_id' => 'required|exists:departments,id',
            'password' => ['required', 'confirmed', Password::min(8)],
            'terms' => 'required|accepted',
        ]);

        // Verify the department is academic (not neutral)
        $department = \App\Models\Department::findOrFail($request->department_id);
        if ($department->department_type !== 'academic') {
            return back()->withErrors(['department_id' => 'Invalid department selected.'])->withInput();
        }

        // Parse full name into parts (Last Name, First Name, Middle Name)
        $nameParts = explode(' ', trim($request->name));
        $firstName = '';
        $lastName = '';
        $middleName = '';
        
        if (count($nameParts) >= 3) {
            $firstName = $nameParts[0];
            $lastName = end($nameParts);
            $middleName = implode(' ', array_slice($nameParts, 1, -1));
        } elseif (count($nameParts) == 2) {
            $firstName = $nameParts[0];
            $lastName = $nameParts[1];
        } else {
            $firstName = $nameParts[0];
        }

        // Generate verification token
        $verificationToken = Str::random(64);
        
        // Check if it's a Gmail address
        $isGmail = str_ends_with(strtolower($request->email), '@gmail.com');

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'department_id' => $request->department_id,
            'password' => Hash::make($request->password),
            'first_name' => $firstName,
            'last_name' => $lastName,
            'middle_name' => $middleName,
            'email_verification_token' => $verificationToken,
            'email_verification_expires_at' => Carbon::now()->addMinutes(60),
        ]);

        // For Gmail addresses, use Google OAuth verification
        // For other emails, send verification email
        if (!$isGmail) {
            try {
                EmailVerificationController::sendVerificationEmail($user, $verificationToken);
                Log::info('Verification email sent to new user: ' . $user->email);
            } catch (\Exception $e) {
                Log::error('Failed to send verification email during registration: ' . $e->getMessage());
            }
        }

        // Redirect to verification notice page
        return redirect()->route('verification.notice')
            ->with('verification_email', $user->email)
            ->with('is_gmail', $isGmail)
            ->with('status', $isGmail 
                ? 'Registration successful! Please verify with Google to complete your account setup.'
                : 'Registration successful! Please check your email to verify your account.');
    }
}

