<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>E-Request - Document Request</title>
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
        .tab-panel {
            display: none;
        }
        .tab-panel.active {
            display: block;
        }
        .tab-button.active {
            background-color: rgba(255,255,255,0.3) !important;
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
                        <form method="POST" action="{{ route('logout') }}" id="logout-form">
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
                    <!-- Document Request Form -->
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                        <!-- Form Header -->
                        <div class="text-white px-6 py-4 rounded-t-lg" style="background-color: #023e8a;">
                            <h2 class="text-xl font-semibold">DOCUMENT REQUEST FORM</h2>
                        </div>

                        <form method="POST" action="/document-request" class="p-6">
                            @csrf
                            
                            <!-- Student Information Section -->
                            <div class="mb-8">
                                <h3 class="text-lg font-semibold text-gray-800 mb-4">STUDENT INFORMATION</h3>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label for="student_number" class="block text-sm font-medium text-gray-700 mb-2">Student Number *</label>
                                        <input type="text" id="student_number" name="student_number" value="{{ $user->student_number ?? '' }}" required readonly
                                               class="w-full px-3 py-2 border border-gray-300 rounded-md bg-gray-100 cursor-not-allowed">
                                    </div>
                                    <div>
                                        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email {{ $user->email ? '*' : '(Optional)' }}</label>
                                        <input type="email" id="email" name="email" value="{{ $user->email ?? '' }}" {{ $user->email ? 'required' : '' }} readonly
                                               class="w-full px-3 py-2 border border-gray-300 rounded-md bg-gray-100 cursor-not-allowed">
                                    </div>
                                    <div>
                                        <label for="contact_no" class="block text-sm font-medium text-gray-700 mb-2">Contact No. *</label>
                                        <input type="tel" id="contact_no" name="contact_no" value="{{ $user->phone ?? '' }}" required readonly
                                               class="w-full px-3 py-2 border border-gray-300 rounded-md bg-gray-100 cursor-not-allowed">
                                    </div>
                                    <div>
                                        <label for="surname" class="block text-sm font-medium text-gray-700 mb-2">Surname *</label>
                                        <input type="text" id="surname" name="surname" value="{{ $user->last_name ?? '' }}" required readonly
                                               class="w-full px-3 py-2 border border-gray-300 rounded-md bg-gray-100 cursor-not-allowed">
                                    </div>
                                    <div>
                                        <label for="first_name" class="block text-sm font-medium text-gray-700 mb-2">First name *</label>
                                        <input type="text" id="first_name" name="first_name" value="{{ $user->first_name ?? '' }}" required readonly
                                               class="w-full px-3 py-2 border border-gray-300 rounded-md bg-gray-100 cursor-not-allowed">
                                    </div>
                                    <div>
                                        <label for="middle_initial" class="block text-sm font-medium text-gray-700 mb-2">Middle Initial (Optional)</label>
                                        <input type="text" id="middle_initial" name="middle_initial" value="{{ $user->middle_name ?? '' }}" readonly
                                               class="w-full px-3 py-2 border border-gray-300 rounded-md bg-gray-100 cursor-not-allowed">
                                    </div>
                                    <div class="md:col-span-2">
                                        <label for="course_program" class="block text-sm font-medium text-gray-700 mb-2">Course/Program *</label>
                                        <input type="text" id="course_program" name="course_program" value="{{ $user->course ?? '' }}" required readonly
                                               class="w-full px-3 py-2 border border-gray-300 rounded-md bg-gray-100 cursor-not-allowed">
                                    </div>
                                </div>
                            </div>

                            <!-- Documents Available Section -->
                            <div class="mb-8">
                                <h3 class="text-lg font-semibold text-gray-800 mb-4">DOCUMENTS AVAILABLE</h3>
                                <div class="overflow-x-auto">
                                    <table class="w-full border-collapse border border-gray-300">
                                        <thead>
                                            <tr class="bg-gray-50">
                                                <th class="border border-gray-300 px-4 py-2 text-left font-semibold text-gray-700">DOCUMENTS AVAILABLE</th>
                                                <th class="border border-gray-300 px-4 py-2 text-left font-semibold text-gray-700">CLEARANCE</th>
                                                <th class="border border-gray-300 px-4 py-2 text-left font-semibold text-gray-700">PRICE</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($documents as $key => $document)
                                                <tr class="hover:bg-blue-50 cursor-pointer transition-colors document-row" data-key="{{ $key }}">
                                                    <td class="border border-gray-300 px-4 py-2">
                                                        <div class="flex items-center">
                                                            <input type="checkbox" id="document_{{ $key }}" value="0" 
                                                                   class="mr-3 document-checkbox" data-key="{{ $key }}">
                                                            <label for="document_{{ $key }}" class="text-sm text-gray-700 cursor-pointer">{{ $document['name'] }}</label>
                                                        </div>
                                                    </td>
                                                    <td class="border border-gray-300 px-4 py-2 text-sm">
                                                        @if($document['requires_clearance'] ?? true)
                                                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-orange-100 text-orange-800">
                                                                <i class="fas fa-file-signature mr-1"></i>
                                                                Required
                                                            </span>
                                                        @else
                                                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                                                <i class="fas fa-times-circle mr-1"></i>
                                                                Not Required
                                                            </span>
                                                        @endif
                                                    </td>
                                                    <td class="border border-gray-300 px-4 py-2 text-sm text-gray-700">
                                                        @if(isset($document['price_per_page']) && $document['price_per_page'] > 0 && $document['price'] == 0)
                                                            P {{ number_format($document['price_per_page'], 0) }}/per page
                                                        @elseif(isset($document['price_per_page']) && $document['price_per_page'] > 0 && $document['price'] > 0)
                                                            P {{ number_format($document['price'], 0) }} + P {{ number_format($document['price_per_page'], 0) }}/per page
                                                        @else
                                                            P {{ number_format($document['price'], 0) }}
                                                        @endif
                                                    </td>
                                                    <input type="hidden" name="documents[{{ $key }}]" value="0" class="quantity-input-field" data-key="{{ $key }}">
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <!-- Submit Button -->
                            <div class="flex justify-end">
                                <button type="submit" id="next-to-clearance" class="bg-green-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-green-700 transition-colors">
                                    NEXT >
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Clearance Section (Hidden by default) -->
                    <div id="clearance-section" class="bg-white rounded-lg shadow-sm border border-gray-200 mt-6" style="display: none;">
                        <!-- Clearance Header -->
                        <div class="text-white px-6 py-4 rounded-t-lg" style="background-color: #023e8a;">
                            <h2 class="text-xl font-semibold">CLEARANCE FORM</h2>
                        </div>

                        <div class="p-6">
                            <!-- Clearance Preview and Download Section -->
                            <div class="mb-6">
                                <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                                    <div class="flex items-center justify-between mb-4">
                                        <h4 class="text-md font-semibold text-gray-800">Clearance Document</h4>
                                        <div class="flex space-x-2">
                                            <button type="button" id="preview-clearance" class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-blue-700 transition-colors">
                                                <i class="fas fa-eye mr-2"></i>Preview
                                            </button>
                                            <button type="button" id="download-clearance" class="bg-green-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-green-700 transition-colors">
                                                <i class="fas fa-download mr-2"></i>Download
                                            </button>
                                        </div>
                                    </div>
                                    
                                    <!-- Clearance Preview Area -->
                                    <div id="clearance-preview" class="border border-gray-300 rounded-lg p-4 bg-white min-h-96">
                                        <div class="text-center text-gray-500 py-8">
                                            <i class="fas fa-file-pdf text-4xl mb-4"></i>
                                            <p>Click "Preview" to view the clearance document</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Clearance Form -->
                            <form id="clearance-form" class="space-y-6">
                                @csrf
                                
                                <!-- Agreement Section -->
                                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                                    <h4 class="text-md font-semibold text-yellow-800 mb-3">Clearance Agreement</h4>
                                    <div class="space-y-3">
                                        <label class="flex items-start">
                                            <input type="checkbox" id="agreement-1" name="agreement[]" value="1" class="mt-1 mr-3" required>
                                            <span class="text-sm text-gray-700">I certify that all information provided is true and accurate.</span>
                                        </label>
                                        <label class="flex items-start">
                                            <input type="checkbox" id="agreement-2" name="agreement[]" value="2" class="mt-1 mr-3" required>
                                            <span class="text-sm text-gray-700">I understand that providing false information may result in rejection of my request.</span>
                                        </label>
                                        <label class="flex items-start">
                                            <input type="checkbox" id="agreement-3" name="agreement[]" value="3" class="mt-1 mr-3" required>
                                            <span class="text-sm text-gray-700">I agree to pay the required fees for the requested documents.</span>
                                        </label>
                                        <label class="flex items-start">
                                            <input type="checkbox" id="agreement-4" name="agreement[]" value="4" class="mt-1 mr-3" required>
                                            <span class="text-sm text-gray-700">I understand that processing time may vary and I will be notified via email.</span>
                                        </label>
                                    </div>
                                </div>

                                <!-- Digital Signature -->
                                <div>
                                    <label for="digital-signature" class="block text-sm font-medium text-gray-700 mb-2">Digital Signature *</label>
                                    <input type="text" id="digital-signature" name="digital_signature" 
                                           placeholder="Type your full name as digital signature" required
                                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                    <p class="text-xs text-gray-500 mt-1">By typing your name, you are providing your digital signature.</p>
                                </div>

                                <!-- Action Buttons -->
                                <div class="flex justify-between pt-4">
                                    <button type="button" id="back-to-request" class="bg-gray-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-gray-700 transition-colors">
                                        <i class="fas fa-arrow-left mr-2"></i>Back to Request
                                    </button>
                                    <button type="submit" id="submit-clearance" class="bg-green-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-green-700 transition-colors">
                                        <i class="fas fa-check mr-2"></i>Submit Clearance
                                    </button>
                                </div>
                            </form>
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
                        
                        <div class="bg-green-100 p-4 rounded-lg border-2 border-green-300">
                            <div class="font-semibold text-green-800 mb-2">STEP #2 (CURRENT)</div>
                            <p class="text-sm text-green-700">Choose your Document to Request</p>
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

        // Simple clearance functionality
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Document request functionality loaded');
            
            // Session is already validated by server-side middleware
            // No need to check again on page load - this was causing false redirects
            console.log('Document request page loaded, session is valid');
            
            // Form validation before submit
            const form = document.querySelector('form');
            if (form) {
                form.addEventListener('submit', function(e) {
                    console.log('Form submit triggered');
                    
                    // Check if any documents are selected (quantity > 0)
                    let hasSelectedDocuments = false;
                    document.querySelectorAll('.quantity-input-field').forEach(input => {
                        if (parseInt(input.value) > 0) {
                            hasSelectedDocuments = true;
                        }
                    });
                    
                    if (!hasSelectedDocuments) {
                        e.preventDefault();
                        alert('Please select at least one document before proceeding.');
                        return false;
                    }
                    
                    // Show loading state on button
                    const nextButton = document.getElementById('next-to-clearance');
                    if (nextButton) {
                        nextButton.disabled = true;
                        nextButton.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Processing...';
                    }
                    
                    // Allow form to submit normally
                    return true;
                });
            }
            
            // Back to request button
            const backButton = document.getElementById('back-to-request');
            if (backButton) {
                backButton.addEventListener('click', function() {
                    console.log('Back button clicked');
                    const clearanceSection = document.getElementById('clearance-section');
                    if (clearanceSection) {
                        clearanceSection.style.display = 'none';
                        console.log('Clearance section hidden');
                    }
                });
            } else {
                console.log('Back button not found (this is normal if clearance section is hidden)');
            }
            
            // Clearance preview functionality
            const previewButton = document.getElementById('preview-clearance');
            if (previewButton) {
                previewButton.addEventListener('click', function() {
                console.log('Preview button clicked');
                const previewArea = document.getElementById('clearance-preview');
                    if (previewArea) {
                        previewArea.innerHTML = `
                            <div class="text-center py-8">
                                <div class="bg-white border-2 border-dashed border-gray-300 rounded-lg p-8">
                                    <i class="fas fa-file-pdf text-6xl text-red-500 mb-4"></i>
                                    <h3 class="text-lg font-semibold text-gray-800 mb-2">Clearance Document Preview</h3>
                                    <p class="text-sm text-gray-600 mb-4">This is a preview of your clearance document</p>
                                    <div class="bg-gray-50 rounded-lg p-4 text-left">
                                        <h4 class="font-semibold text-gray-800 mb-2">Document Request Summary:</h4>
                                        <p class="text-sm text-gray-600">Student: ${document.getElementById('first_name').value} ${document.getElementById('surname').value}</p>
                                        <p class="text-sm text-gray-600">Student Number: ${document.getElementById('student_number').value}</p>
                                        <p class="text-sm text-gray-600">Course: ${document.getElementById('course_program').value}</p>
                                        <p class="text-sm text-gray-600">Date: ${new Date().toLocaleDateString()}</p>
                                    </div>
                                </div>
                            </div>
                        `;
                    }
                });
            } else {
                console.log('Preview button not found (this is normal if clearance section is hidden)');
            }
            
            // Clearance download functionality
            const downloadButton = document.getElementById('download-clearance');
            if (downloadButton) {
                downloadButton.addEventListener('click', function() {
                console.log('Download button clicked');
                const clearanceContent = `CLEARANCE DOCUMENT
University of Science and Technology of Southern Philippines

Student Information:
Name: ${document.getElementById('first_name').value} ${document.getElementById('surname').value}
Student Number: ${document.getElementById('student_number').value}
Course: ${document.getElementById('course_program').value}
Email: ${document.getElementById('email').value}

This is to certify that the above-named student has completed all requirements
and is cleared to request the following documents:

[List of selected documents would appear here]

Date: ${new Date().toLocaleDateString()}
Signature: _________________________`;
                
                const blob = new Blob([clearanceContent], { type: 'text/plain' });
                const url = window.URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.href = url;
                a.download = 'clearance_' + document.getElementById('student_number').value + '_' + new Date().toISOString().split('T')[0] + '.txt';
                document.body.appendChild(a);
                a.click();
                    document.body.removeChild(a);
                    window.URL.revokeObjectURL(url);
                });
            } else {
                console.log('Download button not found (this is normal if clearance section is hidden)');
            }
            
            // Clearance form submission
            const clearanceForm = document.getElementById('clearance-form');
            if (clearanceForm) {
                clearanceForm.addEventListener('submit', function(e) {
                e.preventDefault();
                console.log('Clearance form submitted');
                
                const checkboxes = document.querySelectorAll('input[name="agreement[]"]');
                let allChecked = true;
                checkboxes.forEach(checkbox => {
                    if (!checkbox.checked) {
                        allChecked = false;
                    }
                });
                
                if (!allChecked) {
                    alert('Please agree to all terms and conditions.');
                    return;
                }
                
                const signature = document.getElementById('digital-signature').value.trim();
                if (signature.length < 3) {
                    alert('Please provide a valid digital signature.');
                    return;
                }
                
                alert('Clearance form submitted successfully! You will be redirected to the payment page.');
                });
            } else {
                console.log('Clearance form not found (this is normal if clearance section is hidden)');
            }

            // Document selection functionality (quantity is always 1 when selected)
            console.log('Setting up document selection functionality...');
            const checkboxes = document.querySelectorAll('.document-checkbox');
            const documentRows = document.querySelectorAll('.document-row');
            
            console.log('Found checkboxes:', checkboxes.length);

            // Function to update row selection state
            function updateRowSelection(key, isSelected) {
                const row = document.querySelector(`.document-row[data-key="${key}"]`);
                const quantityInput = document.querySelector(`.quantity-input-field[data-key="${key}"]`);
                const checkbox = document.querySelector(`.document-checkbox[data-key="${key}"]`);
                
                if (isSelected) {
                    row.classList.add('bg-blue-100');
                    row.classList.remove('hover:bg-blue-50');
                    quantityInput.value = 1;
                    checkbox.value = 1;
                    checkbox.checked = true;
                } else {
                    row.classList.remove('bg-blue-100');
                    row.classList.add('hover:bg-blue-50');
                    quantityInput.value = 0;
                    checkbox.value = 0;
                    checkbox.checked = false;
                }
            }

            // Handle row clicks - click anywhere on the row to select/deselect
            documentRows.forEach(row => {
                row.addEventListener('click', function(e) {
                    // Don't trigger if clicking directly on the checkbox (it handles itself)
                    if (e.target.type === 'checkbox') return;
                    
                    const key = this.dataset.key;
                    const checkbox = document.querySelector(`.document-checkbox[data-key="${key}"]`);
                    
                    // Toggle the checkbox
                    checkbox.checked = !checkbox.checked;
                    updateRowSelection(key, checkbox.checked);
                });
            });

            // Handle checkbox changes directly
            checkboxes.forEach(checkbox => {
                checkbox.addEventListener('change', function() {
                    const key = this.dataset.key;
                    updateRowSelection(key, this.checked);
                });
            });

            // Load notification count
            function loadNotificationCount() {
                fetch('/notifications/unread-count', { credentials: 'same-origin' })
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
            
            // Refresh CSRF token every 5 minutes to prevent expiration
            setInterval(function() {
                fetch('/refresh-csrf-token', {
                    method: 'GET',
                    credentials: 'same-origin',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.token) {
                        console.log('CSRF token refreshed');
                        // Update meta tag
                        document.querySelector('meta[name="csrf-token"]').setAttribute('content', data.token);
                        // Update all forms with new token
                        document.querySelectorAll('input[name="_token"]').forEach(input => {
                            input.value = data.token;
                        });
                    }
                })
                .catch(error => {
                    console.error('CSRF token refresh failed:', error);
                });
            }, 300000); // 5 minutes
            
            // Handle logout form submission - use regular form submission
            document.getElementById('logout-form').addEventListener('submit', function(e) {
                console.log('Logout form submitted - using regular form submission');
                // Let the form submit normally to avoid CSRF issues
            });
        });
    </script>
</body>
</html>
