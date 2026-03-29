<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Request History - Department Portal</title>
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
        <!-- Mobile Menu Button -->
        <button id="mobile-menu-button" class="md:hidden fixed top-4 left-4 z-50 bg-blue-600 text-white p-2 rounded-lg">
            <i class="fas fa-bars"></i>
        </button>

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
                        @if($departmentAccount->profile_picture)
                            <img src="{{ asset('storage/' . $departmentAccount->profile_picture) }}" alt="Profile Picture" class="w-full h-full object-cover">
                        @else
                            <i class="fas fa-building text-2xl text-gray-600"></i>
                        @endif
                    </div>
                    <!-- User Name -->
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
                            <i class="fas fa-cog mr-3"></i>
                            Account
                        </a>
                    </li>
                    
                    <!-- Spacing -->
                    <li class="py-1"></li>
                    
                    <!-- Logout Button -->
                    <li>
                        <form method="POST" action="{{ route('department.logout') }}" id="logout-form">
                            @csrf
                            <button type="submit" class="w-full flex items-center justify-center px-4 py-3 text-white rounded-lg transition-colors" style="background-color: #023e8a;">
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
                                <h1 class="text-3xl font-bold text-white">Request History</h1>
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
                <!-- Requests List -->
                <div class="bg-white rounded-xl shadow-lg border border-gray-100">
                    @if($requests->count() > 0)
                        <!-- Table Header -->
                        <div class="bg-gray-800 text-white px-6 py-4 rounded-t-xl">
                            <div class="grid grid-cols-12 gap-4 text-sm font-medium">
                                <div class="col-span-2">REQUEST #</div>
                                <div class="col-span-3">DOCUMENTS</div>
                                <div class="col-span-2">PURPOSE</div>
                                <div class="col-span-2">STATUS</div>
                                <div class="col-span-2">DATE</div>
                                <div class="col-span-1">ACTIONS</div>
                    </div>
                </div>

                <!-- Requests Table -->
                        <div class="divide-y divide-gray-200">
                            @foreach($requests as $index => $request)
                                @php
                                    // Get document names
                                                        $documentNames = [];
                                    if ($request->requested_documents && is_array($request->requested_documents)) {
                                                            $documents = \App\Models\Document::whereIn('key', array_keys($request->requested_documents))->get();
                                                            $documentNames = $documents->pluck('name')->toArray();
                                                        }
                                    $documentDisplay = !empty($documentNames) ? implode(', ', $documentNames) : 'Department Documents';
                                    
                                    // Determine status colors and icons
                                    $statusConfig = [
                                        'pending' => ['color' => 'text-yellow-600', 'bg' => 'bg-yellow-100', 'icon' => 'fas fa-clock'],
                                        'approved' => ['color' => 'text-green-600', 'bg' => 'bg-green-100', 'icon' => 'fas fa-check-circle'],
                                        'rejected' => ['color' => 'text-red-600', 'bg' => 'bg-red-100', 'icon' => 'fas fa-times-circle'],
                                        'cleared' => ['color' => 'text-blue-600', 'bg' => 'bg-blue-100', 'icon' => 'fas fa-check-double'],
                                        'draft' => ['color' => 'text-gray-600', 'bg' => 'bg-gray-100', 'icon' => 'fas fa-edit']
                                    ];
                                    $statusInfo = $statusConfig[$request->status] ?? $statusConfig['draft'];
                                    
                                    // Row background color
                                    $rowBgClass = $index % 2 === 0 ? 'bg-white' : 'bg-gray-50';
                                                @endphp
                                
                                <div class="grid grid-cols-12 gap-4 px-6 py-4 {{ $rowBgClass }} hover:bg-blue-50 transition-colors cursor-pointer request-row" 
                                     data-request='{{ json_encode([
                                        "id" => $request->id,
                                        "request_number" => $request->request_number ?? 'N/A',
                                        "documents" => $documentDisplay,
                                        "purpose" => $request->purpose ?? 'Department request',
                                        "status" => $request->status,
                                        "date" => $request->created_at->format('M d, Y g:i A'),
                                        "requested_documents" => $request->requested_documents,
                                        "message" => $request->notes
                                     ]) }}'>
                                    
                                    <!-- REQUEST # Column -->
                                    <div class="col-span-2">
                                        <span class="text-sm font-medium text-gray-900">{{ $request->request_number ?? 'N/A' }}</span>
                                    </div>
                                    
                                    <!-- DOCUMENTS Column -->
                                    <div class="col-span-3">
                                        <span class="text-sm text-gray-600">{{ $documentDisplay }}</span>
                                    </div>
                                    
                                    <!-- PURPOSE Column -->
                                    <div class="col-span-2">
                                        <span class="text-sm text-gray-600">{{ $request->purpose ?? 'Department request' }}</span>
                                    </div>
                                    
                                    <!-- STATUS Column -->
                                    <div class="col-span-2">
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium {{ $statusInfo['bg'] }} {{ $statusInfo['color'] }}">
                                            <i class="{{ $statusInfo['icon'] }} mr-1"></i>
                                                    {{ ucfirst($request->status) }}
                                                </span>
                                    </div>
                                    
                                    <!-- DATE Column -->
                                    <div class="col-span-2">
                                        <span class="text-sm text-gray-500">{{ $request->created_at->format('M d, Y H:i') }}</span>
                                    </div>
                                    
                                    <!-- ACTIONS Column -->
                                    <div class="col-span-1">
                                        <button onclick="viewRequestDetails({{ $request->id }})" class="text-blue-600 hover:text-blue-900 p-1 rounded-lg hover:bg-blue-50 transition-colors" title="View Details">
                                                        <i class="fas fa-eye text-lg"></i>
                                                    </button>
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
                            <h3 class="text-lg font-medium text-gray-900 mb-2">No Requests Found</h3>
                            <p class="text-gray-500 mb-6">You haven't made any document requests yet.</p>
                            <a href="{{ route('department.request-document') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                                <i class="fas fa-plus mr-2"></i>
                                Make Your First Request
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Request Details Modal -->
    <div id="requestDetailsModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4" style="display: none;">
        <div class="bg-white rounded-lg shadow-xl max-w-md w-full mx-4">
            <!-- Modal Header -->
            <div class="flex items-center justify-between p-6 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Request Details</h3>
                <button id="closeRequestModal" class="text-gray-400 hover:text-gray-600 transition-colors">
                        <i class="fas fa-times text-xl"></i>
                    </button>
            </div>
            
            <!-- Modal Content -->
            <div class="p-6">
                <!-- Request Icon and Title -->
                <div class="flex items-start mb-4">
                    <div id="requestModalIcon" class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mr-4 flex-shrink-0">
                        <i id="requestModalIconClass" class="fas fa-file-alt text-blue-500 text-xl"></i>
                    </div>
                    <div class="flex-1">
                        <h4 id="requestModalTitle" class="text-lg font-semibold text-gray-900 mb-1">Request Title</h4>
                        <p id="requestModalDate" class="text-sm text-gray-500">Date and time</p>
                    </div>
                </div>
                
                <!-- Request Details -->
                <div class="bg-gray-50 rounded-lg p-4 mb-4">
                    <h5 class="font-medium text-gray-900 mb-2">Request Information</h5>
                    <div id="requestModalContent" class="text-gray-700 leading-relaxed">
                        <!-- Content will be populated by JavaScript -->
                    </div>
                </div>
                
                <!-- Additional Details -->
                <div id="requestModalDetails" class="space-y-3 mb-4">
                    <!-- Details will be populated by JavaScript -->
                </div>
                
                <!-- Status -->
                <div class="flex items-center justify-between">
                    <div>
                        <span class="text-sm text-gray-500">Status: </span>
                        <span id="requestModalStatus" class="text-sm font-medium text-gray-900">Pending</span>
                    </div>
                </div>
            </div>
            
            <!-- Modal Footer -->
            <div class="flex justify-end p-6 border-t border-gray-200">
                <button id="closeRequestModalBtn" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                    Close
                </button>
            </div>
        </div>
    </div>

    <!-- Cancel Request Modal -->
    <div id="cancelRequestModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="bg-white rounded-lg shadow-xl max-w-md w-full">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-800">Cancel Request</h3>
                </div>
                <div class="p-6">
                    <p class="text-gray-600 mb-4">Are you sure you want to cancel this request? This action cannot be undone.</p>
                    <div class="flex justify-end space-x-3">
                        <button onclick="closeCancelRequestModal()" class="px-4 py-2 text-gray-600 bg-gray-200 rounded-lg hover:bg-gray-300 transition-colors">
                            Keep Request
                        </button>
                        <button onclick="confirmCancelRequest()" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors">
                            <i class="fas fa-times mr-2"></i>Cancel Request
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            console.log('DOM loaded, initializing request history page...');
            
        const mobileMenuButton = document.getElementById('mobile-menu-button');
        const sidebar = document.getElementById('sidebar');
        const mobileOverlay = document.getElementById('mobile-overlay');
            const modal = document.getElementById('requestDetailsModal');
            const closeModal = document.getElementById('closeRequestModal');
            const closeModalBtn = document.getElementById('closeRequestModalBtn');
            const requestRows = document.querySelectorAll('.request-row');
            
            console.log('Found elements:', {
                modal: modal,
                closeModal: closeModal,
                closeModalBtn: closeModalBtn,
                requestRows: requestRows.length
            });
            
            // Mobile menu toggle functionality
            if (mobileMenuButton && sidebar) {
                mobileMenuButton.addEventListener('click', function() {
                    sidebar.classList.toggle('hidden');
                });
            }

            // Request row click handlers
            requestRows.forEach(row => {
                row.addEventListener('click', function(e) {
                    console.log('Row clicked!', e.target);
                    
                    // Don't trigger if clicking on the action button
                    if (e.target.closest('button')) {
                        console.log('Clicked on button, ignoring row click');
                        return;
                    }
                    
                    try {
                        const requestData = JSON.parse(this.dataset.request);
                        console.log('Request data:', requestData);
                        showRequestModal(requestData);
                    } catch (error) {
                        console.error('Error parsing request data:', error);
                    }
                });
            });
            
            // Modal close handlers
            if (closeModal) closeModal.addEventListener('click', hideModal);
            if (closeModalBtn) closeModalBtn.addEventListener('click', hideModal);
            
            // Close modal when clicking outside
            modal.addEventListener('click', function(e) {
                if (e.target === modal) {
                    hideModal();
                }
            });
            
            // Close modal with Escape key
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && modal.style.display !== 'none') {
                    hideModal();
            }
        });

        let currentRequestId = null;

        function viewRequestDetails(requestId) {
            currentRequestId = requestId;
            
            // Show loading state
                document.getElementById('requestModalContent').innerHTML = `
                <div class="text-center py-8">
                    <i class="fas fa-spinner fa-spin text-2xl text-gray-400 mb-4"></i>
                    <p class="text-gray-600">Loading request details...</p>
                </div>
            `;
            
                modal.style.display = 'flex';
                document.body.style.overflow = 'hidden';
            
            // Fetch request details
            fetch(`/department/request-history/${requestId}/details`)
                .then(response => response.json())
                .then(data => {
                        document.getElementById('requestModalContent').innerHTML = data.html;
                })
                .catch(error => {
                    console.error('Error loading request details:', error);
                        document.getElementById('requestModalContent').innerHTML = `
                        <div class="text-center py-8">
                            <i class="fas fa-exclamation-triangle text-2xl text-red-400 mb-4"></i>
                            <p class="text-red-600">Error loading request details. Please try again.</p>
                        </div>
                    `;
                });
        }

            function showRequestModal(data) {
                console.log('showRequestModal called with data:', data);
                
                // Update modal content
                document.getElementById('requestModalTitle').textContent = `Request ${data.request_number}`;
                document.getElementById('requestModalDate').textContent = data.date;
                document.getElementById('requestModalStatus').textContent = data.status;
                
                // Update icon based on status
                const iconElement = document.getElementById('requestModalIconClass');
                const iconContainer = document.getElementById('requestModalIcon');
                
                // Reset icon classes
                iconElement.className = 'fas fa-file-alt text-xl';
                iconContainer.className = 'w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mr-4 flex-shrink-0';
                
                // Set appropriate icon and color based on status
                switch(data.status) {
                    case 'approved':
                        iconElement.className = 'fas fa-check-circle text-green-500 text-xl';
                        iconContainer.className = 'w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mr-4 flex-shrink-0';
                        break;
                    case 'rejected':
                        iconElement.className = 'fas fa-times-circle text-red-500 text-xl';
                        iconContainer.className = 'w-12 h-12 bg-red-100 rounded-full flex items-center justify-center mr-4 flex-shrink-0';
                        break;
                    case 'cleared':
                        iconElement.className = 'fas fa-check-double text-blue-600 text-xl';
                        iconContainer.className = 'w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mr-4 flex-shrink-0';
                        break;
                    case 'pending':
                        iconElement.className = 'fas fa-clock text-yellow-500 text-xl';
                        iconContainer.className = 'w-12 h-12 bg-yellow-100 rounded-full flex items-center justify-center mr-4 flex-shrink-0';
                        break;
                    default:
                        iconElement.className = 'fas fa-file-alt text-blue-500 text-xl';
                        iconContainer.className = 'w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mr-4 flex-shrink-0';
                }
                
                // Update request details
                let messageHtml = '';
                if (data.message) {
                    messageHtml = `<p class="mt-3 pt-3 border-t border-gray-200"><strong class="text-blue-800">Message:</strong> <span class="text-blue-800">${data.message}</span></p>`;
                }
                
                document.getElementById('requestModalContent').innerHTML = `
                    <div class="space-y-2">
                        <p><strong>Documents:</strong> ${data.documents}</p>
                        <p><strong>Purpose:</strong> ${data.purpose}</p>
                        <p><strong>Request Number:</strong> ${data.request_number}</p>
                        ${messageHtml}
                    </div>
                `;
                
                // Show modal
                console.log('About to show modal, current display:', modal.style.display);
                modal.style.display = 'flex';
                document.body.style.overflow = 'hidden';
                console.log('Modal shown, new display:', modal.style.display);
            }

            function hideModal() {
                modal.style.display = 'none';
                document.body.style.overflow = 'auto';
            }

            function cancelRequest(requestId) {
                currentRequestId = requestId;
                document.getElementById('cancelRequestModal').classList.remove('hidden');
            }

            function closeCancelRequestModal() {
                document.getElementById('cancelRequestModal').classList.add('hidden');
            }

            function confirmCancelRequest() {
                if (!currentRequestId) return;
                
                // Show loading state
                const confirmButton = document.querySelector('#cancelRequestModal button:last-child');
                const originalText = confirmButton.innerHTML;
                confirmButton.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Cancelling...';
                confirmButton.disabled = true;
                
                // Send delete request
                fetch(`/department/request-history/${currentRequestId}/cancel`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Request cancelled successfully!');
                        location.reload();
                    } else {
                        alert('Error cancelling request: ' + (data.message || 'Unknown error'));
                    }
                })
                .catch(error => {
                    console.error('Error cancelling request:', error);
                    alert('Error cancelling request. Please try again.');
                })
                .finally(() => {
                    confirmButton.innerHTML = originalText;
                    confirmButton.disabled = false;
                    document.getElementById('cancelRequestModal').classList.add('hidden');
                });
            }

            // Make functions globally available
            window.viewRequestDetails = viewRequestDetails;
            window.cancelRequest = cancelRequest;
            window.closeCancelRequestModal = closeCancelRequestModal;
            window.confirmCancelRequest = confirmCancelRequest;

            // Close modals when clicking outside
            document.getElementById('requestDetailsModal').addEventListener('click', function(e) {
                if (e.target === this) {
                    hideModal();
                }
            });

            document.getElementById('cancelRequestModal').addEventListener('click', function(e) {
                if (e.target === this) {
                    closeCancelRequestModal();
                }
            });
        });
    </script>
</body>
</html>
