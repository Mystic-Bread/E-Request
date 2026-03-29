<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>View Requests - {{ $department->name }}</title>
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
        #sidebar nav a {
            transition: none !important;
        }
        #sidebar nav a:hover:not(.sidebar-active) {
            background-color: transparent !important;
            background: transparent !important;
        }
        #sidebar nav ul li a:hover:not(.sidebar-active) {
            background-color: transparent !important;
            background: transparent !important;
        }
        nav a:hover:not(.sidebar-active) {
            background-color: transparent !important;
            background: transparent !important;
        }
        .flex.items-center.px-4.py-3.text-gray-600.rounded-lg:hover:not(.sidebar-active) {
            background-color: transparent !important;
            background: transparent !important;
        }
    </style>
</head>
<body class="bg-gray-100">
    @php
        $isCashier = in_array($department->code ?? '', ['CASHIER', 'CASH']) || str_contains(strtolower($department->name ?? ''), 'cashier');
    @endphp
    <div class="flex min-h-screen">
        <!-- Left Sidebar -->
        <div id="sidebar" class="w-64 bg-white shadow-lg flex flex-col fixed md:relative min-h-screen z-40">
            <!-- USTP Logo Section -->
            <div class="p-6 border-b border-gray-200">
                <div class="text-center">
                    <!-- USTP Official Logo -->
                    <div class="mb-4">
                        <div class="w-24 h-24 mx-auto rounded-lg flex items-center justify-center relative overflow-hidden">
                            <img src="{{ asset('/img/USTPLOGO.png') }}" alt="USTP Logo" class="w-full h-full object-cover">
                        </div>
                    </div>
                    
                    <!-- University Text -->
                    <div class="relative">
                        <div class="text-xs font-semibold text-gray-600 leading-tight">
                            UNIVERSITY OF SCIENCE AND<br>
                            TECHNOLOGY OF SOUTHERN<br>
                            PHILIPPINES
                        </div>
                    </div>
                </div>
            </div>

            <!-- Department Profile Section -->
            <div class="p-6 border-b border-gray-200">
                <div class="flex flex-col items-center">
                    <!-- Profile Picture -->
                    <div class="w-20 h-20 bg-gray-300 rounded-full mb-3 flex items-center justify-center overflow-hidden">
                        @if($departmentAccount->profile_picture)
                            <img src="{{ asset('storage/' . $departmentAccount->profile_picture) }}" 
                                 alt="Profile Picture" 
                                 class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center">
                                <i class="fas fa-user text-white text-2xl"></i>
                            </div>
                        @endif
                    </div>
                    <!-- Department Name -->
                    <h3 class="text-lg font-semibold text-gray-800 mb-2">{{ $departmentAccount->name }}</h3>
                    <!-- Department Badge -->
                    <div class="text-black px-3 py-1 rounded-full text-sm font-medium" style="background-color: #ffbe0b;">
                        {{ in_array($department->code, ['CASHIER', 'CASH']) || str_contains(strtolower($department->name), 'cashier') ? 'Cashier' : 'Department' }}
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
                        <a href="{{ route('department.document-requests') }}" class="flex items-center px-4 py-3 text-gray-600 rounded-lg {{ request()->routeIs('department.document-requests') ? 'sidebar-active' : '' }} relative">
                            <i class="fas fa-eye mr-3"></i>
                            View Requests
                            @if(isset($pendingRequestsCount) && $pendingRequestsCount > 0)
                                <span class="absolute left-6 top-2 inline-flex items-center justify-center w-5 h-5 text-xs font-bold text-white bg-red-500 rounded-full">
                                    {{ $pendingRequestsCount > 9 ? '9+' : $pendingRequestsCount }}
                                </span>
                            @endif
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('department.students') }}" class="flex items-center px-4 py-3 text-gray-600 rounded-lg {{ request()->routeIs('department.students') ? 'sidebar-active' : '' }}">
                            <i class="fas fa-users mr-3"></i>
                            View Students
                        </a>
                    </li>
                    @if($isCashier)
                    <li>
                        <a href="{{ route('department.cashier.payments.index') }}" class="flex items-center px-4 py-3 text-gray-600 rounded-lg {{ request()->routeIs('department.cashier.payments.*') ? 'sidebar-active' : '' }}">
                            <i class="fas fa-money-check-alt mr-3"></i>
                            Payment Management
                        </a>
                    </li>
                    @endif
                    <li>
                        <a href="{{ route('department.request-history') }}" class="flex items-center px-4 py-3 text-gray-600 rounded-lg {{ request()->routeIs('department.request-history') ? 'sidebar-active' : '' }}">
                            <i class="fas fa-history mr-3"></i>
                            Request History
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('department.notifications') }}" class="flex items-center px-4 py-3 text-gray-600 rounded-lg {{ request()->routeIs('department.notifications') ? 'sidebar-active' : '' }} relative">
                            <i class="fas fa-bell mr-3"></i>
                            Notifications
                            @if(isset($unreadNotificationCount) && $unreadNotificationCount > 0)
                                <span class="absolute left-6 top-2 inline-flex items-center justify-center w-5 h-5 text-xs font-bold text-white bg-red-500 rounded-full">
                                    {{ $unreadNotificationCount > 9 ? '9+' : $unreadNotificationCount }}
                                </span>
                            @endif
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
        <div class="flex-1 ml-64 md:ml-0">
            <!-- Header -->
            <div class="bg-gradient-to-r from-blue-600 to-purple-600 shadow-lg">
                <div class="px-6 py-8">
                    <div class="flex items-center justify-between">
                        <div>
                            <div class="flex items-center mb-2">
                                <!-- Mobile menu button -->
                                <button id="mobile-menu-button" class="md:hidden text-blue-100 hover:text-white mr-4">
                                    <i class="fas fa-bars text-xl"></i>
                                </button>
                                <a href="{{ route('department.dashboard') }}" class="text-blue-100 hover:text-white mr-4">
                                    <i class="fas fa-arrow-left text-xl"></i>
                                </a>
                                <h1 class="text-3xl font-bold text-white">Student Document Requests</h1>
                            </div>
                            <p class="text-blue-100 text-lg">{{ $department->name }} Department</p>
                        </div>
                        <div class="flex items-center space-x-4">
                            <div class="bg-white bg-opacity-20 backdrop-blur-sm rounded-xl px-6 py-4 text-white">
                                <div class="flex items-center">
                                    <div class="w-10 h-10 bg-white bg-opacity-30 rounded-full flex items-center justify-center mr-3">
                                        <i class="fas fa-file-alt text-white"></i>
                                    </div>
                                    <div>
                                        <div class="text-sm opacity-90">Total Requests</div>
                                        <div class="text-2xl font-bold">{{ $requests->total() }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Content -->
            <div class="p-6">
                <div class="flex justify-between items-start mb-6">
                    <!-- Filter Tabs -->
                    <div class="flex space-x-1 bg-gray-100 p-1 rounded-lg w-fit">
                        <button onclick="filterRequests('all')" class="px-4 py-2 rounded-md text-sm font-medium transition-colors filter-btn {{ $filter === 'all' ? 'active bg-white text-blue-600 shadow-sm' : 'text-gray-600 hover:text-gray-900' }}" data-filter="all">
                            All Requests
                        </button>
                        <button onclick="filterRequests('pending')" class="px-4 py-2 rounded-md text-sm font-medium transition-colors filter-btn {{ $filter === 'pending' ? 'active bg-white text-blue-600 shadow-sm' : 'text-gray-600 hover:text-gray-900' }}" data-filter="pending">
                            Pending
                        </button>
                        <button onclick="filterRequests('approved')" class="px-4 py-2 rounded-md text-sm font-medium transition-colors filter-btn {{ $filter === 'approved' ? 'active bg-white text-blue-600 shadow-sm' : 'text-gray-600 hover:text-gray-900' }}" data-filter="approved">
                            Approved
                        </button>
                        <button onclick="filterRequests('cleared')" class="px-4 py-2 rounded-md text-sm font-medium transition-colors filter-btn {{ $filter === 'cleared' ? 'active bg-white text-blue-600 shadow-sm' : 'text-gray-600 hover:text-gray-900' }}" data-filter="cleared">
                            Cleared
                        </button>
                        <button onclick="filterRequests('rejected')" class="px-4 py-2 rounded-md text-sm font-medium transition-colors filter-btn {{ $filter === 'rejected' ? 'active bg-white text-blue-600 shadow-sm' : 'text-gray-600 hover:text-gray-900' }}" data-filter="rejected">
                            Rejected
                        </button>
                    </div>

                    <!-- Student Search -->
                    <div class="flex items-center space-x-3">
                        <div class="relative">
                            <input type="text" id="studentSearch" placeholder="Search by student name or ID..." 
                                   class="w-64 px-4 py-2 pl-10 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                   onkeyup="searchStudents()">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-search text-gray-400"></i>
                            </div>
                        </div>
                        <button onclick="clearStudentFilter()" class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition-colors">
                            <i class="fas fa-times mr-2"></i>Clear
                        </button>
                    </div>
                </div>

                <!-- Requests List -->
                <div class="bg-white rounded-xl shadow-lg border border-gray-100">
                    @if($requests->count() > 0)
                        <div class="divide-y divide-gray-200">
                            @foreach($requests as $request)
                                <div class="p-6 hover:bg-gray-50 transition-colors request-item cursor-pointer" data-status="{{ $request->status }}" onclick="showRequestDetails({{ $request->id }})">
                                    <div class="flex items-center justify-between">
                                        <div class="flex-1">
                                            <!-- Student Info -->
                                            <div class="flex items-center mb-3">
                                                <div class="w-12 h-12 bg-gradient-to-br from-blue-100 to-purple-100 rounded-full flex items-center justify-center overflow-hidden mr-4 ring-2 ring-white shadow-md">
                                                    @php
                                                        // Check if this is a department request
                                                        $isDepartmentRequest = $request->requested_by === 'department' || str_starts_with($request->user->student_number ?? '', 'DEPT-');
                                                        $profilePicture = null;
                                                        
                                                        if ($isDepartmentRequest && $request->department_account_id) {
                                                            // Use department account's profile picture
                                                            $departmentAccount = \App\Models\DepartmentAccount::find($request->department_account_id);
                                                            $profilePicture = $departmentAccount ? $departmentAccount->profile_picture : null;
                                                        } else {
                                                            // Use regular user's profile picture
                                                            $profilePicture = $request->user->profile_picture;
                                                        }
                                                    @endphp
                                                    
                                                    @if($profilePicture)
                                                        <img src="{{ asset('storage/' . $profilePicture) }}" alt="Profile" class="w-full h-full object-cover">
                                                    @else
                                                        <div class="w-full h-full bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center">
                                                            <i class="fas fa-user text-white text-lg"></i>
                                                        </div>
                                                    @endif
                                                </div>
                                                <div>
                                                    <h3 class="text-lg font-semibold text-gray-900">
                                                        {{ $request->user->first_name }} {{ $request->user->last_name }}
                                                    </h3>
                                                    <p class="text-sm text-gray-600">{{ $request->user->student_number ?? $request->user->student_id }}</p>
                                                </div>
                                            </div>

                                            <!-- Request Details -->
                                            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-4">
                                                <div>
                                                    <label class="block text-sm font-medium text-gray-500 mb-1">Document Type</label>
                                                    <p class="text-gray-900 font-medium">
                                                        @if($request->document_names)
                                                            @if(is_array($request->document_names))
                                                                {{ implode(', ', $request->document_names) }}
                                                            @else
                                                                {{ $request->document_names }}
                                                            @endif
                                                        @else
                                                            Document Request
                                                        @endif
                                                    </p>
                                                </div>
                                                @php 
                                                    $isCashier = in_array($department->code, ['CASHIER', 'CASH']) || str_contains(strtolower($department->name), 'cashier');
                                                    // Check if Cashier has approved this request
                                                    $cashierPaymentApproval = $request->departmentApprovals->where('department_account_id', $departmentAccount->id)->first();
                                                    $isPaymentApproved = $cashierPaymentApproval && $cashierPaymentApproval->status === 'approved';
                                                @endphp
                                                @if($isCashier)
                                                    {{-- Payment Status for Cashier --}}
                                                    <div>
                                                        <label class="block text-sm font-medium text-gray-500 mb-1">Payment Status</label>
                                                        @if($request->status === 'cleared' || $isPaymentApproved)
                                                            <div class="flex flex-col gap-1">
                                                                @if($request->total_payment > 0)
                                                                    <span class="text-gray-900 font-semibold">₱{{ number_format($request->total_payment, 2) }}</span>
                                                                @endif
                                                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 border border-green-200 w-fit">
                                                                    <i class="fas fa-check-circle mr-1"></i>Paid
                                                                </span>
                                                            </div>
                                                        @else
                                                            <div class="flex flex-col gap-1">
                                                                @if($request->total_payment > 0)
                                                                    <span class="text-gray-900 font-semibold">₱{{ number_format($request->total_payment, 2) }}</span>
                                                                @endif
                                                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800 border border-yellow-200 w-fit">
                                                                    <i class="fas fa-clock mr-1"></i>Not Paid
                                                                </span>
                                                            </div>
                                                        @endif
                                                    </div>
                                                    {{-- Clearance Status for Cashier - shows all other departments' approvals --}}
                                                    @php
                                                        // Get non-cashier approvals for clearance status
                                                        $otherDeptApprovals = $request->departmentApprovals->filter(function($approval) {
                                                            $dept = $approval->departmentAccount->department ?? null;
                                                            if (!$dept) return true;
                                                            return !in_array($dept->code, ['CASHIER', 'CASH']) && !str_contains(strtolower($dept->name), 'cashier');
                                                        });
                                                    @endphp
                                                    <div class="-ml-16">
                                                        <label class="block text-sm font-medium text-gray-500 mb-1">Clearance Status</label>
                                                        @if($otherDeptApprovals->count())
                                                            <div class="flex flex-wrap gap-1">
                                                                @foreach($otherDeptApprovals as $approval)
                                                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium border
                                                                        @if($approval->status === 'approved') bg-green-50 text-green-700 border-green-200
                                                                        @elseif($approval->status === 'rejected') bg-red-50 text-red-700 border-red-200
                                                                        @else bg-yellow-50 text-yellow-700 border-yellow-200 @endif">
                                                                        <i class="@if($approval->status === 'approved') fas fa-check-circle @elseif($approval->status === 'rejected') fas fa-times-circle @else fas fa-clock @endif mr-1"></i>
                                                                        {{ $approval->departmentAccount->department->name ?? 'Department' }} ({{ $approval->departmentAccount->name ?? 'Unknown' }}): {{ ucfirst($approval->status) }}
                                                                    </span>
                                                                @endforeach
                                                            </div>
                                                        @elseif($request->requiresClearance())
                                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-600">
                                                                <i class="fas fa-hourglass-half mr-1"></i>Awaiting department approvals
                                                            </span>
                                                        @else
                                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-600">
                                                                <i class="fas fa-info-circle mr-1"></i>No clearance required
                                                            </span>
                                                        @endif
                                                    </div>
                                                    <div>
                                                        <label class="block text-sm font-medium text-gray-500 mb-1">Quantity</label>
                                                        <p class="text-gray-900">{{ $request->quantity ?? '1' }}</p>
                                                    </div>
                                                @else
                                                    {{-- Clearance Status for other departments --}}
                                                    @php
                                                        // Get non-cashier approvals for clearance status
                                                        $clearanceApprovals = $request->departmentApprovals->filter(function($approval) {
                                                            $dept = $approval->departmentAccount->department ?? null;
                                                            if (!$dept) return true;
                                                            return !in_array($dept->code, ['CASHIER', 'CASH']) && !str_contains(strtolower($dept->name), 'cashier');
                                                        });
                                                        
                                                        // Get cashier approval for payment status
                                                        $cashierApproval = $request->departmentApprovals->first(function($approval) {
                                                            $dept = $approval->departmentAccount->department ?? null;
                                                            if (!$dept) return false;
                                                            return in_array($dept->code, ['CASHIER', 'CASH']) || str_contains(strtolower($dept->name), 'cashier');
                                                        });
                                                    @endphp
                                                    <div>
                                                        <label class="block text-sm font-medium text-gray-500 mb-1">Clearance Status</label>
                                                        @if($clearanceApprovals->count())
                                                            <div class="flex flex-wrap gap-2">
                                                                @foreach($clearanceApprovals as $approval)
                                                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium border
                                                                        @if($approval->status === 'approved') bg-green-50 text-green-700 border-green-200
                                                                        @elseif($approval->status === 'rejected') bg-red-50 text-red-700 border-red-200
                                                                        @else bg-yellow-50 text-yellow-700 border-yellow-200 @endif">
                                                                        <i class="@if($approval->status === 'approved') fas fa-check-circle @elseif($approval->status === 'rejected') fas fa-times-circle @else fas fa-clock @endif mr-1"></i>
                                                                        {{ $approval->departmentAccount->department->name ?? 'Department' }} ({{ $approval->departmentAccount->name ?? 'Unknown' }}): {{ ucfirst($approval->status) }}
                                                                    </span>
                                                                @endforeach
                                                            </div>
                                                        @elseif($request->requiresClearance())
                                                            <p class="text-gray-900">Awaiting approvals</p>
                                                        @else
                                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-600">
                                                                <i class="fas fa-info-circle mr-1"></i>Not required
                                                            </span>
                                                        @endif
                                                    </div>
                                                    <div>
                                                        <label class="block text-sm font-medium text-gray-500 mb-1">Payment Status</label>
                                                        @if($cashierApproval)
                                                            @if($cashierApproval->status === 'approved')
                                                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 border border-green-200">
                                                                    <i class="fas fa-check-circle mr-1"></i>Paid
                                                                </span>
                                                            @elseif($cashierApproval->status === 'rejected')
                                                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800 border border-red-200">
                                                                    <i class="fas fa-times-circle mr-1"></i>Rejected
                                                                </span>
                                                            @else
                                                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800 border border-yellow-200">
                                                                    <i class="fas fa-clock mr-1"></i>Pending
                                                                </span>
                                                            @endif
                                                        @else
                                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-600">
                                                                <i class="fas fa-clock mr-1"></i>Awaiting Payment
                                                            </span>
                                                        @endif
                                                    </div>
                                                    <div>
                                                        <label class="block text-sm font-medium text-gray-500 mb-1">Quantity</label>
                                                        <p class="text-gray-900">{{ $request->quantity ?? '1' }}</p>
                                                    </div>
                                                @endif
                                            </div>

                                            <!-- Request Info -->
                                            <div class="flex items-center justify-between text-sm text-gray-500">
                                                <div class="flex items-center space-x-4">
                                                    <span><i class="fas fa-calendar mr-1"></i>{{ $request->created_at->format('M d, Y g:i A') }}</span>
                                                    @if($request->updated_at != $request->created_at)
                                                        <span><i class="fas fa-edit mr-1"></i>Updated {{ $request->updated_at->format('M d, Y g:i A') }}</span>
                                                    @endif
                                                </div>
                                                <div class="flex items-center space-x-2">
                                                    @if($request->pickup_date)
                                                        <span><i class="fas fa-calendar-check mr-1"></i>Pickup: {{ \Carbon\Carbon::parse($request->pickup_date)->format('M d, Y') }}</span>
                                                    @endif
                                                    @if($request->payment_method)
                                                        <span><i class="fas fa-credit-card mr-1"></i>{{ ucfirst($request->payment_method) }}</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Status Badge and Actions -->
                                        <div class="ml-6 flex flex-col items-end space-y-2">
                                            <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-medium
                                                @if($request->status === 'pending') bg-yellow-100 text-yellow-800 border border-yellow-200
                                                @elseif($request->status === 'approved') bg-blue-100 text-blue-800 border border-blue-200
                                                @elseif($request->status === 'cleared') bg-green-100 text-green-800 border border-green-200
                                                @elseif($request->status === 'rejected') bg-red-100 text-red-800 border border-red-200
                                                @else bg-gray-100 text-gray-800 border border-gray-200
                                                @endif">
                                                @if($request->status === 'pending')
                                                    <i class="fas fa-clock mr-2"></i>Pending
                                                @elseif($request->status === 'approved')
                                                    <i class="fas fa-check mr-2"></i>Approved
                                                @elseif($request->status === 'cleared')
                                                    <i class="fas fa-check-circle mr-2"></i>Cleared
                                                @elseif($request->status === 'rejected')
                                                    <i class="fas fa-times mr-2"></i>Rejected
                                                @else
                                                    <i class="fas fa-question mr-2"></i>{{ ucfirst($request->status) }}
                                                @endif
                                            </span>
                                            
                                            @if($isCashier)
                                                {{-- Cashier Payment Actions --}}
                                                @php
                                                    // Check if this Cashier account has already made a decision
                                                    $myCashierApproval = $request->departmentApprovals->where('department_account_id', $departmentAccount->id)->first();
                                                    $hasMyCashierDecision = $myCashierApproval !== null;
                                                    
                                                    // Also check if ANY cashier has approved (in case multiple cashier accounts exist)
                                                    $anyCashierApproval = $request->departmentApprovals->first(function($approval) {
                                                        $dept = $approval->departmentAccount->department ?? null;
                                                        if (!$dept) return false;
                                                        return in_array($dept->code, ['CASHIER', 'CASH']) || str_contains(strtolower($dept->name), 'cashier');
                                                    });
                                                    $hasAnyCashierDecision = $anyCashierApproval !== null;
                                                    
                                                    // Count non-cashier department approvals (minimum 3 required before Cashier can approve)
                                                    $nonCashierApprovals = $request->departmentApprovals->filter(function($approval) {
                                                        $dept = $approval->departmentAccount->department ?? null;
                                                        if (!$dept) return false;
                                                        $isCashierDept = in_array($dept->code, ['CASHIER', 'CASH']) || str_contains(strtolower($dept->name), 'cashier');
                                                        return !$isCashierDept && $approval->status === 'approved';
                                                    });
                                                    $approvedDeptCount = $nonCashierApprovals->count();
                                                    $minApprovalsRequired = 3;
                                                    $hasEnoughApprovals = $approvedDeptCount >= $minApprovalsRequired;
                                                @endphp
                                                
                                                @if($request->status === 'cleared')
                                                    {{-- Already cleared/paid --}}
                                                    <div class="flex flex-col items-end space-y-1">
                                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                            <i class="fas fa-check-circle mr-1"></i>Payment Cleared
                                                        </span>
                                                        <span class="text-xs text-gray-500">{{ $request->updated_at->format('M d, Y H:i') }}</span>
                                                    </div>
                                                @elseif($hasMyCashierDecision)
                                                    {{-- This Cashier already made a decision --}}
                                                    <div class="flex flex-col items-end space-y-1">
                                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium
                                                            @if($myCashierApproval->status === 'approved') bg-green-100 text-green-800
                                                            @else bg-red-100 text-red-800 @endif">
                                                            @if($myCashierApproval->status === 'approved')
                                                                <i class="fas fa-check mr-1"></i>Approved by Cashier
                                                            @else
                                                                <i class="fas fa-times mr-1"></i>Rejected by Cashier
                                                            @endif
                                                        </span>
                                                        <span class="text-xs text-gray-500">{{ $myCashierApproval->created_at->format('M d, Y H:i') }}</span>
                                                    </div>
                                                @elseif($hasAnyCashierDecision)
                                                    {{-- Another Cashier already made a decision --}}
                                                    <div class="flex flex-col items-end space-y-1">
                                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium
                                                            @if($anyCashierApproval->status === 'approved') bg-green-100 text-green-800
                                                            @else bg-red-100 text-red-800 @endif">
                                                            @if($anyCashierApproval->status === 'approved')
                                                                <i class="fas fa-check mr-1"></i>Approved by Cashier
                                                            @else
                                                                <i class="fas fa-times mr-1"></i>Rejected by Cashier
                                                            @endif
                                                        </span>
                                                        <span class="text-xs text-gray-500">{{ $anyCashierApproval->created_at->format('M d, Y H:i') }}</span>
                                                    </div>
                                                @elseif($request->status === 'approved')
                                                    {{-- Approved by registrar, Cashier can approve payment if enough dept approvals --}}
                                                    <div class="flex flex-col items-end space-y-2">
                                                        @if($hasEnoughApprovals || !$request->requiresClearance())
                                                            <div class="flex space-x-2">
                                                                <a href="{{ route('department.cashier.payments.show', $request->id) }}" 
                                                                   class="bg-green-600 hover:bg-green-700 text-white px-3 py-1 rounded-lg text-sm transition-colors flex items-center"
                                                                   onclick="event.stopPropagation();">
                                                                    <i class="fas fa-check mr-1"></i>Approve Payment
                                                                </a>
                                                            </div>
                                                        @else
                                                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                                                <i class="fas fa-clock mr-1"></i>Waiting for {{ $minApprovalsRequired - $approvedDeptCount }} more approval(s)
                                                            </span>
                                                            <span class="text-xs text-gray-500">{{ $approvedDeptCount }}/{{ $minApprovalsRequired }} departments approved</span>
                                                        @endif
                                                    </div>
                                                @elseif($request->status === 'pending')
                                                    {{-- Pending requests - Cashier can approve payment if enough dept approvals --}}
                                                    <div class="flex flex-col items-end space-y-2">
                                                        @if($hasEnoughApprovals || !$request->requiresClearance())
                                                            <a href="{{ route('department.cashier.payments.show', $request->id) }}" 
                                                               class="bg-green-600 hover:bg-green-700 text-white px-3 py-1 rounded-lg text-sm transition-colors flex items-center"
                                                               onclick="event.stopPropagation();">
                                                                <i class="fas fa-check mr-1"></i>Approve Payment
                                                            </a>
                                                            @if(!$request->requiresClearance())
                                                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-600">
                                                                    <i class="fas fa-info-circle mr-1"></i>No clearance required
                                                                </span>
                                                            @endif
                                                        @else
                                                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                                                <i class="fas fa-clock mr-1"></i>Waiting for {{ $minApprovalsRequired - $approvedDeptCount }} more approval(s)
                                                            </span>
                                                            <span class="text-xs text-gray-500">{{ $approvedDeptCount }}/{{ $minApprovalsRequired }} departments approved</span>
                                                        @endif
                                                    </div>
                                                @else
                                                    {{-- Other status --}}
                                                    <span class="text-xs text-gray-500">{{ ucfirst($request->status) }}</span>
                                                @endif
                                            @else
                                                {{-- Regular Department Approval Status and Actions --}}
                                                @if($request->status === 'pending' && $request->requested_by === 'student')
                                                    @php
                                                        // Check if current department has already made a decision
                                                        $currentDepartmentApproval = $request->departmentApprovals->where('department_account_id', $departmentAccount->id)->first();
                                                        $hasCurrentDepartmentDecision = $currentDepartmentApproval !== null;
                                                        // Check if this request requires clearance
                                                        $requestRequiresClearance = $request->requiresClearance();
                                                    @endphp
                                                    
                                                    @if($requestRequiresClearance)
                                                        @if(!$hasCurrentDepartmentDecision)
                                                            <!-- Show approve/decline buttons if no decision made -->
                                                            <div class="flex space-x-2">
                                                                <button onclick="approveClearance({{ $request->id }})" 
                                                                        class="bg-green-600 hover:bg-green-700 text-white px-3 py-1 rounded-lg text-sm transition-colors flex items-center">
                                                                    <i class="fas fa-check mr-1"></i>Approve
                                                                </button>
                                                                <button onclick="declineClearance({{ $request->id }})" 
                                                                        class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded-lg text-sm transition-colors flex items-center">
                                                                    <i class="fas fa-times mr-1"></i>Decline
                                                                </button>
                                                            </div>
                                                        @else
                                                            <!-- Show current department's decision -->
                                                            <div class="flex flex-col items-end space-y-1">
                                                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium
                                                                    @if($currentDepartmentApproval->status === 'approved') bg-green-100 text-green-800
                                                                    @else bg-red-100 text-red-800 @endif">
                                                                    @if($currentDepartmentApproval->status === 'approved')
                                                                        <i class="fas fa-check mr-1"></i>Approved by {{ $department->name }}
                                                                    @else
                                                                        <i class="fas fa-times mr-1"></i>Rejected by {{ $department->name }}
                                                                    @endif
                                                                </span>
                                                                <span class="text-xs text-gray-500">{{ $currentDepartmentApproval->created_at->format('M d, Y H:i') }}</span>
                                                            </div>
                                                        @endif
                                                        
                                                        <!-- Show other departments' decisions -->
                                                        @if($request->departmentApprovals->where('department_account_id', '!=', $departmentAccount->id)->count() > 0)
                                                            <div class="mt-2 text-xs">
                                                                <div class="text-gray-600 mb-1">Other departments:</div>
                                                                @foreach($request->departmentApprovals->where('department_account_id', '!=', $departmentAccount->id) as $otherApproval)
                                                                    <div class="flex items-center space-x-2 mb-1">
                                                                        <span class="inline-flex items-center px-1.5 py-0.5 rounded text-xs font-medium
                                                                            @if($otherApproval->status === 'approved') bg-green-50 text-green-700 border border-green-200
                                                                            @else bg-red-50 text-red-700 border border-red-200 @endif">
                                                                            @if($otherApproval->departmentAccount->department->isNeutral())
                                                                                <i class="fas fa-globe mr-1"></i>{{ $otherApproval->departmentAccount->department->name }}
                                                                            @else
                                                                                <i class="fas fa-graduation-cap mr-1"></i>{{ $otherApproval->departmentAccount->department->name }}
                                                                            @endif
                                                                            - {{ ucfirst($otherApproval->status) }}
                                                                        </span>
                                                                    </div>
                                                                @endforeach
                                                            </div>
                                                        @endif
                                                    @else
                                                        <!-- No clearance required for this request -->
                                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-600">
                                                            <i class="fas fa-info-circle mr-1"></i>No clearance required
                                                        </span>
                                                    @endif
                                                @endif
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Pagination -->
                        @if($requests->hasPages())
                            <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
                                <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                                    <div class="text-sm text-gray-700">
                                        Showing 
                                        <span class="font-semibold">{{ $requests->firstItem() }}</span>
                                        to 
                                        <span class="font-semibold">{{ $requests->lastItem() }}</span>
                                        of 
                                        <span class="font-semibold">{{ $requests->total() }}</span>
                                        results
                                    </div>
                                    <div class="flex items-center space-x-1">
                                        <!-- Previous Button -->
                                        @if($requests->onFirstPage())
                                            <span class="px-3 py-2 text-sm font-medium text-gray-400 bg-white border border-gray-300 rounded-lg cursor-not-allowed">
                                                <i class="fas fa-chevron-left"></i>
                                            </span>
                                        @else
                                            <a href="{{ $requests->previousPageUrl() }}" class="px-3 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
                                                <i class="fas fa-chevron-left"></i>
                                            </a>
                                        @endif

                                        <!-- Page Numbers -->
                                        @php
                                            $currentPage = $requests->currentPage();
                                            $lastPage = $requests->lastPage();
                                            $startPage = max(1, $currentPage - 2);
                                            $endPage = min($lastPage, $currentPage + 2);
                                            
                                            // Always show first page
                                            if ($startPage > 1) {
                                                $endPage = min($lastPage, $startPage + 4);
                                            }
                                            
                                            // Always show last page
                                            if ($endPage < $lastPage) {
                                                $startPage = max(1, $endPage - 4);
                                            }
                                        @endphp

                                        @if($startPage > 1)
                                            <a href="{{ $requests->url(1) }}" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
                                                1
                                            </a>
                                            @if($startPage > 2)
                                                <span class="px-2 py-2 text-sm text-gray-500">...</span>
                                            @endif
                                        @endif

                                        @for($page = $startPage; $page <= $endPage; $page++)
                                            @if($page == $currentPage)
                                                <span class="px-4 py-2 text-sm font-semibold text-white bg-blue-600 border border-blue-600 rounded-lg">
                                                    {{ $page }}
                                                </span>
                                            @else
                                                <a href="{{ $requests->url($page) }}" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
                                                    {{ $page }}
                                                </a>
                                            @endif
                                        @endfor

                                        @if($endPage < $lastPage)
                                            @if($endPage < $lastPage - 1)
                                                <span class="px-2 py-2 text-sm text-gray-500">...</span>
                                            @endif
                                            <a href="{{ $requests->url($lastPage) }}" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
                                                {{ $lastPage }}
                                            </a>
                                        @endif

                                        <!-- Next Button -->
                                        @if($requests->hasMorePages())
                                            <a href="{{ $requests->nextPageUrl() }}" class="px-3 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
                                                <i class="fas fa-chevron-right"></i>
                                            </a>
                                        @else
                                            <span class="px-3 py-2 text-sm font-medium text-gray-400 bg-white border border-gray-300 rounded-lg cursor-not-allowed">
                                                <i class="fas fa-chevron-right"></i>
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
                                <div class="text-sm text-gray-700">
                                    Showing 
                                    <span class="font-semibold">{{ $requests->count() }}</span>
                                    result(s)
                                </div>
                            </div>
                        @endif
                    @else
                        <!-- Empty State -->
                        <div class="text-center py-12">
                            <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-file-alt text-gray-400 text-3xl"></i>
                            </div>
                            <h3 class="text-lg font-medium text-gray-900 mb-2">No Document Requests</h3>
                            <p class="text-gray-500 mb-6">No students from your department have submitted document requests yet.</p>
                            <a href="{{ route('department.dashboard') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                                <i class="fas fa-arrow-left mr-2"></i>
                                Back to Dashboard
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Request Details Modal -->
    <div id="requestModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-lg shadow-xl max-w-4xl w-full max-h-[90vh] overflow-y-auto">
            <div class="p-6 border-b">
                <div class="flex justify-between items-center">
                    <h3 class="text-xl font-semibold text-gray-900 flex items-center">
                        <i class="fas fa-file-alt mr-2 text-blue-600"></i>
                        Request Details
                    </h3>
                    <button id="closeRequestModal" class="text-gray-400 hover:text-gray-600 text-xl">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
            
            <div class="p-6">
                <div id="requestModalContent">
                    <!-- Content will be loaded here -->
                    <div class="text-center py-8">
                        <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600 mx-auto"></div>
                        <p class="text-gray-600 mt-2">Loading request details...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        let currentStatusFilter = '{{ $filter }}';
        let currentStudentFilter = '';

        // Filter functionality
        function filterRequests(status) {
            currentStatusFilter = status;
            
            // Redirect to the same page with the new filter parameter
            const url = new URL(window.location);
            url.searchParams.set('filter', status);
            window.location.href = url.toString();
        }

        // Student search functionality
        function searchStudents() {
            const searchTerm = document.getElementById('studentSearch').value.toLowerCase().trim();
            currentStudentFilter = searchTerm;
            applyFilters();
        }

        // Clear student filter
        function clearStudentFilter() {
            document.getElementById('studentSearch').value = '';
            currentStudentFilter = '';
            applyFilters();
        }

        // Modal functionality
        const requestModal = document.getElementById('requestModal');
        const closeRequestModal = document.getElementById('closeRequestModal');

        // Close modal
        function closeModal() {
            requestModal.classList.add('hidden');
        }

        closeRequestModal.addEventListener('click', closeModal);

        // Close modal when clicking outside
        requestModal.addEventListener('click', function(e) {
            if (e.target === requestModal) {
                closeModal();
            }
        });

        // Close modal with Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && !requestModal.classList.contains('hidden')) {
                closeModal();
            }
        });

        // Show request details
        function showRequestDetails(requestId) {
            requestModal.classList.remove('hidden');
            
            // Show loading state
            document.getElementById('requestModalContent').innerHTML = `
                <div class="text-center py-8">
                    <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600 mx-auto"></div>
                    <p class="text-gray-600 mt-2">Loading request details...</p>
                </div>
            `;
            
            // Get CSRF token safely
            const csrfToken = document.querySelector('meta[name="csrf-token"]');
            const headers = {
                'X-Requested-With': 'XMLHttpRequest'
            };
            
            if (csrfToken) {
                headers['X-CSRF-TOKEN'] = csrfToken.getAttribute('content');
            }
            
            // Fetch request details
            fetch(`/department/request-details/${requestId}`, {
                method: 'GET',
                headers: headers
            })
                .then(response => {
                    console.log('Response status:', response.status);
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(data => {
                    console.log('Response data:', data);
                    if (data.success) {
                        document.getElementById('requestModalContent').innerHTML = data.html;
                    } else {
                        document.getElementById('requestModalContent').innerHTML = `
                            <div class="text-center py-8">
                                <i class="fas fa-exclamation-triangle text-red-500 text-3xl mb-4"></i>
                                <p class="text-red-600">Error loading request details: ${data.message || 'Unknown error'}</p>
                            </div>
                        `;
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    document.getElementById('requestModalContent').innerHTML = `
                        <div class="text-center py-8">
                            <i class="fas fa-exclamation-triangle text-red-500 text-3xl mb-4"></i>
                            <p class="text-red-600">Error loading request details: ${error.message}</p>
                        </div>
                    `;
                });
        }

        // Preview file function
        function previewFile(fileUrl, fileName) {
            // Open file in new tab
            window.open(fileUrl, '_blank');
        }

        // Handle preview file buttons (using event delegation since content is loaded dynamically)
        document.addEventListener('click', function(e) {
            if (e.target.closest('.preview-file-btn')) {
                const btn = e.target.closest('.preview-file-btn');
                const fileUrl = btn.dataset.fileUrl;
                const fileName = btn.dataset.fileName;
                previewFile(fileUrl, fileName);
            }
        });

        // Approve payment function (for Cashier)
        function approvePayment(requestId) {
            if (!confirm('Are you sure you want to approve this payment? This will notify the admin of your approval.')) {
                return;
            }
            
            const csrfToken = document.querySelector('meta[name="csrf-token"]');
            const headers = {
                'X-Requested-With': 'XMLHttpRequest',
                'Content-Type': 'application/json'
            };
            
            if (csrfToken) {
                headers['X-CSRF-TOKEN'] = csrfToken.getAttribute('content');
            }
            
            fetch(`/department/clearance-approve/${requestId}`, {
                method: 'POST',
                headers: headers
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showNotification('Payment approved successfully! Admin has been notified.', 'success');
                    setTimeout(() => {
                        window.location.reload();
                    }, 1500);
                } else {
                    showNotification('Error: ' + (data.message || 'Failed to approve payment'), 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('Error approving payment. Please try again.', 'error');
            });
        }

        // Decline payment function (for Cashier)
        function declinePayment(requestId) {
            if (!confirm('Are you sure you want to decline this payment? This will notify the admin of your rejection.')) {
                return;
            }
            
            const csrfToken = document.querySelector('meta[name="csrf-token"]');
            const headers = {
                'X-Requested-With': 'XMLHttpRequest',
                'Content-Type': 'application/json'
            };
            
            if (csrfToken) {
                headers['X-CSRF-TOKEN'] = csrfToken.getAttribute('content');
            }
            
            fetch(`/department/clearance-decline/${requestId}`, {
                method: 'POST',
                headers: headers
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showNotification('Payment declined successfully! Admin has been notified.', 'success');
                    setTimeout(() => {
                        window.location.reload();
                    }, 1500);
                } else {
                    showNotification('Error: ' + (data.message || 'Failed to decline payment'), 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('Error declining payment. Please try again.', 'error');
            });
        }

        // Approve clearance function
        function approveClearance(requestId) {
            if (!confirm('Are you sure you want to approve this clearance? This will notify the admin of your approval.')) {
                return;
            }
            
            const csrfToken = document.querySelector('meta[name="csrf-token"]');
            const headers = {
                'X-Requested-With': 'XMLHttpRequest',
                'Content-Type': 'application/json'
            };
            
            if (csrfToken) {
                headers['X-CSRF-TOKEN'] = csrfToken.getAttribute('content');
            }
            
            fetch(`/department/clearance-approve/${requestId}`, {
                method: 'POST',
                headers: headers
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Show success message
                    showNotification('Clearance approved successfully! Admin has been notified.', 'success');
                    // Reload the page to update the status
                    setTimeout(() => {
                        window.location.reload();
                    }, 1500);
                } else {
                    showNotification('Error: ' + (data.message || 'Failed to approve clearance'), 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('Error approving clearance. Please try again.', 'error');
            });
        }

        // Decline clearance function
        function declineClearance(requestId) {
            if (!confirm('Are you sure you want to decline this clearance? This will notify the admin of your rejection.')) {
                return;
            }
            
            const csrfToken = document.querySelector('meta[name="csrf-token"]');
            const headers = {
                'X-Requested-With': 'XMLHttpRequest',
                'Content-Type': 'application/json'
            };
            
            if (csrfToken) {
                headers['X-CSRF-TOKEN'] = csrfToken.getAttribute('content');
            }
            
            fetch(`/department/clearance-decline/${requestId}`, {
                method: 'POST',
                headers: headers
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Show success message
                    showNotification('Clearance declined successfully! Admin has been notified.', 'success');
                    // Reload the page to update the status
                    setTimeout(() => {
                        window.location.reload();
                    }, 1500);
                } else {
                    showNotification('Error: ' + (data.message || 'Failed to decline clearance'), 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('Error declining clearance. Please try again.', 'error');
            });
        }

        // Show notification function
        function showNotification(message, type = 'info') {
            const notification = document.createElement('div');
            notification.className = `fixed top-4 right-4 px-6 py-4 rounded-lg shadow-lg z-50 ${
                type === 'success' ? 'bg-green-500 text-white' :
                type === 'error' ? 'bg-red-500 text-white' :
                'bg-blue-500 text-white'
            }`;
            notification.innerHTML = `
                <div class="flex items-center">
                    <i class="fas ${type === 'success' ? 'fa-check-circle' : type === 'error' ? 'fa-exclamation-circle' : 'fa-info-circle'} mr-2"></i>
                    ${message}
                </div>
            `;
            
            document.body.appendChild(notification);
            
            // Remove notification after 5 seconds
            setTimeout(() => {
                notification.remove();
            }, 5000);
        }

        // Apply both status and student filters
        function applyFilters() {
            document.querySelectorAll('.request-item').forEach(item => {
                const statusMatch = currentStatusFilter === 'all' || item.dataset.status === currentStatusFilter;
                
                let studentMatch = true;
                if (currentStudentFilter) {
                    const studentName = item.querySelector('h3').textContent.toLowerCase();
                    const studentId = item.querySelector('p').textContent.toLowerCase();
                    studentMatch = studentName.includes(currentStudentFilter) || studentId.includes(currentStudentFilter);
                }

                if (statusMatch && studentMatch) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });

            // Show/hide "no results" message if needed
            const visibleItems = document.querySelectorAll('.request-item[style*="block"], .request-item:not([style*="none"])').length;
            const noResultsMsg = document.getElementById('noResultsMessage');
            
            if (visibleItems === 0 && (currentStatusFilter !== 'all' || currentStudentFilter)) {
                if (!noResultsMsg) {
                    const noResultsDiv = document.createElement('div');
                    noResultsDiv.id = 'noResultsMessage';
                    noResultsDiv.className = 'text-center py-8 text-gray-500';
                    noResultsDiv.innerHTML = `
                        <i class="fas fa-search text-4xl mb-4"></i>
                        <h3 class="text-lg font-medium mb-2">No requests found</h3>
                        <p>Try adjusting your filters or search terms.</p>
                    `;
                    document.querySelector('.divide-y').appendChild(noResultsDiv);
                }
            } else if (noResultsMsg) {
                noResultsMsg.remove();
            }
        }

        // Auto-refresh every 30 seconds to get real-time updates
        setInterval(function() {
            location.reload();
        }, 30000);

        // Mobile menu toggle functionality
        document.addEventListener('DOMContentLoaded', function() {
            const mobileMenuButton = document.getElementById('mobile-menu-button');
            const sidebar = document.getElementById('sidebar');
            
            if (mobileMenuButton && sidebar) {
                mobileMenuButton.addEventListener('click', function() {
                    sidebar.classList.toggle('hidden');
                });
            }
        });
    </script>
</body>
</html>
