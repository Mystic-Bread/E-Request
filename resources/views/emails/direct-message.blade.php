<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            line-height: 1.8;
            color: #333;
            max-width: 650px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f5f5f5;
            font-size: 18px;
        }
        .email-container {
            background-color: #ffffff;
            border-radius: 8px;
            padding: 35px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #e5e7eb;
        }
        .header h1 {
            color: #1f2937;
            margin: 0;
            font-size: 28px;
        }
        .sender-badge {
            display: inline-block;
            padding: 10px 20px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 16px;
            margin: 15px 0;
            background-color: #dbeafe;
            color: #1e40af;
        }
        .sender-badge.admin {
            background-color: #fef3c7;
            color: #92400e;
        }
        .sender-badge.department {
            background-color: #d1fae5;
            color: #065f46;
        }
        .sender-badge.cashier {
            background-color: #fce7f3;
            color: #9d174d;
        }
        .content {
            margin: 25px 0;
        }
        .content p {
            margin: 15px 0;
            color: #4b5563;
            font-size: 18px;
        }
        .greeting {
            font-size: 20px;
            color: #1f2937;
        }
        .message-box {
            background-color: #f9fafb;
            border-left: 5px solid #3b82f6;
            padding: 25px;
            margin: 25px 0;
            border-radius: 4px;
        }
        .message-box h3 {
            margin-top: 0;
            color: #1f2937;
            font-size: 22px;
        }
        .message-title {
            font-weight: 600;
            color: #1f2937;
            font-size: 22px;
            margin-bottom: 15px;
        }
        .message-content {
            color: #374151;
            white-space: pre-wrap;
            word-wrap: break-word;
            font-size: 18px;
            line-height: 1.8;
        }
        .sender-info {
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #e5e7eb;
            font-size: 16px;
            color: #6b7280;
        }
        .footer {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #e5e7eb;
            text-align: center;
            color: #6b7280;
            font-size: 15px;
        }
        .button {
            display: inline-block;
            padding: 14px 28px;
            background-color: #3b82f6;
            color: #ffffff;
            text-decoration: none;
            border-radius: 6px;
            margin: 20px 0;
            font-weight: 600;
            font-size: 16px;
        }
        .button:hover {
            background-color: #2563eb;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="header">
            <h1>📧 New Message</h1>
            <div class="sender-badge {{ strtolower($senderType) }}">
                @if($senderType === 'Admin')
                    👤 From Registrar Admin
                @elseif($senderType === 'Cashier')
                    💰 From Cashier
                @else
                    🏢 From {{ $senderType }}
                @endif
            </div>
        </div>

        <div class="content">
            <p class="greeting">Hello {{ $user->first_name ?? $user->name }},</p>
            
            <p>You have received a new message from <strong>{{ $senderName }}</strong>.</p>

            <div class="message-box">
                <div class="message-title">{{ $title }}</div>
                <div class="message-content">{{ $messageContent }}</div>
                
                <div class="sender-info">
                    <strong>Sent by:</strong> {{ $senderName }} ({{ $senderType }})
                </div>
            </div>

            <div style="text-align: center;">
                <a href="{{ route('notifications.index') }}" class="button">View All Notifications</a>
            </div>
        </div>

        <div class="footer">
            <p>This is an automated notification from the Sphee E-Request System.</p>
            <p>If you have any questions, please contact the registrar office.</p>
            <p style="margin-top: 10px; font-size: 12px; color: #9ca3af;">
                You received this email because you have a Google account connected to your profile.
            </p>
        </div>
    </div>
</body>
</html>
