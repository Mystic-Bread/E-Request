<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use App\Models\User;
use App\Models\DocumentRequest;
use App\Models\DepartmentApproval;
use App\Services\NotificationService;

class DepartmentDashboardController extends Controller
{
    /**
     * Show the department dashboard.
     */
    public function index()
    {
        $departmentAccount = Auth::guard('department')->user();
        $department = $departmentAccount->department;
        
        // If this is the Cashier department, redirect to payment management
        if ($department->code === 'CASHIER') {
            return redirect()->route('cashier.payments.index');
        }
        
        // Get department statistics - exclude temporary department request users
        // Neutral departments (like Cashier, Registrar) can see ALL students and requests
        if ($department->isNeutral()) {
            $totalStudents = User::where('student_number', 'not like', 'DEPT-%')->count();
            $pendingRequests = DocumentRequest::whereHas('user', function($query) {
                $query->where('student_number', 'not like', 'DEPT-%');
            })->where('status', 'pending')->count();
            
            $approvedRequests = DocumentRequest::whereHas('user', function($query) {
                $query->where('student_number', 'not like', 'DEPT-%');
            })->where('status', 'approved')->count();
            
            $rejectedRequests = DocumentRequest::whereHas('user', function($query) {
                $query->where('student_number', 'not like', 'DEPT-%');
            })->where('status', 'rejected')->count();

            // Get recent document requests - exclude temporary users
            $recentRequests = DocumentRequest::whereHas('user', function($query) {
                $query->where('student_number', 'not like', 'DEPT-%');
            })->with('user')->latest()->take(5)->get();
        } else {
            // Academic departments only see their own students
            $totalStudents = $department->users()->where('student_number', 'not like', 'DEPT-%')->count();
            $pendingRequests = DocumentRequest::whereHas('user', function($query) use ($department) {
                $query->where('department_id', $department->id)
                      ->where('student_number', 'not like', 'DEPT-%');
            })->where('status', 'pending')->count();
            
            $approvedRequests = DocumentRequest::whereHas('user', function($query) use ($department) {
                $query->where('department_id', $department->id)
                      ->where('student_number', 'not like', 'DEPT-%');
            })->where('status', 'approved')->count();
            
            $rejectedRequests = DocumentRequest::whereHas('user', function($query) use ($department) {
                $query->where('department_id', $department->id)
                      ->where('student_number', 'not like', 'DEPT-%');
            })->where('status', 'rejected')->count();

            // Get recent document requests from department students - exclude temporary users
            $recentRequests = DocumentRequest::whereHas('user', function($query) use ($department) {
                $query->where('department_id', $department->id)
                      ->where('student_number', 'not like', 'DEPT-%');
            })->with('user')->latest()->take(5)->get();
        }

        // Get all students for messaging dropdown - include incomplete ones (NULL student_number), exclude temporary users
        if ($department->isNeutral()) {
            // Neutral departments can see all students from all departments
            $students = User::where(function($q) {
                $q->whereNull('student_number')
                  ->orWhere('student_number', 'not like', 'DEPT-%');
            })
                ->select('id', 'name', 'student_number', 'department_id')
                ->with('department:id,name')
                ->orderBy('name')
                ->get();
        } else {
            // Academic departments can only see their own students (including incomplete ones)
            $students = $department->users()
                ->where(function($q) {
                    $q->whereNull('student_number')
                      ->orWhere('student_number', 'not like', 'DEPT-%');
                })
                ->select('id', 'name', 'student_number')
                ->orderBy('name')
                ->get();
        }

        return view('department.dashboard', compact(
            'departmentAccount',
            'department',
            'totalStudents',
            'pendingRequests',
            'approvedRequests',
            'rejectedRequests',
            'recentRequests',
            'students'
        ));
    }

