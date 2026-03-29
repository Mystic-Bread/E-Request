<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\DocumentRequest;
use App\Models\Notification;
use App\Services\NotificationService;

class CashierPaymentController extends Controller
{
    /**
     * Display a listing of pending payments.
     */
    public function index(Request $request)
    {
        $departmentAccount = Auth::guard('department')->user();
        $department = $departmentAccount->department;
        
        // Verify this is the Cashier department
        $isCashier = in_array($department->code, ['CASHIER', 'CASH']) || str_contains(strtolower($department->name), 'cashier');
        if (!$isCashier) {
            abort(403, 'Access denied. This page is only for Cashier department.');
        }
        
        // Get filter from request
        $filter = $request->get('filter', 'pending');
        
        // Query for all document requests (payment is calculated dynamically from documents)
        // Filter by cashier approval status in department_approvals table
        $query = DocumentRequest::with(['user', 'departmentApprovals.departmentAccount.department']);
        
        // Apply filter based on cashier's approval in department_approvals table
        if ($filter === 'pending') {
            // Show requests that haven't been approved by cashier yet
            $query->whereIn('status', ['pending', 'approved', 'approved_scheduled'])
                  ->whereDoesntHave('departmentApprovals', function($q) use ($departmentAccount) {
                      $q->where('department_account_id', $departmentAccount->id)
                        ->where('status', 'approved');
                  });
        } elseif ($filter === 'cleared') {
            // Show requests that have been approved by cashier
            $query->whereHas('departmentApprovals', function($q) use ($departmentAccount) {
                $q->where('department_account_id', $departmentAccount->id)
                  ->where('status', 'approved');
            });
        } elseif ($filter === 'all') {
            // Show all requests
            $query->whereIn('status', ['pending', 'approved', 'approved_scheduled', 'cleared']);
        }
        
        $payments = $query->orderBy('created_at', 'desc')->paginate(15)->withQueryString();
        
        // Calculate statistics based on cashier approval
        $totalPending = DocumentRequest::whereIn('status', ['pending', 'approved', 'approved_scheduled'])
            ->whereDoesntHave('departmentApprovals', function($q) use ($departmentAccount) {
                $q->where('department_account_id', $departmentAccount->id)
                  ->where('status', 'approved');
            })->count();
        
        $totalCleared = DocumentRequest::whereHas('departmentApprovals', function($q) use ($departmentAccount) {
            $q->where('department_account_id', $departmentAccount->id)
              ->where('status', 'approved');
        })->count();
        
        // Calculate total amounts by iterating (since payment is calculated dynamically)
        $pendingRequests = DocumentRequest::whereIn('status', ['pending', 'approved', 'approved_scheduled'])
            ->whereDoesntHave('departmentApprovals', function($q) use ($departmentAccount) {
                $q->where('department_account_id', $departmentAccount->id)
                  ->where('status', 'approved');
            })->get();
        $totalAmountPending = $pendingRequests->sum(function($req) {
            return $req->total_payment;
        });
        
        $clearedRequests = DocumentRequest::whereHas('departmentApprovals', function($q) use ($departmentAccount) {
            $q->where('department_account_id', $departmentAccount->id)
              ->where('status', 'approved');
        })->get();
        $totalAmountCleared = $clearedRequests->sum(function($req) {
            return $req->total_payment;
        });
        
        return view('cashier.payments.index', compact(
            'departmentAccount',
            'department',
            'payments',
            'filter',
            'totalPending',
            'totalCleared',
            'totalAmountPending',
            'totalAmountCleared'
        ));
    }
    
    /**
     * Show payment details.
     */
    public function show($id)
    {
        $departmentAccount = Auth::guard('department')->user();
        $department = $departmentAccount->department;
        
        // Verify this is the Cashier department
        $isCashier = in_array($department->code, ['CASHIER', 'CASH']) || str_contains(strtolower($department->name), 'cashier');
        if (!$isCashier) {
            abort(403, 'Access denied.');
        }
        
        $documentRequest = DocumentRequest::with(['user', 'clearanceUploads', 'departmentApprovals.departmentAccount.department'])
            ->findOrFail($id);
        
        return view('cashier.payments.show', compact('departmentAccount', 'department', 'documentRequest'));
    }
    
