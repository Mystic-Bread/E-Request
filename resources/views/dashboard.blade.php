<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>E-Request - Dashboard</title>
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
                        <a href="#" class="sidebar-active flex items-center px-4 py-3 text-gray-800 rounded-lg hover:bg-gray-100 transition-colors">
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
                <div class="flex-1 p-8 overflow-y-auto main-content mt-6">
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
                    <!-- Main Title Section -->
                    <div class="mb-8">
                        <h2 class="text-4xl font-bold text-gray-900 mb-4 uppercase">
                            REQUEST ACADEMIC<br>
                            DOCUMENT WITH EASE
                        </h2>
                        <p class="text-lg text-gray-600 mb-8">Request your Academic Records from the University online</p>
                        
                        @php
                            $uploadedFiles = Auth::user()->uploaded_credentials ? json_decode(Auth::user()->uploaded_credentials, true) : [];
                            $requiredTypes = ['2x2-id', 'birth-certificate']; // Only these are required
                            $hasRequiredCredentials = !empty($uploadedFiles) && count(array_intersect_key($uploadedFiles, array_flip($requiredTypes))) === 2;
                            
                            // Check if PDS is completed (required fields filled)
                            $user = Auth::user();
                            $hasPdsCompleted = $user->first_name && $user->last_name && $user->student_number && $user->address && $user->course;
                        @endphp

                        <div class="flex gap-12 items-start">
                            <!-- Action Buttons -->
                            <div class="flex flex-col gap-3 mb-8 max-w-sm">
                                <a href="{{ route('personal-data-sheet') }}" class="text-white px-8 py-4 rounded-lg text-lg font-semibold transition-colors text-center relative" style="background-color: #023e8a;" onmouseover="this.style.backgroundColor='#023e8a'" onmouseout="this.style.backgroundColor='#023e8a'">
                                    UPDATE PDS INFO
                                    @if($hasPdsCompleted)
                                        <span class="absolute -top-1 -right-1 bg-green-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center">
                                            <i class="fas fa-check text-xs"></i>
                                        </span>
                                    @endif
                                </a>
                                @if($hasPdsCompleted)
                                    <a href="{{ route('upload-credentials') }}" class="text-black px-8 py-4 rounded-lg text-lg font-semibold transition-colors text-center relative" style="background-color: #ffc300;" onmouseover="this.style.backgroundColor='#e6b000'" onmouseout="this.style.backgroundColor='#ffc300'">
                                        UPLOAD CREDENTIALS
                                        @if($hasRequiredCredentials)
                                            <span class="absolute -top-1 -right-1 bg-green-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center">
                                                <i class="fas fa-check text-xs"></i>
                                            </span>
                                        @endif
                                    </a>
                                @else
                                    <div class="bg-gray-400 text-white px-8 py-4 rounded-lg text-lg font-semibold text-center cursor-not-allowed" title="Please complete your Personal Data Sheet first">
                                        UPLOAD CREDENTIALS
                                    </div>
                                @endif
                                @if($hasRequiredCredentials)
                                    <a href="{{ route('document-request') }}" class="bg-green-600 text-white px-8 py-4 rounded-lg text-lg font-semibold hover:bg-green-700 transition-colors inline-block text-center">
                                        REQUEST NOW >
                                    </a>
                                @else
                                    <div class="bg-gray-400 text-white px-8 py-4 rounded-lg text-lg font-semibold inline-block text-center cursor-not-allowed" title="Please upload 2x2 ID and Birth Certificate first">
                                        REQUEST NOW >
                                    </div>
                                @endif
                            </div>

                            <!-- Notice Box - Book Page Style -->
                            @if(!$hasPdsCompleted)
                                <!-- PDS Not Complete Notice -->
                                <div class="relative" style="width: 180px;">
                                    <!-- Book page shadow/depth effect -->
                                    <div class="absolute inset-0 bg-gray-300 rounded-sm transform translate-x-1 translate-y-1"></div>
                                    <div class="absolute inset-0 bg-gray-200 rounded-sm transform translate-x-0.5 translate-y-0.5"></div>
                                    <!-- Main page -->
                                    <div class="relative bg-amber-50 rounded-sm shadow-lg p-4" style="background: linear-gradient(to right, #f5f0e1 0%, #faf8f3 5%, #faf8f3 95%, #f0ebe0 100%); border: 1px solid #d4c9b0;">
                                        <!-- Page curl effect -->
                                        <div class="absolute top-0 right-0 w-6 h-6" style="background: linear-gradient(135deg, transparent 50%, #e8e0d0 50%);"></div>
                                        <!-- Content -->
                                        <div class="text-center mb-2">
                                            <i class="fas fa-bookmark text-amber-600 text-lg"></i>
                                        </div>
                                        <h4 class="text-xs font-bold text-amber-800 text-center mb-2 uppercase tracking-wide" style="font-family: Georgia, serif;">Notice</h4>
                                        <div class="border-t border-amber-300 mb-2"></div>
                                        <p class="text-amber-900 text-xs leading-relaxed text-center" style="font-family: Georgia, serif;">
                                            Update your <strong>PDS</strong> first before uploading credentials.
                                        </p>
                                    </div>
                                </div>
                            @elseif(!$hasRequiredCredentials)
                                <!-- Credentials Not Complete Notice -->
                                <div class="relative" style="width: 180px;">
                                    <!-- Book page shadow/depth effect -->
                                    <div class="absolute inset-0 bg-gray-300 rounded-sm transform translate-x-1 translate-y-1"></div>
                                    <div class="absolute inset-0 bg-gray-200 rounded-sm transform translate-x-0.5 translate-y-0.5"></div>
                                    <!-- Main page -->
                                    <div class="relative bg-amber-50 rounded-sm shadow-lg p-4" style="background: linear-gradient(to right, #f5f0e1 0%, #faf8f3 5%, #faf8f3 95%, #f0ebe0 100%); border: 1px solid #d4c9b0;">
                                        <!-- Page curl effect -->
                                        <div class="absolute top-0 right-0 w-6 h-6" style="background: linear-gradient(135deg, transparent 50%, #e8e0d0 50%);"></div>
                                        <!-- Content -->
                                        <div class="text-center mb-2">
                                            <i class="fas fa-file-upload text-amber-600 text-lg"></i>
                                        </div>
                                        <h4 class="text-xs font-bold text-amber-800 text-center mb-2 uppercase tracking-wide" style="font-family: Georgia, serif;">Notice</h4>
                                        <div class="border-t border-amber-300 mb-2"></div>
                                        <p class="text-amber-900 text-xs leading-relaxed text-center" style="font-family: Georgia, serif;">
                                            Please upload your <strong>2x2 ID</strong> and <strong>Birth Certificate</strong> to proceed.
                                        </p>
                                    </div>
                                </div>
                            @else
                                @php
                                    $optionalTypes = ['good-moral', 'form-138'];
                                    $hasOptionalCredentials = !empty($uploadedFiles) && count(array_intersect_key($uploadedFiles, array_flip($optionalTypes))) === 2;
                                @endphp
                                @if(!$hasOptionalCredentials)
                                    <!-- Optional Credentials Notice -->
                                    <div class="relative" style="width: 180px;">
                                        <!-- Book page shadow/depth effect -->
                                        <div class="absolute inset-0 bg-gray-300 rounded-sm transform translate-x-1 translate-y-1"></div>
                                        <div class="absolute inset-0 bg-gray-200 rounded-sm transform translate-x-0.5 translate-y-0.5"></div>
                                        <!-- Main page -->
                                        <div class="relative bg-amber-50 rounded-sm shadow-lg p-4" style="background: linear-gradient(to right, #f5f0e1 0%, #faf8f3 5%, #faf8f3 95%, #f0ebe0 100%); border: 1px solid #d4c9b0;">
                                            <!-- Page curl effect -->
                                            <div class="absolute top-0 right-0 w-6 h-6" style="background: linear-gradient(135deg, transparent 50%, #e8e0d0 50%);"></div>
                                            <!-- Content -->
                                            <div class="text-center mb-2">
                                                <i class="fas fa-info-circle text-amber-600 text-lg"></i>
                                            </div>
                                            <h4 class="text-xs font-bold text-amber-800 text-center mb-2 uppercase tracking-wide" style="font-family: Georgia, serif;">Reminder</h4>
                                            <div class="border-t border-amber-300 mb-2"></div>
                                            <p class="text-amber-900 text-xs leading-relaxed text-center" style="font-family: Georgia, serif;">
                                                Your <strong>Good Moral</strong> and <strong>Form 138/ToR</strong> have not been uploaded.
                                            </p>
                                        </div>
                                    </div>
                                @endif
                            @endif
                        </div>
                    </div>

                    <!-- Credentials Status Panel -->
                    @if(Auth::user()->uploaded_credentials)
                        @php
                            $uploadedFiles = json_decode(Auth::user()->uploaded_credentials, true);
                            $requiredTypes = ['2x2-id', 'birth-certificate']; // Only these are required
                            $optionalTypes = ['good-moral', 'form-138']; // These are optional
                            $allTypes = array_merge($requiredTypes, $optionalTypes);
                            $hasRequiredCredentials = !empty($uploadedFiles) && count(array_intersect_key($uploadedFiles, array_flip($requiredTypes))) === 2;
                            $uploadedCount = count(array_intersect_key($uploadedFiles ?? [], array_flip($requiredTypes)));
                            $totalRequired = 2;
                        @endphp
                        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
                            <div class="flex items-center justify-between mb-4">
                                <h3 class="text-lg font-semibold text-gray-800">Credentials Status</h3>
                                @if($hasRequiredCredentials)
                                    <span class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded-full">
                                        <i class="fas fa-check mr-1"></i>Ready to Request
                                    </span>
                                @else
                                    <span class="bg-yellow-100 text-yellow-800 text-xs font-medium px-2.5 py-0.5 rounded-full">
                                        <i class="fas fa-exclamation-triangle mr-1"></i>Required ({{ $uploadedCount }}/{{ $totalRequired }})
                                    </span>
                                @endif
                            </div>
                            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                                @foreach($allTypes as $type)
                                    @php
                                        $isRequired = in_array($type, $requiredTypes);
                                        $isUploaded = isset($uploadedFiles[$type]);
                                        $displayName = $type === 'form-138' ? 'Form 138/ToR' : ucfirst(str_replace('-', ' ', $type));
                                    @endphp
                                    @if($isUploaded)
                                        <div class="flex items-center space-x-2">
                                            <i class="fas fa-check-circle text-green-600"></i>
                                            <span class="text-sm text-gray-700">{{ $displayName }}</span>
                                        </div>
                                    @else
                                        <div class="flex items-center space-x-2">
                                            @if($isRequired)
                                                <i class="fas fa-times-circle text-red-500"></i>
                                                <span class="text-sm text-gray-700">{{ $displayName }}</span>
                                            @else
                                                <i class="fas fa-clock text-gray-400"></i>
                                                <span class="text-sm text-gray-500">{{ $displayName }} <span class="text-xs">(Upload when available)</span></span>
                                            @endif
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                            <div class="mt-4">
                                <a href="{{ route('upload-credentials') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                    <i class="fas fa-edit mr-1"></i>Manage Credentials
                                </a>
                            </div>
                        </div>
                    @endif

                    <!-- Information Panels -->
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-16">
                        <!-- Announcement Panel -->
                        <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                            <div class="text-white px-4 py-3 rounded-t-lg" style="background-color: #023e8a;">
                                <h3 class="font-semibold">Announcement</h3>
                            </div>
                            <div class="p-4">
                                <p class="text-gray-700 text-sm leading-relaxed">
                                    @if($announcement)
                                        {{ $announcement->content }}
                                    @else
                                        The University Registrar will be conducting its Year-end Strategic Planning on December 15-20, 2024. 
                                        During this period, there may be limited or temporary service availability. We apologize for any 
                                        inconvenience this may cause. Please consider visiting our office on another day if your request 
                                        is not urgent. Thank you for your understanding.
                                    @endif
                                </p>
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
                            <div class="text-4xl font-bold mb-2">5</div>
                            <h3 class="text-lg font-semibold">EASY STEPS TO CREATE A REQUEST</h3>
                        </div>
                    </div>

                    <!-- Steps List -->
                    <div class="space-y-4">
                        <div class="bg-green-100 p-4 rounded-lg border-2 border-green-300">
                            <div class="font-semibold text-green-800 mb-2">STEP #1 (CURRENT)</div>
                            <p class="text-sm text-green-700">Click the "Request now" button</p>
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
