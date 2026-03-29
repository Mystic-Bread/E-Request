<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>E-Request Admin - Request Details</title>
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

            <!-- User Profile Section -->
            <div class="p-6 border-b border-gray-200">
                <div class="flex flex-col items-center">
                    <!-- Profile Picture -->
                    <div class="w-20 h-20 bg-gray-300 rounded-full mb-3 flex items-center justify-center overflow-hidden">
                        @if(Auth::guard('registrar_admin')->user()->profile_picture)
                            <img src="{{ asset('storage/' . Auth::guard('registrar_admin')->user()->profile_picture) }}" alt="Profile Picture" class="w-full h-full object-cover">
                        @else
                            <i class="fas fa-user text-2xl text-gray-600"></i>
                        @endif
                    </div>
                    <!-- User Name -->
                    <h3 class="text-lg font-semibold text-gray-800 mb-2">{{ Auth::guard('registrar_admin')->user()->name }}</h3>
                    <!-- Admin Badge -->
                    <div class="text-black px-3 py-1 rounded-full text-sm font-medium" style="background-color: #ffc300 !important;">
                        Registrar Admin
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
                        <a href="{{ route('admin.document-requests.index') }}" class="flex items-center px-4 py-3 text-white rounded-lg transition-colors sidebar-active" style="background-color: #023e8a;">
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
                    <a href="{{ route('admin.document-requests.index') }}" class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition-colors">
                        <i class="fas fa-arrow-left mr-2"></i>Back to Requests
                    </a>
                </div>
            </div>

            <!-- Main Content -->
            <div class="flex-1 p-8 overflow-y-auto main-content">
                <!-- Page Header -->
                <div class="mb-8">
                    <h2 class="text-3xl font-bold text-gray-900 mb-2">REQUEST DETAILS</h2>
                    <p class="text-gray-600">View complete information about this document request.</p>
                </div>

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

                <!-- Request Details -->
                <div class="space-y-6">
                    <!-- Request Information -->
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Request Information</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Request Number</label>
                                <p class="text-sm text-gray-900">{{ $documentRequest->request_number ?? 'N/A' }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Status</label>
                                <span class="inline-block px-3 py-1 text-sm font-medium rounded-full
                                    @if($documentRequest->status === 'approved') bg-green-100 text-green-800
                                    @elseif($documentRequest->status === 'rejected') bg-red-100 text-red-800
                                    @elseif($documentRequest->status === 'cleared') bg-blue-100 text-blue-800
                                    @else bg-yellow-100 text-yellow-800 @endif">
                                    {{ ucfirst($documentRequest->status) }}
                                </span>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Submitted Date</label>
                                <p class="text-sm text-gray-900">{{ $documentRequest->created_at->format('M d, Y H:i') }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Last Updated</label>
                                <p class="text-sm text-gray-900">{{ $documentRequest->updated_at->format('M d, Y H:i') }}</p>
                            </div>
                            @if($documentRequest->or_number)
                            <div class="bg-green-50 border-2 border-green-500 rounded-lg p-3">
                                <label class="block text-sm font-medium text-green-800">Official Receipt (OR) Number</label>
                                <p class="text-lg font-bold text-green-700">{{ $documentRequest->or_number }}</p>
                            </div>
                            @endif
                            @if($documentRequest->payment_amount && $documentRequest->payment_amount > 0)
                            <div class="bg-blue-50 border-2 border-blue-500 rounded-lg p-3">
                                <label class="block text-sm font-medium text-blue-800">Payment Amount</label>
                                <p class="text-lg font-bold text-blue-700">₱{{ number_format($documentRequest->payment_amount, 2) }}</p>
                            </div>
                            @endif
                        </div>
                    </div>

                    <!-- Student Information -->
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Student Information</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Name</label>
                                <p class="text-sm text-gray-900">{{ $documentRequest->first_name ?? 'N/A' }} {{ $documentRequest->middle_initial ?? '' }} {{ $documentRequest->surname ?? 'N/A' }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Email</label>
                                <p class="text-sm text-gray-900">{{ $documentRequest->email ?? 'N/A' }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Student Number</label>
                                <p class="text-sm text-gray-900">{{ $documentRequest->student_number ?? 'N/A' }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Course/Program</label>
                                <p class="text-sm text-gray-900">{{ $documentRequest->course_program ?? 'N/A' }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Contact Number</label>
                                <p class="text-sm text-gray-900">{{ $documentRequest->contact_no ?? 'N/A' }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Requested Documents -->
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-semibold text-gray-800">Requested Documents</h3>
                            @if($documentRequest->status === 'pending')
                                <span class="px-3 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                    <i class="fas fa-clock mr-1"></i>Pending
                                </span>
                            @elseif($documentRequest->status === 'approved' || $documentRequest->status === 'approved_scheduled')
                                <span class="px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    <i class="fas fa-check-circle mr-1"></i>Approved
                                </span>
                            @elseif($documentRequest->status === 'rejected')
                                <span class="px-3 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                    <i class="fas fa-times-circle mr-1"></i>Rejected
                                </span>
                            @endif
                        </div>
                        @if($documentRequest->requested_documents && count($documentRequest->requested_documents) > 0)
                            <div class="flex flex-wrap gap-2">
                                @foreach($documentRequest->document_names as $documentName)
                                    <span class="inline-block bg-blue-100 text-blue-800 text-sm px-3 py-1 rounded-full">
                                        {{ $documentName }}
                                    </span>
                                @endforeach
                            </div>
                        @else
                            <p class="text-gray-500">No documents requested</p>
                        @endif
                    </div>

                    <!-- Clearance Files -->
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Clearance Files</h3>
                        @if($documentRequest->clearanceUploads->count() > 0)
                            <div class="space-y-4">
                                @foreach($documentRequest->clearanceUploads as $clearance)
                                    <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                                        <div class="flex items-center justify-between mb-3">
                                            <div>
                                                <h5 class="text-md font-semibold text-gray-800">{{ $clearance->file_name }}</h5>
                                                <p class="text-sm text-gray-600">Uploaded: {{ $clearance->created_at->format('M d, Y H:i') }}</p>
                                                <p class="text-xs text-gray-500">Size: {{ number_format($clearance->file_size / 1024, 2) }} KB</p>
                                            </div>
                                            <div class="flex items-center space-x-3">
                                                @php
                                                    // Get department approvals for this document request (excluding cashier)
                                                    $deptApprovals = $documentRequest->departmentApprovals->filter(function($approval) {
                                                        $dept = $approval->departmentAccount->department ?? null;
                                                        if (!$dept) return false;
                                                        $deptCode = strtoupper(trim($dept->code ?? ''));
                                                        $deptName = strtolower(trim($dept->name ?? ''));
                                                        return !in_array($deptCode, ['CASHIER', 'CASH']) && !str_contains($deptName, 'cashier');
                                                    });
                                                    $approvedDepts = $deptApprovals->where('status', 'approved');
                                                @endphp
                                                @if($approvedDepts->count() > 0)
                                                    <div class="flex flex-wrap gap-1">
                                                        @foreach($approvedDepts as $deptApproval)
                                                            <span class="px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                                Approved by {{ $deptApproval->departmentAccount->name ?? 'Unknown' }} ({{ $deptApproval->departmentAccount->department->name ?? 'Department' }})
                                                            </span>
                                                        @endforeach
                                                    </div>
                                                @else
                                                    <span class="px-3 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                                        Pending
                                                    </span>
                                                @endif
                                                <a href="{{ asset('storage/' . $clearance->file_path) }}" target="_blank" 
                                                   class="bg-blue-600 text-white px-3 py-1 rounded text-sm hover:bg-blue-700 transition-colors">
                                                    <i class="fas fa-eye mr-1"></i>View
                                                </a>
                                                <a href="{{ asset('storage/' . $clearance->file_path) }}" download
                                                   class="bg-green-600 text-white px-3 py-1 rounded text-sm hover:bg-green-700 transition-colors">
                                                    <i class="fas fa-download mr-1"></i>Download
                                                </a>
                                            </div>
                                        </div>
                                        
                                        @if($clearance->admin_notes)
                                            <div class="mt-3 p-3 bg-gray-100 rounded-lg">
                                                <h6 class="text-sm font-semibold text-gray-700 mb-1">Admin Notes:</h6>
                                                <p class="text-sm text-gray-600">{{ $clearance->admin_notes }}</p>
                                            </div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-gray-500">No clearance files uploaded</p>
                        @endif
                    </div>

                    <!-- Department Approvals -->
                    @if($documentRequest->departmentApprovals->count() > 0)
                        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                            <h3 class="text-lg font-semibold text-gray-800 mb-4">Department Approvals</h3>
                            <div class="space-y-3">
                                @foreach($documentRequest->departmentApprovals as $approval)
                                    <div class="flex items-center justify-between p-3 bg-gray-50 border border-gray-200 rounded-lg">
                                        <div class="flex items-center space-x-3">
                                            <div class="flex items-center">
                                                @if($approval->departmentAccount->department->isNeutral())
                                                    <i class="fas fa-globe text-purple-600 mr-2"></i>
                                                    <span class="text-sm font-medium text-purple-700">{{ $approval->departmentAccount->department->name }}</span>
                                                    <span class="text-xs text-purple-600 ml-1">(Neutral)</span>
                                                @else
                                                    <i class="fas fa-graduation-cap text-green-600 mr-2"></i>
                                                    <span class="text-sm font-medium text-green-700">{{ $approval->departmentAccount->department->name }}</span>
                                                    <span class="text-xs text-green-600 ml-1">(Academic)</span>
                                                @endif
                                            </div>
                                            <span class="text-sm text-gray-600">by {{ $approval->departmentAccount->name }}</span>
                                        </div>
                                        <div class="flex items-center space-x-2">
                                            <span class="px-2 py-1 rounded-full text-xs font-medium
                                                @if($approval->status === 'approved') bg-green-100 text-green-800
                                                @else bg-red-100 text-red-800 @endif">
                                                {{ ucfirst($approval->status) }}
                                            </span>
                                            <span class="text-xs text-gray-500">{{ $approval->created_at->format('M d, Y H:i') }}</span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            
                            <!-- Summary -->
                            @php
                                $approvalsCount = $documentRequest->departmentApprovals->where('status', 'approved')->count();
                                $rejectionsCount = $documentRequest->departmentApprovals->where('status', 'rejected')->count();
                            @endphp
                            <div class="mt-4 p-3 bg-blue-50 border border-blue-200 rounded-lg">
                                <div class="flex items-center justify-between">
                                    <span class="text-sm font-medium text-blue-800">Total Department Decisions:</span>
                                    <div class="flex items-center space-x-4">
                                        <span class="text-sm text-green-700">
                                            <i class="fas fa-check-circle mr-1"></i>{{ $approvalsCount }} Approved
                                        </span>
                                        <span class="text-sm text-red-700">
                                            <i class="fas fa-times-circle mr-1"></i>{{ $rejectionsCount }} Rejected
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Admin/Cashier Notes -->
                    @if($documentRequest->admin_notes)
                        @php
                            $notes = $documentRequest->admin_notes;
                            // Check if it's a cashier note and format accordingly
                            if (str_starts_with($notes, 'Cashier Notes:')) {
                                $noteTitle = 'Cashier Notes';
                                $noteContent = trim(str_replace('Cashier Notes:', '', $notes));
                            } else {
                                $noteTitle = 'Admin Notes';
                                $noteContent = $notes;
                            }
                        @endphp
                        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                            <h3 class="text-lg font-semibold text-gray-800 mb-4">{{ $noteTitle }}</h3>
                            <p class="text-sm text-gray-600">{{ $noteContent }}</p>
                        </div>
                    @endif

                    <!-- Action Buttons -->
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Actions</h3>
                        <div class="flex flex-wrap gap-3">
                            @if($documentRequest->status === 'pending')
                                <button onclick="approveAndSchedule({{ $documentRequest->id }})" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition-colors flex items-center text-sm">
                                    <i class="fas fa-check mr-2"></i>Approve and Schedule Time
                                </button>
                                <button onclick="rejectRequestAndClearance({{ $documentRequest->id }})" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition-colors flex items-center text-sm">
                                    <i class="fas fa-times mr-2"></i>Reject
                                </button>
                            @elseif($documentRequest->status === 'approved' && $documentRequest->pickup_date)
                                <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-4">
                                    <div class="flex items-center">
                                        <i class="fas fa-calendar-check text-green-600 mr-2"></i>
                                        <span class="text-green-800 font-medium">Pickup Scheduled</span>
                                    </div>
                                    <p class="text-sm text-green-700 mt-1">
                                        Pickup: {{ $documentRequest->pickup_date->format('M d, Y \a\t g:i A') }}
                                    </p>
                                </div>
                                <button onclick="markAsCleared({{ $documentRequest->id }})" class="bg-blue-600 text-white px-2 py-0.5 rounded-md hover:bg-blue-700 transition-colors flex items-center text-xs h-8">
                                    <i class="fas fa-check-circle mr-1 text-xs"></i>
                                    <span>Mark as Cleared</span>
                                </button>
                            @elseif($documentRequest->status === 'approved' && !$documentRequest->pickup_date)
                                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                                    <div class="flex items-center">
                                        <i class="fas fa-exclamation-triangle text-yellow-600 mr-2"></i>
                                        <span class="text-yellow-800 font-medium">Approved - Pickup Not Scheduled</span>
                                    </div>
                                    <p class="text-sm text-yellow-700 mt-1">
                                        This request was approved but pickup has not been scheduled yet.
                                    </p>
                                </div>
                            @elseif($documentRequest->status === 'cleared')
                                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                                    <div class="flex items-center">
                                        <i class="fas fa-check-circle text-blue-600 mr-2"></i>
                                        <span class="text-blue-800 font-medium">Payment Cleared - Document Ready</span>
                                    </div>
                                    <p class="text-sm text-blue-700 mt-1">
                                        Payment has been received and the document is ready for pickup.
                                    </p>
                                    @if($documentRequest->pickup_date)
                                        <p class="text-sm text-blue-600 mt-2">
                                            <strong>Scheduled Pickup:</strong> {{ $documentRequest->pickup_date->format('M d, Y \a\t g:i A') }}
                                        </p>
                                    @endif
                                </div>
                            @elseif($documentRequest->status === 'rejected')
                                <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                                    <div class="flex items-center">
                                        <i class="fas fa-times-circle text-red-600 mr-2"></i>
                                        <span class="text-red-800 font-medium">Request Rejected</span>
                                    </div>
                                    <p class="text-sm text-red-700 mt-1">
                                        This request has been rejected and cannot be processed further.
                                    </p>
                                    @if($documentRequest->admin_notes)
                                        <div class="mt-3 p-3 bg-red-100 rounded-lg">
                                            <h6 class="text-sm font-semibold text-red-800 mb-1">Rejection Reason:</h6>
                                            <p class="text-sm text-red-700">{{ $documentRequest->admin_notes }}</p>
                                        </div>
                                    @endif
                                </div>
                            @else
                                <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                                    <div class="flex items-center">
                                        <i class="fas fa-info-circle text-gray-600 mr-2"></i>
                                        <span class="text-gray-800 font-medium">Status: {{ ucfirst($documentRequest->status) }}</span>
                                    </div>
                                </div>
                            @endif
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


        function approveAndSchedule(requestId) {
            document.getElementById('approveAndScheduleModal').classList.remove('hidden');
            document.getElementById('approveAndScheduleForm').action = '{{ route("admin.document-requests.approve-and-schedule", ":id") }}'.replace(':id', requestId);
        }

        function rejectRequestAndClearance(requestId) {
            document.getElementById('rejectRequestModal').classList.remove('hidden');
            document.getElementById('rejectRequestForm').action = '{{ route("admin.document-requests.reject-all", ":id") }}'.replace(':id', requestId);
        }

        function markAsCleared(requestId) {
            if (confirm('Are you sure the student has paid and you want to mark this request as cleared? This will send a confirmation notification to the student.')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '{{ route("admin.document-requests.mark-cleared", ":id") }}'.replace(':id', requestId);
                
                const csrfToken = document.createElement('input');
                csrfToken.type = 'hidden';
                csrfToken.name = '_token';
                csrfToken.value = '{{ csrf_token() }}';
                
                form.appendChild(csrfToken);
                document.body.appendChild(form);
                form.submit();
            }
        }

        // Close modals when clicking outside
        document.addEventListener('click', function(event) {
            if (event.target.classList.contains('fixed')) {
                event.target.classList.add('hidden');
            }
        });

        function closeModal(modalId) {
            document.getElementById(modalId).classList.add('hidden');
        }
    </script>

    <!-- Approve and Schedule Modal -->
    <div id="approveAndScheduleModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="bg-white rounded-lg shadow-xl max-w-md w-full">
                <form id="approveAndScheduleForm" method="POST">
                    @csrf
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900">Approve Request and Schedule Pickup</h3>
                    </div>
                    <div class="px-6 py-4">
                        <div class="mb-4">
                            <label for="pickup_date" class="block text-sm font-medium text-gray-700 mb-2">Pickup Date & Time *</label>
                            <input type="datetime-local" id="pickup_date" name="pickup_date" required 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                   min="{{ date('Y-m-d\TH:i') }}">
                        </div>
                        <div class="mb-4">
                            <label for="pickup_instructions" class="block text-sm font-medium text-gray-700 mb-2">Pickup Instructions (Optional)</label>
                            <textarea id="pickup_instructions" name="pickup_instructions" rows="3" 
                                      class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" 
                                      placeholder="Any special instructions for pickup..."></textarea>
                        </div>
                    </div>
                    <div class="px-6 py-4 bg-gray-50 flex justify-end space-x-3">
                        <button type="button" onclick="closeModal('approveAndScheduleModal')" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50">
                            Cancel
                        </button>
                        <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-green-600 border border-transparent rounded-md hover:bg-green-700">
                            Approve and Schedule
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Reject Request Modal -->
    <div id="rejectRequestModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="bg-white rounded-lg shadow-xl max-w-md w-full">
                <form id="rejectRequestForm" method="POST">
                    @csrf
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900">Reject Document Request</h3>
                    </div>
                    <div class="px-6 py-4">
                        <div class="mb-4">
                            <label for="reject_notes" class="block text-sm font-medium text-gray-700 mb-2">Reason for Rejection *</label>
                            <textarea id="reject_notes" name="admin_notes" rows="4" required
                                      class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent" 
                                      placeholder="Please provide a detailed reason for rejecting this request..."></textarea>
                        </div>
                        <div class="bg-red-50 border border-red-200 rounded-lg p-3">
                            <div class="flex items-center">
                                <i class="fas fa-exclamation-triangle text-red-600 mr-2"></i>
                                <span class="text-sm text-red-800 font-medium">Warning</span>
                            </div>
                            <p class="text-sm text-red-700 mt-1">
                                This action will reject the document request and all associated clearance files. The student will be notified immediately.
                            </p>
                        </div>
                    </div>
                    <div class="px-6 py-4 bg-gray-50 flex justify-end space-x-3">
                        <button type="button" onclick="closeModal('rejectRequestModal')" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50">
                            Cancel
                        </button>
                        <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-red-600 border border-transparent rounded-md hover:bg-red-700">
                            Reject Request
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
