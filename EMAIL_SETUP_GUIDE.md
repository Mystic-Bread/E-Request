# Email Notification Setup Guide

## Issue Fixed
The email template had a variable name conflict that has been resolved. Emails should now work properly.

## Mail Configuration

To send actual emails (instead of just logging them), you need to configure SMTP in your `.env` file.

### Option 1: Gmail SMTP (Recommended for Testing)

Add these lines to your `.env` file:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your-email@gmail.com
MAIL_FROM_NAME="Sphee E-Request System"
```

**Important for Gmail:**
1. You need to use an **App Password**, not your regular Gmail password
2. Enable 2-Step Verification on your Google Account
3. Generate an App Password: https://myaccount.google.com/apppasswords
4. Use that 16-character app password in `MAIL_PASSWORD`

### Option 2: Other SMTP Providers

#### Mailtrap (For Testing - Free)
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your-mailtrap-username
MAIL_PASSWORD=your-mailtrap-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@sphee.com
MAIL_FROM_NAME="Sphee E-Request System"
```

#### SendGrid
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.sendgrid.net
MAIL_PORT=587
MAIL_USERNAME=apikey
MAIL_PASSWORD=your-sendgrid-api-key
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@yourdomain.com
MAIL_FROM_NAME="Sphee E-Request System"
```

## Testing Email Sending

After configuring your mail settings:

1. **Clear config cache:**
   ```bash
   php artisan config:clear
   ```

2. **Test by approving/rejecting a document request** - The system will automatically send an email to users with Google accounts connected.

3. **Check logs** if email doesn't arrive:
   ```bash
   tail -f storage/logs/laravel.log
   ```
   Look for lines containing "sendEmailNotificationToGoogleUser"

## How It Works

- When a document request status changes (approved, rejected, cleared, scheduled), the system:
  1. Creates a notification in the database
  2. Checks if the user has a `google_id` (Google account connected)
  3. If yes, sends an email to their registered email address
  4. Logs the attempt in `storage/logs/laravel.log`

## Troubleshooting

### Email not received?
1. Check if user has `google_id` in database
2. Check Laravel logs for errors
3. Verify mail configuration in `.env`
4. Check spam/junk folder
5. Ensure `MAIL_MAILER` is set to `smtp` (not `log`)

### Still using 'log' driver?
If `MAIL_MAILER=log` is set, emails will be written to `storage/logs/laravel.log` instead of being sent. Change it to `smtp` to send real emails.





