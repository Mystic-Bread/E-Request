<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>E-Request - Forgot Password</title>
    <link rel="icon" type="image/png" href="{{ asset('/img/USTPLOGO.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-50 min-h-screen">
    <div class="min-h-screen flex">
        <!-- Forgot Password Form Section -->
        <div class="flex-1 flex flex-col justify-center px-4 sm:px-6 lg:px-20 xl:px-24 bg-white/90 backdrop-blur-sm">
            <div class="mx-auto w-full max-w-sm lg:w-96">
                <!-- Header -->
                <div class="flex justify-between items-center mb-8">
                    <h1 class="text-2xl font-bold text-blue-600">E-Request</h1>
                </div>

                <!-- Forgot Password Form -->
                <div>
                    <h2 class="text-3xl font-semibold text-gray-900 mb-2 tracking-tight">Forgot Password?</h2>
                    <p class="text-base text-gray-600 mb-8">No worries! Enter your email address and we'll send you a reset link.</p>

                    <!-- Status Messages -->
                    @if (session('status'))
                        <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-xl flex items-center">
                            <i class="fas fa-check-circle mr-3 text-green-500"></i>
                            <span>{{ session('status') }}</span>
                        </div>
                    @endif

                    <!-- Error Messages -->
                    @if ($errors->any())
                        <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-xl flex items-center">
                            <i class="fas fa-exclamation-circle mr-3 text-red-500"></i>
                            <span>{{ $errors->first() }}</span>
                        </div>
                    @endif

                    <!-- Icon -->
                    <div class="flex justify-center mb-6">
                        <div class="w-20 h-20 bg-blue-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-lock text-3xl text-blue-600"></i>
                        </div>
                    </div>

                    <!-- Simple Reset Form -->
                    <form method="POST" action="{{ route('password.email') }}" class="space-y-6">
                        @csrf
                        
                        <!-- Email Field -->
                        <div>
                            <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">Account Email</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-envelope text-gray-400"></i>
                                </div>
                                <input id="email" type="email" name="email" required autofocus
                                       value="{{ old('email') }}"
                                       class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                                       placeholder="Enter your account email">
                            </div>
                        </div>

                        <!-- Info Notice -->
                        <div class="p-4 bg-blue-50 border border-blue-200 rounded-xl">
                            <div class="flex items-start">
                                <i class="fas fa-info-circle text-blue-600 mr-3 mt-0.5"></i>
                                <div class="text-sm text-blue-800">
                                    <p>The password reset link will be sent to this email address.</p>
                                </div>
                            </div>
                        </div>

                        <!-- Send Reset Link Button -->
                        <button type="submit" class="w-full bg-blue-600 text-white py-3 px-4 rounded-xl font-semibold hover:bg-blue-700 transition-all flex items-center justify-center">
                            <i class="fas fa-paper-plane mr-2"></i>
                            Send Reset Link
                        </button>

                        <!-- Back to Login -->
                        <div class="text-center text-sm text-gray-600">
                            Remember your password? 
                            <a href="{{ route('login') }}" class="text-blue-600 hover:text-blue-500 font-medium">Back to Login</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Logo Section with Wallpaper -->
        <div class="hidden lg:flex lg:flex-1 lg:items-center lg:justify-center relative overflow-hidden">
            <!-- Photo Background for Logo Section -->
            <div class="absolute inset-0 w-full h-full z-0">
                <img src="{{ asset('/img/schools.png') }}" alt="Background" class="w-full h-full object-cover">
            </div>
            
            <!-- Content Overlay -->
            <div class="text-center relative z-10">
                <!-- USTP Logo -->
                <div class="mb-1.5">
                    <img src="{{ asset('/img/USTPLOGO.png') }}" 
                         alt="USTP Logo" 
                         class="w-64 h-64 mx-auto rounded-lg shadow-lg object-contain">
                </div>
                
                <!-- University Text -->
                <div class="text-sm font-semibold text-gray-800 mb-2">
                    UNIVERSITY OF SCIENCE AND TECHNOLOGY OF SOUTHERN PHILIPPINES
                </div>
            </div>
        </div>
    </div>

    <script>
        // Auto-refresh CSRF token every 5 minutes
        function refreshCSRFToken() {
            fetch('/refresh-csrf-token', {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.token) {
                    document.querySelector('meta[name="csrf-token"]').setAttribute('content', data.token);
                    const csrfInputs = document.querySelectorAll('input[name="_token"]');
                    csrfInputs.forEach(input => input.value = data.token);
                }
            })
            .catch(error => console.log('CSRF refresh failed:', error));
        }

        setInterval(refreshCSRFToken, 300000);
        document.addEventListener('visibilitychange', function() {
            if (!document.hidden) refreshCSRFToken();
        });
    </script>
</body>
</html>
