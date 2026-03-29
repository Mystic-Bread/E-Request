<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Models\Announcement;
use App\Models\TransactionDay;

class StudentDashboardController extends Controller
{
    public function index()
    {
        // Add debugging
        Log::info('Dashboard accessed by user: ' . Auth::id());
        
        // Get dashboard data (same as admin dashboard)
        $announcement = Announcement::where('is_published', true)->first();
        $transactionDays = TransactionDay::where('is_published', true)->get();
        
        Log::info('Dashboard data loaded - Announcement: ' . ($announcement ? 'Yes' : 'No') . ', Transaction Days: ' . $transactionDays->count());
        
        return view('dashboard', compact('announcement', 'transactionDays'));
    }
}