    /**
     * Show department students.
     */
    public function students()
    {
        $departmentAccount = Auth::guard('department')->user();
        $department = $departmentAccount->department;
        
        // Fetch students including incomplete ones (NULL student_number), exclude temporary department request users
        if ($department->isNeutral()) {
            // Neutral departments can see all students from all departments
            $students = User::where(function($q) {
                $q->whereNull('student_number')
                  ->orWhere('student_number', 'not like', 'DEPT-%');
            })
                ->with(['department:id,name', 'documentRequests'])
                ->paginate(20);
        } else {
            // Academic departments can only see their own students (including incomplete ones)
            $students = $department->users()
                ->where(function($q) {
                    $q->whereNull('student_number')
                      ->orWhere('student_number', 'not like', 'DEPT-%');
                })
                ->with('documentRequests')
                ->paginate(20);
        }

        return view('department.students', compact('departmentAccount', 'department', 'students'));
    }

    /**
     * Show individual student details.
     */
    public function showStudent($studentId)
    {
        $departmentAccount = Auth::guard('department')->user();
        $department = $departmentAccount->department;
        
        // Find the student - allow access based on department type
        // Include incomplete students (NULL student_number) but exclude temporary department-created accounts
        if ($department->isNeutral()) {
            // Neutral departments can access any student
            $student = User::where(function($q) {
                $q->whereNull('student_number')
                  ->orWhere('student_number', 'not like', 'DEPT-%');
            })
                ->with('department')
                ->findOrFail($studentId);
        } else {
            // Academic departments can only access their own students (including incomplete ones)
            $student = $department->users()
                ->where(function($q) {
                    $q->whereNull('student_number')
                      ->orWhere('student_number', 'not like', 'DEPT-%');
                })
                ->findOrFail($studentId);
        }
        
        // Get student's document requests with pagination (10 per page), exclude drafts
        $documentRequests = $student->documentRequests()->where('status', '!=', 'draft')->latest()->paginate(10);
        
        // Get uploaded credentials
        $uploadedCredentials = $student->uploaded_credentials ? json_decode($student->uploaded_credentials, true) : [];

        return view('department.student-detail', compact('departmentAccount', 'department', 'student', 'documentRequests', 'uploadedCredentials'));
    }

    /**
     * Show department document requests.
     */
    public function documentRequests(Request $request)
    {
        $departmentAccount = Auth::guard('department')->user();
        $department = $departmentAccount->department;
        
        // Get the filter from request (default to 'pending' if not specified)
        $filter = $request->get('filter', 'pending');
        
        if ($department->isNeutral()) {
            // Neutral departments can see all student requests from all departments
            $query = DocumentRequest::whereHas('user', function($query) {
                $query->where('student_number', 'not like', 'DEPT-%');
            })->with('user');
        } else {
            // Academic departments can only see their own students' requests
            $query = DocumentRequest::whereHas('user', function($query) use ($department) {
                $query->where('department_id', $department->id)
                      ->where('student_number', 'not like', 'DEPT-%');
            })->with('user');
        }
        
        // Always exclude deleted and draft requests
        $query->whereNotIn('status', ['deleted', 'draft']);
        
        // Apply status filter
        if ($filter !== 'all') {
            $query->where('status', $filter);
        }
        
        $requests = $query->with(['clearanceUploads', 'departmentApprovals.departmentAccount.department'])->latest()->paginate(15)->withQueryString();

        return view('department.document-requests', compact('departmentAccount', 'department', 'requests', 'filter'));
    }

    /**
     * Show request document form.
     */
    public function requestDocument()
    {
        $departmentAccount = Auth::guard('department')->user();
        $department = $departmentAccount->department;
        
        // Get available department documents only
        $documents = \App\Models\Document::where('is_active', true)->forDepartments()->get();
        
        return view('department.request-document', compact('departmentAccount', 'department', 'documents'));
    }

    /**
     * Store document request.
     */
    public function storeRequest(Request $request)
    {
        $departmentAccount = Auth::guard('department')->user();
        $department = $departmentAccount->department;

        $request->validate([
            'department_name' => 'required|string|max:255',
            'department_code' => 'required|string|max:255',
            'requested_by' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'documents' => 'required|array|min:1',
            'documents.*' => 'required|integer|min:1',
            'message' => 'nullable|string|max:1000',
        ]);

        try {
            // Process selected documents
            $selectedDocuments = [];
            $totalAmount = 0;
            
            foreach ($request->documents as $documentId => $quantity) {
                if ($quantity > 0) {
                    $document = \App\Models\Document::find($documentId);
                    if ($document) {
                        $selectedDocuments[$document->key] = $quantity;
                        $totalAmount += $document->price * $quantity;
                    }
                }
            }

            if (empty($selectedDocuments)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Please select at least one document.'
                ], 400);
            }

