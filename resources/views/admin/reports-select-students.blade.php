<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Select Students for Report - Registrar Admin</title>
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
        .student-card {
            transition: all 0.2s ease;
        }
        .student-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        .student-card.selected {
            border-color: #3b82f6;
            background-color: #eff6ff;
        }
        .department-card {
            transition: all 0.2s ease;
        }
        .department-card:hover {
            transform: translateY(-2px);
        }
        .department-card.selected {
            border-color: #3b82f6;
            background-color: #eff6ff;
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
            <div class="mb-8">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-800">
                            <i class="fas fa-user-check mr-3 text-blue-600"></i>Select Students for Report
                        </h1>
                        <p class="text-gray-600 mt-1">Choose a department and select students to generate a customized report</p>
                    </div>
                    <a href="{{ route('admin.reports') }}" class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition-colors">
                        <i class="fas fa-arrow-left mr-2"></i>Back to Reports
                    </a>
                </div>
            </div>

            <!-- Step Indicator -->
            <div class="bg-white rounded-lg shadow p-6 mb-6">
                <div class="flex items-center justify-center space-x-4">
                    <div class="flex items-center">
                        <div class="w-10 h-10 bg-blue-600 text-white rounded-full flex items-center justify-center font-bold" id="step1-indicator">1</div>
                        <span class="ml-2 font-medium text-gray-800">Select Department</span>
                    </div>
                    <div class="w-16 h-1 bg-gray-300" id="step-connector"></div>
                    <div class="flex items-center">
                        <div class="w-10 h-10 bg-gray-300 text-gray-600 rounded-full flex items-center justify-center font-bold" id="step2-indicator">2</div>
                        <span class="ml-2 font-medium text-gray-500" id="step2-text">Select Students</span>
                    </div>
                    <div class="w-16 h-1 bg-gray-300" id="step-connector2"></div>
                    <div class="flex items-center">
                        <div class="w-10 h-10 bg-gray-300 text-gray-600 rounded-full flex items-center justify-center font-bold" id="step3-indicator">3</div>
                        <span class="ml-2 font-medium text-gray-500" id="step3-text">Generate Report</span>
                    </div>
                </div>
            </div>

            <!-- Date Range Selection -->
            <div class="bg-white rounded-lg shadow p-6 mb-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">
                    <i class="fas fa-calendar-alt mr-2 text-blue-600"></i>Select Date Range & Document Type
                </h3>
                <div class="flex items-end gap-4 flex-wrap">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Start Date</label>
                        <input type="date" id="start_date" value="{{ now()->startOfMonth()->format('Y-m-d') }}" 
                               class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">End Date</label>
                        <input type="date" id="end_date" value="{{ now()->format('Y-m-d') }}" 
                               class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Document Type</label>
                        <select id="document_type" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent min-w-48">
                            <option value="">All Documents</option>
                            @foreach($documents as $doc)
                                <option value="{{ $doc->key }}">{{ $doc->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex gap-2">
                        <button type="button" onclick="setToday()" class="px-3 py-2 bg-blue-100 text-blue-700 rounded-lg text-sm hover:bg-blue-200 transition-colors">
                            <i class="fas fa-calendar-day mr-1"></i>Today
                        </button>
                        <button type="button" onclick="setThisWeek()" class="px-3 py-2 bg-blue-100 text-blue-700 rounded-lg text-sm hover:bg-blue-200 transition-colors">
                            <i class="fas fa-calendar-week mr-1"></i>This Week
                        </button>
                        <button type="button" onclick="setThisMonth()" class="px-3 py-2 bg-blue-100 text-blue-700 rounded-lg text-sm hover:bg-blue-200 transition-colors">
                            <i class="fas fa-calendar mr-1"></i>This Month
                        </button>
                    </div>
                </div>
            </div>

            <!-- Department Selection -->
            <div class="bg-white rounded-lg shadow p-6 mb-6" id="department-section">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">
                    <i class="fas fa-building mr-2 text-blue-600"></i>Step 1: Select Department
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    <div class="department-card border-2 border-gray-200 rounded-xl p-4 cursor-pointer hover:border-blue-400" 
                         onclick="selectDepartment(null, 'All Departments')" data-dept-id="">
                        <div class="flex items-center">
                            <div class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center mr-4">
                                <i class="fas fa-globe text-gray-600 text-xl"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-800">All Departments</h4>
                                <p class="text-sm text-gray-500">View all students</p>
                            </div>
                        </div>
                    </div>
                    @foreach($departments as $dept)
                        <div class="department-card border-2 border-gray-200 rounded-xl p-4 cursor-pointer hover:border-blue-400" 
                             onclick="selectDepartment('{{ $dept->id }}', '{{ $dept->name }}')" data-dept-id="{{ $dept->id }}">
                            <div class="flex items-center">
                                <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mr-4">
                                    <i class="fas fa-graduation-cap text-blue-600 text-xl"></i>
                                </div>
                                <div>
                                    <h4 class="font-semibold text-gray-800">{{ $dept->code }}</h4>
                                    <p class="text-sm text-gray-500 truncate" title="{{ $dept->name }}">{{ Str::limit($dept->name, 30) }}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Student Selection -->
            <div class="bg-white rounded-lg shadow p-6 mb-6" id="student-section" style="display: none;">
                <!-- Info Note -->
                <div class="mb-4 p-3 bg-amber-50 border border-amber-200 rounded-lg">
                    <p class="text-amber-700 text-sm">
                        <i class="fas fa-info-circle mr-2"></i>
                        <strong>Note:</strong> If no student is selected, the report will include the whole department's statistics.
                    </p>
                </div>

                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-gray-800">
                        <i class="fas fa-users mr-2 text-blue-600"></i>Step 2: Select Students
                        <span class="text-sm font-normal text-gray-500 ml-2" id="selected-dept-name"></span>
                    </h3>
                    <div class="flex gap-2">
                        <button type="button" onclick="selectAllStudents()" class="px-3 py-2 bg-green-100 text-green-700 rounded-lg text-sm hover:bg-green-200 transition-colors">
                            <i class="fas fa-check-double mr-1"></i>Select All
                        </button>
                        <button type="button" onclick="deselectAllStudents()" class="px-3 py-2 bg-gray-100 text-gray-700 rounded-lg text-sm hover:bg-gray-200 transition-colors">
                            <i class="fas fa-times mr-1"></i>Deselect All
                        </button>
                        <button type="button" onclick="goBackToDepartments()" class="px-3 py-2 bg-gray-100 text-gray-700 rounded-lg text-sm hover:bg-gray-200 transition-colors">
                            <i class="fas fa-arrow-left mr-1"></i>Change Department
                        </button>
                    </div>
                </div>
                
                <!-- Search Box -->
                <div class="mb-4">
                    <div class="relative">
                        <input type="text" id="student-search" placeholder="Search students by name or student number..." 
                               class="w-full px-4 py-3 pl-10 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                               onkeyup="filterStudents()">
                        <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                    </div>
                </div>

                <!-- Selected Count -->
                <div class="mb-4 p-3 bg-blue-50 rounded-lg">
                    <span class="text-blue-700 font-medium">
                        <i class="fas fa-user-check mr-2"></i>
                        <span id="selected-count">0</span> students selected
                    </span>
                </div>

                <!-- Students Grid (3 columns x 5 rows = 15 per page) -->
                <div id="students-container">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3" id="students-grid">
                        <!-- Students will be loaded here via JavaScript -->
                    </div>
                </div>

                <!-- Pagination Controls -->
                <div id="pagination-container" class="mt-4 flex items-center justify-between" style="display: none;">
                    <div class="text-sm text-gray-600">
                        Showing <span id="showing-from">1</span>-<span id="showing-to">15</span> of <span id="total-students">0</span> students
                    </div>
                    <div class="flex items-center gap-2">
                        <button type="button" onclick="goToPage(currentPage - 1)" id="prev-page-btn" 
                                class="px-3 py-2 bg-gray-100 text-gray-700 rounded-lg text-sm hover:bg-gray-200 transition-colors disabled:opacity-50 disabled:cursor-not-allowed">
                            <i class="fas fa-chevron-left"></i>
                        </button>
                        <div id="page-numbers" class="flex gap-1">
                            <!-- Page numbers will be generated here -->
                        </div>
                        <button type="button" onclick="goToPage(currentPage + 1)" id="next-page-btn"
                                class="px-3 py-2 bg-gray-100 text-gray-700 rounded-lg text-sm hover:bg-gray-200 transition-colors disabled:opacity-50 disabled:cursor-not-allowed">
                            <i class="fas fa-chevron-right"></i>
                        </button>
                    </div>
                </div>

                <!-- Loading Spinner -->
                <div id="loading-spinner" class="text-center py-8" style="display: none;">
                    <i class="fas fa-spinner fa-spin text-4xl text-blue-600"></i>
                    <p class="text-gray-500 mt-2">Loading students...</p>
                </div>

                <!-- No Students Message -->
                <div id="no-students" class="text-center py-8" style="display: none;">
                    <i class="fas fa-users-slash text-4xl text-gray-300"></i>
                    <p class="text-gray-500 mt-2">No students found in this department.</p>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="bg-white rounded-lg shadow p-6" id="action-section" style="display: none;">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">
                    <i class="fas fa-file-export mr-2 text-blue-600"></i>Step 3: Generate Report
                </h3>
                <div class="flex gap-4 flex-wrap">
                    <button type="button" onclick="generateReport()" class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors font-semibold">
                        <i class="fas fa-chart-bar mr-2"></i>View Report
                    </button>
                    <button type="button" onclick="printReport()" class="px-6 py-3 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-colors font-semibold">
                        <i class="fas fa-print mr-2"></i>Print Report
                    </button>
                    <button type="button" onclick="downloadReport()" class="px-6 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors font-semibold">
                        <i class="fas fa-download mr-2"></i>Download CSV
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        let selectedDepartmentId = null;
        let selectedStudents = [];
        
        // Pagination variables
        let allStudents = [];
        let filteredStudents = [];
        let currentPage = 1;
        const studentsPerPage = 15; // 3 columns x 5 rows

        // Quick Date Filter Functions
        function setToday() {
            const today = new Date().toISOString().split('T')[0];
            document.getElementById('start_date').value = today;
            document.getElementById('end_date').value = today;
        }

        function setThisWeek() {
            const today = new Date();
            const dayOfWeek = today.getDay();
            const startOfWeek = new Date(today);
            startOfWeek.setDate(today.getDate() - dayOfWeek);
            const endOfWeek = new Date(startOfWeek);
            endOfWeek.setDate(startOfWeek.getDate() + 6);
            
            document.getElementById('start_date').value = startOfWeek.toISOString().split('T')[0];
            document.getElementById('end_date').value = endOfWeek.toISOString().split('T')[0];
        }

        function setThisMonth() {
            const today = new Date();
            const startOfMonth = new Date(today.getFullYear(), today.getMonth(), 1);
            const endOfMonth = new Date(today.getFullYear(), today.getMonth() + 1, 0);
            
            document.getElementById('start_date').value = startOfMonth.toISOString().split('T')[0];
            document.getElementById('end_date').value = endOfMonth.toISOString().split('T')[0];
        }

        function selectDepartment(deptId, deptName) {
            selectedDepartmentId = deptId;
            selectedStudents = [];
            
            // Update UI
            document.querySelectorAll('.department-card').forEach(card => {
                card.classList.remove('selected');
                if (card.dataset.deptId === (deptId || '')) {
                    card.classList.add('selected');
                }
            });
            
            document.getElementById('selected-dept-name').textContent = '(' + deptName + ')';
            
            // Update step indicators
            document.getElementById('step2-indicator').classList.remove('bg-gray-300', 'text-gray-600');
            document.getElementById('step2-indicator').classList.add('bg-blue-600', 'text-white');
            document.getElementById('step2-text').classList.remove('text-gray-500');
            document.getElementById('step2-text').classList.add('text-gray-800');
            document.getElementById('step-connector').classList.remove('bg-gray-300');
            document.getElementById('step-connector').classList.add('bg-blue-600');
            
            // Show student section
            document.getElementById('student-section').style.display = 'block';
            document.getElementById('action-section').style.display = 'block';
            
            // Load students
            loadStudents(deptId);
        }

        function loadStudents(deptId) {
            const container = document.getElementById('students-grid');
            const spinner = document.getElementById('loading-spinner');
            const noStudents = document.getElementById('no-students');
            const paginationContainer = document.getElementById('pagination-container');
            
            container.innerHTML = '';
            spinner.style.display = 'block';
            noStudents.style.display = 'none';
            paginationContainer.style.display = 'none';
            
            let url = '{{ route("admin.reports.get-students") }}';
            if (deptId) {
                url += '?department_id=' + deptId;
            }
            
            fetch(url)
                .then(response => response.json())
                .then(students => {
                    spinner.style.display = 'none';
                    
                    if (students.length === 0) {
                        noStudents.style.display = 'block';
                        return;
                    }
                    
                    // Store all students for pagination
                    allStudents = students;
                    filteredStudents = students;
                    currentPage = 1;
                    
                    // Render first page
                    renderStudentsPage();
                    updateSelectedCount();
                })
                .catch(error => {
                    spinner.style.display = 'none';
                    console.error('Error loading students:', error);
                });
        }

        function renderStudentsPage() {
            const container = document.getElementById('students-grid');
            const paginationContainer = document.getElementById('pagination-container');
            
            container.innerHTML = '';
            
            // Calculate pagination
            const totalStudents = filteredStudents.length;
            const totalPages = Math.ceil(totalStudents / studentsPerPage);
            const startIndex = (currentPage - 1) * studentsPerPage;
            const endIndex = Math.min(startIndex + studentsPerPage, totalStudents);
            const studentsToShow = filteredStudents.slice(startIndex, endIndex);
            
            // Render student cards
            studentsToShow.forEach(student => {
                const card = document.createElement('div');
                card.className = 'student-card border-2 border-gray-200 rounded-lg p-3 cursor-pointer';
                card.dataset.studentId = student.id;
                card.dataset.studentName = student.name.toLowerCase();
                card.dataset.studentNumber = (student.student_number || '').toLowerCase();
                card.onclick = function() { toggleStudent(student.id); };
                
                // Check if already selected
                const isSelected = selectedStudents.includes(student.id);
                if (isSelected) {
                    card.classList.add('selected');
                }
                
                card.innerHTML = `
                    <div class="flex items-center">
                        <div class="w-10 h-10 bg-gray-200 rounded-full flex items-center justify-center mr-3">
                            <i class="fas fa-user text-gray-500"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <h4 class="font-medium text-gray-800 truncate">${student.name}</h4>
                            <p class="text-xs text-gray-500">${student.student_number || 'No ID'}</p>
                        </div>
                        <div class="ml-2">
                            <div class="w-6 h-6 border-2 ${isSelected ? 'bg-blue-600 border-blue-600' : 'border-gray-300'} rounded flex items-center justify-center check-icon">
                                <i class="fas fa-check text-white text-xs"></i>
                            </div>
                        </div>
                    </div>
                `;
                
                container.appendChild(card);
            });
            
            // Update pagination info
            document.getElementById('showing-from').textContent = totalStudents > 0 ? startIndex + 1 : 0;
            document.getElementById('showing-to').textContent = endIndex;
            document.getElementById('total-students').textContent = totalStudents;
            
            // Show/hide pagination
            if (totalStudents > studentsPerPage) {
                paginationContainer.style.display = 'flex';
                renderPageNumbers(totalPages);
            } else {
                paginationContainer.style.display = 'none';
            }
            
            // Update prev/next buttons
            document.getElementById('prev-page-btn').disabled = currentPage <= 1;
            document.getElementById('next-page-btn').disabled = currentPage >= totalPages;
        }

        function renderPageNumbers(totalPages) {
            const pageNumbersContainer = document.getElementById('page-numbers');
            pageNumbersContainer.innerHTML = '';
            
            // Show limited page numbers with ellipsis for many pages
            let pagesToShow = [];
            if (totalPages <= 7) {
                for (let i = 1; i <= totalPages; i++) {
                    pagesToShow.push(i);
                }
            } else {
                if (currentPage <= 3) {
                    pagesToShow = [1, 2, 3, 4, '...', totalPages];
                } else if (currentPage >= totalPages - 2) {
                    pagesToShow = [1, '...', totalPages - 3, totalPages - 2, totalPages - 1, totalPages];
                } else {
                    pagesToShow = [1, '...', currentPage - 1, currentPage, currentPage + 1, '...', totalPages];
                }
            }
            
            pagesToShow.forEach(page => {
                if (page === '...') {
                    const ellipsis = document.createElement('span');
                    ellipsis.className = 'px-2 py-1 text-gray-400';
                    ellipsis.textContent = '...';
                    pageNumbersContainer.appendChild(ellipsis);
                } else {
                    const btn = document.createElement('button');
                    btn.type = 'button';
                    btn.className = `px-3 py-1 rounded-lg text-sm transition-colors ${currentPage === page ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'}`;
                    btn.textContent = page;
                    btn.onclick = function() { goToPage(page); };
                    pageNumbersContainer.appendChild(btn);
                }
            });
        }

        function goToPage(page) {
            const totalPages = Math.ceil(filteredStudents.length / studentsPerPage);
            if (page < 1 || page > totalPages) return;
            
            currentPage = page;
            renderStudentsPage();
        }

        function toggleStudent(studentId) {
            const index = selectedStudents.indexOf(studentId);
            const card = document.querySelector(`.student-card[data-student-id="${studentId}"]`);
            
            if (index > -1) {
                selectedStudents.splice(index, 1);
                card.classList.remove('selected');
                card.querySelector('.check-icon').classList.remove('bg-blue-600', 'border-blue-600');
                card.querySelector('.check-icon').classList.add('border-gray-300');
            } else {
                selectedStudents.push(studentId);
                card.classList.add('selected');
                card.querySelector('.check-icon').classList.add('bg-blue-600', 'border-blue-600');
                card.querySelector('.check-icon').classList.remove('border-gray-300');
            }
            
            updateSelectedCount();
            updateStep3();
        }

        function selectAllStudents() {
            // Select all students from filteredStudents (across all pages)
            filteredStudents.forEach(student => {
                if (!selectedStudents.includes(student.id)) {
                    selectedStudents.push(student.id);
                }
            });
            
            // Re-render current page to show selections
            renderStudentsPage();
            updateSelectedCount();
            updateStep3();
        }

        function deselectAllStudents() {
            selectedStudents = [];
            
            // Re-render current page to show deselections
            renderStudentsPage();
            updateSelectedCount();
            updateStep3();
        }

        function updateSelectedCount() {
            document.getElementById('selected-count').textContent = selectedStudents.length;
        }

        function updateStep3() {
            if (selectedStudents.length > 0) {
                document.getElementById('step3-indicator').classList.remove('bg-gray-300', 'text-gray-600');
                document.getElementById('step3-indicator').classList.add('bg-green-600', 'text-white');
                document.getElementById('step3-text').classList.remove('text-gray-500');
                document.getElementById('step3-text').classList.add('text-gray-800');
                document.getElementById('step-connector2').classList.remove('bg-gray-300');
                document.getElementById('step-connector2').classList.add('bg-green-600');
            } else {
                document.getElementById('step3-indicator').classList.add('bg-gray-300', 'text-gray-600');
                document.getElementById('step3-indicator').classList.remove('bg-green-600', 'text-white');
                document.getElementById('step3-text').classList.add('text-gray-500');
                document.getElementById('step3-text').classList.remove('text-gray-800');
                document.getElementById('step-connector2').classList.add('bg-gray-300');
                document.getElementById('step-connector2').classList.remove('bg-green-600');
            }
        }

        function filterStudents() {
            const searchTerm = document.getElementById('student-search').value.toLowerCase();
            
            if (searchTerm === '') {
                filteredStudents = allStudents;
            } else {
                filteredStudents = allStudents.filter(student => {
                    const name = student.name.toLowerCase();
                    const number = (student.student_number || '').toLowerCase();
                    return name.includes(searchTerm) || number.includes(searchTerm);
                });
            }
            
            currentPage = 1;
            renderStudentsPage();
        }

        function goBackToDepartments() {
            document.getElementById('student-section').style.display = 'none';
            document.getElementById('action-section').style.display = 'none';
            selectedStudents = [];
            
            // Reset step indicators
            document.getElementById('step2-indicator').classList.add('bg-gray-300', 'text-gray-600');
            document.getElementById('step2-indicator').classList.remove('bg-blue-600', 'text-white');
            document.getElementById('step2-text').classList.add('text-gray-500');
            document.getElementById('step2-text').classList.remove('text-gray-800');
            document.getElementById('step-connector').classList.add('bg-gray-300');
            document.getElementById('step-connector').classList.remove('bg-blue-600');
            
            document.querySelectorAll('.department-card').forEach(card => {
                card.classList.remove('selected');
            });
        }

        function buildUrl(baseRoute) {
            const startDate = document.getElementById('start_date').value;
            const endDate = document.getElementById('end_date').value;
            const documentType = document.getElementById('document_type').value;
            
            let url = baseRoute + '?start_date=' + startDate + '&end_date=' + endDate;
            
            if (selectedDepartmentId) {
                url += '&department_id=' + selectedDepartmentId;
            }
            
            if (selectedStudents.length > 0) {
                selectedStudents.forEach(userId => {
                    url += '&selected_users[]=' + userId;
                });
            }
            
            if (documentType) {
                url += '&document_type=' + documentType;
            }
            
            return url;
        }

        function generateReport() {
            window.location.href = buildUrl('{{ route("admin.reports.student-report") }}');
        }

        function printReport() {
            window.open(buildUrl('{{ route("admin.reports.print") }}'), '_blank');
        }

        function downloadReport() {
            window.location.href = buildUrl('{{ route("admin.reports.download") }}');
        }

        function downloadPDF() {
            window.location.href = buildUrl('{{ route("admin.reports.download-pdf") }}');
        }
    </script>
</body>
</html>
