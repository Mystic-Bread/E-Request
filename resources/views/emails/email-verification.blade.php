<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify Email - E-Request</title>
</head>
<body style="margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f5f5f5;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color: #f5f5f5; padding: 40px 20px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width: 500px; background-color: #ffffff; border-radius: 16px; box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);">
                    
                    <!-- Header -->
                    <tr>
                        <td style="padding: 40px 40px 30px 40px; text-align: center; border-bottom: 1px solid #e5e7eb;">
                            <!-- Logo -->
                            <div style="margin-bottom: 16px;">
                                <img src="{{ asset('/img/email-logo.png') }}" alt="E-Request Logo" style="width: 80px; height: 80px; border-radius: 50%;">
                            </div>
                            <div style="font-size: 28px; font-weight: bold; color: #2563eb; margin-bottom: 8px;">E-Request</div>
                            <div style="font-size: 12px; color: #6b7280; letter-spacing: 0.5px;">UNIVERSITY OF SCIENCE AND TECHNOLOGY OF SOUTHERN PHILIPPINES</div>
                        </td>
                    </tr>
                    
                    <!-- Content -->
                    <tr>
                        <td style="padding: 40px;">
                            <!-- Greeting -->
                            <h1 style="margin: 0 0 20px 0; font-size: 22px; font-weight: 600; color: #1f2937;">
                                Hello! {{ $userName }}
                            </h1>
                            
                            <!-- Message -->
                            <p style="margin: 0 0 30px 0; font-size: 15px; line-height: 1.7; color: #4b5563;">
                                Thank you for registering with E-Request. Please verify your email address by clicking the button below to complete your account setup.
                            </p>
                            
                            <!-- Button -->
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0">
                                <tr>
                                    <td align="center" style="padding: 10px 0 30px 0;">
                                        <a href="{{ $verifyUrl }}" style="display: inline-block; background-color: #10b981; color: #ffffff; text-decoration: none; padding: 14px 40px; border-radius: 8px; font-size: 15px; font-weight: 600;">
                                            Verify Email Address
                                        </a>
                                    </td>
                                </tr>
                            </table>
                            
                            <!-- Expiry Notice -->
                            <p style="margin: 0 0 20px 0; font-size: 14px; color: #6b7280; text-align: center;">
                                This verification link will expire in <strong>60 minutes</strong>.
                            </p>
                            
                            <!-- Security Notice -->
                            <p style="margin: 0; font-size: 13px; color: #9ca3af; text-align: center;">
                                If you did not create an account, no further action is required.
                            </p>
                        </td>
                    </tr>
                    
                    <!-- Footer -->
                    <tr>
                        <td style="padding: 25px 40px; background-color: #f9fafb; border-top: 1px solid #e5e7eb; border-radius: 0 0 16px 16px;">
                            <p style="margin: 0; font-size: 12px; color: #9ca3af; text-align: center;">
                                &copy; {{ date('Y') }} E-Request System - USTP
                            </p>
                        </td>
                    </tr>
                    
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
