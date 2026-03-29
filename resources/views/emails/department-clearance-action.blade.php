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
        .status-approved {
            background-color: #d1fae5;
            color: #065f46;
        }
        .status-rejected {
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
        .request-details {
            background-color: #f9fafb;
            border-left: 4px solid #3b82f6;
            padding: 20px;
            margin: 20px 0;
            border-radius: 4px;
        }
        .request-details h3 {
            margin-top: 0;
            color: #1f2937;
            font-size: 18px;
        }
        .detail-row {
            margin: 10px 0;
            display: flex;
            justify-content: space-between;
        }
        .detail-label {
            font-weight: 600;
            color: #6b7280;
        }
        .detail-value {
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
    </style>
</head>
<body>
    <div class="email-container">
        <div class="header">
            <h1>📋 Clearance Action Notification</h1>
        </div>

        <div class="content">
            <p>Hello {{ $departmentAccount->name }},</p>
            
            <p>{{ $notificationMessage }}</p>

            @if($action === 'approved')
                <div class="status-badge status-approved">✅ Approved</div>
            @elseif($action === 'rejected' || $action === 'declined')
                <div class="status-badge status-rejected">❌ Rejected</div>
            @endif

            <div class="request-details">
                <h3>Request Details</h3>
                
                <div class="detail-row">
                    <span class="detail-label">Request Number:</span>
                    <span class="detail-value"><strong>{{ $documentRequest->request_number }}</strong></span>
                </div>

                <div class="detail-row">
                    <span class="detail-label">Student Name:</span>
                    <span class="detail-value">{{ $documentRequest->user->first_name ?? '' }} {{ $documentRequest->user->last_name ?? '' }}</span>
                </div>

                <div class="detail-row">
                    <span class="detail-label">Student Number:</span>
                    <span class="detail-value">{{ $documentRequest->student_number ?? 'N/A' }}</span>
                </div>

                <div class="detail-row">
                    <span class="detail-label">Department:</span>
                    <span class="detail-value">{{ $departmentAccount->department->name ?? 'N/A' }}</span>
                </div>

                <div class="detail-row">
                    <span class="detail-label">Action:</span>
                    <span class="detail-value">{{ ucfirst($action) }}</span>
                </div>

                @if($documentRequest->requested_documents)
                    <div class="detail-row" style="flex-direction: column; align-items: flex-start;">
                        <span class="detail-label" style="margin-bottom: 10px;">Requested Documents:</span>
                        <ul style="list-style: none; padding: 0; margin: 10px 0;">
                            @foreach($documentRequest->document_names as $docName)
                                <li style="padding: 8px 0; border-bottom: 1px solid #e5e7eb;">{{ $docName }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if(isset($data['total_approvals']) || isset($data['total_rejections']))
                    <div class="detail-row">
                        <span class="detail-label">Total Approvals:</span>
                        <span class="detail-value">{{ $data['total_approvals'] ?? 0 }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Total Rejections:</span>
                        <span class="detail-value">{{ $data['total_rejections'] ?? 0 }}</span>
                    </div>
                @endif
            </div>

            <div style="text-align: center;">
                <a href="{{ route('department.dashboard') }}" class="button">View Dashboard</a>
            </div>
        </div>

        <div class="footer">
            <p>This is an automated notification from the E-Request System.</p>
            <p>If you have any questions, please contact the registrar office.</p>
        </div>
    </div>
</body>
</html>





