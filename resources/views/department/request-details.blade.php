<div class="space-y-6">
    <!-- Request Header -->
    <div class="bg-gradient-to-r from-blue-600 to-blue-700 rounded-lg p-6 text-white">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold mb-2">Request Details</h2>
                <p class="text-blue-100">Request #{{ $documentRequest->request_number ?? 'N/A' }}</p>
            </div>
            <div class="text-right">
                @php
                    $statusColors = [
                        'pending' => 'bg-yellow-100 text-yellow-800',
                        'approved' => 'bg-green-100 text-green-800',
                        'rejected' => 'bg-red-100 text-red-800',
                        'cleared' => 'bg-blue-100 text-blue-800',
                        'cancelled' => 'bg-gray-100 text-gray-800',
                        'draft' => 'bg-gray-100 text-gray-800'
                    ];
                    $statusColor = $statusColors[$documentRequest->status] ?? 'bg-gray-100 text-gray-800';
                @endphp
                <span class="px-3 py-1 rounded-full text-sm font-semibold {{ $statusColor }}">
                    {{ ucfirst($documentRequest->status) }}
                </span>
                <p class="text-blue-100 text-sm mt-1">{{ $documentRequest->created_at->format('M d, Y \a\t g:i A') }}</p>
            </div>
        </div>
    </div>

    <!-- Student Information -->
    @if($documentRequest->requested_by === 'student' && $documentRequest->user)
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Student Information</h3>
            <div class="flex items-start space-x-4">
                <div class="w-16 h-16 bg-gradient-to-br from-blue-100 to-purple-100 rounded-full flex items-center justify-center overflow-hidden ring-2 ring-white shadow-md">
                    @if($documentRequest->user->profile_picture)
                        <img src="{{ asset('storage/' . $documentRequest->user->profile_picture) }}" alt="Profile" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center">
                            <i class="fas fa-user text-white text-xl"></i>
                        </div>
                    @endif
                </div>
                <div class="flex-1">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-600 mb-1">Student Name</label>
                            <p class="text-gray-900 font-medium">{{ $documentRequest->user->first_name }} {{ $documentRequest->user->last_name }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-600 mb-1">Student Number</label>
                            <p class="text-gray-900">{{ $documentRequest->user->student_number ?? $documentRequest->user->student_id }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-600 mb-1">Email</label>
                            <p class="text-gray-900">{{ $documentRequest->user->email }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-600 mb-1">Department</label>
                            <p class="text-gray-900">{{ $documentRequest->user->department->name ?? 'N/A' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Request Information -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Request Information</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-600 mb-1">Request Number</label>
                <p class="text-gray-900 font-medium">{{ $documentRequest->request_number ?? 'N/A' }}</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-600 mb-1">Requested By</label>
                <p class="text-gray-900">{{ $documentRequest->requested_by === 'department' ? 'Department' : 'Student' }}</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-600 mb-1">Email</label>
                <p class="text-gray-900">{{ $documentRequest->email }}</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-600 mb-1">Contact Number</label>
                <p class="text-gray-900">{{ $documentRequest->contact_no ?? 'N/A' }}</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-600 mb-1">Course/Program</label>
                <p class="text-gray-900">{{ $documentRequest->course_program ?? 'N/A' }}</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-600 mb-1">Purpose</label>
                <p class="text-gray-900">{{ $documentRequest->purpose ?? 'Department request' }}</p>
            </div>
            @if($documentRequest->notes)
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-600 mb-1">Message</label>
                <p class="text-blue-800 font-medium">{{ $documentRequest->notes }}</p>
            </div>
            @endif
        </div>
    </div>

    <!-- Department Clearance Status -->
    @if($documentRequest->departmentApprovals && $documentRequest->departmentApprovals->count() > 0)
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                <i class="fas fa-clipboard-check mr-2 text-blue-600"></i>
                Clearance Status
            </h3>
            <div class="space-y-3">
                @foreach($documentRequest->departmentApprovals->filter(function($approval) {
                    return $approval->departmentAccount && 
                           $approval->departmentAccount->department && 
                           !in_array($approval->departmentAccount->department->code, ['CASHIER', 'CASH']) &&
                           !str_contains(strtolower($approval->departmentAccount->department->name), 'cashier');
                }) as $approval)
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center mr-3">
                                <i class="fas fa-building text-blue-600"></i>
                            </div>
                            <div>
                                <p class="font-medium text-gray-900">{{ $approval->departmentAccount->department->name ?? 'Department' }}</p>
                                <p class="text-sm text-gray-500">{{ $approval->departmentAccount->name ?? '' }}</p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-2">
                            @php
                                $approvalStatusColors = [
                                    'pending' => 'bg-yellow-100 text-yellow-800 border-yellow-200',
                                    'approved' => 'bg-green-100 text-green-800 border-green-200',
                                    'rejected' => 'bg-red-100 text-red-800 border-red-200'
                                ];
                                $approvalStatusColor = $approvalStatusColors[$approval->status] ?? 'bg-gray-100 text-gray-800 border-gray-200';
                            @endphp
                            <span class="px-3 py-1 rounded-full text-sm font-semibold border {{ $approvalStatusColor }}">
                                @if($approval->status === 'approved')
                                    <i class="fas fa-check mr-1"></i>
                                @elseif($approval->status === 'rejected')
                                    <i class="fas fa-times mr-1"></i>
                                @else
                                    <i class="fas fa-clock mr-1"></i>
                                @endif
                                {{ ucfirst($approval->status) }}
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Clearance Documents -->
    @if($documentRequest->clearanceUploads && $documentRequest->clearanceUploads->count() > 0)
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                <i class="fas fa-file-alt mr-2 text-blue-600"></i>
                Clearance Documents
            </h3>
            <div class="space-y-4">
                @foreach($documentRequest->clearanceUploads as $clearance)
                    <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center flex-1">
                                <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center mr-4">
                                    @if(str_contains($clearance->mime_type, 'pdf'))
                                        <i class="fas fa-file-pdf text-red-500 text-xl"></i>
                                    @elseif(str_contains($clearance->mime_type, 'image'))
                                        <i class="fas fa-file-image text-blue-500 text-xl"></i>
                                    @else
                                        <i class="fas fa-file text-gray-500 text-xl"></i>
                                    @endif
                                </div>
                                <div class="flex-1">
                                    <p class="font-medium text-gray-900">{{ $clearance->file_name }}</p>
                                    <div class="flex items-center space-x-4 text-sm text-gray-600 mt-1">
                                        <span><i class="fas fa-calendar mr-1"></i>{{ $clearance->created_at->format('M d, Y \a\t g:i A') }}</span>
                                        <span><i class="fas fa-weight mr-1"></i>{{ number_format($clearance->file_size / 1024, 1) }} KB</span>
                                    </div>
                                    @if($clearance->admin_notes)
                                        <div class="mt-2 p-2 bg-yellow-50 border border-yellow-200 rounded text-sm">
                                            <p class="text-gray-700"><strong>Admin Notes:</strong> {{ $clearance->admin_notes }}</p>
                                        </div>
                                    @endif
                                </div>
                            </div>
                            <div class="flex items-center space-x-3">
                                <button class="preview-file-btn bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded-lg text-sm transition-colors"
                                        data-file-url="{{ asset('storage/' . $clearance->file_path) }}" 
                                        data-file-name="{{ $clearance->file_name }}">
                                    <i class="fas fa-eye mr-1"></i>Preview
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @elseif($documentRequest->requested_by === 'student')
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                <i class="fas fa-file-alt mr-2 text-blue-600"></i>
                Clearance Documents
            </h3>
            <div class="text-center py-8">
                <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-file-upload text-gray-400 text-2xl"></i>
                </div>
                <p class="text-gray-600">No clearance documents uploaded yet</p>
                <p class="text-sm text-gray-500 mt-1">The student has not uploaded their clearance documents for this request.</p>
            </div>
        </div>
    @endif

    <!-- Requested Documents -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Requested Documents</h3>
        @if($documentRequest->requested_documents && is_array($documentRequest->requested_documents))
            <div class="space-y-3">
                @foreach($documentRequest->requested_documents as $documentKey => $quantity)
                    @php
                        $document = \App\Models\Document::where('key', $documentKey)->first();
                    @endphp
                    @if($document)
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <div class="flex items-center">
                                <div class="w-8 h-8 {{ $document->color }} rounded-lg flex items-center justify-center mr-3">
                                    <i class="{{ $document->icon }} text-white text-sm"></i>
                                </div>
                                <div>
                                    <p class="font-medium text-gray-900">{{ $document->name }}</p>
                                    <p class="text-sm text-gray-600">{{ $document->description }}</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="font-semibold text-gray-900">Quantity: {{ $quantity }}</p>
                                <p class="text-sm text-gray-600">
                                    @if($document->price_per_page && $document->price == 0)
                                        ₱{{ number_format($document->price_per_page, 2) }}/page
                                    @elseif($document->price_per_page && $document->price > 0)
                                        ₱{{ number_format($document->price * $quantity, 2) }} + ₱{{ number_format($document->price_per_page, 2) }}/page
                                    @else
                                        ₱{{ number_format($document->price * $quantity, 2) }}
                                    @endif
                                </p>
                            </div>
                        </div>
                    @else
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <div>
                                <p class="font-medium text-gray-900">{{ $documentKey }}</p>
                                <p class="text-sm text-gray-600">Document not found</p>
                            </div>
                            <div class="text-right">
                                <p class="font-semibold text-gray-900">Quantity: {{ $quantity }}</p>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
        @else
            <p class="text-gray-500 italic">No documents specified</p>
        @endif
    </div>

    <!-- Admin Notes -->
    @if($documentRequest->admin_notes)
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Admin Notes</h3>
            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                <p class="text-gray-800">{{ $documentRequest->admin_notes }}</p>
            </div>
        </div>
    @endif

    <!-- Pickup Information -->
    @if($documentRequest->pickup_date)
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Pickup Information</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">Pickup Date</label>
                    <p class="text-gray-900">{{ \Carbon\Carbon::parse($documentRequest->pickup_date)->format('M d, Y') }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">Pickup Time</label>
                    <p class="text-gray-900">{{ $documentRequest->pickup_time ?? 'Not specified' }}</p>
                </div>
                @if($documentRequest->payment_method)
                    <div>
                        <label class="block text-sm font-medium text-gray-600 mb-1">Payment Method</label>
                        <p class="text-gray-900">{{ ucfirst($documentRequest->payment_method) }}</p>
                    </div>
                @endif
            </div>
        </div>
    @endif

    <!-- Request Timeline -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Request Timeline</h3>
        <div class="space-y-4">
            <div class="flex items-center">
                <div class="w-3 h-3 bg-blue-500 rounded-full mr-4"></div>
                <div>
                    <p class="font-medium text-gray-900">Request Submitted</p>
                    <p class="text-sm text-gray-600">{{ $documentRequest->created_at->format('M d, Y \a\t g:i A') }}</p>
                </div>
            </div>
            
            @if($documentRequest->updated_at != $documentRequest->created_at)
                <div class="flex items-center">
                    <div class="w-3 h-3 bg-gray-400 rounded-full mr-4"></div>
                    <div>
                        <p class="font-medium text-gray-900">Last Updated</p>
                        <p class="text-sm text-gray-600">{{ $documentRequest->updated_at->format('M d, Y \a\t g:i A') }}</p>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
