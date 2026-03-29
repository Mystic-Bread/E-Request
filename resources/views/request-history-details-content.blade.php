<!-- Request Information Card -->
<div class="bg-white rounded-lg shadow-md border border-gray-200 p-6 mb-6">
    <h3 class="text-xl font-semibold text-gray-800 mb-4">Request Information</h3>
    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Request Number</label>
            <p class="text-lg font-semibold text-gray-900">{{ $documentRequest->request_number }}</p>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
            <span class="inline-block px-3 py-1 rounded-full text-sm font-medium
                @if($documentRequest->status === 'approved') bg-green-100 text-green-800
                @elseif($documentRequest->status === 'rejected') bg-red-100 text-red-800
                @else bg-yellow-100 text-yellow-800 @endif">
                {{ ucfirst($documentRequest->status) }}
            </span>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Date Submitted</label>
            <p class="text-gray-900">{{ $documentRequest->created_at->format('M d, Y \a\t g:i A') }}</p>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Last Updated</label>
            <p class="text-gray-900">{{ $documentRequest->updated_at->format('M d, Y \a\t g:i A') }}</p>
        </div>
    </div>

    <!-- Requested Documents -->
    <div class="mt-6">
        <label class="block text-sm font-medium text-gray-700 mb-2">Requested Documents</label>
        <div class="flex flex-wrap gap-2">
            @if($documentRequest->requested_documents)
                @foreach($documentRequest->requested_documents as $doc => $count)
                    <span class="inline-block bg-blue-100 text-blue-800 text-sm px-3 py-1 rounded-full">
                        {{ $doc }} ({{ $count }})
                    </span>
                @endforeach
            @endif
        </div>
    </div>

    <!-- Admin Notes -->
    @if($documentRequest->admin_notes)
        <div class="mt-6 p-4 bg-gray-50 rounded-lg">
            <label class="block text-sm font-medium text-gray-700 mb-2">Admin Notes</label>
            <p class="text-gray-700">{{ $documentRequest->admin_notes }}</p>
        </div>
    @endif

    <!-- Pickup Information (if approved) -->
    @if($documentRequest->status === 'approved' && $documentRequest->pickup_date)
        <div class="mt-6 p-4 bg-green-50 border border-green-200 rounded-lg">
            <h4 class="text-lg font-semibold text-green-800 mb-3">
                <i class="fas fa-calendar-check mr-2"></i>Document Ready for Pickup
            </h4>
            <div class="grid grid-cols-1 gap-4">
                <div>
                    <label class="block text-sm font-medium text-green-700 mb-1">Pickup Date</label>
                    <p class="text-green-800 font-medium">{{ $documentRequest->pickup_date->format('M d, Y \a\t g:i A') }}</p>
                </div>
            </div>
            @if($documentRequest->pickup_instructions)
                <div class="mt-4">
                    <label class="block text-sm font-medium text-green-700 mb-1">Instructions</label>
                    <p class="text-green-800">{{ $documentRequest->pickup_instructions }}</p>
                </div>
            @endif
        </div>
    @endif
</div>

<!-- Clearance Status Card -->
@php
    // Get non-cashier department approvals for clearance status
    $clearanceApprovals = $documentRequest->departmentApprovals->filter(function($approval) {
        $dept = $approval->departmentAccount->department ?? null;
        if (!$dept) return true;
        return !in_array($dept->code, ['CASHIER', 'CASH']) && !str_contains(strtolower($dept->name), 'cashier');
    });
    
    // Get cashier approval for payment status
    $cashierApproval = $documentRequest->departmentApprovals->first(function($approval) {
        $dept = $approval->departmentAccount->department ?? null;
        if (!$dept) return false;
        return in_array($dept->code, ['CASHIER', 'CASH']) || str_contains(strtolower($dept->name), 'cashier');
    });
@endphp

