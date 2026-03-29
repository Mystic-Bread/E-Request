# Free Google OAuth Setup Guide

## Step 1: Create a Google Cloud Project (100% FREE)

1. Go to [Google Cloud Console](https://console.cloud.google.com/)
2. Sign in with your Google account (use your `skydoesfrancis@gmail.com` if you want)
3. Click on the project dropdown at the top and select **"New Project"**
4. Give it a name (e.g., "Sphee App" or "My Laravel App")
5. Click **"Create"** - This is completely free!

## Step 2: Enable Google+ API (FREE)

1. In your new project, go to **"APIs & Services"** → **"Library"** in the left sidebar
2. Search for **"Google+ API"** or **"Google Identity"**
3. Click on it and press **"Enable"** - This is free!

## Step 3: Configure OAuth Consent Screen (IMPORTANT - Do This First!)

1. Go to **"APIs & Services"** → **"OAuth consent screen"** in the left sidebar
2. Select **"External"** user type (unless you have Google Workspace)
3. Click **"Create"**
4. Fill out the required fields:
   - **App name**: "Sphee" or "E-Request" (or any name)
   - **User support email**: Select your email from dropdown
   - **App logo**: (Optional) You can skip this
   - **Application home page**: Leave this **EMPTY** or use a placeholder like ` ` (Google doesn't allow localhost here, but this won't affect localhost usage)
   - **Authorized domains**: Leave empty for localhost
   - **Developer contact information**: Your email
5. Click **"Save and Continue"**
6. On the **Scopes** page, click **"Save and Continue"** (no scopes needed for basic login)
7. On the **Test users** page, you can add your own email if you want, or skip by clicking **"Save and Continue"**
8. Click **"Back to Dashboard"** - You're done with the consent screen!

## Step 4: Create OAuth Credentials (FREE - No Billing Required!)

**IMPORTANT:** OAuth credentials are completely FREE and don't require billing. If you see a billing prompt, you can skip it or click "Skip for now".

1. Go to **"APIs & Services"** → **"Credentials"** in the left sidebar
2. Click **"+ CREATE CREDENTIALS"** at the top
3. Select **"OAuth client ID"**
4. Configure the credentials:
   - **Application type**: **Web application**
   - **Name**: "Sphee Web Client" (or any name)
   - **Authorized JavaScript origins**: 
     - `http://localhost:8000`
   - **Authorized redirect URIs**:
     - `http://localhost:8000/auth/google/callback`
     - (For production later: `https://yourdomain.com/auth/google/callback`)
   - Click **"Create"**
5. Copy your credentials:
   - **Client ID** (looks like: `123456789-abc.apps.googleusercontent.com`)
   - **Client Secret** (looks like: `GOCSPX-abc123...`)
   - Save these somewhere safe!

## Step 5: Add to Your .env File

Open your `.env` file in the project root and add:

```env
GOOGLE_CLIENT_ID=your-client-id-here
GOOGLE_CLIENT_SECRET=your-client-secret-here
GOOGLE_REDIRECT_URI=http://localhost:8000/auth/google/callback
```

Replace `your-client-id-here` and `your-client-secret-here` with the actual values from Step 4.

## Step 6: Clear Config Cache

Run this command in your terminal:

```bash
php artisan config:clear
```

## Step 7: Test It!

1. Start your Laravel server: `php artisan serve`
2. Go to `http://localhost:8000/login`
3. Click "Login with Google"
4. It should work! 🎉

## Important Notes:

- ✅ **100% FREE** - No credit card required
- ✅ **Free forever** - Google OAuth is free for any number of users
- ✅ The free tier has generous limits (way more than you'll need)
- ✅ For production, you'll need to verify your app if it goes public (still free, just requires verification process)

## Troubleshooting:

### Error: OR_BACR2_44
**Solution:** This error is about billing, but you DON'T need billing for OAuth! 
- When setting up OAuth credentials, you may see billing prompts
- You can **SKIP** the billing setup - OAuth is completely free
- Focus on the "OAuth consent screen" and "Credentials" sections only
- Ignore any billing or payment method requirements

### Error: "Invalid URL: cannot contain a local host domain"
**Solution:** Google doesn't allow `localhost` in the Application home page field
- **Leave the "Application home page" field EMPTY** (this is fine for development)
- The important part is the redirect URI in Step 4, where you CAN use localhost
- Your local app will still work perfectly even if you leave this field empty!

### Error: "Invalid domain: must not be empty"
**Solution:** For local development, leave Authorized domains EMPTY and add yourself as a test user
- Don't fill in the "Authorised domain" field
- Instead, in Step 7 (Test users page), add your own email address as a test user
- This allows you to test OAuth with localhost without needing a real domain
- Your email will appear in the test users list - that's what you need!

### Error: redirect_uri_mismatch
- Make sure the redirect URI in your `.env` exactly matches what you added in Google Cloud Console
- Check for typos: `http://localhost:8000/auth/google/callback` (not `http://127.0.0.1:8000`)

### Error: client_id missing
- Make sure you added the credentials to `.env` and ran `php artisan config:clear`
- Verify there are no spaces around the `=` in your `.env` file

### Can't create OAuth client ID
- Make sure you completed the OAuth consent screen setup FIRST (Step 3)
- Wait a few minutes after setting up consent screen, then try creating credentials again

### Billing Required Message
- This is a common confusion - OAuth credentials are FREE
- If you see billing prompts when creating OAuth client, look for "Skip" or "Continue without billing"
- You only need billing for paid Google Cloud services, NOT for OAuth