            // Create a temporary user for the department request with unique email
            $tempUser = \App\Models\User::create([
                'name' => $departmentAccount->name,
                'first_name' => $departmentAccount->name,
                'last_name' => '',
                'email' => 'dept-temp-' . time() . '@' . $department->code . '.temp',
                'student_number' => 'DEPT-' . $department->code . '-' . time(),
                'password' => bcrypt('temp'),
                'department_id' => $department->id,
            ]);

            $createData = [
                'user_id' => $tempUser->id,
                'student_number' => 'DEPT-' . $department->code,
                'email' => $departmentAccount->email,
                'contact_no' => $departmentAccount->phone ?? 'N/A',
                'surname' => '',
                'first_name' => $departmentAccount->name,
                'middle_initial' => '',
                'course_program' => $department->name,
                'request_number' => 'DEPT-REQ-' . str_pad(DocumentRequest::count() + 1, 6, '0', STR_PAD_LEFT) . '-' . date('Ymd'),
                'requested_documents' => $selectedDocuments,
                'status' => 'pending',
                'requested_by' => 'department',
                'department_account_id' => $departmentAccount->id,
                'total_amount' => $totalAmount,
            ];
            
            // Add notes if the column exists (after migration)
            if (Schema::hasColumn('document_requests', 'notes')) {
                $createData['notes'] = $request->message;
            }
            
            $documentRequest = DocumentRequest::create($createData);