@if($clearanceApprovals->count() > 0 || ($cashierApproval))
    <div class="bg-white rounded-lg shadow-md border border-gray-200 p-6 mb-6">
        <h3 class="text-xl font-semibold text-gray-800 mb-4">Clearance & Payment Status</h3>
        
        @if($clearanceApprovals->count() > 0)
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Department Clearance</label>
                <div class="flex flex-wrap gap-2">
                    @foreach($clearanceApprovals as $approval)
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                            @if($approval->status === 'approved') bg-green-100 text-green-800
                            @elseif($approval->status === 'rejected') bg-red-100 text-red-800
                            @else bg-yellow-100 text-yellow-800 @endif">
                            <i class="@if($approval->status === 'approved') fas fa-check-circle @elseif($approval->status === 'rejected') fas fa-times-circle @else fas fa-clock @endif mr-1"></i>
                            {{ $approval->departmentAccount->department->name ?? 'Department' }} ({{ $approval->departmentAccount->name ?? 'Unknown' }}): {{ ucfirst($approval->status) }}
                        </span>
                    @endforeach
                </div>
            </div>
        @endif
        
        @if($cashierApproval)
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Payment Status</label>
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                    @if($cashierApproval->status === 'approved') bg-green-100 text-green-800
                    @elseif($cashierApproval->status === 'rejected') bg-red-100 text-red-800
                    @else bg-yellow-100 text-yellow-800 @endif">
                    <i class="@if($cashierApproval->status === 'approved') fas fa-check-circle @elseif($cashierApproval->status === 'rejected') fas fa-times-circle @else fas fa-clock @endif mr-1"></i>
                    @if($cashierApproval->status === 'approved')
                        Paid - ₱{{ number_format($documentRequest->total_payment ?? 0, 2) }}
                        @if($documentRequest->or_number)
                            (OR#: {{ $documentRequest->or_number }})
                        @endif
                    @else
                        {{ ucfirst($cashierApproval->status) }}
                    @endif
                </span>
            </div>
        @endif
    </div>
@endif

<!-- Clearance Files Card -->
@if($documentRequest->clearanceUploads->count() > 0)
    <div class="bg-white rounded-lg shadow-md border border-gray-200 p-6">
        <h3 class="text-xl font-semibold text-gray-800 mb-4">Uploaded Clearance Documents</h3>
        
        <div class="space-y-4">
            @foreach($documentRequest->clearanceUploads as $clearance)
                @php
                    // Check if there's a department approval for this clearance
                    $clearanceApproval = $clearanceApprovals->first(function($approval) use ($clearance) {
                        // Match by department if possible
                        return true; // Show the first approval status
                    });
                    $displayStatus = $clearanceApproval ? $clearanceApproval->status : $clearance->status;
                @endphp
                <div class="border border-gray-200 rounded-lg p-4">
                    <div class="flex items-center justify-between mb-3">
                        <div>
                            <h4 class="text-lg font-medium text-gray-800">{{ $clearance->file_name }}</h4>
                            <p class="text-sm text-gray-600">Uploaded: {{ $clearance->created_at->format('M d, Y \a\t g:i A') }}</p>
                        </div>
                        <div class="flex items-center space-x-3">
                            <span class="px-3 py-1 rounded-full text-sm font-medium
                                @if($displayStatus === 'approved') bg-green-100 text-green-800
                                @elseif($displayStatus === 'rejected') bg-red-100 text-red-800
                                @else bg-yellow-100 text-yellow-800 @endif">
                                {{ ucfirst($displayStatus) }}
                            </span>
                            <a href="{{ asset('storage/' . $clearance->file_path) }}" target="_blank" 
                               class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                                <i class="fas fa-eye mr-2"></i>View Document
                            </a>
                        </div>
                    </div>
                    
                    @if($clearance->admin_notes)
                        <div class="mt-3 p-3 bg-gray-50 rounded-lg">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Admin Notes</label>
                            <p class="text-gray-700 text-sm">{{ $clearance->admin_notes }}</p>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
@else
    <div class="bg-white rounded-lg shadow-md border border-gray-200 p-6">
        <div class="text-center">
            <i class="fas fa-file-pdf text-4xl text-gray-400 mb-4"></i>
            <h3 class="text-lg font-semibold text-gray-600 mb-2">No Clearance Documents</h3>
            <p class="text-gray-500">No clearance documents have been uploaded for this request.</p>
        </div>
    </div>
@endif
