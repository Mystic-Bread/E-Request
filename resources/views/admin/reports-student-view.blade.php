<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Student Report - Registrar Admin</title>
    <link rel="icon" type="image/png" href="{{ asset('/img/USTPLOGO.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .sidebar-active {
            border-left: 4px solid #1f2937;
            background-color: #f3f4f6;
        }
        #sidebar {
            min-height: 100vh;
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
                    <div class="mb-4">
                        <div class="w-24 h-24 mx-auto rounded-lg flex items-center justify-center relative overflow-hidden">
                            <img src="{{ asset('/img/USTPLOGO.png') }}" alt="USTP Logo" class="w-full h-full object-cover">
                        </div>
                    </div>
                    <div class="relative">
                        <div class="text-xs font-semibold text-gray-600 leading-tight">
                            UNIVERSITY OF SCIENCE AND<br>
                            TECHNOLOGY OF SOUTHERN<br>
                            PHILIPPINES
                        </div>
                    </div>
                </div>
            </div>

            <!-- Admin Profile Section -->
            <div class="p-6 border-b border-gray-200">
                <div class="flex flex-col items-center">
                    <div class="w-20 h-20 bg-gray-300 rounded-full mb-3 flex items-center justify-center overflow-hidden">
                        @if($admin->profile_picture)
                            <img src="{{ asset('storage/' . $admin->profile_picture) }}" alt="Profile Picture" class="w-full h-full object-cover">
                        @else
                            <i class="fas fa-user-shield text-2xl text-gray-600"></i>
                        @endif
                    </div>
                    <h3 class="text-lg font-semibold text-gray-800 mb-2">{{ $admin->name }}</h3>
                    <div class="text-black px-3 py-1 rounded-full text-sm font-medium" style="background-color: #ffc300;">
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

        <!-- Main Content -->
        <div class="flex-1 p-8">
            <!-- Header -->
            <div class="mb-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-800">
                            <i class="fas fa-chart-line mr-3 text-blue-600"></i>Student Report
                        </h1>
                        <p class="text-gray-600 mt-1">Report for selected students</p>
                    </div>
                    <div class="flex gap-3">
                        <a href="{{ route('admin.reports.select-students') }}" class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition-colors">
                            <i class="fas fa-arrow-left mr-2"></i>Back to Selection
                        </a>
                        @php
                            $printUrl = route('admin.reports.print') . '?start_date=' . $startDate . '&end_date=' . $endDate;
                            if ($departmentId) $printUrl .= '&department_id=' . $departmentId;
                            if (is_array($selectedUsers)) {
                                foreach ($selectedUsers as $userId) {
                                    $printUrl .= '&selected_users[]=' . $userId;
                                }
                            }
                            if ($documentType) $printUrl .= '&document_type=' . $documentType;
                        @endphp
                        <a href="{{ $printUrl }}" target="_blank" class="px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-colors">
                            <i class="fas fa-print mr-2"></i>Print Report
                        </a>
                        @php
                            $downloadUrl = route('admin.reports.download') . '?start_date=' . $startDate . '&end_date=' . $endDate;
                            if ($departmentId) $downloadUrl .= '&department_id=' . $departmentId;
                            if (is_array($selectedUsers)) {
                                foreach ($selectedUsers as $userId) {
                                    $downloadUrl .= '&selected_users[]=' . $userId;
                                }
                            }
                            if ($documentType) $downloadUrl .= '&document_type=' . $documentType;
                        @endphp
                        <a href="{{ $downloadUrl }}" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors">
                            <i class="fas fa-download mr-2"></i>Download CSV
                        </a>
                    </div>
                </div>
            </div>

            <!-- Report Info Card -->
            <div class="bg-white rounded-lg shadow p-6 mb-6">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <div>
                        <h4 class="text-sm font-medium text-gray-500 mb-1">Date Range</h4>
                        <p class="text-lg font-semibold text-gray-800">
                            <i class="fas fa-calendar-alt mr-2 text-blue-600"></i>
                            {{ \Carbon\Carbon::parse($startDate)->format('M d, Y') }} - {{ \Carbon\Carbon::parse($endDate)->format('M d, Y') }}
                        </p>
                    </div>
                    <div>
                        <h4 class="text-sm font-medium text-gray-500 mb-1">Department</h4>
                        <p class="text-lg font-semibold text-gray-800">
                            <i class="fas fa-building mr-2 text-blue-600"></i>
                            {{ $departmentName }}
                        </p>
                    </div>
                    <div>
                        <h4 class="text-sm font-medium text-gray-500 mb-1">Document Type</h4>
                        <p class="text-lg font-semibold text-gray-800">
                            <i class="fas fa-file-alt mr-2 text-blue-600"></i>
                            {{ $documentTypeName ?? 'All Documents' }}
                        </p>
                    </div>
                    <div>
                        <h4 class="text-sm font-medium text-gray-500 mb-1">Selected Students</h4>
                        <p class="text-lg font-semibold text-gray-800">
                            <i class="fas fa-users mr-2 text-blue-600"></i>
                            {{ count($selectedStudentsInfo) }} student(s)
                        </p>
                    </div>
                </div>
                
                @if(count($selectedStudentsInfo) > 0)
                    <div class="mt-4 pt-4 border-t border-gray-200">
                        <h4 class="text-sm font-medium text-gray-500 mb-2">Students Included:</h4>
                        <div class="flex flex-wrap gap-2">
                            @foreach($selectedStudentsInfo as $student)
                                <span class="inline-flex items-center px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-sm">
                                    <i class="fas fa-user mr-1"></i>
                                    {{ $student->name }}
                                    @if($student->student_number)
                                        <span class="text-blue-600 ml-1">({{ $student->student_number }})</span>
                                    @endif
                                </span>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <!-- Statistics Cards -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
                <!-- Total Requests -->
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-gray-800">Total Requests</h3>
                        <div class="bg-blue-100 rounded-full p-3">
                            <i class="fas fa-file-alt text-blue-600 text-xl"></i>
                        </div>
                    </div>
                    <p class="text-3xl font-bold text-blue-600">{{ $totalRequests }}</p>
                    <p class="text-sm text-gray-500 mt-1">For selected period</p>
                </div>

                <!-- Successful -->
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-gray-800">Completed</h3>
                        <div class="bg-green-100 rounded-full p-3">
                            <i class="fas fa-check-circle text-green-600 text-xl"></i>
                        </div>
                    </div>
                    <p class="text-3xl font-bold text-green-600">{{ $successfulRequests }}</p>
                    <p class="text-sm text-gray-500 mt-1">Successfully processed</p>
                </div>

                <!-- Pending -->
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-gray-800">Pending</h3>
                        <div class="bg-yellow-100 rounded-full p-3">
                            <i class="fas fa-clock text-yellow-600 text-xl"></i>
                        </div>
                    </div>
                    <p class="text-3xl font-bold text-yellow-600">{{ $pendingRequests }}</p>
                    <p class="text-sm text-gray-500 mt-1">Awaiting processing</p>
                </div>

                <!-- Success Rate -->
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-gray-800">Success Rate</h3>
                        <div class="bg-purple-100 rounded-full p-3">
                            <i class="fas fa-chart-pie text-purple-600 text-xl"></i>
                        </div>
                    </div>
                    <p class="text-3xl font-bold text-purple-600">{{ $successRate }}%</p>
                    <p class="text-sm text-gray-500 mt-1">Completion rate</p>
                </div>
            </div>

            <!-- Charts Row -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                <!-- Daily Statistics Chart -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Daily Request Trend</h3>
                    <canvas id="dailyChart" height="150"></canvas>
                </div>

                <!-- Status Distribution Chart -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Request Status Distribution</h3>
                    <div class="flex items-center justify-center">
                        <canvas id="statusChart" height="150"></canvas>
                    </div>
                </div>
            </div>

            <!-- Top Requested Documents -->
            <div class="bg-white rounded-lg shadow overflow-hidden mb-6">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-800">Top Requested Documents</h3>
                </div>
                <div class="p-6">
                    @if($topDocuments->count() > 0)
                        <div class="space-y-4">
                            @foreach($topDocuments as $document => $count)
                                @php
                                    $percentage = $totalRequests > 0 ? round(($count / $totalRequests) * 100) : 0;
                                @endphp
                                <div>
                                    <div class="flex items-center justify-between mb-1">
                                        <span class="text-sm font-medium text-gray-700">{{ ucfirst(str_replace('_', ' ', $document)) }}</span>
                                        <span class="text-sm text-gray-500">{{ $count }} requests ({{ $percentage }}%)</span>
                                    </div>
                                    <div class="w-full bg-gray-200 rounded-full h-2.5">
                                        <div class="bg-blue-600 h-2.5 rounded-full" style="width: {{ $percentage }}%"></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8">
                            <i class="fas fa-inbox text-4xl text-gray-300 mb-4"></i>
                            <p class="text-gray-500">No document requests found for the selected criteria.</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Request Details Table -->
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-gray-800">Request Details</h3>
                    @if($requests->count() > 0)
                        <span class="text-sm text-gray-500">
                            Showing <span id="showing-from">1</span>-<span id="showing-to">{{ min(10, $requests->count()) }}</span> of <span id="total-requests">{{ $requests->count() }}</span> requests
                        </span>
                    @endif
                </div>
                <div class="overflow-x-auto">
                    @if($requests->count() > 0)
                        <table class="w-full" id="requests-table">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Student</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Documents</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200" id="requests-tbody">
                                @foreach($requests as $index => $request)
                                    <tr class="request-row" data-index="{{ $index }}">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <div class="w-8 h-8 bg-gray-200 rounded-full flex items-center justify-center mr-3">
                                                    <i class="fas fa-user text-gray-500 text-sm"></i>
                                                </div>
                                                <div>
                                                    <div class="text-sm font-medium text-gray-900">{{ $request->user->name ?? 'N/A' }}</div>
                                                    <div class="text-xs text-gray-500">{{ $request->user->student_number ?? '' }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="flex flex-wrap gap-1">
                                                @if($request->requested_documents)
                                                    @foreach(array_keys($request->requested_documents) as $doc)
                                                        <span class="inline-block px-2 py-1 bg-gray-100 text-gray-700 text-xs rounded">
                                                            {{ ucfirst(str_replace('_', ' ', $doc)) }}
                                                        </span>
                                                    @endforeach
                                                @else
                                                    <span class="text-gray-400 text-sm">No documents</span>
                                                @endif
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @php
                                                $statusColors = [
                                                    'pending' => 'bg-yellow-100 text-yellow-800',
                                                    'approved' => 'bg-green-100 text-green-800',
                                                    'cleared' => 'bg-green-100 text-green-800',
                                                    'rejected' => 'bg-red-100 text-red-800',
                                                ];
                                                $statusColor = $statusColors[$request->status] ?? 'bg-gray-100 text-gray-800';
                                            @endphp
                                            <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full {{ $statusColor }}">
                                                {{ ucfirst($request->status) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            {{ $request->created_at->format('M d, Y h:i A') }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        
                        <!-- Pagination Controls -->
                        @if($requests->count() > 10)
                            <div class="px-6 py-4 border-t border-gray-200 flex items-center justify-between">
                                <button type="button" onclick="goToRequestPage(requestCurrentPage - 1)" id="req-prev-btn" 
                                        class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg text-sm hover:bg-gray-200 transition-colors disabled:opacity-50 disabled:cursor-not-allowed">
                                    <i class="fas fa-chevron-left mr-1"></i> Previous
                                </button>
                                <div id="req-page-numbers" class="flex gap-1">
                                    <!-- Page numbers will be generated here -->
                                </div>
                                <button type="button" onclick="goToRequestPage(requestCurrentPage + 1)" id="req-next-btn"
                                        class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg text-sm hover:bg-gray-200 transition-colors disabled:opacity-50 disabled:cursor-not-allowed">
                                    Next <i class="fas fa-chevron-right ml-1"></i>
                                </button>
                            </div>
                        @endif
                    @else
                        <div class="text-center py-12">
                            <i class="fas fa-inbox text-4xl text-gray-300 mb-4"></i>
                            <p class="text-gray-500">No requests found for the selected criteria.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <script>
        // Daily Statistics Chart
        const dailyCtx = document.getElementById('dailyChart').getContext('2d');
        new Chart(dailyCtx, {
            type: 'line',
            data: {
                labels: {!! json_encode($dailyStats->pluck('date')) !!},
                datasets: [{
                    label: 'Total Requests',
                    data: {!! json_encode($dailyStats->pluck('total')) !!},
                    borderColor: 'rgb(59, 130, 246)',
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                    fill: true,
                    tension: 0.4
                }, {
                    label: 'Completed',
                    data: {!! json_encode($dailyStats->pluck('successful')) !!},
                    borderColor: 'rgb(34, 197, 94)',
                    backgroundColor: 'rgba(34, 197, 94, 0.1)',
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top'
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                }
            }
        });

        // Status Distribution Chart
        const statusCtx = document.getElementById('statusChart').getContext('2d');
        new Chart(statusCtx, {
            type: 'doughnut',
            data: {
                labels: ['Completed', 'Pending', 'Rejected'],
                datasets: [{
                    data: [{{ $successfulRequests }}, {{ $pendingRequests }}, {{ $rejectedRequests }}],
                    backgroundColor: [
                        'rgb(34, 197, 94)',
                        'rgb(245, 158, 11)',
                        'rgb(239, 68, 68)'
                    ],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                },
                cutout: '60%'
            }
        });

        function downloadAsPDF(url) {
            const printWindow = window.open(url, '_blank');
            if (printWindow) {
                printWindow.onload = function() {
                    setTimeout(function() {
                        printWindow.print();
                    }, 1000);
                };
            } else {
                alert('Please allow popups for this site, then click the PDF button again.\n\nIn the print dialog, select "Save as PDF" as the destination to download as PDF.');
            }
        }

        // Pagination for Request Details Table
        const requestsPerPage = 10;
        let requestCurrentPage = 1;
        const totalRequests = document.querySelectorAll('.request-row').length;
        const totalRequestPages = Math.ceil(totalRequests / requestsPerPage);

        function initRequestPagination() {
            if (totalRequests > requestsPerPage) {
                renderRequestPage();
                renderRequestPageNumbers();
            }
        }

        function renderRequestPage() {
            const rows = document.querySelectorAll('.request-row');
            const startIndex = (requestCurrentPage - 1) * requestsPerPage;
            const endIndex = Math.min(startIndex + requestsPerPage, totalRequests);

            rows.forEach((row, index) => {
                if (index >= startIndex && index < endIndex) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });

            // Update showing info
            const showingFrom = document.getElementById('showing-from');
            const showingTo = document.getElementById('showing-to');
            if (showingFrom && showingTo) {
                showingFrom.textContent = totalRequests > 0 ? startIndex + 1 : 0;
                showingTo.textContent = endIndex;
            }

            // Update prev/next buttons
            const prevBtn = document.getElementById('req-prev-btn');
            const nextBtn = document.getElementById('req-next-btn');
            if (prevBtn) prevBtn.disabled = requestCurrentPage <= 1;
            if (nextBtn) nextBtn.disabled = requestCurrentPage >= totalRequestPages;
        }

        function renderRequestPageNumbers() {
            const container = document.getElementById('req-page-numbers');
            if (!container) return;
            
            container.innerHTML = '';
            
            let pagesToShow = [];
            if (totalRequestPages <= 7) {
                for (let i = 1; i <= totalRequestPages; i++) {
                    pagesToShow.push(i);
                }
            } else {
                if (requestCurrentPage <= 3) {
                    pagesToShow = [1, 2, 3, 4, '...', totalRequestPages];
                } else if (requestCurrentPage >= totalRequestPages - 2) {
                    pagesToShow = [1, '...', totalRequestPages - 3, totalRequestPages - 2, totalRequestPages - 1, totalRequestPages];
                } else {
                    pagesToShow = [1, '...', requestCurrentPage - 1, requestCurrentPage, requestCurrentPage + 1, '...', totalRequestPages];
                }
            }
            
            pagesToShow.forEach(page => {
                if (page === '...') {
                    const ellipsis = document.createElement('span');
                    ellipsis.className = 'px-2 py-1 text-gray-400';
                    ellipsis.textContent = '...';
                    container.appendChild(ellipsis);
                } else {
                    const btn = document.createElement('button');
                    btn.type = 'button';
                    btn.className = `px-3 py-1 rounded-lg text-sm transition-colors ${requestCurrentPage === page ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'}`;
                    btn.textContent = page;
                    btn.onclick = function() { goToRequestPage(page); };
                    container.appendChild(btn);
                }
            });
        }

        function goToRequestPage(page) {
            if (page < 1 || page > totalRequestPages) return;
            requestCurrentPage = page;
            renderRequestPage();
            renderRequestPageNumbers();
        }

        // Initialize pagination on page load
        document.addEventListener('DOMContentLoaded', initRequestPagination);
    </script>
</body>
</html>
