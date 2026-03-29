@extends('layouts.admin')

@section('title', 'Create Department')

@section('content')
<div class="p-6">
    <div class="flex items-center mb-6">
        <a href="{{ route('admin.departments.index') }}" class="text-gray-500 hover:text-gray-700 mr-4">
            <i class="fas fa-arrow-left"></i>
        </a>
        <h1 class="text-2xl font-bold text-gray-900">Create New Department</h1>
    </div>

    @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            {{ session('error') }}
        </div>
    @endif

    <div class="bg-white rounded-lg shadow p-6">
        <form action="{{ route('admin.departments.store') }}" method="POST">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Department Name -->
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Department Name *</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('name') border-red-500 @enderror" 
                           required>
                    @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Department Code -->
                <div>
                    <label for="code" class="block text-sm font-medium text-gray-700 mb-2">Department Code *</label>
                    <input type="text" id="code" name="code" value="{{ old('code') }}" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('code') border-red-500 @enderror" 
                           placeholder="e.g., CS, IT, ENG" required>
                    @error('code')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Department Head Name -->
                <div>
                    <label for="head_name" class="block text-sm font-medium text-gray-700 mb-2">Department Head Name *</label>
                    <input type="text" id="head_name" name="head_name" value="{{ old('head_name') }}" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('head_name') border-red-500 @enderror"
                           required>
                    @error('head_name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Department Head Email -->
                <div>
                    <label for="head_email" class="block text-sm font-medium text-gray-700 mb-2">Department Head Email *</label>
                    <input type="email" id="head_email" name="head_email" value="{{ old('head_email') }}" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('head_email') border-red-500 @enderror"
                           required>
                    <p class="mt-1 text-xs text-gray-500">This email will be used for the department account login</p>
                    @error('head_email')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Department Account Password -->
                <div>
                    <label for="account_password" class="block text-sm font-medium text-gray-700 mb-2">Account Password *</label>
                    <input type="password" id="account_password" name="account_password" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('account_password') border-red-500 @enderror"
                           required>
                    <p class="mt-1 text-xs text-gray-500">Password for the department account login</p>
                    @error('account_password')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Confirm Password -->
                <div>
                    <label for="account_password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">Confirm Password *</label>
                    <input type="password" id="account_password_confirmation" name="account_password_confirmation" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('account_password_confirmation') border-red-500 @enderror"
                           required>
                    @error('account_password_confirmation')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Department Head Phone -->
                <div>
                    <label for="head_phone" class="block text-sm font-medium text-gray-700 mb-2">Department Head Phone</label>
                    <input type="text" id="head_phone" name="head_phone" value="{{ old('head_phone') }}" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('head_phone') border-red-500 @enderror">
                    @error('head_phone')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Department Type -->
                <div>
                    <label for="department_type" class="block text-sm font-medium text-gray-700 mb-2">Department Type *</label>
                    <select id="department_type" name="department_type" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('department_type') border-red-500 @enderror" 
                            required>
                        <option value="">Select Department Type</option>
                        <option value="academic" {{ old('department_type') == 'academic' ? 'selected' : '' }}>Academic Department</option>
                        <option value="neutral" {{ old('department_type') == 'neutral' ? 'selected' : '' }}>Neutral Department (Library, Campus Director, etc.)</option>
                        <option value="cashier" {{ old('department_type') == 'cashier' ? 'selected' : '' }}>Cashier</option>
                    </select>
                    <p class="mt-1 text-xs text-gray-500">Academic departments are tied to specific student groups. Neutral departments can see all students.</p>
                    @error('department_type')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Description -->
            <div class="mt-6">
                <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                <textarea id="description" name="description" rows="4" 
                          class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('description') border-red-500 @enderror" 
                          placeholder="Brief description of the department...">{{ old('description') }}</textarea>
                @error('description')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>


            <!-- Submit Buttons -->
            <div class="mt-6 flex justify-end space-x-3">
                <a href="{{ route('admin.departments.index') }}" 
                   class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 transition-colors">
                    Cancel
                </a>
                <button type="submit" 
                        class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors">
                    Create Department
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
