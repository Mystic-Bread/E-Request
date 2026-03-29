# E-Request System - New Laptop Setup Guide

This guide helps you set up the E-Request system on a new laptop.

## Quick Setup (Automated)

Simply double-click `setup.bat` in the project folder. It will:
1. Install PHP dependencies
2. Create `.env` file if missing
3. Generate application key
4. Create database file
5. Run migrations
6. Seed initial data (departments, etc.)
7. Clear all caches
8. Create storage link

## Manual Setup

If you prefer manual setup or the script fails:

### Step 1: Install Dependencies
```bash
composer install
```

### Step 2: Configure Environment
```bash
copy .env.example .env
```

Edit `.env` and configure:
```env
APP_NAME="E-Request"
APP_URL=http://localhost:8000

# Database (SQLite is default)
DB_CONNECTION=sqlite

# Session
SESSION_DRIVER=database

# Google OAuth (for Google Login)
GOOGLE_CLIENT_ID=your-google-client-id
GOOGLE_CLIENT_SECRET=your-google-client-secret
GOOGLE_REDIRECT_URI=http://localhost:8000/auth/google/callback
```

### Step 3: Generate Application Key
```bash
php artisan key:generate
```

### Step 4: Setup Database
```bash
# Create database file (if not exists)
type nul > database\database.sqlite

# Run migrations
php artisan migrate

# Seed initial data
php artisan db:seed
```

### Step 5: Clear Caches
```bash
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear
```

### Step 6: Create Storage Link
```bash
php artisan storage:link
```

### Step 7: Start Server
```bash
php artisan serve
```

Visit: http://localhost:8000

---

## Troubleshooting Common Issues

### Issue 1: Document Request Redirects to Login After "Next"

**Cause:** Session is being lost due to APP_KEY mismatch or database session issues.

**Fix:**
1. Ensure `APP_KEY` in `.env` is set (run `php artisan key:generate` if empty)
2. Clear caches: `php artisan config:clear && php artisan cache:clear`
3. Make sure sessions table exists: `php artisan migrate`

### Issue 2: Registration Not Working

**Cause:** No departments in database.

**Fix:**
```bash
php artisan db:seed
```

Or check if departments exist:
```bash
php artisan tinker
>>> \App\Models\Department::where('department_type', 'academic')->count()
```

### Issue 3: Google Login Not Working

**Cause:** Google OAuth credentials not configured or redirect URI mismatch.

**Fix:**
1. Add to `.env`:
```env
GOOGLE_CLIENT_ID=your-client-id
GOOGLE_CLIENT_SECRET=your-client-secret
GOOGLE_REDIRECT_URI=http://localhost:8000/auth/google/callback
```

2. In Google Cloud Console, add BOTH redirect URIs:
   - `http://localhost:8000/auth/google/callback`
   - `http://127.0.0.1:8000/auth/google/callback`

3. Clear config: `php artisan config:clear`

See `GOOGLE_OAUTH_SETUP.md` for detailed Google OAuth setup instructions.

### Issue 4: "Class not found" Errors

**Fix:**
```bash
composer dump-autoload
```

### Issue 5: Permission Errors on Storage

**Fix:**
```bash
php artisan storage:link
```

Make sure `storage/` and `bootstrap/cache/` folders are writable.

---

## Transferring Database Between Laptops

If you want to keep the same data across laptops:

1. Copy `database/database.sqlite` from the original laptop
2. Make sure `APP_KEY` in `.env` is **identical** on both laptops
3. Run `php artisan config:clear` on the new laptop

**Important:** If APP_KEY is different, encrypted data (sessions, passwords) won't work!

---

## Requirements

- PHP 8.1 or higher
- Composer
- SQLite extension enabled in PHP

To check PHP extensions:
```bash
php -m | findstr sqlite
```
