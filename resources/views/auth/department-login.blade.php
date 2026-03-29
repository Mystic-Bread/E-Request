<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>E-Request - Department Login</title>
    <link rel="icon" type="image/png" href="{{ asset('/img/USTPLOGO.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-50 min-h-screen">
    <div class="min-h-screen flex">
        <!-- Login Form Section -->
        <div class="flex-1 flex flex-col justify-center px-4 sm:px-6 lg:px-20 xl:px-24 bg-white/90 backdrop-blur-sm">
            <div class="mx-auto w-full max-w-sm lg:w-96">
                <!-- Header -->
                <div class="flex justify-between items-center mb-8">
                    <h1 class="text-2xl font-bold text-blue-600">E-Request</h1>
                </div>

                <!-- Login Form -->
                <div>
                    <h2 class="text-3xl font-bold text-gray-900 mb-2">Department Login</h2>
                    <p class="text-gray-600 mb-8">Access your department portal</p>

                    <!-- Login Form -->
                    <form method="POST" action="{{ route('department.login') }}" class="space-y-6">
                        @csrf
                        
                        <!-- Email Field -->
                        <div>
                            <label for="username" class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                            <input id="username" type="email" name="username" value="{{ old('username') }}" required autocomplete="email" autofocus
                                   class="w-full px-3 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('username') border-red-500 @enderror"
                                   placeholder="Enter your email">
                            @error('username')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Password Field -->
                        <div>
                            <label for="password" class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                            <div class="relative">
                                <input id="password" type="password" name="password" required autocomplete="current-password"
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

                        <!-- Remember Me -->
                        <div class="flex items-center">
                            <input id="remember" name="remember" type="checkbox" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                            <label for="remember" class="ml-2 block text-sm text-gray-700">
                                Remember me
                            </label>
                        </div>

                        <!-- Login Button -->
                        <button type="submit" class="w-full bg-blue-600 text-white py-3 px-4 rounded-lg font-semibold hover:bg-blue-700 transition-colors">
                            <i class="fas fa-sign-in-alt mr-2"></i>Login to Department
                        </button>

                        <!-- Navigation Links -->
                        <div class="text-center text-sm space-y-1">
                            <div>
                                <a href="{{ route('login') }}" class="text-blue-600 hover:text-blue-500">
                                    <i class="fas fa-arrow-left mr-1"></i>Back to Student Login
                                </a>
                            </div>
                            <div>
                                Administrator? 
                                <a href="{{ route('admin.login') }}" class="text-red-600 hover:text-red-500 font-medium">Login to Admin Portal</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Logo Section -->
        <div class="hidden lg:flex lg:flex-1 lg:items-center lg:justify-center relative overflow-hidden">
            <!-- Photo Background for Logo Section -->
            <div class="absolute inset-0 w-full h-full z-0">
                <img src="{{ asset('/img/diria.png') }}" alt="Background" class="w-full h-full object-cover">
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
                <div class="text-lg font-bold text-white bg-blue-600 px-4 py-2 rounded-lg">
                    Department Portal
                </div>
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

        // Auto-refresh CSRF token every 5 minutes to prevent expiration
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
                    const csrfToken = document.querySelector('input[name="_token"]');
                    if (csrfToken) {
                        csrfToken.value = data.token;
                    }
                    console.log('CSRF token refreshed');
                }
            })
            .catch(error => {
                console.log('CSRF token refresh failed:', error);
            });
        }

        // Refresh CSRF token every 5 minutes (300000 ms)
        setInterval(refreshCSRFToken, 300000);

        // Also refresh token when page becomes visible (user returns to tab)
        document.addEventListener('visibilitychange', function() {
            if (!document.hidden) {
                refreshCSRFToken();
            }
        });
    </script>
</body>
</html>
