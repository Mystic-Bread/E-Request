<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Payment Details - Cashier</title>
    <link rel="icon" type="image/png" href="{{ asset('/img/USTPLOGO.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .sidebar-active {
            border-left: 4px solid #1f2937 !important;
            background-color: #f3f4f6 !important;
        }
        #sidebar {
            min-height: 100vh;
        }
    </style>
</head>
<body class="bg-gray-100">
    <div class="flex min-h-screen">
        <!-- Left Sidebar -->
        <div id="sidebar" class="w-64 bg-white shadow-lg flex flex-col fixed md:relative min-h-screen z-40">
            <!-- USTP Logo Section -->
            <div class="p-6 border-b border-gray-200">
                <div class="text-center">
                    <div class="mb-4">
                        <div class="w-24 h-24 mx-auto rounded-lg flex items-center justify-center relative overflow-hidden">
                            <img src="{{ asset('/img/USTPLOGO.png') }}" alt="USTP Logo" class="w-full h-full object-cover">
                        </div>
                    </div>
                    <div class="relative">
                        <div class="text-xs font-semibold text-gray-600 leading-tight">
                            UNIVERSITY OF SCIENCE AND<br>
                            TECHNOLOGY OF SOUTHERN<br>
                            PHILIPPINES
                        </div>
                    </div>
                </div>
            </div>

            <!-- Cashier Profile Section -->
            <div class="p-6 border-b border-gray-200">
                <div class="flex flex-col items-center">
                    <div class="w-20 h-20 bg-gray-300 rounded-full mb-3 flex items-center justify-center overflow-hidden">
                        @if($departmentAccount->profile_picture)
                            <img src="{{ asset('storage/' . $departmentAccount->profile_picture) }}" alt="Profile Picture" class="w-full h-full object-cover">
                        @else
                            <i class="fas fa-cash-register text-2xl text-gray-600"></i>
                        @endif
                    </div>
                    <h3 class="text-lg font-semibold text-gray-800 mb-2">{{ $departmentAccount->name }}</h3>
                    <div class="text-black px-3 py-1 rounded-full text-sm font-medium" style="background-color: #ffbe0b;">
                        Cashier
                    </div>
                </div>
            </div>

            <!-- Navigation Menu -->
            <nav class="flex-1 p-4">
                <ul class="space-y-2">
                    <li>
                        <a href="{{ route('department.dashboard') }}" class="flex items-center px-4 py-3 text-gray-600 rounded-lg {{ request()->routeIs('department.dashboard') ? 'sidebar-active' : '' }}">
                            <i class="fas fa-tachometer-alt mr-3"></i>
                            Dashboard
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('department.document-requests') }}" class="flex items-center px-4 py-3 text-gray-600 rounded-lg {{ request()->routeIs('department.document-requests') ? 'sidebar-active' : '' }}">
                            <i class="fas fa-eye mr-3"></i>
                            View Requests
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('department.students') }}" class="flex items-center px-4 py-3 text-gray-600 rounded-lg {{ request()->routeIs('department.students') ? 'sidebar-active' : '' }}">
                            <i class="fas fa-users mr-3"></i>
                            View Students
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('department.cashier.payments.index') }}" class="flex items-center px-4 py-3 text-gray-600 rounded-lg sidebar-active">
                            <i class="fas fa-money-check-alt mr-3"></i>
                            Payment Management
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('department.request-history') }}" class="flex items-center px-4 py-3 text-gray-600 rounded-lg {{ request()->routeIs('department.request-history') ? 'sidebar-active' : '' }}">
                            <i class="fas fa-history mr-3"></i>
                            Request History
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('department.notifications') }}" class="flex items-center px-4 py-3 text-gray-600 rounded-lg {{ request()->routeIs('department.notifications') ? 'sidebar-active' : '' }}">
                            <i class="fas fa-bell mr-3"></i>
                            Notifications
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('department.account') }}" class="flex items-center px-4 py-3 text-gray-600 rounded-lg {{ request()->routeIs('department.account') ? 'sidebar-active' : '' }}">
                            <i class="fas fa-user-cog mr-3"></i>
                            Account
                        </a>
                    </li>
                    <li>
                        <form action="{{ route('department.logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full flex items-center justify-center px-4 py-2 text-white rounded-lg transition-colors" style="background-color: #023e8a;" onmouseover="this.style.backgroundColor='#022d6b'" onmouseout="this.style.backgroundColor='#023e8a'">
                                <i class="fas fa-sign-out-alt mr-2"></i>
                                Log Out
                            </button>
                        </form>
                    </li>
                </ul>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden md:ml-0">
            <!-- Header -->
            <div class="bg-white shadow-sm border-b border-gray-200 px-6 py-4">
                <div class="flex items-center justify-between">
                    <div>
                        <a href="{{ route('department.cashier.payments.index') }}" class="text-blue-600 hover:text-blue-800 mb-2 inline-block">
                            <i class="fas fa-arrow-left mr-2"></i>Back to Payments
                        </a>
                        <h1 class="text-2xl font-bold text-gray-900">Payment Details</h1>
                        <p class="text-gray-600 mt-1">Request #{{ $documentRequest->request_number }}</p>
                    </div>
                </div>
            </div>

            <!-- Main Content Area -->
            <div class="flex-1 p-8 overflow-y-auto">
                @if(session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                        {{ session('error') }}
                    </div>
                @endif

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <!-- Left Column - Payment Information -->
                    <div class="lg:col-span-2 space-y-6">
                        <!-- Payment Summary -->
                        <div class="bg-white rounded-lg shadow p-6">
                            <h2 class="text-xl font-bold text-gray-900 mb-4">Payment Summary</h2>
                            <div class="space-y-4">
                                <div class="flex justify-between items-center pb-4 border-b">
                                    <span class="text-gray-600">Request Number:</span>
                                    <span class="font-semibold text-gray-900">{{ $documentRequest->request_number }}</span>
                                </div>
                                <div class="flex justify-between items-center pb-4 border-b">
                                    <span class="text-gray-600">Student Name:</span>
                                    <span class="font-semibold text-gray-900">{{ $documentRequest->user->name ?? 'N/A' }}</span>
                                </div>
                                <div class="flex justify-between items-center pb-4 border-b">
                                    <span class="text-gray-600">Student Number:</span>
                                    <span class="font-semibold text-gray-900">{{ $documentRequest->student_number }}</span>
                                </div>
                                <div class="flex justify-between items-center pb-4 border-b">
                                    <span class="text-gray-600">Email:</span>
                                    <span class="font-semibold text-gray-900">{{ $documentRequest->email }}</span>
                                </div>
                                <div class="flex justify-between items-center pb-4 border-b">
                                    <span class="text-gray-600">Course/Program:</span>
                                    <span class="font-semibold text-gray-900">{{ $documentRequest->course_program }}</span>
                                </div>
                                <div class="flex justify-between items-center pb-4 border-b">
                                    <span class="text-gray-600">Request Date:</span>
                                    <span class="font-semibold text-gray-900">{{ $documentRequest->created_at->format('M d, Y') }}</span>
                                </div>
                                @if($documentRequest->pickup_date)
                                <div class="flex justify-between items-center pb-4 border-b">
                                    <span class="text-gray-600">Pickup Date:</span>
                                    <span class="font-semibold text-gray-900">{{ $documentRequest->pickup_date->format('M d, Y \a\t g:i A') }}</span>
                                </div>
                                @endif
                                @php
                                    $hasPerPage = $documentRequest->hasPerPagePricing();
                                    $perPageDocs = [];
                                    if ($hasPerPage && $documentRequest->requested_documents) {
                                        foreach ($documentRequest->requested_documents as $docKey => $qty) {
                                            if ($qty > 0) {
                                                $doc = \App\Models\Document::where('key', $docKey)->first();
                                                if ($doc && $doc->price_per_page > 0) {
                                                    $perPageDocs[] = ['name' => $doc->name, 'rate' => $doc->price_per_page, 'qty' => $qty];
                                                }
                                            }
                                        }
                                    }
                                @endphp
                                @if($hasPerPage && count($perPageDocs) > 0)
                                <div class="flex justify-between items-center pt-4">
                                    <span class="text-lg font-bold text-gray-900">Per-Page Rate:</span>
                                    <span class="text-2xl font-bold text-blue-600">
                                        @foreach($perPageDocs as $ppDoc)
                                            ₱{{ number_format($ppDoc['rate'], 2) }}/page
                                            @if(!$loop->last), @endif
                                        @endforeach
                                    </span>
                                </div>
                                <div class="mt-2 p-2 bg-blue-50 border border-blue-200 rounded text-sm text-blue-700">
                                    <i class="fas fa-calculator mr-1"></i>
                                    Calculate: (Number of pages) × ₱{{ number_format($perPageDocs[0]['rate'], 2) }} = Total Amount
                                </div>
                                @else
                                <div class="flex justify-between items-center pt-4">
                                    <span class="text-lg font-bold text-gray-900">Payment Amount:</span>
                                    <span class="text-2xl font-bold text-green-600">₱{{ number_format($documentRequest->total_payment, 2) }}</span>
                                </div>
                                @endif
                            </div>
                        </div>

                        <!-- Requested Documents -->
                        <div class="bg-white rounded-lg shadow p-6">
                            <h2 class="text-xl font-bold text-gray-900 mb-4">Requested Documents</h2>
                            <div class="space-y-2">
                                @if($documentRequest->requested_documents)
                                    @foreach($documentRequest->requested_documents as $docKey => $quantity)
                                        @if($quantity > 0)
                                            @php
                                                $doc = \App\Models\Document::where('key', $docKey)->first();
                                            @endphp
                                            <div class="flex justify-between items-center p-3 bg-gray-50 rounded">
                                                <div>
                                                    <span class="text-gray-700">{{ $doc->name ?? $docKey }}</span>
                                                    @if($doc && $doc->price_per_page && $doc->price_per_page > 0)
                                                        <span class="text-xs text-blue-600 ml-2">(₱{{ number_format($doc->price_per_page, 2) }}/page)</span>
                                                    @endif
                                                </div>
                                                <div class="text-right">
                                                    <span class="font-semibold text-gray-900">Qty: {{ $quantity }}</span>
                                                    @if($doc)
                                                        <div class="text-sm text-gray-600">
                                                            @if($doc->price_per_page && $doc->price == 0)
                                                                ₱{{ number_format($doc->price_per_page, 2) }}/page
                                                            @elseif($doc->price_per_page && $doc->price > 0)
                                                                ₱{{ number_format($doc->price * $quantity, 2) }} + per page
                                                            @else
                                                                ₱{{ number_format($doc->price * $quantity, 2) }}
                                                            @endif
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        @endif
                                    @endforeach
                                @else
                                    <p class="text-gray-500">No documents found.</p>
                                @endif
                            </div>
                        </div>

                        <!-- Admin Notes -->
                        @if($documentRequest->admin_notes)
                        <div class="bg-white rounded-lg shadow p-6">
                            <h2 class="text-xl font-bold text-gray-900 mb-4">Notes</h2>
                            <p class="text-gray-700">{{ $documentRequest->admin_notes }}</p>
                        </div>
                        @endif
                    </div>

                    <!-- Right Column - Actions -->
                    <div class="space-y-6">
                        <!-- Status Card -->
                        <div class="bg-white rounded-lg shadow p-6">
                            <h2 class="text-xl font-bold text-gray-900 mb-4">Payment Status</h2>
                            @if($documentRequest->status === 'cleared')
                                <div class="bg-green-100 border border-green-400 text-green-800 px-4 py-3 rounded">
                                    <div class="flex items-center">
                                        <i class="fas fa-check-circle mr-2"></i>
                                        <span class="font-semibold">Payment Cleared</span>
                                    </div>
                                    <p class="text-sm mt-2">This payment has been approved and cleared.</p>
                                </div>
                            @else
                                <div class="bg-yellow-100 border border-yellow-400 text-yellow-800 px-4 py-3 rounded">
                                    <div class="flex items-center">
                                        <i class="fas fa-clock mr-2"></i>
                                        <span class="font-semibold">Pending Approval</span>
                                    </div>
                                    <p class="text-sm mt-2">Waiting for payment verification and approval.</p>
                                </div>
                            @endif
                            
                            <!-- OR Number Display (if already set) -->
                            @if($documentRequest->or_number)
                                <div class="mt-4 p-4 bg-blue-50 border border-blue-200 rounded">
                                    <label class="block text-lg font-bold mb-2" style="color: #023e8a;">Official Receipt (OR) Number</label>
                                    <p class="text-xl font-bold" style="color: #023e8a;">{{ $documentRequest->or_number }}</p>
                                </div>
                            @endif
                        </div>

                        <!-- Action Buttons -->
                        @php
                            // Check if cashier has already approved this request
                            $cashierApproval = $documentRequest->departmentApprovals->first(function($approval) use ($departmentAccount) {
                                return $approval->department_account_id === $departmentAccount->id;
                            });
                            $hasCashierApproved = $cashierApproval && $cashierApproval->status === 'approved';
                        @endphp
                        
                        @if($documentRequest->status === 'cleared' && $hasCashierApproved)
                            {{-- Already cleared and approved by this cashier --}}
                        @elseif($documentRequest->status === 'pending' && !$hasCashierApproved)
                            {{-- Pending request - normal payment approval flow --}}
                            <div class="bg-white rounded-lg shadow p-6">
                                <h2 class="text-xl font-bold text-gray-900 mb-4">Actions</h2>
                                
                                <!-- Approve Payment Form -->
                                <form action="{{ route('department.cashier.payments.approve', $documentRequest->id) }}" method="POST" class="mb-4">
                                    @csrf
                                    <!-- OR Number Field -->
                                    <div class="mb-4">
                                        <label for="or_number" class="block text-lg font-bold mb-2" style="color: #023e8a;">Official Receipt (OR) Number</label>
                                        <input type="text" name="or_number" id="or_number" 
                                               class="w-full px-4 py-3 text-lg font-bold border-2 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                               style="color: #023e8a; border-color: #023e8a;"
                                               placeholder="Enter OR Number...">
                                    </div>
                                    <!-- Payment Amount Field -->
                                    <div class="mb-4">
                                        <label for="payment_amount" class="block text-lg font-bold mb-2" style="color: #16a34a;">Payment Amount (₱) *</label>
                                        <input type="number" name="payment_amount" id="payment_amount" step="0.01" min="0" required
                                               class="w-full px-4 py-3 text-lg font-bold border-2 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                                               style="color: #16a34a; border-color: #16a34a;"
                                               placeholder="Enter payment amount..."
                                               value="{{ $documentRequest->total_payment > 0 ? number_format($documentRequest->total_payment, 2, '.', '') : '' }}">
                                    </div>
                                    <div class="mb-4">
                                        <label for="payment_notes" class="block text-sm font-medium text-gray-700 mb-2">Payment Notes (Optional)</label>
                                        <textarea name="payment_notes" id="payment_notes" rows="3" 
                                                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                                                  placeholder="Add any notes about the payment..."></textarea>
                                    </div>
                                    <button type="submit" 
                                            class="w-full bg-green-600 text-white px-4 py-3 rounded-lg font-semibold hover:bg-green-700 transition-colors">
                                        <i class="fas fa-check-circle mr-2"></i>Approve Payment
                                    </button>
                                </form>

                                <!-- Reject Payment Form -->
                                <form action="{{ route('department.cashier.payments.reject', $documentRequest->id) }}" method="POST" 
                                      onsubmit="return confirm('Are you sure you want to reject this payment?');">
                                    @csrf
                                    <div class="mb-4">
                                        <label for="rejection_reason" class="block text-sm font-medium text-gray-700 mb-2">Rejection Reason *</label>
                                        <textarea name="rejection_reason" id="rejection_reason" rows="3" required
                                                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500"
                                                  placeholder="Enter reason for rejection..."></textarea>
                                    </div>
                                    <button type="submit" 
                                            class="w-full bg-red-600 text-white px-4 py-3 rounded-lg font-semibold hover:bg-red-700 transition-colors">
                                        <i class="fas fa-times-circle mr-2"></i>Reject Payment
                                    </button>
                                </form>
                            </div>
                        @elseif($documentRequest->status === 'approved' && !$hasCashierApproved)
                            {{-- Request is approved but cashier hasn't approved payment yet - this is a late payment scenario --}}
                            <div class="bg-white rounded-lg shadow p-6">
                                <h2 class="text-xl font-bold text-gray-900 mb-4">Actions</h2>
                                
                                <!-- Late Payment Notice -->
                                <div class="bg-orange-100 border border-orange-400 text-orange-800 px-4 py-3 rounded mb-4">
                                    <div class="flex items-center">
                                        <i class="fas fa-exclamation-triangle mr-2"></i>
                                        <span class="font-semibold">Late Payment</span>
                                    </div>
                                    <p class="text-sm mt-2">This request was already approved before payment was processed. Approving this will mark it as a late payment and notify the student.</p>
                                </div>
                                
                                <!-- Approve Late Payment Form -->
                                <form action="{{ route('department.cashier.payments.approve-late', $documentRequest->id) }}" method="POST" class="mb-4">
                                    @csrf
                                    <!-- OR Number Field -->
                                    <div class="mb-4">
                                        <label for="or_number_late" class="block text-lg font-bold mb-2" style="color: #023e8a;">Official Receipt (OR) Number</label>
                                        <input type="text" name="or_number" id="or_number_late" 
                                               class="w-full px-4 py-3 text-lg font-bold border-2 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                               style="color: #023e8a; border-color: #023e8a;"
                                               placeholder="Enter OR Number...">
                                    </div>
                                    <div class="mb-4">
                                        <label for="payment_notes" class="block text-sm font-medium text-gray-700 mb-2">Payment Notes (Optional)</label>
                                        <textarea name="payment_notes" id="payment_notes" rows="3" 
                                                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-orange-500"
                                                  placeholder="Add any notes about the late payment..."></textarea>
                                    </div>
                                    <button type="submit" 
                                            class="w-full bg-orange-600 text-white px-4 py-3 rounded-lg font-semibold hover:bg-orange-700 transition-colors">
                                        <i class="fas fa-check-circle mr-2"></i>Approve Late Payment
                                    </button>
                                </form>

                                <!-- Reject Payment Form -->
                                <form action="{{ route('department.cashier.payments.reject', $documentRequest->id) }}" method="POST" 
                                      onsubmit="return confirm('Are you sure you want to reject this payment?');">
                                    @csrf
                                    <div class="mb-4">
                                        <label for="rejection_reason" class="block text-sm font-medium text-gray-700 mb-2">Rejection Reason *</label>
                                        <textarea name="rejection_reason" id="rejection_reason" rows="3" required
                                                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500"
                                                  placeholder="Enter reason for rejection..."></textarea>
                                    </div>
                                    <button type="submit" 
                                            class="w-full bg-red-600 text-white px-4 py-3 rounded-lg font-semibold hover:bg-red-700 transition-colors">
                                        <i class="fas fa-times-circle mr-2"></i>Reject Payment
                                    </button>
                                </form>
                            </div>
                        @elseif($documentRequest->status !== 'cleared' && !$hasCashierApproved)
                            {{-- Normal payment approval flow --}}
                            <div class="bg-white rounded-lg shadow p-6">
                                <h2 class="text-xl font-bold text-gray-900 mb-4">Actions</h2>
                                
                                <!-- Approve Payment Form -->
                                <form action="{{ route('department.cashier.payments.approve', $documentRequest->id) }}" method="POST" class="mb-4">
                                    @csrf
                                    <!-- OR Number Field -->
                                    <div class="mb-4">
                                        <label for="or_number_normal" class="block text-lg font-bold mb-2" style="color: #023e8a;">Official Receipt (OR) Number</label>
                                        <input type="text" name="or_number" id="or_number_normal" 
                                               class="w-full px-4 py-3 text-lg font-bold border-2 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                               style="color: #023e8a; border-color: #023e8a;"
                                               placeholder="Enter OR Number...">
                                    </div>
                                    <!-- Payment Amount Field -->
                                    <div class="mb-4">
                                        <label for="payment_amount_normal" class="block text-lg font-bold mb-2" style="color: #16a34a;">Payment Amount (₱) *</label>
                                        <input type="number" name="payment_amount" id="payment_amount_normal" step="0.01" min="0" required
                                               class="w-full px-4 py-3 text-lg font-bold border-2 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                                               style="color: #16a34a; border-color: #16a34a;"
                                               placeholder="Enter payment amount..."
                                               value="{{ $documentRequest->total_payment > 0 ? number_format($documentRequest->total_payment, 2, '.', '') : '' }}">
                                    </div>
                                    <div class="mb-4">
                                        <label for="payment_notes_normal" class="block text-sm font-medium text-gray-700 mb-2">Payment Notes (Optional)</label>
                                        <textarea name="payment_notes" id="payment_notes_normal" rows="3" 
                                                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                                                  placeholder="Add any notes about the payment..."></textarea>
                                    </div>
                                    <button type="submit" 
                                            class="w-full bg-green-600 text-white px-4 py-3 rounded-lg font-semibold hover:bg-green-700 transition-colors">
                                        <i class="fas fa-check-circle mr-2"></i>Approve Payment
                                    </button>
                                </form>

                                <!-- Reject Payment Form -->
                                <form action="{{ route('department.cashier.payments.reject', $documentRequest->id) }}" method="POST" 
                                      onsubmit="return confirm('Are you sure you want to reject this payment?');">
                                    @csrf
                                    <div class="mb-4">
                                        <label for="rejection_reason" class="block text-sm font-medium text-gray-700 mb-2">Rejection Reason *</label>
                                        <textarea name="rejection_reason" id="rejection_reason" rows="3" required
                                                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500"
                                                  placeholder="Enter reason for rejection..."></textarea>
                                    </div>
                                    <button type="submit" 
                                            class="w-full bg-red-600 text-white px-4 py-3 rounded-lg font-semibold hover:bg-red-700 transition-colors">
                                        <i class="fas fa-times-circle mr-2"></i>Reject Payment
                                    </button>
                                </form>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

