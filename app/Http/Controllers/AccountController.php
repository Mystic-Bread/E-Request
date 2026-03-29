<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Models\User;

class AccountController extends Controller
{
    /**
     * Show the Account page.
     */
    public function index()
    {
        return view('account');
    }

    /**
     * Update the user's account information.
     */
    public function update(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'student_number' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:500',
            'phone' => 'nullable|string|max:20',
            'course' => 'nullable|string|max:255',
            'department_id' => 'nullable|exists:departments,id',
            'profile_picture' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'current_password' => 'nullable|string',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        // Update basic information
        $user->name = $request->name;
        $user->email = $request->email;
        $user->student_number = $request->student_number;
        $user->address = $request->address;
        $user->phone = $request->phone;
        $user->course = $request->course;
        $user->department_id = $request->department_id;

        // Handle profile picture upload
        if ($request->hasFile('profile_picture')) {
            // Delete old profile picture if exists
            if ($user->profile_picture) {
                Storage::disk('public')->delete($user->profile_picture);
            }

            // Store new profile picture
            $path = $request->file('profile_picture')->store('profile_pictures', 'public');
            $user->profile_picture = $path;
        }

        // Handle password change
        if ($request->filled('password')) {
            // If user has a google_id (registered via Google) and no current password provided, allow setting password
            if ($user->google_id && !$request->filled('current_password')) {
                // Google user setting password for the first time
                $user->password = Hash::make($request->password);
            } 
            // If current password is provided, verify it first
            elseif ($request->filled('current_password')) {
                if (!Hash::check($request->current_password, $user->password)) {
                    return back()->withErrors(['current_password' => 'The current password is incorrect.']);
                }
                $user->password = Hash::make($request->password);
            }
        }

        $user->save();

        return back()->with('success', 'Account updated successfully!');
    }
}
