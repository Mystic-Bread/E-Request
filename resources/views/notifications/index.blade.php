<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>E-Request - Notifications</title>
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
        .payment-required-highlight {
            color: #023e8a;
            font-weight: 600;
        }
        .cashier-highlight {
            color: #ffbe0b;
            font-weight: 600;
        }
        .pickup-reminder-highlight {
            color: #b8860b;
            font-weight: 600;
            background-color: #fef9e7;
            padding: 10px 15px;
            border-left: 4px solid #d4af37;
            border-radius: 4px;
            display: block;
            margin-top: 15px;
        }
        .or-number-highlight {
            color: #023e8a;
            font-weight: 700;
            font-size: 1.25rem;
            background-color: #e8f4fd;
            padding: 10px 15px;
            border-left: 4px solid #023e8a;
            border-radius: 4px;
            display: block;
            margin-top: 15px;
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
                        <a href="#" class="sidebar-active flex items-center px-4 py-3 text-gray-800 rounded-lg hover:bg-gray-100 transition-colors">
                            <i class="fas fa-bell mr-3"></i>
                            Notifications
                            @if($notifications->where('is_read', false)->count() > 0)
                                <span class="ml-auto bg-red-500 text-white text-xs px-2 py-1 rounded-full">
                                    {{ $notifications->where('is_read', false)->count() }}
                                </span>
                            @endif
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
                <div class="flex items-center justify-between">
                    <h1 class="text-sm text-gray-600">E-Request: A Cloud-Based Documents Request System for Academic Certificates and Records for USTP Balubal</h1>
                    <div class="flex items-center space-x-4">
                        <button onclick="markAllAsRead()" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                            <i class="fas fa-check-double mr-2"></i>Mark All as Read
                        </button>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="flex-1 p-8 overflow-y-auto main-content">
                <!-- Page Header -->
                <div class="mb-8">
                    <h2 class="text-3xl font-bold text-gray-900 mb-2">NOTIFICATIONS</h2>
                    <p class="text-gray-600">Stay updated with your document request status.</p>
                </div>

                <!-- Filter Dropdown -->
                <div class="mb-8">
                    <div class="relative max-w-xs">
                        <select id="filter-dropdown" class="w-full text-white px-4 py-3 rounded-lg appearance-none cursor-pointer focus:outline-none focus:ring-2 focus:ring-blue-500" style="background-color: #023e8a;" onchange="filterNotifications()">
                            <option value="all">All Notifications</option>
                            <option value="unread">Unread</option>
                            <option value="read">Read</option>
                            <option value="request_approved">Request Approved</option>
                            <option value="request_rejected">Request Rejected</option>
                            <option value="pickup_scheduled">Pickup Scheduled</option>
                            <option value="payment_cleared">Payment Cleared</option>
                        </select>
                        <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                            <i class="fas fa-chevron-down text-white"></i>
                        </div>
                    </div>
                </div>

                <!-- Notifications Table -->
                <div id="notifications-container" class="bg-white rounded-lg shadow-md border border-gray-200 overflow-hidden">
                    @if($notifications->count() > 0)
                        <!-- Table Header -->
                        <div class="bg-blue-900 text-white px-6 py-4">
                            <h3 class="text-lg font-semibold">All Notifications</h3>
                        </div>
                        
                        <!-- Table -->
                        <div class="overflow-x-auto">
                            <table class="w-full">
                                <thead class="bg-blue-900 text-white">
                                    <tr>
                                        <th class="px-4 py-3 text-left text-sm font-semibold">TYPE</th>
                                        <th class="px-4 py-3 text-left text-sm font-semibold">TITLE</th>
                                        <th class="px-4 py-3 text-left text-sm font-semibold">MESSAGE</th>
                                        <th class="px-4 py-3 text-left text-sm font-semibold">DATE</th>
                                        <th class="px-4 py-3 text-left text-sm font-semibold">STATUS</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($notifications as $index => $notification)
                                        <tr class="notification-item cursor-pointer hover:bg-gray-50 transition-colors {{ $index % 2 === 0 ? 'bg-gray-50' : 'bg-white' }}" 
                                            data-type="{{ $notification->type }}" 
                                            data-read="{{ $notification->is_read ? 'read' : 'unread' }}"
                                            onclick="viewNotificationDetails({{ $notification->id }})">
                                            <td class="px-4 py-3 text-sm">
                                                <div class="flex items-center">
                                                    @if($notification->type === 'request_approved')
                                                        <div class="w-6 h-6 bg-green-100 rounded-full flex items-center justify-center mr-2">
                                                            <i class="fas fa-check text-green-600 text-xs"></i>
                                                        </div>
                                                        <span class="text-green-600 font-medium">Approved</span>
                                                    @elseif($notification->type === 'request_rejected')
                                                        <div class="w-6 h-6 bg-red-100 rounded-full flex items-center justify-center mr-2">
                                                            <i class="fas fa-times text-red-600 text-xs"></i>
                                                        </div>
                                                        <span class="text-red-600 font-medium">Rejected</span>
                                                    @elseif($notification->type === 'pickup_scheduled')
                                                        <div class="w-6 h-6 bg-blue-100 rounded-full flex items-center justify-center mr-2">
                                                            <i class="fas fa-calendar-check text-blue-600 text-xs"></i>
                                                        </div>
                                                        <span class="text-blue-600 font-medium">Pickup</span>
                                                    @elseif($notification->type === 'payment_cleared')
                                                        <div class="w-6 h-6 bg-green-100 rounded-full flex items-center justify-center mr-2">
                                                            <i class="fas fa-check-circle text-green-600 text-xs"></i>
                                                        </div>
                                                        <span class="text-green-600 font-medium">Cleared</span>
                                                    @else
                                                        <div class="w-6 h-6 bg-blue-100 rounded-full flex items-center justify-center mr-2">
                                                            <i class="fas fa-bell text-blue-600 text-xs"></i>
                                                        </div>
                                                        <span class="text-blue-600 font-medium">General</span>
                                                    @endif
                                                </div>
                                            </td>
                                            <td class="px-4 py-3 text-sm text-gray-800 font-medium">{{ $notification->title }}</td>
                                            <td class="px-4 py-3 text-sm text-gray-600 max-w-xs truncate">{{ $notification->message }}</td>
                                            <td class="px-4 py-3 text-sm text-gray-800">{{ $notification->created_at->format('M d, Y H:i') }}</td>
                                            <td class="px-4 py-3 text-sm">
                                                @if($notification->is_read)
                                                    <span class="px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                        <i class="fas fa-check mr-1"></i>Read
                                                    </span>
                                                @else
                                                    <span class="px-2 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                                        <i class="fas fa-clock mr-1"></i>Unread
                                                    </span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="p-8 text-center">
                            <i class="fas fa-bell-slash text-4xl text-gray-400 mb-4"></i>
                            <h3 class="text-lg font-semibold text-gray-600 mb-2">No Notifications Found</h3>
                            <p class="text-gray-500">You don't have any notifications yet.</p>
                        </div>
                    @endif
                </div>

                <!-- Pagination -->
                @if($notifications->hasPages())
                    <div class="mt-8">
                        {{ $notifications->links() }}
                    </div>
                @endif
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

        // Notification functions
        function markAsRead(notificationId, reload = true) {
            fetch(`/notifications/${notificationId}/mark-read`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success && reload) {
                    location.reload();
                }
            })
            .catch(error => {
                console.error('Error:', error);
            });
        }

        function markAllAsRead() {
            if (confirm('Are you sure you want to mark all notifications as read?')) {
                fetch('/notifications/mark-all-read', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                });
            }
        }

        // Filter notifications function
        function filterNotifications() {
            const filterValue = document.getElementById('filter-dropdown').value;
            const notificationItems = document.querySelectorAll('.notification-item');
            
            notificationItems.forEach(item => {
                const type = item.getAttribute('data-type');
                const readStatus = item.getAttribute('data-read');
                
                let shouldShow = false;
                
                if (filterValue === 'all') {
                    shouldShow = true;
                } else if (filterValue === 'unread') {
                    shouldShow = readStatus === 'unread';
                } else if (filterValue === 'read') {
                    shouldShow = readStatus === 'read';
                } else {
                    shouldShow = type === filterValue;
                }
                
                if (shouldShow) {
                    item.style.display = 'table-row';
                } else {
                    item.style.display = 'none';
                }
            });
        }

        // View notification details function
        function viewNotificationDetails(notificationId) {
            // Get notification data from the table row first
            const row = document.querySelector(`[onclick="viewNotificationDetails(${notificationId})"]`);
            if (!row) return;
            
            const type = row.getAttribute('data-type');
            const title = row.cells[1].textContent;
            const message = row.cells[2].textContent;
            const date = row.cells[3].textContent;
            const status = row.cells[4].textContent;
            
            // Fetch full notification data from server to get the data field
            fetch(`/notifications/${notificationId}/details`, {
                method: 'GET',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(notificationData => {
                // Prepare formatted message (highlight payment and cashier lines)
                const cashierText = 'Pay your request fee to the USTP Balubal Cashier.';
                const paymentRequiredPrefix = 'Payment required:';
                let mainMessage = message;
                let paymentHtml = '';
                let cashierHtml = '';
                let pickupReminderHtml = '';

                if (message.includes(cashierText)) {
                    const cashierSplit = message.split(cashierText);
                    mainMessage = cashierSplit[0].trim();
                    cashierHtml = `<br><br><span class="cashier-highlight">${cashierText}</span>`;
                }

                if (mainMessage.includes(paymentRequiredPrefix)) {
                    const paymentSplit = mainMessage.split(paymentRequiredPrefix);
                    mainMessage = paymentSplit[0].trim();
                    paymentHtml = `<br><br><span class="payment-required-highlight">${paymentRequiredPrefix}${paymentSplit[1].trim()}</span>`;
                }

                // Check for OR number in notification data
                let orNumberHtml = '';
                if (notificationData.data && notificationData.data.or_number) {
                    orNumberHtml = `<span class="or-number-highlight">🧾 Official Receipt (OR) Number: ${notificationData.data.or_number}</span>`;
                }

                // Check for pickup reminder in notification data
                if (notificationData.data && notificationData.data.pickup_reminder) {
                    pickupReminderHtml = `<span class="pickup-reminder-highlight">📋 ${notificationData.data.pickup_reminder}</span>`;
                }
                
                // Create modal content
                let modalContent = `
                    <div class="space-y-4">
                        <div class="flex items-center space-x-3">
                            <div class="w-12 h-12 rounded-full flex items-center justify-center
                                ${type === 'request_approved' ? 'bg-green-100' : 
                                  type === 'request_rejected' ? 'bg-red-100' : 
                                  type === 'pickup_scheduled' ? 'bg-blue-100' : 
                                  type === 'payment_cleared' ? 'bg-green-100' : 'bg-blue-100'}">
                                <i class="fas ${type === 'request_approved' ? 'fa-check text-green-600' : 
                                              type === 'request_rejected' ? 'fa-times text-red-600' : 
                                              type === 'pickup_scheduled' ? 'fa-calendar-check text-blue-600' : 
                                              type === 'payment_cleared' ? 'fa-check-circle text-green-600' : 'fa-bell text-blue-600'} text-xl"></i>
                            </div>
                            <div>
                                <h3 class="text-xl font-semibold text-gray-900">${title}</h3>
                                <p class="text-sm text-gray-500">${date}</p>
                            </div>
                        </div>
                        
                        <div class="bg-gray-50 rounded-lg p-4">
                            <h4 class="text-lg font-semibold text-gray-800 mb-2">Message</h4>
                            <p class="text-gray-800 text-base md:text-lg leading-relaxed font-medium">${mainMessage}${paymentHtml}${cashierHtml}</p>
                            ${orNumberHtml}
                            ${pickupReminderHtml}
                        </div>
                        
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-600">Status: ${status}</span>
                            <button onclick="closeNotificationModal()" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                                Close
                            </button>
                        </div>
                    </div>
                `;
                
                // Show modal
                showNotificationModal(modalContent);
            })
            .catch(error => {
                console.error('Error fetching notification details:', error);
                // Fallback to basic modal without pickup reminder
                let modalContent = `
                    <div class="space-y-4">
                        <div class="flex items-center space-x-3">
                            <div class="w-12 h-12 rounded-full flex items-center justify-center bg-blue-100">
                                <i class="fas fa-bell text-blue-600 text-xl"></i>
                            </div>
                            <div>
                                <h3 class="text-xl font-semibold text-gray-900">${title}</h3>
                                <p class="text-sm text-gray-500">${date}</p>
                            </div>
                        </div>
                        
                        <div class="bg-gray-50 rounded-lg p-4">
                            <h4 class="text-lg font-semibold text-gray-800 mb-2">Message</h4>
                            <p class="text-gray-800 text-base md:text-lg leading-relaxed font-medium">${message}</p>
                        </div>
                        
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-600">Status: ${status}</span>
                            <button onclick="closeNotificationModal()" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                                Close
                            </button>
                        </div>
                    </div>
                `;
                showNotificationModal(modalContent);
            });
            
            // Mark as read without reloading
            markAsRead(notificationId, false);
            
            // Update the row status in the table
            const statusCell = row.cells[4];
            statusCell.innerHTML = '<span class="px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800"><i class="fas fa-check mr-1"></i>Read</span>';
            row.setAttribute('data-read', 'read');
        }

        // Show notification modal
        function showNotificationModal(content) {
            // Create modal overlay
            const modal = document.createElement('div');
            modal.id = 'notification-details-modal';
            modal.className = 'fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4';
            
            // Create modal content
            const modalContent = document.createElement('div');
            modalContent.className = 'bg-white rounded-lg shadow-xl max-w-2xl w-full max-h-[90vh] overflow-y-auto';
            modalContent.innerHTML = `
                <div class="p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-2xl font-bold text-gray-900">Notification Details</h3>
                        <button onclick="closeNotificationModal()" class="text-gray-500 hover:text-gray-700">
                            <i class="fas fa-times text-xl"></i>
                        </button>
                    </div>
                    <div id="notification-details-content">
                        ${content}
                    </div>
                </div>
            `;
            
            modal.appendChild(modalContent);
            document.body.appendChild(modal);
            
            // Close modal when clicking outside
            modal.addEventListener('click', (e) => {
                if (e.target === modal) {
                    closeNotificationModal();
                }
            });
        }

        // Close notification modal
        function closeNotificationModal() {
            const modal = document.getElementById('notification-details-modal');
            if (modal) {
                modal.remove();
            }
        }
    </script>
</body>
</html>

