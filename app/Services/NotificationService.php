<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\RegistrarAdmin;
use App\Models\User;
use App\Models\DocumentRequest;
use App\Models\DepartmentAccount;
use App\Mail\DocumentRequestStatusMail;
use App\Mail\DepartmentClearanceActionMail;
use App\Mail\StudentDataChangeMail;
use App\Mail\DirectMessageMail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class NotificationService
{
    /**
     * Send notification to all registrar admins
     */
    public static function notifyAdmins(string $type, string $title, string $message, array $data = [])
    {
        try {
            $admins = RegistrarAdmin::where('is_active', true)->get();
            
            Log::info("NotificationService::notifyAdmins called", [
                'type' => $type,
                'title' => $title,
                'message' => $message,
                'admins_count' => $admins->count(),
                'admin_ids' => $admins->pluck('id')->toArray()
            ]);
            
            if ($admins->count() === 0) {
                Log::warning("No active admins found to send notification to");
                return;
            }
            
            foreach ($admins as $admin) {
                $notification = Notification::create([
                    'admin_id' => $admin->id,
                    'type' => $type,
                    'title' => $title,
                    'message' => $message,
                    'is_read' => false,
                    'data' => $data
                ]);
                
                Log::info("Notification created for admin", [
                    'admin_id' => $admin->id,
                    'admin_name' => $admin->name,
                    'notification_id' => $notification->id
                ]);
            }
            
            Log::info("Notification sent to {$admins->count()} admins: {$title}");
        } catch (\Exception $e) {
            Log::error("Failed to send notification: " . $e->getMessage());
            Log::error("Exception trace: " . $e->getTraceAsString());
        }
    }

    /**
     * Send notification to specific admin
     */
    public static function notifyAdmin(int $adminId, string $type, string $title, string $message, array $data = [])
    {
        try {
            Notification::create([
                'admin_id' => $adminId,
                'type' => $type,
                'title' => $title,
                'message' => $message,
                'is_read' => false,
                'data' => $data
            ]);
            
            Log::info("Notification sent to admin {$adminId}: {$title}");
        } catch (\Exception $e) {
            Log::error("Failed to send notification to admin {$adminId}: " . $e->getMessage());
        }
    }

    /**
     * Notify when student submits document request
     */
    public static function notifyDocumentRequest($student, $documentRequest)
    {
        Log::info('NotificationService::notifyDocumentRequest called', [
            'student_id' => $student->id,
            'student_name' => $student->first_name . ' ' . $student->last_name,
            'document_request_id' => $documentRequest->id,
            'requested_documents' => $documentRequest->requested_documents
        ]);
        
        $title = "📄 New Document Request";
        $departmentName = $student->department ? $student->department->name : 'Unknown Department';
        
        // Get document names from the request
        $documentNames = $documentRequest->document_names ?? ['Unknown Document'];
        $documentType = implode(', ', $documentNames);
        
        $message = "Hey! {$student->first_name} {$student->last_name} just requested: {$documentType}. They're from {$departmentName}.";
        
        Log::info('NotificationService::notifyDocumentRequest - Creating notification', [
            'title' => $title,
            'message' => $message,
            'document_type' => $documentType
        ]);
        
        self::notifyAdmins('document_request', $title, $message, [
            'student_id' => $student->id,
            'request_id' => $documentRequest->id,
            'student_name' => "{$student->first_name} {$student->last_name}",
            'student_id_number' => $student->student_id,
            'document_type' => $documentType,
            'department' => $student->department ? $student->department->name : 'N/A'
        ]);
        
        Log::info('NotificationService::notifyDocumentRequest - Notification sent successfully');
    }

    /**
     * Notify when student updates PDS
     */
    public static function notifyPDSUpdate($student, $changes = [])
    {
        $title = "👤 Student Profile Updated";
        $message = "Good news! {$student->first_name} {$student->last_name} just updated their profile information.";
        
        if (!empty($changes)) {
            $changeList = implode(', ', array_keys($changes));
            $message .= " They changed: {$changeList}.";
        }
        
        self::notifyAdmins('pds_update', $title, $message, [
            'student_id' => $student->id,
            'student_name' => "{$student->first_name} {$student->last_name}",
            'student_id_number' => $student->student_id,
            'changes' => $changes,
            'department' => $student->department ? $student->department->name : 'N/A'
        ]);
    }

    /**
     * Notify when student uploads credentials
     */
    public static function notifyCredentialUpload($student, $credentialType)
    {
        $title = "📎 New Document Uploaded";
        $message = "Great! {$student->first_name} {$student->last_name} just uploaded their {$credentialType}. Ready for review!";
        
        self::notifyAdmins('credential_upload', $title, $message, [
            'student_id' => $student->id,
            'student_name' => "{$student->first_name} {$student->last_name}",
            'student_id_number' => $student->student_id,
            'credential_type' => $credentialType,
            'department' => $student->department ? $student->department->name : 'N/A'
        ]);
    }

    /**
     * Notify when student removes credentials
     */
    public static function notifyCredentialRemoval($student, $credentialType)
    {
        $title = "🗑️ Document Removed";
        $message = "Heads up! {$student->first_name} {$student->last_name} just removed their {$credentialType}. You might want to check if they need help.";
        
        self::notifyAdmins('credential_removal', $title, $message, [
            'student_id' => $student->id,
            'student_name' => "{$student->first_name} {$student->last_name}",
            'student_id_number' => $student->student_id,
            'credential_type' => $credentialType,
            'department' => $student->department ? $student->department->name : 'N/A'
        ]);
    }

    /**
     * Notify when department account updates their information
     */
    public static function notifyDepartmentAccountUpdate($departmentAccount, $changes)
    {
        Log::info('NotificationService::notifyDepartmentAccountUpdate called', [
            'department_account_id' => $departmentAccount->id,
            'department_account_name' => $departmentAccount->name,
            'department_name' => $departmentAccount->department->name,
            'changes' => $changes
        ]);
        
        $title = "🏢 Department Account Updated";
        
        // Create a human-readable message about the changes
        $changeMessages = [];
        foreach ($changes as $field => $change) {
            $fieldName = ucfirst(str_replace('_', ' ', $field));
            $changeMessages[] = "{$fieldName}: '{$change['old']}' → '{$change['new']}'";
        }
        
        $changeText = implode(', ', $changeMessages);
        $message = "The {$departmentAccount->department->name} department account ({$departmentAccount->name}) has updated their information: {$changeText}.";
        
        Log::info('NotificationService::notifyDepartmentAccountUpdate - Creating notification', [
            'title' => $title,
            'message' => $message
        ]);
        
        self::notifyAdmins('department_account_update', $title, $message, [
            'department_id' => $departmentAccount->department->id,
            'department_name' => $departmentAccount->department->name,
            'account_id' => $departmentAccount->id,
            'account_name' => $departmentAccount->name,
            'changes' => $changes
        ]);
        
        Log::info('NotificationService::notifyDepartmentAccountUpdate - Notification sent successfully');
    }

    /**
     * Notify when department account changes their password
     */
    public static function notifyDepartmentPasswordChange($departmentAccount)
    {
        Log::info('NotificationService::notifyDepartmentPasswordChange called', [
            'department_account_id' => $departmentAccount->id,
            'department_account_name' => $departmentAccount->name,
            'department_name' => $departmentAccount->department->name
        ]);
        
        $title = "🔐 Department Password Changed";
        $message = "The {$departmentAccount->department->name} department account ({$departmentAccount->name}) has changed their password. Security update completed!";
        
        Log::info('NotificationService::notifyDepartmentPasswordChange - Creating notification', [
            'title' => $title,
            'message' => $message
        ]);
        
        self::notifyAdmins('department_password_change', $title, $message, [
            'department_id' => $departmentAccount->department->id,
            'department_name' => $departmentAccount->department->name,
            'account_id' => $departmentAccount->id,
            'account_name' => $departmentAccount->name
        ]);
        
        Log::info('NotificationService::notifyDepartmentPasswordChange - Notification sent successfully');
    }

    /**
     * Notify when department makes a document request
     */
    public static function notifyDepartmentRequest($departmentAccount, $documentRequest, $message = null)
    {
        Log::info('NotificationService::notifyDepartmentRequest called', [
            'department_account_id' => $departmentAccount->id,
            'department_account_name' => $departmentAccount->name,
            'department_name' => $departmentAccount->department->name,
            'request_id' => $documentRequest->id,
            'has_message' => !empty($message)
        ]);

        $title = "🏢 Department Document Request";
        
        // Get document names from the request
        $documentNames = [];
        if ($documentRequest->requested_documents) {
            $documents = \App\Models\Document::whereIn('key', array_keys($documentRequest->requested_documents))->get();
            $documentNames = $documents->pluck('name')->toArray();
        }
        
        $documentType = !empty($documentNames) ? implode(', ', $documentNames) : 'Department Documents';
        $messageText = !empty($message) ? "<br><span class=\"text-blue-800 font-medium\">Message: {$message}</span>" : "";
        
        $notificationMessage = "The {$departmentAccount->department->name} department ({$departmentAccount->name}) has requested: {$documentType}.{$messageText}";

        Log::info('NotificationService::notifyDepartmentRequest - Creating notification', [
            'title' => $title,
            'message' => $notificationMessage
        ]);

        self::notifyAdmins('department_request', $title, $notificationMessage, [
            'department_id' => $departmentAccount->department->id,
            'department_name' => $departmentAccount->department->name,
            'account_id' => $departmentAccount->id,
            'account_name' => $departmentAccount->name,
            'request_id' => $documentRequest->id,
            'documents' => $documentNames,
            'message' => $message
        ]);

        Log::info('NotificationService::notifyDepartmentRequest - Notification sent successfully');
    }

    /**
     * Notify when department cancels a document request
     */
    public static function notifyDepartmentRequestCancellation($departmentAccount, $documentRequest)
    {
        Log::info('NotificationService::notifyDepartmentRequestCancellation called', [
            'department_account_id' => $departmentAccount->id,
            'department_account_name' => $departmentAccount->name,
            'department_name' => $departmentAccount->department->name,
            'request_id' => $documentRequest->id
        ]);

        $title = "🚫 Department Request Cancelled";
        
        // Get document names from the request
        $documentNames = [];
        if ($documentRequest->requested_documents) {
            $documents = \App\Models\Document::whereIn('key', array_keys($documentRequest->requested_documents))->get();
            $documentNames = $documents->pluck('name')->toArray();
        }
        
        $documentType = !empty($documentNames) ? implode(', ', $documentNames) : 'Department Documents';
        
        $notificationMessage = "The {$departmentAccount->department->name} department ({$departmentAccount->name}) has cancelled their request for: {$documentType}.";

        Log::info('NotificationService::notifyDepartmentRequestCancellation - Creating notification', [
            'title' => $title,
            'message' => $notificationMessage
        ]);

        self::notifyAdmins('department_request_cancelled', $title, $notificationMessage, [
            'department_id' => $departmentAccount->department->id,
            'department_name' => $departmentAccount->department->name,
            'account_id' => $departmentAccount->id,
            'account_name' => $departmentAccount->name,
            'request_id' => $documentRequest->id,
            'documents' => $documentNames
        ]);

        Log::info('NotificationService::notifyDepartmentRequestCancellation - Notification sent successfully');
    }

    /**
     * Notify department account when their request status changes
     */
    public static function notifyDepartmentRequestStatusChange($departmentAccount, $documentRequest, $status, $adminName = null)
    {
        Log::info('NotificationService::notifyDepartmentRequestStatusChange called', [
            'department_account_id' => $departmentAccount->id,
            'account_name' => $departmentAccount->name,
            'request_id' => $documentRequest->id,
            'status' => $status,
            'admin_name' => $adminName
        ]);

        // Get document names from the request
        $documentNames = $documentRequest->document_names ?? ['Unknown Document'];
        $documentType = implode(', ', $documentNames);

        $title = '';
        $message = '';

        switch ($status) {
            case 'approved':
                $title = "✅ Request Approved";
                $message = "Great news! Your request for {$documentType} has been approved by " . ($adminName ?? 'the registrar') . ". You can now proceed with the next steps.";
                break;
            case 'rejected':
                $title = "❌ Request Rejected";
                $message = "Unfortunately, your request for {$documentType} has been rejected by " . ($adminName ?? 'the registrar') . ". Please contact the registrar office for more information.";
                break;
            case 'cleared':
                $title = "🎉 Request Cleared";
                $message = "Excellent! Your request for {$documentType} has been cleared by " . ($adminName ?? 'the registrar') . ". Your documents are ready for pickup.";
                break;
            case 'cancelled':
                $title = "🚫 Request Cancelled";
                $message = "Your request for {$documentType} has been cancelled by " . ($adminName ?? 'the registrar') . ".";
                break;
            case 'deleted':
                $title = "🗑️ Request Deleted";
                $message = "Your request for {$documentType} has been deleted by " . ($adminName ?? 'the registrar') . ". If this was unexpected, please contact the registrar office.";
                break;
            case 'scheduled':
                $title = "📅 Pickup Scheduled";
                $message = "Your request for {$documentType} has been scheduled for pickup by " . ($adminName ?? 'the registrar') . ". Please check your pickup details.";
                break;
            case 'approved_scheduled':
                $title = "✅ Request Approved & Scheduled";
                $message = "Great news! Your request for {$documentType} has been approved and scheduled for pickup by " . ($adminName ?? 'the registrar') . ". Please check your pickup details.";
                break;
            default:
                $title = "📋 Request Updated";
                $message = "Your request for {$documentType} has been updated to '{$status}' by " . ($adminName ?? 'the registrar') . ".";
                break;
        }

        Log::info('NotificationService::notifyDepartmentRequestStatusChange - Creating notification', [
            'title' => $title,
            'message' => $message,
            'department_account_id' => $departmentAccount->id
        ]);

        // Create notification for the department account
        $notification = Notification::create([
            'notifiable_type' => 'App\Models\DepartmentAccount',
            'notifiable_id' => $departmentAccount->id,
            'type' => 'department_request_status_change',
            'title' => $title,
            'message' => $message,
            'data' => [
                'request_id' => $documentRequest->id,
                'status' => $status,
                'admin_name' => $adminName,
                'documents' => $documentNames
            ]
        ]);

        Log::info('NotificationService::notifyDepartmentRequestStatusChange - Notification sent successfully', [
            'notification_id' => $notification->id,
            'account_name' => $departmentAccount->name,
            'request_id' => $documentRequest->id,
            'status' => $status
        ]);
    }

    /**
     * Notify student when their request is approved by department
     */
    public static function notifyStudentRequestApproval($student, $documentRequest, $departmentAccount, $status = 'approved', $isCashier = false)
    {
        Log::info('NotificationService::notifyStudentRequestApproval called', [
            'student_id' => $student->id,
            'student_name' => $student->first_name . ' ' . $student->last_name,
            'request_id' => $documentRequest->id,
            'department_account_id' => $departmentAccount->id,
            'department_name' => $departmentAccount->department->name,
            'status' => $status,
            'is_cashier' => $isCashier
        ]);

        // Get document names from the request
        $documentNames = $documentRequest->document_names ?? ['Your requested documents'];
        $documentType = implode(', ', $documentNames);

        $approverName = $departmentAccount->name ?? 'your department head';
        $departmentName = optional($departmentAccount->department)->name ?? 'your department';

        $title = '';
        $message = '';

        switch ($status) {
            case 'approved':
                if ($isCashier) {
                    $title = "💰 Payment Approved";
                    $message = "Your payment has been approved by {$approverName} (Cashier).";
                } else {
                    $title = "✅ Clearance Approved";
                    $message = "Your clearance has been approved by {$approverName} ({$departmentName} department).";
                }
                break;
            case 'declined':
            case 'rejected':
                if ($isCashier) {
                    $title = "❌ Payment Rejected";
                    $message = "Your payment has been rejected by {$approverName} (Cashier). Please contact the Cashier for more information.";
                } else {
                    $title = "❌ Clearance Rejected";
                    $message = "Your clearance has been rejected by {$approverName} ({$departmentName} department). Please contact your department for more information.";
                }
                break;
            default:
                $title = "📋 Department Review Update";
                $message = "Your request has been updated by {$approverName} ({$departmentName} department).";
                break;
        }

        Log::info('NotificationService::notifyStudentRequestApproval - Creating notification', [
            'title' => $title,
            'message' => $message,
            'student_id' => $student->id
        ]);

        // Create notification for the student
        $notification = Notification::create([
            'user_id' => $student->id,
            'type' => $isCashier ? 'payment_approval' : 'department_approval',
            'title' => $title,
            'message' => $message,
            'data' => [
                'request_id' => $documentRequest->id,
                'request_number' => $documentRequest->request_number,
                'status' => $status,
                'department_id' => $departmentAccount->department->id,
                'department_name' => $departmentAccount->department->name,
                'documents' => $documentNames,
                'is_cashier' => $isCashier
            ]
        ]);

        Log::info('NotificationService::notifyStudentRequestApproval - Notification sent successfully', [
            'notification_id' => $notification->id,
            'student_name' => $student->first_name . ' ' . $student->last_name,
            'request_id' => $documentRequest->id,
            'status' => $status
        ]);

        // Send email notification to student if they have Google account connected
        self::sendEmailNotificationToGoogleUser(
            $student,
            $documentRequest,
            $status === 'approved' ? 'approved' : 'rejected',
            $title,
            $message,
            $notification->data ?? []
        );
    }

    /**
     * Send email notification to user if they have a Google account connected
     */
    public static function sendEmailNotificationToGoogleUser(User $user, DocumentRequest $documentRequest, string $status, string $title, string $message, array $data = [])
    {
        try {
        // Check if user has verified their email
            if (!$user->email_verified_at) {
                Log::info('NotificationService::sendEmailNotificationToGoogleUser - User email not verified', [
                    'user_id' => $user->id,
                    'email' => $user->email
                ]);
                return;
            }

            // Check if user has a valid email address
            if (!$user->email) {
                Log::warning('NotificationService::sendEmailNotificationToGoogleUser - User does not have email address', [
                    'user_id' => $user->id
                ]);
                return;
            }

            Log::info('NotificationService::sendEmailNotificationToGoogleUser - Sending email to Google user', [
                'user_id' => $user->id,
                'email' => $user->email,
                'google_id' => $user->google_id,
                'request_id' => $documentRequest->id,
                'status' => $status
            ]);

            // Send email notification
            Mail::to($user->email)->send(
                new DocumentRequestStatusMail($user, $documentRequest, $status, $title, $message, $data)
            );

            Log::info('NotificationService::sendEmailNotificationToGoogleUser - Email sent successfully', [
                'user_id' => $user->id,
                'email' => $user->email,
                'request_id' => $documentRequest->id
            ]);
        } catch (\Exception $e) {
            Log::error('NotificationService::sendEmailNotificationToGoogleUser - Failed to send email', [
                'user_id' => $user->id,
                'email' => $user->email,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
        }
    }

    /**
     * Send email notification to department account when they approve/reject clearance
     */
    public static function sendEmailNotificationToDepartmentAccount(DepartmentAccount $departmentAccount, DocumentRequest $documentRequest, string $action, string $title, string $message, array $data = [])
    {
        try {
            // Check if department account has a valid email address
            if (!$departmentAccount->email) {
                Log::info('NotificationService::sendEmailNotificationToDepartmentAccount - Department account does not have email address', [
                    'department_account_id' => $departmentAccount->id,
                    'name' => $departmentAccount->name
                ]);
                return;
            }

            Log::info('NotificationService::sendEmailNotificationToDepartmentAccount - Sending email to department account', [
                'department_account_id' => $departmentAccount->id,
                'email' => $departmentAccount->email,
                'request_id' => $documentRequest->id,
                'action' => $action
            ]);

            // Send email notification
            Mail::to($departmentAccount->email)->send(
                new DepartmentClearanceActionMail($departmentAccount, $documentRequest, $action, $title, $message, $data)
            );

            Log::info('NotificationService::sendEmailNotificationToDepartmentAccount - Email sent successfully', [
                'department_account_id' => $departmentAccount->id,
                'email' => $departmentAccount->email,
                'request_id' => $documentRequest->id
            ]);
        } catch (\Exception $e) {
            Log::error('NotificationService::sendEmailNotificationToDepartmentAccount - Failed to send email', [
                'department_account_id' => $departmentAccount->id,
                'email' => $departmentAccount->email,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
        }
    }

    /**
     * Send email notification to student when admin changes their data (PDS or credentials)
     */
    public static function sendEmailNotificationForDataChange(User $user, string $changeType, string $title, string $message, array $data = [])
    {
        try {
            // Check if user has verified their email
            if (!$user->email_verified_at) {
                Log::info('NotificationService::sendEmailNotificationForDataChange - User email not verified', [
                    'user_id' => $user->id,
                    'email' => $user->email,
                    'change_type' => $changeType
                ]);
                return;
            }

            // Check if user has a valid email address
            if (!$user->email) {
                Log::warning('NotificationService::sendEmailNotificationForDataChange - User does not have email address', [
                    'user_id' => $user->id,
                    'change_type' => $changeType
                ]);
                return;
            }

            Log::info('NotificationService::sendEmailNotificationForDataChange - Sending email to student', [
                'user_id' => $user->id,
                'email' => $user->email,
                'google_id' => $user->google_id,
                'change_type' => $changeType
            ]);

            // Send email notification
            Mail::to($user->email)->send(
                new StudentDataChangeMail($user, $changeType, $title, $message, $data)
            );

            Log::info('NotificationService::sendEmailNotificationForDataChange - Email sent successfully', [
                'user_id' => $user->id,
                'email' => $user->email,
                'change_type' => $changeType
            ]);
        } catch (\Exception $e) {
            Log::error('NotificationService::sendEmailNotificationForDataChange - Failed to send email', [
                'user_id' => $user->id,
                'email' => $user->email,
                'change_type' => $changeType,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
        }
    }

    /**
     * Send email notification for direct messages to students with Google account connected
     */
    public static function sendDirectMessageEmail(User $user, string $title, string $messageContent, string $senderName, string $senderType = 'Admin')
    {
        try {
            // Check if user has verified their email
            if (!$user->email_verified_at) {
                Log::info('NotificationService::sendDirectMessageEmail - User email not verified', [
                    'user_id' => $user->id,
                    'email' => $user->email
                ]);
                return;
            }

            // Check if user has a valid email address
            if (!$user->email) {
                Log::warning('NotificationService::sendDirectMessageEmail - User does not have email address', [
                    'user_id' => $user->id
                ]);
                return;
            }

            Log::info('NotificationService::sendDirectMessageEmail - Sending email to Google user', [
                'user_id' => $user->id,
                'email' => $user->email,
                'google_id' => $user->google_id,
                'sender_name' => $senderName,
                'sender_type' => $senderType
            ]);

            // Send email notification
            Mail::to($user->email)->send(
                new DirectMessageMail($user, $title, $messageContent, $senderName, $senderType)
            );

            Log::info('NotificationService::sendDirectMessageEmail - Email sent successfully', [
                'user_id' => $user->id,
                'email' => $user->email,
                'sender_name' => $senderName
            ]);
        } catch (\Exception $e) {
            Log::error('NotificationService::sendDirectMessageEmail - Failed to send email', [
                'user_id' => $user->id,
                'email' => $user->email,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
        }
    }
}
