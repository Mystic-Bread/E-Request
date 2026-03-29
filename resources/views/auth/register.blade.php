<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Request - Register</title>
    <link rel="icon" type="image/png" href="{{ asset('/img/USTPLOGO.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        /* Hide browser's native password reveal button */
        input[type="password"]::-ms-reveal,
        input[type="password"]::-ms-clear,
        input[type="password"]::-webkit-credentials-auto-fill-button {
            display: none !important;
        }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">
    <div class="min-h-screen flex">
        <!-- Registration Form Section -->
        <div class="flex-1 flex flex-col justify-start px-4 sm:px-6 lg:px-20 xl:px-24 bg-white/90 backdrop-blur-sm py-8">
            <div class="mx-auto w-full max-w-sm lg:w-96">
                <!-- Registration Form -->
                <div>
                    <h2 class="text-3xl font-bold text-gray-900 mb-2">Create Account</h2>
                    <p class="text-gray-600 mb-8">Join us today! Create your account to get started.</p>

                    <!-- Google Registration Button -->
                    <a href="{{ route('google.login') }}" class="w-full flex justify-center items-center px-4 py-3 border border-gray-300 rounded-lg bg-white text-gray-700 hover:bg-gray-50 transition-colors mb-6">
                        <svg class="w-5 h-5 mr-3" viewBox="0 0 24 24">
                            <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                            <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                            <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                            <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                        </svg>
                        Register with Google
                    </a>

                    <!-- Divider -->
                    <div class="relative mb-6">
                        <div class="absolute inset-0 flex items-center">
                            <div class="w-full border-t border-gray-300"></div>
                        </div>
                        <div class="relative flex justify-center text-sm">
                            <span class="px-2 bg-gray-50 text-gray-500">Or Register with Email</span>
                        </div>
                    </div>

                    <!-- Registration Form -->
                    <form method="POST" action="{{ route('register') }}" class="space-y-6">
                        @csrf
                        
                        <!-- Name Field -->
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Full Name</label>
                            <input id="name" type="text" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus
                                   class="w-full px-3 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('name') border-red-500 @enderror"
                                   placeholder="Enter your full name">
                            @error('name')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Email Field -->
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email"
                                   class="w-full px-3 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('email') border-red-500 @enderror"
                                   placeholder="Enter your email">
                            @error('email')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Department Field -->
                        <div>
                            <label for="department_id" class="block text-sm font-medium text-gray-700 mb-2">Department</label>
                            <select id="department_id" name="department_id" required
                                    class="w-full px-3 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('department_id') border-red-500 @enderror">
                                <option value="">Select your department</option>
                                @foreach(\App\Models\Department::active()->academic()->orderBy('name')->get() as $department)
                                    <option value="{{ $department->id }}" {{ old('department_id') == $department->id ? 'selected' : '' }}>
                                        {{ $department->name }} ({{ $department->code }})
                                    </option>
                                @endforeach
                            </select>
                            @error('department_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Password Field -->
                        <div>
                            <label for="password" class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                            <div class="relative">
                                <input id="password" type="password" name="password" required autocomplete="new-password"
                                       class="w-full px-3 py-3 pr-10 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('password') border-red-500 @enderror"
                                       placeholder="Enter your password">
                                <button type="button" onclick="togglePassword()" class="absolute inset-y-0 right-0 pr-3 flex items-center">
                                    <i class="fas fa-eye text-gray-400 hover:text-gray-600" id="toggleIcon"></i>
                                </button>
                            </div>
                            @error('password')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Confirm Password Field -->
                        <div>
                            <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">Confirm Password</label>
                            <div class="relative">
                                <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                                       class="w-full px-3 py-3 pr-10 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                       placeholder="Confirm your password">
                                <button type="button" onclick="togglePasswordConfirmation()" class="absolute inset-y-0 right-0 pr-3 flex items-center">
                                    <i class="fas fa-eye text-gray-400 hover:text-gray-600" id="toggleIconConfirmation"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Terms and Conditions -->
                        <div class="flex items-center">
                            <input id="terms" name="terms" type="checkbox" required class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                            <label for="terms" class="ml-2 block text-sm text-gray-700">
                                I agree to the <button type="button" onclick="showTermsModal()" class="text-blue-600 hover:text-blue-500 underline">Terms and Conditions</button>
                            </label>
                        </div>

                        <!-- Register Button -->
                        <button type="submit" class="w-full bg-blue-600 text-white py-3 px-4 rounded-lg font-semibold hover:bg-blue-700 transition-colors">
                            Create Account
                        </button>

                        <!-- Login Link -->
                        
                    </form>
                </div>
            </div>
        </div>

        <!-- Logo Section -->
        <div class="hidden lg:flex lg:flex-1 lg:items-center lg:justify-center relative overflow-hidden">
            <!-- Photo Background for Logo Section -->
            <div class="absolute inset-0 w-full h-full z-0">
                <img src="{{ asset('/img/schools.png') }}" alt="Background" class="w-full h-full object-cover opacity-100">
                <!-- Overlay for additional fade effect -->
                <div class="absolute inset-0 bg-white opacity-30"></div>
            </div>
            
            <!-- Content Overlay -->
            <div class="text-center relative z-10">
                <div class="mb-1.5">
                    <img src="{{ asset('/img/USTPLOGO.png') }}" 
                         alt="USTP Logo" 
                         class="w-64 h-64 mx-auto rounded-lg shadow-lg object-contain">
                </div>
                <div class="text-sm font-semibold text-gray-800 mb-2">
                    UNIVERSITY OF SCIENCE AND TECHNOLOGY OF SOUTHERN PHILIPPINES
                </div>
            </div>
        </div>
    </div>

    <!-- Terms and Conditions Modal -->
    <div id="termsModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-lg shadow-xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
            <div class="p-6 border-b">
                <div class="flex justify-between items-center">
                    <h3 class="text-xl font-semibold text-gray-900">Terms and Conditions</h3>
                    <button onclick="closeTermsModal()" class="text-gray-400 hover:text-gray-600 text-xl">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
            <div class="p-6">
                <div class="prose max-w-none">
                    <h4 class="text-lg font-semibold mb-4">1. Account Registration</h4>
                    <p class="mb-4">By creating an account, you agree to provide accurate and complete information. You are responsible for maintaining the confidentiality of your account credentials.</p>
                    
                    <h4 class="text-lg font-semibold mb-4">2. Use of Service</h4>
                    <p class="mb-4">You agree to use the E-Request System only for lawful purposes and in accordance with these Terms and Conditions. You must not use the service in any way that could damage, disable, or impair the system.</p>
                    
                    <h4 class="text-lg font-semibold mb-4">3. Document Requests</h4>
                    <p class="mb-4">All document requests are subject to approval by the registrar office. You are responsible for providing accurate information and required documents. Fees may apply for certain document requests.</p>
                    
                    <h4 class="text-lg font-semibold mb-4">4. Privacy and Data Protection</h4>
                    <p class="mb-4">Your personal information will be handled in accordance with the Data Privacy Act. We will not share your information with third parties without your consent, except as required by law.</p>
                    
                    <h4 class="text-lg font-semibold mb-4">5. Payment</h4>
                    <p class="mb-4">Payment for document requests must be made at the USTP Balubal Cashier. All fees are non-refundable once the request has been processed.</p>
                    
                    <h4 class="text-lg font-semibold mb-4">6. Account Termination</h4>
                    <p class="mb-4">We reserve the right to suspend or terminate your account if you violate these Terms and Conditions or engage in any fraudulent activity.</p>
                    
                    <h4 class="text-lg font-semibold mb-4">7. Limitation of Liability</h4>
                    <p class="mb-4">The University of Science and Technology of Southern Philippines shall not be liable for any delays, errors, or omissions in the processing of document requests beyond our reasonable control.</p>
                    
                    <h4 class="text-lg font-semibold mb-4">8. Changes to Terms</h4>
                    <p class="mb-4">We reserve the right to modify these Terms and Conditions at any time. Continued use of the service after changes constitutes acceptance of the new terms.</p>
                </div>
            </div>
            <div class="p-6 border-t flex justify-end">
                <button onclick="closeTermsModal()" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                    I Understand
                </button>
            </div>
        </div>
    </div>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleIcon = document.getElementById('toggleIcon');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        }

        function togglePasswordConfirmation() {
            const passwordInput = document.getElementById('password_confirmation');
            const toggleIcon = document.getElementById('toggleIconConfirmation');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        }

        function showTermsModal() {
            document.getElementById('termsModal').classList.remove('hidden');
        }

        function closeTermsModal() {
            document.getElementById('termsModal').classList.add('hidden');
        }

        // Close modal when clicking outside
        document.getElementById('termsModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeTermsModal();
            }
        });

        // Close modal with Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && !document.getElementById('termsModal').classList.contains('hidden')) {
                closeTermsModal();
            }
        });
    </script>
</body>
</html>
