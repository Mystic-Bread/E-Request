<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\DocumentRequest;
use App\Models\StudentClearanceUpload;

class RequestHistoryController extends Controller
{
    /**
     * Show the Request History page.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $filter = $request->get('filter', 'all');
        
        // Build query for user's document requests
        $query = DocumentRequest::with(['clearanceUploads', 'departmentApprovals.departmentAccount.department'])
            ->where('user_id', $user->id);
        
        // Apply status filter if not 'all'
        if ($filter !== 'all') {
            $query->where('status', $filter);
        }
        
        // Get paginated results
        $documentRequests = $query->orderBy('created_at', 'desc')
            ->paginate(10)
            ->appends(['filter' => $filter]); // Preserve filter in pagination links
        
        return view('request-history', compact('documentRequests', 'filter'));
    }

    /**
     * Show detailed view of a specific document request.
     */
    public function show($id)
    {
        $user = Auth::user();
        
        // Get the specific document request with clearance uploads and department approvals
        $documentRequest = DocumentRequest::with(['clearanceUploads', 'departmentApprovals.departmentAccount.department'])
            ->where('id', $id)
            ->where('user_id', $user->id)
            ->firstOrFail();
        
        // Check if it's an AJAX request (for modal)
        if (request()->ajax()) {
            return view('request-history-details-content', compact('documentRequest'));
        }
        
        // Return full page view for direct access
        return view('request-history-details', compact('documentRequest'));
    }
}
