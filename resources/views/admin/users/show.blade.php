<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Student Details - Registrar Admin</title>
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
                        <a href="{{ route('admin.users.index') }}" class="sidebar-active flex items-center px-4 py-3 text-gray-800 rounded-lg hover:bg-gray-100 transition-colors">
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
                    <h1 class="text-lg font-semibold text-gray-900">Student Details</h1>
                    <div class="flex space-x-2">
                        <a href="{{ route('admin.users.edit', $user) }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                            <i class="fas fa-edit mr-2"></i>Edit Student
                        </a>
                        <a href="{{ route('admin.users.index') }}" class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition-colors">
                            <i class="fas fa-arrow-left mr-2"></i>Back to Students
                        </a>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="flex-1 p-8 overflow-y-auto main-content">
                <!-- Student Information -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                    <!-- Basic Information -->
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4 border-b border-gray-200 pb-2">Basic Information</h3>
                        <div class="space-y-3">
                            <div>
                                <label class="text-sm font-medium text-gray-700">Full Name</label>
                                <p class="text-gray-900">{{ $user->name }}</p>
                            </div>
                            <div>
                                <label class="text-sm font-medium text-gray-700">Email Address</label>
                                <p class="text-gray-900">{{ $user->email }}</p>
                            </div>
                            <div>
                                <label class="text-sm font-medium text-gray-700">Student Number</label>
                                <p class="text-gray-900">{{ $user->student_number ?? 'Not provided' }}</p>
                            </div>
                            <div>
                                <label class="text-sm font-medium text-gray-700">Contact Number</label>
                                <p class="text-gray-900">{{ $user->phone ?? 'Not provided' }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Personal Details -->
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4 border-b border-gray-200 pb-2">Personal Details</h3>
                        <div class="space-y-3">
                            <div>
                                <label class="text-sm font-medium text-gray-700">Surname</label>
                                <p class="text-gray-900">{{ $user->last_name ?? 'Not provided' }}</p>
                            </div>
                            <div>
                                <label class="text-sm font-medium text-gray-700">First Name</label>
                                <p class="text-gray-900">{{ $user->first_name ?? 'Not provided' }}</p>
                            </div>
                            <div>
                                <label class="text-sm font-medium text-gray-700">Middle Name</label>
                                <p class="text-gray-900">{{ $user->middle_name ?? 'Not provided' }}</p>
                            </div>
                            <div>
                                <label class="text-sm font-medium text-gray-700">Course/Program</label>
                                <p class="text-gray-900">{{ $user->course ?? 'Not provided' }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Extended Personal Information -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                    <!-- Birth & Personal Info -->
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4 border-b border-gray-200 pb-2">Birth & Personal Information</h3>
                        <div class="space-y-3">
                            <div>
                                <label class="text-sm font-medium text-gray-700">Date of Birth</label>
                                <p class="text-gray-900">{{ $user->date_of_birth ? \Carbon\Carbon::parse($user->date_of_birth)->format('M d, Y') : 'Not provided' }}</p>
                            </div>
                            <div>
                                <label class="text-sm font-medium text-gray-700">Place of Birth</label>
                                <p class="text-gray-900">{{ $user->place_of_birth ?? 'Not provided' }}</p>
                            </div>
                            <div>
                                <label class="text-sm font-medium text-gray-700">Sex</label>
                                <p class="text-gray-900">{{ $user->sex ?? 'Not provided' }}</p>
                            </div>
                            <div>
                                <label class="text-sm font-medium text-gray-700">Age</label>
                                <p class="text-gray-900">{{ $user->age ?? 'Not provided' }}</p>
                            </div>
                            <div>
                                <label class="text-sm font-medium text-gray-700">Civil Status</label>
                                <p class="text-gray-900">{{ $user->civil_status ?? 'Not provided' }}</p>
                            </div>
                        </div>
                        
                        @if($user->civil_status === 'Married' && $user->marriage_contract)
                            <div class="mt-4 pt-4 border-t border-gray-200">
                                <label class="text-sm font-medium text-gray-700 block mb-2">Marriage Certificate</label>
                                <div class="flex items-center gap-3">
                                    <span class="text-green-600 text-sm"><i class="fas fa-check-circle mr-1"></i>Uploaded</span>
                                    <button type="button" onclick="viewMarriageCertificate()" class="px-3 py-1.5 bg-blue-600 text-white text-xs font-medium rounded hover:bg-blue-700 transition-colors">
                                        <i class="fas fa-eye mr-1"></i>View Marriage Certificate
                                    </button>
                                </div>
                            </div>
                        @endif
                    </div>

                    <!-- Address Information -->
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4 border-b border-gray-200 pb-2">Address Information</h3>
                        <div class="space-y-3">
                            <div>
                                <label class="text-sm font-medium text-gray-700">Home Address</label>
                                <p class="text-gray-900">{{ $user->address ?? 'Not provided' }}</p>
                            </div>
                            <div>
                                <label class="text-sm font-medium text-gray-700">Complete City/Province Address</label>
                                <p class="text-gray-900">{{ $user->city_address ?? 'Not provided' }}</p>
                            </div>
                            <div>
                                <label class="text-sm font-medium text-gray-700">Parent/Spouse Name</label>
                                <p class="text-gray-900">{{ $user->parent_spouse ?? 'Not provided' }}</p>
                            </div>
                            <div>
                                <label class="text-sm font-medium text-gray-700">Parent/Spouse Address</label>
                                <p class="text-gray-900">{{ $user->parent_spouse_address ?? 'Not provided' }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Emergency Contact & Academic Information -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                    <!-- Emergency Contact -->
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4 border-b border-gray-200 pb-2">Emergency Contact</h3>
                        <div class="space-y-3">
                            <div>
                                <label class="text-sm font-medium text-gray-700">Emergency Contact Person</label>
                                <p class="text-gray-900">{{ $user->emergency_contact ?? 'Not provided' }}</p>
                            </div>
                            <div>
                                <label class="text-sm font-medium text-gray-700">Emergency Telephone</label>
                                <p class="text-gray-900">{{ $user->emergency_telephone ?? 'Not provided' }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Academic Information -->
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4 border-b border-gray-200 pb-2">Academic Information</h3>
                        <div class="space-y-3">
                            <div>
                                <label class="text-sm font-medium text-gray-700">Year Level</label>
                                <p class="text-gray-900">{{ $user->year_level ?? 'Not provided' }}</p>
                            </div>
                            <div>
                                <label class="text-sm font-medium text-gray-700">Section</label>
                                <p class="text-gray-900">{{ $user->section ?? 'Not provided' }}</p>
                            </div>
                            <div>
                                <label class="text-sm font-medium text-gray-700">School Year</label>
                                <p class="text-gray-900">{{ $user->school_year ?? 'Not provided' }}</p>
                            </div>
                            <div>
                                <label class="text-sm font-medium text-gray-700">Semester</label>
                                <p class="text-gray-900">{{ $user->semester ?? 'Not provided' }}</p>
                            </div>
                            <div>
                                <label class="text-sm font-medium text-gray-700">Student Type</label>
                                <p class="text-gray-900">{{ $user->student_type ?? 'Not provided' }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Educational Background -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                    <!-- Elementary Education -->
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4 border-b border-gray-200 pb-2">Elementary Education</h3>
                        <div class="space-y-3">
                            <div>
                                <label class="text-sm font-medium text-gray-700">Elementary School</label>
                                <p class="text-gray-900">{{ $user->elementary_school ?? 'Not provided' }}</p>
                            </div>
                            <div>
                                <label class="text-sm font-medium text-gray-700">Elementary School Address</label>
                                <p class="text-gray-900">{{ $user->elementary_address ?? 'Not provided' }}</p>
                            </div>
                            <div>
                                <label class="text-sm font-medium text-gray-700">Year Graduated</label>
                                <p class="text-gray-900">{{ $user->elementary_year ?? 'Not provided' }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- High School Education -->
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4 border-b border-gray-200 pb-2">High School Education</h3>
                        <div class="space-y-3">
                            <div>
                                <label class="text-sm font-medium text-gray-700">High School</label>
                                <p class="text-gray-900">{{ $user->high_school_school ?? 'Not provided' }}</p>
                            </div>
                            <div>
                                <label class="text-sm font-medium text-gray-700">High School Address</label>
                                <p class="text-gray-900">{{ $user->high_school_address ?? 'Not provided' }}</p>
                            </div>
                            <div>
                                <label class="text-sm font-medium text-gray-700">Year Graduated</label>
                                <p class="text-gray-900">{{ $user->high_school_year ?? 'Not provided' }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Maiden Name (if applicable) -->
                @if($user->maiden_last_name || $user->maiden_first_name || $user->maiden_middle_name)
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4 border-b border-gray-200 pb-2">Maiden Name</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="text-sm font-medium text-gray-700">Maiden Last Name</label>
                            <p class="text-gray-900">{{ $user->maiden_last_name ?? 'Not provided' }}</p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-700">Maiden First Name</label>
                            <p class="text-gray-900">{{ $user->maiden_first_name ?? 'Not provided' }}</p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-700">Maiden Middle Name</label>
                            <p class="text-gray-900">{{ $user->maiden_middle_name ?? 'Not provided' }}</p>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Credentials Status -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4 border-b border-gray-200 pb-2">Uploaded Credentials</h3>
                    
                    @if(!empty($uploadedFiles))
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                            @php
                                $requiredTypes = ['2x2-id', 'birth-certificate', 'good-moral', 'form-138'];
                            @endphp
                            @foreach($requiredTypes as $type)
                                <div class="border border-gray-200 rounded-lg p-4">
                                    @if(isset($uploadedFiles[$type]))
                                        <div class="flex items-center mb-2">
                                            <i class="fas fa-check-circle text-green-600 mr-2"></i>
                                            <span class="text-sm font-medium text-green-800">{{ ucfirst(str_replace('-', ' ', $type)) }}</span>
                                        </div>
                                        @php
                                            $fileExtension = strtolower(pathinfo($uploadedFiles[$type], PATHINFO_EXTENSION));
                                            $imageUrl = asset('storage/' . $uploadedFiles[$type]);
                                        @endphp
                                        @if(in_array($fileExtension, ['jpg', 'jpeg', 'png', 'gif']))
                                            <a href="{{ route('admin.users.credentials', $user) }}" class="block mt-2 cursor-pointer hover:opacity-80 transition-opacity">
                                                <img src="{{ $imageUrl }}" alt="{{ ucfirst(str_replace('-', ' ', $type)) }} Preview" 
                                                     class="w-full h-20 object-cover rounded-md border border-gray-200">
                                                <div class="text-xs text-blue-600 mt-1 text-center">Click to view</div>
                                            </a>
                                        @else
                                            <a href="{{ route('admin.users.credentials', $user) }}" class="block mt-2 cursor-pointer hover:opacity-80 transition-opacity">
                                                <div class="text-xs text-gray-600 truncate mt-1 hover:text-blue-600 transition-colors">{{ basename($uploadedFiles[$type]) }}</div>
                                                <div class="text-xs text-blue-600 mt-1 text-center">Click to view</div>
                                            </a>
                                        @endif
                                    @else
                                        <div class="flex items-center">
                                            <i class="fas fa-times-circle text-red-500 mr-2"></i>
                                            <span class="text-sm font-medium text-gray-600">{{ ucfirst(str_replace('-', ' ', $type)) }}</span>
                                        </div>
                                        <div class="text-xs text-gray-500 mt-1">Not uploaded</div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8">
                            <i class="fas fa-file-upload text-gray-400 text-4xl mb-4"></i>
                            <p class="text-gray-600">No credentials uploaded yet</p>
                        </div>
                    @endif
                </div>

                <!-- Account Information -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mt-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4 border-b border-gray-200 pb-2">Account Information</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="text-sm font-medium text-gray-700">Account Status</label>
                            <p class="text-gray-900">Active</p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-700">Member Since</label>
                            <p class="text-gray-900">{{ $user->created_at->format('M d, Y') }}</p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-700">Last Updated</label>
                            <p class="text-gray-900">{{ $user->updated_at->format('M d, Y') }}</p>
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

    <!-- Credential View Modal -->
    <div id="credentialModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="bg-white rounded-lg shadow-xl max-w-4xl max-h-[90vh] w-full">
                <!-- Modal Header -->
                <div class="flex items-center justify-between p-6 border-b border-gray-200">
                    <h3 id="modalTitle" class="text-lg font-semibold text-gray-800"></h3>
                    <button onclick="closeCredentialModal()" class="text-gray-400 hover:text-gray-600 transition-colors">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
                
                <!-- Modal Content -->
                <div class="p-6">
                    <div id="modalContent" class="text-center">
                        <!-- Content will be loaded here -->
                    </div>
                </div>
                
                <!-- Modal Footer -->
                <div class="flex items-center justify-between p-6 border-t border-gray-200">
                    <div class="flex space-x-3">
                        <button id="downloadBtn" onclick="downloadCredential()" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                            <i class="fas fa-download mr-2"></i>Download
                        </button>
                        <button onclick="openCredentialInNewTab()" class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition-colors">
                            <i class="fas fa-external-link-alt mr-2"></i>Open in New Tab
                        </button>
                    </div>
                    <button onclick="closeCredentialModal()" class="bg-gray-300 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-400 transition-colors">
                        Close
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        let currentCredentialUrl = '';
        
        function openCredentialModal(url, title, type) {
            currentCredentialUrl = url;
            document.getElementById('modalTitle').textContent = title;
            document.getElementById('downloadBtn').style.display = 'inline-flex';
            
            const modalContent = document.getElementById('modalContent');
            
            if (type === 'image') {
                modalContent.innerHTML = `
                    <img src="${url}" alt="${title}" class="max-w-full max-h-[60vh] mx-auto rounded-lg shadow-lg">
                `;
            } else {
                modalContent.innerHTML = `
                    <div class="space-y-4">
                        <div class="text-gray-600">
                            <i class="fas fa-file-pdf text-4xl text-red-500 mb-2"></i>
                            <p class="text-lg font-medium">${title}</p>
                            <p class="text-sm text-gray-500">PDF Document</p>
                        </div>
                        <div class="bg-gray-50 rounded-lg p-4">
                            <p class="text-sm text-gray-600">This is a PDF document. Click "Open in New Tab" to view the full document or "Download" to save it to your device.</p>
                        </div>
                    </div>
                `;
            }
            
            document.getElementById('credentialModal').classList.remove('hidden');
        }
        
        function closeCredentialModal() {
            document.getElementById('credentialModal').classList.add('hidden');
            currentCredentialUrl = '';
        }
        
        function downloadCredential() {
            if (currentCredentialUrl) {
                const link = document.createElement('a');
                link.href = currentCredentialUrl;
                link.download = '';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            }
        }
        
        function openCredentialInNewTab() {
            if (currentCredentialUrl) {
                window.open(currentCredentialUrl, '_blank');
            }
        }
        
        // Close modal when clicking outside
        document.getElementById('credentialModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeCredentialModal();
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

        // Close modals on escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeCredentialModal();
                closeMarriageCertificateModal();
            }
        });
    </script>

    <!-- Marriage Certificate Modal -->
    @if($user->civil_status === 'Married' && $user->marriage_contract)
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
                    $extension = pathinfo($user->marriage_contract, PATHINFO_EXTENSION);
                @endphp
                @if(in_array(strtolower($extension), ['jpg', 'jpeg', 'png', 'gif']))
                    <img src="{{ asset('storage/' . $user->marriage_contract) }}" alt="Marriage Certificate" class="max-w-full mx-auto">
                @else
                    <iframe src="{{ asset('storage/' . $user->marriage_contract) }}" class="w-full" style="height: 70vh;"></iframe>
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
