<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>E-Request - Upload Credentials</title>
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
                <div class="flex-1 p-8 overflow-y-auto main-content mt-6">
                    <!-- Main Title Section -->
                    <div class="mb-8">
                        <h2 class="text-4xl font-bold text-gray-900 mb-4 uppercase">
                            UPLOAD CREDENTIALS
                        </h2>
                        <p class="text-lg text-gray-600 mb-8">Upload your required documents for document requests</p>
                        
                        <!-- Error Message -->
                        @if(session('error'))
                            <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
                                <div class="flex items-center">
                                    <i class="fas fa-exclamation-circle text-red-600 mr-3"></i>
                                    <div>
                                        <h4 class="text-red-800 font-semibold">Action Required</h4>
                                        <p class="text-red-700 text-sm">{{ session('error') }}</p>
                                    </div>
                                </div>
                            </div>
                        @endif
                        
                        <!-- Upload Cards Section -->
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                            <!-- Upload 2x2 ID Card -->
                            <div class="bg-gray-100 rounded-lg p-6 border-2 border-dashed border-gray-300 hover:border-blue-400 transition-colors cursor-pointer upload-card" data-type="2x2-id">
                                <div class="flex flex-col items-center text-center">
                                    <div class="w-16 h-16 bg-gray-800 rounded-lg flex items-center justify-center mb-4">
                                        <i class="fas fa-cloud-upload-alt text-2xl text-white"></i>
                                    </div>
                                    <h3 class="text-lg font-semibold text-gray-800 mb-2">Upload 2x2 ID <span class="text-red-500">*</span></h3>
                                    <p class="text-sm text-gray-600 mb-4">Upload your 2x2 ID photo</p>
                                    <input type="file" id="2x2-id" name="2x2-id" accept="image/*" class="hidden" onchange="handleFileUpload(this, '2x2-id')">
                                    <button type="button" onclick="document.getElementById('2x2-id').click()" class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-blue-700 transition-colors">
                                        Choose File
                                    </button>
                                </div>
                            </div>

                            <!-- Upload Birth Certificate Card -->
                            <div class="bg-gray-100 rounded-lg p-6 border-2 border-dashed border-gray-300 hover:border-blue-400 transition-colors cursor-pointer upload-card" data-type="birth-certificate">
                                <div class="flex flex-col items-center text-center">
                                    <div class="w-16 h-16 bg-gray-800 rounded-lg flex items-center justify-center mb-4">
                                        <i class="fas fa-cloud-upload-alt text-2xl text-white"></i>
                                    </div>
                                    <h3 class="text-lg font-semibold text-gray-800 mb-2">Birth Certificate <span class="text-red-500">*</span></h3>
                                    <p class="text-sm text-gray-600 mb-4">Upload your birth certificate</p>
                                    <input type="file" id="birth-certificate" name="birth-certificate" accept="image/*,.pdf" class="hidden" onchange="handleFileUpload(this, 'birth-certificate')">
                                    <button type="button" onclick="document.getElementById('birth-certificate').click()" class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-blue-700 transition-colors">
                                        Choose File
                                    </button>
                                </div>
                            </div>

                            <!-- Upload Good Moral Card -->
                            <div class="bg-gray-100 rounded-lg p-6 border-2 border-dashed border-gray-300 hover:border-blue-400 transition-colors cursor-pointer upload-card" data-type="good-moral">
                                <div class="flex flex-col items-center text-center">
                                    <div class="w-16 h-16 bg-gray-800 rounded-lg flex items-center justify-center mb-4">
                                        <i class="fas fa-cloud-upload-alt text-2xl text-white"></i>
                                    </div>
                                    <h3 class="text-lg font-semibold text-gray-800 mb-2">Good Moral</h3>
                                    <p class="text-sm text-gray-500 mb-1">Upload when available</p>
                                    <p class="text-sm text-gray-600 mb-4">Upload your good moral certificate</p>
                                    <input type="file" id="good-moral" name="good-moral" accept="image/*,.pdf" class="hidden" onchange="handleFileUpload(this, 'good-moral')">
                                    <button type="button" onclick="document.getElementById('good-moral').click()" class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-blue-700 transition-colors">
                                        Choose File
                                    </button>
                                </div>
                            </div>

                            <!-- Upload Form 138 Card -->
                            <div class="bg-gray-100 rounded-lg p-6 border-2 border-dashed border-gray-300 hover:border-blue-400 transition-colors cursor-pointer upload-card" data-type="form-138">
                                <div class="flex flex-col items-center text-center">
                                    <div class="w-16 h-16 bg-gray-800 rounded-lg flex items-center justify-center mb-4">
                                        <i class="fas fa-cloud-upload-alt text-2xl text-white"></i>
                                    </div>
                                    <h3 class="text-lg font-semibold text-gray-800 mb-2">Form 138 or ToR</h3>
                                    <p class="text-sm text-gray-500 mb-1">Upload when available</p>
                                    <p class="text-sm text-gray-600 mb-4">Upload your Form 138/ToR</p>
                                    <input type="file" id="form-138" name="form-138" accept="image/*,.pdf" class="hidden" onchange="handleFileUpload(this, 'form-138')">
                                    <button type="button" onclick="document.getElementById('form-138').click()" class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-blue-700 transition-colors">
                                        Choose File
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Previously Uploaded Files -->
                        @if(Auth::user()->uploaded_credentials)
                            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-8">
                                <div class="flex justify-between items-center mb-4">
                                    <h3 class="text-lg font-semibold text-gray-800">Previously Uploaded Files</h3>
                                    <button id="remove-all-files" class="bg-red-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-red-700 transition-colors">
                                        <i class="fas fa-trash mr-2"></i>
                                        Remove All
                                    </button>
                                </div>
                                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4" id="previous-uploads">
                                    @php
                                        $uploadedFiles = json_decode(Auth::user()->uploaded_credentials, true);
                                        $requiredTypes = ['2x2-id', 'birth-certificate', 'good-moral', 'form-138'];
                                    @endphp
                                    @foreach($requiredTypes as $type)
                                        <div class="bg-green-50 border border-green-200 rounded-lg p-4 relative">
                                            @if(isset($uploadedFiles[$type]))
                                                <button class="absolute top-2 right-2 text-red-600 hover:text-red-800 transition-colors remove-file-btn" data-type="{{ $type }}" title="Remove this file">
                                                    <i class="fas fa-times-circle"></i>
                                                </button>
                                                <div class="flex items-center">
                                                    <i class="fas fa-check-circle text-green-600 mr-2"></i>
                                                    <div class="flex-1">
                                                        <div class="text-sm font-medium text-green-800">{{ ucfirst(str_replace('-', ' ', $type)) }}</div>
                                                        @php
                                                            $fileExtension = strtolower(pathinfo($uploadedFiles[$type], PATHINFO_EXTENSION));
                                                            $imageUrl = asset('storage/' . $uploadedFiles[$type]);
                                                        @endphp
                                                        @if(in_array($fileExtension, ['jpg', 'jpeg', 'png', 'gif']))
                                                            <div class="mt-2">
                                                                <img src="{{ $imageUrl }}" alt="{{ ucfirst(str_replace('-', ' ', $type)) }} Preview" class="w-20 h-20 object-cover rounded-md border border-gray-200">
                                                            </div>
                                                        @else
                                                            <div class="text-xs text-green-600 truncate mt-1">{{ basename($uploadedFiles[$type]) }}</div>
                                                        @endif
                                                    </div>
                                                </div>
                                            @else
                                                <div class="flex items-center">
                                                    <i class="fas fa-times-circle text-red-500 mr-2"></i>
                                                    <div class="flex-1">
                                                        <div class="text-sm font-medium text-gray-600">{{ ucfirst(str_replace('-', ' ', $type)) }}</div>
                                                        <div class="text-xs text-gray-500 mt-1">Not uploaded</div>
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <!-- Upload Status and Actions -->
                        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-8">
                            <h3 class="text-lg font-semibold text-gray-800 mb-4">Upload New Files</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4" id="upload-status">
                                <!-- Status will be populated by JavaScript -->
                            </div>
                            <div class="mt-6 flex justify-center">
                                <button id="submit-uploads" class="bg-green-600 text-white px-8 py-3 rounded-lg text-lg font-semibold hover:bg-green-700 transition-colors disabled:bg-gray-400 disabled:cursor-not-allowed" disabled>
                                    SUBMIT UPLOADS
                                </button>
                            </div>
                        </div>

                        <!-- Success Message -->
                        <div id="success-message" class="hidden bg-green-50 border border-green-200 rounded-lg p-4 mb-6">
                            <div class="flex items-center">
                                <i class="fas fa-check-circle text-green-600 mr-3"></i>
                                <div>
                                    <h4 class="text-green-800 font-semibold">Credentials Uploaded Successfully!</h4>
                                    <p class="text-green-700 text-sm">Your credentials have been saved and are ready for document requests.</p>
                                </div>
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
                        
                        <div class="bg-gray-100 p-4 rounded-lg">
                            <div class="font-semibold text-gray-800 mb-2">STEP #4</div>
                            <p class="text-sm text-gray-600">Upload your Clearance form and send your request</p>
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

        // File upload functionality
        const uploadedFiles = {};
        const submitButton = document.getElementById('submit-uploads');
        const uploadStatus = document.getElementById('upload-status');

        function handleFileUpload(input, type) {
            const file = input.files[0];
            if (file) {
                // Store the file
                uploadedFiles[type] = file;
                
                // Update UI
                updateUploadStatus(type, file.name);
                updateSubmitButton();
            }
        }

        function updateUploadStatus(type, fileName) {
            const statusContainer = document.getElementById('upload-status');
            const existingStatus = document.getElementById(`status-${type}`);
            
            if (existingStatus) {
                existingStatus.remove();
            }

            const statusDiv = document.createElement('div');
            statusDiv.id = `status-${type}`;
            statusDiv.className = 'bg-green-50 border border-green-200 rounded-lg p-4';
            statusDiv.innerHTML = `
                <div class="flex items-center">
                    <i class="fas fa-check-circle text-green-600 mr-2"></i>
                    <div>
                        <div class="text-sm font-medium text-green-800">${getDisplayName(type)}</div>
                        <div class="text-xs text-green-600 truncate">${fileName}</div>
                    </div>
                </div>
            `;
            
            statusContainer.appendChild(statusDiv);
        }

        function getDisplayName(type) {
            const names = {
                '2x2-id': '2x2 ID',
                'birth-certificate': 'Birth Certificate',
                'good-moral': 'Good Moral',
                'form-138': 'Form 138 or ToR'
            };
            return names[type] || type;
        }

        function updateSubmitButton() {
            const hasFiles = Object.keys(uploadedFiles).length > 0;
            submitButton.disabled = !hasFiles;
            
            if (hasFiles) {
                submitButton.textContent = `SUBMIT UPLOADS (${Object.keys(uploadedFiles).length}/4)`;
            } else {
                submitButton.textContent = 'SUBMIT UPLOADS';
            }
        }

        // Handle submit button click
        submitButton.addEventListener('click', function() {
            if (Object.keys(uploadedFiles).length === 0) {
                alert('Please upload at least one file before submitting.');
                return;
            }

            // Create FormData for file upload
            const formData = new FormData();
            Object.keys(uploadedFiles).forEach(key => {
                formData.append(key, uploadedFiles[key]);
            });

            // Show loading state
            submitButton.disabled = true;
            submitButton.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>UPLOADING...';

            // Upload files
            fetch('/dashboard/upload-credentials', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Show success message
                    const successMessage = document.getElementById('success-message');
                    successMessage.classList.remove('hidden');
                    
                    // Reset form
                    Object.keys(uploadedFiles).forEach(key => {
                        document.getElementById(key).value = '';
                    });
                    // Clear the uploadedFiles object properly
                    for (let key in uploadedFiles) {
                        delete uploadedFiles[key];
                    }
                    uploadStatus.innerHTML = '';
                    updateSubmitButton();
                    
                    // Hide success message after 3 seconds and reload
                    setTimeout(() => {
                        successMessage.classList.add('hidden');
                        window.location.reload();
                    }, 3000);
                } else {
                    alert('Upload failed: ' + (data.message || 'Unknown error'));
                }
            })
            .catch(error => {
                console.error('Upload error:', error);
                alert('Upload failed. Please try again.');
            })
            .finally(() => {
                submitButton.disabled = false;
                submitButton.innerHTML = 'SUBMIT UPLOADS';
            });
        });

        // Add click handlers to upload cards (only for the card area, not the button)
        document.querySelectorAll('.upload-card').forEach(card => {
            card.addEventListener('click', function(e) {
                // Don't trigger if clicking on the button itself
                if (e.target.tagName === 'BUTTON' || e.target.closest('button')) {
                    return;
                }
                const type = this.getAttribute('data-type');
                const input = document.getElementById(type);
                input.click();
            });
        });

        // Remove individual file functionality
        document.addEventListener('click', function(e) {
            if (e.target.closest('.remove-file-btn')) {
                const button = e.target.closest('.remove-file-btn');
                const fileType = button.getAttribute('data-type');
                
                if (confirm(`Are you sure you want to remove the ${getDisplayName(fileType)} file?`)) {
                    removeFile(fileType);
                }
            }
        });

        // Remove all files functionality
        document.getElementById('remove-all-files').addEventListener('click', function() {
            if (confirm('Are you sure you want to remove all uploaded files? This action cannot be undone.')) {
                removeAllFiles();
            }
        });

        function removeFile(fileType) {
            fetch('/dashboard/remove-credential', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ type: fileType })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Remove the file card from the UI
                    const fileCard = document.querySelector(`[data-type="${fileType}"]`).closest('.bg-green-50');
                    if (fileCard) {
                        fileCard.remove();
                    }
                    
                    // Check if no files left, hide the section
                    const remainingFiles = document.querySelectorAll('#previous-uploads .bg-green-50');
                    if (remainingFiles.length === 0) {
                        document.querySelector('#previous-uploads').closest('.bg-white').style.display = 'none';
                    }
                    
                    showMessage('File removed successfully!', 'success');
                } else {
                    showMessage('Error removing file: ' + (data.message || 'Unknown error'), 'error');
                }
            })
            .catch(error => {
                console.error('Remove file error:', error);
                showMessage('Error removing file. Please try again.', 'error');
            });
        }

        function removeAllFiles() {
            fetch('/dashboard/remove-all-credentials', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Hide the entire previously uploaded files section
                    const section = document.querySelector('#previous-uploads').closest('.bg-white');
                    if (section) {
                        section.style.display = 'none';
                    }
                    
                    showMessage('All files removed successfully!', 'success');
                } else {
                    showMessage('Error removing files: ' + (data.message || 'Unknown error'), 'error');
                }
            })
            .catch(error => {
                console.error('Remove all files error:', error);
                showMessage('Error removing files. Please try again.', 'error');
            });
        }

        function showMessage(message, type) {
            // Remove existing messages
            const existingMessages = document.querySelectorAll('.message-toast');
            existingMessages.forEach(msg => msg.remove());
            
            const messageDiv = document.createElement('div');
            messageDiv.className = `message-toast fixed top-4 right-4 z-50 p-4 rounded-lg shadow-lg ${
                type === 'success' ? 'bg-green-50 border border-green-200 text-green-800' : 'bg-red-50 border border-red-200 text-red-800'
            }`;
            messageDiv.innerHTML = `
                <div class="flex items-center">
                    <i class="fas ${type === 'success' ? 'fa-check-circle text-green-600' : 'fa-exclamation-circle text-red-600'} mr-3"></i>
                    <span>${message}</span>
                </div>
            `;
            
            document.body.appendChild(messageDiv);
            
            // Remove message after 3 seconds
            setTimeout(() => {
                messageDiv.remove();
            }, 3000);
        }
    </script>
</body>
</html>
