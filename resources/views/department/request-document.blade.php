<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Department Document Request - USTP</title>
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
        .main-content {
            min-height: 100vh;
            background: transparent !important;
        }
        .quantity-input {
            width: 60px;
            text-align: center;
        }
        .quantity-btn {
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
    </style>
</head>
<body class="min-h-screen" style="background: transparent;">
    @php
        $isCashier = in_array($department->code ?? '', ['CASHIER', 'CASH']) || str_contains(strtolower($department->name ?? ''), 'cashier');
    @endphp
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
        <div class="flex-1 flex flex-col overflow-hidden md:ml-0">
            <!-- Header -->
            <div class="bg-white shadow-sm border-b border-gray-200 px-6 py-4">
                <h1 class="text-sm text-gray-600">Department Document Request System - USTP Balubal</h1>
            </div>

            <!-- Main Content -->
            <div class="flex-1 p-8 overflow-y-auto main-content">
                <!-- Document Request Form -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                    <!-- Form Header -->
                    <div class="text-white px-6 py-4 rounded-t-lg" style="background-color: #023e8a;">
                        <h2 class="text-xl font-semibold">DEPARTMENT DOCUMENT REQUEST</h2>
                        <p class="text-sm opacity-90 mt-1">Request documents for your department</p>
                    </div>

                    <form method="POST" action="{{ route('department.request-document.store') }}" class="p-6">
                        @csrf
                        
                        <!-- Department Information Section -->
                        <div class="mb-8">
                            <h3 class="text-lg font-semibold text-gray-800 mb-4">DEPARTMENT INFORMATION</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label for="department_name" class="block text-sm font-medium text-gray-700 mb-2">Department Name *</label>
                                    <input type="text" id="department_name" name="department_name" value="{{ $department->name }}" required readonly
                                           class="w-full px-3 py-2 border border-gray-300 rounded-md bg-gray-100 cursor-not-allowed">
                                </div>
                                <div>
                                    <label for="department_code" class="block text-sm font-medium text-gray-700 mb-2">Department Code *</label>
                                    <input type="text" id="department_code" name="department_code" value="{{ $department->code }}" required readonly
                                           class="w-full px-3 py-2 border border-gray-300 rounded-md bg-gray-100 cursor-not-allowed">
                                </div>
                                <div>
                                    <label for="requested_by" class="block text-sm font-medium text-gray-700 mb-2">Requested By *</label>
                                    <input type="text" id="requested_by" name="requested_by" value="{{ $departmentAccount->name }}" required readonly
                                           class="w-full px-3 py-2 border border-gray-300 rounded-md bg-gray-100 cursor-not-allowed">
                                </div>
                                <div>
                                    <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email *</label>
                                    <input type="email" id="email" name="email" value="{{ $departmentAccount->email }}" required readonly
                                           class="w-full px-3 py-2 border border-gray-300 rounded-md bg-gray-100 cursor-not-allowed">
                                </div>
                            </div>
                        </div>

                        <!-- Documents Available Section -->
                        <div class="mb-8">
                            <h3 class="text-lg font-semibold text-gray-800 mb-4">DEPARTMENT DOCUMENTS AVAILABLE</h3>
                            @if($documents->count() > 0)
                                <div class="overflow-x-auto">
                                    <table class="w-full border-collapse border border-gray-300">
                                        <thead>
                                            <tr class="bg-gray-50">
                                                <th class="border border-gray-300 px-4 py-2 text-left font-semibold text-gray-700">DOCUMENTS AVAILABLE</th>
                                                <th class="border border-gray-300 px-4 py-2 text-left font-semibold text-gray-700">PRICE</th>
                                                <th class="border border-gray-300 px-4 py-2 text-left font-semibold text-gray-700">QUANTITY</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($documents as $key => $document)
                                                <tr class="hover:bg-gray-50">
                                                    <td class="border border-gray-300 px-4 py-2">
                                                        <div class="flex items-center">
                                                            <div class="w-8 h-8 {{ $document->color }} rounded-lg flex items-center justify-center mr-3 flex-shrink-0">
                                                                <i class="{{ $document->icon }} text-white text-sm"></i>
                                                            </div>
                                                            <div class="min-w-0 flex-1">
                                                                <div class="text-sm font-medium text-gray-900">{{ $document->name }}</div>
                                                                <div class="text-xs text-gray-500 truncate">{{ Str::limit($document->description, 50) }}</div>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="border border-gray-300 px-4 py-2 text-sm text-gray-700 font-medium">
                                                        @if($document->price_per_page && $document->price == 0)
                                                            ₱{{ number_format($document->price_per_page, 2) }}/page
                                                        @elseif($document->price_per_page && $document->price > 0)
                                                            ₱{{ number_format($document->price, 2) }} + ₱{{ number_format($document->price_per_page, 2) }}/page
                                                        @else
                                                            ₱{{ number_format($document->price, 2) }}
                                                        @endif
                                                    </td>
                                                    <td class="border border-gray-300 px-4 py-2">
                                                        <div class="flex items-center space-x-2">
                                                            <button type="button" class="quantity-btn bg-gray-200 hover:bg-gray-300 rounded quantity-decrease" data-key="{{ $document->id }}">-</button>
                                                            <input type="number" name="documents[{{ $document->id }}]" value="0" min="0" 
                                                                   class="quantity-input border border-gray-300 rounded text-center quantity-input-field" data-key="{{ $document->id }}" disabled>
                                                            <button type="button" class="quantity-btn bg-gray-200 hover:bg-gray-300 rounded quantity-increase" data-key="{{ $document->id }}">+</button>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="text-center py-8 text-gray-500">
                                    <i class="fas fa-file-alt text-4xl mb-4"></i>
                                    <h3 class="text-lg font-medium mb-2">No Department Documents Available</h3>
                                    <p>Contact the administrator to add department documents.</p>
                                </div>
                            @endif
                        </div>

                        <!-- Submit Button -->
                        <div class="flex justify-end">
                            <button type="button" id="send-to-registrar" class="bg-green-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-green-700 transition-colors">
                                <i class="fas fa-paper-plane mr-2"></i>SEND TO REGISTRAR
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Send to Registrar Modal -->
    <div id="send-modal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="bg-white rounded-lg shadow-xl max-w-md w-full">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-800">Send Request to Registrar</h3>
                </div>
                <div class="p-6">
                    <form id="send-form">
                        @csrf
                        <div class="mb-4">
                            <label for="message" class="block text-sm font-medium text-gray-700 mb-2">Message (Optional)</label>
                            <textarea id="message" name="message" rows="4" 
                                      placeholder="Add a message for the registrar (optional)..."
                                      class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"></textarea>
                        </div>
                        <div class="flex justify-end space-x-3">
                            <button type="button" id="cancel-send" class="px-4 py-2 text-gray-600 bg-gray-200 rounded-lg hover:bg-gray-300 transition-colors">
                                Cancel
                            </button>
                            <button type="submit" id="confirm-send" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors">
                                <i class="fas fa-paper-plane mr-2"></i>Send Request
                            </button>
                        </div>
                    </form>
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

        // Document selection and quantity functionality
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Department document request functionality loaded');
            
            // Document selection and quantity functionality
            const quantityInputs = document.querySelectorAll('.quantity-input-field');
            const decreaseButtons = document.querySelectorAll('.quantity-decrease');
            const increaseButtons = document.querySelectorAll('.quantity-increase');

            // Handle quantity changes
            decreaseButtons.forEach((button, index) => {
                button.addEventListener('click', function() {
                    console.log('Decrease button clicked for index:', index);
                    const key = this.dataset.key;
                    const quantityInput = document.querySelector(`.quantity-input-field[data-key="${key}"]`);
                    
                    if (quantityInput) {
                        if (quantityInput.value > 0) {
                            quantityInput.value = parseInt(quantityInput.value) - 1;
                            
                            if (quantityInput.value == 0) {
                                quantityInput.disabled = true;
                            }
                        }
                    } else {
                        console.error('Quantity input not found for key:', key);
                    }
                });
            });

            increaseButtons.forEach((button, index) => {
                button.addEventListener('click', function() {
                    console.log('Increase button clicked for index:', index);
                    const key = this.dataset.key;
                    const quantityInput = document.querySelector(`.quantity-input-field[data-key="${key}"]`);
                    
                    if (quantityInput) {
                        quantityInput.value = parseInt(quantityInput.value) + 1;
                        quantityInput.disabled = false;
                    } else {
                        console.error('Quantity input not found for key:', key);
                    }
                });
            });

            // Handle direct input changes
            quantityInputs.forEach(input => {
                input.addEventListener('change', function() {
                    if (this.value > 0) {
                        this.disabled = false;
                    } else {
                        this.disabled = true;
                    }
                });
            });

            // Send to Registrar Modal functionality
            const sendButton = document.getElementById('send-to-registrar');
            const sendModal = document.getElementById('send-modal');
            const cancelButton = document.getElementById('cancel-send');
            const confirmButton = document.getElementById('confirm-send');
            const sendForm = document.getElementById('send-form');

            sendButton.addEventListener('click', function(e) {
                e.preventDefault();
                
                // Check if any documents are selected
                let hasSelectedDocuments = false;
                let selectedDocs = [];
                document.querySelectorAll('.quantity-input-field').forEach(input => {
                    if (parseInt(input.value) > 0) {
                        hasSelectedDocuments = true;
                        selectedDocs.push({
                            id: input.dataset.key,
                            quantity: parseInt(input.value)
                        });
                    }
                });
                
                console.log('Selected documents:', selectedDocs);
                
                if (!hasSelectedDocuments) {
                    alert('Please select at least one document before sending to registrar.');
                    return;
                }
                
                // Show modal
                sendModal.classList.remove('hidden');
            });

            cancelButton.addEventListener('click', function() {
                sendModal.classList.add('hidden');
            });

            // Close modal when clicking outside
            sendModal.addEventListener('click', function(e) {
                if (e.target === sendModal) {
                    sendModal.classList.add('hidden');
                }
            });

            sendForm.addEventListener('submit', function(e) {
                e.preventDefault();
                
                // Get form data
                const formData = new FormData(document.querySelector('form[action="{{ route("department.request-document.store") }}"]'));
                const message = document.getElementById('message').value;
                
                // Add message to form data
                formData.append('message', message);
                
                // Show loading state
                confirmButton.disabled = true;
                confirmButton.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Sending...';
                
                // Submit the request
                fetch('{{ route("department.request-document.store") }}', {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                })
                .then(response => {
                    if (response.ok) {
                        return response.json();
                    } else {
                        return response.json().then(errorData => {
                            throw new Error(errorData.message || 'Request failed: ' + response.status);
                        });
                    }
                })
                .then(data => {
                    console.log('Request sent successfully:', data);
                    alert(data.message || 'Request sent to registrar successfully!');
                    window.location.href = data.redirect_url || '{{ route("department.dashboard") }}';
                })
                .catch(error => {
                    console.error('Error sending request:', error);
                    alert(error.message || 'Error sending request. Please try again.');
                })
                .finally(() => {
                    // Reset button state
                    confirmButton.disabled = false;
                    confirmButton.innerHTML = '<i class="fas fa-paper-plane mr-2"></i>Send Request';
                    sendModal.classList.add('hidden');
                });
            });
        });
    </script>
</body>
</html>
