<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Request - Account</title>
    <link rel="icon" type="image/png" href="{{ asset('/img/USTPLOGO.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .sidebar-active {
            border-left: 4px solid #1f2937;
            background-color: #f3f4f6;
        }
        /* Hide browser's native password reveal button */
        input[type="password"]::-ms-reveal,
        input[type="password"]::-ms-clear,
        input[type="password"]::-webkit-credentials-auto-fill-button {
            display: none !important;
        }
        .title-underline {
            border-bottom: 3px solid #3b82f6;
            padding-bottom: 8px;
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
                        <a href="#" class="sidebar-active flex items-center px-4 py-3 text-gray-800 rounded-lg hover:bg-gray-100 transition-colors">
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
                            ACCOUNT
                        </h2>
                    </div>

                    <!-- Success/Error Messages -->
                    @if(session('success'))
                        <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                            <ul class="list-disc list-inside">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- Account Information Card -->
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                        <!-- Card Header -->
                        <div class="text-white px-6 py-4" style="background-color: #ffc300;">
                            <h3 class="text-lg font-semibold">Account Information</h3>
                        </div>

                        <!-- Card Content -->
                        <div class="p-6">
                            <form method="POST" action="{{ route('account.update') }}" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                                
                                <!-- Profile Picture Section -->
                                <div class="flex items-center mb-8">
                                    <div class="relative">
                                        <div class="w-24 h-24 bg-gray-300 rounded-full flex items-center justify-center overflow-hidden">
                                            @if(Auth::user()->profile_picture)
                                                <img id="profile-preview" src="{{ asset('storage/' . Auth::user()->profile_picture) }}" alt="Profile Picture" class="w-full h-full object-cover">
                                                <i id="profile-placeholder" class="fas fa-user text-3xl text-gray-600" style="display: none;"></i>
                                            @else
                                                <img id="profile-preview" src="" alt="Profile Picture" class="w-full h-full object-cover" style="display: none;">
                                                <i id="profile-placeholder" class="fas fa-user text-3xl text-gray-600"></i>
                                            @endif
                                        </div>
                                        <label for="profile_picture" class="absolute bottom-0 right-0 bg-blue-600 text-white rounded-full p-2 cursor-pointer hover:bg-blue-700 transition-colors">
                                            <i class="fas fa-camera text-sm"></i>
                                        </label>
                                        <input type="file" id="profile_picture" name="profile_picture" accept="image/*" class="hidden" onchange="previewImage(this)">
                                    </div>
                                    <div class="ml-6">
                                        <h4 class="text-xl font-semibold text-gray-800">{{ Auth::user()->name }}</h4>
                                        <p class="text-gray-600">Student Number: {{ Auth::user()->student_number ?? 'N/A' }}</p>
                                    </div>
                                </div>

                                <!-- Form Fields -->
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Full Name</label>
                                        <input type="text" name="name" value="{{ Auth::user()->name }}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                                    </div>

                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Student Number</label>
                                        <input type="text" name="student_number" value="{{ Auth::user()->student_number ?? '' }}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    </div>

                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Address</label>
                                        <input type="text" name="address" value="{{ Auth::user()->address ?? '' }}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    </div>

                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Contact No.</label>
                                        <input type="tel" name="phone" value="{{ Auth::user()->phone ?? '' }}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    </div>

                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                                        <input type="email" name="email" value="{{ Auth::user()->email }}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                                    </div>

                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Course</label>
                                        <input type="text" name="course" value="{{ Auth::user()->course ?? '' }}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    </div>

                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Department</label>
                                        <select name="department_id" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                            <option value="">Select Department</option>
                                            @foreach(\App\Models\Department::active()->academic()->orderBy('name')->get() as $department)
                                                <option value="{{ $department->id }}" {{ Auth::user()->department_id == $department->id ? 'selected' : '' }}>
                                                    {{ $department->name }} ({{ $department->code }})
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <!-- Password Section -->
                                <div class="mt-8 pt-6 border-t border-gray-200">
                                    <h4 class="text-lg font-semibold text-gray-800 mb-4">
                                        @if(Auth::user()->google_id)
                                            Set Password (Login with Email & Password)
                                        @else
                                            Change Password
                                        @endif
                                    </h4>
                                    @if(Auth::user()->google_id)
                                        <div class="mb-4 bg-blue-50 border border-blue-200 text-blue-700 px-4 py-3 rounded">
                                            <i class="fas fa-info-circle mr-2"></i>
                                            You registered with Google. Set a password below to enable email/password login.
                                        </div>
                                    @endif
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                        @if(!Auth::user()->google_id)
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">Current Password</label>
                                            <div class="relative">
                                                <input type="password" name="current_password" id="current_password" class="w-full px-3 py-2 pr-10 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                                <button type="button" class="absolute inset-y-0 right-0 pr-3 flex items-center" onclick="togglePassword('current_password')">
                                                    <i class="fas fa-eye text-gray-400 hover:text-gray-600" id="current_password_icon"></i>
                                                </button>
                                            </div>
                                        </div>
                                        @endif

                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                                @if(Auth::user()->google_id)
                                                    Password
                                                @else
                                                    New Password
                                                @endif
                                            </label>
                                            <div class="relative">
                                                <input type="password" name="password" id="password" class="w-full px-3 py-2 pr-10 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                                <button type="button" class="absolute inset-y-0 right-0 pr-3 flex items-center" onclick="togglePassword('password')">
                                                    <i class="fas fa-eye text-gray-400 hover:text-gray-600" id="password_icon"></i>
                                                </button>
                                            </div>
                                        </div>

                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">Confirm Password</label>
                                            <div class="relative">
                                                <input type="password" name="password_confirmation" id="password_confirmation" class="w-full px-3 py-2 pr-10 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                                <button type="button" class="absolute inset-y-0 right-0 pr-3 flex items-center" onclick="togglePassword('password_confirmation')">
                                                    <i class="fas fa-eye text-gray-400 hover:text-gray-600" id="password_confirmation_icon"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Update Button -->
                                <div class="mt-8 flex justify-end">
                                    <button type="submit" class="text-white px-8 py-3 rounded-lg font-semibold transition-colors" style="background-color: #023e8a;" onmouseover="this.style.backgroundColor='#023e8a'" onmouseout="this.style.backgroundColor='#023e8a'">
                                        <i class="fas fa-save mr-2"></i>
                                        Update Account
                                    </button>
                                </div>
                            </form>
                        </div>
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

        // Profile picture preview
        function previewImage(input) {
            const file = input.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const preview = document.getElementById('profile-preview');
                    const placeholder = document.getElementById('profile-placeholder');
                    
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                    placeholder.style.display = 'none';
                };
                reader.readAsDataURL(file);
            }
        }

        // Password visibility toggle
        function togglePassword(fieldId) {
            const passwordField = document.getElementById(fieldId);
            const icon = document.getElementById(fieldId + '_icon');
            
            if (passwordField.type === 'password') {
                passwordField.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                passwordField.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }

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
