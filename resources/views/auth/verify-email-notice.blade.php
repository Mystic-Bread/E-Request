<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>E-Request - Verify Email</title>
    <link rel="icon" type="image/png" href="{{ asset('/img/USTPLOGO.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-50 min-h-screen">
    <div class="min-h-screen flex">
        <!-- Verification Notice Section -->
        <div class="flex-1 flex flex-col justify-center px-4 sm:px-6 lg:px-20 xl:px-24 bg-white/90 backdrop-blur-sm">
            <div class="mx-auto w-full max-w-sm lg:w-96">
                <!-- Header -->
                <div class="flex justify-between items-center mb-8">
                    <h1 class="text-2xl font-bold text-blue-600">E-Request</h1>
                </div>

                <!-- Verification Notice Content -->
                <div>
                    @php
                        $isGmail = session('is_gmail', false) || (isset($email) && str_ends_with(strtolower($email ?? ''), '@gmail.com')) || str_ends_with(strtolower(session('verification_email', '')), '@gmail.com');
                    @endphp

                    <h2 class="text-3xl font-semibold text-gray-900 mb-2 tracking-tight">
                        {{ $isGmail ? 'Verify with Google' : 'Check Your Email' }}
                    </h2>
                    <p class="text-base text-gray-600 mb-8">
                        {{ $isGmail ? 'Connect your Google account to complete registration.' : "We've sent a verification link to complete your registration." }}
                    </p>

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

                    <!-- Email Icon -->
                    <div class="flex justify-center mb-6">
                        <div class="w-20 h-20 bg-blue-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-envelope text-3xl text-blue-600"></i>
                        </div>
                    </div>

                    <!-- Email Info -->
                    @if(session('verification_email') || $email ?? null)
                        <div class="mb-6 bg-gray-100 border border-gray-300 text-gray-700 px-4 py-3 rounded-xl text-center">
                            <p class="text-sm text-gray-500">{{ $isGmail ? 'Verify this Gmail account:' : 'Verification link sent to:' }}</p>
                            <p class="font-semibold">{{ session('verification_email') ?? $email }}</p>
                        </div>
                    @endif

                    @if($isGmail)
                        <!-- Google Verification Section -->
                        <div class="mb-6 text-gray-600 space-y-3">
                            <div class="flex items-start">
                                <i class="fas fa-shield-alt text-blue-500 mr-3 mt-1"></i>
                                <span>Click below to verify with your Google account</span>
                            </div>
                            <div class="flex items-start">
                                <i class="fas fa-link text-blue-500 mr-3 mt-1"></i>
                                <span>Your account will be linked to Google automatically</span>
                            </div>
                            <div class="flex items-start">
                                <i class="fas fa-sign-in-alt text-blue-500 mr-3 mt-1"></i>
                                <span>You can use Google login after verification</span>
                            </div>
                        </div>

                        <!-- Google Verify Button -->
                        <a href="{{ route('google.verify') }}" class="w-full flex justify-center items-center px-4 py-3 bg-white border-2 border-gray-300 rounded-xl text-gray-700 hover:bg-gray-50 hover:border-blue-500 transition-all font-semibold mb-4">
                            <svg class="w-5 h-5 mr-3" viewBox="0 0 24 24">
                                <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                                <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                                <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                                <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                            </svg>
                            Verify with Google
                        </a>

                        <p class="text-sm text-gray-500 text-center mb-4">
                            Make sure to use the same Gmail account you registered with.
                        </p>
                    @else
                        <!-- Email Verification Instructions -->
                        <div class="mb-6 text-gray-600 space-y-3">
                            <div class="flex items-start">
                                <i class="fas fa-check text-green-500 mr-3 mt-1"></i>
                                <span>Check your inbox for an email from E-Request</span>
                            </div>
                            <div class="flex items-start">
                                <i class="fas fa-check text-green-500 mr-3 mt-1"></i>
                                <span>Click the verification link in the email</span>
                            </div>
                            <div class="flex items-start">
                                <i class="fas fa-check text-green-500 mr-3 mt-1"></i>
                                <span>Return to log in with your account</span>
                            </div>
                        </div>

                        <!-- Resend Form -->
                        <form method="POST" action="{{ route('verification.resend') }}" class="space-y-4">
                            @csrf
                            <input type="hidden" name="email" value="{{ session('verification_email') ?? $email ?? '' }}">
                            
                            <p class="text-sm text-gray-500 text-center">Didn't receive the email?</p>
                            
                            <button type="submit" class="w-full bg-blue-600 text-white py-3 px-4 rounded-xl font-semibold hover:bg-blue-700 transition-all flex items-center justify-center">
                                <i class="fas fa-paper-plane mr-2"></i>
                                <span>Resend Verification Email</span>
                            </button>
                        </form>

                        <!-- Expiry Notice -->
                        <div class="mt-6 p-4 bg-yellow-50 border border-yellow-200 rounded-xl">
                            <div class="flex items-start">
                                <i class="fas fa-clock text-yellow-600 mr-3 mt-0.5"></i>
                                <div class="text-sm text-yellow-800">
                                    <p class="font-semibold">Verification link expires in 60 minutes</p>
                                    <p class="text-yellow-700">Request a new link if it has expired.</p>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Back to Login Link -->
                    <div class="mt-6 text-center text-sm text-gray-600">
                        Already verified? 
                        <a href="{{ route('login') }}" class="text-blue-600 hover:text-blue-500 font-medium">Login to your account</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Logo Section -->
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
