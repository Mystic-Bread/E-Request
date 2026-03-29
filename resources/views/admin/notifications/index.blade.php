<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Notifications - Registrar Admin</title>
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
    </style>
</head>
<body class="min-h-screen bg-gray-50">
    <div class="flex min-h-screen">
        <!-- Mobile Menu Button -->
        <button id="mobile-menu-button" class="md:hidden fixed top-4 left-4 z-50 bg-blue-600 text-white p-2 rounded-lg">
            <i class="fas fa-bars"></i>
        </button>

        <!-- Left Sidebar -->
        <div id="sidebar" class="w-64 bg-white shadow-lg flex flex-col fixed md:relative min-h-screen transform -translate-x-full md:translate-x-0 transition-transform duration-300 ease-in-out z-40 border-r-2 border-black">
            <!-- USTP Logo Section -->
            <div class="p-6 border-b border-gray-200">
                <div class="text-center">
                    <div class="mb-4">
                        <div class="w-24 h-24 mx-auto rounded-lg flex items-center justify-center relative overflow-hidden">
                            <img src="{{ asset('/img/USTPLOGO.png') }}" alt="USTP Logo" class="w-full h-full object-cover">
                        </div>
                    </div>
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
                    <div class="w-20 h-20 bg-gray-300 rounded-full mb-3 flex items-center justify-center overflow-hidden">
                        @if($admin->profile_picture)
                            <img src="{{ asset('storage/' . $admin->profile_picture) }}" alt="Profile Picture" class="w-full h-full object-cover">
                        @else
                            <i class="fas fa-user-shield text-2xl text-gray-600"></i>
                        @endif
                    </div>
                    <h3 class="text-lg font-semibold text-gray-800 mb-2 text-center">{{ $admin->name }}</h3>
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
                    <li class="py-1"></li>
                    <li>
                        <form method="POST" action="{{ route('admin.logout') }}">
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
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">Notifications</h1>
                        <p class="text-sm text-gray-600">View and manage all your notifications</p>
                    </div>
                    @if($unreadCount > 0)
                        <form action="{{ route('admin.notifications.mark-all-read') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm transition-colors">
                                <i class="fas fa-check-double mr-2"></i>Mark All as Read
                            </button>
                        </form>
                    @endif
                </div>
            </div>

            <!-- Main Content -->
            <div class="flex-1 overflow-auto p-6">
                <!-- Search and Filters -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 mb-6">
                    <form action="{{ route('admin.notifications.index') }}" method="GET" class="flex flex-wrap gap-4">
                        <!-- Search Input -->
                        <div class="flex-1 min-w-[250px]">
                            <div class="relative">
                                <input type="text" name="search" value="{{ $search ?? '' }}" 
                                       placeholder="Search notifications..." 
                                       class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                            </div>
                        </div>
                        
                        <!-- Type Filter -->
                        <div class="w-48">
                            <select name="type" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                <option value="">All Types</option>
                                @foreach($notificationTypes as $notifType)
                                    <option value="{{ $notifType }}" {{ ($type ?? '') === $notifType ? 'selected' : '' }}>
                                        {{ ucwords(str_replace('_', ' ', $notifType)) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        
                        <!-- Status Filter -->
                        <div class="w-40">
                            <select name="status" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                <option value="">All Status</option>
                                <option value="unread" {{ ($status ?? '') === 'unread' ? 'selected' : '' }}>Unread</option>
                                <option value="read" {{ ($status ?? '') === 'read' ? 'selected' : '' }}>Read</option>
                            </select>
                        </div>
                        
                        <!-- Search Button -->
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg transition-colors">
                            <i class="fas fa-search mr-2"></i>Search
                        </button>
                        
                        @if($search || $type || $status)
                            <a href="{{ route('admin.notifications.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded-lg transition-colors">
                                <i class="fas fa-times mr-2"></i>Clear
                            </a>
                        @endif
                    </form>
                </div>

                <!-- Notifications List -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                    @if($notifications->count() > 0)
                        <div class="divide-y divide-gray-200">
                            @foreach($notifications as $notification)
                                <div class="p-4 hover:bg-gray-50 transition-colors cursor-pointer {{ !$notification->is_read ? 'bg-blue-50 border-l-4 border-l-blue-500' : '' }}"
                                     onclick="openNotificationModal({{ json_encode([
                                         'id' => $notification->id,
                                         'title' => $notification->title,
                                         'message' => $notification->message,
                                         'type' => $notification->type,
                                         'data' => $notification->data,
                                         'is_read' => $notification->is_read,
                                         'created_at' => $notification->created_at->format('M d, Y \a\t g:i A'),
                                         'time_ago' => $notification->created_at->diffForHumans()
                                     ]) }}, {{ $notification->is_read ? 'true' : 'false' }})">
                                    <div class="flex items-start justify-between">
                                        <div class="flex-1">
                                            <div class="flex items-center gap-3 mb-2">
                                                <!-- Icon based on type -->
                                                <div class="w-10 h-10 rounded-full flex items-center justify-center
                                                    @if(str_contains($notification->type ?? '', 'approved') || str_contains($notification->type ?? '', 'approval'))
                                                        bg-green-100 text-green-600
                                                    @elseif(str_contains($notification->type ?? '', 'rejected') || str_contains($notification->type ?? '', 'rejection'))
                                                        bg-red-100 text-red-600
                                                    @elseif(str_contains($notification->type ?? '', 'payment'))
                                                        bg-yellow-100 text-yellow-600
                                                    @elseif(str_contains($notification->type ?? '', 'request'))
                                                        bg-blue-100 text-blue-600
                                                    @else
                                                        bg-gray-100 text-gray-600
                                                    @endif">
                                                    @if(str_contains($notification->type ?? '', 'approved') || str_contains($notification->type ?? '', 'approval'))
                                                        <i class="fas fa-check"></i>
                                                    @elseif(str_contains($notification->type ?? '', 'rejected') || str_contains($notification->type ?? '', 'rejection'))
                                                        <i class="fas fa-times"></i>
                                                    @elseif(str_contains($notification->type ?? '', 'payment'))
                                                        <i class="fas fa-money-bill"></i>
                                                    @elseif(str_contains($notification->type ?? '', 'request'))
                                                        <i class="fas fa-file-alt"></i>
                                                    @else
                                                        <i class="fas fa-bell"></i>
                                                    @endif
                                                </div>
                                                
                                                <div class="flex-1">
                                                    <h4 class="font-semibold text-gray-900 {{ !$notification->is_read ? 'text-blue-900' : '' }}">
                                                        {{ $notification->title }}
                                                    </h4>
                                                    <p class="text-sm text-gray-600 mt-1">{!! $notification->message !!}</p>
                                                </div>
                                            </div>
                                            
                                            <div class="flex items-center gap-4 ml-13 text-xs text-gray-500">
                                                <span>
                                                    <i class="fas fa-clock mr-1"></i>
                                                    {{ $notification->created_at->diffForHumans() }}
                                                </span>
                                                <span class="px-2 py-0.5 rounded-full bg-gray-100 text-gray-600">
                                                    {{ ucwords(str_replace('_', ' ', $notification->type ?? 'notification')) }}
                                                </span>
                                                @if(!$notification->is_read)
                                                    <span class="px-2 py-0.5 rounded-full bg-blue-100 text-blue-600 font-medium">
                                                        Unread
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                        
                                        <div class="flex items-center gap-2 ml-4" onclick="event.stopPropagation()">
                                            @if(!$notification->is_read)
                                                <form action="{{ route('admin.notifications.read', $notification->id) }}" method="POST" class="inline">
                                                    @csrf
                                                    <button type="submit" class="text-blue-600 hover:text-blue-800 p-2" title="Mark as read">
                                                        <i class="fas fa-check"></i>
                                                    </button>
                                                </form>
                                            @endif
                                            <form action="{{ route('admin.notifications.destroy', $notification->id) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this notification?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-800 p-2" title="Delete">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        
                        <!-- Pagination -->
                        <div class="px-4 py-3 border-t border-gray-200">
                            {{ $notifications->links() }}
                        </div>
                    @else
                        <div class="p-12 text-center">
                            <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-bell-slash text-2xl text-gray-400"></i>
                            </div>
                            <h3 class="text-lg font-medium text-gray-900 mb-2">No notifications found</h3>
                            <p class="text-gray-500">
                                @if($search || $type || $status)
                                    No notifications match your search criteria.
                                @else
                                    You don't have any notifications yet.
                                @endif
                            </p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Notification Details Modal -->
    <div id="notificationModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden flex items-center justify-center p-4">
        <div class="bg-white rounded-xl shadow-2xl max-w-lg w-full max-h-[90vh] overflow-hidden">
            <!-- Modal Header -->
            <div id="modalHeader" class="p-6 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div id="modalIcon" class="w-12 h-12 rounded-full flex items-center justify-center bg-green-100 text-green-600">
                            <i class="fas fa-check text-xl"></i>
                        </div>
                        <div>
                            <h3 id="modalTitle" class="text-xl font-bold text-gray-900">Notification Title</h3>
                            <span id="modalType" class="text-sm px-2 py-0.5 rounded-full bg-gray-100 text-gray-600">Type</span>
                        </div>
                    </div>
                    <button onclick="closeNotificationModal()" class="text-gray-400 hover:text-gray-600 transition-colors">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
            </div>
            
            <!-- Modal Body -->
            <div class="p-6 overflow-y-auto max-h-[60vh]">
                <!-- Message -->
                <div class="mb-6">
                    <h4 class="text-sm font-semibold text-gray-500 uppercase mb-2">Message</h4>
                    <p id="modalMessage" class="text-gray-800 leading-relaxed text-base"></p>
                </div>
                
                <!-- Additional Details -->
                <div id="modalDetails" class="space-y-4">
                    <!-- Dynamic content will be inserted here -->
                </div>
                
                <!-- Timestamp -->
                <div class="mt-6 pt-4 border-t border-gray-200">
                    <div class="flex items-center justify-between text-sm text-gray-500">
                        <span id="modalTimeAgo"><i class="fas fa-clock mr-1"></i></span>
                        <span id="modalDate"><i class="fas fa-calendar mr-1"></i></span>
                    </div>
                </div>
            </div>
            
            <!-- Modal Footer -->
            <div class="p-4 bg-gray-50 border-t border-gray-200 flex justify-end gap-3">
                <button onclick="closeNotificationModal()" class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-lg transition-colors">
                    Close
                </button>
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

        // Notification Modal Functions
        function openNotificationModal(notification, isRead) {
            const modal = document.getElementById('notificationModal');
            const modalIcon = document.getElementById('modalIcon');
            const modalTitle = document.getElementById('modalTitle');
            const modalType = document.getElementById('modalType');
            const modalMessage = document.getElementById('modalMessage');
            const modalDetails = document.getElementById('modalDetails');
            const modalTimeAgo = document.getElementById('modalTimeAgo');
            const modalDate = document.getElementById('modalDate');

            // Set title and message
            modalTitle.textContent = notification.title;
            modalMessage.innerHTML = notification.message;
            modalType.textContent = notification.type ? notification.type.replace(/_/g, ' ').replace(/\b\w/g, l => l.toUpperCase()) : 'Notification';
            modalTimeAgo.innerHTML = '<i class="fas fa-clock mr-1"></i>' + notification.time_ago;
            modalDate.innerHTML = '<i class="fas fa-calendar mr-1"></i>' + notification.created_at;

            // Set icon based on type
            let iconClass = 'fas fa-bell';
            let iconBgClass = 'bg-gray-100 text-gray-600';
            
            if (notification.type) {
                if (notification.type.includes('approved') || notification.type.includes('approval')) {
                    iconClass = 'fas fa-check';
                    iconBgClass = 'bg-green-100 text-green-600';
                } else if (notification.type.includes('rejected') || notification.type.includes('rejection')) {
                    iconClass = 'fas fa-times';
                    iconBgClass = 'bg-red-100 text-red-600';
                } else if (notification.type.includes('payment')) {
                    iconClass = 'fas fa-money-bill';
                    iconBgClass = 'bg-yellow-100 text-yellow-600';
                } else if (notification.type.includes('request')) {
                    iconClass = 'fas fa-file-alt';
                    iconBgClass = 'bg-blue-100 text-blue-600';
                }
            }
            
            modalIcon.className = 'w-12 h-12 rounded-full flex items-center justify-center ' + iconBgClass;
            modalIcon.innerHTML = '<i class="' + iconClass + ' text-xl"></i>';

            // Build additional details from data
            let detailsHtml = '';
            if (notification.data && typeof notification.data === 'object') {
                detailsHtml = '<h4 class="text-sm font-semibold text-gray-500 uppercase mb-3">Details</h4>';
                detailsHtml += '<div class="bg-gray-50 rounded-lg p-4 space-y-3">';
                
                const labelMap = {
                    'request_number': 'Request Number',
                    'request_id': 'Request ID',
                    'student_name': 'Student Name',
                    'student_id': 'Student ID',
                    'department_name': 'Department',
                    'approver_name': 'Approved By',
                    'pickup_date': 'Pickup Date',
                    'payment_amount': 'Payment Amount',
                    'payment_status': 'Payment Status',
                    'or_number': 'OR Number',
                    'total_approvals': 'Total Approvals',
                    'total_rejections': 'Total Rejections',
                    'rejection_reason': 'Rejection Reason',
                    'admin_notes': 'Admin Notes',
                    'pickup_instructions': 'Pickup Instructions'
                };

                for (const [key, value] of Object.entries(notification.data)) {
                    if (value !== null && value !== '' && key !== 'request_id') {
                        let displayValue = value;
                        let label = labelMap[key] || key.replace(/_/g, ' ').replace(/\b\w/g, l => l.toUpperCase());
                        
                        // Format payment amount
                        if (key === 'payment_amount') {
                            displayValue = '₱' + parseFloat(value).toFixed(2);
                        }
                        
                        // Format payment status
                        if (key === 'payment_status') {
                            const statusClass = value === 'paid' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800';
                            displayValue = '<span class="px-2 py-1 rounded-full text-xs font-semibold ' + statusClass + '">' + value.charAt(0).toUpperCase() + value.slice(1) + '</span>';
                        }
                        
                        detailsHtml += '<div class="flex justify-between items-center">';
                        detailsHtml += '<span class="text-sm text-gray-600">' + label + '</span>';
                        detailsHtml += '<span class="text-sm font-medium text-gray-900">' + displayValue + '</span>';
                        detailsHtml += '</div>';
                    }
                }
                
                detailsHtml += '</div>';
            }
            
            modalDetails.innerHTML = detailsHtml;

            // Show modal
            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden';

            // Mark as read if unread
            if (!isRead) {
                fetch('{{ url("admin/notifications") }}/' + notification.id + '/read', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                }).then(() => {
                    // Update the UI to show as read
                    location.reload();
                });
            }
        }

        function closeNotificationModal() {
            const modal = document.getElementById('notificationModal');
            modal.classList.add('hidden');
            document.body.style.overflow = '';
        }

        // Close modal on escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeNotificationModal();
            }
        });

        // Close modal on backdrop click
        document.getElementById('notificationModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeNotificationModal();
            }
        });
    </script>
</body>
</html>
