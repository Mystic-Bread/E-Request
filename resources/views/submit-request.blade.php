<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>E-Request - Submit Document Request</title>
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
        .right-sidebar {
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
                        <div class="w-20 h-20 mx-auto rounded-lg flex items-center justify-center relative overflow-hidden">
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
                        <a href="{{ route('request-history') }}" class="flex items-center px-4 py-3 text-gray-600 rounded-lg hover:bg-gray-100 transition-colors">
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
                    <!-- Submit Request Section -->
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                        <!-- Header -->
                        <div class="text-white px-6 py-4 rounded-t-lg" style="background-color: #023e8a;">
                            <h2 class="text-xl font-semibold">SUBMIT DOCUMENT REQUEST</h2>
                        </div>

                        <div class="p-6">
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

                            <!-- Request Summary -->
                            <div class="mb-6">
                                <h4 class="text-lg font-semibold text-gray-800 mb-4">Review Your Request</h4>
                                
                                @if(!empty($selectedDocuments))
                                    <!-- Display the documents you selected -->
                                    <div class="bg-green-50 border-2 border-green-300 rounded-lg p-4 mb-4">
                                        <div class="flex items-start">
                                            <i class="fas fa-file-alt text-green-600 mr-3 mt-1 text-xl"></i>
                                            <div class="flex-1">
                                                <h5 class="font-bold text-green-800 mb-2 text-lg">📋 Review Your Documents</h5>
                                                <div class="text-sm text-green-700">
                                                    <p class="font-semibold mb-3">Documents you requested:</p>
                                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                                        @foreach($selectedDocuments as $docKey => $quantity)
                                                            @if($quantity > 0 && isset($documents[$docKey]))
                                                                <div class="bg-white rounded-lg p-3 border border-green-200 shadow-sm">
                                                                    <div class="flex items-center justify-between">
                                                                        <div class="flex-1">
                                                                            <h6 class="font-semibold text-gray-800 text-sm">{{ $documents[$docKey]['name'] }}</h6>
                                                                            <p class="text-xs text-gray-600">Quantity: {{ $quantity }}</p>
                                                                            <p class="text-xs text-gray-600">Price: 
                                                                                @if(isset($documents[$docKey]['price_per_page']) && $documents[$docKey]['price_per_page'] > 0 && $documents[$docKey]['price'] == 0)
                                                                                    P {{ number_format($documents[$docKey]['price_per_page'], 2) }}/per page
                                                                                @elseif(isset($documents[$docKey]['price_per_page']) && $documents[$docKey]['price_per_page'] > 0 && $documents[$docKey]['price'] > 0)
                                                                                    P {{ number_format($documents[$docKey]['price'], 2) }} + P {{ number_format($documents[$docKey]['price_per_page'], 2) }}/per page
                                                                                @else
                                                                                    P {{ number_format($documents[$docKey]['price'], 2) }}
                                                                                @endif
                                                                            </p>
                                                                            @if(!($documents[$docKey]['requires_clearance'] ?? true))
                                                                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-gray-100 text-gray-800 mt-1">
                                                                                    <i class="fas fa-times-circle mr-1"></i>
                                                                                    No Clearance Required
                                                                                </span>
                                                                            @endif
                                                                        </div>
                                                                        <div class="ml-3">
                                                                            <a href="{{ route('documents.show', $docKey) }}" 
                                                                               target="_blank"
                                                                               class="inline-flex items-center bg-blue-600 text-white text-xs px-3 py-1.5 rounded-lg hover:bg-blue-700 transition-colors">
                                                                                <i class="fas fa-eye mr-1"></i>
                                                                                Preview
                                                                            </a>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            @endif
                                                        @endforeach
                                                    </div>
                                                    @php
                                                        $totalAmount = 0;
                                                        $hasPerPagePricing = false;
                                                        foreach($selectedDocuments as $docKey => $quantity) {
                                                            if($quantity > 0 && isset($documents[$docKey])) {
                                                                $totalAmount += $documents[$docKey]['price'] * $quantity;
                                                                if(isset($documents[$docKey]['price_per_page']) && $documents[$docKey]['price_per_page'] > 0) {
                                                                    $hasPerPagePricing = true;
                                                                }
                                                            }
                                                        }
                                                    @endphp
                                                    <div class="mt-4 pt-4 border-t border-green-300">
                                                        @if($hasPerPagePricing)
                                                            <div class="text-xs text-gray-600 mb-2">
                                                                <i class="fas fa-info-circle mr-1"></i>
                                                                Note: Final amount will be calculated by Cashier based on number of pages.
                                                            </div>
                                                        @endif
                                                        <div class="flex justify-between items-center">
                                                            <span class="font-bold text-gray-800">{{ $hasPerPagePricing ? 'Base Amount:' : 'Total Amount:' }}</span>
                                                            <span class="font-bold text-green-800 text-lg">P {{ number_format($totalAmount, 2) }}</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <div class="bg-yellow-50 border-2 border-yellow-300 rounded-lg p-4 mb-4">
                                        <div class="flex items-start">
                                            <i class="fas fa-exclamation-triangle text-yellow-600 mr-3 mt-1 text-xl"></i>
                                            <div class="flex-1">
                                                <h5 class="font-bold text-yellow-800 mb-2 text-lg">⚠️ No Documents Selected</h5>
                                                <p class="text-sm text-yellow-700">No documents were found in your request. Please go back and select at least one document.</p>
                                                <div class="mt-3">
                                                    <a href="{{ route('document-request') }}" class="bg-yellow-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-yellow-700 transition-colors">
                                                        <i class="fas fa-arrow-left mr-2"></i>Back to Document Request
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                <!-- Information Box -->
                                @php
                                    $requiresClearance = false;
                                    if (!empty($selectedDocuments)) {
                                        foreach($selectedDocuments as $docKey => $quantity) {
                                            if($quantity > 0 && isset($documents[$docKey])) {
                                                if($documents[$docKey]['requires_clearance'] ?? true) {
                                                    $requiresClearance = true;
                                                    break;
                                                }
                                            }
                                        }
                                    }
                                @endphp
                                
                                @if($requiresClearance)
                                    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-5 mb-4">
                                        <div class="flex items-start">
                                            <i class="fas fa-exclamation-triangle text-yellow-600 mr-4 mt-1 text-xl"></i>
                                            <div>
                                                <h5 class="font-bold text-yellow-800 mb-3 text-lg">Clearance Required:</h5>
                                                <ul class="text-base text-yellow-700 space-y-2">
                                                    <li>• Some of your selected documents require clearance</li>
                                                    <li>• You will need to upload your clearance document on the next step</li>
                                                    <li>• Your request will be reviewed by the departments before processing</li>
                                                    <li>• You will be notified via email once your request has been reviewed</li>
                                                    <li class="font-semibold">• Go to the Cashier's Office to pay for your requested documents</li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-5 mb-4">
                                        <div class="flex items-start">
                                            <i class="fas fa-info-circle text-blue-600 mr-4 mt-1 text-xl"></i>
                                            <div>
                                                <h5 class="font-bold text-blue-800 mb-3 text-lg">Important Information:</h5>
                                                <ul class="text-base text-blue-700 space-y-2">
                                                    <li>• These documents do not require clearance</li>
                                                    <li>• Your request will be sent directly to the registrar office</li>
                                                    <li>• You will be notified via email once your request has been reviewed</li>
                                                    <li>• Processing time may vary depending on the document type</li>
                                                    <li class="font-semibold">• Go to the Cashier's Office to pay for your requested documents</li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>

                            <!-- Action Buttons -->
                            <div class="flex justify-between pt-4">
                                <a href="{{ route('document-request') }}" class="bg-gray-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-gray-700 transition-colors">
                                    <i class="fas fa-arrow-left mr-2"></i>Back to Request
                                </a>
                                @if(!empty($selectedDocuments))
                                    <form method="POST" action="{{ route('submit-request.store') }}" class="inline">
                                        @csrf
                                        <button type="submit" class="bg-green-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-green-700 transition-colors">
                                            <i class="fas fa-paper-plane mr-2"></i>Request Now
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Sidebar -->
                <div class="hidden lg:block w-80 bg-white border-l border-gray-200 p-6 right-sidebar overflow-y-auto">
                    <!-- Steps Header -->
                    <div class="bg-blue-900 text-white p-4 rounded-lg mb-6 relative overflow-hidden">
                        <div class="absolute top-0 left-0 w-16 h-16 bg-blue-700 rounded-full -translate-x-4 -translate-y-4"></div>
                        <div class="relative z-10">
                            <div class="text-4xl font-bold mb-2">3</div>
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
                        
                        <div class="bg-green-100 p-4 rounded-lg border-2 border-green-300">
                            <div class="font-semibold text-green-800 mb-2">STEP #3 (CURRENT)</div>
                            <p class="text-sm text-green-700">Submit your Request and pay your payment to the Cashier and get your Official Receipt/Slip and give it to the Registrar</p>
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
    </script>
</body>
</html>

