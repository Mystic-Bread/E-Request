<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <title>Request Details - USTP Document Request System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .title-underline {
            position: relative;
        }
        .title-underline::after {
            content: '';
            position: absolute;
            bottom: -4px;
            left: 0;
            width: 100px;
            height: 3px;
            background-color: #023e8a;
        }
    </style>
</head>
<body class="bg-gray-100">
    <div class="min-h-screen flex">
        <!-- Left Sidebar -->
        <div id="sidebar" class="w-64 bg-white shadow-lg transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out lg:static fixed inset-y-0 left-0 z-50">
            <!-- University Branding -->
            <div class="p-6 border-b border-gray-200">
                <div class="flex items-center space-x-3">
                    <div class="w-12 h-12 rounded-lg flex items-center justify-center overflow-hidden">
                        <img src="{{ asset('img/USTPLOGO.png') }}" alt="USTP Logo" class="w-full h-full object-contain">
                    </div>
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
                        <a href="{{ route('request-history') }}" class="sidebar-active flex items-center px-4 py-3 text-gray-800 rounded-lg hover:bg-gray-100 transition-colors">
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
                        <form method="POST" action="{{ route('logout') }}" class="w-full">
                            @csrf
                            <button type="submit" class="w-full flex items-center px-4 py-3 text-white rounded-lg transition-colors" style="background-color: #023e8a;" onmouseover="this.style.backgroundColor='#1e40af'" onmouseout="this.style.backgroundColor='#023e8a'">
                                <i class="fas fa-sign-out-alt mr-3"></i>
                                Log Out
                            </button>
                        </form>
                    </li>
                </ul>
            </nav>
        </div>

        <!-- Mobile Overlay -->
        <div id="mobile-overlay" class="fixed inset-0 bg-black bg-opacity-50 z-40 lg:hidden hidden"></div>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Top Header -->
            <header class="bg-white shadow-sm border-b border-gray-200 px-6 py-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-4">
                        <!-- Mobile menu button -->
                        <button id="mobile-menu-btn" class="lg:hidden text-gray-600 hover:text-gray-900">
                            <i class="fas fa-bars text-xl"></i>
                        </button>
                        <h1 class="text-2xl font-bold text-gray-900">Request Details</h1>
                    </div>
                    <div class="flex items-center space-x-4">
                        <button onclick="window.close()" class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition-colors">
                            <i class="fas fa-times mr-2"></i>Close
                        </button>
                    </div>
                </div>
            </header>

            <!-- Main Content Area -->
            <div class="flex-1 flex overflow-hidden">
                <!-- Center Content -->
                <div class="flex-1 p-8 overflow-y-auto main-content">
                    <!-- Main Title -->
                    <div class="mb-8">
                        <h2 class="text-4xl font-bold text-gray-900 mb-4 title-underline">
                            REQUEST DETAILS
                        </h2>
                        <p class="text-lg text-gray-600 mb-8">
                            Complete information about your document request and clearance files.
                        </p>
                    </div>

                    <!-- Request Information Card -->
                    <div class="bg-white rounded-lg shadow-md border border-gray-200 p-6 mb-6">
                        <h3 class="text-xl font-semibold text-gray-800 mb-4">Request Information</h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Request Number</label>
                                <p class="text-lg font-semibold text-gray-900">{{ $documentRequest->request_number }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                                <span class="inline-block px-3 py-1 rounded-full text-sm font-medium
                                    @if($documentRequest->status === 'approved') bg-green-100 text-green-800
                                    @elseif($documentRequest->status === 'rejected') bg-red-100 text-red-800
                                    @else bg-yellow-100 text-yellow-800 @endif">
                                    {{ ucfirst($documentRequest->status) }}
                                </span>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Date Submitted</label>
                                <p class="text-gray-900">{{ $documentRequest->created_at->format('M d, Y \a\t g:i A') }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Last Updated</label>
                                <p class="text-gray-900">{{ $documentRequest->updated_at->format('M d, Y \a\t g:i A') }}</p>
                            </div>
                        </div>

                        <!-- Requested Documents -->
                        <div class="mt-6">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Requested Documents</label>
                            <div class="flex flex-wrap gap-2">
                                @if($documentRequest->requested_documents)
                                    @foreach($documentRequest->requested_documents as $doc => $count)
                                        <span class="inline-block bg-blue-100 text-blue-800 text-sm px-3 py-1 rounded-full">
                                            {{ $doc }} ({{ $count }})
                                        </span>
                                    @endforeach
                                @endif
                            </div>
                        </div>

                        <!-- Admin Notes -->
                        @if($documentRequest->admin_notes)
                            <div class="mt-6 p-4 bg-gray-50 rounded-lg">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Admin Notes</label>
                                <p class="text-gray-700">{{ $documentRequest->admin_notes }}</p>
                            </div>
                        @endif

                        <!-- Pickup Information (if approved) -->
                        @if($documentRequest->status === 'approved' && $documentRequest->pickup_date)
                            <div class="mt-6 p-4 bg-green-50 border border-green-200 rounded-lg">
                                <h4 class="text-lg font-semibold text-green-800 mb-3">
                                    <i class="fas fa-calendar-check mr-2"></i>Document Ready for Pickup
                                </h4>
                                <div class="grid grid-cols-1 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-green-700 mb-1">Pickup Date</label>
                                        <p class="text-green-800 font-medium">{{ $documentRequest->pickup_date->format('M d, Y \a\t g:i A') }}</p>
                                    </div>
                                </div>
                                @if($documentRequest->pickup_instructions)
                                    <div class="mt-4">
                                        <label class="block text-sm font-medium text-green-700 mb-1">Instructions</label>
                                        <p class="text-green-800">{{ $documentRequest->pickup_instructions }}</p>
                                    </div>
                                @endif
                            </div>
                        @endif
                    </div>

                    <!-- Clearance & Payment Status Card -->
                    @php
                        // Get non-cashier department approvals for clearance status
                        $clearanceApprovals = $documentRequest->departmentApprovals->filter(function($approval) {
                            $dept = $approval->departmentAccount->department ?? null;
                            if (!$dept) return true;
                            return !in_array($dept->code, ['CASHIER', 'CASH']) && !str_contains(strtolower($dept->name), 'cashier');
                        });
                        
                        // Get cashier approval for payment status
                        $cashierApproval = $documentRequest->departmentApprovals->first(function($approval) {
                            $dept = $approval->departmentAccount->department ?? null;
                            if (!$dept) return false;
                            return in_array($dept->code, ['CASHIER', 'CASH']) || str_contains(strtolower($dept->name), 'cashier');
                        });
                    @endphp

                    @if($clearanceApprovals->count() > 0 || ($cashierApproval))
                        <div class="bg-white rounded-lg shadow-md border border-gray-200 p-6 mb-6">
                            <h3 class="text-xl font-semibold text-gray-800 mb-4">Clearance & Payment Status</h3>
                            
                            @if($clearanceApprovals->count() > 0)
                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Department Clearance</label>
                                    <div class="flex flex-wrap gap-2">
                                        @foreach($clearanceApprovals as $approval)
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                                                @if($approval->status === 'approved') bg-green-100 text-green-800
                                                @elseif($approval->status === 'rejected') bg-red-100 text-red-800
                                                @else bg-yellow-100 text-yellow-800 @endif">
                                                <i class="@if($approval->status === 'approved') fas fa-check-circle @elseif($approval->status === 'rejected') fas fa-times-circle @else fas fa-clock @endif mr-1"></i>
                                                {{ $approval->departmentAccount->department->name ?? 'Department' }} ({{ $approval->departmentAccount->name ?? 'Unknown' }}): {{ ucfirst($approval->status) }}
                                            </span>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                            
                            @if($cashierApproval)
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Payment Status</label>
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                                        @if($cashierApproval->status === 'approved') bg-green-100 text-green-800
                                        @elseif($cashierApproval->status === 'rejected') bg-red-100 text-red-800
                                        @else bg-yellow-100 text-yellow-800 @endif">
                                        <i class="@if($cashierApproval->status === 'approved') fas fa-check-circle @elseif($cashierApproval->status === 'rejected') fas fa-times-circle @else fas fa-clock @endif mr-1"></i>
                                        @if($cashierApproval->status === 'approved')
                                            Paid - ₱{{ number_format($documentRequest->total_payment ?? 0, 2) }}
                                            @if($documentRequest->or_number)
                                                (OR#: {{ $documentRequest->or_number }})
                                            @endif
                                        @else
                                            {{ ucfirst($cashierApproval->status) }}
                                        @endif
                                    </span>
                                </div>
                            @endif
                        </div>
                    @endif

                    <!-- Clearance Files Card -->
                    @if($documentRequest->clearanceUploads->count() > 0)
                        <div class="bg-white rounded-lg shadow-md border border-gray-200 p-6">
                            <h3 class="text-xl font-semibold text-gray-800 mb-4">Uploaded Clearance Documents</h3>
                            
                            <div class="space-y-4">
                                @foreach($documentRequest->clearanceUploads as $clearance)
                                    @php
                                        // Check if there's a department approval for this clearance
                                        $clearanceApproval = $clearanceApprovals->first();
                                        $displayStatus = $clearanceApproval ? $clearanceApproval->status : $clearance->status;
                                    @endphp
                                    <div class="border border-gray-200 rounded-lg p-4">
                                        <div class="flex items-center justify-between mb-3">
                                            <div>
                                                <h4 class="text-lg font-medium text-gray-800">{{ $clearance->file_name }}</h4>
                                                <p class="text-sm text-gray-600">Uploaded: {{ $clearance->created_at->format('M d, Y \a\t g:i A') }}</p>
                                            </div>
                                            <div class="flex items-center space-x-3">
                                                <span class="px-3 py-1 rounded-full text-sm font-medium
                                                    @if($displayStatus === 'approved') bg-green-100 text-green-800
                                                    @elseif($displayStatus === 'rejected') bg-red-100 text-red-800
                                                    @else bg-yellow-100 text-yellow-800 @endif">
                                                    {{ ucfirst($displayStatus) }}
                                                </span>
                                                <a href="{{ asset('storage/' . $clearance->file_path) }}" target="_blank" 
                                                   class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                                                    <i class="fas fa-eye mr-2"></i>View Document
                                                </a>
                                            </div>
                                        </div>
                                        
                                        @if($clearance->admin_notes)
                                            <div class="mt-3 p-3 bg-gray-50 rounded-lg">
                                                <label class="block text-sm font-medium text-gray-700 mb-1">Admin Notes</label>
                                                <p class="text-gray-700 text-sm">{{ $clearance->admin_notes }}</p>
                                            </div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @else
                        <div class="bg-white rounded-lg shadow-md border border-gray-200 p-6">
                            <div class="text-center">
                                <i class="fas fa-file-pdf text-4xl text-gray-400 mb-4"></i>
                                <h3 class="text-lg font-semibold text-gray-600 mb-2">No Clearance Documents</h3>
                                <p class="text-gray-500">No clearance documents have been uploaded for this request.</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <script>
        // Mobile menu functionality
        const mobileMenuBtn = document.getElementById('mobile-menu-btn');
        const sidebar = document.getElementById('sidebar');
        const mobileOverlay = document.getElementById('mobile-overlay');

        mobileMenuBtn.addEventListener('click', () => {
            sidebar.classList.remove('-translate-x-full');
            mobileOverlay.classList.remove('hidden');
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
    </script>
</body>
</html>
