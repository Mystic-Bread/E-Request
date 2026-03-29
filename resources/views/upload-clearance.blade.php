<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>E-Request - Upload Clearance</title>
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
                <div class="flex-1 p-8 overflow-y-auto main-content">
                    <!-- Upload Clearance Section -->
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                        <!-- Header -->
                        <div class="text-white px-6 py-4 rounded-t-lg" style="background-color: #023e8a;">
                            <h2 class="text-xl font-semibold">UPLOAD CLEARANCE DOCUMENT</h2>
                        </div>

                        <div class="p-6">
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

                            <!-- Send to Registrar Form -->
                            <div class="mb-6">
                                <h4 class="text-lg font-semibold text-gray-800 mb-4">Send Your Request to Registrar</h4>
                                
                                @if(isset($pendingData) && !empty($selectedDocuments))
                                    <!-- Display the documents you selected -->
                                    <div class="bg-green-50 border-2 border-green-300 rounded-lg p-4 mb-4">
                                        <div class="flex items-start">
                                            <i class="fas fa-file-alt text-green-600 mr-3 mt-1 text-xl"></i>
                                            <div class="flex-1">
                                                <h5 class="font-bold text-green-800 mb-2 text-lg">📋 Review Your Documents</h5>
                                                <div class="text-sm text-green-700">
                                                    <p class="font-semibold mb-3">Documents you requested:</p>
                                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                                        @foreach($selectedDocuments as $docKey => $quantity)
                                                            @if($quantity > 0 && isset($documents[$docKey]))
                                                                <div class="bg-white rounded-lg p-3 border border-green-200 shadow-sm">
                                                                    <div class="flex items-center justify-between">
                                                                        <div class="flex-1">
                                                                            <h6 class="font-semibold text-gray-800 text-sm">{{ $documents[$docKey]['name'] }}</h6>
                                                                            <p class="text-xs text-gray-600">Quantity: {{ $quantity }}</p>
                                                                            <p class="text-xs text-gray-600">Price: P {{ $documents[$docKey]['price'] }}{{ isset($documents[$docKey]['unit']) ? '/' . $documents[$docKey]['unit'] : '' }}</p>
                                                                        </div>
                                                                        <div class="ml-3">
                                                                            <a href="{{ route('documents.show', $docKey) }}" 
                                                                               target="_blank"
                                                                               class="inline-flex items-center bg-blue-600 text-white text-xs px-3 py-1.5 rounded-lg hover:bg-blue-700 transition-colors">
                                                                                <i class="fas fa-eye mr-1"></i>
                                                                                Preview
                                                                            </a>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            @endif
                                                        @endforeach
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <div class="bg-blue-50 border-2 border-blue-300 rounded-lg p-4 mb-4">
                                        <div class="flex items-start">
                                            <i class="fas fa-info-circle text-blue-600 mr-3 mt-1 text-xl"></i>
                                            <div class="flex-1">
                                                <h5 class="font-bold text-blue-800 mb-2 text-lg">ℹ️ No Active Request</h5>
                                                <p class="text-sm text-blue-700">No active document request found. Please start by selecting documents from the document request page.</p>
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                <div class="bg-blue-50 border border-blue-200 rounded-lg p-5 mb-4">
                                    <div class="flex items-start">
                                        <i class="fas fa-info-circle text-blue-600 mr-4 mt-1 text-xl"></i>
                                        <div>
                                            <h5 class="font-bold text-blue-800 mb-3 text-lg">Instructions:</h5>
                                            <ul class="text-base text-blue-700 space-y-2">
                                                <li>• Attach your completed clearance document (PDF or Word document only - no images)</li>
                                                <li>• Make sure the document is signed and dated</li>
                                                <li>• File size should not exceed 10MB</li>
                                                <li>• Your request will be sent directly to the registrar office</li>
                                                <li>• Get all of Department heads approval of your clearance</li>
                                                <li class="font-semibold">• Go to the Cashier's Office to pay for your requested documents</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>

                                <form id="clearance-upload-form" method="POST" action="{{ route('upload-clearance.store') }}" enctype="multipart/form-data" class="space-y-4">
                                    @csrf
                                    <div>
                                        <label for="clearance_file" class="block text-sm font-medium text-gray-700 mb-2">Clearance Document *</label>
                                        <input type="file" id="clearance_file" name="clearance_file" accept=".pdf,.doc,.docx" required
                                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                               onchange="handleFileSelect(this)">
                                        <p class="text-xs text-gray-500 mt-1">PDF or Word documents only (.pdf, .doc, .docx) - maximum 10MB. Image files (JPG, PNG) are not accepted.</p>
                                    </div>
                                </form>

                                <!-- Document Preview Section -->
                                <div id="document-preview" class="hidden mt-6">
                                    <div class="bg-gray-50 border-2 border-dashed border-gray-300 rounded-lg p-6">
                                        <div class="text-center">
                                            <i class="fas fa-file-pdf text-6xl text-red-500 mb-4"></i>
                                            <h3 class="text-lg font-semibold text-gray-800 mb-2" id="preview-file-name">Selected File</h3>
                                            <p class="text-sm text-gray-600 mb-4" id="preview-file-info">File information will appear here</p>
                                            
                                            <!-- File Information Card -->
                                            <div class="bg-white rounded-lg p-4 text-left mb-4 shadow-sm">
                                                <h4 class="font-semibold text-gray-800 mb-3 flex items-center">
                                                    <i class="fas fa-info-circle text-blue-600 mr-2"></i>
                                                    Document Information
                                                </h4>
                                                <div class="grid grid-cols-1 md:grid-cols-2 gap-3 text-sm">
                                                    <div>
                                                        <span class="font-medium text-gray-600">File Name:</span>
                                                        <p class="text-gray-800" id="preview-file-name-detail">-</p>
                                                    </div>
                                                    <div>
                                                        <span class="font-medium text-gray-600">File Size:</span>
                                                        <p class="text-gray-800" id="preview-file-size">-</p>
                                                    </div>
                                                    <div>
                                                        <span class="font-medium text-gray-600">File Type:</span>
                                                        <p class="text-gray-800" id="preview-file-type">-</p>
                                                    </div>
                                                    <div>
                                                        <span class="font-medium text-gray-600">Last Modified:</span>
                                                        <p class="text-gray-800" id="preview-file-date">-</p>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Preview Actions -->
                                            <div class="flex justify-center space-x-4">
                                                <button type="button" id="preview-pdf-btn" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                                                    <i class="fas fa-eye mr-2"></i>Preview PDF
                                                </button>
                                                <button type="button" id="remove-file-btn" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition-colors">
                                                    <i class="fas fa-times mr-2"></i>Remove File
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- PDF Preview Modal -->
                                <div id="pdf-preview-modal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden">
                                    <div class="flex items-center justify-center min-h-screen p-4">
                                        <div class="bg-white rounded-lg max-w-4xl w-full max-h-[90vh] flex flex-col">
                                            <div class="flex items-center justify-between p-4 border-b">
                                                <h3 class="text-lg font-semibold text-gray-800" id="modal-file-name">PDF Preview</h3>
                                                <button type="button" id="close-preview-modal" class="text-gray-400 hover:text-gray-600">
                                                    <i class="fas fa-times text-xl"></i>
                                                </button>
                                            </div>
                                            <div class="flex-1 p-4">
                                                <iframe id="pdf-preview-iframe" src="" class="w-full h-96 border rounded"></iframe>
                                            </div>
                                            <div class="flex justify-end space-x-3 p-4 border-t">
                                                <button type="button" id="download-pdf-btn" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition-colors">
                                                    <i class="fas fa-download mr-2"></i>Download PDF
                                                </button>
                                                <button type="button" id="close-preview-modal-btn" class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition-colors">
                                                    Close
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>



                            <!-- Action Buttons -->
                            <div class="flex justify-between pt-4">
                                <a href="{{ route('clearance') }}" class="bg-gray-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-gray-700 transition-colors">
                                    <i class="fas fa-arrow-left mr-2"></i>Back to Clearance
                                </a>
                                <button type="submit" form="clearance-upload-form" class="bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-blue-700 transition-colors">
                                    <i class="fas fa-paper-plane mr-2"></i>Request Now
                                </button>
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
                        
                        <div class="bg-green-100 p-4 rounded-lg border-2 border-green-300">
                            <div class="font-semibold text-green-800 mb-2">STEP #4 (CURRENT)</div>
                            <p class="text-sm text-green-700">Upload your Clearance form and send your request</p>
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

        // Global variable to store selected file
        let selectedFile = null;

        // Handle file selection
        function handleFileSelect(input) {
            const file = input.files[0];
            if (file) {
                selectedFile = file;
                showDocumentPreview(file);
            } else {
                hideDocumentPreview();
            }
        }

        // Show document preview
        function showDocumentPreview(file) {
            const previewSection = document.getElementById('document-preview');
            const fileName = document.getElementById('preview-file-name');
            const fileInfo = document.getElementById('preview-file-info');
            const fileNameDetail = document.getElementById('preview-file-name-detail');
            const fileSize = document.getElementById('preview-file-size');
            const fileType = document.getElementById('preview-file-type');
            const fileDate = document.getElementById('preview-file-date');

            // Update file information
            fileName.textContent = file.name;
            fileInfo.textContent = `Ready to upload - ${formatFileSize(file.size)}`;
            fileNameDetail.textContent = file.name;
            fileSize.textContent = formatFileSize(file.size);
            fileType.textContent = file.type || 'application/pdf';
            fileDate.textContent = new Date(file.lastModified).toLocaleDateString();

            // Show preview section
            previewSection.classList.remove('hidden');
        }

        // Hide document preview
        function hideDocumentPreview() {
            const previewSection = document.getElementById('document-preview');
            previewSection.classList.add('hidden');
            selectedFile = null;
        }

        // Format file size
        function formatFileSize(bytes) {
            if (bytes === 0) return '0 Bytes';
            const k = 1024;
            const sizes = ['Bytes', 'KB', 'MB', 'GB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
        }

        // Preview PDF in modal
        function previewPDF() {
            if (!selectedFile) return;

            const modal = document.getElementById('pdf-preview-modal');
            const iframe = document.getElementById('pdf-preview-iframe');
            const modalFileName = document.getElementById('modal-file-name');

            // Create object URL for the file
            const fileUrl = URL.createObjectURL(selectedFile);
            
            // Set iframe source
            iframe.src = fileUrl;
            modalFileName.textContent = selectedFile.name;
            
            // Show modal
            modal.classList.remove('hidden');
        }

        // Close PDF preview modal
        function closePDFPreview() {
            const modal = document.getElementById('pdf-preview-modal');
            const iframe = document.getElementById('pdf-preview-iframe');
            
            // Clean up object URL
            if (iframe.src) {
                URL.revokeObjectURL(iframe.src);
                iframe.src = '';
            }
            
            // Hide modal
            modal.classList.add('hidden');
        }

        // Download PDF
        function downloadPDF() {
            if (!selectedFile) return;

            const link = document.createElement('a');
            link.href = URL.createObjectURL(selectedFile);
            link.download = selectedFile.name;
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        }

        // Remove selected file
        function removeFile() {
            const fileInput = document.getElementById('clearance_file');
            fileInput.value = '';
            hideDocumentPreview();
        }

        document.addEventListener('DOMContentLoaded', function() {
            console.log('Upload clearance functionality loaded');
            
            // Event listeners for preview functionality
            document.getElementById('preview-pdf-btn').addEventListener('click', previewPDF);
            document.getElementById('remove-file-btn').addEventListener('click', removeFile);
            document.getElementById('close-preview-modal').addEventListener('click', closePDFPreview);
            document.getElementById('close-preview-modal-btn').addEventListener('click', closePDFPreview);
            document.getElementById('download-pdf-btn').addEventListener('click', downloadPDF);

            // Close modal when clicking outside
            document.getElementById('pdf-preview-modal').addEventListener('click', function(e) {
                if (e.target === this) {
                    closePDFPreview();
                }
            });

            // Clearance preview functionality for existing files
            document.querySelectorAll('.preview-file').forEach(button => {
                button.addEventListener('click', function() {
                    const fileUrl = this.dataset.fileUrl;
                    const fileTitle = this.dataset.fileTitle;
                    const previewArea = document.getElementById('clearance-preview');
                    
                    previewArea.style.display = 'block';
                    previewArea.innerHTML = `
                        <div class="text-center py-8">
                            <div class="bg-white border-2 border-dashed border-gray-300 rounded-lg p-8">
                                <i class="fas fa-file-pdf text-6xl text-red-500 mb-4"></i>
                                <h3 class="text-lg font-semibold text-gray-800 mb-2">${fileTitle}</h3>
                                <p class="text-sm text-gray-600 mb-4">PDF Document Preview</p>
                                <div class="bg-gray-50 rounded-lg p-4 text-left mb-4">
                                    <h4 class="font-semibold text-gray-800 mb-2">Document Information:</h4>
                                    <p class="text-sm text-gray-600">Student: {{ Auth::user()->first_name ?? 'N/A' }} {{ Auth::user()->surname ?? 'N/A' }}</p>
                                    <p class="text-sm text-gray-600">Student Number: {{ Auth::user()->student_number ?? 'N/A' }}</p>
                                    <p class="text-sm text-gray-600">Course: {{ Auth::user()->course_program ?? 'N/A' }}</p>
                                    <p class="text-sm text-gray-600">Date: ${new Date().toLocaleDateString()}</p>
                                </div>
                                <div class="flex justify-center space-x-4">
                                    <a href="${fileUrl}" target="_blank" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                                        <i class="fas fa-external-link-alt mr-2"></i>Open in New Tab
                                    </a>
                                    <a href="${fileUrl}" download class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition-colors">
                                        <i class="fas fa-download mr-2"></i>Download PDF
                                    </a>
                                </div>
                            </div>
                        </div>
                    `;
                });
            });
        });

        // Delete functions
        function deleteClearanceUpload(clearanceId) {
            if (confirm('Are you sure you want to delete this clearance document? This action cannot be undone.')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '{{ route("clearance-uploads.delete", ":id") }}'.replace(':id', clearanceId);
                
                const csrfToken = document.createElement('input');
                csrfToken.type = 'hidden';
                csrfToken.name = '_token';
                csrfToken.value = '{{ csrf_token() }}';
                
                const methodField = document.createElement('input');
                methodField.type = 'hidden';
                methodField.name = '_method';
                methodField.value = 'DELETE';
                
                form.appendChild(csrfToken);
                form.appendChild(methodField);
                document.body.appendChild(form);
                form.submit();
            }
        }

        function deleteDocumentRequest(requestId) {
            if (confirm('Are you sure you want to delete your entire document request? This will also delete all associated clearance files. This action cannot be undone.')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '{{ route("document-requests.delete", ":id") }}'.replace(':id', requestId);
                
                const csrfToken = document.createElement('input');
                csrfToken.type = 'hidden';
                csrfToken.name = '_token';
                csrfToken.value = '{{ csrf_token() }}';
                
                const methodField = document.createElement('input');
                methodField.type = 'hidden';
                methodField.name = '_method';
                methodField.value = 'DELETE';
                
                form.appendChild(csrfToken);
                form.appendChild(methodField);
                document.body.appendChild(form);
                form.submit();
            }
        }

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
