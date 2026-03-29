<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class UserManagementController extends Controller
{
    public function index(Request $request)
    {
        $admin = Auth::guard('registrar_admin')->user();
        
        // Get search query
        $search = $request->get('search', '');
        $filter = $request->get('filter', 'all');
        
        // Build query - show all user accounts, including incomplete ones (NULL student_number)
        // Only exclude temporary department-created accounts
        $query = User::where(function($q) {
            $q->whereNull('student_number')
              ->orWhere('student_number', 'not like', 'DEPT-%');
        });
        
        // Apply search filter
        if (!empty($search)) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('email', 'like', '%' . $search . '%')
                  ->orWhere('student_number', 'like', '%' . $search . '%')
                  ->orWhere('first_name', 'like', '%' . $search . '%')
                  ->orWhere('last_name', 'like', '%' . $search . '%');
            });
        }
        
        // Apply credentials filter
        if ($filter === 'with_credentials') {
            $query->whereNotNull('uploaded_credentials')
                  ->where('uploaded_credentials', '!=', '');
        } elseif ($filter === 'without_credentials') {
            $query->where(function($q) {
                $q->whereNull('uploaded_credentials')
                  ->orWhere('uploaded_credentials', '=', '');
            });
        }
        
        $users = $query->with([])->paginate(15)->withQueryString();
        
        return view('admin.users.index', compact('admin', 'users', 'search', 'filter'));
    }

    public function show(User $user)
    {
        $admin = Auth::guard('registrar_admin')->user();
        $uploadedFiles = $user->uploaded_credentials ? json_decode($user->uploaded_credentials, true) : [];
        return view('admin.users.show', compact('admin', 'user', 'uploadedFiles'));
    }

    public function edit(User $user)
    {
        $admin = Auth::guard('registrar_admin')->user();
        return view('admin.users.edit', compact('admin', 'user'));
    }

    public function credentials(User $user)
    {
        $admin = Auth::guard('registrar_admin')->user();
        $uploadedFiles = $user->uploaded_credentials ? json_decode($user->uploaded_credentials, true) : [];
        return view('admin.users.credentials', compact('admin', 'user', 'uploadedFiles'));
    }

    public function credentialsIndex(Request $request)
    {
        $admin = Auth::guard('registrar_admin')->user();
        
        // Get search query and filter
        $search = $request->get('search', '');
        $filter = $request->get('filter', 'all');
        
        // Show all user accounts, including incomplete ones (NULL student_number)
        // Only exclude temporary department-created accounts
        $query = User::where(function($q) {
            $q->whereNull('student_number')
              ->orWhere('student_number', 'not like', 'DEPT-%');
        });
        
        // Apply search filter
        if (!empty($search)) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('email', 'like', '%' . $search . '%')
                  ->orWhere('student_number', 'like', '%' . $search . '%')
                  ->orWhere('first_name', 'like', '%' . $search . '%')
                  ->orWhere('last_name', 'like', '%' . $search . '%');
            });
        }
        
        // Apply credentials filter
        if ($filter === 'with_credentials') {
            $query->whereNotNull('uploaded_credentials')
                  ->where('uploaded_credentials', '!=', '');
        } elseif ($filter === 'without_credentials') {
            $query->where(function($q) {
                $q->whereNull('uploaded_credentials')
                  ->orWhere('uploaded_credentials', '=', '');
            });
        }
        
        $users = $query->with([])->paginate(15)->withQueryString();
        
        return view('admin.users.credentials-index', compact('admin', 'users', 'search', 'filter'));
    }

    public function deleteCredential(Request $request, User $user)
    {
        $request->validate([
            'credential_type' => 'required|string'
        ]);

        $uploadedFiles = $user->uploaded_credentials ? json_decode($user->uploaded_credentials, true) : [];
        
        if (isset($uploadedFiles[$request->credential_type])) {
            $filePath = $uploadedFiles[$request->credential_type];
            
            // Delete the file from storage
            if (Storage::disk('public')->exists($filePath)) {
                Storage::disk('public')->delete($filePath);
            }
            
            // Remove the credential from the user's uploaded_credentials
            unset($uploadedFiles[$request->credential_type]);
            
			// Update the user's uploaded_credentials
            $user->update([
                'uploaded_credentials' => !empty($uploadedFiles) ? json_encode($uploadedFiles) : null
            ]);

			// Notify the student about the credential removal
			$notification = Notification::create([
				'user_id' => $user->id,
				'type' => 'credential_deleted',
				'title' => 'Credential Removed',
				'message' => 'An uploaded credential ('. $request->credential_type .') was removed by the registrar.',
				'data' => [
					'credential_type' => $request->credential_type,
				]
			]);

			// Send email notification to student if they have Google account connected
			\App\Services\NotificationService::sendEmailNotificationForDataChange(
				$user,
				'credential_deleted',
				'Credential Removed',
				$notification->message,
				$notification->data ?? []
			);
            
            return redirect()->route('admin.users.credentials', $user)
                ->with('success', 'Credential deleted successfully.');
        }
        
        return redirect()->route('admin.users.credentials', $user)
            ->with('error', 'Credential not found.');
    }

    public function deleteAllCredentials(User $user)
    {
        $uploadedFiles = $user->uploaded_credentials ? json_decode($user->uploaded_credentials, true) : [];
        
        if (!empty($uploadedFiles)) {
            // Delete all files from storage
            foreach ($uploadedFiles as $filePath) {
                if (Storage::disk('public')->exists($filePath)) {
                    Storage::disk('public')->delete($filePath);
                }
            }
            
			// Clear all credentials from the user
            $user->update([
                'uploaded_credentials' => null
            ]);

			// Notify the student that all credentials were cleared
			$notification = Notification::create([
				'user_id' => $user->id,
				'type' => 'credentials_cleared',
				'title' => 'All Credentials Removed',
				'message' => 'All your uploaded credentials were removed by the registrar. You may re-upload required documents as needed.',
				'data' => null,
			]);

			// Send email notification to student if they have Google account connected
			\App\Services\NotificationService::sendEmailNotificationForDataChange(
				$user,
				'credentials_cleared',
				'All Credentials Removed',
				$notification->message,
				$notification->data ?? []
			);
            
            return redirect()->route('admin.users.credentials', $user)
                ->with('success', 'All credentials deleted successfully.');
        }
        
        return redirect()->route('admin.users.credentials', $user)
            ->with('error', 'No credentials found to delete.');
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'student_number' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
            'last_name' => 'nullable|string|max:255',
            'first_name' => 'nullable|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'course' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:500',
            'date_of_birth' => 'nullable|date',
            'place_of_birth' => 'nullable|string|max:255',
            'sex' => 'nullable|string|max:10',
            'age' => 'nullable|integer|min:1|max:120',
            'civil_status' => 'nullable|string|max:20',
            'city_address' => 'nullable|string|max:500',
            'parent_spouse' => 'nullable|string|max:255',
            'parent_spouse_address' => 'nullable|string|max:500',
            'emergency_contact' => 'nullable|string|max:255',
            'emergency_telephone' => 'nullable|string|max:20',
            'elementary_school' => 'nullable|string|max:255',
            'elementary_address' => 'nullable|string|max:500',
            'elementary_year' => 'nullable|string|max:20',
            'high_school_school' => 'nullable|string|max:255',
            'high_school_address' => 'nullable|string|max:500',
            'high_school_year' => 'nullable|string|max:20',
            'year_level' => 'nullable|string|max:20',
            'section' => 'nullable|string|max:50',
            'school_year' => 'nullable|string|max:20',
            'semester' => 'nullable|string|max:20',
            'student_type' => 'nullable|string|max:50',
            'maiden_last_name' => 'nullable|string|max:255',
            'maiden_first_name' => 'nullable|string|max:255',
            'maiden_middle_name' => 'nullable|string|max:255',
        ]);

		// Define all updatable fields
		$updatableFields = [
			'name','email','student_number','phone','last_name','first_name','middle_name','course','address','date_of_birth','place_of_birth','sex','age','civil_status','city_address','parent_spouse','parent_spouse_address','emergency_contact','emergency_telephone','elementary_school','elementary_address','elementary_year','high_school_school','high_school_address','high_school_year','year_level','section','school_year','semester','student_type','maiden_last_name','maiden_first_name','maiden_middle_name'
		];

		// Track PDS changes (before update)
		$before = $user->only($updatableFields);

		// Get data from request - use all() and filter to include empty strings
		$data = [];
		foreach ($updatableFields as $field) {
			if ($request->has($field)) {
				$data[$field] = $request->input($field);
			}
		}

		$user->update($data);

		// Compute differences for notification (use loose comparison to avoid type mismatch issues)
		$changes = [];
		foreach ($data as $key => $newValue) {
			$oldValue = $before[$key] ?? null;
			// Normalize values for comparison (trim strings, handle nulls)
			$normalizedOld = is_null($oldValue) ? '' : trim((string)$oldValue);
			$normalizedNew = is_null($newValue) ? '' : trim((string)$newValue);
			if ($normalizedNew !== $normalizedOld) {
				$changes[$key] = [
					'old' => $oldValue,
					'new' => $newValue,
				];
			}
		}

        if (!empty($changes)) {
            // Map field keys to human-friendly labels for readability in the message
            $fieldLabels = [
                'name' => 'Name',
                'email' => 'Email',
                'student_number' => 'Student Number',
                'phone' => 'Phone',
                'last_name' => 'Last Name',
                'first_name' => 'First Name',
                'middle_name' => 'Middle Name',
                'course' => 'Course',
                'address' => 'Address',
                'date_of_birth' => 'Date of Birth',
                'place_of_birth' => 'Place of Birth',
                'sex' => 'Sex',
                'age' => 'Age',
                'civil_status' => 'Civil Status',
                'city_address' => 'City Address',
                'parent_spouse' => 'Parent/Spouse',
                'parent_spouse_address' => 'Parent/Spouse Address',
                'emergency_contact' => 'Emergency Contact',
                'emergency_telephone' => 'Emergency Telephone',
                'elementary_school' => 'Elementary School',
                'elementary_address' => 'Elementary Address',
                'elementary_year' => 'Elementary Year',
                'high_school_school' => 'High School',
                'high_school_address' => 'High School Address',
                'high_school_year' => 'High School Year',
                'year_level' => 'Year Level',
                'section' => 'Section',
                'school_year' => 'School Year',
                'semester' => 'Semester',
                'student_type' => 'Student Type',
                'maiden_last_name' => 'Maiden Last Name',
                'maiden_first_name' => 'Maiden First Name',
                'maiden_middle_name' => 'Maiden Middle Name',
            ];

            $changedKeys = array_keys($changes);
            $changedLabels = array_map(function ($k) use ($fieldLabels) {
                return $fieldLabels[$k] ?? $k;
            }, $changedKeys);

            // Prepare concise pairs (old → new) for up to 5 fields
            $pairs = [];
            $limit = 5;
            $i = 0;
            foreach ($changedKeys as $key) {
                if ($i++ >= $limit) break;
                $label = $fieldLabels[$key] ?? $key;
                $old = $changes[$key]['old'];
                $new = $changes[$key]['new'];
                // Normalize values for readability (avoid very long strings)
                $format = function ($v) {
                    $s = is_null($v) ? '—' : (string)$v;
                    return mb_strimwidth($s, 0, 40, '…');
                };
                $pairs[] = $label . ' → ' . $format($new);
            }

            $extraCount = max(0, count($changedKeys) - count($pairs));
            $detailsPart = implode(', ', $pairs) . ($extraCount > 0 ? ' +' . $extraCount . ' more' : '');

            $notification = Notification::create([
                'user_id' => $user->id,
                'type' => 'pds_updated',
                'title' => 'Your PDS Was Updated',
                'message' => 'Updated field'.(count($changedKeys)===1?'':'s').': ' . $detailsPart,
                'data' => [ 'changes' => $changes, 'changed_fields' => $changedLabels ],
            ]);

            // Send email notification to student if they have Google account connected
            \App\Services\NotificationService::sendEmailNotificationForDataChange(
                $user,
                'pds_updated',
                'Your PDS Was Updated',
                'Your Personal Data Sheet (PDS) has been updated by the registrar. ' . $notification->message,
                $notification->data ?? []
            );
        }

        return redirect()->route('admin.users.show', $user)
            ->with('success', 'Student information updated successfully.');
    }

    public function destroy(User $user)
    {
        $user->delete();
        
        return redirect()->route('admin.users.index')
            ->with('success', 'User deleted successfully.');
    }

    /**
     * Remove marriage certificate and reset civil status to Single
     */
    public function removeMarriageCertificate(User $user)
    {
        // Delete the marriage certificate file if it exists
        if ($user->marriage_contract) {
            Storage::disk('public')->delete($user->marriage_contract);
        }

        // Update user - remove marriage certificate and reset civil status to Single
        $user->update([
            'marriage_contract' => null,
            'civil_status' => 'Single',
            'maiden_first_name' => null,
            'maiden_last_name' => null,
            'maiden_middle_name' => null,
        ]);

        // Create notification for the student
        $notification = Notification::create([
            'user_id' => $user->id,
            'type' => 'marriage_certificate_removed',
            'title' => 'Marriage Certificate Removed',
            'message' => 'Your marriage certificate has been removed by the registrar and your civil status has been reset to Single.',
            'data' => [
                'action' => 'marriage_certificate_removed',
                'changed_fields' => ['Marriage Certificate', 'Civil Status', 'Maiden Name']
            ],
        ]);

        // Send email notification to student
        \App\Services\NotificationService::sendEmailNotificationForDataChange(
            $user,
            'marriage_certificate_removed',
            'Marriage Certificate Removed',
            'Your marriage certificate has been removed by the registrar and your civil status has been reset to Single.',
            $notification->data ?? []
        );

        return redirect()->route('admin.users.edit', $user)
            ->with('success', 'Marriage certificate removed and civil status reset to Single.');
    }
}