@extends('layouts.admin')

@section('title', 'View Document: ' . $document->name)

@section('content')
<div class="container mx-auto p-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-3xl font-bold text-gray-800">Document Details</h2>
        <div class="flex space-x-2">
            <a href="{{ route('admin.documents.edit', $document->id) }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg shadow hover:bg-blue-700 transition-colors">
                <i class="fas fa-edit mr-2"></i> Edit Document
            </a>
            <a href="{{ route('admin.documents.index') }}" class="bg-gray-600 text-white px-4 py-2 rounded-lg shadow hover:bg-gray-700 transition-colors">
                <i class="fas fa-arrow-left mr-2"></i> Back to List
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Document Information -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Document Header -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <div class="flex items-center mb-4">
                    <div class="w-16 h-16 {{ $document->color }} rounded-lg flex items-center justify-center mr-4">
                        <i class="{{ $document->icon }} text-2xl text-white"></i>
                    </div>
                    <div>
                        <h3 class="text-2xl font-bold text-gray-900">{{ $document->name }}</h3>
                        <p class="text-gray-600">{{ $document->description }}</p>
                    </div>
                </div>
                
                <div class="grid grid-cols-2 gap-4 mt-4">
                    <div>
                        <span class="text-sm font-medium text-gray-500">Document Key:</span>
                        <p class="text-lg font-semibold text-gray-900">{{ $document->key }}</p>
                    </div>
                    <div>
                        <span class="text-sm font-medium text-gray-500">Status:</span>
                        <span class="px-2 py-1 text-xs font-semibold rounded-full {{ $document->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ $document->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Pricing & Processing -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <h4 class="text-lg font-semibold text-gray-800 mb-4">Pricing & Processing</h4>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <span class="text-sm font-medium text-gray-500">Price:</span>
                        <p class="text-2xl font-bold text-green-600">
                            @if($document->price_per_page && $document->price == 0)
                                ₱{{ number_format($document->price_per_page, 2) }}/page
                            @elseif($document->price_per_page && $document->price > 0)
                                ₱{{ number_format($document->price, 2) }} + ₱{{ number_format($document->price_per_page, 2) }}/page
                            @else
                                ₱{{ number_format($document->price, 2) }}
                            @endif
                        </p>
                    </div>
                    <div>
                        <span class="text-sm font-medium text-gray-500">Processing Time:</span>
                        <p class="text-lg font-semibold text-blue-600">{{ $document->processing_time }}</p>
                    </div>
                </div>
            </div>

            <!-- Requirements -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <h4 class="text-lg font-semibold text-gray-800 mb-4">Requirements</h4>
                <ul class="space-y-2">
                    @foreach($document->requirements as $requirement)
                    <li class="flex items-center text-gray-700">
                        <i class="fas fa-check-circle text-green-500 mr-3"></i>
                        {{ $requirement }}
                    </li>
                    @endforeach
                </ul>
            </div>

            <!-- File Information -->
            @if($document->file_path)
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <h4 class="text-lg font-semibold text-gray-800 mb-4">Sample Document File</h4>
                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                    <div class="flex items-center">
                        <div class="w-12 h-12 {{ $document->color }} rounded-lg flex items-center justify-center mr-4">
                            <i class="{{ $document->icon }} text-white"></i>
                        </div>
                        <div>
                            <p class="font-medium text-gray-900">{{ $document->file_name }}</p>
                            <p class="text-sm text-gray-500">{{ $document->file_size_formatted }} • {{ $document->file_type }}</p>
                            <p class="text-xs text-gray-400">Uploaded: {{ $document->updated_at->format('M d, Y g:i A') }}</p>
                        </div>
                    </div>
                    <div class="flex space-x-2">
                        <a href="{{ route('admin.documents.download', $document->id) }}" class="bg-green-600 text-white px-3 py-2 rounded-lg hover:bg-green-700 transition-colors text-sm">
                            <i class="fas fa-download mr-1"></i> Download
                        </a>
                    </div>
                </div>
                <div class="mt-3 p-3 bg-blue-50 rounded-lg">
                    <p class="text-sm text-blue-800">
                        <i class="fas fa-info-circle mr-1"></i>
                        <strong>Admin Note:</strong> This file is for reference only. Students cannot download it directly - they must submit a formal request through the system.
                    </p>
                </div>
            </div>
            @else
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <h4 class="text-lg font-semibold text-gray-800 mb-4">Uploaded File</h4>
                <div class="text-center py-8">
                    <i class="fas fa-file-upload text-4xl text-gray-400 mb-4"></i>
                    <p class="text-gray-600">No file uploaded for this document.</p>
                    <a href="{{ route('admin.documents.edit', $document->id) }}" class="inline-block mt-2 bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors text-sm">
                        <i class="fas fa-upload mr-1"></i> Upload File
                    </a>
                </div>
            </div>
            @endif
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Document Settings -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <h4 class="text-lg font-semibold text-gray-800 mb-4">Document Settings</h4>
                <div class="space-y-4">
                    <div>
                        <span class="text-sm font-medium text-gray-500">Icon:</span>
                        <p class="text-lg">{{ $document->icon }}</p>
                    </div>
                    <div>
                        <span class="text-sm font-medium text-gray-500">Color:</span>
                        <div class="flex items-center mt-1">
                            <div class="w-6 h-6 {{ $document->color }} rounded mr-2"></div>
                            <span class="text-sm text-gray-700">{{ $document->color }}</span>
                        </div>
                    </div>
                    <div>
                        <span class="text-sm font-medium text-gray-500">Sort Order:</span>
                        <p class="text-lg font-semibold text-gray-900">{{ $document->sort_order }}</p>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <h4 class="text-lg font-semibold text-gray-800 mb-4">Quick Actions</h4>
                <div class="space-y-2">
                    <form action="{{ route('admin.documents.toggle-status', $document->id) }}" method="POST" class="w-full">
                        @csrf
                        <button type="submit" class="w-full {{ $document->is_active ? 'bg-yellow-600 hover:bg-yellow-700' : 'bg-green-600 hover:bg-green-700' }} text-white px-4 py-2 rounded-lg transition-colors text-sm">
                            <i class="fas fa-{{ $document->is_active ? 'eye-slash' : 'eye' }} mr-2"></i>
                            {{ $document->is_active ? 'Deactivate' : 'Activate' }} Document
                        </button>
                    </form>
                    
                    <a href="{{ route('admin.documents.edit', $document->id) }}" class="block w-full bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition-colors text-sm text-center">
                        <i class="fas fa-edit mr-2"></i> Edit Document
                    </a>
                    
                    @if($document->file_path)
                    <a href="{{ route('admin.documents.download', $document->id) }}" class="block w-full bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg transition-colors text-sm text-center">
                        <i class="fas fa-download mr-2"></i> Download File
                    </a>
                    @endif
                </div>
            </div>

            <!-- Document Statistics -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <h4 class="text-lg font-semibold text-gray-800 mb-4">Document Info</h4>
                <div class="space-y-3">
                    <div class="flex justify-between">
                        <span class="text-sm text-gray-500">Created:</span>
                        <span class="text-sm font-medium text-gray-900">{{ $document->created_at->format('M d, Y') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-sm text-gray-500">Last Updated:</span>
                        <span class="text-sm font-medium text-gray-900">{{ $document->updated_at->format('M d, Y') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-sm text-gray-500">Document ID:</span>
                        <span class="text-sm font-medium text-gray-900">#{{ $document->id }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
