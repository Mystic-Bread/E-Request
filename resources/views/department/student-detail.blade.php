<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Details - {{ $student->name ?? ($student->first_name . ' ' . $student->last_name) }}</title>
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
                    <h3 class="text-lg font-semibold text-gray-800 mb-2">{{ $departmentAccount->name }}</h3>
                    <!-- Department Badge -->
                    <div class="text-black px-3 py-1 rounded-full text-sm font-medium" style="background-color: #ffbe0b;">
                        {{ in_array($department->code ?? '', ['CASHIER', 'CASH']) || str_contains(strtolower($department->name ?? ''), 'cashier') ? 'Cashier' : 'Department' }}
                    </div>
                </div>
            </div>

            <!-- Navigation Menu -->
            <nav class="flex-1 px-4 py-6 space-y-2">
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
        <div class="flex-1 ml-0 md:ml-0">
            <!-- Header -->
            <div class="bg-gradient-to-r from-blue-600 to-purple-600 shadow-lg">
                <div class="px-6 py-8">
                    <div class="flex items-center justify-between">
                        <div>
                            <div class="flex items-center mb-2">
                                <a href="{{ route('department.students') }}" class="text-blue-100 hover:text-white mr-4">
                                    <i class="fas fa-arrow-left text-xl"></i>
                                </a>
                                <h1 class="text-3xl font-bold text-white">Student Details</h1>
                            </div>
                            <p class="text-blue-100 text-lg">{{ $student->name ?? ($student->first_name . ' ' . $student->last_name) }}</p>
                        </div>
                        <div class="flex items-center space-x-4">
                            <div class="bg-white bg-opacity-20 backdrop-blur-sm rounded-xl px-6 py-4 text-white">
                                <div class="flex items-center">
                                    <div class="w-10 h-10 bg-white bg-opacity-30 rounded-full flex items-center justify-center mr-3">
                                        <i class="fas fa-user text-white"></i>
                                    </div>
                                    <div>
                                        <div class="text-sm opacity-90">Student ID</div>
                                        <div class="text-2xl font-bold">{{ $student->student_id }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Content -->
            <div class="p-6">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <!-- Student Profile Card -->
                    <div class="lg:col-span-1">
                        <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-6">
                            <div class="flex flex-col items-center mb-6">
                                <!-- Profile Picture -->
                                <div class="w-24 h-24 bg-gradient-to-br from-blue-100 to-purple-100 rounded-full flex items-center justify-center overflow-hidden mb-4 ring-4 ring-white shadow-lg">
                                    @if($student->profile_picture)
                                        <img src="{{ asset('storage/' . $student->profile_picture) }}" alt="Profile" class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center">
                                            <i class="fas fa-user text-white text-2xl"></i>
                                        </div>
                                    @endif
                                </div>
                                
                                <!-- Student Name -->
                                <h3 class="text-xl font-bold text-gray-900 text-center mb-2">
                                    {{ $student->name ?? ($student->first_name . ' ' . $student->last_name) }}
                                </h3>
                                
                                <!-- Student ID -->
                                <div class="border-2 border-black rounded-lg px-4 py-2 mb-2 shadow-lg" style="background-color: #ffbe0b;">
                                    <div class="text-center">
                                        <div class="text-base font-bold text-black">{{ $student->student_number ?? $student->student_id }}</div>
                                    </div>
                                </div>
                                <div class="text-center text-sm font-bold text-gray-600 mb-4">Student number</div>
                            </div>

                            <!-- Student Information -->
                            <div class="space-y-4">
                                <div class="flex items-center text-sm bg-blue-50 rounded-lg p-3">
                                    <div class="w-8 h-8 bg-blue-500 rounded-full flex items-center justify-center mr-3">
                                        <i class="fas fa-graduation-cap text-white text-sm"></i>
                                    </div>
                                    <div>
                                        <div class="text-gray-600 text-xs">Year Level</div>
                                        <div class="font-semibold text-gray-900">{{ $student->year_level ?? 'Not specified' }}</div>
                                    </div>
                                </div>
                                
                                <div class="flex items-center text-sm bg-green-50 rounded-lg p-3">
                                    <div class="w-8 h-8 bg-green-500 rounded-full flex items-center justify-center mr-3">
                                        <i class="fas fa-book text-white text-sm"></i>
                                    </div>
                                    <div>
                                        <div class="text-gray-600 text-xs">Course</div>
                                        <div class="font-semibold text-gray-900">{{ $student->course ?? 'Not specified' }}</div>
                                    </div>
                                </div>
                                
                                <div class="flex items-center text-sm bg-purple-50 rounded-lg p-3">
                                    <div class="w-8 h-8 bg-purple-500 rounded-full flex items-center justify-center mr-3">
                                        <i class="fas fa-envelope text-white text-sm"></i>
                                    </div>
                                    <div>
                                        <div class="text-gray-600 text-xs">Email</div>
                                        <div class="font-semibold text-gray-900">{{ $student->email }}</div>
                                    </div>
                                </div>
                                
                                @if($student->phone)
                                <div class="flex items-center text-sm bg-orange-50 rounded-lg p-3">
                                    <div class="w-8 h-8 bg-orange-500 rounded-full flex items-center justify-center mr-3">
                                        <i class="fas fa-phone text-white text-sm"></i>
                                    </div>
                                    <div>
                                        <div class="text-gray-600 text-xs">Phone</div>
                                        <div class="font-semibold text-gray-900">{{ $student->phone }}</div>
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Main Content Area -->
                    <div class="lg:col-span-2 space-y-6">
                        <!-- Personal Data Sheet -->
                        <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-6">
                            <div class="flex items-center justify-between mb-6">
                                <div class="flex items-center">
                                <div class="w-10 h-10 bg-blue-500 rounded-full flex items-center justify-center mr-3">
                                    <i class="fas fa-user-edit text-white"></i>
                                </div>
                                <h2 class="text-xl font-bold text-gray-900">Personal Data Sheet</h2>
                                </div>
                                <button onclick="showFullPDS()" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors flex items-center">
                                    <i class="fas fa-eye mr-2"></i>View Full PDS
                                </button>
                            </div>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- Personal Information -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-500 mb-1">First Name</label>
                                    <p class="text-gray-900 font-semibold">{{ $student->first_name ?? 'Not provided' }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-500 mb-1">Last Name</label>
                                    <p class="text-gray-900 font-semibold">{{ $student->last_name ?? 'Not provided' }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-500 mb-1">Middle Name</label>
                                    <p class="text-gray-900 font-semibold">{{ $student->middle_name ?? 'Not provided' }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-500 mb-1">Date of Birth</label>
                                    <p class="text-gray-900 font-semibold">{{ $student->date_of_birth ?? 'Not provided' }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-500 mb-1">Place of Birth</label>
                                    <p class="text-gray-900 font-semibold">{{ $student->place_of_birth ?? 'Not provided' }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-500 mb-1">Sex</label>
                                    <p class="text-gray-900 font-semibold">{{ $student->sex ?? 'Not provided' }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-500 mb-1">Age</label>
                                    <p class="text-gray-900 font-semibold">{{ $student->age ?? 'Not provided' }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-500 mb-1">Civil Status</label>
                                    <p class="text-gray-900 font-semibold">{{ $student->civil_status ?? 'Not provided' }}</p>
                                </div>
                                
                                @if($student->civil_status === 'Married' && $student->marriage_contract)
                                    <div class="md:col-span-2">
                                        <label class="block text-sm font-medium text-gray-500 mb-1">Marriage Certificate</label>
                                        <div class="flex items-center gap-3">
                                            <span class="text-green-600 text-sm"><i class="fas fa-check-circle mr-1"></i>Uploaded</span>
                                            <button type="button" onclick="viewMarriageCertificate()" class="px-3 py-1.5 bg-blue-600 text-white text-xs font-medium rounded hover:bg-blue-700 transition-colors">
                                                <i class="fas fa-eye mr-1"></i>View Marriage Certificate
                                            </button>
                                        </div>
                                    </div>
                                @endif
                                
                                <div class="md:col-span-2">
                                    <label class="block text-sm font-medium text-gray-500 mb-1">Address</label>
                                    <p class="text-gray-900 font-semibold">{{ $student->address ?? 'Not provided' }}</p>
                                </div>
                                <div class="md:col-span-2">
                                    <label class="block text-sm font-medium text-gray-500 mb-1">Complete City/Province Address</label>
                                    <p class="text-gray-900 font-semibold">{{ $student->city_address ?? 'Not provided' }}</p>
                                </div>
                                
                                <!-- Additional Fields -->
                                @if($student->parent_spouse || $student->parent_spouse_address || $student->emergency_contact || $student->emergency_telephone)
                                    <div class="md:col-span-2 border-t border-gray-200 pt-4 mt-2">
                                        <h4 class="text-sm font-semibold text-gray-700 mb-3">Family & Emergency Contact</h4>
                                    </div>
                                    @if($student->parent_spouse)
                                        <div>
                                            <label class="block text-sm font-medium text-gray-500 mb-1">Parent/Spouse Name</label>
                                            <p class="text-gray-900 font-semibold">{{ $student->parent_spouse }}</p>
                                        </div>
                                    @endif
                                    @if($student->parent_spouse_address)
                                        <div>
                                            <label class="block text-sm font-medium text-gray-500 mb-1">Parent/Spouse Address</label>
                                            <p class="text-gray-900 font-semibold">{{ $student->parent_spouse_address }}</p>
                                        </div>
                                    @endif
                                    @if($student->emergency_contact)
                                        <div>
                                            <label class="block text-sm font-medium text-gray-500 mb-1">Emergency Contact</label>
                                            <p class="text-gray-900 font-semibold">{{ $student->emergency_contact }}</p>
                                        </div>
                                    @endif
                                    @if($student->emergency_telephone)
                                        <div>
                                            <label class="block text-sm font-medium text-gray-500 mb-1">Emergency Telephone</label>
                                            <p class="text-gray-900 font-semibold">{{ $student->emergency_telephone }}</p>
                                        </div>
                                    @endif
                                @endif
                                
                                <!-- Educational Background -->
                                @if($student->elementary_school || $student->high_school_school)
                                    <div class="md:col-span-2 border-t border-gray-200 pt-4 mt-2">
                                        <h4 class="text-sm font-semibold text-gray-700 mb-3">Educational Background</h4>
                                    </div>
                                    @if($student->elementary_school)
                                        <div>
                                            <label class="block text-sm font-medium text-gray-500 mb-1">Elementary School</label>
                                            <p class="text-gray-900 font-semibold">{{ $student->elementary_school }}</p>
                                        </div>
                                    @endif
                                    @if($student->elementary_address)
                                        <div>
                                            <label class="block text-sm font-medium text-gray-500 mb-1">Elementary Address</label>
                                            <p class="text-gray-900 font-semibold">{{ $student->elementary_address }}</p>
                                        </div>
                                    @endif
                                    @if($student->elementary_year)
                                        <div>
                                            <label class="block text-sm font-medium text-gray-500 mb-1">Elementary Year</label>
                                            <p class="text-gray-900 font-semibold">{{ $student->elementary_year }}</p>
                                        </div>
                                    @endif
                                    @if($student->high_school_school)
                                        <div>
                                            <label class="block text-sm font-medium text-gray-500 mb-1">High School</label>
                                            <p class="text-gray-900 font-semibold">{{ $student->high_school_school }}</p>
                                        </div>
                                    @endif
                                    @if($student->high_school_address)
                                        <div>
                                            <label class="block text-sm font-medium text-gray-500 mb-1">High School Address</label>
                                            <p class="text-gray-900 font-semibold">{{ $student->high_school_address }}</p>
                                        </div>
                                    @endif
                                    @if($student->high_school_year)
                                        <div>
                                            <label class="block text-sm font-medium text-gray-500 mb-1">High School Year</label>
                                            <p class="text-gray-900 font-semibold">{{ $student->high_school_year }}</p>
                                        </div>
                                    @endif
                                @endif
                                
                                <!-- Academic Information -->
                                @if($student->school_year || $student->semester || $student->student_type || $student->section)
                                    <div class="md:col-span-2 border-t border-gray-200 pt-4 mt-2">
                                        <h4 class="text-sm font-semibold text-gray-700 mb-3">Academic Information</h4>
                                    </div>
                                    @if($student->school_year)
                                        <div>
                                            <label class="block text-sm font-medium text-gray-500 mb-1">School Year</label>
                                            <p class="text-gray-900 font-semibold">{{ $student->school_year }}</p>
                                        </div>
                                    @endif
                                    @if($student->semester)
                                        <div>
                                            <label class="block text-sm font-medium text-gray-500 mb-1">Semester</label>
                                            <p class="text-gray-900 font-semibold">{{ $student->semester }}</p>
                                        </div>
                                    @endif
                                    @if($student->student_type)
                                        <div>
                                            <label class="block text-sm font-medium text-gray-500 mb-1">Student Type</label>
                                            <p class="text-gray-900 font-semibold">{{ $student->student_type }}</p>
                                        </div>
                                    @endif
                                    @if($student->section)
                                        <div>
                                            <label class="block text-sm font-medium text-gray-500 mb-1">Section</label>
                                            <p class="text-gray-900 font-semibold">{{ $student->section }}</p>
                                        </div>
                                    @endif
                                @endif
                                
                                <!-- Maiden Name (if applicable) -->
                                @if($student->maiden_last_name || $student->maiden_first_name || $student->maiden_middle_name)
                                    <div class="md:col-span-2 border-t border-gray-200 pt-4 mt-2">
                                        <h4 class="text-sm font-semibold text-gray-700 mb-3">Maiden Name</h4>
                                    </div>
                                    @if($student->maiden_first_name)
                                        <div>
                                            <label class="block text-sm font-medium text-gray-500 mb-1">Maiden First Name</label>
                                            <p class="text-gray-900 font-semibold">{{ $student->maiden_first_name }}</p>
                                        </div>
                                    @endif
                                    @if($student->maiden_last_name)
                                        <div>
                                            <label class="block text-sm font-medium text-gray-500 mb-1">Maiden Last Name</label>
                                            <p class="text-gray-900 font-semibold">{{ $student->maiden_last_name }}</p>
                                        </div>
                                    @endif
                                    @if($student->maiden_middle_name)
                                        <div>
                                            <label class="block text-sm font-medium text-gray-500 mb-1">Maiden Middle Name</label>
                                            <p class="text-gray-900 font-semibold">{{ $student->maiden_middle_name }}</p>
                                        </div>
                                    @endif
                                @endif
                            </div>
                        </div>

                        <!-- Uploaded Credentials -->
                        <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-6">
                            <div class="flex items-center mb-6">
                                <div class="w-10 h-10 bg-green-500 rounded-full flex items-center justify-center mr-3">
                                    <i class="fas fa-file-upload text-white"></i>
                                </div>
                                <h2 class="text-xl font-bold text-gray-900">Uploaded Credentials</h2>
                            </div>
                            
                            @if(!empty($uploadedCredentials))
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    @foreach($uploadedCredentials as $type => $path)
                                        <div class="border border-gray-200 rounded-lg p-4">
                                            <div class="flex items-center justify-between">
                                                <div class="flex items-center">
                                                    <i class="fas fa-file-pdf text-red-500 text-xl mr-3"></i>
                                                    <div>
                                                        <h3 class="font-semibold text-gray-900 capitalize">{{ str_replace('_', ' ', $type) }}</h3>
                                                        <p class="text-sm text-gray-500">PDF Document</p>
                                                    </div>
                                                </div>
                                                <a href="{{ asset('storage/' . $path) }}" target="_blank" class="text-blue-600 hover:text-blue-800">
                                                    <i class="fas fa-external-link-alt"></i>
                                                </a>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-center py-8">
                                    <i class="fas fa-file-upload text-gray-400 text-4xl mb-4"></i>
                                    <p class="text-gray-500">No credentials uploaded yet</p>
                                </div>
                            @endif
                        </div>

                        <!-- Document Requests -->
                        <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-6">
                            <div class="flex items-center mb-6">
                                <div class="w-10 h-10 bg-purple-500 rounded-full flex items-center justify-center mr-3">
                                    <i class="fas fa-file-alt text-white"></i>
                                </div>
                                <h2 class="text-xl font-bold text-gray-900">Document Requests</h2>
                            </div>
                            
                            @if($documentRequests->count() > 0)
                                <div class="space-y-4">
                                    @foreach($documentRequests as $request)
                                        <div class="border border-gray-200 rounded-lg p-4">
                                            <div class="flex items-center justify-between mb-2">
                                                <h3 class="font-semibold text-gray-900">
                                                    @if($request->document_names)
                                                        @if(is_array($request->document_names))
                                                            {{ implode(', ', $request->document_names) }}
                                                        @else
                                                            {{ $request->document_names }}
                                                        @endif
                                                    @else
                                                        Document Request
                                                    @endif
                                                </h3>
                                                <span class="px-3 py-1 rounded-full text-xs font-medium
                                                    @if($request->status === 'completed') bg-green-100 text-green-800
                                                    @elseif($request->status === 'pending') bg-yellow-100 text-yellow-800
                                                    @elseif($request->status === 'rejected') bg-red-100 text-red-800
                                                    @else bg-gray-100 text-gray-800
                                                    @endif">
                                                    {{ ucfirst($request->status) }}
                                                </span>
                                            </div>
                                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                                                <div>
                                                    <span class="text-gray-500">Purpose:</span>
                                                    <p class="font-medium">{{ $request->purpose ?? 'Not specified' }}</p>
                                                </div>
                                                <div>
                                                    <span class="text-gray-500">Quantity:</span>
                                                    <p class="font-medium">{{ $request->quantity ?? '1' }}</p>
                                                </div>
                                                <div>
                                                    <span class="text-gray-500">Requested:</span>
                                                    <p class="font-medium">{{ $request->created_at->format('M d, Y') }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                
                                <!-- Pagination Links -->
                                @if($documentRequests->hasPages())
                                    <div class="mt-6">
                                        {{ $documentRequests->links() }}
                                    </div>
                                @endif
                            @else
                                <div class="text-center py-8">
                                    <i class="fas fa-file-alt text-gray-400 text-4xl mb-4"></i>
                                    <p class="text-gray-500">No document requests yet</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Full PDS Modal -->
    <div id="fullPDSModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-lg shadow-xl max-w-4xl w-full max-h-[90vh] overflow-y-auto">
            <div class="p-6 border-b">
                <div class="flex justify-between items-center">
                    <h3 class="text-xl font-semibold text-gray-900">Full Personal Data Sheet</h3>
                    <button onclick="closeFullPDS()" class="text-gray-400 hover:text-gray-600 text-xl">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
            <div class="p-6">
                <div class="space-y-6">
                    <!-- Personal Information -->
                    <div>
                        <h4 class="text-lg font-semibold text-gray-800 mb-4 pb-2 border-b">Personal Information</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div><label class="block text-sm font-medium text-gray-500 mb-1">First Name</label><p class="text-gray-900 font-semibold">{{ $student->first_name ?? 'Not provided' }}</p></div>
                            <div><label class="block text-sm font-medium text-gray-500 mb-1">Last Name</label><p class="text-gray-900 font-semibold">{{ $student->last_name ?? 'Not provided' }}</p></div>
                            <div><label class="block text-sm font-medium text-gray-500 mb-1">Middle Name</label><p class="text-gray-900 font-semibold">{{ $student->middle_name ?? 'Not provided' }}</p></div>
                            <div><label class="block text-sm font-medium text-gray-500 mb-1">Date of Birth</label><p class="text-gray-900 font-semibold">{{ $student->date_of_birth ?? 'Not provided' }}</p></div>
                            <div><label class="block text-sm font-medium text-gray-500 mb-1">Place of Birth</label><p class="text-gray-900 font-semibold">{{ $student->place_of_birth ?? 'Not provided' }}</p></div>
                            <div><label class="block text-sm font-medium text-gray-500 mb-1">Sex</label><p class="text-gray-900 font-semibold">{{ $student->sex ?? 'Not provided' }}</p></div>
                            <div><label class="block text-sm font-medium text-gray-500 mb-1">Age</label><p class="text-gray-900 font-semibold">{{ $student->age ?? 'Not provided' }}</p></div>
                            <div><label class="block text-sm font-medium text-gray-500 mb-1">Civil Status</label><p class="text-gray-900 font-semibold">{{ $student->civil_status ?? 'Not provided' }}</p></div>
                            @if($student->civil_status === 'Married' && $student->marriage_contract)
                                <div class="md:col-span-2">
                                    <label class="block text-sm font-medium text-gray-500 mb-1">Marriage Certificate</label>
                                    <div class="flex items-center gap-3">
                                        <span class="text-green-600 text-sm"><i class="fas fa-check-circle mr-1"></i>Uploaded</span>
                                        <button type="button" onclick="viewMarriageCertificate()" class="px-3 py-1.5 bg-blue-600 text-white text-xs font-medium rounded hover:bg-blue-700 transition-colors">
                                            <i class="fas fa-eye mr-1"></i>View Marriage Certificate
                                        </button>
                                    </div>
                                </div>
                            @endif
                            <div class="md:col-span-2"><label class="block text-sm font-medium text-gray-500 mb-1">Address</label><p class="text-gray-900 font-semibold">{{ $student->address ?? 'Not provided' }}</p></div>
                            <div class="md:col-span-2"><label class="block text-sm font-medium text-gray-500 mb-1">Complete City/Province Address</label><p class="text-gray-900 font-semibold">{{ $student->city_address ?? 'Not provided' }}</p></div>
                            @if($student->maiden_first_name || $student->maiden_last_name || $student->maiden_middle_name)
                                <div><label class="block text-sm font-medium text-gray-500 mb-1">Maiden First Name</label><p class="text-gray-900 font-semibold">{{ $student->maiden_first_name ?? 'Not provided' }}</p></div>
                                <div><label class="block text-sm font-medium text-gray-500 mb-1">Maiden Last Name</label><p class="text-gray-900 font-semibold">{{ $student->maiden_last_name ?? 'Not provided' }}</p></div>
                                <div><label class="block text-sm font-medium text-gray-500 mb-1">Maiden Middle Name</label><p class="text-gray-900 font-semibold">{{ $student->maiden_middle_name ?? 'Not provided' }}</p></div>
                            @endif
                        </div>
                    </div>

                    <!-- Contact Information -->
                    <div>
                        <h4 class="text-lg font-semibold text-gray-800 mb-4 pb-2 border-b">Contact Information</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div><label class="block text-sm font-medium text-gray-500 mb-1">Email</label><p class="text-gray-900 font-semibold">{{ $student->email ?? 'Not provided' }}</p></div>
                            <div><label class="block text-sm font-medium text-gray-500 mb-1">Phone</label><p class="text-gray-900 font-semibold">{{ $student->phone ?? 'Not provided' }}</p></div>
                        </div>
                    </div>

                    <!-- Family & Emergency Contact -->
                    <div>
                        <h4 class="text-lg font-semibold text-gray-800 mb-4 pb-2 border-b">Family & Emergency Contact</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div><label class="block text-sm font-medium text-gray-500 mb-1">Parent/Spouse Name</label><p class="text-gray-900 font-semibold">{{ $student->parent_spouse ?? 'Not provided' }}</p></div>
                            <div class="md:col-span-2"><label class="block text-sm font-medium text-gray-500 mb-1">Parent/Spouse Address</label><p class="text-gray-900 font-semibold">{{ $student->parent_spouse_address ?? 'Not provided' }}</p></div>
                            <div><label class="block text-sm font-medium text-gray-500 mb-1">Emergency Contact</label><p class="text-gray-900 font-semibold">{{ $student->emergency_contact ?? 'Not provided' }}</p></div>
                            <div><label class="block text-sm font-medium text-gray-500 mb-1">Emergency Telephone</label><p class="text-gray-900 font-semibold">{{ $student->emergency_telephone ?? 'Not provided' }}</p></div>
                        </div>
                    </div>

                    <!-- Educational Background -->
                    <div>
                        <h4 class="text-lg font-semibold text-gray-800 mb-4 pb-2 border-b">Educational Background</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div><label class="block text-sm font-medium text-gray-500 mb-1">Elementary School</label><p class="text-gray-900 font-semibold">{{ $student->elementary_school ?? 'Not provided' }}</p></div>
                            <div class="md:col-span-2"><label class="block text-sm font-medium text-gray-500 mb-1">Elementary Address</label><p class="text-gray-900 font-semibold">{{ $student->elementary_address ?? 'Not provided' }}</p></div>
                            <div><label class="block text-sm font-medium text-gray-500 mb-1">Elementary Year</label><p class="text-gray-900 font-semibold">{{ $student->elementary_year ?? 'Not provided' }}</p></div>
                            <div><label class="block text-sm font-medium text-gray-500 mb-1">High School</label><p class="text-gray-900 font-semibold">{{ $student->high_school_school ?? 'Not provided' }}</p></div>
                            <div class="md:col-span-2"><label class="block text-sm font-medium text-gray-500 mb-1">High School Address</label><p class="text-gray-900 font-semibold">{{ $student->high_school_address ?? 'Not provided' }}</p></div>
                            <div><label class="block text-sm font-medium text-gray-500 mb-1">High School Year</label><p class="text-gray-900 font-semibold">{{ $student->high_school_year ?? 'Not provided' }}</p></div>
                        </div>
                    </div>

                    <!-- Academic Information -->
                    <div>
                        <h4 class="text-lg font-semibold text-gray-800 mb-4 pb-2 border-b">Academic Information</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div><label class="block text-sm font-medium text-gray-500 mb-1">Student Number</label><p class="text-gray-900 font-semibold">{{ $student->student_number ?? 'Not provided' }}</p></div>
                            <div><label class="block text-sm font-medium text-gray-500 mb-1">Course</label><p class="text-gray-900 font-semibold">{{ $student->course ?? 'Not provided' }}</p></div>
                            <div><label class="block text-sm font-medium text-gray-500 mb-1">Year Level</label><p class="text-gray-900 font-semibold">{{ $student->year_level ?? 'Not provided' }}</p></div>
                            <div><label class="block text-sm font-medium text-gray-500 mb-1">Section</label><p class="text-gray-900 font-semibold">{{ $student->section ?? 'Not provided' }}</p></div>
                            <div><label class="block text-sm font-medium text-gray-500 mb-1">School Year</label><p class="text-gray-900 font-semibold">{{ $student->school_year ?? 'Not provided' }}</p></div>
                            <div><label class="block text-sm font-medium text-gray-500 mb-1">Semester</label><p class="text-gray-900 font-semibold">{{ $student->semester ?? 'Not provided' }}</p></div>
                            <div><label class="block text-sm font-medium text-gray-500 mb-1">Student Type</label><p class="text-gray-900 font-semibold">{{ $student->student_type ?? 'Not provided' }}</p></div>
                            <div><label class="block text-sm font-medium text-gray-500 mb-1">Department</label><p class="text-gray-900 font-semibold">{{ $student->department->name ?? 'Not provided' }}</p></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="p-6 border-t flex justify-end">
                <button onclick="closeFullPDS()" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                    Close
                </button>
            </div>
        </div>
    </div>

    <script>
        function showFullPDS() {
            document.getElementById('fullPDSModal').classList.remove('hidden');
        }

        function closeFullPDS() {
            document.getElementById('fullPDSModal').classList.add('hidden');
        }

        // Close modal when clicking outside
        document.getElementById('fullPDSModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeFullPDS();
            }
        });

        // Close modal with Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                if (!document.getElementById('fullPDSModal').classList.contains('hidden')) {
                    closeFullPDS();
                }
                if (document.getElementById('marriageCertificateModal') && !document.getElementById('marriageCertificateModal').classList.contains('hidden')) {
                    closeMarriageCertificateModal();
                }
            }
        });

        // Marriage Certificate Modal Functions
        function viewMarriageCertificate() {
            document.getElementById('marriageCertificateModal').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function closeMarriageCertificateModal() {
            document.getElementById('marriageCertificateModal').classList.add('hidden');
            document.body.style.overflow = '';
        }

        // Close marriage certificate modal on backdrop click
        document.getElementById('marriageCertificateModal')?.addEventListener('click', function(e) {
            if (e.target === this) {
                closeMarriageCertificateModal();
            }
        });
    </script>

    <!-- Marriage Certificate Modal -->
    @if($student->civil_status === 'Married' && $student->marriage_contract)
    <div id="marriageCertificateModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-lg shadow-xl max-w-4xl w-full max-h-[90vh] overflow-hidden">
            <div class="p-4 border-b flex justify-between items-center">
                <h3 class="text-lg font-semibold text-gray-900">
                    <i class="fas fa-file-contract text-pink-600 mr-2"></i>Marriage Certificate
                </h3>
                <button onclick="closeMarriageCertificateModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            <div class="p-4 overflow-auto" style="max-height: calc(90vh - 120px);">
                @php
                    $extension = pathinfo($student->marriage_contract, PATHINFO_EXTENSION);
                @endphp
                @if(in_array(strtolower($extension), ['jpg', 'jpeg', 'png', 'gif']))
                    <img src="{{ asset('storage/' . $student->marriage_contract) }}" alt="Marriage Certificate" class="max-w-full mx-auto">
                @else
                    <iframe src="{{ asset('storage/' . $student->marriage_contract) }}" class="w-full" style="height: 70vh;"></iframe>
                @endif
            </div>
            <div class="p-4 border-t flex justify-end">
                <button onclick="closeMarriageCertificateModal()" class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition-colors">
                    Close
                </button>
            </div>
        </div>
    </div>
    @endif
</body>
</html>
