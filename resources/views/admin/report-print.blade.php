<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document Request Report - {{ \Carbon\Carbon::parse($startDate)->format('M d, Y') }} to {{ \Carbon\Carbon::parse($endDate)->format('M d, Y') }}</title>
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
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
        }
        
        .summary-item {
            text-align: center;
            padding: 10px;
            background: white;
            border-radius: 6px;
            border: 1px solid #e2e8f0;
        }
        
        .summary-item .label {
            font-size: 10px;
            color: #666;
            margin-bottom: 5px;
        }
        
        .summary-item .value {
            font-size: 20px;
            font-weight: bold;
        }
        
        .summary-item.blue .value { color: #2563eb; }
        .summary-item.green .value { color: #16a34a; }
        .summary-item.yellow .value { color: #ca8a04; }
        .summary-item.purple .value { color: #9333ea; }
        
        .section {
            margin-bottom: 20px;
        }
        
        .section h4 {
            font-size: 14px;
            color: #1e40af;
            margin-bottom: 10px;
            padding-bottom: 5px;
            border-bottom: 1px solid #e2e8f0;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            font-size: 11px;
        }
        
        th, td {
            border: 1px solid #e2e8f0;
            padding: 8px;
            text-align: left;
        }
        
        th {
            background: #1e40af;
            color: white;
            font-weight: bold;
            font-size: 10px;
            text-transform: uppercase;
        }
        
        tr:nth-child(even) {
            background: #f8fafc;
        }
        
        .status-badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 10px;
            font-size: 10px;
            font-weight: bold;
        }
        
        .status-approved, .status-cleared { background: #dcfce7; color: #166534; }
        .status-pending { background: #fef3c7; color: #92400e; }
        .status-rejected { background: #fee2e2; color: #991b1b; }
        
        .top-docs {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 10px;
        }
        
        .doc-item {
            display: flex;
            justify-content: space-between;
            padding: 8px 12px;
            background: #f8fafc;
            border-radius: 6px;
            border: 1px solid #e2e8f0;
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
            <a href="{{ route('admin.reports', ['start_date' => $startDate, 'end_date' => $endDate]) }}" 
               style="padding: 10px 20px; background: #6b7280; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 14px; text-decoration: none; margin-left: 10px; display: inline-block;">
                Back to Reports
            </a>
        </div>

        <!-- Header -->
        <div class="header">
            <img src="{{ asset('/img/USTPLOGO.png') }}" alt="USTP Logo">
            <h1>UNIVERSITY OF SCIENCE AND TECHNOLOGY OF SOUTHERN PHILIPPINES</h1>
            <h2>Registrar's Office - Document Request Report</h2>
            <h3>{{ \Carbon\Carbon::parse($startDate)->format('F d, Y') }} - {{ \Carbon\Carbon::parse($endDate)->format('F d, Y') }}</h3>
        </div>

        <!-- Meta Information -->
        <div class="meta-info">
            <div>
                <strong>Generated by:</strong> {{ $admin->name }}<br>
                <strong>Position:</strong> Registrar Admin
                @if(isset($departmentName) && $departmentName)
                    <br><strong>Department:</strong> {{ $departmentName }}
                @endif
                @if(isset($documentTypeName) && $documentTypeName)
                    <br><strong>Document Type:</strong> {{ $documentTypeName }}
                @endif
            </div>
            <div style="text-align: right;">
                <strong>Report Date:</strong> {{ now()->format('F d, Y') }}<br>
                <strong>Report Period:</strong> {{ \Carbon\Carbon::parse($startDate)->format('M d') }} - {{ \Carbon\Carbon::parse($endDate)->format('M d, Y') }}
            </div>
        </div>

        <!-- Summary -->
        <div class="summary">
            <h4>Summary Statistics</h4>
            <div class="summary-grid">
                <div class="summary-item blue">
                    <div class="label">Total Requests</div>
                    <div class="value">{{ $totalRequests }}</div>
                </div>
                <div class="summary-item green">
                    <div class="label">Completed</div>
                    <div class="value">{{ $successfulRequests }}</div>
                </div>
                <div class="summary-item yellow">
                    <div class="label">Pending</div>
                    <div class="value">{{ $pendingRequests }}</div>
                </div>
                <div class="summary-item purple">
                    <div class="label">Success Rate</div>
                    <div class="value">{{ $successRate }}%</div>
                </div>
            </div>
        </div>

        <!-- Top Requested Documents - Only show when not filtering by specific document type -->
        @if($topDocuments->count() > 0 && !$documentTypeName)
        <div class="section">
            <h4>Top Requested Documents</h4>
            <div class="top-docs">
                @foreach($topDocuments as $document => $count)
                    <div class="doc-item">
                        <span>{{ ucfirst(str_replace('_', ' ', $document)) }}</span>
                        <span><strong>{{ $count }}</strong> requests</span>
                    </div>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Requests Table -->
        <div class="section">
            <h4>Document Requests ({{ $requests->count() }} total)</h4>
            <table>
                <thead>
                    <tr>
                        <th style="width: 5%;">#</th>
                        <th style="width: 15%;">Request No.</th>
                        <th style="width: 20%;">Student Name</th>
                        <th style="width: 12%;">Student No.</th>
                        <th style="width: 20%;">Documents</th>
                        <th style="width: 10%;">Status</th>
                        <th style="width: 12%;">Date</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($requests->take(50) as $index => $request)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $request->request_number }}</td>
                            <td>{{ $request->user->name ?? 'N/A' }}</td>
                            <td>{{ $request->user->student_number ?? 'N/A' }}</td>
                            <td>
                                @if($request->requested_documents)
                                    @foreach(array_slice($request->requested_documents, 0, 2) as $doc => $qty)
                                        {{ ucfirst(str_replace('_', ' ', $doc)) }} ({{ $qty }})@if(!$loop->last), @endif
                                    @endforeach
                                    @if(count($request->requested_documents) > 2)
                                        +{{ count($request->requested_documents) - 2 }} more
                                    @endif
                                @endif
                            </td>
                            <td>
                                <span class="status-badge status-{{ $request->status }}">
                                    {{ ucfirst($request->status) }}
                                </span>
                            </td>
                            <td>{{ $request->created_at->format('M d, Y') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align: center; padding: 30px; color: #666;">
                                No document requests found for this period.
                            </td>
                        </tr>
                    @endforelse
                    @if($requests->count() > 50)
                        <tr>
                            <td colspan="7" style="text-align: center; padding: 10px; color: #666; font-style: italic;">
                                ... and {{ $requests->count() - 50 }} more requests
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>

        <!-- Footer with Signatures -->
        <div class="footer">
            <div class="signatures">
                <div class="signature-box">
                    <div class="signature-line"></div>
                    <div class="signature-label">Prepared by</div>
                    <div style="font-weight: bold;">{{ $admin->name }}</div>
                    <div style="font-size: 10px; color: #666;">Registrar Admin</div>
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
