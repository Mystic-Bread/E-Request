# E-Request Authentication System

This Laravel application includes a complete authentication system with the following features:

## Features

- **User Registration** - Users can create accounts with email and password
- **User Login** - Secure login with email and password
- **Password Reset** - Forgot password functionality with email reset links
- **Google OAuth** - Social login with Google (requires configuration)
- **Remember Me** - Option to stay logged in
- **Responsive Design** - Mobile-friendly login and registration forms

## Setup Instructions

### 1. Database Setup

The application uses SQLite by default. Make sure the database file exists:

```bash
touch database/database.sqlite
```

Run migrations:

```bash
php artisan migrate
```

### 2. Application Key

Generate an application key:

```bash
php artisan key:generate
```

### 3. Google OAuth Setup (Optional)

To enable Google OAuth login:

1. Go to [Google Cloud Console](https://console.cloud.google.com/)
2. Create a new project or select an existing one
3. Enable the Google+ API
4. Create OAuth 2.0 credentials
5. Add the following to your `.env` file:

```env
GOOGLE_CLIENT_ID=your-google-client-id
GOOGLE_CLIENT_SECRET=your-google-client-secret
GOOGLE_REDIRECT_URI=http://localhost:8000/auth/google/callback
```

### 4. Mail Configuration (For Password Reset)

To enable password reset emails, configure your mail settings in `.env`:

```env
MAIL_MAILER=smtp
MAIL_HOST=your-smtp-host
MAIL_PORT=587
MAIL_USERNAME=your-email@example.com
MAIL_PASSWORD=your-email-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your-email@example.com
MAIL_FROM_NAME="E-Request"
```

### 5. Run the Application

Start the development server:

```bash
php artisan serve
```

Visit `http://localhost:8000` to access the application.

## Routes

- `/` - Redirects to login
- `/login` - Login page
- `/register` - Registration page
- `/forgot-password` - Forgot password page
- `/reset-password/{token}` - Reset password page
- `/dashboard` - Protected dashboard (requires authentication)
- `/auth/google` - Google OAuth redirect
- `/auth/google/callback` - Google OAuth callback

## Views

All authentication views are located in `resources/views/auth/`:

- `login.blade.php` - Login form
- `register.blade.php` - Registration form
- `forgot-password.blade.php` - Forgot password form
- `reset-password.blade.php` - Reset password form
- `dashboard.blade.php` - User dashboard

## Controllers

Authentication logic is handled by:

- `AuthController` - Login, logout, password reset
- `RegisterController` - User registration
- `GoogleController` - Google OAuth handling

## Security Features

- Password hashing using Laravel's built-in hashing
- CSRF protection on all forms
- Input validation and sanitization
- Secure session management
- Password reset tokens with expiration

## Customization

The login and registration forms are styled with Tailwind CSS and match the USTP university branding. You can customize the appearance by modifying the Blade templates in `resources/views/auth/`.

## Testing

To test the authentication system:

1. Visit the registration page and create a new account
2. Log out and test the login functionality
3. Test the "Forgot Password" feature (requires mail configuration)
4. Test Google OAuth (requires Google OAuth setup)

## Troubleshooting

- **Database errors**: Make sure SQLite is properly configured and the database file exists
- **Google OAuth errors**: Verify your Google OAuth credentials and redirect URI
- **Mail errors**: Check your mail configuration for password reset functionality
- **Session errors**: Clear your browser cookies and try again
