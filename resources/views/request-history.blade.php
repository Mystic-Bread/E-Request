<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>E-Request - Request History</title>
    <link rel="icon" type="image/png" href="{{ asset('/img/USTPLOGO.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .sidebar-active {
            border-left: 4px solid #1f2937;
            background-color: #f3f4f6;
        }
        #sidebar {
            min-height: 120vh;
        }
        .right-sidebar {
            min-height: 120vh;
        }
        .main-content {
            min-height: 120vh;
            background: transparent !important;
        }
        .title-underline {
            border-bottom: 3px solid #3b82f6;
            padding-bottom: 8px;
        }
        /* Filter Tab Styles */
        .filter-tab {
            color: #6b7280;
            background-color: transparent;
        }
        .filter-tab:hover {
            color: #1e40af;
            background-color: #eff6ff;
        }
        .filter-tab.active {
            color: #1e40af;
            background-color: #dbeafe;
            border-bottom: 2px solid #1e40af;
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
                        <div class="w-20 h-20 mx-auto rounded-lg flex items-center justify-center relative overflow-hidden">
                            <!-- Mountain/Geometric Shape -->
                            <a href="/">
                                <img src="{{ asset('/img/USTPLOGO.png') }}" alt="USTP Logo" class="w-full h-full object-cover">
                            </a>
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
                        @if(Auth::user()->profile_picture)
                            <img src="{{ asset('storage/' . Auth::user()->profile_picture) }}" alt="Profile Picture" class="w-full h-full object-cover">
                        @else
                            <i class="fas fa-user text-2xl text-gray-600"></i>
                        @endif
                    </div>
                    <!-- User Name -->
                    <h3 class="text-lg font-semibold text-gray-800 mb-2 text-center">{{ Auth::user()->name }}</h3>
                    <!-- Department Information -->
                    @if(Auth::user()->department)
                        <div class="text-sm text-gray-600 mb-2 text-center">
                            <i class="fas fa-building mr-1"></i>
                            {{ Auth::user()->department->name }}
                        </div>
                    @endif
                    <!-- Student Badge -->
                    <div class="text-black px-3 py-1 rounded-full text-sm font-medium" style="background-color: #ffc300 !important;">
                        Student
                    </div>
                </div>
            </div>

            <!-- Navigation Menu -->
            <nav class="flex-1 p-4">
                <ul class="space-y-2">
                    <li>
                        <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-3 text-gray-600 rounded-lg hover:bg-gray-100 transition-colors">
                            <i class="fas fa-tachometer-alt mr-3"></i>
                            Dashboard
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('personal-data-sheet') }}" class="flex items-center px-4 py-3 text-gray-600 rounded-lg hover:bg-gray-100 transition-colors">
                            <i class="fas fa-user-edit mr-3"></i>
                            Personal Data Sheet
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('documents') }}" class="flex items-center px-4 py-3 text-gray-600 rounded-lg hover:bg-gray-100 transition-colors">
                            <i class="fas fa-file-alt mr-3"></i>
                            Documents
                        </a>
                    </li>
                    <li>
                        <a href="#" class="sidebar-active flex items-center px-4 py-3 text-gray-800 rounded-lg hover:bg-gray-100 transition-colors">
                            <i class="fas fa-history mr-3"></i>
                            Request History
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('notifications.index') }}" class="flex items-center px-4 py-3 text-gray-600 rounded-lg hover:bg-gray-100 transition-colors">
                            <i class="fas fa-bell mr-3"></i>
                            Notifications
                            <span id="notification-count" class="ml-auto bg-red-500 text-white text-xs px-2 py-1 rounded-full hidden">0</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('account') }}" class="flex items-center px-4 py-3 text-gray-600 rounded-lg hover:bg-gray-100 transition-colors">
                            <i class="fas fa-cog mr-3"></i>
                            Account
                        </a>
                    </li>
                    
                    <!-- Spacing -->
                    <li class="py-1"></li>
                    
                    <!-- Logout Button -->
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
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
                <h1 class="text-sm text-gray-600">E-Request: A Cloud-Based Documents Request System for Academic Certificates and Records for USTP Balubal</h1>
            </div>

            <!-- Main Content -->
            <div class="flex-1 flex overflow-hidden">
                <!-- Center Content -->
                <div class="flex-1 p-8 overflow-y-auto main-content">
                    <!-- Main Title -->
                    <div class="mb-8">
                        <h2 class="text-4xl font-bold text-gray-900 mb-4 title-underline">
                            REQUEST HISTORY
                        </h2>
                        <p class="text-lg text-gray-600 mb-8">
                            You can view all the document request transactions you made on this section.
                        </p>
                    </div>

                    <!-- Filter Tabs -->
                    <div class="mb-8">
                        <div class="bg-white rounded-lg shadow-sm border border-gray-200 inline-flex p-1">
                            <a href="{{ route('request-history', ['filter' => 'all']) }}" 
                               class="filter-tab px-6 py-2 text-sm font-medium rounded-md transition-all duration-200 {{ ($filter ?? 'all') === 'all' ? 'active' : '' }}">
                                All Requests
                            </a>
                            <a href="{{ route('request-history', ['filter' => 'pending']) }}" 
                               class="filter-tab px-6 py-2 text-sm font-medium rounded-md transition-all duration-200 {{ ($filter ?? 'all') === 'pending' ? 'active' : '' }}">
                                Pending
                            </a>
                            <a href="{{ route('request-history', ['filter' => 'approved']) }}" 
                               class="filter-tab px-6 py-2 text-sm font-medium rounded-md transition-all duration-200 {{ ($filter ?? 'all') === 'approved' ? 'active' : '' }}">
                                Approved
                            </a>
                            <a href="{{ route('request-history', ['filter' => 'cleared']) }}" 
                               class="filter-tab px-6 py-2 text-sm font-medium rounded-md transition-all duration-200 {{ ($filter ?? 'all') === 'cleared' ? 'active' : '' }}">
                                Cleared
                            </a>
                            <a href="{{ route('request-history', ['filter' => 'rejected']) }}" 
                               class="filter-tab px-6 py-2 text-sm font-medium rounded-md transition-all duration-200 {{ ($filter ?? 'all') === 'rejected' ? 'active' : '' }}">
                                Rejected
                            </a>
                        </div>
                    </div>

                    <!-- Document Requests Table -->
                    <div id="requests-container" class="bg-white rounded-lg shadow-md border border-gray-200 overflow-hidden">
                        @if($documentRequests->count() > 0)
                            <!-- Table Header -->
                            <div class="bg-blue-900 text-white px-6 py-4">
                                <h3 class="text-lg font-semibold">
                                    @switch($filter ?? 'all')
                                        @case('pending')
                                            Pending Requests
                                            @break
                                        @case('approved')
                                            Approved Requests
                                            @break
                                        @case('cleared')
                                            Cleared Requests
                                            @break
                                        @case('rejected')
                                            Rejected Requests
                                            @break
                                        @default
                                            All Requests
                                    @endswitch
                                </h3>
                            </div>
                            
                            <!-- Table -->
                            <div class="overflow-x-auto">
                                <table class="w-full">
                                    <thead class="bg-blue-900 text-white">
                                        <tr>
                                            <th class="px-4 py-3 text-left text-sm font-semibold">REQUEST NO.</th>
                                            <th class="px-4 py-3 text-left text-sm font-semibold">STUDENT NUMBER</th>
                                            <th class="px-4 py-3 text-left text-sm font-semibold">STUDENT NAME</th>
                                            <th class="px-4 py-3 text-left text-sm font-semibold">COURSE</th>
                                            <th class="px-4 py-3 text-left text-sm font-semibold">REQUESTED DOCUMENTS</th>
                                            <th class="px-6 py-3 text-left text-sm font-semibold">EMAIL</th>
                                            <th class="px-4 py-3 text-left text-sm font-semibold">PAYMENT</th>
                                            <th class="px-4 py-3 text-left text-sm font-semibold">DATE REQUESTED</th>
                                            <th class="px-4 py-3 text-left text-sm font-semibold">SCHEDULED PICK-UP</th>
                                            <th class="px-4 py-3 text-left text-sm font-semibold">ACTIONS</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($documentRequests as $index => $request)
                                            <tr class="request-item cursor-pointer hover:bg-gray-50 transition-colors {{ $index % 2 === 0 ? 'bg-gray-50' : 'bg-white' }}" 
                                                data-status="{{ $request->status }}" 
                                                onclick="viewRequestDetails({{ $request->id }})">
                                                <td class="px-4 py-3 text-sm text-gray-800">{{ $request->request_number }}</td>
                                                <td class="px-4 py-3 text-sm text-gray-800">{{ Auth::user()->student_number ?? 'N/A' }}</td>
                                                <td class="px-4 py-3 text-sm text-gray-800">{{ Auth::user()->name }}</td>
                                                <td class="px-4 py-3 text-sm text-gray-800">{{ Auth::user()->course ?? 'N/A' }}</td>
                                                <td class="px-4 py-3 text-sm text-gray-800">
                                                    @if($request->requested_documents && count($request->requested_documents) > 0)
                                                        <div class="space-y-1">
                                                            @foreach($request->requested_documents as $doc => $count)
                                                                <div class="flex items-center justify-between">
                                                                    <span class="text-xs bg-blue-100 text-blue-800 px-2 py-1 rounded-full">
                                                                        {{ ucfirst(str_replace('_', ' ', $doc)) }}
                                                                    </span>
                                                                    <span class="text-xs text-gray-600">({{ $count }})</span>
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    @else
                                                        <span class="text-gray-500 text-xs">No documents</span>
                                                    @endif
                                                </td>
                                                <td class="px-6 py-3 text-sm text-gray-800">{{ Auth::user()->email }}</td>
                                                <td class="px-4 py-3 text-sm">
                                                    @php
                                                        // Get cashier approval for payment status
                                                        $cashierApproval = $request->departmentApprovals->first(function($approval) {
                                                            $dept = $approval->departmentAccount->department ?? null;
                                                            if (!$dept) return false;
                                                            return in_array($dept->code, ['CASHIER', 'CASH']) || str_contains(strtolower($dept->name), 'cashier');
                                                        });
                                                        $isPaid = $cashierApproval && $cashierApproval->status === 'approved';
                                                        $paymentAmount = $request->total_payment ?? $request->payment_amount ?? 0;
                                                    @endphp
                                                    @if($isPaid && $paymentAmount > 0)
                                                        <div class="flex flex-col items-start">
                                                            <span class="text-green-600 font-medium">₱{{ number_format($paymentAmount, 2) }}</span>
                                                            <span class="text-xs text-green-600 bg-green-100 px-2 py-1 rounded-full">Paid</span>
                                                        </div>
                                                    @elseif($paymentAmount > 0)
                                                        <div class="flex flex-col items-start">
                                                            <span class="text-yellow-600 font-medium">₱{{ number_format($paymentAmount, 2) }}</span>
                                                            <span class="text-xs text-yellow-600 bg-yellow-100 px-2 py-1 rounded-full">Pending</span>
                                                        </div>
                                                    @else
                                                        <span class="text-gray-500">-</span>
                                                    @endif
                                                </td>
                                                <td class="px-4 py-3 text-sm text-gray-800">{{ $request->created_at->format('m/d/Y') }}</td>
                                                <td class="px-4 py-3 text-sm">
                                                    @if($request->status === 'cleared' && $request->pickup_date)
                                                        <div class="flex items-center space-x-2">
                                                            <span class="text-gray-800">{{ $request->pickup_date->format('m/d/Y') }}</span>
                                                            <div class="w-6 h-6 bg-green-600 rounded-full flex items-center justify-center">
                                                                <i class="fas fa-check text-white text-xs"></i>
                                                            </div>
                                                            <span class="text-xs text-green-600 bg-green-100 px-2 py-1 rounded-full">Cleared</span>
                                                        </div>
                                                    @elseif($request->status === 'approved' && $request->pickup_date)
                                                        <div class="flex items-center space-x-2">
                                                            <span class="text-gray-800">{{ $request->pickup_date->format('m/d/Y') }}</span>
                                                            <div class="w-6 h-6 bg-blue-600 rounded-full flex items-center justify-center">
                                                                <i class="fas fa-check text-white text-xs"></i>
                                                            </div>
                                                            <span class="text-xs text-blue-600 bg-blue-100 px-2 py-1 rounded-full">Scheduled</span>
                                                        </div>
                                                    @elseif($request->status === 'rejected')
                                                        <div class="flex items-center space-x-2">
                                                            <span class="text-gray-800">{{ $request->created_at->format('m/d/Y') }}</span>
                                                            <div class="w-6 h-6 bg-red-600 rounded-full flex items-center justify-center">
                                                                <i class="fas fa-times text-white text-xs"></i>
                                                            </div>
                                                            <span class="text-xs text-red-600 bg-red-100 px-2 py-1 rounded-full">Rejected</span>
                                                        </div>
                                                    @else
                                                        <span class="text-gray-500">-</span>
                                                    @endif
                                                </td>
                                                <td class="px-4 py-3 text-sm" onclick="event.stopPropagation()">
                                                    <button onclick="deleteRequest({{ $request->id }}, '{{ $request->request_number }}')" 
                                                            class="text-red-600 hover:text-red-900 p-2 rounded-lg hover:bg-red-50 transition-colors" 
                                                            title="Delete Request">
                                                        <i class="fas fa-trash text-lg"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        @endforeach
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
                        @else
                            <div class="p-8 text-center">
                                <i class="fas fa-inbox text-4xl text-gray-400 mb-4"></i>
                                <h3 class="text-lg font-semibold text-gray-600 mb-2">No Document Requests Found</h3>
                                <p class="text-gray-500">You haven't made any document requests yet.</p>
                                <a href="{{ route('document-request') }}" class="inline-block mt-4 bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                                    Make Your First Request
                                </a>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Right Sidebar -->
                <div class="hidden lg:block w-80 bg-white border-l border-gray-200 p-6 right-sidebar overflow-y-auto">
                    <!-- Steps Header -->
                    <div class="bg-blue-900 text-white p-4 rounded-lg mb-6 relative overflow-hidden">
                        <div class="absolute top-0 left-0 w-16 h-16 bg-blue-700 rounded-full -translate-x-4 -translate-y-4"></div>
                        <div class="relative z-10">
                            <div class="text-4xl font-bold mb-2">5</div>
                            <h3 class="text-lg font-semibold">EASY STEPS TO CREATE A REQUEST</h3>
                        </div>
                    </div>

                    <!-- Steps List -->
                    <div class="space-y-4">
                        <div class="bg-gray-100 p-4 rounded-lg">
                            <div class="font-semibold text-gray-800 mb-2">STEP #1</div>
                            <p class="text-sm text-gray-600">Click the "Request now" button</p>
                        </div>
                        
                        <div class="bg-gray-100 p-4 rounded-lg">
                            <div class="font-semibold text-gray-800 mb-2">STEP #2</div>
                            <p class="text-sm text-gray-600">Choose your Document to Request</p>
                        </div>
                        
                        <div class="bg-gray-100 p-4 rounded-lg">
                            <div class="font-semibold text-gray-800 mb-2">STEP #3</div>
                            <p class="text-sm text-gray-600">Download and fill out your Clearance form</p>
                        </div>
                        
                        <div class="bg-gray-100 p-4 rounded-lg">
                            <div class="font-semibold text-gray-800 mb-2">STEP #4</div>
                            <p class="text-sm text-gray-600">Upload your Clearance form and send your request</p>
                        </div>
                        
                        <div class="bg-gray-100 p-4 rounded-lg">
                            <div class="font-semibold text-gray-800 mb-2">STEP #5</div>
                            <p class="text-sm text-gray-600">Wait for the Departments approval and pay your payment to the Cashier and get your Official Receipt/Slip and give it to the Registrar</p>
                        </div>
                    </div>
                </div>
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

        // Load notification count
        function loadNotificationCount() {
            fetch('/notifications/unread-count')
                .then(response => response.json())
                .then(data => {
                    const countElement = document.getElementById('notification-count');
                    if (data.count > 0) {
                        countElement.textContent = data.count;
                        countElement.classList.remove('hidden');
                    } else {
                        countElement.classList.add('hidden');
                    }
                })
                .catch(error => {
                    console.error('Error loading notification count:', error);
                });
        }

        // Load notification count on page load
        loadNotificationCount();

        // Refresh notification count every 30 seconds
        setInterval(loadNotificationCount, 30000);

        // Filter tabs are now server-side links, no JavaScript filtering needed

        // View request details function
        function viewRequestDetails(requestId) {
            // Fetch and display details inline
            fetch(`/request-history/${requestId}`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'text/html'
                }
            })
                .then(response => response.text())
                .then(html => {
                    // Create a modal or overlay to show the details
                    showRequestDetailsModal(html);
                })
                .catch(error => {
                    console.error('Error loading request details:', error);
                    alert('Error loading request details. Please try again.');
                });
        }

        // Show request details modal
        function showRequestDetailsModal(html) {
            // Create modal overlay
            const modal = document.createElement('div');
            modal.id = 'request-details-modal';
            modal.className = 'fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4';
            
            // Create modal content
            const modalContent = document.createElement('div');
            modalContent.className = 'bg-white rounded-lg shadow-xl max-w-4xl w-full max-h-[90vh] overflow-y-auto';
            modalContent.innerHTML = `
                <div class="p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-2xl font-bold text-gray-900">Request Details</h3>
                        <button onclick="closeRequestDetailsModal()" class="text-gray-500 hover:text-gray-700">
                            <i class="fas fa-times text-xl"></i>
                        </button>
                    </div>
                    <div id="request-details-content">
                        ${html}
                    </div>
                </div>
            `;
            
            modal.appendChild(modalContent);
            document.body.appendChild(modal);
            
            // Close modal when clicking outside
            modal.addEventListener('click', (e) => {
                if (e.target === modal) {
                    closeRequestDetailsModal();
                }
            });
        }

        // Close request details modal
        function closeRequestDetailsModal() {
            const modal = document.getElementById('request-details-modal');
            if (modal) {
                modal.remove();
            }
        }

        // Delete request function
        function deleteRequest(requestId, requestNumber) {
            if (confirm(`Are you sure you want to delete request ${requestNumber}? This action cannot be undone.`)) {
                // Create a form to submit the delete request
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '/delete-request/' + requestId;
                
                // Add CSRF token
                const csrfToken = document.createElement('input');
                csrfToken.type = 'hidden';
                csrfToken.name = '_token';
                csrfToken.value = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                form.appendChild(csrfToken);
                
                // Add method override for DELETE
                const methodInput = document.createElement('input');
                methodInput.type = 'hidden';
                methodInput.name = '_method';
                methodInput.value = 'DELETE';
                form.appendChild(methodInput);
                
                document.body.appendChild(form);
                form.submit();
            }
        }
    </script>
</body>
</html>

