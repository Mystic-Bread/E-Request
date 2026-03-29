<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Notifications - {{ $department->name }}</title>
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
                        {{ in_array($department->code ?? '', ['CASHIER', 'CASH']) || str_contains(strtolower($department->name ?? ''), 'cashier') ? 'Cashier' : 'Department' }}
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
                                <h1 class="text-3xl font-bold text-white">Notifications</h1>
                            </div>
                            <p class="text-blue-100 text-lg">{{ $department->name }} Department</p>
                        </div>
                        <div class="flex items-center space-x-4">
                            <div class="bg-white bg-opacity-20 backdrop-blur-sm rounded-xl px-6 py-4 text-white">
                                <div class="flex items-center">
                                    <div class="w-10 h-10 bg-white bg-opacity-30 rounded-full flex items-center justify-center mr-3">
                                        <i class="fas fa-bell text-white"></i>
                                    </div>
                                    <div>
                                        <div class="text-sm opacity-90">Total Notifications</div>
                                        <div class="text-2xl font-bold">{{ $notifications->total() }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Content -->
            <div class="p-6">
                <!-- Notifications List -->
                <div class="bg-white rounded-xl shadow-lg border border-gray-100">
                    @if($notifications->count() > 0)
                        <!-- Table Header -->
                        <div class="bg-gray-800 text-white px-6 py-4 rounded-t-xl">
                            <div class="grid grid-cols-12 gap-4 text-sm font-medium">
                                <div class="col-span-2">TYPE</div>
                                <div class="col-span-3">TITLE</div>
                                <div class="col-span-4">MESSAGE</div>
                                <div class="col-span-2">DATE</div>
                                <div class="col-span-1">STATUS</div>
                            </div>
                        </div>
                        
                        <!-- Notifications Table -->
                        <div class="divide-y divide-gray-200">
                            @foreach($notifications as $index => $notification)
                                @php
                                    $messageText = $notification->message ?? ($notification->data['message'] ?? '');
                                    $titleText = $notification->title ?? ($notification->data['title'] ?? 'Document Request Update');
                                    
                                    // Determine notification type and icon
                                    $type = 'General';
                                    $typeIcon = 'fas fa-bell';
                                    $typeIconColor = 'text-blue-500';
                                    
                                    if (str_contains($messageText, 'approved') || str_contains($titleText, 'approved')) {
                                        $type = 'Approved';
                                        $typeIcon = 'fas fa-check-circle';
                                        $typeIconColor = 'text-green-500';
                                    } elseif (str_contains($messageText, 'rejected') || str_contains($titleText, 'rejected')) {
                                        $type = 'Rejected';
                                        $typeIcon = 'fas fa-times-circle';
                                        $typeIconColor = 'text-red-500';
                                    } elseif (str_contains($messageText, 'cleared') || str_contains($titleText, 'cleared')) {
                                        $type = 'Cleared';
                                        $typeIcon = 'fas fa-check-double';
                                        $typeIconColor = 'text-green-600';
                                    } elseif (str_contains($messageText, 'deleted') || str_contains($titleText, 'deleted')) {
                                        $type = 'Deleted';
                                        $typeIcon = 'fas fa-trash';
                                        $typeIconColor = 'text-red-600';
                                    } elseif (str_contains($messageText, 'scheduled') || str_contains($titleText, 'scheduled')) {
                                        $type = 'Scheduled';
                                        $typeIcon = 'fas fa-calendar';
                                        $typeIconColor = 'text-blue-600';
                                    }
                                    
                                    // Truncate message for table display
                                    $truncatedMessage = strlen($messageText) > 50 ? substr($messageText, 0, 50) . '...' : $messageText;
                                    
                                    // Row background color
                                    $rowBgClass = $index % 2 === 0 ? 'bg-white' : 'bg-gray-50';
                                @endphp
                                
                                <div class="grid grid-cols-12 gap-4 px-6 py-4 {{ $rowBgClass }} hover:bg-blue-50 transition-colors cursor-pointer notification-row" 
                                     data-notification='{{ json_encode([
                                        "id" => $notification->id,
                                        "type" => $type,
                                        "title" => $titleText,
                                        "message" => $messageText,
                                        "date" => $notification->created_at->format('M d, Y g:i A'),
                                        "status" => $notification->read_at ? 'Read' : 'Unread',
                                        "data" => $notification->data
                                     ]) }}'>
                                    
                                    <!-- TYPE Column -->
                                    <div class="col-span-2 flex items-center">
                                        <i class="{{ $typeIcon }} {{ $typeIconColor }} mr-2"></i>
                                        <span class="text-sm font-medium text-gray-900">{{ $type }}</span>
                                    </div>
                                    
                                    <!-- TITLE Column -->
                                    <div class="col-span-3">
                                        <span class="text-sm font-medium text-gray-900">{{ $titleText }}</span>
                                    </div>
                                    
                                    <!-- MESSAGE Column -->
                                    <div class="col-span-4">
                                        <span class="text-sm text-gray-600">{{ $truncatedMessage }}</span>
                                    </div>
                                    
                                    <!-- DATE Column -->
                                    <div class="col-span-2">
                                        <span class="text-sm text-gray-500">{{ $notification->created_at->format('M d, Y H:i') }}</span>
                                    </div>
                                    
                                    <!-- STATUS Column -->
                                    <div class="col-span-1">
                                        @if($notification->read_at)
                                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                <i class="fas fa-check mr-1"></i>
                                                Read
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                <i class="fas fa-circle mr-1" style="font-size: 6px;"></i>
                                                New
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Pagination -->
                        @if($notifications->hasPages())
                            <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
                                <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                                    <div class="text-sm text-gray-700">
                                        Showing 
                                        <span class="font-semibold">{{ $notifications->firstItem() }}</span>
                                        to 
                                        <span class="font-semibold">{{ $notifications->lastItem() }}</span>
                                        of 
                                        <span class="font-semibold">{{ $notifications->total() }}</span>
                                        results
                                    </div>
                                    <div class="flex items-center space-x-1">
                                        <!-- Previous Button -->
                                        @if($notifications->onFirstPage())
                                            <span class="px-3 py-2 text-sm font-medium text-gray-400 bg-white border border-gray-300 rounded-lg cursor-not-allowed">
                                                <i class="fas fa-chevron-left"></i>
                                            </span>
                                        @else
                                            <a href="{{ $notifications->previousPageUrl() }}" class="px-3 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
                                                <i class="fas fa-chevron-left"></i>
                                            </a>
                                        @endif

                                        <!-- Page Numbers -->
                                        @php
                                            $currentPage = $notifications->currentPage();
                                            $lastPage = $notifications->lastPage();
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
                                            <a href="{{ $notifications->url(1) }}" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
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
                                                <a href="{{ $notifications->url($page) }}" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
                                                    {{ $page }}
                                                </a>
                                            @endif
                                        @endfor

                                        @if($endPage < $lastPage)
                                            @if($endPage < $lastPage - 1)
                                                <span class="px-2 py-2 text-sm text-gray-500">...</span>
                                            @endif
                                            <a href="{{ $notifications->url($lastPage) }}" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
                                                {{ $lastPage }}
                                            </a>
                                        @endif

                                        <!-- Next Button -->
                                        @if($notifications->hasMorePages())
                                            <a href="{{ $notifications->nextPageUrl() }}" class="px-3 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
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
                                    <span class="font-semibold">{{ $notifications->count() }}</span>
                                    result(s)
                                </div>
                            </div>
                        @endif
                    @else
                        <!-- Empty State -->
                        <div class="text-center py-12">
                            <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-bell text-gray-400 text-3xl"></i>
                            </div>
                            <h3 class="text-lg font-medium text-gray-900 mb-2">No Notifications</h3>
                            <p class="text-gray-500 mb-6">You don't have any notifications yet. You'll receive updates here when your document requests are processed.</p>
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

    <!-- Notification Details Modal -->
    <div id="notificationModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-lg shadow-xl max-w-md w-full mx-4">
            <!-- Modal Header -->
            <div class="flex items-center justify-between p-6 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Notification Details</h3>
                <button id="closeModal" class="text-gray-400 hover:text-gray-600 transition-colors">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            
            <!-- Modal Content -->
            <div class="p-6">
                <!-- Notification Icon and Title -->
                <div class="flex items-start mb-4">
                    <div id="modalIcon" class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mr-4 flex-shrink-0">
                        <i id="modalIconClass" class="fas fa-bell text-blue-500 text-xl"></i>
                    </div>
                    <div class="flex-1">
                        <h4 id="modalTitle" class="text-lg font-semibold text-gray-900 mb-1">Notification Title</h4>
                        <p id="modalDate" class="text-sm text-gray-500">Date and time</p>
                    </div>
                </div>
                
                <!-- Message -->
                <div class="bg-gray-50 rounded-lg p-4 mb-4">
                    <h5 class="font-medium text-gray-900 mb-2">Message</h5>
                    <p id="modalMessage" class="text-gray-700 leading-relaxed">Notification message content</p>
                </div>
                
                <!-- Additional Details -->
                <div id="modalDetails" class="space-y-3 mb-4">
                    <!-- Details will be populated by JavaScript -->
                </div>
                
                <!-- Status -->
                <div class="flex items-center justify-between">
                    <div>
                        <span class="text-sm text-gray-500">Status: </span>
                        <span id="modalStatus" class="text-sm font-medium text-gray-900">Read</span>
                    </div>
                </div>
            </div>
            
            <!-- Modal Footer -->
            <div class="flex justify-end p-6 border-t border-gray-200">
                <button id="closeModalBtn" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                    Close
                </button>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const mobileMenuButton = document.getElementById('mobile-menu-button');
            const sidebar = document.getElementById('sidebar');
            const modal = document.getElementById('notificationModal');
            const closeModal = document.getElementById('closeModal');
            const closeModalBtn = document.getElementById('closeModalBtn');
            const notificationRows = document.querySelectorAll('.notification-row');
            
            // Mobile menu toggle functionality
            if (mobileMenuButton && sidebar) {
                mobileMenuButton.addEventListener('click', function() {
                    sidebar.classList.toggle('hidden');
                });
            }
            
            // Notification row click handlers
            notificationRows.forEach(row => {
                row.addEventListener('click', function() {
                    const notificationData = JSON.parse(this.dataset.notification);
                    markNotificationAsRead(notificationData.id);
                    showNotificationModal(notificationData);
                });
            });
            
            // Modal close handlers
            closeModal.addEventListener('click', hideModal);
            closeModalBtn.addEventListener('click', hideModal);
            
            // Close modal when clicking outside
            modal.addEventListener('click', function(e) {
                if (e.target === modal) {
                    hideModal();
                }
            });
            
            // Close modal with Escape key
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
                    hideModal();
                }
            });
            
            function showNotificationModal(data) {
                // Update modal content
                document.getElementById('modalTitle').textContent = data.title;
                document.getElementById('modalDate').textContent = data.date;
                document.getElementById('modalMessage').textContent = data.message;
                
                // Update status - if it was just marked as read, show "Read"
                const currentStatus = data.status === 'Unread' ? 'Read' : data.status;
                document.getElementById('modalStatus').textContent = currentStatus;
                
                // Update icon based on type
                const iconElement = document.getElementById('modalIconClass');
                const iconContainer = document.getElementById('modalIcon');
                
                // Reset icon classes
                iconElement.className = 'fas fa-bell text-xl';
                iconContainer.className = 'w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mr-4 flex-shrink-0';
                
                // Set appropriate icon and color based on type
                switch(data.type) {
                    case 'Approved':
                        iconElement.className = 'fas fa-check-circle text-green-500 text-xl';
                        iconContainer.className = 'w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mr-4 flex-shrink-0';
                        break;
                    case 'Rejected':
                        iconElement.className = 'fas fa-times-circle text-red-500 text-xl';
                        iconContainer.className = 'w-12 h-12 bg-red-100 rounded-full flex items-center justify-center mr-4 flex-shrink-0';
                        break;
                    case 'Cleared':
                        iconElement.className = 'fas fa-check-double text-green-600 text-xl';
                        iconContainer.className = 'w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mr-4 flex-shrink-0';
                        break;
                    case 'Deleted':
                        iconElement.className = 'fas fa-trash text-red-600 text-xl';
                        iconContainer.className = 'w-12 h-12 bg-red-100 rounded-full flex items-center justify-center mr-4 flex-shrink-0';
                        break;
                    case 'Scheduled':
                        iconElement.className = 'fas fa-calendar text-blue-600 text-xl';
                        iconContainer.className = 'w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mr-4 flex-shrink-0';
                        break;
                    default:
                        iconElement.className = 'fas fa-bell text-blue-500 text-xl';
                        iconContainer.className = 'w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mr-4 flex-shrink-0';
                }
                
                // Update additional details
                const detailsContainer = document.getElementById('modalDetails');
                detailsContainer.innerHTML = '';
                
                if (data.data) {
                    if (data.data.documents && Array.isArray(data.data.documents)) {
                        const documentsDiv = document.createElement('div');
                        documentsDiv.innerHTML = `
                            <div class="flex items-start">
                                <span class="text-sm text-gray-500 w-20 flex-shrink-0">Documents:</span>
                                <span class="text-sm font-medium text-gray-700">${data.data.documents.join(', ')}</span>
                            </div>
                        `;
                        detailsContainer.appendChild(documentsDiv);
                    }
                    
                    if (data.data.admin_name) {
                        const adminDiv = document.createElement('div');
                        adminDiv.innerHTML = `
                            <div class="flex items-start">
                                <span class="text-sm text-gray-500 w-20 flex-shrink-0">Processed by:</span>
                                <span class="text-sm font-medium text-gray-700">${data.data.admin_name}</span>
                            </div>
                        `;
                        detailsContainer.appendChild(adminDiv);
                    }
                    
                    if (data.data.request_id) {
                        const requestDiv = document.createElement('div');
                        requestDiv.innerHTML = `
                            <div class="flex items-start">
                                <span class="text-sm text-gray-500 w-20 flex-shrink-0">Request ID:</span>
                                <span class="text-sm font-medium text-gray-700">#${data.data.request_id}</span>
                            </div>
                        `;
                        detailsContainer.appendChild(requestDiv);
                    }
                }
                
                // Show modal
                modal.classList.remove('hidden');
                document.body.style.overflow = 'hidden';
            }
            
            function hideModal() {
                modal.classList.add('hidden');
                document.body.style.overflow = 'auto';
            }
            
            function markNotificationAsRead(notificationId) {
                // Send AJAX request to mark notification as read
                fetch(`/mark-notification-read/${notificationId}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Update the UI to show the notification as read
                        updateNotificationStatus(notificationId);
                    }
                })
                .catch(error => {
                    console.error('Error marking notification as read:', error);
                });
            }
            
            function updateNotificationStatus(notificationId) {
                // Find the notification row and update its status
                const notificationRow = document.querySelector(`[data-notification*='"id":${notificationId}']`);
                if (notificationRow) {
                    // Update the status badge in the row
                    const statusColumn = notificationRow.querySelector('.col-span-1');
                    if (statusColumn) {
                        statusColumn.innerHTML = `
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                <i class="fas fa-check mr-1"></i>
                                Read
                            </span>
                        `;
                    }
                    
                    // Update the notification data to reflect read status
                    const notificationData = JSON.parse(notificationRow.dataset.notification);
                    notificationData.status = 'Read';
                    notificationRow.dataset.notification = JSON.stringify(notificationData);
                    
                    // Change row background to indicate it's been read
                    notificationRow.classList.remove('hover:bg-blue-50');
                    notificationRow.classList.add('opacity-75');
                    
                    // Update the total notifications count in the header
                    updateNotificationCount();
                }
            }
            
            function updateNotificationCount() {
                // Count unread notifications
                const unreadNotifications = document.querySelectorAll('.notification-row').length - 
                    document.querySelectorAll('.notification-row [class*="bg-green-100"]').length;
                
                // Update the header count (assuming the header shows total notifications)
                const totalNotifications = document.querySelectorAll('.notification-row').length;
                const countElement = document.querySelector('.text-2xl.font-bold');
                if (countElement) {
                    countElement.textContent = totalNotifications;
                }
            }
        });
    </script>
</body>
</html>
