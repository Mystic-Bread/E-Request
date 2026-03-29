<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>E-Request Admin - Document Requests</title>
    <link rel="icon" type="image/png" href="{{ asset('/img/USTPLOGO.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .sidebar-active {
            border-left: 4px solid #1f2937;
            background-color: #f3f4f6;
        }
        #sidebar {
            min-height: 100vh;
        }
        .main-content {
            min-height: 100vh;
            background: transparent !important;
        }
    </style>
</head>
<body class="min-h-screen" style="background: transparent;">
    <div class="flex min-h-screen" style="background: transparent;">
        <!-- Mobile Menu Button -->
        <button id="mobile-menu-button" class="md:hidden fixed top-4 left-4 z-50 bg-blue-600 text-white p-2 rounded-lg">
            <i class="fas fa-bars"></i>
        </button>

        <!-- Left Sidebar -->
        <div id="sidebar" class="w-64 bg-white shadow-lg flex flex-col fixed md:relative min-h-screen transform -translate-x-full md:translate-x-0 transition-transform duration-300 ease-in-out z-40 border-r-2 border-black">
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
                            UNIVERSITY OF SCIENCE AND TECHNOLOGY OF SOUTHERN PHILIPPINES
                        </div>
                    </div>
                </div>
            </div>

            <!-- User Profile Section -->
            <div class="p-6 border-b border-gray-200">
                <div class="flex flex-col items-center">
                    <!-- Profile Picture -->
                    <div class="w-20 h-20 bg-gray-300 rounded-full mb-3 flex items-center justify-center overflow-hidden">
                        @if(Auth::guard('registrar_admin')->user()->profile_picture)
                            <img src="{{ asset('storage/' . Auth::guard('registrar_admin')->user()->profile_picture) }}" alt="Profile Picture" class="w-full h-full object-cover">
                        @else
                            <i class="fas fa-user text-2xl text-gray-600"></i>
                        @endif
                    </div>
                    <!-- User Name -->
                    <h3 class="text-lg font-semibold text-gray-800 mb-2">{{ Auth::guard('registrar_admin')->user()->name }}</h3>
                    <!-- Admin Badge -->
                    <div class="text-black px-3 py-1 rounded-full text-sm font-medium" style="background-color: #ffc300 !important;">
                        Admin
                    </div>
                </div>
            </div>

            <!-- Navigation Menu -->
            <nav class="flex-1 p-4">
                <ul class="space-y-2">
                    <li>
                        <a href="{{ route('admin.dashboard') }}" class="flex items-center px-4 py-3 text-gray-600 rounded-lg hover:bg-gray-100 transition-colors">
                            <i class="fas fa-tachometer-alt mr-3"></i>
                            Dashboard
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.document-requests.index') }}" class="sidebar-active flex items-center px-4 py-3 text-gray-800 rounded-lg hover:bg-gray-100 transition-colors">
                            <i class="fas fa-file-alt mr-3"></i>
                            Documents Request
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.users.index') }}" class="flex items-center px-4 py-3 text-gray-600 rounded-lg hover:bg-gray-100 transition-colors">
                            <i class="fas fa-users mr-3"></i>
                            Student Management
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.clearance-files.index') }}" class="flex items-center px-4 py-3 text-gray-600 rounded-lg hover:bg-gray-100 transition-colors">
                            <i class="fas fa-file-pdf mr-3"></i>
                            Clearance Files
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.documents.index') }}" class="flex items-center px-4 py-3 text-gray-600 rounded-lg hover:bg-gray-100 transition-colors">
                            <i class="fas fa-folder-open mr-3"></i>
                            Document Management
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.departments.index') }}" class="flex items-center px-4 py-3 text-gray-600 rounded-lg hover:bg-gray-100 transition-colors">
                            <i class="fas fa-building mr-3"></i>
                            Department Management
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.account') }}" class="flex items-center px-4 py-3 text-gray-600 rounded-lg hover:bg-gray-100 transition-colors">
                            <i class="fas fa-cog mr-3"></i>
                            Account
                        </a>
                    </li>
                    
                    <!-- Spacing -->
                    <li class="py-1"></li>
                    
                    <!-- Logout Button -->
                    <li>
                        <form method="POST" action="{{ route('admin.logout') }}">
                            @csrf
                            <button type="submit" class="w-full flex items-center justify-center px-4 py-3 text-white rounded-lg transition-colors" style="background-color: #023e8a;" onmouseover="this.style.backgroundColor='#023e8a'" onmouseout="this.style.backgroundColor='#023e8a'">
                                <i class="fas fa-sign-out-alt mr-2"></i>
                                Log Out
                            </button>
                        </form>
                    </li>
                </ul>
            </nav>
        </div>

        <!-- Mobile Overlay -->
        <div id="mobile-overlay" class="md:hidden fixed inset-0 bg-black bg-opacity-50 z-30 hidden"></div>

        <!-- Main Content Area -->
        <div class="flex-1 flex flex-col overflow-hidden md:ml-0">
            <!-- Header -->
            <div class="bg-white shadow-sm border-b border-gray-200 px-6 py-4">
                <div class="flex items-center justify-between">
                    <h1 class="text-sm text-gray-600">E-Request: A Cloud-Based Documents Request System for Academic Certificates and Records for USTP Balubal</h1>
                    
                    <!-- Notification Bell -->
                    <div class="relative">
                        <button id="notification-bell" class="relative p-2 text-gray-600 hover:text-blue-600 transition-colors">
                            <i class="fas fa-bell text-xl"></i>
                            <span id="notification-badge" class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center hidden">
                                <span id="notification-count">0</span>
                            </span>
                        </button>
                        
                        <!-- Notification Dropdown -->
                        <div id="notification-dropdown" class="absolute right-0 mt-2 w-80 bg-white rounded-lg shadow-lg border border-gray-200 z-50 hidden">
                            <div class="p-4 border-b border-gray-200">
                                <h3 class="text-lg font-semibold text-gray-800">Notifications</h3>
                            </div>
                            <div id="notification-list" class="max-h-96 overflow-y-auto">
                                <!-- Notifications will be loaded here -->
                            </div>
                            <div class="p-4 border-t border-gray-200">
                                <button id="mark-all-read" class="text-sm text-blue-600 hover:text-blue-800">Mark all as read</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="flex-1 p-8 overflow-y-auto main-content">
                <!-- Page Header -->
                <div class="mb-8">
                    <h2 class="text-3xl font-bold text-gray-900 mb-2">DOCUMENT REQUESTS</h2>
                    <p class="text-gray-600">View and manage document requests submitted by students and departments.</p>
                </div>

                <!-- Filter Buttons -->
                <div class="mb-6">
                    <!-- Type Filter (Student/Department) -->
                    <div class="flex space-x-4 mb-4">
                        <a href="{{ route('admin.document-requests.index', ['type' => 'all', 'status' => request('status', 'all'), 'search' => request('search')]) }}" 
                           class="px-6 py-3 rounded-lg font-semibold text-sm transition-colors {{ request('type', 'all') === 'all' ? 'bg-blue-600 text-white hover:bg-blue-700' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">
                            <i class="fas fa-list mr-2"></i>All Requests
                        </a>
                        <a href="{{ route('admin.document-requests.index', ['type' => 'student', 'status' => request('status', 'all'), 'search' => request('search')]) }}" 
                           class="px-6 py-3 rounded-lg font-semibold text-sm transition-colors {{ request('type') === 'student' ? 'bg-blue-600 text-white hover:bg-blue-700' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">
                            <i class="fas fa-user-graduate mr-2"></i>Student Requests
                        </a>
                        <a href="{{ route('admin.document-requests.index', ['type' => 'department', 'status' => request('status', 'all'), 'search' => request('search')]) }}" 
                           class="px-6 py-3 rounded-lg font-semibold text-sm transition-colors {{ request('type') === 'department' ? 'bg-blue-600 text-white hover:bg-blue-700' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">
                            <i class="fas fa-building mr-2"></i>Department Requests
                        </a>
                    </div>
                    <!-- Status Filter Buttons -->
                    <div class="flex items-center justify-between">
                        <div class="flex space-x-2">
                            <a href="{{ route('admin.document-requests.index', ['status' => 'all', 'type' => request('type', 'all'), 'search' => request('search')]) }}" 
                               class="px-4 py-2 rounded-lg text-sm font-medium transition-colors {{ request('status', 'all') === 'all' ? 'bg-gray-800 text-white' : 'bg-white text-gray-700 border border-gray-300 hover:bg-gray-50' }}">
                                All Status
                            </a>
                            <a href="{{ route('admin.document-requests.index', ['status' => 'pending', 'type' => request('type', 'all'), 'search' => request('search')]) }}" 
                               class="px-4 py-2 rounded-lg text-sm font-medium transition-colors {{ request('status') === 'pending' ? 'bg-yellow-500 text-white' : 'bg-white text-gray-700 border border-gray-300 hover:bg-gray-50' }}">
                                Pending
                            </a>
                            <a href="{{ route('admin.document-requests.index', ['status' => 'approved', 'type' => request('type', 'all'), 'search' => request('search')]) }}" 
                               class="px-4 py-2 rounded-lg text-sm font-medium transition-colors {{ request('status') === 'approved' ? 'bg-green-600 text-white' : 'bg-white text-gray-700 border border-gray-300 hover:bg-gray-50' }}">
                                Approved
                            </a>
                            <a href="{{ route('admin.document-requests.index', ['status' => 'cleared', 'type' => request('type', 'all'), 'search' => request('search')]) }}" 
                               class="px-4 py-2 rounded-lg text-sm font-medium transition-colors {{ request('status') === 'cleared' ? 'bg-blue-600 text-white' : 'bg-white text-gray-700 border border-gray-300 hover:bg-gray-50' }}">
                                Cleared
                            </a>
                            <a href="{{ route('admin.document-requests.index', ['status' => 'rejected', 'type' => request('type', 'all'), 'search' => request('search')]) }}" 
                               class="px-4 py-2 rounded-lg text-sm font-medium transition-colors {{ request('status') === 'rejected' ? 'bg-red-600 text-white' : 'bg-white text-gray-700 border border-gray-300 hover:bg-gray-50' }}">
                                Rejected
                            </a>
                        </div>
                        <!-- Search Box -->
                        <form action="{{ route('admin.document-requests.index') }}" method="GET" class="flex items-center">
                            <input type="hidden" name="status" value="{{ request('status', 'all') }}">
                            <input type="hidden" name="type" value="{{ request('type', 'all') }}">
                            <div class="relative">
                                <input type="text" name="search" value="{{ request('search') }}" 
                                       placeholder="Search by name, email, or request #..." 
                                       class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 w-72">
                                <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                            </div>
                            <button type="submit" class="ml-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700 transition-colors">
                                Search
                            </button>
                            @if(request('search'))
                                <a href="{{ route('admin.document-requests.index', ['status' => request('status', 'all'), 'type' => request('type', 'all')]) }}" 
                                   class="ml-2 px-4 py-2 bg-gray-200 text-gray-700 rounded-lg text-sm font-medium hover:bg-gray-300 transition-colors">
                                    Clear
                                </a>
                            @endif
                        </form>
                    </div>
                </div>

                <!-- Success/Error Messages -->
                @if(session('success'))
                    <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-6">
                        <div class="flex items-center">
                            <i class="fas fa-check-circle text-green-600 mr-3"></i>
                            <p class="text-green-800">{{ session('success') }}</p>
                        </div>
                    </div>
                @endif

                @if(session('error'))
                    <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
                        <div class="flex items-center">
                            <i class="fas fa-exclamation-circle text-red-600 mr-3"></i>
                            <p class="text-red-800">{{ session('error') }}</p>
                        </div>
                    </div>
                @endif

                <!-- Document Requests Table -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                    <div class="px-6 py-4 bg-gray-50 border-b border-gray-200 flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-gray-800">All Requests</h3>
                        <button id="bulkDeleteBtn" onclick="confirmBulkDelete()" class="hidden bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition-colors text-sm font-medium">
                            <i class="fas fa-trash mr-2"></i>Delete Selected (<span id="selectedCount">0</span>)
                        </button>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-50 border-b-2 border-gray-200">
                                <tr>
                                    <th class="px-6 py-4 text-left">
                                        <input type="checkbox" id="selectAll" onchange="toggleSelectAll(this)" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500 w-4 h-4">
                                    </th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Student</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Course</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Requested Documents</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Payment Status</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Clearance Status</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Request Status</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Date</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($documentRequests as $index => $request)
                                    <tr class="hover:bg-blue-50 transition-colors duration-200 cursor-pointer request-row {{ $index % 2 === 0 ? 'bg-white' : 'bg-gray-50' }}" 
                                        data-request-type="{{ $request->requested_by === 'department' ? 'department' : 'student' }}"
                                        onclick="viewRequestDetails({{ $request->id }})">
                                        <td class="px-6 py-4 whitespace-nowrap" onclick="event.stopPropagation()">
                                            <input type="checkbox" name="request_ids[]" value="{{ $request->id }}" onchange="updateSelectedCount()" class="request-checkbox rounded border-gray-300 text-blue-600 focus:ring-blue-500 w-4 h-4">
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div>
                                                <div class="text-sm font-semibold text-gray-900">
                                                    {{ $request->user->name ?? ($request->user->first_name . ' ' . $request->user->last_name) ?? 'N/A' }}
                                                </div>
                                                <div class="text-sm text-gray-500 mt-1">
                                                    {{ $request->email ?? ($request->user->email ?? 'N/A') }}
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-medium text-gray-900">{{ $request->course_program ?? ($request->user->course ?? 'N/A') }}</div>
                                        </td>
                                        <td class="px-6 py-4" style="min-width: 180px; max-width: 280px;">
                                            @if($request->requested_documents)
                                                @php
                                                    $docCount = count($request->requested_documents);
                                                    $docList = collect($request->requested_documents)->map(function($count, $doc) {
                                                        return ucwords(str_replace('_', ' ', $doc)) . ' (' . $count . ')';
                                                    })->toArray();
                                                @endphp
                                                <div class="flex flex-wrap gap-1.5">
                                                    @if($docCount <= 2)
                                                        @foreach($docList as $docName)
                                                            <span class="inline-block px-2.5 py-1 text-xs font-medium bg-blue-50 text-blue-700 rounded-md border border-blue-200">
                                                                {{ $docName }}
                                                            </span>
                                                        @endforeach
                                                    @else
                                                        <span class="inline-block px-2.5 py-1 text-xs font-medium bg-blue-50 text-blue-700 rounded-md border border-blue-200">
                                                            {{ $docList[0] }}
                                                        </span>
                                                        <span class="inline-block px-2.5 py-1 text-xs font-medium bg-gray-100 text-gray-600 rounded-md border border-gray-300 cursor-pointer hover:bg-gray-200" title="{{ implode(', ', $docList) }}">
                                                            +{{ $docCount - 1 }} more
                                                        </span>
                                                    @endif
                                                </div>
                                            @else
                                                <span class="text-sm text-gray-500">No documents</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @php
                                                // Get cashier approval for payment status - check all department approvals
                                                $cashierApproval = null;
                                                foreach($request->departmentApprovals as $approval) {
                                                    $dept = $approval->departmentAccount->department ?? null;
                                                    if ($dept) {
                                                        $deptCode = strtoupper(trim($dept->code ?? ''));
                                                        $deptName = strtolower(trim($dept->name ?? ''));
                                                        if ($deptCode === 'CASHIER' || $deptCode === 'CASH' || str_contains($deptName, 'cashier')) {
                                                            $cashierApproval = $approval;
                                                            break;
                                                        }
                                                    }
                                                }
                                                // Fallback: check admin_notes for legacy approvals or cashier notes
                                                $isPaidFromNotes = str_contains($request->admin_notes ?? '', 'Payment approved by Cashier') || str_contains($request->admin_notes ?? '', 'Cashier Notes:');
                                            @endphp
                                            @if(($cashierApproval && $cashierApproval->status === 'approved') || $isPaidFromNotes)
                                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium border bg-green-100 text-green-800 border-green-200">
                                                    <i class="fas fa-check-circle mr-1"></i>Paid
                                                </span>
                                            @elseif($cashierApproval && $cashierApproval->status === 'rejected')
                                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium border bg-red-100 text-red-800 border-red-200">
                                                    <i class="fas fa-times-circle mr-1"></i>Rejected
                                                </span>
                                            @else
                                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium border bg-yellow-100 text-yellow-800 border-yellow-200">
                                                    <i class="fas fa-clock mr-1"></i>Pending
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @php
                                                // Get non-cashier department approvals for clearance status
                                                $clearanceApprovals = $request->departmentApprovals->filter(function($approval) {
                                                    $dept = $approval->departmentAccount->department ?? null;
                                                    if (!$dept) return true;
                                                    return !in_array($dept->code, ['CASHIER', 'CASH']) && !str_contains(strtolower($dept->name), 'cashier');
                                                });
                                            @endphp
                                            @if($clearanceApprovals->count() > 0)
                                                <div class="flex flex-wrap gap-1">
                                                @foreach($clearanceApprovals as $approval)
                                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium border
                                                            @if($approval->status === 'approved') bg-green-100 text-green-800 border-green-200
                                                            @elseif($approval->status === 'rejected') bg-red-100 text-red-800 border-red-200
                                                            @else bg-yellow-100 text-yellow-800 border-yellow-200 @endif">
                                                        <i class="@if($approval->status === 'approved') fas fa-check-circle @elseif($approval->status === 'rejected') fas fa-times-circle @else fas fa-clock @endif mr-1"></i>
                                                        {{ $approval->departmentAccount->department->name ?? 'Dept' }} ({{ $approval->departmentAccount->name ?? 'Unknown' }}): {{ ucfirst($approval->status) }}
                                                    </span>
                                                @endforeach
                                                </div>
                                            @elseif($request->requiresClearance())
                                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800 border border-yellow-200">
                                                    <i class="fas fa-clock mr-1"></i>Pending
                                                </span>
                                            @else
                                                <span class="text-sm text-gray-500">No clearance</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            {{-- Request Status - Registrar Admin approval status --}}
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium border
                                                @if($request->status === 'approved' || $request->status === 'cleared') bg-green-100 text-green-800 border-green-200
                                                @elseif($request->status === 'rejected') bg-red-100 text-red-800 border-red-200
                                                @else bg-yellow-100 text-yellow-800 border-yellow-200 @endif">
                                                @if($request->status === 'approved' || $request->status === 'cleared')
                                                    <i class="fas fa-check-circle mr-1"></i>Approved
                                                @elseif($request->status === 'rejected')
                                                    <i class="fas fa-times-circle mr-1"></i>Rejected
                                                @else
                                                    <i class="fas fa-clock mr-1"></i>Pending
                                                @endif
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-600">{{ $request->created_at->format('M d, Y') }}</div>
                                            <div class="text-xs text-gray-400">{{ $request->created_at->format('g:i A') }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <div class="flex items-center space-x-2" onclick="event.stopPropagation()">
                                                <!-- View Details Button -->
                                                <button onclick="viewRequestDetails({{ $request->id }})" class="text-blue-600 hover:text-blue-900 p-2 rounded-lg hover:bg-blue-50 transition-colors" title="View Details">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                                
                                                <!-- Delete Button -->
                                                <button onclick="confirmDelete({{ $request->id }}, '{{ $request->request_number }}')" class="text-red-600 hover:text-red-900 p-2 rounded-lg hover:bg-red-50 transition-colors" title="Delete Request">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                                
                                                <!-- Approve and Schedule / Reject Buttons -->
                                                @if($request->status === 'pending')
                                                    <button onclick="approveAndSchedule({{ $request->id }})" class="bg-green-600 text-white px-3 py-1.5 rounded-lg hover:bg-green-700 transition-colors flex items-center text-xs font-medium" title="Approve and Schedule Pickup">
                                                        <i class="fas fa-check mr-1"></i>Approve
                                                    </button>
                                                    <button onclick="rejectRequestAndClearance({{ $request->id }})" class="bg-red-600 text-white px-3 py-1.5 rounded-lg hover:bg-red-700 transition-colors flex items-center text-xs font-medium" title="Reject Request and Clearance">
                                                        <i class="fas fa-times mr-1"></i>Reject
                                                    </button>
                                                @elseif($request->status === 'approved' && $request->pickup_date)
                                                    <div class="flex items-center space-x-2">
                                                        <div class="bg-green-100 text-green-800 px-3 py-1.5 rounded-lg text-xs font-medium flex items-center">
                                                            <i class="fas fa-calendar-check mr-1"></i>Scheduled
                                                        </div>
                                                        @if($request->status !== 'cleared')
                                                            <button onclick="markAsCleared({{ $request->id }})" class="bg-blue-600 text-white px-3 py-1.5 rounded-lg hover:bg-blue-700 transition-colors flex items-center text-xs font-medium" title="Mark as Cleared (Student has paid)">
                                                                <i class="fas fa-check-circle mr-1"></i>Cleared
                                                            </button>
                                                        @endif
                                                    </div>
                                                @elseif($request->status === 'cleared')
                                                    <div class="bg-blue-100 text-blue-800 px-3 py-1.5 rounded-lg text-xs font-medium flex items-center">
                                                        <i class="fas fa-check-circle mr-1"></i>Cleared
                                                    </div>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="px-6 py-12 text-center">
                                            <div class="flex flex-col items-center">
                                                <i class="fas fa-file-alt text-gray-400 text-4xl mb-4"></i>
                                                <p class="text-gray-500 text-lg font-medium">No document requests found</p>
                                                <p class="text-gray-400 text-sm mt-2">There are no document requests to display at this time.</p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    @if($documentRequests->hasPages())
                        <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
                            <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                                <div class="text-sm text-gray-700">
                                    Showing 
                                    <span class="font-semibold">{{ $documentRequests->firstItem() }}</span>
                                    to 
                                    <span class="font-semibold">{{ $documentRequests->lastItem() }}</span>
                                    of 
                                    <span class="font-semibold">{{ $documentRequests->total() }}</span>
                                    results
                        </div>
                                <div class="flex items-center space-x-1">
                                    <!-- Previous Button -->
                                    @if($documentRequests->onFirstPage())
                                        <span class="px-3 py-2 text-sm font-medium text-gray-400 bg-white border border-gray-300 rounded-lg cursor-not-allowed">
                                            <i class="fas fa-chevron-left"></i>
                                        </span>
                                    @else
                                        <a href="{{ $documentRequests->previousPageUrl() }}" class="px-3 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
                                            <i class="fas fa-chevron-left"></i>
                                        </a>
                                    @endif

                                    <!-- Page Numbers -->
                                    @php
                                        $currentPage = $documentRequests->currentPage();
                                        $lastPage = $documentRequests->lastPage();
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
                                        <a href="{{ $documentRequests->url(1) }}" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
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
                                            <a href="{{ $documentRequests->url($page) }}" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
                                                {{ $page }}
                                            </a>
                                        @endif
                                    @endfor

                                    @if($endPage < $lastPage)
                                        @if($endPage < $lastPage - 1)
                                            <span class="px-2 py-2 text-sm text-gray-500">...</span>
                                        @endif
                                        <a href="{{ $documentRequests->url($lastPage) }}" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
                                            {{ $lastPage }}
                                        </a>
                                    @endif

                                    <!-- Next Button -->
                                    @if($documentRequests->hasMorePages())
                                        <a href="{{ $documentRequests->nextPageUrl() }}" class="px-3 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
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
                                <span class="font-semibold">{{ $documentRequests->count() }}</span>
                                result(s)
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Modals -->
    <!-- Approve Request Modal -->
    <div id="approveRequestModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="bg-white rounded-lg shadow-xl max-w-md w-full">
                <form id="approveRequestForm" method="POST">
                    @csrf
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900">Approve Document Request</h3>
                    </div>
                    <div class="px-6 py-4">
                        <div class="mb-4">
                            <label for="approve_notes" class="block text-sm font-medium text-gray-700 mb-2">Admin Notes (Optional)</label>
                            <textarea id="approve_notes" name="admin_notes" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Add any notes about this approval..."></textarea>
                        </div>
                    </div>
                    <div class="px-6 py-4 bg-gray-50 flex justify-end space-x-3">
                        <button type="button" onclick="closeModal('approveRequestModal')" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50">
                            Cancel
                        </button>
                        <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-green-600 border border-transparent rounded-md hover:bg-green-700">
                            Approve Request
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Reject Request Modal -->
    <div id="rejectRequestModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="bg-white rounded-lg shadow-xl max-w-md w-full">
                <form id="rejectRequestForm" method="POST">
                    @csrf
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900">Reject Document Request</h3>
                    </div>
                    <div class="px-6 py-4">
                        <div class="mb-4">
                            <label for="reject_notes" class="block text-sm font-medium text-gray-700 mb-2">Reason for Rejection *</label>
                            <textarea id="reject_notes" name="admin_notes" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Please provide a reason for rejection..." required></textarea>
                        </div>
                        <div class="bg-red-50 border border-red-200 rounded-lg p-3">
                            <div class="flex items-center">
                                <i class="fas fa-exclamation-triangle text-red-600 mr-2"></i>
                                <span class="text-sm text-red-800 font-medium">Warning</span>
                            </div>
                            <p class="text-sm text-red-700 mt-1">
                                This action will reject the document request and all associated clearance files. The student will be notified immediately.
                            </p>
                        </div>
                    </div>
                    <div class="px-6 py-4 bg-gray-50 flex justify-end space-x-3">
                        <button type="button" onclick="closeModal('rejectRequestModal')" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50">
                            Cancel
                        </button>
                        <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-red-600 border border-transparent rounded-md hover:bg-red-700">
                            Reject Request
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Approve Clearance Modal -->
    <div id="approveClearanceModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="bg-white rounded-lg shadow-xl max-w-md w-full">
                <form id="approveClearanceForm" method="POST">
                    @csrf
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900">Approve Clearance Document</h3>
                    </div>
                    <div class="px-6 py-4">
                        <div class="mb-4">
                            <label for="approve_clearance_notes" class="block text-sm font-medium text-gray-700 mb-2">Admin Notes (Optional)</label>
                            <textarea id="approve_clearance_notes" name="admin_notes" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Add any notes about this approval..."></textarea>
                        </div>
                    </div>
                    <div class="px-6 py-4 bg-gray-50 flex justify-end space-x-3">
                        <button type="button" onclick="closeModal('approveClearanceModal')" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50">
                            Cancel
                        </button>
                        <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-green-600 border border-transparent rounded-md hover:bg-green-700">
                            Approve Clearance
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Reject Clearance Modal -->
    <div id="rejectClearanceModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="bg-white rounded-lg shadow-xl max-w-md w-full">
                <form id="rejectClearanceForm" method="POST">
                    @csrf
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900">Reject Clearance Document</h3>
                    </div>
                    <div class="px-6 py-4">
                        <div class="mb-4">
                            <label for="reject_clearance_notes" class="block text-sm font-medium text-gray-700 mb-2">Reason for Rejection *</label>
                            <textarea id="reject_clearance_notes" name="admin_notes" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Please provide a reason for rejection..." required></textarea>
                        </div>
                    </div>
                    <div class="px-6 py-4 bg-gray-50 flex justify-end space-x-3">
                        <button type="button" onclick="closeModal('rejectClearanceModal')" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50">
                            Cancel
                        </button>
                        <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-red-600 border border-transparent rounded-md hover:bg-red-700">
                            Reject Clearance
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Mobile menu functionality
        const mobileMenuButton = document.getElementById('mobile-menu-button');
        const sidebar = document.getElementById('sidebar');
        const mobileOverlay = document.getElementById('mobile-overlay');

        mobileMenuButton.addEventListener('click', () => {
            sidebar.classList.toggle('-translate-x-full');
            mobileOverlay.classList.toggle('hidden');
        });

        mobileOverlay.addEventListener('click', () => {
            sidebar.classList.add('-translate-x-full');
            mobileOverlay.classList.add('hidden');
        });

        // Close sidebar when clicking on a menu item (mobile)
        const menuItems = document.querySelectorAll('#sidebar nav a');
        menuItems.forEach(item => {
            item.addEventListener('click', () => {
                if (window.innerWidth < 768) {
                    sidebar.classList.add('-translate-x-full');
                    mobileOverlay.classList.add('hidden');
                }
            });
        });

        // Handle window resize
        window.addEventListener('resize', () => {
            if (window.innerWidth >= 768) {
                sidebar.classList.remove('-translate-x-full');
                mobileOverlay.classList.add('hidden');
            }
        });

        // Modal functions
        function closeModal(modalId) {
            document.getElementById(modalId).classList.add('hidden');
            // Clear form data when closing rejection modal
            if (modalId === 'rejectRequestModal') {
                document.getElementById('rejectRequestForm').reset();
            }
        }

        function approveRequest(requestId) {
            const form = document.getElementById('approveRequestForm');
            form.action = '{{ route("admin.document-requests.approve", ":id") }}'.replace(':id', requestId);
            document.getElementById('approveRequestModal').classList.remove('hidden');
        }

        function rejectRequest(requestId) {
            const form = document.getElementById('rejectRequestForm');
            form.action = '{{ route("admin.document-requests.reject", ":id") }}'.replace(':id', requestId);
            document.getElementById('rejectRequestModal').classList.remove('hidden');
        }

        function approveClearance(clearanceId) {
            const form = document.getElementById('approveClearanceForm');
            form.action = '{{ route("admin.clearance-uploads.approve", ":id") }}'.replace(':id', clearanceId);
            document.getElementById('approveClearanceModal').classList.remove('hidden');
        }

        function rejectClearance(clearanceId) {
            const form = document.getElementById('rejectClearanceForm');
            form.action = '{{ route("admin.clearance-uploads.reject", ":id") }}'.replace(':id', clearanceId);
            document.getElementById('rejectClearanceModal').classList.remove('hidden');
        }

        function filterRequests(type) {
            // Update button styles
            const buttons = document.querySelectorAll('[id^="filter-"]');
            buttons.forEach(button => {
                button.classList.remove('bg-blue-600', 'text-white', 'hover:bg-blue-700');
                button.classList.add('bg-gray-200', 'text-gray-700', 'hover:bg-gray-300');
            });
            
            // Highlight active button
            const activeButton = document.getElementById('filter-' + type);
            activeButton.classList.remove('bg-gray-200', 'text-gray-700', 'hover:bg-gray-300');
            activeButton.classList.add('bg-blue-600', 'text-white', 'hover:bg-blue-700');
            
            // Redirect to filtered URL
            const url = new URL(window.location);
            if (type === 'all') {
                url.searchParams.delete('type');
            } else {
                url.searchParams.set('type', type);
            }
            window.location.href = url.toString();
        }

        function viewRequestDetails(requestId) {
            // Navigate to details page in same tab
            window.location.href = '/admin/document-requests/' + requestId + '/view';
        }

        function approveRequestAndClearance(requestId) {
            if (confirm('Are you sure you want to approve this document request and all associated clearance files?')) {
                // Create form to submit both request and clearance approvals
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '{{ route("admin.document-requests.approve-all", ":id") }}'.replace(':id', requestId);
                
                const csrfToken = document.createElement('input');
                csrfToken.type = 'hidden';
                csrfToken.name = '_token';
                csrfToken.value = '{{ csrf_token() }}';
                
                form.appendChild(csrfToken);
                document.body.appendChild(form);
                form.submit();
            }
        }

        function rejectRequestAndClearance(requestId) {
            // Show the rejection modal to collect admin notes
            const form = document.getElementById('rejectRequestForm');
            form.action = '{{ route("admin.document-requests.reject-all", ":id") }}'.replace(':id', requestId);
            document.getElementById('rejectRequestModal').classList.remove('hidden');
        }

        function approveAndSchedule(requestId) {
            document.getElementById('approveAndScheduleModal').classList.remove('hidden');
            document.getElementById('approveAndScheduleForm').action = '{{ route("admin.document-requests.approve-and-schedule", ":id") }}'.replace(':id', requestId);
        }

        function schedulePickup(requestId) {
            document.getElementById('schedulePickupModal').classList.remove('hidden');
            document.getElementById('schedulePickupForm').action = '{{ route("admin.document-requests.schedule-pickup", ":id") }}'.replace(':id', requestId);
        }

        // Close modals when clicking outside
        document.addEventListener('click', function(event) {
            if (event.target.classList.contains('fixed')) {
                event.target.classList.add('hidden');
            }
        });

        function markAsCleared(requestId) {
            if (confirm('Are you sure the student has paid and you want to mark this request as cleared? This will send a confirmation notification to the student.')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '{{ route("admin.document-requests.mark-cleared", ":id") }}'.replace(':id', requestId);
                
                const csrfToken = document.createElement('input');
                csrfToken.type = 'hidden';
                csrfToken.name = '_token';
                csrfToken.value = '{{ csrf_token() }}';
                
                form.appendChild(csrfToken);
                document.body.appendChild(form);
                form.submit();
            }
        }
        
        // Delete functionality
        function toggleSelectAll(checkbox) {
            const checkboxes = document.querySelectorAll('.request-checkbox');
            checkboxes.forEach(cb => cb.checked = checkbox.checked);
            updateSelectedCount();
        }
        
        function updateSelectedCount() {
            const selectedCheckboxes = document.querySelectorAll('.request-checkbox:checked');
            const count = selectedCheckboxes.length;
            document.getElementById('selectedCount').textContent = count;
            document.getElementById('bulkDeleteBtn').classList.toggle('hidden', count === 0);
            document.getElementById('selectAll').checked = count > 0 && count === document.querySelectorAll('.request-checkbox').length;
        }
        
        function confirmDelete(id, requestNumber) {
            if (confirm(`Are you sure you want to delete request ${requestNumber}?\n\nThis will permanently delete:\n- The document request\n- All associated clearance files\n- All related data\n\nThis action cannot be undone.`)) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '{{ route("admin.document-requests.destroy", ":id") }}'.replace(':id', id);
                
                const csrfToken = document.createElement('input');
                csrfToken.type = 'hidden';
                csrfToken.name = '_token';
                csrfToken.value = '{{ csrf_token() }}';
                
                const methodField = document.createElement('input');
                methodField.type = 'hidden';
                methodField.name = '_method';
                methodField.value = 'DELETE';
                
                form.appendChild(csrfToken);
                form.appendChild(methodField);
                document.body.appendChild(form);
                form.submit();
            }
        }
        
        function confirmBulkDelete() {
            const selectedCheckboxes = document.querySelectorAll('.request-checkbox:checked');
            const count = selectedCheckboxes.length;
            
            if (count === 0) {
                alert('Please select at least one request to delete.');
                return;
            }
            
            if (confirm(`Are you sure you want to delete ${count} request(s)?\n\nThis will permanently delete:\n- All selected document requests\n- All associated clearance files\n- All related data\n\nThis action cannot be undone.`)) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '{{ route("admin.document-requests.bulk-delete") }}';
                
                const csrfToken = document.createElement('input');
                csrfToken.type = 'hidden';
                csrfToken.name = '_token';
                csrfToken.value = '{{ csrf_token() }}';
                form.appendChild(csrfToken);
                
                selectedCheckboxes.forEach(checkbox => {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'request_ids[]';
                    input.value = checkbox.value;
                    form.appendChild(input);
                });
                
                document.body.appendChild(form);
                form.submit();
            }
        }

        // Notification functionality
        let notificationInterval;
        
        // Load notifications on page load
        document.addEventListener('DOMContentLoaded', function() {
            console.log('DOM loaded, checking authentication...');
            // Add a small delay to ensure the page is fully loaded
            setTimeout(function() {
                loadNotifications();
                // Check for new notifications every 30 seconds
                notificationInterval = setInterval(loadNotifications, 30000);
            }, 1000);
        });

        // Toggle notification dropdown
        document.getElementById('notification-bell').addEventListener('click', function(e) {
            e.stopPropagation();
            const dropdown = document.getElementById('notification-dropdown');
            dropdown.classList.toggle('hidden');
        });

        // Close dropdown when clicking outside
        document.addEventListener('click', function(event) {
            const dropdown = document.getElementById('notification-dropdown');
            const bell = document.getElementById('notification-bell');
            
            if (!dropdown.contains(event.target) && !bell.contains(event.target)) {
                dropdown.classList.add('hidden');
            }
        });

        // Load notifications from server
        function loadNotifications() {
            console.log('Loading notifications...');
            fetch('/admin/notifications', {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
                .then(response => {
                    console.log('Response status:', response.status);
                    return response.json();
                })
                .then(data => {
                    console.log('Notifications data:', data);
                    updateNotificationBadge(data.unread_count);
                    displayNotifications(data.notifications);
                })
                .catch(error => {
                    console.error('Error loading notifications:', error);
                });
        }

        // Update notification badge
        function updateNotificationBadge(count) {
            const badge = document.getElementById('notification-badge');
            const countSpan = document.getElementById('notification-count');
            
            if (count > 0) {
                badge.classList.remove('hidden');
                countSpan.textContent = count;
                // Add ping animation
                badge.classList.add('animate-pulse');
                setTimeout(() => {
                    badge.classList.remove('animate-pulse');
                }, 2000);
            } else {
                badge.classList.add('hidden');
            }
        }

        // Display notifications in dropdown
        function displayNotifications(notifications) {
            const notificationList = document.getElementById('notification-list');
            
            if (notifications.length === 0) {
                notificationList.innerHTML = '<div class="p-4 text-center text-gray-500">No notifications</div>';
                return;
            }

            notificationList.innerHTML = notifications.map(notification => `
                <div class="p-4 border-b border-gray-100 hover:bg-gray-50 cursor-pointer ${notification.is_read ? 'opacity-60' : 'bg-blue-50'}" 
                     onclick="markAsRead(${notification.id})">
                    <div class="flex items-start space-x-3">
                        <div class="flex-shrink-0">
                            <i class="fas ${getNotificationIcon(notification.type)} text-blue-600"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-gray-900">${notification.title}</p>
                            <p class="text-sm text-gray-600 mt-1">${notification.message}</p>
                            <p class="text-xs text-gray-400 mt-1">${formatTime(notification.created_at)}</p>
                        </div>
                        ${!notification.is_read ? '<div class="w-2 h-2 bg-blue-600 rounded-full flex-shrink-0 mt-2"></div>' : ''}
                    </div>
                </div>
            `).join('');
        }

        // Get icon for notification type
        function getNotificationIcon(type) {
            const icons = {
                'document_request': 'fa-file-alt',
                'pds_update': 'fa-user-edit',
                'credential_upload': 'fa-upload',
                'credential_removal': 'fa-trash',
                'department_request': 'fa-building',
                'department_account_update': 'fa-building',
                'department_password_change': 'fa-key'
            };
            return icons[type] || 'fa-bell';
        }

        // Format time
        function formatTime(timestamp) {
            const date = new Date(timestamp);
            const now = new Date();
            const diff = now - date;
            
            if (diff < 60000) return 'Just now';
            if (diff < 3600000) return Math.floor(diff / 60000) + ' minutes ago';
            if (diff < 86400000) return Math.floor(diff / 3600000) + ' hours ago';
            return date.toLocaleDateString();
        }

        // Mark notification as read
        function markAsRead(notificationId) {
            fetch(`/admin/notifications/${notificationId}/read`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    loadNotifications(); // Reload notifications
                }
            })
            .catch(error => {
                console.error('Error marking notification as read:', error);
            });
        }

        // Mark all notifications as read
        document.getElementById('mark-all-read').addEventListener('click', function() {
            fetch('/admin/notifications/mark-all-read', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    loadNotifications(); // Reload notifications
                }
            })
            .catch(error => {
                console.error('Error marking all notifications as read:', error);
            });
        });

        // Clean up interval on page unload
        window.addEventListener('beforeunload', function() {
            if (notificationInterval) {
                clearInterval(notificationInterval);
            }
        });

        // Initialize filter buttons based on URL parameter
        document.addEventListener('DOMContentLoaded', function() {
            const urlParams = new URLSearchParams(window.location.search);
            const currentFilter = urlParams.get('type') || 'all';
            
            // Update button styles based on current filter
            const buttons = document.querySelectorAll('[id^="filter-"]');
            buttons.forEach(button => {
                button.classList.remove('bg-blue-600', 'text-white', 'hover:bg-blue-700');
                button.classList.add('bg-gray-200', 'text-gray-700', 'hover:bg-gray-300');
            });
            
            // Highlight active button
            const activeButton = document.getElementById('filter-' + currentFilter);
            if (activeButton) {
                activeButton.classList.remove('bg-gray-200', 'text-gray-700', 'hover:bg-gray-300');
                activeButton.classList.add('bg-blue-600', 'text-white', 'hover:bg-blue-700');
            }
        });
    </script>

    <!-- Approve and Schedule Modal -->
    <div id="approveAndScheduleModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="bg-white rounded-lg shadow-xl max-w-md w-full">
                <form id="approveAndScheduleForm" method="POST">
                    @csrf
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900">Approve Request and Schedule Pickup</h3>
                    </div>
                    <div class="px-6 py-4">
                        <div class="mb-4">
                            <label for="pickup_date" class="block text-sm font-medium text-gray-700 mb-2">Pickup Date & Time *</label>
                            <input type="datetime-local" id="pickup_date" name="pickup_date" required 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                   min="{{ date('Y-m-d\TH:i') }}">
                        </div>
                        <div class="mb-4">
                            <label for="pickup_instructions" class="block text-sm font-medium text-gray-700 mb-2">Pickup Instructions (Optional)</label>
                            <textarea id="pickup_instructions" name="pickup_instructions" rows="3" 
                                      class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" 
                                      placeholder="Any special instructions for pickup..."></textarea>
                        </div>
                    </div>
                    <div class="px-6 py-4 bg-gray-50 flex justify-end space-x-3">
                        <button type="button" onclick="closeModal('approveAndScheduleModal')" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50">
                            Cancel
                        </button>
                        <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-green-600 border border-transparent rounded-md hover:bg-green-700">
                            Approve and Schedule
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Schedule Pickup Modal -->
    <div id="schedulePickupModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="bg-white rounded-lg shadow-xl max-w-md w-full">
                <form id="schedulePickupForm" method="POST">
                    @csrf
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900">Schedule Document Pickup</h3>
                    </div>
                    <div class="px-6 py-4">
                        <div class="mb-4">
                            <label for="pickup_date" class="block text-sm font-medium text-gray-700 mb-2">Pickup Date & Time *</label>
                            <input type="datetime-local" id="pickup_date" name="pickup_date" required 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                   min="{{ date('Y-m-d\TH:i') }}">
                        </div>
                        <div class="mb-4">
                            <label for="pickup_instructions" class="block text-sm font-medium text-gray-700 mb-2">Pickup Instructions (Optional)</label>
                            <textarea id="pickup_instructions" name="pickup_instructions" rows="3" 
                                      class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" 
                                      placeholder="Any special instructions for pickup..."></textarea>
                        </div>
                    </div>
                    <div class="px-6 py-4 bg-gray-50 flex justify-end space-x-3">
                        <button type="button" onclick="closeModal('schedulePickupModal')" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50">
                            Cancel
                        </button>
                        <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-blue-600 border border-transparent rounded-md hover:bg-blue-700">
                            Schedule Pickup
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
