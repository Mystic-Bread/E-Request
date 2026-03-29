<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f5f5f5;
        }
        .email-container {
            background-color: #ffffff;
            border-radius: 8px;
            padding: 30px;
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
            font-size: 24px;
        }
        .status-badge {
            display: inline-block;
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 14px;
            margin: 20px 0;
        }
        .status-updated {
            background-color: #dbeafe;
            color: #1e40af;
        }
        .status-removed {
            background-color: #fee2e2;
            color: #991b1b;
        }
        .content {
            margin: 20px 0;
        }
        .content p {
            margin: 10px 0;
            color: #4b5563;
        }
        .details-box {
            background-color: #f9fafb;
            border-left: 4px solid #3b82f6;
            padding: 20px;
            margin: 20px 0;
            border-radius: 4px;
        }
        .details-box h3 {
            margin-top: 0;
            color: #1f2937;
            font-size: 18px;
        }
        .change-item {
            margin: 10px 0;
            padding: 10px;
            background-color: #ffffff;
            border-radius: 4px;
            border: 1px solid #e5e7eb;
        }
        .change-label {
            font-weight: 600;
            color: #6b7280;
            margin-bottom: 5px;
        }
        .change-value {
            color: #1f2937;
        }
        .footer {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #e5e7eb;
            text-align: center;
            color: #6b7280;
            font-size: 14px;
        }
        .button {
            display: inline-block;
            padding: 12px 24px;
            background-color: #3b82f6;
            color: #ffffff;
            text-decoration: none;
            border-radius: 6px;
            margin: 20px 0;
            font-weight: 600;
        }
        .button:hover {
            background-color: #2563eb;
        }
        .warning-box {
            background-color: #fef3c7;
            border-left: 4px solid #f59e0b;
            padding: 15px;
            margin: 15px 0;
            border-radius: 4px;
        }
        .warning-box p {
            margin: 0;
            color: #92400e;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="header">
            <h1>📋 Account Update Notification</h1>
        </div>

        <div class="content">
            <p>Hello {{ $user->first_name ?? $user->name }},</p>
            
            <p>{{ $notificationMessage }}</p>

            @if($changeType === 'pds_updated')
                <div class="status-badge status-updated">📝 Profile Updated</div>
            @elseif($changeType === 'credential_deleted' || $changeType === 'credentials_cleared')
                <div class="status-badge status-removed">🗑️ Credential Removed</div>
            @elseif($changeType === 'marriage_certificate_removed')
                <div class="status-badge status-removed">📄 Marriage Certificate Removed</div>
            @endif

            @if($changeType === 'pds_updated' && isset($data['changes']))
                <div class="details-box">
                    <h3>Changes Made to Your Profile</h3>
                    @foreach(array_slice($data['changes'], 0, 10) as $field => $change)
                        <div class="change-item">
                            <div class="change-label">{{ ucfirst(str_replace('_', ' ', $field)) }}:</div>
                            <div class="change-value">
                                <strong>Old:</strong> {{ $change['old'] ?? '—' }}<br>
                                <strong>New:</strong> {{ $change['new'] ?? '—' }}
                            </div>
                        </div>
                    @endforeach
                    @if(count($data['changes']) > 10)
                        <p style="color: #6b7280; font-size: 14px;">... and {{ count($data['changes']) - 10 }} more changes</p>
                    @endif
                </div>
            @endif

            @if($changeType === 'credential_deleted' && isset($data['credential_type']))
                <div class="details-box">
                    <h3>Removed Credential</h3>
                    <p><strong>Credential Type:</strong> {{ ucfirst(str_replace('-', ' ', $data['credential_type'])) }}</p>
                    <div class="warning-box">
                        <p><strong>Note:</strong> This credential was removed by the registrar. If you believe this was an error, please contact the registrar office or re-upload the document if needed.</p>
                    </div>
                </div>
            @endif

            @if($changeType === 'credentials_cleared')
                <div class="warning-box">
                    <p><strong>Important:</strong> All your uploaded credentials have been removed by the registrar. You may need to re-upload required documents. Please contact the registrar office if you have any questions.</p>
                </div>
            @endif

            @if($changeType === 'marriage_certificate_removed')
                <div class="details-box">
                    <h3>Changes Made to Your Profile</h3>
                    @if(isset($data['changed_fields']))
                        @foreach($data['changed_fields'] as $field)
                            <div class="change-item">
                                <div class="change-label">{{ $field }}</div>
                                <div class="change-value">
                                    @if($field === 'Marriage Certificate')
                                        <strong>Status:</strong> Removed
                                    @elseif($field === 'Civil Status')
                                        <strong>New Value:</strong> Single
                                    @elseif($field === 'Maiden Name')
                                        <strong>Status:</strong> Cleared
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    @endif
                    <div class="warning-box">
                        <p><strong>Note:</strong> Your marriage certificate has been removed and your civil status has been reset to Single. If you believe this was an error, please contact the registrar office.</p>
                    </div>
                </div>
            @endif

            <div style="text-align: center;">
                <a href="{{ route('dashboard') }}" class="button">View Dashboard</a>
            </div>
        </div>

        <div class="footer">
            <p>This is an automated notification from the E-Request System.</p>
            <p>If you have any questions, please contact the registrar office.</p>
            <p style="margin-top: 10px; font-size: 12px; color: #9ca3af;">
                You received this email because you have a Google account connected to your profile.
            </p>
        </div>
    </div>
</body>
</html>





