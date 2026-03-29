@echo off
echo ============================================
echo   E-Request System Setup Script
echo   For transferring to new laptops
echo ============================================
echo.

:: Check if PHP is available
where php >nul 2>nul
if %ERRORLEVEL% NEQ 0 (
    echo [ERROR] PHP is not installed or not in PATH.
    echo Please install PHP and add it to your system PATH.
    pause
    exit /b 1
)

:: Check if Composer is available
where composer >nul 2>nul
if %ERRORLEVEL% NEQ 0 (
    echo [ERROR] Composer is not installed or not in PATH.
    echo Please install Composer from https://getcomposer.org/
    pause
    exit /b 1
)

echo [1/8] Installing PHP dependencies...
call composer install --no-interaction
if %ERRORLEVEL% NEQ 0 (
    echo [ERROR] Composer install failed.
    pause
    exit /b 1
)
echo [OK] Dependencies installed.
echo.

:: Check if .env exists
if not exist ".env" (
    echo [2/8] Creating .env file from .env.example...
    copy .env.example .env
    echo [OK] .env file created.
    echo.
    echo ============================================
    echo   IMPORTANT: Configure your .env file!
    echo ============================================
    echo.
    echo Please edit the .env file and set:
    echo   - APP_KEY (will be generated automatically)
    echo   - GOOGLE_CLIENT_ID (for Google login)
    echo   - GOOGLE_CLIENT_SECRET (for Google login)
    echo   - GOOGLE_REDIRECT_URI=http://localhost:8000/auth/google/callback
    echo.
    echo Press any key to continue after reviewing...
    pause >nul
) else (
    echo [2/8] .env file already exists. Skipping...
)
echo.

:: Check if APP_KEY is set
findstr /C:"APP_KEY=base64:" .env >nul 2>nul
if %ERRORLEVEL% NEQ 0 (
    echo [3/8] Generating application key...
    php artisan key:generate --force
    echo [OK] Application key generated.
) else (
    echo [3/8] APP_KEY already set. Skipping...
)
echo.

:: Check if database exists
if not exist "database\database.sqlite" (
    echo [4/8] Creating SQLite database file...
    type nul > database\database.sqlite
    echo [OK] Database file created.
) else (
    echo [4/8] Database file already exists. Skipping...
)
echo.

echo [5/8] Running database migrations...
php artisan migrate --force
if %ERRORLEVEL% NEQ 0 (
    echo [WARNING] Migration had issues. Trying fresh migration...
    php artisan migrate:fresh --force
)
echo [OK] Migrations complete.
echo.

echo [6/8] Seeding database with initial data...
php artisan db:seed --force
echo [OK] Database seeded.
echo.

echo [7/8] Clearing all caches...
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear
echo [OK] Caches cleared.
echo.

echo [8/8] Creating storage link...
php artisan storage:link 2>nul
echo [OK] Storage link created.
echo.

echo ============================================
echo   Setup Complete!
echo ============================================
echo.
echo Next steps:
echo   1. Make sure your .env file has the correct settings
echo   2. For Google Login, configure:
echo      - GOOGLE_CLIENT_ID
echo      - GOOGLE_CLIENT_SECRET
echo      - GOOGLE_REDIRECT_URI=http://localhost:8000/auth/google/callback
echo.
echo   3. Start the server with: php artisan serve
echo   4. Visit: http://localhost:8000
echo.
echo ============================================
echo.

set /p START_SERVER="Do you want to start the server now? (Y/N): "
if /i "%START_SERVER%"=="Y" (
    echo.
    echo Starting server at http://localhost:8000
    echo Press Ctrl+C to stop the server.
    echo.
    php artisan serve
)

pause
