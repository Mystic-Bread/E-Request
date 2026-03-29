<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use App\Models\DocumentRequest;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Share unread notification count and pending requests count with all department views
        View::composer('department.*', function ($view) {
            if (Auth::guard('department')->check()) {
                /** @var \App\Models\DepartmentAccount $departmentAccount */
                $departmentAccount = Auth::guard('department')->user();
                $department = $departmentAccount->department;
                
                // Count unread notifications
                $unreadNotificationCount = $departmentAccount->unreadNotifications()->count();
                
                // Count pending document requests from students
                if ($department->isNeutral()) {
                    // Neutral departments can see all student requests
                    $pendingRequestsCount = DocumentRequest::whereHas('user', function($query) {
                        $query->where('student_number', 'not like', 'DEPT-%');
                    })->where('status', 'pending')->count();
                } else {
                    // Academic departments can only see their own students' requests
                    $pendingRequestsCount = DocumentRequest::whereHas('user', function($query) use ($department) {
                        $query->where('department_id', $department->id)
                              ->where('student_number', 'not like', 'DEPT-%');
                    })->where('status', 'pending')->count();
                }
                
                $view->with('unreadNotificationCount', $unreadNotificationCount);
                $view->with('pendingRequestsCount', $pendingRequestsCount);
            }
        });
    }
}