    /**
     * Approve payment (mark as cleared).
     */
    public function approvePayment(Request $request, $id)
    {
        $departmentAccount = Auth::guard('department')->user();
        $department = $departmentAccount->department;
        
        // Verify this is the Cashier department
        $isCashier = in_array($department->code, ['CASHIER', 'CASH']) || str_contains(strtolower($department->name), 'cashier');
        if (!$isCashier) {
            abort(403, 'Access denied.');
        }
        
        $request->validate([
            'payment_notes' => 'nullable|string|max:500',
            'or_number' => 'nullable|string|max:100',
            'payment_amount' => 'required|numeric|min:0.01'
        ]);
        
        $documentRequest = DocumentRequest::findOrFail($id);
        
        // Record cashier's payment approval in departmentApprovals table (NOT changing main request status)
        // Only the registrar admin can approve/reject the document request itself
        $adminNotes = $documentRequest->admin_notes ?? '';
        if ($request->payment_notes) {
            $adminNotes .= ($adminNotes ? ' | ' : '') . 'Cashier Notes: ' . $request->payment_notes;
        }
        
        // Update admin notes, OR number, and payment amount
        $updateData = [
            'admin_notes' => $adminNotes,
            'payment_amount' => $request->payment_amount
        ];
        if ($request->or_number) {
            $updateData['or_number'] = $request->or_number;
        }
        $documentRequest->update($updateData);
        
        // Create or update the department approval record for cashier
        \App\Models\DepartmentApproval::updateOrCreate(
            [
                'document_request_id' => $documentRequest->id,
                'department_account_id' => $departmentAccount->id
            ],
            [
                'status' => 'approved',
                'notes' => $request->payment_notes ?? 'Payment verified and approved.'
            ]
        );
        
        // Send notification to student confirming payment
        $cashierName = $departmentAccount->name ?? 'Cashier';
        $studentFirstName = $documentRequest->user->first_name ?? $documentRequest->first_name ?? 'Student';
        $orNumber = $request->or_number ?? null;
        $paymentAmount = $request->payment_amount;
        
        $notificationMessage = 'Your payment for document request #' . $documentRequest->request_number . ' has been received and cleared by ' . $cashierName . '. Now wait for the Registrar\'s approval and date given for the pick up of your Requested document.';
        
        $notification = Notification::create([
            'user_id' => $documentRequest->user_id,
            'type' => 'payment_cleared',
            'title' => 'Payment Confirmed',
            'message' => $notificationMessage,
            'data' => [
                'request_id' => $documentRequest->id,
                'request_number' => $documentRequest->request_number,
                'pickup_date' => $documentRequest->pickup_date ? $documentRequest->pickup_date->format('Y-m-d H:i:s') : null,
                'payment_amount' => $paymentAmount,
                'or_number' => $orNumber,
                'pickup_reminder' => 'Bring your Valid ID and Bring your Payment slip to the Registrar Office to claim your Requested Documents.'
            ]
        ]);
        
        // Send email notification to Google-connected users
        $user = $documentRequest->user;
        if ($user) {
            NotificationService::sendEmailNotificationToGoogleUser(
                $user,
                $documentRequest,
                'payment_confirmed',
                'Payment Confirmed',
                $notification->message,
                $notification->data ?? []
            );
        }
        
        // Send notification to all registrar admins
        $studentName = $user ? ($user->first_name . ' ' . $user->last_name) : ($documentRequest->first_name . ' ' . $documentRequest->surname);
        NotificationService::notifyAdmins(
            'payment_approved',
            '💰 Payment Approved by Cashier',
            "Payment for document request #{$documentRequest->request_number} by {$studentName} has been approved by {$cashierName}. Amount: ₱" . number_format($paymentAmount, 2),
            [
                'request_id' => $documentRequest->id,
                'request_number' => $documentRequest->request_number,
                'student_name' => $studentName,
                'cashier_name' => $cashierName,
                'payment_amount' => $paymentAmount
            ]
        );
        
        return redirect()->route('department.cashier.payments.index')
            ->with('success', 'Payment approved successfully. Student has been notified.');
    }
    
