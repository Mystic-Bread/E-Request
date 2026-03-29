<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Request - Personal Data Sheet</title>
    <link rel="icon" type="image/png" href="{{ asset('/img/USTPLOGO.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .sidebar-active {
            border-left: 4px solid #1f2937;
            background-color: #f3f4f6;
        }
        #sidebar {
            min-height: 120vh;
        }
        .right-sidebar {
            min-height: 120vh;
        }
        .main-content {
            min-height: 120vh;
            background: transparent;
            position: relative;
            z-index: 1;
        }
        .form-container {
            background: transparent;
            position: relative;
            z-index: 1;
        }
        .cursive {
            font-family: 'Brush Script MT', cursive;
        }
        .form-container {
            background: transparent !important;
        }
        .main-content {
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
                        <a href="#" class="sidebar-active flex items-center px-4 py-3 text-gray-800 rounded-lg hover:bg-gray-100 transition-colors">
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
            <div class="flex-1 flex overflow-hidden" style="background: transparent;">
                <!-- Center Content -->
                <div class="flex-1 p-8 overflow-y-auto main-content">
                    <!-- USTP Header -->
                    <div class="bg-white rounded-lg shadow-sm p-8 mb-6">
                        <div class="text-center mb-6">
                            <!-- USTP Logo -->
                            <div class="mb-4">
                                <div class="w-40 h-40 mx-auto rounded-lg flex items-center justify-center relative overflow-hidden">
                                    <!-- Mountain/Geometric Shape -->
                                    <a href="/">
                                        <img src="{{ asset('/img/USTPLOGO.png') }}" alt="USTP Logo" class="w-full h-full object-cover">
                                    </a>
                                </div>
                            </div>
                            

                            <!-- Campus Location -->
                            <div class="text-base text-gray-600 mb-4">
                                <p>USTP Balubal</p>
                                <p class="cursive text-lg">Office of the University Registrar</p>
                            </div>

                            <!-- Main Title -->
                            <h1 class="text-2xl font-bold text-gray-800">Personal Data Sheet</h1>
                        </div>
                    </div>

                    <!-- Success Message -->
                    @if(session('success'))
                        <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-6">
                            <div class="flex items-center">
                                <i class="fas fa-check-circle text-green-600 mr-3"></i>
                                <div>
                                    <h4 class="text-green-800 font-semibold">Success!</h4>
                                    <p class="text-green-700 text-sm">{{ session('success') }}</p>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Error Message -->
                    @if(session('error'))
                        <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
                            <div class="flex items-center">
                                <i class="fas fa-exclamation-circle text-red-600 mr-3"></i>
                                <div>
                                    <h4 class="text-red-800 font-semibold">Error!</h4>
                                    <p class="text-red-700 text-sm">{{ session('error') }}</p>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Validation Errors -->
                    @if($errors->any())
                        <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
                            <div class="flex items-center">
                                <i class="fas fa-exclamation-circle text-red-600 mr-3"></i>
                                <div>
                                    <h4 class="text-red-800 font-semibold">Validation Errors:</h4>
                                    <ul class="text-red-700 text-sm mt-2">
                                        @foreach($errors->all() as $error)
                                            <li>• {{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Personal Data Sheet Form -->
                    <div class="rounded-lg shadow-sm p-8 form-container">
                        <form method="POST" action="{{ route('personal-data-sheet.store') }}" enctype="multipart/form-data">
                            @csrf
                            
                            <!-- School Year and Semester -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">School Year</label>
                                    <input type="text" name="school_year" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="e.g., 2024-2025" value="{{ old('school_year', Auth::user()->school_year) }}">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Semester/Summer</label>
                                    <select name="semester" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                        <option value="">Select Semester</option>
                                        <option value="1st Semester" {{ old('semester', Auth::user()->semester) == '1st Semester' ? 'selected' : '' }}>1st Semester</option>
                                        <option value="2nd Semester" {{ old('semester', Auth::user()->semester) == '2nd Semester' ? 'selected' : '' }}>2nd Semester</option>
                                        <option value="Summer" {{ old('semester', Auth::user()->semester) == 'Summer' ? 'selected' : '' }}>Summer</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Student Type -->
                            <div class="flex space-x-6 mb-8">
                                <label class="flex items-center">
                                    <input type="radio" name="enrollment_status" value="new" class="mr-2" {{ old('enrollment_status', Auth::user()->student_type) == 'new' ? 'checked' : '' }}>
                                    <span class="text-sm text-gray-700">New Student</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="radio" name="enrollment_status" value="old" class="mr-2" {{ old('enrollment_status', Auth::user()->student_type) == 'old' ? 'checked' : '' }}>
                                    <span class="text-sm text-gray-700">Old Student</span>
                                </label>
                            </div>

                            <!-- REGISTRAR COPY Section -->
                            <div class="border-t border-gray-200 pt-6 mb-8">
                                <h2 class="text-lg font-bold text-gray-800 mb-6">REGISTRAR COPY</h2>
                                
                                <!-- Personal Information Card -->
                                <div class="bg-blue-50 border border-blue-200 rounded-lg p-6 mb-6">
                                    <h3 class="text-md font-semibold text-blue-800 mb-4 flex items-center">
                                        <i class="fas fa-user mr-2"></i>
                                        Personal Information
                                    </h3>
                                    
                                    <!-- Name Fields -->
                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">Last Name *</label>
                                            <input type="text" name="last_name" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required value="{{ old('last_name', Auth::user()->last_name) }}">
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">First Name *</label>
                                            <input type="text" name="first_name" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required value="{{ old('first_name', Auth::user()->first_name) }}">
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">Middle Name</label>
                                            <input type="text" name="middle_name" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" value="{{ old('middle_name', Auth::user()->middle_name) }}">
                                        </div>
                                    </div>

                                    <!-- Student Number and Contact -->
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">Student Number *</label>
                                            <input type="text" name="student_number" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required value="{{ old('student_number', Auth::user()->student_number) }}">
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">Email Address *</label>
                                            <input type="email" name="email" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required value="{{ old('email', Auth::user()->email) }}">
                                        </div>
                                    </div>

                                    <!-- Phone and Address -->
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">Phone Number</label>
                                            <input type="tel" name="phone" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" value="{{ old('phone', Auth::user()->phone) }}">
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">Complete Address *</label>
                                            <input type="text" name="address" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required value="{{ old('address', Auth::user()->address) }}">
                                        </div>
                                    </div>
                                </div>

                                <!-- Academic Information Card -->
                                <div class="bg-green-50 border border-green-200 rounded-lg p-6 mb-6">
                                    <h3 class="text-md font-semibold text-green-800 mb-4 flex items-center">
                                        <i class="fas fa-graduation-cap mr-2"></i>
                                        Academic Information
                                    </h3>
                                    
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">Year Level</label>
                                            <select name="year_level" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                                <option value="">Select Year Level</option>
                                                <option value="1st Year" {{ old('year_level', Auth::user()->year_level) == '1st Year' ? 'selected' : '' }}>1st Year</option>
                                                <option value="2nd Year" {{ old('year_level', Auth::user()->year_level) == '2nd Year' ? 'selected' : '' }}>2nd Year</option>
                                                <option value="3rd Year" {{ old('year_level', Auth::user()->year_level) == '3rd Year' ? 'selected' : '' }}>3rd Year</option>
                                                <option value="4th Year" {{ old('year_level', Auth::user()->year_level) == '4th Year' ? 'selected' : '' }}>4th Year</option>
                                                <option value="5th Year" {{ old('year_level', Auth::user()->year_level) == '5th Year' ? 'selected' : '' }}>5th Year</option>
                                            </select>
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">Course/Program *</label>
                                            <input type="text" name="course" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required value="{{ old('course', Auth::user()->course) }}">
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">Section</label>
                                            <input type="text" name="section" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" value="{{ old('section', Auth::user()->section) }}">
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">School Year</label>
                                            <input type="text" name="school_year" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" value="{{ old('school_year', Auth::user()->school_year) }}">
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">Semester</label>
                                            <select name="semester" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                                <option value="">Select Semester</option>
                                                <option value="1st Semester" {{ old('semester', Auth::user()->semester) == '1st Semester' ? 'selected' : '' }}>1st Semester</option>
                                                <option value="2nd Semester" {{ old('semester', Auth::user()->semester) == '2nd Semester' ? 'selected' : '' }}>2nd Semester</option>
                                                <option value="Summer" {{ old('semester', Auth::user()->semester) == 'Summer' ? 'selected' : '' }}>Summer</option>
                                            </select>
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">Student Type *</label>
                                            <select name="student_type" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                                <option value="">Select Student Type</option>
                                                <option value="Regular" {{ old('student_type', Auth::user()->student_type) == 'Regular' ? 'selected' : '' }}>Regular</option>
                                                <option value="Irregular" {{ old('student_type', Auth::user()->student_type) == 'Irregular' ? 'selected' : '' }}>Irregular</option>
                                                <option value="Transferee" {{ old('student_type', Auth::user()->student_type) == 'Transferee' ? 'selected' : '' }}>Transferee</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <!-- Emergency Contact -->
                                <div class="bg-rose-50 p-4 mb-4">
                                    <h3 class="text-lg font-semibold text-gray-800 mb-4 border-b border-gray-200 pb-2">Emergency Contact</h3>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">Person to Contact in Case of Emergency</label>
                                            <input type="text" name="emergency_contact" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" value="{{ old('emergency_contact', Auth::user()->emergency_contact) }}">
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">Telephone#</label>
                                            <input type="tel" name="emergency_telephone" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" value="{{ old('emergency_telephone', Auth::user()->emergency_telephone) }}">
                                        </div>
                                    </div>
                                </div>

                                <!-- Birth & Personal Information -->
                                <div class="bg-yellow-50 p-4 mb-6">
                                    <h3 class="text-lg font-semibold text-gray-800 mb-4 border-b border-gray-200 pb-2">Birth & Personal Information</h3>
                                    
                                    <!-- Personal Information -->
                                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">Date of Birth</label>
                                            <input type="date" name="date_of_birth" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required value="{{ old('date_of_birth', Auth::user()->date_of_birth) }}">
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">Place of Birth</label>
                                            <input type="text" name="place_of_birth" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required value="{{ old('place_of_birth', Auth::user()->place_of_birth) }}">
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">Sex</label>
                                            <select name="sex" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                                                <option value="">Select Sex</option>
                                                <option value="Male" {{ old('sex', Auth::user()->sex) == 'Male' ? 'selected' : '' }}>Male</option>
                                                <option value="Female" {{ old('sex', Auth::user()->sex) == 'Female' ? 'selected' : '' }}>Female</option>
                                            </select>
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">Age</label>
                                            <input type="number" name="age" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required value="{{ old('age', Auth::user()->age) }}">
                                        </div>
                                    </div>

                                    <!-- Civil Status -->
                                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">Civil Status</label>
                                            <select name="civil_status" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                                                <option value="">Select Civil Status</option>
                                                <option value="Single" {{ old('civil_status', Auth::user()->civil_status) == 'Single' ? 'selected' : '' }}>Single</option>
                                                <option value="Married" {{ old('civil_status', Auth::user()->civil_status) == 'Married' ? 'selected' : '' }}>Married</option>
                                                <option value="Widowed" {{ old('civil_status', Auth::user()->civil_status) == 'Widowed' ? 'selected' : '' }}>Widowed</option>
                                                <option value="Divorced" {{ old('civil_status', Auth::user()->civil_status) == 'Divorced' ? 'selected' : '' }}>Divorced</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <!-- Maiden Name (if married, widowed, or divorced) -->
                                <div id="maiden-name-section" class="bg-rose-50 p-4 mb-6" style="display: none;">
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Maiden Name</label>
                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                                        <div>
                                            <label class="block text-xs text-gray-600 mb-1">Last Name</label>
                                            <input type="text" name="maiden_last_name" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" value="{{ old('maiden_last_name', Auth::user()->maiden_last_name) }}">
                                        </div>
                                        <div>
                                            <label class="block text-xs text-gray-600 mb-1">First Name</label>
                                            <input type="text" name="maiden_first_name" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" value="{{ old('maiden_first_name', Auth::user()->maiden_first_name) }}">
                                        </div>
                                        <div>
                                            <label class="block text-xs text-gray-600 mb-1">Middle Name</label>
                                            <input type="text" name="maiden_middle_name" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" value="{{ old('maiden_middle_name', Auth::user()->maiden_middle_name) }}">
                                        </div>
                                    </div>
                                    <!-- Marriage Contract Upload (only shown if married) -->
                                    <div id="marriage-contract-section" class="grid grid-cols-1 md:grid-cols-2 gap-4" style="display: none;">
                                        <div>
                                            <label class="block text-xs text-gray-600 mb-1">Upload Marriage Contract</label>
                                            <div class="flex items-center gap-3">
                                                <label class="flex-1 cursor-pointer">
                                                    <div class="flex items-center px-4 py-2 border-2 border-dashed border-gray-300 rounded-lg hover:border-blue-400 hover:bg-blue-50 transition-colors">
                                                        <i class="fas fa-cloud-upload-alt text-gray-400 mr-2"></i>
                                                        <span class="text-sm text-gray-600" id="marriage-file-name">Choose file or drag here</span>
                                                    </div>
                                                    <input type="file" name="marriage_contract" accept=".pdf,.jpg,.jpeg,.png" class="hidden" onchange="updateFileName(this, 'marriage-file-name')">
                                                </label>
                                            </div>
                                            @if(Auth::user()->marriage_contract)
                                            <div class="flex justify-between items-center mt-2">
                                                <p class="text-xs text-green-600"><i class="fas fa-check-circle mr-1"></i>File uploaded successfully</p>
                                                <button type="button" onclick="viewCertificate('{{ asset('storage/' . Auth::user()->marriage_contract) }}', 'Marriage Contract')" class="px-3 py-1.5 bg-blue-600 text-white text-xs font-medium rounded hover:bg-blue-700 transition-colors">
                                                    <i class="fas fa-eye mr-1"></i>View Marriage Contract
                                                </button>
                                            </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>


                                <!-- Address Information -->
                                <div class="bg-yellow-50 p-4 mb-6">
                                    <h3 class="text-lg font-semibold text-gray-800 mb-4 border-b border-gray-200 pb-2">Address Information</h3>
                                    
                                    <div class="mb-6">
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Complete Home Address</label>
                                        <textarea name="home_address" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>{{ old('home_address', Auth::user()->address) }}</textarea>
                                    </div>

                                    <div class="mb-6">
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Complete City/Province Address</label>
                                        <textarea name="city_address" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('city_address', Auth::user()->city_address) }}</textarea>
                                    </div>
                                </div>

                                <!-- Parent/Spouse Information -->
                                <div class="bg-yellow-50 p-4 mb-6">
                                    <h3 class="text-lg font-semibold text-gray-800 mb-4 border-b border-gray-200 pb-2">Parent/Spouse Information</h3>
                                    
                                    <div class="mb-6">
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Parent/Spouse</label>
                                        <input type="text" name="parent_spouse" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" value="{{ old('parent_spouse', Auth::user()->parent_spouse) }}">
                                    </div>

                                    <div class="mb-6">
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Address</label>
                                        <textarea name="parent_spouse_address" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('parent_spouse_address', Auth::user()->parent_spouse_address) }}</textarea>
                                    </div>
                                </div>

                                <!-- Schools Attended (for new enrollees only) -->
                                <div class="border-t border-gray-200 pt-6 bg-green-50 p-4">
                                    <h3 class="text-lg font-bold text-gray-800 mb-4">Schools Attended (for new enrollees only) Do not abbreviate:</h3>
                                    
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                        <!-- Elementary -->
                                        <div>
                                            <h4 class="font-semibold text-gray-700 mb-3">Elementary</h4>
                                            <div class="space-y-3">
                                                <div>
                                                    <label class="block text-sm font-medium text-gray-700 mb-1">School Name</label>
                                                    <input type="text" name="elementary_school" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" value="{{ old('elementary_school', Auth::user()->elementary_school) }}">
                                                </div>
                                                <div>
                                                    <label class="block text-sm font-medium text-gray-700 mb-1">Address</label>
                                                    <input type="text" name="elementary_address" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" value="{{ old('elementary_address', Auth::user()->elementary_address) }}">
                                                </div>
                                                <div>
                                                    <label class="block text-sm font-medium text-gray-700 mb-1">Year</label>
                                                    <input type="text" name="elementary_year" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" value="{{ old('elementary_year', Auth::user()->elementary_year) }}">
                                                </div>
                                            </div>
                                        </div>

                                        <!-- High School -->
                                        <div>
                                            <h4 class="font-semibold text-gray-700 mb-3">High School</h4>
                                            <div class="space-y-3">
                                                <div>
                                                    <label class="block text-sm font-medium text-gray-700 mb-1">School Name</label>
                                                    <input type="text" name="high_school_school" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" value="{{ old('high_school_school', Auth::user()->high_school_school) }}">
                                                </div>
                                                <div>
                                                    <label class="block text-sm font-medium text-gray-700 mb-1">Address</label>
                                                    <input type="text" name="high_school_address" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" value="{{ old('high_school_address', Auth::user()->high_school_address) }}">
                                                </div>
                                                <div>
                                                    <label class="block text-sm font-medium text-gray-700 mb-1">Year</label>
                                                    <input type="text" name="high_school_year" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" value="{{ old('high_school_year', Auth::user()->high_school_year) }}">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="flex justify-between items-center">
                                <button type="button" id="clear-all-data" class="bg-red-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-red-700 transition-colors">
                                    <i class="fas fa-trash mr-2"></i>
                                    CLEAR ALL DATA
                                </button>
                                <button type="submit" class="text-white px-8 py-3 rounded-lg font-semibold transition-colors" style="background-color: #023e8a;" onmouseover="this.style.backgroundColor='#023e8a'" onmouseout="this.style.backgroundColor='#023e8a'">
                                    <i class="fas fa-save mr-2"></i>
                                    SAVE
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Right Sidebar -->
                <div class="hidden lg:block w-80 bg-white border-l border-gray-200 p-6 right-sidebar overflow-y-auto flex flex-col">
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

                    <!-- Additional Information -->
                    <div class="mt-auto pt-6">
                        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-4">
                            <h4 class="text-sm font-semibold text-yellow-800 mb-2">Important Notes</h4>
                            <ul class="text-xs text-yellow-700 space-y-1">
                                <li>• All fields marked with * are required</li>
                                <li>• Double-check your information before submitting</li>
                                <li>• Keep your contact information updated</li>
                            </ul>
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

        // Clear All Data functionality
        document.getElementById('clear-all-data').addEventListener('click', function() {
            if (confirm('Are you sure you want to clear all your personal data? This action cannot be undone.')) {
                // Show loading state
                const button = this;
                const originalText = button.innerHTML;
                button.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>CLEARING...';
                button.disabled = true;
                
                // Make server request to clear data
                fetch('{{ route("personal-data-sheet.clear") }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Content-Type': 'application/json',
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Clear all form fields
                        const form = document.querySelector('form');
                        const inputs = form.querySelectorAll('input, textarea, select');
                        
                        inputs.forEach(input => {
                            if (input.type === 'radio' || input.type === 'checkbox') {
                                input.checked = false;
                            } else {
                                input.value = '';
                            }
                        });
                        
                        // Reload page to show cleared data
                        window.location.reload();
                    } else {
                        alert('Error clearing data: ' + (data.message || 'Unknown error'));
                    }
                })
                .catch(error => {
                    console.error('Clear error:', error);
                    alert('Error clearing data. Please try again.');
                })
                .finally(() => {
                    button.innerHTML = originalText;
                    button.disabled = false;
                });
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

        // Civil Status change handler - show/hide maiden name and marriage contract upload
        function handleCivilStatusChange() {
            const civilStatus = document.querySelector('select[name="civil_status"]').value;
            const maidenNameSection = document.getElementById('maiden-name-section');
            const marriageContractSection = document.getElementById('marriage-contract-section');

            // Hide both sections first
            maidenNameSection.style.display = 'none';
            marriageContractSection.style.display = 'none';

            // Show maiden name section if married, widowed, or divorced
            if (civilStatus === 'Married' || civilStatus === 'Widowed' || civilStatus === 'Divorced') {
                maidenNameSection.style.display = 'block';
            }

            // Show marriage contract upload only if married
            if (civilStatus === 'Married') {
                marriageContractSection.style.display = 'grid';
            }
        }

        // Add event listener to civil status dropdown
        document.querySelector('select[name="civil_status"]').addEventListener('change', handleCivilStatusChange);

        // Run on page load to show correct section if already selected
        document.addEventListener('DOMContentLoaded', handleCivilStatusChange);

        // Update file name display when file is selected
        function updateFileName(input, spanId) {
            const span = document.getElementById(spanId);
            if (input.files && input.files[0]) {
                const fileName = input.files[0].name;
                // Truncate if too long
                span.textContent = fileName.length > 30 ? fileName.substring(0, 27) + '...' : fileName;
                span.classList.remove('text-gray-600');
                span.classList.add('text-blue-600', 'font-medium');
            } else {
                span.textContent = 'Choose file or drag here';
                span.classList.remove('text-blue-600', 'font-medium');
                span.classList.add('text-gray-600');
            }
        }

        // View Certificate Modal
        function viewCertificate(fileUrl, title) {
            // Create modal overlay
            const modal = document.createElement('div');
            modal.id = 'certificate-modal';
            modal.className = 'fixed inset-0 bg-black bg-opacity-75 z-50 flex items-center justify-center p-4';
            
            // Check if file is PDF or image
            const isPdf = fileUrl.toLowerCase().endsWith('.pdf');
            
            let contentHtml = '';
            if (isPdf) {
                contentHtml = `<iframe src="${fileUrl}" class="w-full h-full border-0" style="min-height: 70vh;"></iframe>`;
            } else {
                contentHtml = `<img src="${fileUrl}" alt="${title}" class="max-w-full max-h-[70vh] object-contain shadow-lg">`;
            }
            
            modal.innerHTML = `
                <div class="bg-white rounded-xl shadow-2xl w-full max-w-5xl max-h-[95vh] flex flex-col overflow-hidden">
                    <div class="flex justify-between items-center px-6 py-4 bg-gradient-to-r from-blue-600 to-blue-700">
                        <h3 class="text-xl font-bold text-white flex items-center">
                            <i class="fas fa-file-alt mr-3"></i>${title}
                        </h3>
                        <button onclick="closeCertificateModal()" class="text-white hover:text-gray-200 text-2xl transition-colors">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <div class="flex-1 p-6 overflow-auto flex items-center justify-center bg-gray-50" style="min-height: 500px;">
                        ${contentHtml}
                    </div>
                    <div class="px-6 py-4 bg-gray-100 border-t border-gray-200 flex justify-end gap-3">
                        <a href="${fileUrl}" download class="px-5 py-2.5 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors font-medium flex items-center">
                            <i class="fas fa-download mr-2"></i>Download
                        </a>
                        <button onclick="closeCertificateModal()" class="px-5 py-2.5 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition-colors font-medium">
                            Close
                        </button>
                    </div>
                </div>
            `;
            
            document.body.appendChild(modal);
            
            // Close modal when clicking outside
            modal.addEventListener('click', (e) => {
                if (e.target === modal) {
                    closeCertificateModal();
                }
            });

            // Close on Escape key
            document.addEventListener('keydown', function escHandler(e) {
                if (e.key === 'Escape') {
                    closeCertificateModal();
                    document.removeEventListener('keydown', escHandler);
                }
            });
        }

        // Close certificate modal
        function closeCertificateModal() {
            const modal = document.getElementById('certificate-modal');
            if (modal) {
                modal.remove();
            }
        }
    </script>
</body>
</html>
