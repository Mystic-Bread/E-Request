<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Student Credentials - Registrar Admin</title>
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
        .main-content {
            min-height: 100vh;
            background: transparent !important;
        }
    </style>
</head>
<body class="min-h-screen" style="background: transparent;">
    <div class="flex min-h-screen" style="background: transparent;">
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
                    <h3 class="text-lg font-semibold text-gray-800 mb-2">{{ $admin->name }}</h3>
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
                    
                    <!-- Logout Button -->
                    <li class="pt-4">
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

        <!-- Main Content Area -->
        <div class="flex-1 flex flex-col overflow-hidden md:ml-0">
            <!-- Header -->
            <div class="bg-white shadow-sm border-b border-gray-200 px-6 py-4">
                <div class="flex justify-between items-center">
                    <h1 class="text-lg font-semibold text-gray-900">Student Credentials</h1>
                    <div class="text-sm text-gray-600">
                        Total Students: {{ $users->total() }}
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="flex-1 p-8 overflow-y-auto main-content">
                <!-- Search and Filter -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
                    <form method="GET" action="{{ route('admin.users.credentials.index') }}" class="flex flex-col md:flex-row gap-4">
                        <div class="flex-1">
                            <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Search students by name, email, or student number..." 
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        </div>
                        <div class="flex gap-2">
                            <select name="filter" class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="all" {{ ($filter ?? 'all') === 'all' ? 'selected' : '' }}>All Students</option>
                                <option value="with_credentials" {{ ($filter ?? '') === 'with_credentials' ? 'selected' : '' }}>With Credentials</option>
                                <option value="without_credentials" {{ ($filter ?? '') === 'without_credentials' ? 'selected' : '' }}>Without Credentials</option>
                            </select>
                            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                                <i class="fas fa-search mr-2"></i>Search
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Students Credentials Table -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-4 text-left text-sm font-medium text-gray-500 uppercase tracking-wider">Student</th>
                                    <th class="px-6 py-4 text-left text-sm font-medium text-gray-500 uppercase tracking-wider">Contact</th>
                                    <th class="px-6 py-4 text-left text-sm font-medium text-gray-500 uppercase tracking-wider">Credentials Status</th>
                                    <th class="px-6 py-4 text-left text-sm font-medium text-gray-500 uppercase tracking-wider">Uploaded Files</th>
                                    <th class="px-6 py-4 text-left text-sm font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($users as $user)
                                    @php
                                        $uploadedFiles = $user->uploaded_credentials ? json_decode($user->uploaded_credentials, true) : [];
                                        $requiredTypes = ['2x2-id', 'birth-certificate', 'good-moral', 'form-138'];
                                        $hasCredentials = !empty($uploadedFiles) && count(array_intersect_key($uploadedFiles, array_flip($requiredTypes))) === 4;
                                        $fileCount = count($uploadedFiles);
                                    @endphp
                                    <tr class="hover:bg-blue-50 cursor-pointer transition-colors duration-200" onclick="window.location.href='{{ route('admin.users.credentials', $user) }}'">
                                        <td class="px-6 py-5 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <div class="w-12 h-12 bg-gray-300 rounded-full flex items-center justify-center mr-4 overflow-hidden">
                                                    @if($user->profile_picture)
                                                        <img src="{{ asset('storage/' . $user->profile_picture) }}" alt="Profile Picture" class="w-full h-full object-cover">
                                                    @else
                                                        <i class="fas fa-user text-gray-600 text-lg"></i>
                                                    @endif
                                                </div>
                                                <div>
                                                    <div class="text-base font-medium text-gray-900">{{ $user->name }}</div>
                                                    <div class="text-base text-gray-500">{{ $user->student_number ?? 'No student number' }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-5 whitespace-nowrap">
                                            <div class="text-base text-gray-900">{{ $user->email }}</div>
                                            <div class="text-base text-gray-500">{{ $user->phone ?? 'No contact number' }}</div>
                                        </td>
                                        <td class="px-6 py-5 whitespace-nowrap">
                                            @if($hasCredentials)
                                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                                                    <i class="fas fa-check-circle mr-2"></i>
                                                    Complete
                                                </span>
                                            @else
                                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-yellow-100 text-yellow-800">
                                                    <i class="fas fa-exclamation-triangle mr-2"></i>
                                                    Incomplete
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-5 whitespace-nowrap">
                                            <div class="text-base text-gray-900">{{ $fileCount }} files uploaded</div>
                                            @if($fileCount > 0)
                                                <div class="text-sm text-gray-500">
                                                    @foreach($uploadedFiles as $type => $file)
                                                        @php
                                                            $credentialTitles = [
                                                                '2x2-id' => '2X2 ID',
                                                                'birth-certificate' => 'Birth Certificate',
                                                                'good-moral' => 'Good Moral',
                                                                'form-138' => 'Form 138'
                                                            ];
                                                            $title = $credentialTitles[$type] ?? ucfirst(str_replace('-', ' ', $type));
                                                        @endphp
                                                        <span class="inline-block bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded mr-1 mb-1">
                                                            {{ $title }}
                                                        </span>
                                                    @endforeach
                                                </div>
                                            @else
                                                <div class="text-sm text-gray-500">No files uploaded</div>
                                            @endif
                                        </td>
                                        <td class="px-6 py-5 whitespace-nowrap text-base font-medium">
                                            <div class="flex space-x-3" onclick="event.stopPropagation()">
                                                <a href="{{ route('admin.users.credentials', $user) }}" class="text-blue-600 hover:text-blue-900 text-lg" title="View Credentials">
                                                    <i class="fas fa-id-card"></i>
                                                </a>
                                                <a href="{{ route('admin.users.show', $user) }}" class="text-green-600 hover:text-green-900 text-lg" title="View Profile">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-6 py-4 text-center text-gray-500">
                                            No students found.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Pagination -->
                @if($users->hasPages())
                    <div class="mt-6">
                        {{ $users->links() }}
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

        if (mobileMenuButton) {
            mobileMenuButton.addEventListener('click', () => {
                sidebar.classList.toggle('-translate-x-full');
                if (mobileOverlay) mobileOverlay.classList.toggle('hidden');
            });
        }

        if (mobileOverlay) {
            mobileOverlay.addEventListener('click', () => {
                sidebar.classList.add('-translate-x-full');
                mobileOverlay.classList.add('hidden');
            });
        }
    </script>
</body>
</html>
