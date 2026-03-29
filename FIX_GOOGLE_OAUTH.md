# Fix Google OAuth redirect_uri_mismatch Error

## The Problem
You're getting `Error 400: redirect_uri_mismatch` because the redirect URI in Google Cloud Console doesn't exactly match what your app is sending.

## Quick Fix Steps

### Step 1: Check Your Current Setup
Make sure you have these in your `.env` file (in your project root):

```env
APP_URL=http://localhost:8000
GOOGLE_CLIENT_ID=your-client-id-from-google
GOOGLE_CLIENT_SECRET=your-client-secret-from-google
GOOGLE_REDIRECT_URI=http://localhost:8000/auth/google/callback
```

### Step 2: Go to Google Cloud Console
1. Go to [Google Cloud Console](https://console.cloud.google.com/)
2. Select your project
3. Go to **"APIs & Services"** → **"Credentials"**
4. Find your OAuth 2.0 Client ID (the one you created)
5. Click on it to edit

### Step 3: Update the Redirect URI
In the **"Authorized redirect URIs"** section, make sure you have EXACTLY this:

```
http://localhost:8000/auth/google/callback
```

⚠️ **Important:**
- Must start with `http://` (not `https://`)
- Use `localhost` (not `127.0.0.1`)
- Must include `/auth/google/callback` at the end
- No trailing slash (no `/` at the end)
- Case sensitive

### Step 4: Click "Save"

### Step 5: Wait 1-2 Minutes
Google sometimes takes a minute to update the settings.

### Step 6: Try Again
1. Clear your browser cache or use incognito mode
2. Go to `http://localhost:8000/login`
3. Click "Login with Google"
4. It should work now! 🎉

## Common Mistakes to Avoid

❌ **Wrong:**
- `https://localhost:8000/auth/google/callback` (using https)
- `http://127.0.0.1:8000/auth/google/callback` (using 127.0.0.1)
- `http://localhost:8000/auth/google/callback/` (trailing slash)

✅ **Correct:**
- `http://localhost:8000/auth/google/callback`

## Still Not Working?

If it still doesn't work:
1. Make sure `APP_URL=http://localhost:8000` is in your `.env`
2. Run `php artisan config:clear` again
3. Restart your server (`php artisan serve`)
4. Clear browser cache completely

## Need Help?
Check the full setup guide in `GOOGLE_OAUTH_SETUP.md`