    /**
     * Reject payment (if payment verification fails).
     */
    public function rejectPayment(Request $request, $id)
    {
        $departmentAccount = Auth::guard('department')->user();
        $department = $departmentAccount->department;
        
        // Verify this is the Cashier department
        $isCashier = in_array($department->code, ['CASHIER', 'CASH']) || str_contains(strtolower($department->name), 'cashier');
        if (!$isCashier) {
            abort(403, 'Access denied.');
        }
        
        $request->validate([
            'rejection_reason' => 'required|string|max:500'
        ]);
        
        $documentRequest = DocumentRequest::findOrFail($id);
        
        // Update admin notes with rejection reason
        $adminNotes = $documentRequest->admin_notes ?? '';
        $adminNotes .= ($adminNotes ? ' | ' : '') . 'Payment rejected by Cashier: ' . $request->rejection_reason;
        
        $documentRequest->update([
            'admin_notes' => $adminNotes
        ]);
        
        // Send notification to student
        $notification = Notification::create([
            'user_id' => $documentRequest->user_id,
            'type' => 'payment_rejected',
            'title' => 'Payment Verification Failed',
            'message' => 'Your payment for document request #' . $documentRequest->request_number . ' could not be verified. Reason: ' . $request->rejection_reason . ' Please contact the Cashier office for assistance.',
            'data' => [
                'request_id' => $documentRequest->id,
                'request_number' => $documentRequest->request_number,
                'rejection_reason' => $request->rejection_reason
            ]
        ]);
        
        // Send email notification to Google-connected users
        $user = $documentRequest->user;
        if ($user) {
            NotificationService::sendEmailNotificationToGoogleUser(
                $user,
                $documentRequest,
                'payment_rejected',
                'Payment Verification Failed',
                $notification->message,
                $notification->data ?? []
            );
        }
        
        // Send notification to all registrar admins
        $cashierName = $departmentAccount->name ?? 'Cashier';
        $studentName = $user ? ($user->first_name . ' ' . $user->last_name) : ($documentRequest->first_name . ' ' . $documentRequest->surname);
        NotificationService::notifyAdmins(
            'payment_rejected',
            '❌ Payment Rejected by Cashier',
            "Payment for document request #{$documentRequest->request_number} by {$studentName} was rejected by {$cashierName}. Reason: {$request->rejection_reason}",
            [
                'request_id' => $documentRequest->id,
                'request_number' => $documentRequest->request_number,
                'student_name' => $studentName,
                'cashier_name' => $cashierName,
                'rejection_reason' => $request->rejection_reason
            ]
        );
        
        return redirect()->route('department.cashier.payments.index')
            ->with('success', 'Payment rejection recorded. Student has been notified.');
    }

