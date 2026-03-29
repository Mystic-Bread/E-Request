<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\RegistrarAuthController;
use App\Http\Controllers\Admin\RegistrarDashboardController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\Admin\DocumentRequestController;
use App\Http\Controllers\Admin\DocumentController;
use App\Http\Controllers\Admin\DepartmentController;
use App\Http\Controllers\Admin\NotificationController;

// Admin Authentication Routes
Route::prefix('admin')->name('admin.')->group(function () {
    // Guest routes (not authenticated)
    Route::group([], function () {
        Route::get('/login', [RegistrarAuthController::class, 'showLoginForm'])->name('login');
        Route::post('/login', [RegistrarAuthController::class, 'login']);
    });

    // Authenticated admin routes
    Route::middleware('auth:registrar_admin')->group(function () {
        // Dashboard
        Route::get('/dashboard', [RegistrarDashboardController::class, 'index'])->name('dashboard');
        // Messages Page
        Route::get('/messages', [RegistrarDashboardController::class, 'messages'])->name('messages');
        
        // Reports
        Route::get('/reports', [RegistrarDashboardController::class, 'reports'])->name('reports');
        Route::get('/reports/download', [RegistrarDashboardController::class, 'downloadReports'])->name('reports.download');
        Route::get('/reports/print', [RegistrarDashboardController::class, 'printReport'])->name('reports.print');
        Route::get('/reports/download-pdf', [RegistrarDashboardController::class, 'downloadPDF'])->name('reports.download-pdf');
        Route::get('/reports/select-students', [RegistrarDashboardController::class, 'selectStudents'])->name('reports.select-students');
        Route::get('/reports/select-students/get-students', [RegistrarDashboardController::class, 'getStudentsByDepartment'])->name('reports.get-students');
        Route::get('/reports/student-report', [RegistrarDashboardController::class, 'studentReport'])->name('reports.student-report');
        
        // User Management
        Route::resource('users', UserManagementController::class);
        Route::get('/users/{user}/credentials', [UserManagementController::class, 'credentials'])->name('users.credentials');
        Route::get('/users-credentials', [UserManagementController::class, 'credentialsIndex'])->name('users.credentials.index');
        Route::delete('/users/{user}/credentials/delete', [UserManagementController::class, 'deleteCredential'])->name('users.credentials.delete');
        Route::delete('/users/{user}/credentials/delete-all', [UserManagementController::class, 'deleteAllCredentials'])->name('users.credentials.delete-all');
        Route::delete('/users/{user}/remove-marriage-certificate', [UserManagementController::class, 'removeMarriageCertificate'])->name('users.remove-marriage-certificate');
        
        // Document Requests
        Route::get('/document-requests', [DocumentRequestController::class, 'index'])->name('document-requests.index');
        Route::get('/document-requests/{user}', [DocumentRequestController::class, 'show'])->name('document-requests.show');
        Route::get('/document-requests/{id}/view', [DocumentRequestController::class, 'view'])->name('document-requests.view');
        Route::get('/document-requests/{id}/details', [DocumentRequestController::class, 'getDetails'])->name('document-requests.details');
        Route::post('/document-requests/{user}/process', [DocumentRequestController::class, 'process'])->name('document-requests.process');
        Route::post('/document-requests/{id}/approve', [DocumentRequestController::class, 'approveRequest'])->name('document-requests.approve');
        Route::post('/document-requests/{id}/reject', [DocumentRequestController::class, 'rejectRequest'])->name('document-requests.reject');
        Route::post('/document-requests/{id}/approve-all', [DocumentRequestController::class, 'approveRequestAndClearance'])->name('document-requests.approve-all');
        Route::post('/document-requests/{id}/reject-all', [DocumentRequestController::class, 'rejectRequestAndClearance'])->name('document-requests.reject-all');
        Route::post('/document-requests/{id}/approve-and-schedule', [DocumentRequestController::class, 'approveAndSchedule'])->name('document-requests.approve-and-schedule');
        Route::post('/document-requests/{id}/schedule-pickup', [DocumentRequestController::class, 'schedulePickup'])->name('document-requests.schedule-pickup');
        Route::post('/document-requests/{id}/mark-cleared', [DocumentRequestController::class, 'markAsCleared'])->name('document-requests.mark-cleared');
        Route::post('/clearance-uploads/{id}/approve', [DocumentRequestController::class, 'approveClearance'])->name('clearance-uploads.approve');
        Route::post('/clearance-uploads/{id}/reject', [DocumentRequestController::class, 'rejectClearance'])->name('clearance-uploads.reject');
        Route::delete('/document-requests/{id}', [DocumentRequestController::class, 'destroy'])->name('document-requests.destroy');
        Route::post('/document-requests/bulk-delete', [DocumentRequestController::class, 'bulkDelete'])->name('document-requests.bulk-delete');
        
        // Account Management
        Route::get('/account', [RegistrarDashboardController::class, 'account'])->name('account');
        Route::put('/account', [RegistrarDashboardController::class, 'updateAccount'])->name('account.update');
        Route::put('/account/password', [RegistrarDashboardController::class, 'updatePassword'])->name('account.password.update');
        
        // Dashboard Management
        Route::post('/announcement', [RegistrarDashboardController::class, 'updateAnnouncement'])->name('announcement.update');
        Route::post('/transaction-days', [RegistrarDashboardController::class, 'updateTransactionDays'])->name('transaction-days.update');
        // Broadcast Notifications
        Route::post('/notifications/broadcast', [RegistrarDashboardController::class, 'broadcastNotification'])->name('notifications.broadcast');
        // Direct Message to a Student
        Route::post('/notifications/send-direct', [RegistrarDashboardController::class, 'sendDirectMessage'])->name('notifications.send-direct');
        
        // Clearance File Management
        Route::get('/clearance-files', [RegistrarDashboardController::class, 'clearanceFiles'])->name('clearance-files.index');
        Route::post('/clearance-files', [RegistrarDashboardController::class, 'uploadClearanceFile'])->name('clearance-files.upload');
        Route::delete('/clearance-files/{clearanceFile}', [RegistrarDashboardController::class, 'deleteClearanceFile'])->name('clearance-files.delete');
        
        // Document Management
        Route::resource('documents', DocumentController::class);
        Route::post('/documents/{document}/toggle-status', [DocumentController::class, 'toggleStatus'])->name('documents.toggle-status');
        Route::get('/documents/{document}/download', [DocumentController::class, 'download'])->name('documents.download');
        
        // Department Management
        Route::resource('departments', DepartmentController::class);
        Route::post('/departments/{department}/toggle-status', [DepartmentController::class, 'toggleStatus'])->name('departments.toggle-status');
        Route::get('/departments/{department}/accounts', [DepartmentController::class, 'accounts'])->name('departments.accounts');
        Route::get('/departments/{department}/accounts/create', [DepartmentController::class, 'createAccount'])->name('departments.accounts.create');
        Route::post('/departments/{department}/accounts', [DepartmentController::class, 'storeAccount'])->name('departments.accounts.store');
        Route::delete('/departments/{department}/accounts/{account}', [DepartmentController::class, 'destroyAccount'])->name('departments.accounts.destroy');
        Route::post('/departments/{department}/accounts/{account}/toggle-status', [DepartmentController::class, 'toggleAccountStatus'])->name('departments.accounts.toggle-status');
        
        // Document Requests with Clearance Management
        Route::get('/document-requests-clearance', [RegistrarDashboardController::class, 'documentRequestsWithClearance'])->name('document-requests-clearance.index');
        Route::post('/document-requests/{id}/approve', [RegistrarDashboardController::class, 'approveRequest'])->name('document-requests.approve');
        Route::post('/document-requests/{id}/reject', [RegistrarDashboardController::class, 'rejectRequest'])->name('document-requests.reject');
        Route::post('/clearance-uploads/{id}/approve', [RegistrarDashboardController::class, 'approveClearance'])->name('clearance-uploads.approve');
        Route::post('/clearance-uploads/{id}/reject', [RegistrarDashboardController::class, 'rejectClearance'])->name('clearance-uploads.reject');
        
// Notification Management
Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllAsRead'])->name('notifications.mark-all-read');
Route::delete('/notifications/{id}', [NotificationController::class, 'destroy'])->name('notifications.destroy');
        
        // Logout
        Route::post('/logout', [RegistrarAuthController::class, 'logout'])->name('logout');
    });
});
