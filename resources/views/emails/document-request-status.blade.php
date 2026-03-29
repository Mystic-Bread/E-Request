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
        .status-cleared {
            background-color: #dbeafe;
            color: #1e40af;
        }
        .status-scheduled {
            background-color: #fef3c7;
            color: #92400e;
        }
        .content {
            margin: 20px 0;
        }
        .content p {
            margin: 10px 0;
            color: #4b5563;
        }
        .main-message {
            font-size: 18px;
            font-weight: 600;
            color: #1f2937;
        }
        .payment-required-highlight {
            color: #023e8a;
            font-weight: 600;
        }
        .cashier-highlight {
            color: #ffbe0b;
            font-weight: 600;
        }
        .greeting-name {
            font-size: 22px;
            font-weight: 700;
            color: #1f2937;
        }
        .pickup-reminder {
            color: #b8860b;
            font-weight: 600;
            font-style: italic;
            margin-top: 10px;
        }
        .pickup-instructions {
            background-color: #fef9e7;
            border-left: 4px solid #d4af37;
            padding: 15px;
            margin: 15px 0;
            border-radius: 4px;
        }
        .pickup-instructions p {
            margin: 0;
            color: #b8860b;
            font-weight: 600;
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
        .documents-list {
            list-style: none;
            padding: 0;
            margin: 10px 0;
        }
        .documents-list li {
            padding: 8px 0;
            border-bottom: 1px solid #e5e7eb;
        }
        .documents-list li:last-child {
            border-bottom: none;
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
        .notes {
            background-color: #fef3c7;
            border-left: 4px solid #f59e0b;
            padding: 15px;
            margin: 15px 0;
            border-radius: 4px;
        }
        .notes p {
            margin: 0;
            color: #92400e;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="header">
            <h1>📄 Document Request Update</h1>
        </div>

        <div class="content">
            <p class="greeting-name">Hello {{ $user->first_name ?? $user->name }},</p>
            
            <p class="main-message">
                @php
                    $cashierText = 'Pay your request fee to the USTP Balubal Cashier.';
                    $paymentRequiredText = 'Payment required:';
                    $messageParts = explode($paymentRequiredText, $notificationMessage);
                    $mainPart = trim($messageParts[0]);
                    $paymentPart = '';
                    $cashierPart = '';

                    if (count($messageParts) > 1) {
                        $remainingMessage = trim($messageParts[1]);
                        if (strpos($remainingMessage, $cashierText) !== false) {
                            $cashierSplit = explode($cashierText, $remainingMessage);
                            $paymentPart = trim($cashierSplit[0]);
                            $cashierPart = $cashierText;
                        } else {
                            $paymentPart = $remainingMessage;
                        }
                    }
                @endphp
                {{ $mainPart }}
                @if($paymentPart)
                    <br><br>
                    <span class="payment-required-highlight">{{ $paymentRequiredText }} {{ $paymentPart }}</span>
                @endif
                @if($cashierPart)
                    <br><br>
                    <span class="cashier-highlight">{{ $cashierPart }}</span>
                @endif
            </p>

            @php
                // Only show pickup reminder for registrar approvals (with pickup date), not for department clearance approvals
                $isDepartmentClearance = str_contains($notificationMessage, 'clearance has been approved') || str_contains($notificationMessage, 'payment has been');
                $showPickupReminder = ($status === 'approved_scheduled' || $status === 'scheduled' || (isset($data['pickup_date']) && $data['pickup_date'])) && !$isDepartmentClearance;
            @endphp
            @if($showPickupReminder)
                <div class="pickup-instructions">
                    <p>📋 Come to the Registrar's office on time to pickup your requested Documents.</p>
                </div>
            @endif

            @if($status === 'approved')
                <div class="status-badge status-approved">✅ Approved</div>
            @elseif($status === 'rejected')
                <div class="status-badge status-rejected">❌ Rejected</div>
            @elseif($status === 'cleared')
                <div class="status-badge status-cleared">🎉 Cleared</div>
            @elseif($status === 'scheduled' || $status === 'approved_scheduled')
                <div class="status-badge status-scheduled">📅 Scheduled</div>
            @endif

            @if(isset($data['pickup_reminder']) && $data['pickup_reminder'])
                <div class="pickup-instructions" style="margin-top: 20px;">
                    <p>📋 {{ $data['pickup_reminder'] }}</p>
                </div>
            @endif

            @if($documentRequest->admin_notes)
                @php
                    $notes = $documentRequest->admin_notes;
                    // Check if it's a cashier note and format accordingly
                    if (str_starts_with($notes, 'Cashier Notes:')) {
                        $noteLabel = 'Cashier Notes:';
                        $noteContent = trim(str_replace('Cashier Notes:', '', $notes));
                    } else {
                        $noteLabel = 'Admin Notes:';
                        $noteContent = $notes;
                    }
                @endphp
                <div class="notes" style="margin-top: 20px;">
                    <p><strong>{{ $noteLabel }}</strong> {{ $noteContent }}</p>
                </div>
            @endif

            <div class="request-details">
                <h3>Request Details</h3>
                
                <div class="detail-row">
                    <span class="detail-label">Request Number:</span>
                    <span class="detail-value"><strong>{{ $documentRequest->request_number }}</strong></span>
                </div>

                <div class="detail-row">
                    <span class="detail-label">Status:</span>
                    <span class="detail-value">{{ ucfirst($status) }}</span>
                </div>

                @if($documentRequest->requested_documents)
                    <div class="detail-row" style="flex-direction: column; align-items: flex-start;">
                        <span class="detail-label" style="margin-bottom: 10px;">Requested Documents:</span>
                        <ul class="documents-list">
                            @foreach($documentRequest->document_names as $docName)
                                <li>{{ $docName }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if(isset($data['pickup_date']) && $data['pickup_date'])
                    <div class="detail-row">
                        <span class="detail-label">Pickup Date:</span>
                        <span class="detail-value">{{ \Carbon\Carbon::parse($data['pickup_date'])->format('M d, Y \a\t g:i A') }}</span>
                    </div>
                @endif

                @if(isset($data['payment_amount']) && $data['payment_amount'])
                    <div class="detail-row">
                        <span class="detail-label">Payment Amount:</span>
                        <span class="detail-value">₱{{ number_format($data['payment_amount'], 2) }}@if(isset($data['payment_status']) && $data['payment_status'] === 'paid')<span style="color: #16a34a; font-weight: 600;"> (paid)</span>@endif</span>
                    </div>
                @endif

                @if(isset($data['or_number']) && $data['or_number'])
                    <div class="detail-row" style="margin-top: 10px;">
                        <span class="detail-label" style="font-size: 16px; color: #023e8a;">Official Receipt (OR) Number:</span>
                        <span class="detail-value" style="font-size: 18px; font-weight: bold; color: #023e8a;">{{ $data['or_number'] }}</span>
                    </div>
                @endif

                @if(isset($data['rejection_reason']) && $data['rejection_reason'])
                    <div class="notes">
                        <p><strong>Rejection Reason:</strong> {{ $data['rejection_reason'] }}</p>
                    </div>
                @endif

                @if(isset($data['pickup_instructions']) && $data['pickup_instructions'])
                    <div class="notes">
                        <p><strong>Pickup Instructions:</strong> {{ $data['pickup_instructions'] }}</p>
                    </div>
                @endif
            </div>

            <div style="text-align: center;">
                <a href="{{ route('request-history.show', $documentRequest->id) }}" class="button">View Request Details</a>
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