            // Send notification to registrar admins about department request
            NotificationService::notifyDepartmentRequest($departmentAccount, $documentRequest, $request->message);

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Document request submitted successfully!',
                    'request_id' => $documentRequest->id,
                    'redirect_url' => route('department.dashboard')
                ]);
            }

            return redirect()->route('department.dashboard')
                ->with('success', 'Document request submitted successfully!');
        } catch (\Exception $e) {
            Log::error('Department request submission failed: ' . $e->getMessage());
            
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to submit request. Please try again.'
                ], 500);
            }
            
            return back()->with('error', 'Failed to submit request. Please try again.')
                ->withInput();
        }
    }

    /**
     * Show request history.
     */
    public function requestHistory()
    {
        $departmentAccount = Auth::guard('department')->user();
        $department = $departmentAccount->department;
        
        $requests = DocumentRequest::where('department_account_id', $departmentAccount->id)
            ->latest()
            ->paginate(10);

        return view('department.request-history', compact('departmentAccount', 'department', 'requests'));
    }

    /**
     * Cancel a department request.
     */
    public function cancelRequest(Request $request, $requestId)
    {
        $departmentAccount = Auth::guard('department')->user();
        
        $documentRequest = DocumentRequest::where('id', $requestId)
            ->where('department_account_id', $departmentAccount->id)
            ->where('status', 'pending')
            ->first();
            
        if (!$documentRequest) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Request not found or cannot be cancelled.'
                ], 404);
            }
            return redirect()->route('department.request-history')
                ->with('error', 'Request not found or cannot be cancelled.');
        }
        
        // Update status to cancelled
        $documentRequest->update(['status' => 'cancelled']);
        
        // Send notification to registrar admins about cancellation
        NotificationService::notifyDepartmentRequestCancellation($departmentAccount, $documentRequest);
        
        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Request cancelled successfully.'
            ]);
        }
        
        return redirect()->route('department.request-history')
            ->with('success', 'Request cancelled successfully.');
    }

    /**
     * Get request details for department account.
     */
    public function getRequestDetails($requestId)
    {
        try {
            $departmentAccount = Auth::guard('department')->user();
            $department = $departmentAccount->department;
            
            Log::info('Getting request details', [
                'request_id' => $requestId,
                'department_account_id' => $departmentAccount->id,
                'department_id' => $department->id
            ]);
            
            // Get request - access based on department type
            if ($department->isNeutral()) {
                // Neutral departments can access any student request
                $documentRequest = DocumentRequest::where('id', $requestId)
                    ->where(function($query) use ($departmentAccount) {
                        // Department's own requests
                        $query->where('department_account_id', $departmentAccount->id)
                              // OR any student requests
                              ->orWhereHas('user', function($userQuery) {
                                  $userQuery->where('student_number', 'not like', 'DEPT-%');
                              });
                    })
                    ->with(['user.department', 'clearanceUploads'])
                    ->first();
            } else {
                // Academic departments can only access their own requests or student requests from their department
                $documentRequest = DocumentRequest::where('id', $requestId)
                    ->where(function($query) use ($departmentAccount, $department) {
                        // Department's own requests
                        $query->where('department_account_id', $departmentAccount->id)
                              // OR student requests from this department
                              ->orWhereHas('user', function($userQuery) use ($department) {
                                  $userQuery->where('department_id', $department->id)
                                           ->where('student_number', 'not like', 'DEPT-%');
                              });
                    })
                    ->with(['user', 'clearanceUploads'])
                    ->first();
            }
                
            Log::info('Document request found', [
                'request_found' => $documentRequest ? 'yes' : 'no',
                'request_id' => $documentRequest ? $documentRequest->id : null
            ]);
                
            if (!$documentRequest) {
                Log::warning('Request not found or no permission', [
                    'request_id' => $requestId,
                    'department_account_id' => $departmentAccount->id
                ]);
                
                return response()->json([
                    'success' => false,
                    'message' => 'Request not found or you do not have permission to view it.'
                ], 404);
            }
            
            $html = view('department.request-details', compact('documentRequest'))->render();
            
            return response()->json([
                'success' => true,
                'html' => $html
            ]);
            
        } catch (\Exception $e) {
            Log::error('Error getting request details: ' . $e->getMessage(), [
                'request_id' => $requestId,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while loading request details: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Show account settings.
     */
    public function account()
    {
        $departmentAccount = Auth::guard('department')->user();
        $department = $departmentAccount->department;
        
        return view('department.account', compact('departmentAccount', 'department'));
    }

    /**
     * Update department account information.
     */
    public function updateInfo(Request $request)
    {
        $departmentAccount = Auth::guard('department')->user();
        $department = $departmentAccount->department;
        
        $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|email|max:255|unique:department_accounts,email,' . $departmentAccount->id,
            'position' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
            'department_description' => 'nullable|string|max:1000',
        ]);

        try {
            // Track changes
            $changes = [];
            
            // Update department account info if provided
            if ($request->has('name') || $request->has('email') || $request->has('position') || $request->has('phone')) {
            if ($departmentAccount->name !== $request->name) {
                $changes['name'] = ['old' => $departmentAccount->name, 'new' => $request->name];
            }
            if ($departmentAccount->email !== $request->email) {
                $changes['email'] = ['old' => $departmentAccount->email, 'new' => $request->email];
            }
            if ($departmentAccount->position !== $request->position) {
                $changes['position'] = ['old' => $departmentAccount->position, 'new' => $request->position];
            }
            if ($departmentAccount->phone !== $request->phone) {
                $changes['phone'] = ['old' => $departmentAccount->phone, 'new' => $request->phone];
            }

            $departmentAccount->update([
                    'name' => $request->name ?? $departmentAccount->name,
                    'email' => $request->email ?? $departmentAccount->email,
                    'position' => $request->position ?? $departmentAccount->position,
                    'phone' => $request->phone ?? $departmentAccount->phone,
            ]);
            }
            
            // Update department description if provided
            if ($request->has('department_description')) {
                $department->update([
                    'description' => $request->department_description
                ]);
            }

            // Send notification to registrar admins if there were changes
            if (!empty($changes)) {
                NotificationService::notifyDepartmentAccountUpdate($departmentAccount, $changes);
            }

            return redirect()->route('department.account')
                ->with('success', 'Information updated successfully!');
        } catch (\Exception $e) {
            return redirect()->route('department.account')
                ->with('error', 'Failed to update information. Please try again.');
        }
    }

    /**
     * Change department account password.
     */
    public function changePassword(Request $request)
    {
        $departmentAccount = Auth::guard('department')->user();
        
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|string|min:8|confirmed',
        ]);

        // Check if current password is correct
        if (!password_verify($request->current_password, $departmentAccount->password)) {
            return redirect()->route('department.account')
                ->with('error', 'Current password is incorrect.');
        }

        try {
            $departmentAccount->update([
                'password' => bcrypt($request->new_password),
            ]);

            // Send notification to registrar admins about password change
            NotificationService::notifyDepartmentPasswordChange($departmentAccount);

            return redirect()->route('department.account')
                ->with('success', 'Password changed successfully!');
        } catch (\Exception $e) {
            return redirect()->route('department.account')
                ->with('error', 'Failed to change password. Please try again.');
        }
    }

    /**
     * Update department account profile picture.
     */
    public function updateProfilePicture(Request $request)
    {
        $departmentAccount = Auth::guard('department')->user();
        
        $request->validate([
            'profile_picture' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        try {
            // Delete old profile picture if exists
            if ($departmentAccount->profile_picture && Storage::disk('public')->exists($departmentAccount->profile_picture)) {
                Storage::disk('public')->delete($departmentAccount->profile_picture);
            }

            // Store new profile picture
            $file = $request->file('profile_picture');
            $filename = 'department_profile_' . $departmentAccount->id . '_' . time() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('department_profiles', $filename, 'public');

            $departmentAccount->update([
                'profile_picture' => $path,
            ]);

            return redirect()->route('department.account')
                ->with('success', 'Profile picture updated successfully!');
        } catch (\Exception $e) {
            return redirect()->route('department.account')
                ->with('error', 'Failed to update profile picture. Please try again.');
        }
    }

    /**
     * Show department notifications.
     */
    public function notifications()
    {
        $departmentAccount = Auth::guard('department')->user();
        $department = $departmentAccount->department;
        
        // Get notifications for this department account (paginated - 10 per page)
        $notifications = \App\Models\Notification::where('notifiable_type', 'App\Models\DepartmentAccount')
            ->where('notifiable_id', $departmentAccount->id)
            ->latest()
            ->paginate(10);

        // Mark all unread notifications as read when viewing the page
        \App\Models\Notification::where('notifiable_type', 'App\Models\DepartmentAccount')
            ->where('notifiable_id', $departmentAccount->id)
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return view('department.notifications', compact('departmentAccount', 'department', 'notifications'));
    }

    /**
     * Send message to student.
     */
    public function sendMessage(Request $request)
    {
        try {
            $request->validate([
                'student_id' => 'required|exists:users,id',
                'subject' => 'required|string|max:255',
                'message' => 'required|string|max:1000'
            ]);

            $departmentAccount = Auth::guard('department')->user();
            $department = $departmentAccount->department;
            
            // Verify the student belongs to this department (or allow all for neutral departments)
            if ($department->isNeutral()) {
                // Neutral departments can message any student
                $student = User::where('id', $request->student_id)
                    ->where('student_number', 'not like', 'DEPT-%')
                    ->first();
            } else {
                // Academic departments can only message their own students
                $student = User::where('id', $request->student_id)
                    ->where('department_id', $department->id)
                    ->where('student_number', 'not like', 'DEPT-%')
                    ->first();
            }

            if (!$student) {
                $message = $department->isNeutral() 
                    ? 'Student not found.' 
                    : 'Student not found or does not belong to your department.';
                return response()->json([
                    'success' => false,
                    'message' => $message
                ], 404);
            }

            // Create notification for the student
            $notification = \App\Models\Notification::create([
                'user_id' => $student->id,
                'type' => 'department_message',
                'title' => '📧 Message from ' . $department->name,
                'message' => $request->subject . ': ' . $request->message,
                'data' => [
                    'department_name' => $department->name,
                    'department_account_name' => $departmentAccount->name,
                    'subject' => $request->subject,
                    'message' => $request->message
                ]
            ]);

            // Determine sender type (Cashier or Department)
            $isCashier = in_array($department->code, ['CASHIER', 'CASH']) || str_contains(strtolower($department->name), 'cashier');
            $senderType = $isCashier ? 'Cashier' : $department->name;

            // Send email notification if student has Google account connected
            \App\Services\NotificationService::sendDirectMessageEmail(
                $student,
                $request->subject,
                $request->message,
                $departmentAccount->name,
                $senderType
            );

            Log::info('Department message sent', [
                'department_account_id' => $departmentAccount->id,
                'student_id' => $student->id,
                'subject' => $request->subject
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Message sent successfully to ' . $student->first_name . ' ' . $student->last_name
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error: ' . implode(', ', $e->validator->errors()->all())
            ], 422);
        } catch (\Exception $e) {
            Log::error('Error sending department message: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to send message. Please try again.'
            ], 500);
        }
    }

    /**
     * Approve clearance from department account.
     */
    public function approveClearance($requestId)
    {
        try {
            $departmentAccount = Auth::guard('department')->user();
            $department = $departmentAccount->department;
            
            // Get the document request - access based on department type
            if ($department->isNeutral()) {
                // Neutral departments can approve any student request
                $documentRequest = DocumentRequest::where('id', $requestId)
                    ->where('status', 'pending')
                    ->where('requested_by', 'student')
                    ->whereHas('user', function($query) {
                        $query->where('student_number', 'not like', 'DEPT-%');
                    })
                    ->with(['user.department', 'clearanceUploads'])
                    ->first();
            } else {
                // Academic departments can only approve requests from their own students
                $documentRequest = DocumentRequest::where('id', $requestId)
                    ->where('status', 'pending')
                    ->where('requested_by', 'student')
                    ->whereHas('user', function($query) use ($department) {
                        $query->where('department_id', $department->id)
                              ->where('student_number', 'not like', 'DEPT-%');
                    })
                    ->with(['user', 'clearanceUploads'])
                    ->first();
            }
                
            if (!$documentRequest) {
                return response()->json([
                    'success' => false,
                    'message' => 'Request not found or you do not have permission to approve it.'
                ], 404);
            }

            // Check if this department has already approved/rejected this request
            $existingApproval = DepartmentApproval::where('document_request_id', $documentRequest->id)
                ->where('department_account_id', $departmentAccount->id)
                ->first();

            if ($existingApproval) {
                // Update existing approval
                $existingApproval->update([
                    'status' => 'approved',
                    'notes' => 'Approved by ' . $departmentAccount->name . ' from ' . $department->name . ' department'
                ]);
            } else {
                // Create new approval
                DepartmentApproval::create([
                    'document_request_id' => $documentRequest->id,
                    'department_account_id' => $departmentAccount->id,
                    'status' => 'approved',
                    'notes' => 'Approved by ' . $departmentAccount->name . ' from ' . $department->name . ' department'
                ]);
            }

            // Get all approvals for this request to send comprehensive notification
            $allApprovals = DepartmentApproval::where('document_request_id', $documentRequest->id)
                ->with('departmentAccount.department')
                ->get();

            $approvalsCount = $allApprovals->where('status', 'approved')->count();
            $rejectionsCount = $allApprovals->where('status', 'rejected')->count();

            // Check if this is a Cashier department
            $isCashier = in_array($department->code, ['CASHIER', 'CASH']) || str_contains(strtolower($department->name), 'cashier');

            // Send notification to all registrar admins with summary
            $admins = \App\Models\RegistrarAdmin::all();
            foreach ($admins as $admin) {
                \App\Models\Notification::create([
                    'admin_id' => $admin->id,
                    'type' => $isCashier ? 'payment_approved' : 'clearance_department_approval',
                    'title' => $isCashier ? '💰 Payment Approved by Cashier' : '✅ Clearance Approved by Department',
                    'message' => $isCashier 
                        ? $departmentAccount->name . ' from Cashier has approved the payment for ' . $documentRequest->user->first_name . ' ' . $documentRequest->user->last_name . ' (Total: ' . $approvalsCount . ' approvals, ' . $rejectionsCount . ' rejections)'
                        : $departmentAccount->name . ' from ' . $department->name . ' department has approved the clearance for ' . $documentRequest->user->first_name . ' ' . $documentRequest->user->last_name . ' (Total: ' . $approvalsCount . ' approvals, ' . $rejectionsCount . ' rejections)',
                    'data' => [
                        'department_name' => $department->name,
                        'department_account_name' => $departmentAccount->name,
                        'student_name' => $documentRequest->user->first_name . ' ' . $documentRequest->user->last_name,
                        'student_id' => $documentRequest->user->id,
                        'request_id' => $documentRequest->id,
                        'action' => 'approved',
                        'total_approvals' => $approvalsCount,
                        'total_rejections' => $rejectionsCount,
                        'all_approvals' => $allApprovals->toArray()
                    ]
                ]);
            }

            // Send notification to student (with cashier flag)
            NotificationService::notifyStudentRequestApproval(
                $documentRequest->user,
                $documentRequest,
                $departmentAccount,
                'approved',
                $isCashier
            );

            // Send email notification to department account
            $emailTitle = $isCashier ? '💰 Payment Approved' : '✅ Clearance Approved';
            $emailMessage = $isCashier 
                ? 'You have successfully approved the payment for ' . $documentRequest->user->first_name . ' ' . $documentRequest->user->last_name . ' (Request #' . $documentRequest->request_number . ').'
                : 'You have successfully approved the clearance request for ' . $documentRequest->user->first_name . ' ' . $documentRequest->user->last_name . ' (Request #' . $documentRequest->request_number . ').';
            NotificationService::sendEmailNotificationToDepartmentAccount(
                $departmentAccount,
                $documentRequest,
                'approved',
                $emailTitle,
                $emailMessage,
                [
                    'total_approvals' => $approvalsCount,
                    'total_rejections' => $rejectionsCount,
                    'student_name' => $documentRequest->user->first_name . ' ' . $documentRequest->user->last_name,
                    'request_number' => $documentRequest->request_number
                ]
            );

            Log::info('Department approved clearance', [
                'department_account_id' => $departmentAccount->id,
                'department_name' => $department->name,
                'student_id' => $documentRequest->user->id,
                'request_id' => $documentRequest->id
            ]);

            return response()->json([
                'success' => true,
                'message' => $isCashier 
                    ? 'Payment approved successfully! Admin and student have been notified.'
                    : 'Clearance approved successfully! Admin and student have been notified.'
            ]);

        } catch (\Exception $e) {
            Log::error('Error approving clearance: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to approve. Please try again.'
            ], 500);
        }
    }

    /**
     * Decline clearance from department account.
     */
    public function declineClearance($requestId)
    {
        try {
            $departmentAccount = Auth::guard('department')->user();
            $department = $departmentAccount->department;
            
            // Get the document request - access based on department type
            if ($department->isNeutral()) {
                // Neutral departments can decline any student request
                $documentRequest = DocumentRequest::where('id', $requestId)
                    ->where('status', 'pending')
                    ->where('requested_by', 'student')
                    ->whereHas('user', function($query) {
                        $query->where('student_number', 'not like', 'DEPT-%');
                    })
                    ->with(['user.department', 'clearanceUploads'])
                    ->first();
            } else {
                // Academic departments can only decline requests from their own students
                $documentRequest = DocumentRequest::where('id', $requestId)
                    ->where('status', 'pending')
                    ->where('requested_by', 'student')
                    ->whereHas('user', function($query) use ($department) {
                        $query->where('department_id', $department->id)
                              ->where('student_number', 'not like', 'DEPT-%');
                    })
                    ->with(['user', 'clearanceUploads'])
                    ->first();
            }
                
            if (!$documentRequest) {
                return response()->json([
                    'success' => false,
                    'message' => 'Request not found or you do not have permission to decline it.'
                ], 404);
            }

            // Check if this department has already approved/rejected this request
            $existingApproval = DepartmentApproval::where('document_request_id', $documentRequest->id)
                ->where('department_account_id', $departmentAccount->id)
                ->first();

            if ($existingApproval) {
                // Update existing approval to rejection
                $existingApproval->update([
                    'status' => 'rejected',
                    'notes' => 'Rejected by ' . $departmentAccount->name . ' from ' . $department->name . ' department'
                ]);
            } else {
                // Create new rejection
                DepartmentApproval::create([
                    'document_request_id' => $documentRequest->id,
                    'department_account_id' => $departmentAccount->id,
                    'status' => 'rejected',
                    'notes' => 'Rejected by ' . $departmentAccount->name . ' from ' . $department->name . ' department'
                ]);
            }

            // Get all approvals for this request to send comprehensive notification
            $allApprovals = DepartmentApproval::where('document_request_id', $documentRequest->id)
                ->with('departmentAccount.department')
                ->get();

            $approvalsCount = $allApprovals->where('status', 'approved')->count();
            $rejectionsCount = $allApprovals->where('status', 'rejected')->count();

            // Check if this is a Cashier department
            $isCashier = in_array($department->code, ['CASHIER', 'CASH']) || str_contains(strtolower($department->name), 'cashier');

            // Send notification to all registrar admins with summary
            $admins = \App\Models\RegistrarAdmin::all();
            foreach ($admins as $admin) {
                \App\Models\Notification::create([
                    'admin_id' => $admin->id,
                    'type' => $isCashier ? 'payment_rejected' : 'clearance_department_rejection',
                    'title' => $isCashier ? '❌ Payment Rejected by Cashier' : '❌ Clearance Rejected by Department',
                    'message' => $isCashier 
                        ? $departmentAccount->name . ' from Cashier has rejected the payment for ' . $documentRequest->user->first_name . ' ' . $documentRequest->user->last_name . ' (Total: ' . $approvalsCount . ' approvals, ' . $rejectionsCount . ' rejections)'
                        : $departmentAccount->name . ' from ' . $department->name . ' department has rejected the clearance for ' . $documentRequest->user->first_name . ' ' . $documentRequest->user->last_name . ' (Total: ' . $approvalsCount . ' approvals, ' . $rejectionsCount . ' rejections)',
                    'data' => [
                        'department_name' => $department->name,
                        'department_account_name' => $departmentAccount->name,
                        'student_name' => $documentRequest->user->first_name . ' ' . $documentRequest->user->last_name,
                        'student_id' => $documentRequest->user->id,
                        'request_id' => $documentRequest->id,
                        'action' => 'rejected',
                        'total_approvals' => $approvalsCount,
                        'total_rejections' => $rejectionsCount,
                        'all_approvals' => $allApprovals->toArray()
                    ]
                ]);
            }

            // Send notification to student (with cashier flag)
            NotificationService::notifyStudentRequestApproval(
                $documentRequest->user,
                $documentRequest,
                $departmentAccount,
                'declined',
                $isCashier
            );

            // Send email notification to department account
            $emailTitle = $isCashier ? '❌ Payment Rejected' : '❌ Clearance Rejected';
            $emailMessage = $isCashier 
                ? 'You have rejected the payment for ' . $documentRequest->user->first_name . ' ' . $documentRequest->user->last_name . ' (Request #' . $documentRequest->request_number . ').'
                : 'You have rejected the clearance request for ' . $documentRequest->user->first_name . ' ' . $documentRequest->user->last_name . ' (Request #' . $documentRequest->request_number . ').';
            NotificationService::sendEmailNotificationToDepartmentAccount(
                $departmentAccount,
                $documentRequest,
                'rejected',
                $emailTitle,
                $emailMessage,
                [
                    'total_approvals' => $approvalsCount,
                    'total_rejections' => $rejectionsCount,
                    'student_name' => $documentRequest->user->first_name . ' ' . $documentRequest->user->last_name,
                    'request_number' => $documentRequest->request_number
                ]
            );

            Log::info('Department rejected clearance', [
                'department_account_id' => $departmentAccount->id,
                'department_name' => $department->name,
                'student_id' => $documentRequest->user->id,
                'request_id' => $documentRequest->id
            ]);

            return response()->json([
                'success' => true,
                'message' => $isCashier 
                    ? 'Payment declined successfully! Admin and student have been notified.'
                    : 'Clearance declined successfully! Admin and student have been notified.'
            ]);

        } catch (\Exception $e) {
            Log::error('Error declining clearance: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to decline. Please try again.'
            ], 500);
        }
    }
}