    /**
     * Approve late payment for already approved/cleared requests.
     * This is for requests that were approved before cashier could process payment.
     */
    public function approveLatePayment(Request $request, $id)
    {
        $departmentAccount = Auth::guard('department')->user();
        $department = $departmentAccount->department;
        
        // Verify this is the Cashier department
        $isCashier = in_array($department->code, ['CASHIER', 'CASH']) || str_contains(strtolower($department->name), 'cashier');
        if (!$isCashier) {
            abort(403, 'Access denied.');
        }
        
        $request->validate([
            'payment_notes' => 'nullable|string|max:500',
            'or_number' => 'nullable|string|max:100'
        ]);
        
        $documentRequest = DocumentRequest::findOrFail($id);
        
        // Verify the request has a payment amount (use calculated total_payment or has per-page pricing)
        if ($documentRequest->total_payment <= 0 && !$documentRequest->hasPerPagePricing()) {
            return back()->with('error', 'This request does not have a payment amount.');
        }
        
        // Update the document request status to cleared
        $adminNotes = $documentRequest->admin_notes ?? '';
        if ($request->payment_notes) {
            $adminNotes .= ($adminNotes ? ' | ' : '') . 'Late payment approved by Cashier: ' . $request->payment_notes;
        } else {
            $adminNotes .= ($adminNotes ? ' | ' : '') . 'Late payment approved by Cashier.';
        }
        
        $updateData = [
            'status' => 'cleared',
            'admin_notes' => $adminNotes
        ];
        if ($request->or_number) {
            $updateData['or_number'] = $request->or_number;
        }
        $documentRequest->update($updateData);
        
        // Create department approval record for cashier
        \App\Models\DepartmentApproval::updateOrCreate(
            [
                'document_request_id' => $documentRequest->id,
                'department_account_id' => $departmentAccount->id,
            ],
            [
                'status' => 'approved',
                'notes' => 'Late payment received and approved.',
            ]
        );
        
        // Send notification to student about late payment being received
        $orNumber = $request->or_number ?? null;
        $notification = Notification::create([
            'user_id' => $documentRequest->user_id,
            'type' => 'late_payment_cleared',
            'title' => '⚠️ Late Payment Received - Document Ready',
            'message' => 'Your late payment for document request #' . $documentRequest->request_number . ' has been received and processed by the Cashier. Please note that your payment was late. Your documents are now ready for pickup.',
            'data' => [
                'request_id' => $documentRequest->id,
                'request_number' => $documentRequest->request_number,
                'pickup_date' => $documentRequest->pickup_date ? $documentRequest->pickup_date->format('Y-m-d H:i:s') : null,
                'payment_amount' => $documentRequest->total_payment,
                'or_number' => $orNumber,
                'is_late_payment' => true,
                'pickup_reminder' => 'Bring your Valid ID and Bring your Payment slip to the Registrar Office to claim your Requested Documents.'
            ]
        ]);
        
        // Send email notification to Google-connected users with late payment notice
        $user = $documentRequest->user;
        if ($user) {
            NotificationService::sendDirectMessageEmail(
                $user,
                '⚠️ Late Payment Received - Document Ready',
                'Your late payment for document request #' . $documentRequest->request_number . ' (₱' . number_format($documentRequest->total_payment, 2) . ') has been received and processed by the Cashier.' . "\n\n" .
                'Please note that your payment was late. In the future, please ensure timely payment to avoid delays.' . "\n\n" .
                'Your documents are now ready for pickup.' . 
                ($documentRequest->pickup_date ? "\n\nPickup Date: " . $documentRequest->pickup_date->format('M d, Y') : ''),
                $departmentAccount->name,
                'Cashier'
            );
        }
        
        return redirect()->route('department.cashier.payments.index')
            ->with('success', 'Late payment approved successfully. Student has been notified about the late payment.');
    }

    /**
     * Display payment reports and statistics.
     */
    public function reports(Request $request)
    {
        $departmentAccount = Auth::guard('department')->user();
        $department = $departmentAccount->department;
        
        // Verify this is the Cashier department
        $isCashier = in_array($department->code, ['CASHIER', 'CASH']) || str_contains(strtolower($department->name), 'cashier');
        if (!$isCashier) {
            abort(403, 'Access denied. This page is only for Cashier department.');
        }
        
        // Get selected month/year or default to current
        $selectedMonth = $request->get('month', now()->month);
        $selectedYear = $request->get('year', now()->year);
        
        // Get all approved payments by this cashier
        $approvedPayments = DocumentRequest::with(['user', 'departmentApprovals'])
            ->whereHas('departmentApprovals', function($q) use ($departmentAccount) {
                $q->where('department_account_id', $departmentAccount->id)
                  ->where('status', 'approved');
            })
            ->get();
        
        // Monthly statistics for selected month
        $monthlyPayments = $approvedPayments->filter(function($request) use ($selectedMonth, $selectedYear) {
            $approval = $request->departmentApprovals->first();
            if ($approval && $approval->updated_at) {
                return $approval->updated_at->month == $selectedMonth && $approval->updated_at->year == $selectedYear;
            }
            return false;
        });
        
        $monthlyTotal = $monthlyPayments->sum('total_payment');
        $monthlyCount = $monthlyPayments->count();
        
        // Yearly statistics
        $yearlyPayments = $approvedPayments->filter(function($request) use ($selectedYear) {
            $approval = $request->departmentApprovals->first();
            if ($approval && $approval->updated_at) {
                return $approval->updated_at->year == $selectedYear;
            }
            return false;
        });
        
        $yearlyTotal = $yearlyPayments->sum('total_payment');
        $yearlyCount = $yearlyPayments->count();
        
        // All-time statistics
        $allTimeTotal = $approvedPayments->sum('total_payment');
        $allTimeCount = $approvedPayments->count();
        
        // Monthly breakdown for chart (last 12 months)
        $monthlyBreakdown = [];
        for ($i = 11; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $month = $date->month;
            $year = $date->year;
            
            $monthPayments = $approvedPayments->filter(function($request) use ($month, $year) {
                $approval = $request->departmentApprovals->first();
                if ($approval && $approval->updated_at) {
                    return $approval->updated_at->month == $month && $approval->updated_at->year == $year;
                }
                return false;
            });
            
            $monthlyBreakdown[] = [
                'month' => $date->format('M Y'),
                'total' => $monthPayments->sum('total_payment'),
                'count' => $monthPayments->count()
            ];
        }
        
        // Get available years for dropdown
        $availableYears = $approvedPayments->map(function($request) {
            $approval = $request->departmentApprovals->first();
            return $approval && $approval->updated_at ? $approval->updated_at->year : null;
        })->filter()->unique()->sort()->values();
        
        if ($availableYears->isEmpty()) {
            $availableYears = collect([now()->year]);
        }
        
        return view('cashier.payments.reports', compact(
            'departmentAccount',
            'selectedMonth',
            'selectedYear',
            'monthlyTotal',
            'monthlyCount',
            'yearlyTotal',
            'yearlyCount',
            'allTimeTotal',
            'allTimeCount',
            'monthlyBreakdown',
            'monthlyPayments',
            'availableYears'
        ));
    }

