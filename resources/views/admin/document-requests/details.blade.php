<div class="space-y-6">
    <!-- Request Information -->
    <div class="bg-gray-50 rounded-lg p-4">
        <h4 class="text-lg font-semibold text-gray-800 mb-4">Request Information</h4>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700">Request Number</label>
                <p class="text-sm text-gray-900">{{ $documentRequest->request_number ?? 'N/A' }}</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Status</label>
                <span class="inline-block px-2 py-1 text-xs font-medium rounded-full
                    @if($documentRequest->status === 'approved') bg-green-100 text-green-800
                    @elseif($documentRequest->status === 'rejected') bg-red-100 text-red-800
                    @else bg-yellow-100 text-yellow-800 @endif">
                    {{ ucfirst($documentRequest->status) }}
                </span>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Submitted Date</label>
                <p class="text-sm text-gray-900">{{ $documentRequest->created_at->format('M d, Y H:i') }}</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Last Updated</label>
                <p class="text-sm text-gray-900">{{ $documentRequest->updated_at->format('M d, Y H:i') }}</p>
            </div>
            @if($documentRequest->or_number)
            <div class="bg-green-50 border-2 border-green-500 rounded-lg p-3">
                <label class="block text-sm font-medium text-green-800">Official Receipt (OR) Number</label>
                <p class="text-lg font-bold text-green-700">{{ $documentRequest->or_number }}</p>
            </div>
            @endif
        </div>
    </div>

    <!-- Student Information -->
    <div class="bg-gray-50 rounded-lg p-4">
        <h4 class="text-lg font-semibold text-gray-800 mb-4">Student Information</h4>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700">Name</label>
                <p class="text-sm text-gray-900">{{ $documentRequest->user->name ?? 'N/A' }}</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Email</label>
                <p class="text-sm text-gray-900">{{ $documentRequest->email ?? 'N/A' }}</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Student Number</label>
                <p class="text-sm text-gray-900">{{ $documentRequest->user->student_number ?? 'N/A' }}</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Course</label>
                <p class="text-sm text-gray-900">{{ $documentRequest->user->course_program ?? 'N/A' }}</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Contact Number</label>
                <p class="text-sm text-gray-900">{{ $documentRequest->user->contact_no ?? 'N/A' }}</p>
            </div>
        </div>
    </div>

    <!-- Requested Documents -->
    <div class="bg-gray-50 rounded-lg p-4">
        <h4 class="text-lg font-semibold text-gray-800 mb-4">Requested Documents</h4>
        @if($documentRequest->requested_documents && count($documentRequest->requested_documents) > 0)
            <div class="flex flex-wrap gap-2">
                @foreach($documentRequest->requested_documents as $doc => $count)
                    <span class="inline-block bg-blue-100 text-blue-800 text-sm px-3 py-1 rounded-full">
                        {{ $doc }} ({{ $count }})
                    </span>
                @endforeach
            </div>
        @else
            <p class="text-gray-500">No documents requested</p>
        @endif
    </div>

    <!-- Clearance Files -->
    <div class="bg-gray-50 rounded-lg p-4">
        <h4 class="text-lg font-semibold text-gray-800 mb-4">Clearance Files</h4>
        @if($documentRequest->clearanceUploads->count() > 0)
            <div class="space-y-4">
                @foreach($documentRequest->clearanceUploads as $clearance)
                    <div class="bg-white border border-gray-200 rounded-lg p-4">
                        <div class="flex items-center justify-between mb-3">
                            <div>
                                <h5 class="text-md font-semibold text-gray-800">{{ $clearance->file_name }}</h5>
                                <p class="text-sm text-gray-600">Uploaded: {{ $clearance->created_at->format('M d, Y H:i') }}</p>
                                <p class="text-xs text-gray-500">Size: {{ number_format($clearance->file_size / 1024, 2) }} KB</p>
                            </div>
                            <div class="flex items-center space-x-3">
                                <span class="px-3 py-1 rounded-full text-xs font-medium
                                    @if($clearance->status === 'approved') bg-green-100 text-green-800
                                    @elseif($clearance->status === 'rejected') bg-red-100 text-red-800
                                    @else bg-yellow-100 text-yellow-800 @endif">
                                    {{ ucfirst($clearance->status) }}
                                </span>
                                <a href="{{ asset('storage/' . $clearance->file_path) }}" target="_blank" 
                                   class="bg-blue-600 text-white px-3 py-1 rounded text-sm hover:bg-blue-700 transition-colors">
                                    <i class="fas fa-eye mr-1"></i>View
                                </a>
                                <a href="{{ asset('storage/' . $clearance->file_path) }}" download
                                   class="bg-green-600 text-white px-3 py-1 rounded text-sm hover:bg-green-700 transition-colors">
                                    <i class="fas fa-download mr-1"></i>Download
                                </a>
                            </div>
                        </div>
                        
                        @if($clearance->admin_notes)
                            <div class="mt-3 p-3 bg-gray-100 rounded-lg">
                                <h6 class="text-sm font-semibold text-gray-700 mb-1">Admin Notes:</h6>
                                <p class="text-sm text-gray-600">{{ $clearance->admin_notes }}</p>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-gray-500">No clearance files uploaded</p>
        @endif
    </div>

    <!-- Admin Notes -->
    @if($documentRequest->admin_notes)
        <div class="bg-gray-50 rounded-lg p-4">
            <h4 class="text-lg font-semibold text-gray-800 mb-4">Admin Notes</h4>
            <p class="text-sm text-gray-600">{{ $documentRequest->admin_notes }}</p>
        </div>
    @endif

    <!-- Action Buttons -->
    <div class="flex justify-end space-x-3 pt-4 border-t border-gray-200">
        @if($documentRequest->status === 'pending')
            <button onclick="approveRequest({{ $documentRequest->id }})" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition-colors">
                <i class="fas fa-check mr-2"></i>Approve Request
            </button>
            <button onclick="rejectRequest({{ $documentRequest->id }})" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition-colors">
                <i class="fas fa-times mr-2"></i>Reject Request
            </button>
        @endif
        
        @if($documentRequest->clearanceUploads->count() > 0)
            @foreach($documentRequest->clearanceUploads as $clearance)
                @if($clearance->status === 'pending')
                    <button onclick="approveClearance({{ $clearance->id }})" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition-colors">
                        <i class="fas fa-check-circle mr-2"></i>Approve Clearance
                    </button>
                    <button onclick="rejectClearance({{ $clearance->id }})" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition-colors">
                        <i class="fas fa-times-circle mr-2"></i>Reject Clearance
                    </button>
                @endif
            @endforeach
        @endif
    </div>
</div>
