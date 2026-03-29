<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Registrar Admin Login - E-Request</title>
    <link rel="icon" type="image/png" href="{{ asset('/img/USTPLOGO.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="min-h-screen flex items-center justify-center relative overflow-hidden">
    <!-- Photo Background -->
    <div class="absolute inset-0 w-full h-full z-0">
        <img src="{{ asset('/img/balubers.png') }}" alt="Background" class="w-full h-full object-cover">
    </div>
    <div class="relative z-10 max-w-md w-full space-y-8 bg-white/30 backdrop-blur-lg p-6 rounded-xl shadow-xl">
        <!-- Header -->
        <div class="text-center">
            <div class="mb-4">
                <img src="{{ asset('/img/USTPLOGO.png') }}" alt="USTP Logo" class="w-40 h-40 mx-auto rounded-lg object-cover">
            </div>
            <h2 class="text-3xl font-bold text-gray-900">Registrar Admin</h2>
            <p class="mt-2 text-sm text-gray-600">E-Request System</p>
        </div>

        <!-- Login Form -->
        <div class="bg-white/75 py-8 px-6 shadow-lg rounded-lg">
            <form method="POST" action="{{ route('admin.login') }}" class="space-y-6">
                @csrf
                
                @if ($errors->any())
                    <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                        <div class="flex items-center">
                            <i class="fas fa-exclamation-circle text-red-600 mr-3"></i>
                            <div>
                                <h4 class="text-red-800 font-semibold">Login Failed</h4>
                                <p class="text-red-700 text-sm">{{ $errors->first() }}</p>
                            </div>
                        </div>
                    </div>
                @endif

                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700">Email Address</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required
                           class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                    <input type="password" id="password" name="password" required
                           class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                </div>

                <div class="flex items-center">
                    <input type="checkbox" id="remember" name="remember" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                    <label for="remember" class="ml-2 block text-sm text-gray-700">Remember me</label>
                </div>

                <div>
                    <button type="submit" class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white focus:outline-none focus:ring-2 focus:ring-offset-2 transition-colors" style="background-color: #ffb703;" onmouseover="this.style.backgroundColor='#e6a502'" onmouseout="this.style.backgroundColor='#ffb703'">
                        <i class="fas fa-sign-in-alt mr-2"></i>
                        Sign In
                    </button>
                </div>
            </form>
        </div>

        <!-- Footer -->
        <div class="text-center text-sm space-y-1">
            <div>
                <a href="{{ route('login') }}" class="text-blue-600 hover:text-blue-500">
                    <i class="fas fa-arrow-left mr-1"></i>
                    Back to Student Login
                </a>
            </div>
            <div>
                Department staff? 
                <a href="{{ route('department.login') }}" class="text-green-600 hover:text-green-500 font-medium">Login to Department Portal</a>
            </div>
        </div>
    </div>

    <script>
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
