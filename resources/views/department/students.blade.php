<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@if($department->isNeutral())All Students@else View Students @endif - {{ $department->name }}</title>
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
        <div class="flex-1 ml-64 md:ml-0">
            <!-- Header -->
            <div class="bg-gradient-to-r from-blue-600 to-purple-600 shadow-lg">
                <div class="px-6 py-8">
                    <div class="flex items-center justify-between">
                        <div>
                            <div class="flex items-center mb-2">
                                <!-- Mobile menu button -->
                                <button id="mobile-menu-button" class="md:hidden text-blue-100 hover:text-white mr-4">
                                    <i class="fas fa-bars text-xl"></i>
                                </button>
                                <h1 class="text-3xl font-bold text-white">
                                    @if($department->isNeutral())
                                        All Students
                                    @else
                                        View Students
                                    @endif
                                </h1>
                            </div>
                            <p class="text-blue-100 text-lg">{{ $department->name }} Department</p>
                        </div>
                        <div class="flex items-center space-x-4">
                            <div class="bg-white bg-opacity-20 backdrop-blur-sm rounded-xl px-6 py-4 text-white">
                                <div class="flex items-center">
                                    <div class="w-10 h-10 bg-white bg-opacity-30 rounded-full flex items-center justify-center mr-3">
                                        <i class="fas fa-users text-white"></i>
                                    </div>
                                    <div>
                                        <div class="text-sm opacity-90">Total Students</div>
                                        <div class="text-2xl font-bold">{{ $students->total() }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Content -->
            <div class="p-6">
                @if($students->count() > 0)
                    <!-- Students Grid -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-6">
                        @foreach($students as $student)
                            <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-6 hover:shadow-xl hover:scale-105 transition-all duration-300 group cursor-pointer" data-student-url="{{ route('department.students.show', $student->id) }}" onclick="window.location.href=this.dataset.studentUrl">
                                <!-- Profile Section -->
                                <div class="flex flex-col items-center mb-3">
                                    <!-- Profile Picture -->
                                    <div class="w-20 h-20 bg-gradient-to-br from-blue-100 to-purple-100 rounded-full flex items-center justify-center overflow-hidden mb-4 ring-4 ring-white shadow-lg">
                                        @if($student->profile_picture)
                                            <img src="{{ asset('storage/' . $student->profile_picture) }}" alt="Profile" class="w-full h-full object-cover">
                                        @else
                                            <div class="w-full h-full bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center">
                                                <i class="fas fa-user text-white text-sm"></i>
                                            </div>
                                        @endif
                                    </div>
                                    
                                    <!-- Student Name -->
                                    <h3 class="text-lg font-bold text-gray-900 text-center mb-2 group-hover:text-blue-600 transition-colors">
                                        {{ $student->name ?? ($student->first_name . ' ' . $student->last_name) }}
                                    </h3>
                                    
                                    <!-- Student ID -->
                                    <div class="flex items-center bg-gray-100 rounded-full px-3 py-1 mb-4">
                                        <i class="fas fa-id-card text-gray-500 text-xs mr-1"></i>
                                        <span class="text-sm font-medium text-gray-700">{{ $student->student_id }}</span>
                                    </div>
                                    
                                    @if($department->isNeutral() && $student->department)
                                        <!-- Department Badge (only shown for neutral departments) -->
                                        <div class="flex items-center justify-center bg-blue-100 rounded-full px-3 py-1 mb-4">
                                            <i class="fas fa-building text-blue-600 text-xs mr-1"></i>
                                            <span class="text-sm font-medium text-blue-700 text-center">{{ $student->department->name }}</span>
                                        </div>
                                    @endif
                                </div>

                                <!-- Student Details -->
                                <div class="space-y-2 mb-4">
                                    @if($student->year_level)
                                        <div class="flex items-center text-sm bg-blue-50 rounded-lg p-2">
                                            <div class="w-6 h-6 bg-blue-500 rounded-full flex items-center justify-center mr-2">
                                                <i class="fas fa-graduation-cap text-white text-xs"></i>
                                            </div>
                                            <div>
                                                <div class="text-gray-600 text-xs">Year Level</div>
                                                <div class="font-semibold text-gray-900">{{ $student->year_level }}</div>
                                            </div>
                                        </div>
                                    @endif
                                    
                                    @if($student->course)
                                        <div class="flex items-center text-sm bg-green-50 rounded-lg p-2">
                                            <div class="w-6 h-6 bg-green-500 rounded-full flex items-center justify-center mr-2">
                                                <i class="fas fa-book text-white text-xs"></i>
                                            </div>
                                            <div>
                                                <div class="text-gray-600 text-xs">Course</div>
                                                <div class="font-semibold text-gray-900">{{ $student->course }}</div>
                                            </div>
                                        </div>
                                    @endif
                                    
                                    @if($student->phone)
                                        <div class="flex items-center text-sm bg-purple-50 rounded-lg p-2">
                                            <div class="w-6 h-6 bg-purple-500 rounded-full flex items-center justify-center mr-2">
                                                <i class="fas fa-phone text-white text-xs"></i>
                                            </div>
                                            <div>
                                                <div class="text-gray-600 text-xs">Phone</div>
                                                <div class="font-semibold text-gray-900">{{ $student->phone }}</div>
                                            </div>
                                        </div>
                                    @endif
                                </div>

                                <!-- Stats Section -->
                                <div class="border-t border-gray-200 pt-3">
                                    <div class="flex items-center justify-between mb-2">
                                        <div class="flex items-center text-sm">
                                            <div class="w-5 h-5 bg-orange-100 rounded-full flex items-center justify-center mr-2">
                                                <i class="fas fa-file-alt text-orange-600 text-xs"></i>
                                            </div>
                                            <span class="text-gray-600">{{ $student->documentRequests->count() }} requests</span>
                                        </div>
                                        <div class="text-xs text-gray-500 bg-gray-100 px-2 py-1 rounded-full">
                                            Joined {{ $student->created_at->format('M Y') }}
                                        </div>
                                    </div>
                                    
                                    <!-- Email -->
                                    <div class="text-xs text-gray-500 truncate" title="{{ $student->email }}">
                                        <i class="fas fa-envelope mr-1"></i>
                                        {{ $student->email }}
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Pagination -->
                    @if($students->hasPages())
                        <div class="mt-6 flex justify-center">
                            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-3">
                                {{ $students->links() }}
                            </div>
                        </div>
                    @endif
                @else
                    <!-- Enhanced Empty State -->
                    <div class="text-center py-12">
                        <div class="w-24 h-24 mx-auto mb-4 bg-gradient-to-br from-gray-100 to-gray-200 rounded-full flex items-center justify-center shadow-lg">
                            <i class="fas fa-users text-3xl text-gray-400"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">No Students Found</h3>
                        <p class="text-gray-600 mb-6 max-w-md mx-auto">
                            There are no students assigned to the <span class="font-semibold text-blue-600">{{ $department->name }}</span> department yet.
                        </p>
                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 max-w-md mx-auto">
                            <div class="flex items-center text-blue-800">
                                <i class="fas fa-info-circle mr-2"></i>
                                <span class="text-sm font-medium">Students will appear here once they are assigned to this department.</span>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <script>
        // Mobile menu toggle functionality
        document.addEventListener('DOMContentLoaded', function() {
            const mobileMenuButton = document.getElementById('mobile-menu-button');
            const sidebar = document.getElementById('sidebar');
            
            if (mobileMenuButton && sidebar) {
                mobileMenuButton.addEventListener('click', function() {
                    sidebar.classList.toggle('hidden');
                });
            }
        });
    </script>
</body>
</html>
