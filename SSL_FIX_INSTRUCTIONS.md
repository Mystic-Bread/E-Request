# Fix SSL Certificate Error for Google OAuth

## The Problem
You're getting: `cURL error 60: SSL certificate problem: unable to get local issuer certificate`

This happens because PHP can't verify Google's SSL certificate on local development.

## Solution 1: Download CA Certificate Bundle (Recommended)

1. Download the CA certificate bundle from here: https://curl.se/ca/cacert.pem
2. Save it somewhere like `C:\php\cacert.pem`
3. Edit your `php.ini` file (usually in `C:\php\` or wherever PHP is installed)
4. Find the line that says `;curl.cainfo` and uncomment it, then set:
   ```
   curl.cainfo = C:\php\cacert.pem
   ```
5. Restart your web server or restart `php artisan serve`

## Solution 2: Disable SSL Verification (For Testing Only - NOT for Production!)

Add this to your `.env` file:
```env
GUZZLE_CURL_SSL_VERIFY=false
```

Then in your controller or service provider, add Guzzle configuration to respect this.

## Solution 3: Use XAMPP/Laragon with Updated PHP

If you're using XAMPP or Laragon, update your PHP to the latest version which includes proper SSL certificate bundles.

## Test After Fix

After applying the fix, try Google login again:
1. Go to `http://localhost:8000/register`
2. Click "Register with Google"
3. It should work!

