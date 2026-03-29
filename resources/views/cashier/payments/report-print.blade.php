<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Report - {{ $monthName }}</title>
    <link rel="icon" type="image/png" href="{{ asset('/img/USTPLOGO.png') }}">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Arial', sans-serif;
            font-size: 12px;
            line-height: 1.5;
            color: #333;
            background: white;
        }
        
        .container {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #1e40af;
            padding-bottom: 20px;
        }
        
        .header img {
            width: 80px;
            height: 80px;
            margin-bottom: 10px;
        }
        
        .header h1 {
            font-size: 18px;
            color: #1e40af;
            margin-bottom: 5px;
        }
        
        .header h2 {
            font-size: 14px;
            color: #666;
            margin-bottom: 5px;
        }
        
        .header h3 {
            font-size: 16px;
            color: #333;
            margin-top: 15px;
        }
        
        .meta-info {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
            font-size: 11px;
            color: #666;
        }
        
        .summary {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
        }
        
        .summary h4 {
            font-size: 14px;
            color: #1e40af;
            margin-bottom: 10px;
        }
        
        .summary-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
        }
        
        .summary-item {
            text-align: center;
        }
        
        .summary-item .label {
            font-size: 11px;
            color: #666;
        }
        
        .summary-item .value {
            font-size: 18px;
            font-weight: bold;
            color: #1e40af;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        
        th, td {
            border: 1px solid #e2e8f0;
            padding: 10px;
            text-align: left;
        }
        
        th {
            background: #1e40af;
            color: white;
            font-weight: bold;
            font-size: 11px;
            text-transform: uppercase;
        }
        
        tr:nth-child(even) {
            background: #f8fafc;
        }
        
        tr:hover {
            background: #e2e8f0;
        }
        
        .amount {
            font-weight: bold;
            color: #059669;
        }
        
        .total-row {
            background: #1e40af !important;
            color: white;
            font-weight: bold;
        }
        
        .total-row td {
            border-color: #1e40af;
        }
        
        .footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #e2e8f0;
        }
        
        .signatures {
            display: flex;
            justify-content: space-between;
            margin-top: 60px;
        }
        
        .signature-box {
            text-align: center;
            width: 200px;
        }
        
        .signature-line {
            border-top: 1px solid #333;
            margin-bottom: 5px;
        }
        
        .signature-label {
            font-size: 11px;
            color: #666;
        }
        
        .no-print {
            margin-bottom: 20px;
        }
        
        @media print {
            .no-print {
                display: none;
            }
            
            body {
                print-color-adjust: exact;
                -webkit-print-color-adjust: exact;
            }
        }
        
        @page {
            size: A4;
            margin: 0.5in;
            margin-top: 0.3in;
            margin-bottom: 0.3in;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Print Button -->
        <div class="no-print">
            <button onclick="window.print()" style="padding: 10px 20px; background: #1e40af; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 14px;">
                <i class="fas fa-print"></i> Print Report
            </button>
            <a href="{{ route('department.cashier.payments.reports', ['month' => $selectedMonth, 'year' => $selectedYear]) }}" 
               style="padding: 10px 20px; background: #6b7280; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 14px; text-decoration: none; margin-left: 10px; display: inline-block;">
                Back to Reports
            </a>
        </div>

        <!-- Header -->
        <div class="header">
            <img src="{{ asset('/img/USTPLOGO.png') }}" alt="USTP Logo">
            <h1>UNIVERSITY OF SCIENCE AND TECHNOLOGY OF SOUTHERN PHILIPPINES</h1>
            <h2>Registrar's Office - Cashier Department</h2>
            <h3>Monthly Payment Report - {{ $monthName }}</h3>
        </div>

        <!-- Meta Information -->
        <div class="meta-info">
            <div>
                <strong>Generated by:</strong> {{ $departmentAccount->name }}<br>
                <strong>Department:</strong> Cashier
            </div>
            <div style="text-align: right;">
                <strong>Report Date:</strong> {{ now()->format('F d, Y') }}<br>
                <strong>Report Period:</strong> {{ $monthName }}
            </div>
        </div>

        <!-- Summary -->
        <div class="summary">
            <h4>Summary</h4>
            <div class="summary-grid">
                <div class="summary-item">
                    <div class="label">Total Transactions</div>
                    <div class="value">{{ $payments->count() }}</div>
                </div>
                <div class="summary-item">
                    <div class="label">Total Amount Collected</div>
                    <div class="value">₱{{ number_format($totalAmount, 2) }}</div>
                </div>
                <div class="summary-item">
                    <div class="label">Average per Transaction</div>
                    <div class="value">₱{{ $payments->count() > 0 ? number_format($totalAmount / $payments->count(), 2) : '0.00' }}</div>
                </div>
            </div>
        </div>

        <!-- Payments Table -->
        <table>
            <thead>
                <tr>
                    <th style="width: 5%;">#</th>
                    <th style="width: 15%;">Request No.</th>
                    <th style="width: 25%;">Student Name</th>
                    <th style="width: 15%;">Student No.</th>
                    <th style="width: 12%;">Amount</th>
                    <th style="width: 12%;">OR Number</th>
                    <th style="width: 16%;">Date Paid</th>
                </tr>
            </thead>
            <tbody>
                @forelse($payments as $index => $payment)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $payment->request_number }}</td>
                        <td>{{ $payment->user->name ?? 'N/A' }}</td>
                        <td>{{ $payment->user->student_number ?? 'N/A' }}</td>
                        <td class="amount">₱{{ number_format($payment->total_payment, 2) }}</td>
                        <td>{{ $payment->or_number ?? 'N/A' }}</td>
                        <td>{{ $payment->departmentApprovals->first()->updated_at->format('M d, Y') ?? 'N/A' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 30px; color: #666;">
                            No payments recorded for this period.
                        </td>
                    </tr>
                @endforelse
                @if($payments->count() > 0)
                    <tr class="total-row">
                        <td colspan="4" style="text-align: right;">TOTAL:</td>
                        <td colspan="3">₱{{ number_format($totalAmount, 2) }}</td>
                    </tr>
                @endif
            </tbody>
        </table>

        <!-- Footer with Signatures -->
        <div class="footer">
            <div class="signatures">
                <div class="signature-box">
                    <div class="signature-line"></div>
                    <div class="signature-label">Prepared by</div>
                    <div style="font-weight: bold;">{{ $departmentAccount->name }}</div>
                    <div style="font-size: 10px; color: #666;">Cashier</div>
                </div>
                <div class="signature-box">
                    <div class="signature-line"></div>
                    <div class="signature-label">Verified by</div>
                    <div style="font-weight: bold;">_____________________</div>
                    <div style="font-size: 10px; color: #666;">Supervisor</div>
                </div>
                <div class="signature-box">
                    <div class="signature-line"></div>
                    <div class="signature-label">Approved by</div>
                    <div style="font-weight: bold;">_____________________</div>
                    <div style="font-size: 10px; color: #666;">Registrar</div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
