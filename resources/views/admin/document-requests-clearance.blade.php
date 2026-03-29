<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>E-Request Admin - Document Requests with Clearance</title>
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
                <h1 class="text-sm text-gray-600">E-Request: A Cloud-Based Documents Request System for Academic Certificates and Records for USTP Balubal</h1>
            </div>

            <!-- Main Content -->
            <div class="flex-1 p-8 overflow-y-auto main-content">
                <!-- Page Header -->
                <div class="mb-8">
                    <h2 class="text-3xl font-bold text-gray-900 mb-2">DOCUMENT REQUESTS WITH CLEARANCE</h2>
                    <p class="text-gray-600">Review and manage document requests that include clearance files.</p>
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

                <!-- Document Requests Table -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                    <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-800">All Requests with Clearance</h3>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Request #</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Student</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Course</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Requested Documents</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Clearance Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Payment Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($documentRequests as $request)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                            {{ $request->request_number ?? 'N/A' }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div>
                                                <div class="text-sm font-medium text-gray-900">{{ $request->user->name ?? 'N/A' }}</div>
                                                <div class="text-sm text-gray-500">{{ $request->user->email ?? 'N/A' }}</div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            {{ $request->course_program ?? 'N/A' }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-900">
                                                @if($request->requested_documents)
                                                    @foreach($request->requested_documents as $doc => $count)
                                                        <span class="inline-block bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded-full mr-1 mb-1">
                                                            {{ $doc }} ({{ $count }})
                                                        </span>
                                                    @endforeach
                                                @else
                                                    <span class="text-gray-500">No documents</span>
                                                @endif
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @php
                                                // Get non-cashier department approvals for clearance status
                                                $clearanceApprovals = $request->departmentApprovals->filter(function($approval) {
                                                    $dept = $approval->departmentAccount->department ?? null;
                                                    if (!$dept) return true;
                                                    return !in_array($dept->code, ['CASHIER', 'CASH']) && !str_contains(strtolower($dept->name), 'cashier');
                                                });
                                            @endphp
                                            @if($clearanceApprovals->count() > 0)
                                                <div class="flex flex-wrap gap-1">
                                                @foreach($clearanceApprovals as $approval)
                                                    <span class="inline-flex items-center px-2 py-1 text-xs font-medium rounded-full
                                                        @if($approval->status === 'approved') bg-green-100 text-green-800
                                                        @elseif($approval->status === 'rejected') bg-red-100 text-red-800
                                                        @else bg-yellow-100 text-yellow-800 @endif">
                                                        <i class="@if($approval->status === 'approved') fas fa-check-circle @elseif($approval->status === 'rejected') fas fa-times-circle @else fas fa-clock @endif mr-1"></i>
                                                        {{ $approval->departmentAccount->department->name ?? 'Dept' }} ({{ $approval->departmentAccount->name ?? 'Unknown' }}): {{ ucfirst($approval->status) }}
                                                    </span>
                                                @endforeach
                                                </div>
                                            @elseif($request->requiresClearance())
                                                <span class="inline-flex items-center px-2 py-1 text-xs font-medium rounded-full bg-yellow-100 text-yellow-800">
                                                    <i class="fas fa-clock mr-1"></i>Pending
                                                </span>
                                            @else
                                                <span class="text-gray-500">No clearance</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @php
                                                // Get cashier approval for payment status - check all department approvals
                                                $cashierApproval = null;
                                                foreach($request->departmentApprovals as $approval) {
                                                    $dept = $approval->departmentAccount->department ?? null;
                                                    if ($dept) {
                                                        $deptCode = strtoupper(trim($dept->code ?? ''));
                                                        $deptName = strtolower(trim($dept->name ?? ''));
                                                        if ($deptCode === 'CASHIER' || $deptCode === 'CASH' || str_contains($deptName, 'cashier')) {
                                                            $cashierApproval = $approval;
                                                            break;
                                                        }
                                                    }
                                                }
                                                // Fallback: check admin_notes for legacy approvals or cashier notes
                                                $isPaidFromNotes = str_contains($request->admin_notes ?? '', 'Payment approved by Cashier') || str_contains($request->admin_notes ?? '', 'Cashier Notes:');
                                            @endphp
                                            @if(($cashierApproval && $cashierApproval->status === 'approved') || $isPaidFromNotes)
                                                <span class="inline-flex items-center px-2 py-1 text-xs font-medium rounded-full bg-green-100 text-green-800">
                                                    <i class="fas fa-check-circle mr-1"></i>Paid
                                                </span>
                                            @elseif($cashierApproval && $cashierApproval->status === 'rejected')
                                                <span class="inline-flex items-center px-2 py-1 text-xs font-medium rounded-full bg-red-100 text-red-800">
                                                    <i class="fas fa-times-circle mr-1"></i>Rejected
                                                </span>
                                            @else
                                                <span class="inline-flex items-center px-2 py-1 text-xs font-medium rounded-full bg-yellow-100 text-yellow-800">
                                                    <i class="fas fa-clock mr-1"></i>Pending
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            {{ $request->created_at->format('M d, Y') }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <div class="flex space-x-2">
                                                <!-- View Details Button -->
                                                <button onclick="viewRequestDetails({{ $request->id }})" class="text-blue-600 hover:text-blue-900">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                                
                                                <!-- Approve/Reject Request Buttons -->
                                                @if($request->status === 'pending')
                                                    <button onclick="approveRequest({{ $request->id }})" class="text-green-600 hover:text-green-900">
                                                        <i class="fas fa-check"></i>
                                                    </button>
                                                    <button onclick="rejectRequest({{ $request->id }})" class="text-red-600 hover:text-red-900">
                                                        <i class="fas fa-times"></i>
                                                    </button>
                                                @endif
                                                
                                                <!-- Approve/Reject Clearance Buttons -->
                                                @if($request->clearanceUploads->count() > 0)
                                                    @foreach($request->clearanceUploads as $clearance)
                                                        @if($clearance->status === 'pending')
                                                            <button onclick="approveClearance({{ $clearance->id }})" class="text-green-600 hover:text-green-900">
                                                                <i class="fas fa-check-circle"></i>
                                                            </button>
                                                            <button onclick="rejectClearance({{ $clearance->id }})" class="text-red-600 hover:text-red-900">
                                                                <i class="fas fa-times-circle"></i>
                                                            </button>
                                                        @endif
                                                    @endforeach
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="px-6 py-4 text-center text-gray-500">
                                            No document requests with clearance found.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    @if($documentRequests->hasPages())
                        <div class="px-6 py-4 border-t border-gray-200">
                            {{ $documentRequests->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Modals -->
    <!-- Approve Request Modal -->
    <div id="approveRequestModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="bg-white rounded-lg shadow-xl max-w-md w-full">
                <form id="approveRequestForm" method="POST">
                    @csrf
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900">Approve Document Request</h3>
                    </div>
                    <div class="px-6 py-4">
                        <div class="mb-4">
                            <label for="approve_notes" class="block text-sm font-medium text-gray-700 mb-2">Admin Notes (Optional)</label>
                            <textarea id="approve_notes" name="admin_notes" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Add any notes about this approval..."></textarea>
                        </div>
                    </div>
                    <div class="px-6 py-4 bg-gray-50 flex justify-end space-x-3">
                        <button type="button" onclick="closeModal('approveRequestModal')" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50">
                            Cancel
                        </button>
                        <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-green-600 border border-transparent rounded-md hover:bg-green-700">
                            Approve Request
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
                            <textarea id="reject_notes" name="admin_notes" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Please provide a reason for rejection..." required></textarea>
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

    <!-- Approve Clearance Modal -->
    <div id="approveClearanceModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="bg-white rounded-lg shadow-xl max-w-md w-full">
                <form id="approveClearanceForm" method="POST">
                    @csrf
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900">Approve Clearance Document</h3>
                    </div>
                    <div class="px-6 py-4">
                        <div class="mb-4">
                            <label for="approve_clearance_notes" class="block text-sm font-medium text-gray-700 mb-2">Admin Notes (Optional)</label>
                            <textarea id="approve_clearance_notes" name="admin_notes" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Add any notes about this approval..."></textarea>
                        </div>
                    </div>
                    <div class="px-6 py-4 bg-gray-50 flex justify-end space-x-3">
                        <button type="button" onclick="closeModal('approveClearanceModal')" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50">
                            Cancel
                        </button>
                        <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-green-600 border border-transparent rounded-md hover:bg-green-700">
                            Approve Clearance
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Reject Clearance Modal -->
    <div id="rejectClearanceModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="bg-white rounded-lg shadow-xl max-w-md w-full">
                <form id="rejectClearanceForm" method="POST">
                    @csrf
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900">Reject Clearance Document</h3>
                    </div>
                    <div class="px-6 py-4">
                        <div class="mb-4">
                            <label for="reject_clearance_notes" class="block text-sm font-medium text-gray-700 mb-2">Reason for Rejection *</label>
                            <textarea id="reject_clearance_notes" name="admin_notes" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Please provide a reason for rejection..." required></textarea>
                        </div>
                    </div>
                    <div class="px-6 py-4 bg-gray-50 flex justify-end space-x-3">
                        <button type="button" onclick="closeModal('rejectClearanceModal')" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50">
                            Cancel
                        </button>
                        <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-red-600 border border-transparent rounded-md hover:bg-red-700">
                            Reject Clearance
                        </button>
                    </div>
                </form>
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

        // Modal functions
        function closeModal(modalId) {
            document.getElementById(modalId).classList.add('hidden');
        }

        function approveRequest(requestId) {
            const form = document.getElementById('approveRequestForm');
            form.action = '{{ route("admin.document-requests.approve", ":id") }}'.replace(':id', requestId);
            document.getElementById('approveRequestModal').classList.remove('hidden');
        }

        function rejectRequest(requestId) {
            const form = document.getElementById('rejectRequestForm');
            form.action = '{{ route("admin.document-requests.reject", ":id") }}'.replace(':id', requestId);
            document.getElementById('rejectRequestModal').classList.remove('hidden');
        }

        function approveClearance(clearanceId) {
            const form = document.getElementById('approveClearanceForm');
            form.action = '{{ route("admin.clearance-uploads.approve", ":id") }}'.replace(':id', clearanceId);
            document.getElementById('approveClearanceModal').classList.remove('hidden');
        }

        function rejectClearance(clearanceId) {
            const form = document.getElementById('rejectClearanceForm');
            form.action = '{{ route("admin.clearance-uploads.reject", ":id") }}'.replace(':id', clearanceId);
            document.getElementById('rejectClearanceModal').classList.remove('hidden');
        }

        function viewRequestDetails(requestId) {
            // This would open a detailed view modal or redirect to a details page
            console.log('View request details:', requestId);
        }

        // Close modals when clicking outside
        document.addEventListener('click', function(event) {
            if (event.target.classList.contains('fixed')) {
                event.target.classList.add('hidden');
            }
        });
    </script>
</body>
</html>
