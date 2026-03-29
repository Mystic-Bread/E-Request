<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Announcement;
use App\Models\TransactionDay;
use App\Models\ClearanceFile;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class RegistrarDashboardController extends Controller
{
    public function index()
    {
        $admin = Auth::guard('registrar_admin')->user();
        
        // Get statistics - exclude temporary department request users
        $totalUsers = User::where('student_number', 'not like', 'DEPT-%')->count();
        $usersWithCredentials = User::where('student_number', 'not like', 'DEPT-%')
                                    ->whereNotNull('uploaded_credentials')->count();
        
        // Count pending document requests
        $pendingRequests = \App\Models\DocumentRequest::where('status', 'pending')->count();
        
        // Get dashboard data
        $announcement = Announcement::where('is_published', true)->first();
        $transactionDays = TransactionDay::where('is_published', true)->get();
        
        $stats = [
            'total_users' => $totalUsers,
            'users_with_credentials' => $usersWithCredentials,
            'pending_requests' => $pendingRequests,
        ];
        
        return view('admin.dashboard', compact('admin', 'stats', 'announcement', 'transactionDays'));
    }

    public function account()
    {
        $admin = Auth::guard('registrar_admin')->user();
        return view('admin.account', compact('admin'));
    }

    public function updateAccount(Request $request)
    {
        $admin = Auth::guard('registrar_admin')->user();
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:registrar_admins,email,' . $admin->id,
            'employee_id' => 'required|string|max:255|unique:registrar_admins,employee_id,' . $admin->id,
            'profile_picture' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->only(['name', 'email', 'employee_id']);

        // Handle profile picture upload
        if ($request->hasFile('profile_picture')) {
            // Delete old profile picture if exists
            if ($admin->profile_picture && Storage::disk('public')->exists($admin->profile_picture)) {
                Storage::disk('public')->delete($admin->profile_picture);
            }

            // Store new profile picture
            $profilePicture = $request->file('profile_picture');
            $filename = 'admin_' . $admin->id . '_' . time() . '.' . $profilePicture->getClientOriginalExtension();
            $path = $profilePicture->storeAs('profile_pictures', $filename, 'public');
            $data['profile_picture'] = $path;
        }

        $admin->update($data);

        return redirect()->route('admin.account')
            ->with('success', 'Account updated successfully.');
    }

    public function updatePassword(Request $request)
    {
        $admin = Auth::guard('registrar_admin')->user();
        
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|min:8|confirmed',
            'password_confirmation' => 'required',
        ], [
            'current_password.required' => 'Current password is required.',
            'password.required' => 'New password is required.',
            'password.min' => 'New password must be at least 8 characters.',
            'password.confirmed' => 'Password confirmation does not match.',
            'password_confirmation.required' => 'Password confirmation is required.',
        ]);

        // Verify current password
        if (!Hash::check($request->current_password, $admin->password)) {
            return back()->withErrors(['current_password' => 'The current password is incorrect.']);
        }

        // Update password
        $admin->update([
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('admin.account')
            ->with('success', 'Password updated successfully.');
    }

    public function updateAnnouncement(Request $request)
    {
        $request->validate([
            'content' => 'required|string|max:2000',
        ]);

        // Unpublish all existing announcements
        Announcement::where('is_published', true)->update(['is_published' => false]);

        // Create new announcement
        Announcement::create([
            'content' => $request->content,
            'is_published' => true,
        ]);

        return redirect()->route('admin.dashboard')
            ->with('success', 'Announcement updated successfully.');
    }

    public function updateTransactionDays(Request $request)
    {
        $request->validate([
            'days' => 'required|array',
            'days.*.day' => 'required|string',
            'days.*.time' => 'required|string',
        ]);

        // Unpublish all existing transaction days
        TransactionDay::where('is_published', true)->update(['is_published' => false]);

        // Create new transaction days
        foreach ($request->days as $dayData) {
            TransactionDay::create([
                'day' => $dayData['day'],
                'time' => $dayData['time'],
                'is_published' => true,
            ]);
        }

        return redirect()->route('admin.dashboard')
            ->with('success', 'Transaction days updated successfully.');
    }

    public function clearanceFiles()
    {
        $admin = Auth::guard('registrar_admin')->user();
        $clearanceFiles = ClearanceFile::orderBy('created_at', 'desc')->get();
        
        return view('admin.clearance-files', compact('admin', 'clearanceFiles'));
    }

    public function uploadClearanceFile(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'clearance_file' => 'required|file|mimes:pdf,doc,docx|max:10240', // Max 10MB - PDF or Word documents
        ]);

        if ($request->hasFile('clearance_file')) {
            $file = $request->file('clearance_file');
            $filename = 'clearance_' . time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('clearance_files', $filename, 'public');

            ClearanceFile::create([
                'title' => $request->title,
                'file_path' => $path,
                'file_name' => $file->getClientOriginalName(),
                'file_size' => $file->getSize(),
                'mime_type' => $file->getMimeType(),
                'is_active' => true,
            ]);

            return redirect()->route('admin.clearance-files.index')
                ->with('success', 'Clearance file uploaded successfully.');
        }

        return redirect()->route('admin.clearance-files.index')
            ->with('error', 'Failed to upload clearance file.');
    }

    public function deleteClearanceFile(ClearanceFile $clearanceFile)
    {
        // Delete file from storage
        if (Storage::disk('public')->exists($clearanceFile->file_path)) {
            Storage::disk('public')->delete($clearanceFile->file_path);
        }

        // Delete record from database
        $clearanceFile->delete();

        return redirect()->route('admin.clearance-files.index')
            ->with('success', 'Clearance file deleted successfully.');
    }
    
    public function documentRequestsWithClearance()
    {
        // Get all document requests with their clearance uploads
        $documentRequests = \App\Models\DocumentRequest::with(['user', 'clearanceUploads', 'departmentApprovals.departmentAccount.department'])
            ->whereHas('clearanceUploads')
            ->orderBy('created_at', 'desc')
            ->paginate(20);
            
        return view('admin.document-requests-clearance', compact('documentRequests'));
    }
    
    public function approveRequest(Request $request, $id)
    {
        $request->validate([
            'admin_notes' => 'nullable|string|max:500'
        ]);
        
        $documentRequest = \App\Models\DocumentRequest::findOrFail($id);
        $documentRequest->update([
            'status' => 'approved',
            'admin_notes' => $request->admin_notes
        ]);

        // Send notification to student
        $notificationMessage = 'Your document request #' . $documentRequest->request_number . ' has been approved.';
        
        $notification = \App\Models\Notification::create([
            'user_id' => $documentRequest->user_id,
            'type' => 'request_approved',
            'title' => 'Document Request Approved',
            'message' => $notificationMessage,
            'data' => [
                'request_id' => $documentRequest->id,
                'request_number' => $documentRequest->request_number
            ]
        ]);

        // Send email notification to Google-connected users
        $user = $documentRequest->user;
        if ($user) {
            \App\Services\NotificationService::sendEmailNotificationToGoogleUser(
                $user,
                $documentRequest,
                'approved',
                'Document Request Approved',
                $notification->message,
                $notification->data ?? []
            );
        }
        
        return redirect()->route('admin.document-requests-clearance.index')
            ->with('success', 'Document request approved successfully.');
    }
    
    public function rejectRequest(Request $request, $id)
    {
        $request->validate([
            'admin_notes' => 'required|string|max:500'
        ]);
        
        $documentRequest = \App\Models\DocumentRequest::findOrFail($id);
        $documentRequest->update([
            'status' => 'rejected',
            'admin_notes' => $request->admin_notes
        ]);

        // Send notification to student with rejection reason
        $notification = \App\Models\Notification::create([
            'user_id' => $documentRequest->user_id,
            'type' => 'request_rejected',
            'title' => 'Document Request Rejected',
            'message' => 'Your document request #' . $documentRequest->request_number . ' has been rejected. Reason: ' . $request->admin_notes . ' Please review the requirements and submit a new request if needed.',
            'data' => [
                'request_id' => $documentRequest->id,
                'request_number' => $documentRequest->request_number,
                'rejection_reason' => $request->admin_notes
            ]
        ]);

        // Send email notification to Google-connected users
        $user = $documentRequest->user;
        if ($user) {
            \App\Services\NotificationService::sendEmailNotificationToGoogleUser(
                $user,
                $documentRequest,
                'rejected',
                'Document Request Rejected',
                $notification->message,
                $notification->data ?? []
            );
        }
        
        return redirect()->route('admin.document-requests-clearance.index')
            ->with('success', 'Document request rejected successfully. Student has been notified.');
    }
    
    public function approveClearance(Request $request, $id)
    {
        $request->validate([
            'admin_notes' => 'nullable|string|max:500'
        ]);
        
        $clearanceUpload = \App\Models\StudentClearanceUpload::findOrFail($id);
        $clearanceUpload->update([
            'status' => 'approved',
            'admin_notes' => $request->admin_notes
        ]);
        
        return redirect()->route('admin.document-requests-clearance.index')
            ->with('success', 'Clearance document approved successfully.');
    }
    
    public function rejectClearance(Request $request, $id)
    {
        $request->validate([
            'admin_notes' => 'required|string|max:500'
        ]);
        
        $clearanceUpload = \App\Models\StudentClearanceUpload::findOrFail($id);
        $clearanceUpload->update([
            'status' => 'rejected',
            'admin_notes' => $request->admin_notes
        ]);

        // Send notification to student about clearance rejection
        Notification::create([
            'user_id' => $clearanceUpload->user_id,
            'type' => 'clearance_rejected',
            'title' => 'Clearance Document Rejected',
            'message' => 'Your clearance document has been rejected. Reason: ' . $request->admin_notes . ' Please review the requirements and upload a new clearance document if needed.',
            'data' => [
                'clearance_upload_id' => $clearanceUpload->id,
                'rejection_reason' => $request->admin_notes
            ]
        ]);
        
        return redirect()->route('admin.document-requests-clearance.index')
            ->with('success', 'Clearance document rejected successfully. Student has been notified.');
    }
    
    public function reports(Request $request)
    {
        $admin = Auth::guard('registrar_admin')->user();
        
        // Get date range from request or default to current month
        $startDate = $request->get('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->endOfMonth()->format('Y-m-d'));
        $departmentId = $request->get('department_id');
        $selectedUsers = $request->get('selected_users', []);
        $documentType = $request->get('document_type');
        
        // Get all departments for the filter dropdown (only academic/campus departments, not neutral)
        $departments = \App\Models\Department::where('is_active', true)
            ->where('department_type', 'academic')
            ->orderBy('name')
            ->get();
        
        // Get all active student documents for filtering
        $documents = \App\Models\Document::active()->forStudents()->ordered()->get();
        
        // Get students for the selected department (or all if no department selected)
        $studentsQuery = User::where('student_number', 'not like', 'DEPT-%');
        if ($departmentId) {
            $studentsQuery->where('department_id', $departmentId);
        }
        $students = $studentsQuery->orderBy('name')->get();
        
        // Build the base query for document requests
        $baseQuery = \App\Models\DocumentRequest::whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
        
        // Filter by department if selected
        if ($departmentId) {
            $baseQuery->whereHas('user', function($q) use ($departmentId) {
                $q->where('department_id', $departmentId);
            });
        }
        
        // Filter by selected users if any
        if (!empty($selectedUsers) && is_array($selectedUsers)) {
            $baseQuery->whereIn('user_id', $selectedUsers);
        }
        
        // Filter by document type if selected
        if ($documentType) {
            $baseQuery->where(function($q) use ($documentType) {
                $q->whereRaw("requested_documents LIKE ?", ['%"' . $documentType . '"%']);
            });
        }
        
        // Get document requests statistics
        $totalRequests = (clone $baseQuery)->count();
        $successfulRequests = (clone $baseQuery)->whereIn('status', ['approved', 'cleared'])->count();
        $rejectedRequests = (clone $baseQuery)->where('status', 'rejected')->count();
        $pendingRequests = (clone $baseQuery)->where('status', 'pending')->count();
        
        // Calculate success rate
        $successRate = $totalRequests > 0 ? round(($successfulRequests / $totalRequests) * 100, 2) : 0;
        
        // Get daily statistics for the selected period
        $dailyStatsQuery = \App\Models\DocumentRequest::whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
        if ($departmentId) {
            $dailyStatsQuery->whereHas('user', function($q) use ($departmentId) {
                $q->where('department_id', $departmentId);
            });
        }
        if (!empty($selectedUsers) && is_array($selectedUsers)) {
            $dailyStatsQuery->whereIn('user_id', $selectedUsers);
        }
        if ($documentType) {
            $dailyStatsQuery->where(function($q) use ($documentType) {
                $q->whereRaw("requested_documents LIKE ?", ['%"' . $documentType . '"%']);
            });
        }
        $dailyStats = $dailyStatsQuery->selectRaw('DATE(created_at) as date, COUNT(*) as total, 
                        SUM(CASE WHEN status IN ("approved", "cleared") THEN 1 ELSE 0 END) as successful,
                        SUM(CASE WHEN status = "rejected" THEN 1 ELSE 0 END) as rejected,
                        SUM(CASE WHEN status = "pending" THEN 1 ELSE 0 END) as pending')
            ->groupBy('date')
            ->orderBy('date')
            ->get();
        
        // Get top requested documents
        $topDocsQuery = \App\Models\DocumentRequest::whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
        if ($departmentId) {
            $topDocsQuery->whereHas('user', function($q) use ($departmentId) {
                $q->where('department_id', $departmentId);
            });
        }
        if (!empty($selectedUsers) && is_array($selectedUsers)) {
            $topDocsQuery->whereIn('user_id', $selectedUsers);
        }
        if ($documentType) {
            $topDocsQuery->where(function($q) use ($documentType) {
                $q->whereRaw("requested_documents LIKE ?", ['%"' . $documentType . '"%']);
            });
        }
        $topDocuments = $topDocsQuery->get()
            ->flatMap(function($request) {
                return $request->requested_documents ? array_keys($request->requested_documents) : [];
            })
            ->countBy()
            ->sortDesc()
            ->take(5);
        
        return view('admin.reports', compact(
            'admin', 'startDate', 'endDate', 'totalRequests', 'successfulRequests', 
            'rejectedRequests', 'pendingRequests', 'successRate', 'dailyStats', 'topDocuments',
            'departments', 'students', 'departmentId', 'selectedUsers', 'documents', 'documentType'
        ));
    }
    
    public function downloadReports(Request $request)
    {
        $startDate = $request->get('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->endOfMonth()->format('Y-m-d'));
        
        // Get the same data as reports method
        $totalRequests = \App\Models\DocumentRequest::whereBetween('created_at', [$startDate, $endDate])->count();
        $successfulRequests = \App\Models\DocumentRequest::whereBetween('created_at', [$startDate, $endDate])
            ->whereIn('status', ['approved', 'cleared'])->count();
        $rejectedRequests = \App\Models\DocumentRequest::whereBetween('created_at', [$startDate, $endDate])
            ->where('status', 'rejected')->count();
        $pendingRequests = \App\Models\DocumentRequest::whereBetween('created_at', [$startDate, $endDate])
            ->where('status', 'pending')->count();
        
        $successRate = $totalRequests > 0 ? round(($successfulRequests / $totalRequests) * 100, 2) : 0;
        
        $dailyStats = \App\Models\DocumentRequest::whereBetween('created_at', [$startDate, $endDate])
            ->selectRaw('DATE(created_at) as date, COUNT(*) as total, 
                        SUM(CASE WHEN status IN ("approved", "cleared") THEN 1 ELSE 0 END) as successful,
                        SUM(CASE WHEN status = "rejected" THEN 1 ELSE 0 END) as rejected,
                        SUM(CASE WHEN status = "pending" THEN 1 ELSE 0 END) as pending')
            ->groupBy('date')
            ->orderBy('date')
            ->get();
        
        // Generate CSV content
        $csvContent = "Date,Total Requests,Successful,Rejected,Pending\n";
        foreach ($dailyStats as $stat) {
            $csvContent .= $stat->date . "," . $stat->total . "," . $stat->successful . "," . $stat->rejected . "," . $stat->pending . "\n";
        }
        
        $filename = 'reports_' . $startDate . '_to_' . $endDate . '.csv';
        
        return response($csvContent)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }

    public function printReport(Request $request)
    {
        $admin = Auth::guard('registrar_admin')->user();
        $startDate = $request->get('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->endOfMonth()->format('Y-m-d'));
        $departmentId = $request->get('department_id');
        $selectedUsers = $request->get('selected_users', []);
        $documentType = $request->get('document_type');
        
        // Get department name for display
        $departmentName = null;
        if ($departmentId) {
            $department = \App\Models\Department::find($departmentId);
            $departmentName = $department ? $department->name : null;
        }
        
        // Get document type name for display
        $documentTypeName = null;
        if ($documentType) {
            $doc = \App\Models\Document::where('key', $documentType)->first();
            $documentTypeName = $doc ? $doc->name : $documentType;
        }
        
        // Build the base query for document requests
        $baseQuery = \App\Models\DocumentRequest::whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
        
        // Filter by department if selected
        if ($departmentId) {
            $baseQuery->whereHas('user', function($q) use ($departmentId) {
                $q->where('department_id', $departmentId);
            });
        }
        
        // Filter by selected users if any
        if (!empty($selectedUsers) && is_array($selectedUsers)) {
            $baseQuery->whereIn('user_id', $selectedUsers);
        }
        
        // Filter by document type if selected
        if ($documentType) {
            $baseQuery->where(function($q) use ($documentType) {
                $q->whereRaw("requested_documents LIKE ?", ['%"' . $documentType . '"%']);
            });
        }
        
        // Get statistics
        $totalRequests = (clone $baseQuery)->count();
        $successfulRequests = (clone $baseQuery)->whereIn('status', ['approved', 'cleared'])->count();
        $rejectedRequests = (clone $baseQuery)->where('status', 'rejected')->count();
        $pendingRequests = (clone $baseQuery)->where('status', 'pending')->count();
        
        $successRate = $totalRequests > 0 ? round(($successfulRequests / $totalRequests) * 100, 2) : 0;
        
        // Get document requests for the period
        $requestsQuery = \App\Models\DocumentRequest::with('user')
            ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
        if ($departmentId) {
            $requestsQuery->whereHas('user', function($q) use ($departmentId) {
                $q->where('department_id', $departmentId);
            });
        }
        if (!empty($selectedUsers) && is_array($selectedUsers)) {
            $requestsQuery->whereIn('user_id', $selectedUsers);
        }
        if ($documentType) {
            $requestsQuery->where(function($q) use ($documentType) {
                $q->whereRaw("requested_documents LIKE ?", ['%"' . $documentType . '"%']);
            });
        }
        $requests = $requestsQuery->orderBy('created_at', 'desc')->get();
        
        // Get top documents
        $topDocsQuery = \App\Models\DocumentRequest::whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
        if ($departmentId) {
            $topDocsQuery->whereHas('user', function($q) use ($departmentId) {
                $q->where('department_id', $departmentId);
            });
        }
        if (!empty($selectedUsers) && is_array($selectedUsers)) {
            $topDocsQuery->whereIn('user_id', $selectedUsers);
        }
        if ($documentType) {
            $topDocsQuery->where(function($q) use ($documentType) {
                $q->whereRaw("requested_documents LIKE ?", ['%"' . $documentType . '"%']);
            });
        }
        $topDocuments = $topDocsQuery->get()
            ->flatMap(function ($request) {
                return collect($request->requested_documents)->keys();
            })
            ->countBy()
            ->sortDesc()
            ->take(10);
        
        return view('admin.report-print', compact(
            'admin',
            'startDate',
            'endDate',
            'totalRequests',
            'successfulRequests',
            'rejectedRequests',
            'pendingRequests',
            'successRate',
            'requests',
            'topDocuments',
            'departmentName',
            'documentTypeName'
        ));
    }

    public function downloadPDF(Request $request)
    {
        $admin = Auth::guard('registrar_admin')->user();
        $startDate = $request->get('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->endOfMonth()->format('Y-m-d'));
        $departmentId = $request->get('department_id');
        $selectedUsers = $request->get('selected_users', []);
        $documentType = $request->get('document_type');
        
        // Get department name for display
        $departmentName = null;
        if ($departmentId) {
            $department = \App\Models\Department::find($departmentId);
            $departmentName = $department ? $department->name : null;
        }
        
        // Get document type name for display
        $documentTypeName = null;
        if ($documentType) {
            $doc = \App\Models\Document::where('key', $documentType)->first();
            $documentTypeName = $doc ? $doc->name : $documentType;
        }
        
        // Build the base query for document requests
        $baseQuery = \App\Models\DocumentRequest::whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
        
        // Filter by department if selected
        if ($departmentId) {
            $baseQuery->whereHas('user', function($q) use ($departmentId) {
                $q->where('department_id', $departmentId);
            });
        }
        
        // Filter by selected users if any
        if (!empty($selectedUsers) && is_array($selectedUsers)) {
            $baseQuery->whereIn('user_id', $selectedUsers);
        }
        
        // Filter by document type if selected
        if ($documentType) {
            $baseQuery->where(function($q) use ($documentType) {
                $q->whereRaw("requested_documents LIKE ?", ['%"' . $documentType . '"%']);
            });
        }
        
        // Get statistics
        $totalRequests = (clone $baseQuery)->count();
        $successfulRequests = (clone $baseQuery)->whereIn('status', ['approved', 'cleared'])->count();
        $rejectedRequests = (clone $baseQuery)->where('status', 'rejected')->count();
        $pendingRequests = (clone $baseQuery)->where('status', 'pending')->count();
        
        $successRate = $totalRequests > 0 ? round(($successfulRequests / $totalRequests) * 100, 2) : 0;
        
        // Get document requests for the period
        $requestsQuery = \App\Models\DocumentRequest::with('user')
            ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
        if ($departmentId) {
            $requestsQuery->whereHas('user', function($q) use ($departmentId) {
                $q->where('department_id', $departmentId);
            });
        }
        if (!empty($selectedUsers) && is_array($selectedUsers)) {
            $requestsQuery->whereIn('user_id', $selectedUsers);
        }
        if ($documentType) {
            $requestsQuery->where(function($q) use ($documentType) {
                $q->whereRaw("requested_documents LIKE ?", ['%"' . $documentType . '"%']);
            });
        }
        $requests = $requestsQuery->orderBy('created_at', 'desc')->get();
        
        // Get top documents
        $topDocsQuery = \App\Models\DocumentRequest::whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
        if ($departmentId) {
            $topDocsQuery->whereHas('user', function($q) use ($departmentId) {
                $q->where('department_id', $departmentId);
            });
        }
        if (!empty($selectedUsers) && is_array($selectedUsers)) {
            $topDocsQuery->whereIn('user_id', $selectedUsers);
        }
        if ($documentType) {
            $topDocsQuery->where(function($q) use ($documentType) {
                $q->whereRaw("requested_documents LIKE ?", ['%"' . $documentType . '"%']);
            });
        }
        $topDocuments = $topDocsQuery->get()
            ->flatMap(function ($request) {
                return collect($request->requested_documents)->keys();
            })
            ->countBy()
            ->sortDesc()
            ->take(10);
        
        $pdf = Pdf::loadView('admin.report-print', compact(
            'admin',
            'startDate',
            'endDate',
            'totalRequests',
            'successfulRequests',
            'rejectedRequests',
            'pendingRequests',
            'successRate',
            'requests',
            'topDocuments',
            'departmentName',
            'documentTypeName'
        ));
        
        $pdf->setPaper('a4', 'portrait');
        
        $filename = 'report_' . $startDate . '_to_' . $endDate . '.pdf';
        
        return $pdf->download($filename);
    }

    public function selectStudents(Request $request)
    {
        $admin = Auth::guard('registrar_admin')->user();
        
        // Get all academic departments
        $departments = \App\Models\Department::where('is_active', true)
            ->where('department_type', 'academic')
            ->orderBy('name')
            ->get();
        
        // Get all active student documents for filtering
        $documents = \App\Models\Document::active()->forStudents()->ordered()->get();
        
        return view('admin.reports-select-students', compact('admin', 'departments', 'documents'));
    }

    public function getStudentsByDepartment(Request $request)
    {
        $departmentId = $request->get('department_id');
        
        $query = User::where('student_number', 'not like', 'DEPT-%');
        
        if ($departmentId) {
            $query->where('department_id', $departmentId);
        }
        
        $students = $query->orderBy('name')->get(['id', 'name', 'student_number', 'email']);
        
        return response()->json($students);
    }

    public function studentReport(Request $request)
    {
        $admin = Auth::guard('registrar_admin')->user();
        $startDate = $request->get('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->format('Y-m-d'));
        $departmentId = $request->get('department_id');
        $selectedUsers = $request->get('selected_users', []);
        $documentType = $request->get('document_type');
        
        // Get department name for display
        $departmentName = 'All Departments';
        if ($departmentId) {
            $department = \App\Models\Department::find($departmentId);
            $departmentName = $department ? $department->name : 'All Departments';
        }
        
        // Get document type name for display
        $documentTypeName = 'All Documents';
        if ($documentType) {
            $doc = \App\Models\Document::where('key', $documentType)->first();
            $documentTypeName = $doc ? $doc->name : $documentType;
        }
        
        // Get selected students info
        $selectedStudentsInfo = [];
        if (!empty($selectedUsers) && is_array($selectedUsers)) {
            $selectedStudentsInfo = User::whereIn('id', $selectedUsers)->get(['id', 'name', 'student_number', 'email']);
        }
        
        // Build the base query for document requests
        $baseQuery = \App\Models\DocumentRequest::whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
        
        // Filter by department if selected
        if ($departmentId) {
            $baseQuery->whereHas('user', function($q) use ($departmentId) {
                $q->where('department_id', $departmentId);
            });
        }
        
        // Filter by selected users if any
        if (!empty($selectedUsers) && is_array($selectedUsers)) {
            $baseQuery->whereIn('user_id', $selectedUsers);
        }
        
        // Filter by document type if selected
        if ($documentType) {
            $baseQuery->where(function($q) use ($documentType) {
                $q->whereRaw("requested_documents LIKE ?", ['%"' . $documentType . '"%']);
            });
        }
        
        // Get statistics
        $totalRequests = (clone $baseQuery)->count();
        $successfulRequests = (clone $baseQuery)->whereIn('status', ['approved', 'cleared'])->count();
        $rejectedRequests = (clone $baseQuery)->where('status', 'rejected')->count();
        $pendingRequests = (clone $baseQuery)->where('status', 'pending')->count();
        
        $successRate = $totalRequests > 0 ? round(($successfulRequests / $totalRequests) * 100, 2) : 0;
        
        // Get document requests for the period
        $requestsQuery = \App\Models\DocumentRequest::with('user')
            ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
        if ($departmentId) {
            $requestsQuery->whereHas('user', function($q) use ($departmentId) {
                $q->where('department_id', $departmentId);
            });
        }
        if (!empty($selectedUsers) && is_array($selectedUsers)) {
            $requestsQuery->whereIn('user_id', $selectedUsers);
        }
        if ($documentType) {
            $requestsQuery->where(function($q) use ($documentType) {
                $q->whereRaw("requested_documents LIKE ?", ['%"' . $documentType . '"%']);
            });
        }
        $requests = $requestsQuery->orderBy('created_at', 'desc')->get();
        
        // Get top documents
        $topDocsQuery = \App\Models\DocumentRequest::whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
        if ($departmentId) {
            $topDocsQuery->whereHas('user', function($q) use ($departmentId) {
                $q->where('department_id', $departmentId);
            });
        }
        if (!empty($selectedUsers) && is_array($selectedUsers)) {
            $topDocsQuery->whereIn('user_id', $selectedUsers);
        }
        $topDocuments = $topDocsQuery->get()
            ->flatMap(function ($request) {
                return collect($request->requested_documents)->keys();
            })
            ->countBy()
            ->sortDesc()
            ->take(10);
        
        // Get daily statistics
        $dailyStatsQuery = \App\Models\DocumentRequest::whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
        if ($departmentId) {
            $dailyStatsQuery->whereHas('user', function($q) use ($departmentId) {
                $q->where('department_id', $departmentId);
            });
        }
        if (!empty($selectedUsers) && is_array($selectedUsers)) {
            $dailyStatsQuery->whereIn('user_id', $selectedUsers);
        }
        $dailyStats = $dailyStatsQuery->selectRaw('DATE(created_at) as date, COUNT(*) as total, 
                        SUM(CASE WHEN status IN ("approved", "cleared") THEN 1 ELSE 0 END) as successful,
                        SUM(CASE WHEN status = "rejected" THEN 1 ELSE 0 END) as rejected,
                        SUM(CASE WHEN status = "pending" THEN 1 ELSE 0 END) as pending')
            ->groupBy('date')
            ->orderBy('date')
            ->get();
        
        return view('admin.reports-student-view', compact(
            'admin',
            'startDate',
            'endDate',
            'departmentName',
            'selectedStudentsInfo',
            'totalRequests',
            'successfulRequests',
            'rejectedRequests',
            'pendingRequests',
            'successRate',
            'requests',
            'topDocuments',
            'dailyStats',
            'departmentId',
            'selectedUsers',
            'documentType',
            'documentTypeName'
        ));
    }

    public function broadcastNotification(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'message' => 'required|string|max:2000',
        ]);

        $admin = Auth::guard('registrar_admin')->user();

        // Fetch all student users (excluding department temp users)
        $users = User::where('student_number', 'not like', 'DEPT-%')->get();

        // Create notifications in chunks to avoid memory issues
        $now = now();
        $batch = [];
        foreach ($users as $user) {
            $batch[] = [
                'user_id' => $user->id,
                'type' => 'admin_broadcast',
                'title' => $request->title,
                'message' => $request->message,
                'is_read' => false,
                'data' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        if (!empty($batch)) {
            // Insert in chunks of 1000 for scalability
            foreach (array_chunk($batch, 1000) as $chunk) {
                DB::table('notifications')->insert($chunk);
            }
        }

        // Send email notifications to users with verified email addresses
        $verifiedUsers = $users->filter(function($user) {
            return $user->email_verified_at && $user->email;
        });

        foreach ($verifiedUsers as $user) {
            \App\Services\NotificationService::sendDirectMessageEmail(
                $user,
                $request->title,
                $request->message,
                $admin->name,
                'Admin'
            );
        }

        return redirect()->route('admin.messages')
            ->with('success', 'Notification sent to all students. Email sent to ' . $verifiedUsers->count() . ' students with verified email addresses.');
    }

    public function messages()
    {
        $admin = Auth::guard('registrar_admin')->user();
        // Exclude temporary department request users
        $users = User::where('student_number', 'not like', 'DEPT-%')
            ->orderBy('name')
            ->select('id', 'name', 'email', 'phone', 'student_number', 'profile_picture', 'uploaded_credentials')
            ->paginate(15);
        return view('admin.messages', compact('admin', 'users'));
    }

    public function sendDirectMessage(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'title' => 'required|string|max:255',
            'message' => 'required|string|max:2000',
        ]);

        $user = User::find($request->user_id);
        $admin = Auth::guard('registrar_admin')->user();

        Notification::create([
            'user_id' => $request->user_id,
            'type' => 'admin_direct',
            'title' => $request->title,
            'message' => $request->message,
            'is_read' => false,
            'data' => null,
        ]);

        // Send email notification if user has Google account connected
        \App\Services\NotificationService::sendDirectMessageEmail(
            $user,
            $request->title,
            $request->message,
            $admin->name,
            'Admin'
        );

        return redirect()->route('admin.messages')->with('success', 'Message sent to the selected student.');
    }
}