<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\DocumentRequest;
use App\Models\StudentClearanceUpload;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class DocumentRequestController extends Controller
{
    public function index(Request $request)
    {
        // Get all document requests with their clearance uploads, excluding draft requests
        $query = DocumentRequest::with(['user', 'clearanceUploads', 'departmentApprovals.departmentAccount.department'])
            ->where('status', '!=', 'draft');
            
        // Filter by request type if specified
        if ($request->has('type') && $request->type !== 'all') {
            if ($request->type === 'student') {
                $query->where('requested_by', 'student');
            } elseif ($request->type === 'department') {
                $query->where('requested_by', 'department');
            }
        }
        
        // Filter by status if specified
        if ($request->has('status') && $request->status !== 'all') {
            if ($request->status === 'approved') {
                // Include both 'approved' and 'approved_scheduled'
                $query->whereIn('status', ['approved', 'approved_scheduled']);
            } else {
                $query->where('status', $request->status);
            }
        }
        
        // Search functionality
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('request_number', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('first_name', 'like', "%{$search}%")
                  ->orWhere('surname', 'like', "%{$search}%")
                  ->orWhere('student_number', 'like', "%{$search}%")
                  ->orWhereHas('user', function($userQuery) use ($search) {
                      $userQuery->where('name', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%")
                                ->orWhere('first_name', 'like', "%{$search}%")
                                ->orWhere('last_name', 'like', "%{$search}%");
                  });
            });
        }
        
        $documentRequests = $query->orderBy('created_at', 'desc')->paginate(10)->withQueryString();
            
        return view('admin.document-requests.index', compact('documentRequests'));
    }

    public function show(User $user)
    {
        $uploadedFiles = $user->uploaded_credentials ? json_decode($user->uploaded_credentials, true) : [];
        return view('admin.document-requests.show', compact('user', 'uploadedFiles'));
    }
    
    public function getDetails($id)
    {
        $documentRequest = DocumentRequest::with(['user', 'clearanceUploads', 'departmentApprovals.departmentAccount.department'])
            ->findOrFail($id);
            
        $html = view('admin.document-requests.details', compact('documentRequest'))->render();
        
        return response()->json(['html' => $html]);
    }
    
    public function view($id)
    {
        $documentRequest = DocumentRequest::with(['user', 'clearanceUploads', 'departmentApprovals.departmentAccount.department'])
            ->findOrFail($id);
            
        return view('admin.document-requests.view', compact('documentRequest'));
    }

    public function process(Request $request, User $user)
    {
        // This will be implemented when we create the document requests system
        // For now, we'll just show a success message
        return redirect()->route('admin.document-requests.index')
            ->with('success', 'Document request processed successfully.');
    }
    
    public function approveRequest(Request $request, $id)
    {
        $request->validate([
            'admin_notes' => 'nullable|string|max:500'
        ]);
        
        $documentRequest = DocumentRequest::findOrFail($id);
        $documentRequest->update([
            'status' => 'approved',
            'admin_notes' => $request->admin_notes
        ]);

        // Send notification to student
        $notificationMessage = 'Your document request #' . $documentRequest->request_number . ' has been approved.';
        
        $notification = Notification::create([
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
        
        // Send notification to department account if this is a department request
        if ($documentRequest->requested_by === 'department' && $documentRequest->department_account_id) {
            $departmentAccount = \App\Models\DepartmentAccount::find($documentRequest->department_account_id);
            if ($departmentAccount) {
                \App\Services\NotificationService::notifyDepartmentRequestStatusChange(
                    $departmentAccount,
                    $documentRequest,
                    'approved',
                    Auth::guard('registrar_admin')->user()->name
                );
            }
        }
        
        return redirect()->route('admin.document-requests.index')
            ->with('success', 'Document request approved successfully.');
    }
    
    public function rejectRequest(Request $request, $id)
    {
        $request->validate([
            'admin_notes' => 'required|string|max:500'
        ]);
        
        $documentRequest = DocumentRequest::findOrFail($id);
        $documentRequest->update([
            'status' => 'rejected',
            'admin_notes' => $request->admin_notes
        ]);

        // Send notification to student with rejection reason
        $notification = Notification::create([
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
        
        // Send notification to department account if this is a department request
        if ($documentRequest->requested_by === 'department' && $documentRequest->department_account_id) {
            $departmentAccount = \App\Models\DepartmentAccount::find($documentRequest->department_account_id);
            if ($departmentAccount) {
                \App\Services\NotificationService::notifyDepartmentRequestStatusChange(
                    $departmentAccount,
                    $documentRequest,
                    'rejected',
                    Auth::guard('registrar_admin')->user()->name
                );
            }
        }
        
        return redirect()->route('admin.document-requests.index')
            ->with('success', 'Document request rejected successfully. Student has been notified.');
    }
    
    public function approveClearance(Request $request, $id)
    {
        $request->validate([
            'admin_notes' => 'nullable|string|max:500'
        ]);
        
        $clearanceUpload = StudentClearanceUpload::findOrFail($id);
        $clearanceUpload->update([
            'status' => 'approved',
            'admin_notes' => $request->admin_notes
        ]);
        
        return redirect()->route('admin.document-requests.index')
            ->with('success', 'Clearance document approved successfully.');
    }
    
    public function rejectClearance(Request $request, $id)
    {
        $request->validate([
            'admin_notes' => 'required|string|max:500'
        ]);
        
        $clearanceUpload = StudentClearanceUpload::findOrFail($id);
        $clearanceUpload->update([
            'status' => 'rejected',
            'admin_notes' => $request->admin_notes
        ]);

        // Send notification to student about clearance rejection
        $notification = Notification::create([
            'user_id' => $clearanceUpload->user_id,
            'type' => 'clearance_rejected',
            'title' => 'Clearance Document Rejected',
            'message' => 'Your clearance document has been rejected. Reason: ' . $request->admin_notes . ' Please review the requirements and upload a new clearance document if needed.',
            'data' => [
                'clearance_upload_id' => $clearanceUpload->id,
                'rejection_reason' => $request->admin_notes
            ]
        ]);

        // Send email notification to Google-connected users
        $user = $clearanceUpload->user;
        if ($user) {
            $documentRequest = $clearanceUpload->documentRequest ?? null;
            if ($documentRequest) {
                \App\Services\NotificationService::sendEmailNotificationToGoogleUser(
                    $user,
                    $documentRequest,
                    'rejected',
                    'Clearance Document Rejected',
                    $notification->message,
                    $notification->data ?? []
                );
            }
        }
        
        return redirect()->route('admin.document-requests.index')
            ->with('success', 'Clearance document rejected successfully. Student has been notified.');
    }

    public function approveRequestAndClearance($id)
    {
        $documentRequest = DocumentRequest::with('clearanceUploads')->findOrFail($id);
        
        // Approve the document request
        $documentRequest->update([
            'status' => 'approved',
            'admin_notes' => 'Request and all clearance files approved.'
        ]);

        // Approve all associated clearance uploads
        foreach ($documentRequest->clearanceUploads as $clearanceUpload) {
            $clearanceUpload->update([
                'status' => 'approved',
                'admin_notes' => 'Approved along with document request.'
            ]);
        }

        // Send notification to student
        $notificationMessage = 'Your document request #' . $documentRequest->request_number . ' and all clearance files have been approved.';
        
        $notification = Notification::create([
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

        // Send notification to department account if this is a department request
        if ($documentRequest->requested_by === 'department' && $documentRequest->department_account_id) {
            $departmentAccount = \App\Models\DepartmentAccount::find($documentRequest->department_account_id);
            if ($departmentAccount) {
                \App\Services\NotificationService::notifyDepartmentRequestStatusChange(
                    $departmentAccount,
                    $documentRequest,
                    'approved',
                    Auth::guard('registrar_admin')->user()->name
                );
            }
        }

        return redirect()->route('admin.document-requests.index')
            ->with('success', 'Document request and all clearance files approved successfully.');
    }

    public function schedulePickup(Request $request, $id)
    {
        $request->validate([
            'pickup_date' => 'required|date|after:now',
            'pickup_instructions' => 'nullable|string|max:1000'
        ]);

        $documentRequest = DocumentRequest::with(['departmentApprovals.departmentAccount.department'])->findOrFail($id);
        
        // Update with pickup details (payment handled by Cashier)
        $documentRequest->update([
            'pickup_date' => $request->pickup_date,
            'pickup_instructions' => $request->pickup_instructions
        ]);

        // Check if payment is approved by cashier
        $cashierApproval = $documentRequest->departmentApprovals->first(function($approval) {
            return $approval->departmentAccount && 
                   $approval->departmentAccount->department && 
                   (in_array($approval->departmentAccount->department->code, ['CASHIER', 'CASH']) || 
                    str_contains(strtolower($approval->departmentAccount->department->name), 'cashier')) &&
                   $approval->status === 'approved';
        });
        $paymentStatus = $cashierApproval ? 'paid' : 'pending';

        // Send notification to student with pickup details
        $notificationMessage = 'Your document request #' . $documentRequest->request_number . ' has been approved and is ready for pickup on ' . $documentRequest->pickup_date->format('M d, Y \a\t g:i A') . '.';
        
        $notification = Notification::create([
            'user_id' => $documentRequest->user_id,
            'type' => 'pickup_scheduled',
            'title' => 'Document Ready for Pickup',
            'message' => $notificationMessage,
            'data' => [
                'request_id' => $documentRequest->id,
                'request_number' => $documentRequest->request_number,
                'pickup_date' => $documentRequest->pickup_date->format('Y-m-d H:i:s'),
                'payment_amount' => $documentRequest->payment_amount,
                'payment_status' => $paymentStatus,
                'pickup_instructions' => $documentRequest->pickup_instructions
            ]
        ]);

        // Send email notification to Google-connected users
        $user = $documentRequest->user;
        if ($user) {
            \App\Services\NotificationService::sendEmailNotificationToGoogleUser(
                $user,
                $documentRequest,
                'scheduled',
                'Document Ready for Pickup',
                $notification->message,
                $notification->data ?? []
            );
        }

        // Send notification to department account if this is a department request
        if ($documentRequest->requested_by === 'department' && $documentRequest->department_account_id) {
            $departmentAccount = \App\Models\DepartmentAccount::find($documentRequest->department_account_id);
            if ($departmentAccount) {
                \App\Services\NotificationService::notifyDepartmentRequestStatusChange(
                    $departmentAccount,
                    $documentRequest,
                    'scheduled',
                    Auth::guard('registrar_admin')->user()->name
                );
            }
        }

        return redirect()->route('admin.document-requests.index')
            ->with('success', 'Pickup scheduled successfully. Student has been notified.');
    }

    public function approveAndSchedule(Request $request, $id)
    {
        $request->validate([
            'pickup_date' => 'required|date|after:now',
            'pickup_instructions' => 'nullable|string|max:1000'
        ]);

        $documentRequest = DocumentRequest::with(['clearanceUploads', 'departmentApprovals.departmentAccount.department'])->findOrFail($id);
        
        // Approve the document request (payment handled by Cashier)
        $documentRequest->update([
            'status' => 'approved',
            'admin_notes' => 'Request and all clearance files approved.',
            'pickup_date' => $request->pickup_date,
            'pickup_instructions' => $request->pickup_instructions
        ]);

        // Approve all associated clearance uploads
        foreach ($documentRequest->clearanceUploads as $clearanceUpload) {
            $clearanceUpload->update([
                'status' => 'approved',
                'admin_notes' => 'Approved along with document request.'
            ]);
        }

        // Check if payment is approved by cashier
        $cashierApproval = $documentRequest->departmentApprovals->first(function($approval) {
            return $approval->departmentAccount && 
                   $approval->departmentAccount->department && 
                   (in_array($approval->departmentAccount->department->code, ['CASHIER', 'CASH']) || 
                    str_contains(strtolower($approval->departmentAccount->department->name), 'cashier')) &&
                   $approval->status === 'approved';
        });
        $paymentStatus = $cashierApproval ? 'paid' : 'pending';

        // Send notification to student with pickup details
        $notificationMessage = 'Your document request #' . $documentRequest->request_number . ' has been approved and is ready for pickup on ' . $documentRequest->pickup_date->format('M d, Y \a\t g:i A') . '.';
        
        $notification = Notification::create([
            'user_id' => $documentRequest->user_id,
            'type' => 'pickup_scheduled',
            'title' => 'Document Ready for Pickup',
            'message' => $notificationMessage,
            'data' => [
                'request_id' => $documentRequest->id,
                'request_number' => $documentRequest->request_number,
                'pickup_date' => $documentRequest->pickup_date->format('Y-m-d H:i:s'),
                'payment_amount' => $documentRequest->payment_amount,
                'payment_status' => $paymentStatus,
                'pickup_instructions' => $documentRequest->pickup_instructions
            ]
        ]);

        // Send email notification to Google-connected users
        $user = $documentRequest->user;
        if ($user) {
            \App\Services\NotificationService::sendEmailNotificationToGoogleUser(
                $user,
                $documentRequest,
                'approved_scheduled',
                'Document Ready for Pickup',
                $notification->message,
                $notification->data ?? []
            );
        }

        // Send notification to department account if this is a department request
        if ($documentRequest->requested_by === 'department' && $documentRequest->department_account_id) {
            $departmentAccount = \App\Models\DepartmentAccount::find($documentRequest->department_account_id);
            if ($departmentAccount) {
                \App\Services\NotificationService::notifyDepartmentRequestStatusChange(
                    $departmentAccount,
                    $documentRequest,
                    'approved_scheduled',
                    Auth::guard('registrar_admin')->user()->name
                );
            }
        }

        return redirect()->route('admin.document-requests.index')
            ->with('success', 'Document request approved and pickup scheduled successfully. Student has been notified.');
    }

    public function rejectRequestAndClearance(Request $request, $id)
    {
        $request->validate([
            'admin_notes' => 'required|string|max:1000'
        ]);

        $documentRequest = DocumentRequest::with('clearanceUploads')->findOrFail($id);
        
        // Reject the document request
        $documentRequest->update([
            'status' => 'rejected',
            'admin_notes' => $request->admin_notes
        ]);

        // Reject all associated clearance uploads
        foreach ($documentRequest->clearanceUploads as $clearanceUpload) {
            $clearanceUpload->update([
                'status' => 'rejected',
                'admin_notes' => 'Rejected along with document request: ' . $request->admin_notes
            ]);
        }

        // Send notification to student with rejection reason
        $notification = Notification::create([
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

        // Send notification to department account if this is a department request
        if ($documentRequest->requested_by === 'department' && $documentRequest->department_account_id) {
            $departmentAccount = \App\Models\DepartmentAccount::find($documentRequest->department_account_id);
            if ($departmentAccount) {
                \App\Services\NotificationService::notifyDepartmentRequestStatusChange(
                    $departmentAccount,
                    $documentRequest,
                    'rejected',
                    Auth::guard('registrar_admin')->user()->name
                );
            }
        }

        return redirect()->route('admin.document-requests.index')
            ->with('success', 'Document request and all clearance files rejected successfully. Student has been notified.');
    }

    public function markAsCleared($id)
    {
        $documentRequest = DocumentRequest::findOrFail($id);

        // Update the document request status to cleared
        $documentRequest->update([
            'status' => 'cleared',
            'admin_notes' => $documentRequest->admin_notes . ' (Payment received and cleared)'
        ]);

        // Send notification to student confirming payment and clearance
        $notification = Notification::create([
            'user_id' => $documentRequest->user_id,
            'type' => 'payment_cleared',
            'title' => 'Payment Cleared - Document Ready',
            'message' => 'Your payment for document request #' . $documentRequest->request_number . ' has been received and cleared. Your documents are now ready for pickup.',
            'data' => [
                'request_id' => $documentRequest->id,
                'request_number' => $documentRequest->request_number,
                'pickup_date' => $documentRequest->pickup_date ? $documentRequest->pickup_date->format('Y-m-d H:i:s') : null,
                'payment_amount' => $documentRequest->payment_amount
            ]
        ]);

        // Send email notification to Google-connected users
        $user = $documentRequest->user;
        if ($user) {
            \App\Services\NotificationService::sendEmailNotificationToGoogleUser(
                $user,
                $documentRequest,
                'cleared',
                'Payment Cleared - Document Ready',
                $notification->message,
                $notification->data ?? []
            );
        }
        
        // Send notification to department account if this is a department request
        if ($documentRequest->requested_by === 'department' && $documentRequest->department_account_id) {
            $departmentAccount = \App\Models\DepartmentAccount::find($documentRequest->department_account_id);
            if ($departmentAccount) {
                \App\Services\NotificationService::notifyDepartmentRequestStatusChange(
                    $departmentAccount,
                    $documentRequest,
                    'cleared',
                    Auth::guard('registrar_admin')->user()->name
                );
            }
        }

        return redirect()->route('admin.document-requests.index')
            ->with('success', 'Document request marked as cleared. Student has been notified.');
    }
    
    public function destroy($id)
    {
        $documentRequest = DocumentRequest::with('clearanceUploads')->findOrFail($id);
        
        // Delete all associated clearance files from storage
        foreach ($documentRequest->clearanceUploads as $clearance) {
            if (Storage::disk('public')->exists($clearance->file_path)) {
                Storage::disk('public')->delete($clearance->file_path);
            }
            $clearance->delete();
        }
        
        // Send notification to department account if this is a department request (before deleting)
        if ($documentRequest->requested_by === 'department' && $documentRequest->department_account_id) {
            $departmentAccount = \App\Models\DepartmentAccount::find($documentRequest->department_account_id);
            if ($departmentAccount) {
                \App\Services\NotificationService::notifyDepartmentRequestStatusChange(
                    $departmentAccount,
                    $documentRequest,
                    'deleted',
                    Auth::guard('registrar_admin')->user()->name
                );
            }
        }
        
        // Delete the document request
        $documentRequest->delete();
        
        // Notify the student that their request was deleted by the registrar
        $notification = Notification::create([
            'user_id' => $documentRequest->user_id,
            'type' => 'request_deleted',
            'title' => 'Document Request Deleted',
            'message' => 'Your document request #' . $documentRequest->request_number . ' was deleted by the registrar. If this was unexpected, please contact the registrar office or submit a new request.',
            'data' => [
                'request_id' => $documentRequest->id,
                'request_number' => $documentRequest->request_number
            ]
        ]);

        // Send email notification to verified users
        $user = User::find($documentRequest->user_id);
        if ($user) {
            \App\Services\NotificationService::sendDirectMessageEmail(
                $user,
                'Document Request Deleted',
                $notification->message,
                Auth::guard('registrar_admin')->user()->name ?? 'Registrar',
                'Admin'
            );
        }
        
        return redirect()->route('admin.document-requests.index')
            ->with('success', 'Document request and associated files deleted successfully.');
    }
    
    public function bulkDelete(Request $request)
    {
        $request->validate([
            'request_ids' => 'required|array',
            'request_ids.*' => 'exists:document_requests,id'
        ]);
        
        $deletedCount = 0;
        
        foreach ($request->request_ids as $id) {
            $documentRequest = DocumentRequest::with('clearanceUploads')->find($id);
            
            if ($documentRequest) {
                // Send notification to department account if this is a department request (before deleting)
                if ($documentRequest->requested_by === 'department' && $documentRequest->department_account_id) {
                    $departmentAccount = \App\Models\DepartmentAccount::find($documentRequest->department_account_id);
                    if ($departmentAccount) {
                        \App\Services\NotificationService::notifyDepartmentRequestStatusChange(
                            $departmentAccount,
                            $documentRequest,
                            'deleted',
                            Auth::guard('registrar_admin')->user()->name
                        );
                    }
                }
                
                // Delete all associated clearance files from storage
                foreach ($documentRequest->clearanceUploads as $clearance) {
                    if (Storage::disk('public')->exists($clearance->file_path)) {
                        Storage::disk('public')->delete($clearance->file_path);
                    }
                    $clearance->delete();
                }
                
                // Delete the document request
                $documentRequest->delete();
                
                // Notify the student per deleted request
                $notification = Notification::create([
                    'user_id' => $documentRequest->user_id,
                    'type' => 'request_deleted',
                    'title' => 'Document Request Deleted',
                    'message' => 'Your document request #' . $documentRequest->request_number . ' was deleted by the registrar.',
                    'data' => [
                        'request_id' => $documentRequest->id,
                        'request_number' => $documentRequest->request_number
                    ]
                ]);

                // Send email notification to verified users
                $user = User::find($documentRequest->user_id);
                if ($user) {
                    \App\Services\NotificationService::sendDirectMessageEmail(
                        $user,
                        'Document Request Deleted',
                        $notification->message,
                        Auth::guard('registrar_admin')->user()->name ?? 'Registrar',
                        'Admin'
                    );
                }
                
                $deletedCount++;
            }
        }
        
        return redirect()->route('admin.document-requests.index')
            ->with('success', "Successfully deleted {$deletedCount} document request(s) and their associated files.");
    }
}