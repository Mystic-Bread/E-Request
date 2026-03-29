<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\Auth\DepartmentAuthController;
use App\Http\Controllers\Auth\EmailVerificationController;
use App\Services\NotificationService;
use App\Http\Controllers\PersonalDataSheetController;
use App\Http\Controllers\DocumentsController;
use App\Http\Controllers\RequestHistoryController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\DocumentRequestController;
use App\Http\Controllers\StudentDashboardController;
use App\Http\Controllers\DepartmentDashboardController;
use App\Http\Controllers\CashierPaymentController;

// Public routes
Route::get('/', function () {
    // Check if user is authenticated under any guard and redirect to appropriate dashboard
    if (Auth::guard('registrar_admin')->check()) {
        return redirect()->route('admin.dashboard');
    }
    
    if (Auth::guard('department')->check()) {
        return redirect()->route('department.dashboard');
    }
    
    if (Auth::guard('web')->check()) {
        return redirect()->route('dashboard');
    }
    
    // No user authenticated, show student login
    return redirect()->route('login');
});



// Authentication routes
Route::middleware('guest')->group(function () {
    // Login routes
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    
    // Registration routes
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
    
    // Email verification routes
    Route::get('/email/verify', [EmailVerificationController::class, 'showNotice'])->name('verification.notice');
    Route::get('/email/verify/{token}', [EmailVerificationController::class, 'verify'])->name('verification.verify');
    Route::post('/email/resend-verification', [EmailVerificationController::class, 'resend'])->name('verification.resend');
    
    // Password reset routes
    Route::get('/forgot-password', [AuthController::class, 'showForgotPasswordForm'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');
    Route::post('/check-account-type', [AuthController::class, 'checkAccountType'])->name('password.check-account');
    Route::get('/reset-password/{token}', [AuthController::class, 'showResetPasswordForm'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.store');
    
    // Google OAuth routes
    Route::get('/auth/google', [GoogleController::class, 'redirectToGoogle'])->name('google.login');
    Route::get('/auth/google/verify', [GoogleController::class, 'redirectToGoogleVerify'])->name('google.verify');
    Route::get('/auth/google/callback', [GoogleController::class, 'handleGoogleCallback'])->name('google.callback');
    
});

// CSRF token refresh route (available for all users - needed for AJAX requests)
Route::get('/refresh-csrf-token', function () {
    return response()->json(['token' => csrf_token()]);
})->name('refresh-csrf-token');

// Protected routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [StudentDashboardController::class, 'index'])->name('dashboard');
    
    // Upload credentials page
    Route::get('/upload-credentials', function () {
        return view('upload-credentials');
    })->name('upload-credentials');
    
    // Test upload route
    Route::post('/test-upload', function (\Illuminate\Http\Request $request) {
        return response()->json([
            'success' => true,
            'message' => 'Test upload working',
            'files' => $request->all()
        ]);
    });
    
    // Dashboard upload credentials route
    Route::post('/dashboard/upload-credentials', function (\Illuminate\Http\Request $request) {
        try {
            Log::info('Upload credentials route called');
            Log::info('Request data: ' . json_encode($request->all()));
            Log::info('Files received: ' . json_encode($request->allFiles()));
            Log::info('Auth check: ' . (Auth::check() ? 'true' : 'false'));
            Log::info('User ID: ' . (Auth::id() ?? 'null'));
            
            $uploadedFiles = [];
            $allowedTypes = ['2x2-id', 'birth-certificate', 'good-moral', 'form-138'];
            
            foreach ($allowedTypes as $type) {
                if ($request->hasFile($type)) {
                    Log::info("Processing file type: $type");
                    $file = $request->file($type);
                    $filename = time() . '_' . $type . '.' . $file->getClientOriginalExtension();
                    $path = $file->storeAs('credentials', $filename, 'public');
                    $uploadedFiles[$type] = $path;
                    Log::info("File stored at: $path");
                } else {
                    Log::info("No file found for type: $type");
                }
            }
            
            Log::info('Uploaded files count: ' . count($uploadedFiles));
            
            if (empty($uploadedFiles)) {
                Log::warning('No files were uploaded');
                return response()->json([
                    'success' => false,
                    'message' => 'No files were uploaded'
                ], 400);
            }
            
            // Store file paths in user's session or database
            $user = Auth::user();
            
            if (!$user) {
                Log::error('No authenticated user found');
                return response()->json([
                    'success' => false,
                    'message' => 'User not authenticated'
                ], 401);
            }
            
            // Get existing uploaded files
            $existingFiles = [];
            if ($user->uploaded_credentials) {
                $existingFiles = json_decode($user->uploaded_credentials, true) ?: [];
            }
            
            Log::info('Existing files: ' . json_encode($existingFiles));
            
            // Replace existing files with new ones (new files override existing ones)
            $allFiles = $existingFiles;
            foreach ($uploadedFiles as $type => $path) {
                $allFiles[$type] = $path;
            }
            
            Log::info('All files to save: ' . json_encode($allFiles));
            
            $user->update([
                'uploaded_credentials' => json_encode($allFiles)
            ]);
            
            // Send notification to registrar admins about credential upload
            foreach ($uploadedFiles as $type => $path) {
                NotificationService::notifyCredentialUpload($user, $type);
            }
            
            Log::info('User updated successfully');
            
            return response()->json([
                'success' => true,
                'message' => 'Files uploaded successfully',
                'files' => $uploadedFiles
            ]);
            
        } catch (\Exception $e) {
            Log::error('Upload error: ' . $e->getMessage());
            Log::error('Upload error trace: ' . $e->getTraceAsString());
            return response()->json([
                'success' => false,
                'message' => 'Upload failed: ' . $e->getMessage()
            ], 500);
        }
    })->name('dashboard.upload-credentials');
    
    // Remove individual credential
    Route::post('/dashboard/remove-credential', function (\Illuminate\Http\Request $request) {
        try {
            $type = $request->input('type');
            $user = Auth::user();
            
            if (!$user->uploaded_credentials) {
                return response()->json([
                    'success' => false,
                    'message' => 'No credentials found'
                ], 404);
            }
            
            $uploadedFiles = json_decode($user->uploaded_credentials, true);
            
            if (!isset($uploadedFiles[$type])) {
                return response()->json([
                    'success' => false,
                    'message' => 'File type not found'
                ], 404);
            }
            
            // Remove the file from storage
            $filePath = $uploadedFiles[$type];
            if (Storage::disk('public')->exists($filePath)) {
                Storage::disk('public')->delete($filePath);
            }
            
            // Remove from database
            unset($uploadedFiles[$type]);
            
            if (empty($uploadedFiles)) {
                $user->update(['uploaded_credentials' => null]);
            } else {
                $user->update(['uploaded_credentials' => json_encode($uploadedFiles)]);
            }
            
            // Send notification to registrar admins about credential removal
            NotificationService::notifyCredentialRemoval($user, $type);
            
            return response()->json([
                'success' => true,
                'message' => 'File removed successfully'
            ]);
            
        } catch (\Exception $e) {
            Log::error('Remove credential error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error removing file: ' . $e->getMessage()
            ], 500);
        }
    })->name('dashboard.remove-credential');
    
    // Remove all credentials
    Route::post('/dashboard/remove-all-credentials', function (\Illuminate\Http\Request $request) {
        try {
            $user = Auth::user();
            
            if (!$user->uploaded_credentials) {
                return response()->json([
                    'success' => false,
                    'message' => 'No credentials found'
                ], 404);
            }
            
            $uploadedFiles = json_decode($user->uploaded_credentials, true);
            
            // Remove all files from storage
            foreach ($uploadedFiles as $type => $filePath) {
                if (Storage::disk('public')->exists($filePath)) {
                    Storage::disk('public')->delete($filePath);
                }
            }
            
            // Clear from database
            $user->update(['uploaded_credentials' => null]);
            
            return response()->json([
                'success' => true,
                'message' => 'All files removed successfully'
            ]);
            
        } catch (\Exception $e) {
            Log::error('Remove all credentials error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error removing files: ' . $e->getMessage()
            ], 500);
        }
    })->name('dashboard.remove-all-credentials');
    
    // Personal Data Sheet routes
    Route::get('/personal-data-sheet', [PersonalDataSheetController::class, 'index'])->name('personal-data-sheet');
    Route::post('/personal-data-sheet', [PersonalDataSheetController::class, 'store'])->name('personal-data-sheet.store');
    Route::post('/personal-data-sheet/clear', [PersonalDataSheetController::class, 'clear'])->name('personal-data-sheet.clear');
    
// Documents routes
Route::get('/documents', [DocumentsController::class, 'index'])->name('documents');
Route::get('/documents/{key}', [DocumentsController::class, 'show'])->name('documents.show');

// Document preview route (authenticated users only)
Route::get('/document-preview/{document}', [DocumentsController::class, 'preview'])->name('documents.preview')->middleware('auth');
    
    // Request History routes
    Route::get('/request-history', [RequestHistoryController::class, 'index'])->name('request-history');
    Route::get('/request-history/{id}', [RequestHistoryController::class, 'show'])->name('request-history.show');
    
    // Account routes
    Route::get('/account', [AccountController::class, 'index'])->name('account');
    Route::put('/account', [AccountController::class, 'update'])->name('account.update');
    
    // Document Request routes
    Route::get('/document-request', [DocumentRequestController::class, 'index'])->name('document-request');
    Route::post('/document-request', [DocumentRequestController::class, 'store'])->name('document-request.store');
    
    // Test route to verify form submission
    Route::post('/test-form', function(\Illuminate\Http\Request $request) {
        Log::info('Test form received');
        Log::info('Auth check: ' . (Auth::check() ? 'true' : 'false'));
        Log::info('Session ID: ' . $request->session()->getId());
        return response()->json(['success' => true, 'message' => 'Test form working']);
    })->name('test-form');
    
    // Debug upload route
    Route::post('/debug-upload', function(\Illuminate\Http\Request $request) {
        Log::info('Debug upload - All data: ' . json_encode($request->all()));
        Log::info('Debug upload - Files: ' . json_encode($request->allFiles()));
        Log::info('Debug upload - Auth: ' . (Auth::check() ? 'true' : 'false'));
        Log::info('Debug upload - User ID: ' . (Auth::id() ?? 'null'));
        
        return response()->json([
            'success' => true,
            'message' => 'Debug data logged',
            'received_data' => $request->all(),
            'files' => $request->allFiles(),
            'auth_check' => Auth::check(),
            'user_id' => Auth::id()
        ]);
    })->name('debug-upload');
    
    // Debug route for document request
    Route::post('/debug-document-request', function(\Illuminate\Http\Request $request) {
        Log::info('Debug Document Request - All data: ' . json_encode($request->all()));
        Log::info('Debug Document Request - Documents: ' . json_encode($request->input('documents', [])));
        Log::info('Debug Document Request - Auth: ' . (Auth::check() ? 'true' : 'false'));
        return response()->json([
            'success' => true, 
            'message' => 'Debug data logged',
            'received_data' => $request->all()
        ]);
    })->name('debug-document-request');
    
    // Test route to create a document request
    Route::get('/test-create-request', function() {
        $user = Auth::user();
        if ($user) {
            $request = App\Models\DocumentRequest::create([
                'user_id' => $user->id,
                'student_number' => $user->student_number ?? 'TEST123',
                'email' => $user->email,
                'requested_documents' => ['diploma_replacement' => 1, 'evaluation' => 2],
                'status' => 'pending'
            ]);
            return response()->json(['success' => true, 'request_id' => $request->id]);
        }
        return response()->json(['success' => false, 'message' => 'No user logged in']);
    })->name('test-create-request');
    
    // Debug user data
    Route::get('/debug-user', function() {
        $user = Auth::user();
        if ($user) {
            return response()->json([
                'success' => true,
                'user_data' => $user->toArray()
            ]);
        }
        return response()->json(['success' => false, 'message' => 'No user logged in']);
    })->name('debug-user');
    
    // Test database connection
    Route::get('/test-db', function() {
        try {
            $count = App\Models\DocumentRequest::count();
            return response()->json([
                'success' => true,
                'message' => 'Database connection working',
                'document_requests_count' => $count
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Database error: ' . $e->getMessage()
            ], 500);
        }
    })->name('test-db');
    
    // Test authentication status for all guards
    Route::get('/test-auth-status', function() {
        return response()->json([
            'success' => true,
            'auth_status' => [
                'web_guard' => Auth::guard('web')->check(),
                'web_user_id' => Auth::guard('web')->id(),
                'registrar_admin_guard' => Auth::guard('registrar_admin')->check(),
                'registrar_admin_id' => Auth::guard('registrar_admin')->id(),
                'department_guard' => Auth::guard('department')->check(),
                'department_id' => Auth::guard('department')->id(),
            ],
            'session_id' => session()->getId(),
            'session_started' => session()->isStarted(),
            'has_token' => session()->has('_token'),
            'csrf_token' => csrf_token()
        ]);
    })->name('test-auth-status');
    
    // Test session recovery
    Route::get('/test-session-recovery', function() {
        try {
            $sessionStarted = session()->isStarted();
            $sessionId = session()->getId();
            $hasToken = session()->has('_token');
            
            if (!$sessionStarted) {
                session()->start();
                $sessionStarted = true;
                $sessionId = session()->getId();
            }
            
            if (!$hasToken) {
                session()->regenerateToken();
                $hasToken = true;
            }
            
            return response()->json([
                'success' => true,
                'session_recovery' => [
                    'session_started' => $sessionStarted,
                    'session_id' => $sessionId,
                    'has_token' => $hasToken,
                    'csrf_token' => csrf_token()
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    })->name('test-session-recovery');
    
    // Test department notification
    Route::get('/test-department-notification', function() {
        try {
            $departmentAccount = \App\Models\DepartmentAccount::first();
            if (!$departmentAccount) {
                return response()->json([
                    'success' => false,
                    'message' => 'No department accounts found'
                ]);
            }
            
            // Create a test document request
            $testRequest = \App\Models\DocumentRequest::create([
                'user_id' => \App\Models\User::first()->id,
                'student_number' => 'TEST123',
                'email' => 'test@example.com',
                'request_number' => 'TEST-REQ-' . time(),
                'requested_documents' => ['test_document' => 1],
                'status' => 'pending',
                'requested_by' => 'department',
                'department_account_id' => $departmentAccount->id
            ]);
            
            // Send test notification
            \App\Services\NotificationService::notifyDepartmentRequestStatusChange(
                $departmentAccount,
                $testRequest,
                'approved',
                'Test Admin'
            );
            
            return response()->json([
                'success' => true,
                'message' => 'Test notification sent successfully',
                'department_account' => $departmentAccount->name,
                'request_id' => $testRequest->id,
                'notification_count' => $departmentAccount->notifications()->count()
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    })->name('test-department-notification');
    
    // Debug department notifications
    Route::get('/debug-department-notifications', function() {
        try {
            $departmentAccount = \App\Models\DepartmentAccount::first();
            if (!$departmentAccount) {
                return response()->json([
                    'success' => false,
                    'message' => 'No department accounts found'
                ]);
            }
            
            // Get all notifications for this department account using the same query as the controller
            $notifications = \App\Models\Notification::where('notifiable_type', 'App\Models\DepartmentAccount')
                ->where('notifiable_id', $departmentAccount->id)
                ->latest()
                ->get();
            
            // Get all notifications in the database for debugging
            $allNotifications = \App\Models\Notification::all();
            
            return response()->json([
                'success' => true,
                'department_account' => [
                    'id' => $departmentAccount->id,
                    'name' => $departmentAccount->name,
                    'email' => $departmentAccount->email
                ],
                'notifications_for_department' => [
                    'count' => $notifications->count(),
                    'notifications' => $notifications->toArray()
                ],
                'all_notifications_in_db' => [
                    'count' => $allNotifications->count(),
                    'notifications' => $allNotifications->map(function($n) {
                        return [
                            'id' => $n->id,
                            'notifiable_type' => $n->notifiable_type,
                            'notifiable_id' => $n->notifiable_id,
                            'type' => $n->type,
                            'title' => $n->title,
                            'message' => $n->message,
                            'created_at' => $n->created_at
                        ];
                    })
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ], 500);
        }
    })->name('debug-department-notifications');
    
    // Create manual department notification for testing
    Route::get('/create-manual-department-notification', function() {
        try {
            $departmentAccount = \App\Models\DepartmentAccount::first();
            if (!$departmentAccount) {
                return response()->json([
                    'success' => false,
                    'message' => 'No department accounts found'
                ]);
            }
            
            // Create a manual notification directly
            $notification = \App\Models\Notification::create([
                'notifiable_type' => 'App\Models\DepartmentAccount',
                'notifiable_id' => $departmentAccount->id,
                'type' => 'department_request_status_change',
                'title' => '✅ Request Approved',
                'message' => 'Great news! Your request for Transcript of Records, Diploma has been approved by Registrar Admin. You can now proceed with the next steps.',
                'data' => [
                    'request_id' => 999,
                    'status' => 'approved',
                    'admin_name' => 'Registrar Admin',
                    'documents' => ['Transcript of Records', 'Diploma']
                ]
            ]);
            
            // Check if it was created successfully
            $createdNotification = \App\Models\Notification::find($notification->id);
            
            // Get notifications for this department account
            $departmentNotifications = \App\Models\Notification::where('notifiable_type', 'App\Models\DepartmentAccount')
                ->where('notifiable_id', $departmentAccount->id)
                ->latest()
                ->get();
            
            return response()->json([
                'success' => true,
                'message' => 'Manual notification created successfully',
                'notification_created' => $createdNotification->toArray(),
                'department_account' => [
                    'id' => $departmentAccount->id,
                    'name' => $departmentAccount->name
                ],
                'total_notifications_for_department' => $departmentNotifications->count(),
                'notifications' => $departmentNotifications->toArray()
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ], 500);
        }
    })->name('create-manual-department-notification');
    
    // Create multiple test notifications with different statuses
    Route::get('/create-test-notifications', function() {
        try {
            $departmentAccount = \App\Models\DepartmentAccount::first();
            if (!$departmentAccount) {
                return response()->json([
                    'success' => false,
                    'message' => 'No department accounts found'
                ]);
            }
            
            $notifications = [];
            
            // Create approved notification
            $notifications[] = \App\Models\Notification::create([
                'notifiable_type' => 'App\Models\DepartmentAccount',
                'notifiable_id' => $departmentAccount->id,
                'type' => 'department_request_status_change',
                'title' => '✅ Request Approved',
                'message' => 'Great news! Your request for Transcript of Records has been approved by Admin John. You can now proceed with the next steps.',
                'data' => [
                    'request_id' => 101,
                    'status' => 'approved',
                    'admin_name' => 'Admin John',
                    'documents' => ['Transcript of Records']
                ]
            ]);
            
            // Create rejected notification
            $notifications[] = \App\Models\Notification::create([
                'notifiable_type' => 'App\Models\DepartmentAccount',
                'notifiable_id' => $departmentAccount->id,
                'type' => 'department_request_status_change',
                'title' => '❌ Request Rejected',
                'message' => 'Unfortunately, your request for Diploma has been rejected by Admin Jane. Please contact the registrar office for more information.',
                'data' => [
                    'request_id' => 102,
                    'status' => 'rejected',
                    'admin_name' => 'Admin Jane',
                    'documents' => ['Diploma']
                ]
            ]);
            
            // Create cleared notification
            $notifications[] = \App\Models\Notification::create([
                'notifiable_type' => 'App\Models\DepartmentAccount',
                'notifiable_id' => $departmentAccount->id,
                'type' => 'department_request_status_change',
                'title' => '🎉 Request Cleared',
                'message' => 'Excellent! Your request for Certificate of Good Moral has been cleared by Admin Smith. Your documents are ready for pickup.',
                'data' => [
                    'request_id' => 103,
                    'status' => 'cleared',
                    'admin_name' => 'Admin Smith',
                    'documents' => ['Certificate of Good Moral']
                ]
            ]);
            
            // Create deleted notification
            $notifications[] = \App\Models\Notification::create([
                'notifiable_type' => 'App\Models\DepartmentAccount',
                'notifiable_id' => $departmentAccount->id,
                'type' => 'department_request_status_change',
                'title' => '🗑️ Request Deleted',
                'message' => 'Your request for Birth Certificate has been deleted by Admin Doe. If this was unexpected, please contact the registrar office.',
                'data' => [
                    'request_id' => 104,
                    'status' => 'deleted',
                    'admin_name' => 'Admin Doe',
                    'documents' => ['Birth Certificate']
                ]
            ]);
            
            // Create scheduled notification
            $notifications[] = \App\Models\Notification::create([
                'notifiable_type' => 'App\Models\DepartmentAccount',
                'notifiable_id' => $departmentAccount->id,
                'type' => 'department_request_status_change',
                'title' => '📅 Pickup Scheduled',
                'message' => 'Your request for Medical Certificate has been scheduled for pickup by Admin Wilson. Please check your pickup details.',
                'data' => [
                    'request_id' => 105,
                    'status' => 'scheduled',
                    'admin_name' => 'Admin Wilson',
                    'documents' => ['Medical Certificate']
                ]
            ]);
            
            return response()->json([
                'success' => true,
                'message' => 'Test notifications created successfully',
                'created_notifications' => count($notifications),
                'department_account' => [
                    'id' => $departmentAccount->id,
                    'name' => $departmentAccount->name
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ], 500);
        }
    })->name('create-test-notifications');
    
    // Clear all test notifications
    Route::get('/clear-test-notifications', function() {
        try {
            $departmentAccount = \App\Models\DepartmentAccount::first();
            if (!$departmentAccount) {
                return response()->json([
                    'success' => false,
                    'message' => 'No department accounts found'
                ]);
            }
            
            // Delete all notifications for this department account
            $deletedCount = \App\Models\Notification::where('notifiable_type', 'App\Models\DepartmentAccount')
                ->where('notifiable_id', $departmentAccount->id)
                ->delete();
            
            return response()->json([
                'success' => true,
                'message' => 'Test notifications cleared successfully',
                'deleted_count' => $deletedCount,
                'department_account' => [
                    'id' => $departmentAccount->id,
                    'name' => $departmentAccount->name
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    })->name('clear-test-notifications');
    
    // Test request history modal
    Route::get('/test-request-modal', function() {
        return view('test-request-modal');
    })->name('test-request-modal');
    
    // Mark notification as read
    Route::post('/mark-notification-read/{id}', function($id) {
        try {
            $departmentAccount = Auth::guard('department')->user();
            if (!$departmentAccount) {
                return response()->json([
                    'success' => false,
                    'message' => 'Not authenticated'
                ], 401);
            }
            
            $notification = \App\Models\Notification::where('notifiable_type', 'App\Models\DepartmentAccount')
                ->where('notifiable_id', $departmentAccount->id)
                ->where('id', $id)
                ->first();
            
            if (!$notification) {
                return response()->json([
                    'success' => false,
                    'message' => 'Notification not found'
                ], 404);
            }
            
            // Mark as read if not already read
            if (!$notification->read_at) {
                $notification->update(['read_at' => now()]);
            }
            
            return response()->json([
                'success' => true,
                'message' => 'Notification marked as read',
                'notification_id' => $notification->id
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    })->name('mark-notification-read');
    
    // Simple test route
    Route::post('/debug-form', function(\Illuminate\Http\Request $request) {
        return response()->json([
            'success' => true,
            'message' => 'Simple test working',
            'user_authenticated' => Auth::check(),
            'user_id' => Auth::id(),
            'all_data' => $request->all()
        ]);
    })->name('debug-form');
    
    // Working document request creation
    Route::post('/create-document-request', function(\Illuminate\Http\Request $request) {
        try {
            $user = Auth::user();
            if (!$user) {
                return response()->json(['success' => false, 'message' => 'Not authenticated'], 401);
            }
            
            // Get the selected documents from the form
            $documentsJson = $request->input('documents_json', '{}');
            $selectedDocuments = json_decode($documentsJson, true) ?: [];
            
            // If no documents selected, use some default ones
            if (empty($selectedDocuments)) {
                $selectedDocuments = ['diploma_replacement' => 1, 'evaluation' => 2];
            }
            
            // Create document request with the actual selected documents
            $documentRequest = App\Models\DocumentRequest::create([
                'user_id' => $user->id,
                'student_number' => $user->student_number ?? 'TEST123',
                'email' => $user->email,
                'contact_no' => $user->phone ?? '00000000',
                'surname' => $user->last_name ?? 'Test',
                'first_name' => $user->first_name ?? 'User',
                'middle_initial' => $user->middle_name ?? 'T',
                'course_program' => $user->course ?? 'TEST',
                'request_number' => 'REQ-' . time(),
                'requested_documents' => $selectedDocuments, // Use actual selected documents
                'status' => 'draft',
                'requested_by' => 'student'
            ]);
            
            // Send notification to registrar admins
            try {
                \Log::info('Create Document Request - Attempting to send notification for request ID: ' . $documentRequest->id);
                App\Services\NotificationService::notifyDocumentRequest($user, $documentRequest);
                \Log::info('Create Document Request - Notification sent successfully for request ID: ' . $documentRequest->id);
            } catch (\Exception $e) {
                \Log::error('Create Document Request - Failed to send notification: ' . $e->getMessage());
            }
            
            // Check if any selected documents require clearance
            $requiresClearance = false;
            $documentModels = App\Models\Document::whereIn('key', array_keys($selectedDocuments))
                ->get()
                ->keyBy('key');
            
            foreach ($selectedDocuments as $docKey => $quantity) {
                if ($quantity > 0) {
                    $docModel = $documentModels->get($docKey);
                    if ($docModel && ($docModel->requires_clearance ?? true)) {
                        $requiresClearance = true;
                        break;
                    }
                }
            }
            
            // Redirect based on clearance requirement
            $redirectUrl = $requiresClearance 
                ? route('clearance', ['request_id' => $documentRequest->id])
                : route('submit-request', ['request_id' => $documentRequest->id]);
            
            return response()->json([
                'success' => true,
                'message' => 'Document request created successfully',
                'request_id' => $documentRequest->id,
                'redirect' => $redirectUrl
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    })->name('create-document-request');
    
    // Test route for notifications
    Route::get('/test-notification', function () {
        $user = App\Models\User::first();
        if ($user) {
            App\Services\NotificationService::notifyPDSUpdate($user);
            return "Test notification created for user: " . $user->first_name . " " . $user->last_name;
        }
        return "No users found";
    });
    
    // Create a test document request manually
    Route::get('/create-test-request', function() {
        try {
            $user = Auth::user();
            if (!$user) {
                return response()->json(['success' => false, 'message' => 'Not authenticated'], 401);
            }
            
            // Create a simple document request with test documents
            $documentRequest = App\Models\DocumentRequest::create([
                'user_id' => $user->id,
                'student_number' => $user->student_number ?? 'TEST123',
                'email' => $user->email,
                'contact_no' => $user->phone ?? '00000000',
                'surname' => $user->last_name ?? 'Test',
                'first_name' => $user->first_name ?? 'User',
                'middle_initial' => $user->middle_name ?? 'T',
                'course_program' => $user->course ?? 'TEST',
                'request_number' => 'REQ-' . time(), // Add missing request_number field
                'requested_documents' => ['diploma_replacement' => 1, 'evaluation' => 2],
                'status' => 'pending'
            ]);
            
            return response()->json([
                'success' => true,
                'message' => 'Test document request created',
                'request_id' => $documentRequest->id,
                'redirect' => route('upload-clearance', ['request_id' => $documentRequest->id])
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    })->name('create-test-request');
    
    // Test document request creation (bypasses validation)
    Route::post('/test-document-request', function(\Illuminate\Http\Request $request) {
        try {
            $user = Auth::user();
            if (!$user) {
                return response()->json(['success' => false, 'message' => 'Not authenticated'], 401);
            }
            
            Log::info('Test Document Request - User ID: ' . $user->id);
            Log::info('Test Document Request - User data: ' . json_encode($user->toArray()));
            
            // Create document request with test data
            $documentRequest = App\Models\DocumentRequest::create([
                'user_id' => $user->id,
                'student_number' => $user->student_number ?? 'TEST123',
                'email' => $user->email,
                'contact_no' => $user->phone ?? '00000000',
                'surname' => $user->last_name ?? 'Test',
                'first_name' => $user->first_name ?? 'User',
                'middle_initial' => $user->middle_name ?? 'T',
                'course_program' => $user->course ?? 'TEST',
                'requested_documents' => ['diploma_replacement' => 1, 'evaluation' => 2],
                'status' => 'pending'
            ]);
            
            Log::info('Test Document Request - Created with ID: ' . $documentRequest->id);
            
            return response()->json([
                'success' => true,
                'message' => 'Test document request created',
                'request_id' => $documentRequest->id,
                'redirect' => route('clearance', ['request_id' => $documentRequest->id])
            ]);
        } catch (\Exception $e) {
            Log::error('Test Document Request Error: ' . $e->getMessage());
            Log::error('Test Document Request Stack: ' . $e->getTraceAsString());
            
            return response()->json([
                'success' => false,
                'message' => 'Error creating document request: ' . $e->getMessage()
            ], 500);
        }
    })->name('test-document-request');
    
    // Clearance routes
    Route::get('/clearance', [DocumentRequestController::class, 'clearance'])->name('clearance');
    Route::post('/clearance', [DocumentRequestController::class, 'submitClearance'])->name('clearance.submit');
    
    // Upload Clearance routes
    Route::get('/upload-clearance', [DocumentRequestController::class, 'uploadClearancePage'])->name('upload-clearance');
    Route::post('/upload-clearance', [DocumentRequestController::class, 'uploadClearance'])->name('upload-clearance.store');
    Route::delete('/clearance-uploads/{id}', [DocumentRequestController::class, 'deleteClearanceUpload'])->name('clearance-uploads.delete');
    Route::delete('/document-requests/{id}', [DocumentRequestController::class, 'deleteDocumentRequest'])->name('document-requests.delete');
    Route::delete('/delete-request/{id}', [DocumentRequestController::class, 'deleteStudentRequest'])->name('delete-student-request');
    Route::post('/clearance/upload', [DocumentRequestController::class, 'uploadClearance'])->name('clearance.upload');
    
    // Submit Request routes (for documents without clearance)
    Route::get('/submit-request', [DocumentRequestController::class, 'submitRequestPage'])->name('submit-request');
    Route::post('/submit-request', [DocumentRequestController::class, 'submitRequest'])->name('submit-request.store');

    // Notification routes
    Route::get('/notifications', [App\Http\Controllers\NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/notifications/unread-count', [App\Http\Controllers\NotificationController::class, 'getUnreadCount'])->name('notifications.unread-count');
    Route::post('/notifications/mark-all-read', [App\Http\Controllers\NotificationController::class, 'markAllAsRead'])->name('notifications.mark-all-read');
    Route::get('/notifications/{id}/details', [App\Http\Controllers\NotificationController::class, 'getDetails'])->name('notifications.details');
    Route::post('/notifications/{id}/mark-read', [App\Http\Controllers\NotificationController::class, 'markAsRead'])->name('notifications.mark-read');
    
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

// Department Authentication Routes
Route::prefix('department')->name('department.')->group(function () {
    // Guest routes (not authenticated)
    Route::middleware(['session.recovery'])->group(function () {
        Route::get('/login', [DepartmentAuthController::class, 'showLoginForm'])->name('login');
        Route::post('/login', [DepartmentAuthController::class, 'login']);
    });

    // Authenticated department routes
    Route::middleware('auth:department')->group(function () {
        Route::get('/dashboard', [DepartmentDashboardController::class, 'index'])->name('dashboard');
        Route::get('/students', [DepartmentDashboardController::class, 'students'])->name('students');
        Route::get('/students/{student}', [DepartmentDashboardController::class, 'showStudent'])->name('students.show');
        Route::get('/document-requests', [DepartmentDashboardController::class, 'documentRequests'])->name('document-requests');
        Route::get('/request-document', [DepartmentDashboardController::class, 'requestDocument'])->name('request-document');
        Route::post('/request-document', [DepartmentDashboardController::class, 'storeRequest'])->name('request-document.store');
        Route::get('/request-history', [DepartmentDashboardController::class, 'requestHistory'])->name('request-history');
        Route::get('/request-history/{request}/details', [DepartmentDashboardController::class, 'getRequestDetails'])->name('request-history.details');
        Route::delete('/request-history/{request}/cancel', [DepartmentDashboardController::class, 'cancelRequest'])->name('request-history.cancel');
        Route::get('/notifications', [DepartmentDashboardController::class, 'notifications'])->name('notifications');
        Route::get('/account', [DepartmentDashboardController::class, 'account'])->name('account');
        Route::post('/account/update-info', [DepartmentDashboardController::class, 'updateInfo'])->name('account.update-info');
        Route::post('/account/change-password', [DepartmentDashboardController::class, 'changePassword'])->name('account.change-password');
        Route::post('/account/update-profile-picture', [DepartmentDashboardController::class, 'updateProfilePicture'])->name('account.update-profile-picture');
        Route::post('/send-message', [DepartmentDashboardController::class, 'sendMessage'])->name('send-message');
        Route::get('/request-details/{id}', [DepartmentDashboardController::class, 'getRequestDetails'])->name('request-details');
        Route::post('/clearance-approve/{id}', [DepartmentDashboardController::class, 'approveClearance'])->name('clearance-approve');
        Route::post('/clearance-decline/{id}', [DepartmentDashboardController::class, 'declineClearance'])->name('clearance-decline');
        
        // Cashier payment management routes
        Route::prefix('cashier')->name('cashier.')->group(function () {
            Route::get('/payments', [CashierPaymentController::class, 'index'])->name('payments.index');
            Route::get('/payments/reports', [CashierPaymentController::class, 'reports'])->name('payments.reports');
            Route::get('/payments/reports/generate', [CashierPaymentController::class, 'generateReport'])->name('payments.reports.generate');
            Route::get('/payments/{id}', [CashierPaymentController::class, 'show'])->name('payments.show');
            Route::post('/payments/{id}/approve', [CashierPaymentController::class, 'approvePayment'])->name('payments.approve');
            Route::post('/payments/{id}/reject', [CashierPaymentController::class, 'rejectPayment'])->name('payments.reject');
            Route::post('/payments/{id}/approve-late', [CashierPaymentController::class, 'approveLatePayment'])->name('payments.approve-late');
        });
        
        Route::post('/logout', [DepartmentAuthController::class, 'logout'])->name('logout');
    });
});

// Include admin routes
require __DIR__.'/admin.php';
