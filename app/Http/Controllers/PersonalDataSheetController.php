<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use App\Services\NotificationService;

class PersonalDataSheetController extends Controller
{
    /**
     * Show the Personal Data Sheet form.
     */
    public function index()
    {
        return view('personal-data-sheet');
    }

    /**
     * Store the Personal Data Sheet data.
     */
    public function store(Request $request)
    {
        // Debug: Log the request data
        Log::info('Personal Data Sheet Request Data:', $request->all());
        
        // Simplified validation for now
        $request->validate([
            'last_name' => 'required|string|max:255',
            'first_name' => 'required|string|max:255',
            'student_number' => 'required|string|max:255',
            'email' => 'required|email',
            'home_address' => 'required|string|max:1000',
            'course' => 'required|string|max:255',
        ]);

        try {
            // Save the data to the user's profile
            $user = Auth::user();
            
            // Update basic fields first
            $user->update([
                'student_number' => $request->student_number,
                'address' => $request->home_address,
                'phone' => $request->phone,
                'course' => $request->course,
                'school_year' => $request->school_year,
                'semester' => $request->semester,
                // Accept either legacy student_type or new enrollment_status from the form
                'student_type' => $request->input('enrollment_status', $request->student_type),
                'last_name' => $request->last_name,
                'first_name' => $request->first_name,
                'middle_name' => $request->middle_name,
                'date_of_birth' => $request->date_of_birth,
                'place_of_birth' => $request->place_of_birth,
                'sex' => $request->sex,
                'age' => $request->age,
                'civil_status' => $request->civil_status,
                'city_address' => $request->city_address,
                'parent_spouse' => $request->parent_spouse,
                'parent_spouse_address' => $request->parent_spouse_address,
                'emergency_contact' => $request->emergency_contact,
                'emergency_telephone' => $request->emergency_telephone,
                'elementary_school' => $request->elementary_school,
                'elementary_address' => $request->elementary_address,
                'elementary_year' => $request->elementary_year,
                'high_school_school' => $request->high_school_school,
                'high_school_address' => $request->high_school_address,
                'high_school_year' => $request->high_school_year,
                'year_level' => $request->year_level,
                'section' => $request->section,
                'maiden_last_name' => $request->maiden_last_name,
                'maiden_first_name' => $request->maiden_first_name,
                'maiden_middle_name' => $request->maiden_middle_name,
            ]);

            // Handle marriage contract file upload
            if ($request->hasFile('marriage_contract')) {
                // Delete old file if exists
                if ($user->marriage_contract) {
                    Storage::disk('public')->delete($user->marriage_contract);
                }
                $marriageContractPath = $request->file('marriage_contract')->store('certificates/marriage', 'public');
                $user->update(['marriage_contract' => $marriageContractPath]);
            }

            // Handle death certificate file upload
            if ($request->hasFile('death_certificate')) {
                // Delete old file if exists
                if ($user->death_certificate) {
                    Storage::disk('public')->delete($user->death_certificate);
                }
                $deathCertificatePath = $request->file('death_certificate')->store('certificates/death', 'public');
                $user->update(['death_certificate' => $deathCertificatePath]);
            }
            
            // Send notification to registrar admins about PDS update
            NotificationService::notifyPDSUpdate($user);
            
            Log::info('User updated successfully:', $user->toArray());
            
            return redirect()->route('personal-data-sheet')->with('success', 'Personal Data Sheet saved successfully!');
            
        } catch (\Exception $e) {
            Log::error('Error saving personal data sheet: ' . $e->getMessage());
            return redirect()->route('personal-data-sheet')->with('error', 'Error saving data: ' . $e->getMessage());
        }
    }

    /**
     * Clear all personal data sheet data.
     */
    public function clear()
    {
        try {
            $user = Auth::user();
            
            // Clear all personal data sheet fields
            $user->update([
                'school_year' => null,
                'semester' => null,
                'student_type' => null,
                'last_name' => null,
                'first_name' => null,
                'middle_name' => null,
                'date_of_birth' => null,
                'place_of_birth' => null,
                'sex' => null,
                'age' => null,
                'civil_status' => null,
                'city_address' => null,
                'parent_spouse' => null,
                'parent_spouse_address' => null,
                'emergency_contact' => null,
                'emergency_telephone' => null,
                'elementary_school' => null,
                'elementary_address' => null,
                'elementary_year' => null,
                'high_school_school' => null,
                'high_school_address' => null,
                'high_school_year' => null,
                'year_level' => null,
                'section' => null,
                'maiden_last_name' => null,
                'maiden_first_name' => null,
                'maiden_middle_name' => null,
            ]);
            
            return response()->json([
                'success' => true,
                'message' => 'All personal data has been cleared successfully!'
            ]);
            
        } catch (\Exception $e) {
            Log::error('Error clearing personal data sheet: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error clearing data: ' . $e->getMessage()
            ], 500);
        }
    }
}