    /**
     * Generate a printable/downloadable report.
     */
    public function generateReport(Request $request)
    {
        $departmentAccount = Auth::guard('department')->user();
        $department = $departmentAccount->department;
        
        // Verify this is the Cashier department
        $isCashier = in_array($department->code, ['CASHIER', 'CASH']) || str_contains(strtolower($department->name), 'cashier');
        if (!$isCashier) {
            abort(403, 'Access denied. This page is only for Cashier department.');
        }
        
        $selectedMonth = $request->get('month', now()->month);
        $selectedYear = $request->get('year', now()->year);
        
        // Get approved payments for the selected month
        $payments = DocumentRequest::with(['user', 'departmentApprovals'])
            ->whereHas('departmentApprovals', function($q) use ($departmentAccount) {
                $q->where('department_account_id', $departmentAccount->id)
                  ->where('status', 'approved');
            })
            ->get()
            ->filter(function($request) use ($selectedMonth, $selectedYear) {
                $approval = $request->departmentApprovals->first();
                if ($approval && $approval->updated_at) {
                    return $approval->updated_at->month == $selectedMonth && $approval->updated_at->year == $selectedYear;
                }
                return false;
            })
            ->sortBy(function($request) {
                return $request->departmentApprovals->first()->updated_at ?? now();
            });
        
        $totalAmount = $payments->sum('total_payment');
        $monthName = \Carbon\Carbon::create($selectedYear, $selectedMonth, 1)->format('F Y');
        
        // Check if CSV format is requested
        if ($request->get('format') === 'csv') {
            $csvContent = "Request No.,Student Name,Student No.,Amount,OR Number,Date Paid\n";
            foreach ($payments as $payment) {
                $csvContent .= $payment->request_number . ",";
                $csvContent .= '"' . ($payment->user->name ?? 'N/A') . '",';
                $csvContent .= ($payment->user->student_number ?? 'N/A') . ",";
                $csvContent .= $payment->total_payment . ",";
                $csvContent .= ($payment->or_number ?? 'N/A') . ",";
                $csvContent .= ($payment->departmentApprovals->first()->updated_at->format('Y-m-d') ?? 'N/A') . "\n";
            }
            $csvContent .= "\nTotal Amount:," . $totalAmount . "\n";
            
            $filename = 'payment_report_' . $monthName . '.csv';
            
            return response($csvContent)
                ->header('Content-Type', 'text/csv')
                ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
        }
        
        return view('cashier.payments.report-print', compact(
            'departmentAccount',
            'payments',
            'totalAmount',
            'monthName',
            'selectedMonth',
            'selectedYear'
        ));
    }
}
