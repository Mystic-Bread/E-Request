<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Department Dashboard - {{ $department->name }}</title>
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
        #studentSearch {
            border: 2px solid #9ca3af !important;
        }
        #studentSearch:focus {
            border: 2px solid #2563eb !important;
        }
        #studentDropdown {
            border: 2px solid #9ca3af !important;
        }
    </style>
</head>
<body class="bg-gray-100">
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
                            <img src="{{ asset('storage/' . $departmentAccount->profile_picture) }}" alt="Profile Picture" class="w-full h-full object-cover">
                        @else
                            <i class="fas fa-building text-2xl text-gray-600"></i>
                        @endif
                    </div>
                    <!-- Department Name -->
                    <h3 class="text-lg font-semibold text-gray-800 mb-2 text-center">{{ $departmentAccount->name }}</h3>
                    <!-- Department Badge -->
                    <div class="text-black px-3 py-1 rounded-full text-sm font-medium" style="background-color: #ffbe0b;">
                        {{ in_array($department->code, ['CASHIER', 'CASH']) || str_contains(strtolower($department->name), 'cashier') ? 'Cashier' : 'Department' }}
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
                    @php
                        $isCashierDept = in_array($department->code ?? '', ['CASHIER', 'CASH']) || str_contains(strtolower($department->name ?? ''), 'cashier');
                    @endphp
                    @if($isCashierDept)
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
        <div class="flex-1 flex flex-col overflow-hidden md:ml-0">
            <!-- Main Content Area -->
            <main class="flex-1 overflow-y-auto p-6">
                <!-- Header Section -->
                <div class="mb-8 flex justify-between items-start">
                    <div>
                        <h1 class="text-4xl font-bold text-blue-900 mb-2">PROCESS DOCUMENTS<br>WITH EASE</h1>
                        <p class="text-gray-600 text-lg">View Document Requests submitted by the students</p>
                    </div>
                    
                    <!-- Small Message Button - Top Right -->
                    <button id="messageToggle" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg shadow-md transition-colors flex items-center text-sm">
                        <i class="fas fa-comments mr-2"></i>
                        Send Message
                    </button>
                </div>

                <!-- Action Buttons -->
                <div class="mb-8">
                    <div class="space-y-3 flex flex-col items-start">
                        <a href="{{ route('department.request-document') }}" class="block w-64 text-white text-center py-3 px-4 rounded-lg font-bold text-base uppercase tracking-wide transition-colors shadow-lg" style="background-color: #208b3a;" onmouseover="this.style.backgroundColor='#1a6b2e'" onmouseout="this.style.backgroundColor='#208b3a'">
                            REQUEST NOW >
                        </a>
                        <a href="{{ route('department.document-requests') }}?filter=all" class="block w-64 text-white text-center py-3 px-4 rounded-lg font-bold text-base uppercase tracking-wide transition-colors shadow-lg" style="background-color: #023e8a;" onmouseover="this.style.backgroundColor='#022d6b'" onmouseout="this.style.backgroundColor='#023e8a'">
                            VIEW REQUEST >
                        </a>
                        <a href="{{ route('department.document-requests') }}" class="block w-64 text-white text-center py-3 px-4 rounded-lg font-bold text-base uppercase tracking-wide transition-colors shadow-lg" style="background-color: #023e8a;" onmouseover="this.style.backgroundColor='#022d6b'" onmouseout="this.style.backgroundColor='#023e8a'">
                            VIEW PENDING REQUEST
                        </a>
                    </div>
                </div>

                <!-- Message Modal -->
                <div id="messageModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center p-4">
                    <div class="bg-white rounded-lg shadow-xl max-w-md w-full max-h-[90vh] overflow-y-auto">
                        <div class="p-6 border-b">
                            <div class="flex justify-between items-center">
                                <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                                    <i class="fas fa-comments mr-2 text-blue-600"></i>
                                    Send Message to Student
                                </h3>
                                <button id="closeMessageModal" class="text-gray-400 hover:text-gray-600 text-xl">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        </div>
                        
                        <div class="p-6">
                            <form id="messageForm" class="space-y-4">
                                @csrf
                                <div>
                                    <label for="studentSelect" class="block text-sm font-medium text-gray-700 mb-2">Student</label>
                                    <div class="relative">
                                        <input type="text" id="studentSearch" name="student_search" class="w-full px-3 py-2 border-2 border-gray-400 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-600" placeholder="Search student..." autocomplete="off" style="border: 2px solid #9ca3af;">
                                        <input type="hidden" id="studentSelect" name="student_id" required>
                                        <div id="studentDropdown" class="absolute z-50 w-full mt-1 bg-white border-2 border-gray-400 rounded-lg shadow-lg max-h-60 overflow-y-auto hidden" style="border: 2px solid #9ca3af;">
                                            <div class="p-2 text-sm text-gray-500 cursor-default bg-gray-50" style="pointer-events: none;">
                                                Choose student...
                                            </div>
                                        @foreach($students as $student)
                                                <div class="p-2 text-sm text-gray-900 cursor-pointer hover:bg-blue-50 border-b border-gray-200 student-option" data-value="{{ $student->id }}" data-name="{{ $student->name }}" onclick="selectStudent('{{ $student->id }}', '{{ $student->name }}')">
                                                    {{ $student->name }}
                                                </div>
                                        @endforeach
                                        </div>
                                    </div>
                                    <div id="selectedStudent" class="mt-2 text-sm text-gray-600 hidden"></div>
                                </div>
                                
                                <div>
                                    <label for="messageSubject" class="block text-sm font-medium text-gray-700 mb-2">Subject</label>
                                    <input type="text" id="messageSubject" name="subject" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Message subject..." required>
                                </div>
                                
                                <div>
                                    <label for="messageContent" class="block text-sm font-medium text-gray-700 mb-2">Message</label>
                                    <textarea id="messageContent" name="message" rows="4" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Type your message here..." required></textarea>
                                </div>
                                
                                <div id="messageStatus" class="hidden">
                                    <!-- Status messages will appear here -->
                                </div>
                                
                                <div class="flex justify-end space-x-3 pt-4">
                                    <button type="button" id="cancelMessage" class="px-4 py-2 text-gray-600 hover:text-gray-800 transition-colors">
                                        Cancel
                                    </button>
                                    <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition-colors flex items-center">
                                        <i class="fas fa-paper-plane mr-2"></i>
                                        Send Message
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Statistics Cards -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                    <div class="bg-white rounded-lg shadow p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-users text-blue-600 text-2xl"></i>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-500">Total Students</p>
                                <p class="text-2xl font-semibold text-gray-900">{{ $totalStudents }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-lg shadow p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-clock text-yellow-600 text-2xl"></i>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-500">Pending Requests</p>
                                <p class="text-2xl font-semibold text-gray-900">{{ $pendingRequests }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-lg shadow p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-check-circle text-green-600 text-2xl"></i>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-500">Approved Requests</p>
                                <p class="text-2xl font-semibold text-gray-900">{{ $approvedRequests }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-lg shadow p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-times-circle text-red-600 text-2xl"></i>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-500">Rejected Requests</p>
                                <p class="text-2xl font-semibold text-gray-900">{{ $rejectedRequests }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Department Information -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <!-- Department Details -->
                    <div class="bg-white rounded-lg shadow p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Department Information</h3>
                        <dl class="space-y-3">
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Department Name</dt>
                                <dd class="text-sm text-gray-900">{{ $department->name }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Department Code</dt>
                                <dd class="text-sm text-gray-900">{{ $department->code }}</dd>
                            </div>
                            @if($department->description)
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Description</dt>
                                <dd class="text-sm text-gray-900">{{ $department->description }}</dd>
                            </div>
                            @endif
                            @if($department->head_name)
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Department Head</dt>
                                <dd class="text-sm text-gray-900">{{ $department->head_name }}</dd>
                            </div>
                            @endif
                        </dl>
                    </div>

                    <!-- Recent Requests -->
                    @if($recentRequests->count() > 0)
                    <div class="bg-white rounded-lg shadow p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Recent Requests</h3>
                        <div class="space-y-3">
                            @foreach($recentRequests->take(5) as $request)
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                <div>
                                    <p class="text-sm font-medium text-gray-900">{{ $request->user->first_name }} {{ $request->user->last_name }}</p>
                                    <p class="text-xs text-gray-500">{{ $request->document_type }}</p>
                                </div>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                    @if($request->status === 'pending') bg-yellow-100 text-yellow-800
                                    @elseif($request->status === 'approved') bg-green-100 text-green-800
                                    @else bg-red-100 text-red-800 @endif">
                                    {{ ucfirst($request->status) }}
                                </span>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>
            </main>
        </div>
    </div>

    <script>
        // Modal functionality
        const messageToggle = document.getElementById('messageToggle');
        const messageModal = document.getElementById('messageModal');
        const closeMessageModal = document.getElementById('closeMessageModal');
        const cancelMessage = document.getElementById('cancelMessage');

        // Open modal
        messageToggle.addEventListener('click', function() {
            messageModal.classList.remove('hidden');
        });

        // Close modal
        function closeModal() {
            messageModal.classList.add('hidden');
            // Reset form and clear status
            document.getElementById('messageForm').reset();
            document.getElementById('messageStatus').classList.add('hidden');
            // Reset student dropdown
            document.getElementById('studentSearch').value = '';
            document.getElementById('studentSelect').value = '';
            document.getElementById('selectedStudent').classList.add('hidden');
            document.getElementById('studentDropdown').classList.add('hidden');
        }

        closeMessageModal.addEventListener('click', closeModal);
        cancelMessage.addEventListener('click', closeModal);

        // Close modal when clicking outside
        messageModal.addEventListener('click', function(e) {
            if (e.target === messageModal) {
                closeModal();
            }
        });

        // Close modal with Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && !messageModal.classList.contains('hidden')) {
                closeModal();
            }
        });

        // Message form submission
        document.getElementById('messageForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const statusDiv = document.getElementById('messageStatus');
            
            // Show loading state
            statusDiv.innerHTML = '<div class="bg-blue-100 border border-blue-400 text-blue-700 px-3 py-2 rounded-lg text-sm">Sending...</div>';
            statusDiv.classList.remove('hidden');
            
            fetch('{{ route("department.send-message") }}', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    statusDiv.innerHTML = '<div class="bg-green-100 border border-green-400 text-green-700 px-3 py-2 rounded-lg text-sm">Message sent successfully!</div>';
                    // Clear form and close modal after 2 seconds
                    document.getElementById('messageForm').reset();
                    setTimeout(() => {
                        closeModal();
                    }, 2000);
                } else {
                    statusDiv.innerHTML = '<div class="bg-red-100 border border-red-400 text-red-700 px-3 py-2 rounded-lg text-sm">Error: ' + (data.message || 'Failed to send') + '</div>';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                statusDiv.innerHTML = '<div class="bg-red-100 border border-red-400 text-red-700 px-3 py-2 rounded-lg text-sm">Error sending message.</div>';
            });
        });

        // Searchable dropdown functionality
        const studentSearch = document.getElementById('studentSearch');
        const studentDropdown = document.getElementById('studentDropdown');
        const studentSelect = document.getElementById('studentSelect');
        const selectedStudent = document.getElementById('selectedStudent');
        const studentOptions = document.querySelectorAll('.student-option');

        // Show dropdown on focus
        studentSearch.addEventListener('focus', function() {
            studentDropdown.classList.remove('hidden');
        });

        // Search functionality
        studentSearch.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            const options = studentDropdown.querySelectorAll('.student-option');
            
            options.forEach(option => {
                const text = option.textContent.toLowerCase();
                if (text.includes(searchTerm)) {
                    option.style.display = 'block';
                } else {
                    option.style.display = 'none';
                }
            });
            
            studentDropdown.classList.remove('hidden');
        });

        // Select student function
        function selectStudent(id, name) {
            studentSelect.value = id;
            studentSearch.value = name;
            selectedStudent.textContent = 'Selected: ' + name;
            selectedStudent.classList.remove('hidden');
            studentDropdown.classList.add('hidden');
        }

        // Close dropdown when clicking outside
        document.addEventListener('click', function(e) {
            if (!e.target.closest('.relative')) {
                studentDropdown.classList.add('hidden');
            }
        });

        // Form validation
        document.getElementById('messageForm').addEventListener('submit', function(e) {
            if (!studentSelect.value) {
                e.preventDefault();
                alert('Please select a student');
                studentSearch.focus();
                return false;
            }
        });
    </script>
</body>
</html>
