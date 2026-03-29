@extends('layouts.admin')

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center mb-6 space-y-4 sm:space-y-0">
        <h2 class="text-2xl sm:text-3xl font-bold text-gray-800">Document Management</h2>
        <a href="{{ route('admin.documents.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg shadow hover:bg-blue-700 transition-colors inline-flex items-center justify-center">
            <i class="fas fa-plus mr-2"></i> Add New Document
        </a>
    </div>

    @if (session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

    <!-- Document Type Filter -->
    <div class="mb-6">
        <div class="flex flex-wrap gap-2 bg-gray-100 p-1 rounded-lg w-fit">
            <button onclick="filterDocuments('all')" class="px-3 py-2 rounded-md text-sm font-medium transition-colors filter-btn active" data-filter="all">
                All Documents
            </button>
            <button onclick="filterDocuments('student')" class="px-3 py-2 rounded-md text-sm font-medium transition-colors filter-btn" data-filter="student">
                Student Documents
            </button>
            <button onclick="filterDocuments('department')" class="px-3 py-2 rounded-md text-sm font-medium transition-colors filter-btn" data-filter="department">
                Department Documents
            </button>
        </div>
    </div>

    <!-- Clearance Requirement Filter -->
    <div class="mb-6">
        <div class="flex flex-wrap gap-2 bg-gray-100 p-1 rounded-lg w-fit">
            <button onclick="filterByClearance('all')" class="px-3 py-2 rounded-md text-sm font-medium transition-colors clearance-filter-btn active" data-clearance-filter="all">
                All
            </button>
            <button onclick="filterByClearance('with')" class="px-3 py-2 rounded-md text-sm font-medium transition-colors clearance-filter-btn" data-clearance-filter="with">
                With Clearance
            </button>
            <button onclick="filterByClearance('without')" class="px-3 py-2 rounded-md text-sm font-medium transition-colors clearance-filter-btn" data-clearance-filter="without">
                Without Clearance
            </button>
        </div>
    </div>

    <div class="bg-white shadow-md rounded-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Document
                        </th>
                        <th scope="col" class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Type
                        </th>
                        <th scope="col" class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Clearance
                        </th>
                        <th scope="col" class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Price
                        </th>
                        <th scope="col" class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Processing Time
                        </th>
                        <th scope="col" class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            File
                        </th>
                        <th scope="col" class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Status
                        </th>
                        <th scope="col" class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Sort Order
                        </th>
                        <th scope="col" class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Actions
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse ($documents as $document)
                        <tr class="hover:bg-gray-50 cursor-pointer document-row" data-type="{{ $document->document_type }}" data-clearance="{{ $document->requires_clearance ? 'with' : 'without' }}" onclick="window.location.href='{{ route('admin.documents.show', $document->id) }}'">
                            <td class="px-4 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="w-8 h-8 {{ $document->color }} rounded-lg flex items-center justify-center mr-3 flex-shrink-0">
                                        <i class="{{ $document->icon }} text-white text-sm"></i>
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <div class="text-sm font-medium text-gray-900 truncate">{{ $document->name }}</div>
                                        <div class="text-xs text-gray-500 truncate">{{ Str::limit($document->description, 40) }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-3 py-4 whitespace-nowrap text-sm text-gray-500">
                                @if($document->document_type === 'student')
                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        <i class="fas fa-user-graduate mr-1"></i>
                                        Student
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                        <i class="fas fa-building mr-1"></i>
                                        Department
                                    </span>
                                @endif
                            </td>
                            <td class="px-3 py-4 whitespace-nowrap text-sm">
                                @if($document->requires_clearance ?? true)
                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-orange-100 text-orange-800">
                                        <i class="fas fa-file-signature mr-1"></i>
                                        Required
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                        <i class="fas fa-times-circle mr-1"></i>
                                        Not Required
                                    </span>
                                @endif
                            </td>
                            <td class="px-3 py-4 whitespace-nowrap text-sm text-gray-900 font-medium">
                                @if($document->price_per_page && $document->price == 0)
                                    {{-- Only price per page, no base price --}}
                                    <div class="text-blue-700">₱{{ number_format($document->price_per_page, 2) }}/page</div>
                                @elseif($document->price_per_page && $document->price > 0)
                                    {{-- Both base price and price per page --}}
                                    <div>₱{{ number_format($document->price, 2) }}</div>
                                    <div class="text-xs text-blue-600">+ ₱{{ number_format($document->price_per_page, 2) }}/page</div>
                                @else
                                    {{-- Only base price --}}
                                    <div>₱{{ number_format($document->price, 2) }}</div>
                                @endif
                            </td>
                            <td class="px-3 py-4 whitespace-nowrap text-sm text-gray-500">
                                <span class="text-xs">{{ $document->processing_time }}</span>
                            </td>
                            <td class="px-3 py-4 whitespace-nowrap text-sm text-gray-500">
                                @if($document->file_path)
                                    <div class="flex items-center">
                                        <i class="fas fa-file text-green-500 mr-1 text-xs"></i>
                                        <span class="text-xs">{{ $document->file_size_formatted }}</span>
                                    </div>
                                @else
                                    <span class="text-gray-400 text-xs">No file</span>
                                @endif
                            </td>
                            <td class="px-3 py-4 whitespace-nowrap text-sm">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $document->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ $document->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td class="px-3 py-4 whitespace-nowrap text-sm text-gray-500 text-center">
                                {{ $document->sort_order }}
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap text-right text-sm font-medium" onclick="event.stopPropagation()">
                                <div class="flex items-center justify-end space-x-1">
                                    <a href="{{ route('admin.documents.show', $document->id) }}" class="text-blue-600 hover:text-blue-900 p-1 rounded hover:bg-blue-50" title="View">
                                        <i class="fas fa-eye text-sm"></i>
                                    </a>
                                    <a href="{{ route('admin.documents.edit', $document->id) }}" class="text-indigo-600 hover:text-indigo-900 p-1 rounded hover:bg-indigo-50" title="Edit">
                                        <i class="fas fa-edit text-sm"></i>
                                    </a>
                                    @if($document->file_path)
                                        <a href="{{ route('admin.documents.download', $document->id) }}" class="text-green-600 hover:text-green-900 p-1 rounded hover:bg-green-50" title="Download">
                                            <i class="fas fa-download text-sm"></i>
                                        </a>
                                    @endif
                                    <form action="{{ route('admin.documents.toggle-status', $document->id) }}" method="POST" class="inline-block">
                                        @csrf
                                        <button type="submit" class="text-yellow-600 hover:text-yellow-900 p-1 rounded hover:bg-yellow-50" title="{{ $document->is_active ? 'Deactivate' : 'Activate' }}">
                                            <i class="fas fa-{{ $document->is_active ? 'eye-slash' : 'eye' }} text-sm"></i>
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.documents.destroy', $document->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure you want to delete this document?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-900 p-1 rounded hover:bg-red-50" title="Delete">
                                            <i class="fas fa-trash text-sm"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-6 py-8 whitespace-nowrap text-center text-sm text-gray-500">
                                <div class="flex flex-col items-center">
                                    <i class="fas fa-file-alt text-4xl text-gray-300 mb-2"></i>
                                    <p class="text-lg font-medium text-gray-600 mb-1">No documents found</p>
                                    <p class="text-sm text-gray-500">Create your first document to get started.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
let currentTypeFilter = 'all';
let currentClearanceFilter = 'all';

function filterDocuments(type) {
    currentTypeFilter = type;
    
    // Update active filter button
    document.querySelectorAll('.filter-btn').forEach(btn => {
        btn.classList.remove('active', 'bg-blue-600', 'text-white');
        btn.classList.add('text-gray-600');
    });
    
    document.querySelector(`[data-filter="${type}"]`).classList.add('active', 'bg-blue-600', 'text-white');
    document.querySelector(`[data-filter="${type}"]`).classList.remove('text-gray-600');

    applyFilters();
}

function filterByClearance(clearance) {
    currentClearanceFilter = clearance;
    
    // Update active filter button
    document.querySelectorAll('.clearance-filter-btn').forEach(btn => {
        btn.classList.remove('active', 'bg-blue-600', 'text-white');
        btn.classList.add('text-gray-600');
    });
    
    document.querySelector(`[data-clearance-filter="${clearance}"]`).classList.add('active', 'bg-blue-600', 'text-white');
    document.querySelector(`[data-clearance-filter="${clearance}"]`).classList.remove('text-gray-600');

    applyFilters();
}

function applyFilters() {
    // Show/hide document rows based on both filters
    document.querySelectorAll('.document-row').forEach(row => {
        const typeMatch = currentTypeFilter === 'all' || row.dataset.type === currentTypeFilter;
        const clearanceMatch = currentClearanceFilter === 'all' || row.dataset.clearance === currentClearanceFilter;
        
        if (typeMatch && clearanceMatch) {
            row.style.display = 'table-row';
        } else {
            row.style.display = 'none';
        }
    });
}
</script>
@endsection
