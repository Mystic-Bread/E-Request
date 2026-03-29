@extends('layouts.admin')

@section('title', 'Department Details')

@section('content')
<div class="p-6">
    <div class="flex items-center justify-between mb-6">
        <div class="flex items-center">
            <a href="{{ route('admin.departments.index') }}" class="text-gray-500 hover:text-gray-700 mr-4">
                <i class="fas fa-arrow-left"></i>
            </a>
            <h1 class="text-2xl font-bold text-gray-900">{{ $department->name }}</h1>
        </div>
        <div class="flex space-x-2">
            <a href="{{ route('admin.departments.edit', $department) }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                <i class="fas fa-edit mr-2"></i>Edit
            </a>
            <a href="{{ route('admin.departments.accounts', $department) }}" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition-colors">
                <i class="fas fa-users mr-2"></i>Manage Accounts
            </a>
            <form action="{{ route('admin.departments.destroy', $department) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this department?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition-colors">
                    <i class="fas fa-trash mr-2"></i>Delete
                </button>
            </form>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Department Information -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Department Information</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-500">Department Name</label>
                        <p class="mt-1 text-sm text-gray-900">{{ $department->name }}</p>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-500">Department Code</label>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 mt-1">
                            {{ $department->code }}
                        </span>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-500">Status</label>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $department->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }} mt-1">
                            {{ $department->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-500">Created</label>
                        <p class="mt-1 text-sm text-gray-900">{{ $department->created_at->format('M d, Y') }}</p>
                    </div>
                </div>
                
                @if($department->description)
                    <div class="mt-4">
                        <label class="block text-sm font-medium text-gray-500">Description</label>
                        <p class="mt-1 text-sm text-gray-900">{{ $department->description }}</p>
                    </div>
                @endif
            </div>

            <!-- Department Account Information -->
            @if($department->departmentAccounts->count() > 0)
                @php
                    $departmentAccount = $department->departmentAccounts->first();
                @endphp
                <div class="bg-white rounded-lg shadow p-6 mt-6">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">Department Account</h2>
                    
                    <!-- Profile Picture and Basic Info -->
                    <div class="flex items-center mb-6">
                        <div class="w-20 h-20 bg-gray-300 rounded-full mr-4 flex items-center justify-center overflow-hidden">
                            @if($departmentAccount->profile_picture)
                                <img src="{{ asset('storage/' . $departmentAccount->profile_picture) }}" alt="Profile Picture" class="w-full h-full object-cover">
                            @else
                                <i class="fas fa-user text-gray-500 text-2xl"></i>
                            @endif
                        </div>
                        <div>
                            <h3 class="text-xl font-semibold text-gray-900">{{ $departmentAccount->name }}</h3>
                            <p class="text-sm text-gray-600">{{ $departmentAccount->position ?? 'Department Staff' }}</p>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $departmentAccount->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }} mt-1">
                                {{ $departmentAccount->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @if($departmentAccount->email)
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Email</label>
                                <p class="mt-1 text-sm text-gray-900">{{ $departmentAccount->email }}</p>
                            </div>
                        @endif
                        
                        @if($departmentAccount->phone)
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Phone</label>
                                <p class="mt-1 text-sm text-gray-900">{{ $departmentAccount->phone }}</p>
                            </div>
                        @endif
                        
                        @if($departmentAccount->last_login_at)
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Last Login</label>
                                <p class="mt-1 text-sm text-gray-900">{{ $departmentAccount->last_login_at->format('M d, Y g:i A') }}</p>
                            </div>
                        @endif
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Account Created</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $departmentAccount->created_at->format('M d, Y') }}</p>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <!-- Department's Students -->
        <div>
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Department's Students</h2>
                
                @if($department->users->count() > 0)
                    <div class="space-y-3">
                        @foreach($department->users as $user)
                            <div class="flex items-center space-x-3 p-3 bg-gray-50 rounded-lg">
                                <div class="flex-shrink-0">
                                    @if($user->profile_picture)
                                        <img src="{{ asset('storage/' . $user->profile_picture) }}" alt="Profile" class="w-8 h-8 rounded-full object-cover">
                                    @else
                                        <div class="w-8 h-8 bg-gray-300 rounded-full flex items-center justify-center">
                                            <i class="fas fa-user text-gray-600 text-sm"></i>
                                        </div>
                                    @endif
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium text-gray-900 truncate">{{ $user->name }}</p>
                                    <p class="text-sm text-gray-500 truncate">{{ $user->email }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-6">
                        <i class="fas fa-graduation-cap text-gray-400 text-3xl mb-2"></i>
                        <p class="text-gray-500">No students assigned to this department</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
