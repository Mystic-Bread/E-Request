<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Registrar Admin Dashboard - E-Request</title>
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

            <!-- Admin Profile Section -->
            <div class="p-6 border-b border-gray-200">
                <div class="flex flex-col items-center">
                    <!-- Profile Picture -->
                    <div class="w-20 h-20 bg-gray-300 rounded-full mb-3 flex items-center justify-center overflow-hidden">
                        @if($admin->profile_picture)
                            <img src="{{ asset('storage/' . $admin->profile_picture) }}" alt="Profile Picture" class="w-full h-full object-cover">
                        @else
                            <i class="fas fa-user-shield text-2xl text-gray-600"></i>
                        @endif
                    </div>
                    <!-- Admin Name -->
                    <h3 class="text-lg font-semibold text-gray-800 mb-2 text-center">{{ $admin->name }}</h3>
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
                        <a href="{{ route('admin.dashboard') }}" class="sidebar-active flex items-center px-4 py-3 text-gray-800 rounded-lg hover:bg-gray-100 transition-colors">
                            <i class="fas fa-tachometer-alt mr-3"></i>
                            Dashboard
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.document-requests.index') }}" class="flex items-center px-4 py-3 text-gray-600 rounded-lg hover:bg-gray-100 transition-colors">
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
            <div class="flex-1 flex overflow-hidden">
                <!-- Center Content -->
                <div class="flex-1 p-8 overflow-y-auto main-content mt-6">
                    <!-- Main Title Section -->
                    <div class="mb-8">
                        <h2 class="text-4xl font-bold text-gray-900 mb-4 uppercase">
                            PROCESS DOCUMENTS<br>
                            WITH EASE
                        </h2>
                        <p class="text-lg text-gray-600 mb-8">View Document Requests submitted by the students</p>
                        
                        <!-- Action Buttons -->
                        <div class="flex flex-col gap-3 mb-8 max-w-xs">
                            <a href="{{ route('admin.document-requests.index') }}" class="bg-green-600 text-white px-6 py-3 rounded-lg text-base font-semibold hover:bg-green-700 transition-colors inline-block text-center">
                                VIEW REQUEST >
                            </a>
                            <a href="{{ route('admin.users.index') }}" class="text-white px-5 py-3 rounded-lg text-sm font-semibold transition-colors text-center" style="background-color: #023e8a;" onmouseover="this.style.backgroundColor='#023e8a'" onmouseout="this.style.backgroundColor='#023e8a'">
                                STUDENT PDS
                            </a>
                            <a href="{{ route('admin.users.credentials.index') }}" class="text-black px-5 py-3 rounded-lg text-sm font-semibold transition-colors text-center" style="background-color: #ffc300;" onmouseover="this.style.backgroundColor='#e6b000'" onmouseout="this.style.backgroundColor='#ffc300'">
                                STUDENT CREDENTIALS
                            </a>
                        </div>
                    </div>

                    <!-- Statistics Cards -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                            <div class="flex items-center">
                                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mr-4">
                                    <i class="fas fa-users text-blue-600 text-xl"></i>
                                </div>
                                <div>
                                    <h3 class="text-2xl font-bold text-gray-900">{{ $stats['total_users'] }}</h3>
                                    <p class="text-sm text-gray-600">Total Students</p>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                            <div class="flex items-center">
                                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center mr-4">
                                    <i class="fas fa-check-circle text-green-600 text-xl"></i>
                                </div>
                                <div>
                                    <h3 class="text-2xl font-bold text-gray-900">{{ $stats['users_with_credentials'] }}</h3>
                                    <p class="text-sm text-gray-600">With Credentials</p>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                            <div class="flex items-center">
                                <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center mr-4">
                                    <i class="fas fa-clock text-yellow-600 text-xl"></i>
                                </div>
                                <div>
                                    <h3 class="text-2xl font-bold text-gray-900">{{ $stats['pending_requests'] }}</h3>
                                    <p class="text-sm text-gray-600">Pending Requests</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Information Panels -->
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-16">
                        <!-- Announcement Panel -->
                        <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                            <div class="text-white px-4 py-3 rounded-t-lg" style="background-color: #023e8a;">
                                <h3 class="font-semibold">Announcement Board</h3>
                            </div>
                            <div class="p-4">
                                <p class="text-gray-700 text-sm leading-relaxed">
                                    @if($announcement)
                                        {{ $announcement->content }}
                                    @else
                                        The Office of the University Registrar will be conducting its Year-end Strategic Planning on December 15-20, 2024. 
                                        During this period, there may be limited or temporary service availability. We apologize for any 
                                        inconvenience this may cause. Please consider visiting our office on another day if your request 
                                        is not urgent. Thank you for your understanding.
                                    @endif
                                </p>
                                <div class="mt-4 flex gap-2">
                                    <button onclick="openAnnouncementModal()" class="bg-blue-600 text-white px-3 py-1 rounded text-xs hover:bg-blue-700 transition-colors">
                                        Edit
                                    </button>
                                    <button onclick="publishAnnouncement()" class="bg-green-600 text-white px-3 py-1 rounded text-xs hover:bg-green-700 transition-colors">
                                        Publish
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Transaction Days Panel -->
                        <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                            <div class="text-white px-4 py-3 rounded-t-lg" style="background-color: #023e8a;">
                                <h3 class="font-semibold">Transaction Days (Weekly)</h3>
                            </div>
                            <div class="p-4">
                                <div class="space-y-2">
                                    <div class="flex justify-between text-sm">
                                        <span class="font-medium text-gray-700">Days</span>
                                        <span class="font-medium text-gray-700">Time</span>
                                    </div>
                                    @if($transactionDays && $transactionDays->count() > 0)
                                        @foreach($transactionDays as $day)
                                            <div class="flex justify-between text-sm text-gray-600">
                                                <span>{{ $day->day }}</span>
                                                <span>{{ $day->time }}</span>
                                            </div>
                                        @endforeach
                                    @else
                                        <div class="flex justify-between text-sm text-gray-600">
                                            <span>Monday</span>
                                            <span>8:00am - 12:00nn</span>
                                        </div>
                                        <div class="flex justify-between text-sm text-gray-600">
                                            <span>Tuesday</span>
                                            <span>1:00pm - 5:00pm</span>
                                        </div>
                                        <div class="flex justify-between text-sm text-gray-600">
                                            <span>Wednesday</span>
                                            <span>8:00am - 12:00nn</span>
                                        </div>
                                        <div class="flex justify-between text-sm text-gray-600">
                                            <span>Thursday</span>
                                            <span>1:00pm - 5:00pm</span>
                                        </div>
                                        <div class="flex justify-between text-sm text-gray-600">
                                            <span>Friday</span>
                                            <span>8:00am - 12:00nn</span>
                                        </div>
                                    @endif
                                </div>
                                <div class="mt-4 flex gap-2">
                                    <button onclick="openTransactionDaysModal()" class="bg-blue-600 text-white px-3 py-1 rounded text-xs hover:bg-blue-700 transition-colors">
                                        Edit
                                    </button>
                                    <button onclick="publishTransactionDays()" class="bg-green-600 text-white px-3 py-1 rounded text-xs hover:bg-green-700 transition-colors">
                                        Publish
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Sidebar -->
                <div class="hidden lg:block w-80 bg-white border-l border-gray-200 p-6 right-sidebar overflow-y-auto">
                    <!-- Admin Actions Header -->
                    <div class="bg-blue-900 text-white p-4 rounded-lg mb-6 relative overflow-hidden">
                        <div class="absolute top-0 left-0 w-16 h-16 bg-blue-700 rounded-full -translate-x-4 -translate-y-4"></div>
                        <div class="relative z-10">
                            <div class="text-4xl font-bold mb-2">Admin</div>
                            <h3 class="text-lg font-semibold">REGISTRAR CONTROL PANEL</h3>
                        </div>
                    </div>

                    <!-- Quick Actions -->
                    <div class="space-y-4">
                        <div class="bg-gray-100 p-4 rounded-lg">
                            <div class="font-semibold text-gray-800 mb-2">Quick Actions</div>
                            <div class="space-y-2">
                                <a href="{{ route('admin.users.index') }}" class="block text-sm text-blue-600 hover:text-blue-800">
                                    <i class="fas fa-users mr-2"></i>View All Students
                                </a>
                                <a href="{{ route('admin.document-requests.index') }}" class="block text-sm text-blue-600 hover:text-blue-800">
                                    <i class="fas fa-file-alt mr-2"></i>Process Requests
                                </a>
                                <a href="{{ route('admin.reports') }}" class="block text-sm text-blue-600 hover:text-blue-800">
                                    <i class="fas fa-chart-bar mr-2"></i>View Reports
                                </a>
                                <a href="{{ route('admin.messages') }}" class="block text-sm text-blue-600 hover:text-blue-800">
                                    <i class="fas fa-envelope mr-2"></i>Send Message to Students
                                </a>
                                <a href="{{ route('admin.notifications.index') }}" class="block text-sm text-blue-600 hover:text-blue-800">
                                    <i class="fas fa-bell mr-2"></i>View Notifications
                                </a>
                            </div>
                        </div>
                        
                        <div class="bg-gray-100 p-4 rounded-lg">
                            <div class="font-semibold text-gray-800 mb-2">System Status</div>
                            <div class="space-y-2 text-sm">
                                <div class="flex justify-between">
                                    <span>System Status:</span>
                                    <span class="text-green-600 font-medium">Online</span>
                                </div>
                                <div class="flex justify-between">
                                    <span>Last Backup:</span>
                                    <span class="text-gray-600">2 hours ago</span>
                                </div>
                            </div>
                        </div>

                        <!-- Messages Section (moved into main content) intentionally removed from sidebar -->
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
                'department_password_change': 'fa-key',
                'clearance_department_approval': 'fa-check-circle',
                'clearance_department_rejection': 'fa-times-circle'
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
    </script>

    <!-- Messages modal removed; use Messages tab -->

    <!-- Announcement Modal -->
    <div id="announcementModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="bg-white rounded-lg shadow-xl max-w-2xl w-full">
                <div class="flex items-center justify-between p-6 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-800">Edit Announcement</h3>
                    <button onclick="closeAnnouncementModal()" class="text-gray-400 hover:text-gray-600 transition-colors">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
                <form id="announcementForm" method="POST" action="{{ route('admin.announcement.update') }}">
                    @csrf
                    <div class="p-6">
                        <label for="announcementContent" class="block text-sm font-medium text-gray-700 mb-2">Announcement Content</label>
                        <textarea id="announcementContent" name="content" rows="8" required
                                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                  placeholder="Enter announcement content...">{{ $announcement->content ?? '' }}</textarea>
                    </div>
                    <div class="flex items-center justify-end gap-3 p-6 border-t border-gray-200">
                        <button type="button" onclick="closeAnnouncementModal()" class="bg-gray-300 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-400 transition-colors">
                            Cancel
                        </button>
                        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                            Update Announcement
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Transaction Days Modal -->
    <div id="transactionDaysModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="bg-white rounded-lg shadow-xl max-w-4xl w-full" style="max-height: 90vh;">
                <div class="flex items-center justify-between p-6 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-800">Edit Transaction Days</h3>
                    <button onclick="closeTransactionDaysModal()" class="text-gray-400 hover:text-gray-600 transition-colors">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
                <div class="p-6" style="max-height: 60vh; overflow-y: auto;">
                    <form id="transactionDaysForm" method="POST" action="{{ route('admin.transaction-days.update') }}">
                        @csrf
                        <div id="transactionDaysContainer">
                            <!-- Days will be added here dynamically -->
                        </div>
                        <button type="button" onclick="addTransactionDay()" class="mt-4 bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition-colors">
                            <i class="fas fa-plus mr-2"></i>Add Day
                        </button>
                    </form>
                </div>
                <div class="flex items-center justify-end gap-3 p-6 border-t border-gray-200">
                    <button type="button" onclick="closeTransactionDaysModal()" class="bg-gray-300 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-400 transition-colors">
                        Cancel
                    </button>
                    <button type="button" onclick="publishTransactionDays()" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                        Update Transaction Days
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Announcement Modal Functions
        function openAnnouncementModal() {
            document.getElementById('announcementModal').classList.remove('hidden');
        }

        function closeAnnouncementModal() {
            document.getElementById('announcementModal').classList.add('hidden');
        }

        function publishAnnouncement() {
            document.getElementById('announcementForm').submit();
        }

        // Transaction Days Modal Functions
        function openTransactionDaysModal() {
            console.log('Opening transaction days modal');
            // Load existing transaction days
            loadTransactionDays();
            document.getElementById('transactionDaysModal').classList.remove('hidden');
        }

        function closeTransactionDaysModal() {
            document.getElementById('transactionDaysModal').classList.add('hidden');
        }

        function publishTransactionDays() {
            // Get all form data
            const form = document.getElementById('transactionDaysForm');
            const formData = new FormData(form);
            
            // Submit the form
            fetch(form.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => {
                if (response.ok) {
                    location.reload();
                } else {
                    alert('Error updating transaction days');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error updating transaction days');
            });
        }

        function loadTransactionDays() {
            console.log('Loading transaction days');
            const container = document.getElementById('transactionDaysContainer');
            if (!container) {
                console.error('Container not found');
                return;
            }
            container.innerHTML = '';
            
            // Add default days if no existing data
            const defaultDays = [
                { day: 'Monday', time: '8:00am - 12:00nn' },
                { day: 'Tuesday', time: '1:00pm - 5:00pm' },
                { day: 'Wednesday', time: '8:00am - 12:00nn' },
                { day: 'Thursday', time: '1:00pm - 5:00pm' },
                { day: 'Friday', time: '8:00am - 12:00nn' }
            ];

            defaultDays.forEach((day, index) => {
                addTransactionDayRow(day.day, day.time, index);
            });
            console.log('Transaction days loaded');
        }

        function addTransactionDay() {
            const container = document.getElementById('transactionDaysContainer');
            const index = container.children.length;
            addTransactionDayRow('', '', index);
        }

        function addTransactionDayRow(day = '', time = '', index) {
            const container = document.getElementById('transactionDaysContainer');
            const dayRow = document.createElement('div');
            dayRow.className = 'flex items-center gap-4 mb-4 p-4 border border-gray-200 rounded-lg';
            dayRow.innerHTML = `
                <div class="flex-1">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Day</label>
                    <input type="text" name="days[${index}][day]" value="${day}" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                           placeholder="e.g., Monday">
                </div>
                <div class="flex-1">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Time</label>
                    <input type="text" name="days[${index}][time]" value="${time}" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                           placeholder="e.g., 8:00am - 12:00nn">
                </div>
                <div class="flex items-end">
                    <button type="button" onclick="removeTransactionDay(this)" class="bg-red-600 text-white px-3 py-2 rounded-lg hover:bg-red-700 transition-colors">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            `;
            container.appendChild(dayRow);
        }

        function removeTransactionDay(button) {
            button.closest('.flex').remove();
        }

        // Close modals when clicking outside
        document.getElementById('announcementModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeAnnouncementModal();
            }
        });

        document.getElementById('transactionDaysModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeTransactionDaysModal();
            }
        });
    </script>
</body>
</html>
