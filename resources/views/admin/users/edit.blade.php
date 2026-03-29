<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Edit Student Information - Registrar Admin</title>
    <link rel="icon" type="image/png" href="{{ asset('/img/USTPLOGO.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="min-h-screen bg-gray-100">
    <div class="max-w-6xl mx-auto py-8 px-4">
        <!-- Header -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Edit Student Information</h1>
                    <p class="text-gray-600">Update student personal data and contact information</p>
                </div>
                <a href="{{ route('admin.users.index') }}" class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition-colors">
                    <i class="fas fa-arrow-left mr-2"></i>Back to Students
                </a>
            </div>
        </div>

        <!-- Edit Form -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <form method="POST" action="{{ route('admin.users.update', $user) }}">
                @csrf
                @method('PUT')
                
                @if(session('success'))
                    <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-6">
                        <div class="flex items-center">
                            <i class="fas fa-check-circle text-green-600 mr-3"></i>
                            <div>
                                <h4 class="text-green-800 font-semibold">Success</h4>
                                <p class="text-green-700 text-sm">{{ session('success') }}</p>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Basic Information Section -->
                <div class="grid grid-cols-1 md:grid-cols-2 mb-8">
                    <!-- Basic Information -->
                    <div class="space-y-4 bg-blue-50 p-4">
                        <h3 class="text-lg font-semibold text-gray-800 border-b border-gray-200 pb-2">Basic Information</h3>
                        
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Full Name *</label>
                            <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            @error('name')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email Address *</label>
                            <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            @error('email')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="student_number" class="block text-sm font-medium text-gray-700 mb-2">Student Number</label>
                            <input type="text" id="student_number" name="student_number" value="{{ old('student_number', $user->student_number) }}"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            @error('student_number')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">Contact Number</label>
                            <input type="tel" id="phone" name="phone" value="{{ old('phone', $user->phone) }}"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            @error('phone')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Personal Details -->
                    <div class="space-y-4 bg-blue-50 p-4">
                        <h3 class="text-lg font-semibold text-gray-800 border-b border-gray-200 pb-2">Personal Details</h3>
                        
                        <div>
                            <label for="last_name" class="block text-sm font-medium text-gray-700 mb-2">Surname</label>
                            <input type="text" id="last_name" name="last_name" value="{{ old('last_name', $user->last_name) }}"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            @error('last_name')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="first_name" class="block text-sm font-medium text-gray-700 mb-2">First Name</label>
                            <input type="text" id="first_name" name="first_name" value="{{ old('first_name', $user->first_name) }}"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            @error('first_name')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="middle_name" class="block text-sm font-medium text-gray-700 mb-2">Middle Initial</label>
                            <input type="text" id="middle_name" name="middle_name" value="{{ old('middle_name', $user->middle_name) }}"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            @error('middle_name')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>
                </div>

                <!-- Extended Personal Information -->
                <div class="grid grid-cols-1 md:grid-cols-2 mb-8">
                    <!-- Birth and Personal Info -->
                    <div class="space-y-4 bg-yellow-50 p-4">
                        <h3 class="text-lg font-semibold text-gray-800 border-b border-gray-200 pb-2">Birth & Personal Information</h3>
                        
                        <div>
                            <label for="date_of_birth" class="block text-sm font-medium text-gray-700 mb-2">Date of Birth</label>
                            <input type="date" id="date_of_birth" name="date_of_birth" value="{{ old('date_of_birth', $user->date_of_birth) }}"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            @error('date_of_birth')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="place_of_birth" class="block text-sm font-medium text-gray-700 mb-2">Place of Birth</label>
                            <input type="text" id="place_of_birth" name="place_of_birth" value="{{ old('place_of_birth', $user->place_of_birth) }}"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            @error('place_of_birth')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="sex" class="block text-sm font-medium text-gray-700 mb-2">Sex</label>
                            <select id="sex" name="sex" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                <option value="">Select Sex</option>
                                <option value="Male" {{ (old('sex', $user->sex) == 'Male') ? 'selected' : '' }}>Male</option>
                                <option value="Female" {{ (old('sex', $user->sex) == 'Female') ? 'selected' : '' }}>Female</option>
                            </select>
                            @error('sex')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="age" class="block text-sm font-medium text-gray-700 mb-2">Age</label>
                            <input type="number" id="age" name="age" value="{{ old('age', $user->age) }}" min="1" max="120"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            @error('age')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="civil_status" class="block text-sm font-medium text-gray-700 mb-2">Civil Status</label>
                            <select id="civil_status" name="civil_status" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                <option value="">Select Civil Status</option>
                                <option value="Single" {{ (old('civil_status', $user->civil_status) == 'Single') ? 'selected' : '' }}>Single</option>
                                <option value="Married" {{ (old('civil_status', $user->civil_status) == 'Married') ? 'selected' : '' }}>Married</option>
                                <option value="Widowed" {{ (old('civil_status', $user->civil_status) == 'Widowed') ? 'selected' : '' }}>Widowed</option>
                                <option value="Divorced" {{ (old('civil_status', $user->civil_status) == 'Divorced') ? 'selected' : '' }}>Divorced</option>
                            </select>
                            @error('civil_status')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Address Information -->
                    <div class="space-y-4 bg-yellow-50 p-4">
                        <h3 class="text-lg font-semibold text-gray-800 border-b border-gray-200 pb-2">Address Information</h3>
                        
                        <div>
                            <label for="address" class="block text-sm font-medium text-gray-700 mb-2">Home Address</label>
                            <textarea id="address" name="address" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">{{ old('address', $user->address) }}</textarea>
                            @error('address')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="city_address" class="block text-sm font-medium text-gray-700 mb-2">Complete City/Province Address</label>
                            <textarea id="city_address" name="city_address" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">{{ old('city_address', $user->city_address) }}</textarea>
                            @error('city_address')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="parent_spouse" class="block text-sm font-medium text-gray-700 mb-2">Parent/Spouse Name</label>
                            <input type="text" id="parent_spouse" name="parent_spouse" value="{{ old('parent_spouse', $user->parent_spouse) }}"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            @error('parent_spouse')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="parent_spouse_address" class="block text-sm font-medium text-gray-700 mb-2">Parent/Spouse Address</label>
                            <textarea id="parent_spouse_address" name="parent_spouse_address" rows="2" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">{{ old('parent_spouse_address', $user->parent_spouse_address) }}</textarea>
                            @error('parent_spouse_address')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Emergency Contact -->
                <div class="mb-8">
                    <div class="space-y-4 bg-rose-50 p-4">
                        <h3 class="text-lg font-semibold text-gray-800 border-b border-gray-200 pb-2">Emergency Contact</h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="emergency_contact" class="block text-sm font-medium text-gray-700 mb-2">Emergency Contact Person</label>
                                <input type="text" id="emergency_contact" name="emergency_contact" value="{{ old('emergency_contact', $user->emergency_contact) }}"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                @error('emergency_contact')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="emergency_telephone" class="block text-sm font-medium text-gray-700 mb-2">Emergency Telephone</label>
                                <input type="tel" id="emergency_telephone" name="emergency_telephone" value="{{ old('emergency_telephone', $user->emergency_telephone) }}"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                @error('emergency_telephone')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Educational Background -->
                <div class="grid grid-cols-1 md:grid-cols-2 mb-8">
                    <!-- Elementary Education -->
                    <div class="space-y-4 bg-green-50 p-4">
                        <h3 class="text-lg font-semibold text-gray-800 border-b border-gray-200 pb-2">Elementary Education</h3>
                        
                        <div>
                            <label for="elementary_school" class="block text-sm font-medium text-gray-700 mb-2">Elementary School</label>
                            <input type="text" id="elementary_school" name="elementary_school" value="{{ old('elementary_school', $user->elementary_school) }}"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            @error('elementary_school')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="elementary_address" class="block text-sm font-medium text-gray-700 mb-2">Elementary School Address</label>
                            <textarea id="elementary_address" name="elementary_address" rows="2" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">{{ old('elementary_address', $user->elementary_address) }}</textarea>
                            @error('elementary_address')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="elementary_year" class="block text-sm font-medium text-gray-700 mb-2">Year Graduated</label>
                            <input type="text" id="elementary_year" name="elementary_year" value="{{ old('elementary_year', $user->elementary_year) }}"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            @error('elementary_year')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- High School Education -->
                    <div class="space-y-4 bg-green-50 p-4">
                        <h3 class="text-lg font-semibold text-gray-800 border-b border-gray-200 pb-2">High School Education</h3>
                        
                        <div>
                            <label for="high_school_school" class="block text-sm font-medium text-gray-700 mb-2">High School</label>
                            <input type="text" id="high_school_school" name="high_school_school" value="{{ old('high_school_school', $user->high_school_school) }}"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            @error('high_school_school')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="high_school_address" class="block text-sm font-medium text-gray-700 mb-2">High School Address</label>
                            <textarea id="high_school_address" name="high_school_address" rows="2" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">{{ old('high_school_address', $user->high_school_address) }}</textarea>
                            @error('high_school_address')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="high_school_year" class="block text-sm font-medium text-gray-700 mb-2">Year Graduated</label>
                            <input type="text" id="high_school_year" name="high_school_year" value="{{ old('high_school_year', $user->high_school_year) }}"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            @error('high_school_year')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Academic Information -->
                <div class="mb-8">
                    <div class="space-y-4 bg-green-50 p-4">
                        <h3 class="text-lg font-semibold text-gray-800 border-b border-gray-200 pb-2">Academic Information</h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                            <div>
                                <label for="course" class="block text-sm font-medium text-gray-700 mb-2">Course/Program</label>
                                <input type="text" id="course" name="course" value="{{ old('course', $user->course) }}"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                @error('course')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="year_level" class="block text-sm font-medium text-gray-700 mb-2">Year Level</label>
                                <select id="year_level" name="year_level" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                    <option value="">Select Year Level</option>
                                    <option value="1st Year" {{ old('year_level', $user->year_level) == '1st Year' ? 'selected' : '' }}>1st Year</option>
                                    <option value="2nd Year" {{ old('year_level', $user->year_level) == '2nd Year' ? 'selected' : '' }}>2nd Year</option>
                                    <option value="3rd Year" {{ old('year_level', $user->year_level) == '3rd Year' ? 'selected' : '' }}>3rd Year</option>
                                    <option value="4th Year" {{ old('year_level', $user->year_level) == '4th Year' ? 'selected' : '' }}>4th Year</option>
                                    <option value="5th Year" {{ old('year_level', $user->year_level) == '5th Year' ? 'selected' : '' }}>5th Year</option>
                                </select>
                                @error('year_level')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="section" class="block text-sm font-medium text-gray-700 mb-2">Section</label>
                                <input type="text" id="section" name="section" value="{{ old('section', $user->section) }}"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                @error('section')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="school_year" class="block text-sm font-medium text-gray-700 mb-2">School Year</label>
                                <input type="text" id="school_year" name="school_year" value="{{ old('school_year', $user->school_year) }}"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                @error('school_year')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="semester" class="block text-sm font-medium text-gray-700 mb-2">Semester</label>
                                <select id="semester" name="semester" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                    <option value="">Select Semester</option>
                                    <option value="1st Semester" {{ old('semester', $user->semester) == '1st Semester' ? 'selected' : '' }}>1st Semester</option>
                                    <option value="2nd Semester" {{ old('semester', $user->semester) == '2nd Semester' ? 'selected' : '' }}>2nd Semester</option>
                                    <option value="Summer" {{ old('semester', $user->semester) == 'Summer' ? 'selected' : '' }}>Summer</option>
                                </select>
                                @error('semester')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="student_type" class="block text-sm font-medium text-gray-700 mb-2">Student Type</label>
                                <select id="student_type" name="student_type" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                    <option value="">Select Student Type</option>
                                    <option value="Regular" {{ old('student_type', $user->student_type) == 'Regular' ? 'selected' : '' }}>Regular</option>
                                    <option value="Irregular" {{ old('student_type', $user->student_type) == 'Irregular' ? 'selected' : '' }}>Irregular</option>
                                    <option value="Transferee" {{ old('student_type', $user->student_type) == 'Transferee' ? 'selected' : '' }}>Transferee</option>
                                </select>
                                @error('student_type')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Maiden Name (for married women) -->
                <div id="maiden-name-section" class="mb-8" style="{{ in_array($user->civil_status, ['Married', 'Widowed', 'Divorced']) ? '' : 'display: none;' }}">
                    <div class="space-y-4 bg-rose-50 p-4">
                        <h3 class="text-lg font-semibold text-gray-800 border-b border-gray-200 pb-2">Maiden Name (if applicable)</h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                            <div>
                                <label for="maiden_last_name" class="block text-sm font-medium text-gray-700 mb-2">Maiden Last Name</label>
                                <input type="text" id="maiden_last_name" name="maiden_last_name" value="{{ old('maiden_last_name', $user->maiden_last_name) }}"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                @error('maiden_last_name')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="maiden_first_name" class="block text-sm font-medium text-gray-700 mb-2">Maiden First Name</label>
                                <input type="text" id="maiden_first_name" name="maiden_first_name" value="{{ old('maiden_first_name', $user->maiden_first_name) }}"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                @error('maiden_first_name')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="maiden_middle_name" class="block text-sm font-medium text-gray-700 mb-2">Maiden Middle Name</label>
                                <input type="text" id="maiden_middle_name" name="maiden_middle_name" value="{{ old('maiden_middle_name', $user->maiden_middle_name) }}"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                @error('maiden_middle_name')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                        
                        <!-- Marriage Certificate (inside maiden name section, only for married) -->
                        <div id="marriage-certificate-section" class="mt-4 pt-4 border-t border-rose-200" style="{{ $user->civil_status === 'Married' ? '' : 'display: none;' }}">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Marriage Certificate</label>
                            @if($user->marriage_contract)
                                <div class="flex items-center justify-between bg-white p-3 rounded-lg border border-rose-200">
                                    <div class="flex items-center">
                                        <div class="w-10 h-10 bg-pink-100 rounded-lg flex items-center justify-center mr-3">
                                            <i class="fas fa-file-pdf text-pink-600"></i>
                                        </div>
                                        <div>
                                            <p class="text-sm font-medium text-gray-900">Marriage Certificate</p>
                                            <p class="text-xs text-green-600"><i class="fas fa-check-circle mr-1"></i>Uploaded by student</p>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <button type="button" onclick="viewMarriageCertificate()" class="px-3 py-1.5 bg-blue-600 text-white text-xs font-medium rounded hover:bg-blue-700 transition-colors">
                                            <i class="fas fa-eye mr-1"></i>View
                                        </button>
                                        <button type="button" onclick="confirmRemoveMarriageCertificate()" class="px-3 py-1.5 bg-red-600 text-white text-xs font-medium rounded hover:bg-red-700 transition-colors">
                                            <i class="fas fa-trash mr-1"></i>Remove
                                        </button>
                                    </div>
                                </div>
                            @else
                                <div class="flex items-center bg-white p-3 rounded-lg border border-gray-200">
                                    <div class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center mr-3">
                                        <i class="fas fa-file-pdf text-gray-400"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-gray-900">Marriage Certificate</p>
                                        <p class="text-xs text-yellow-600"><i class="fas fa-exclamation-circle mr-1"></i>Not yet uploaded by student</p>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="mt-8 flex justify-end space-x-4">
                    <a href="{{ route('admin.users.index') }}" class="bg-gray-600 text-white px-6 py-2 rounded-lg hover:bg-gray-700 transition-colors">
                        Cancel
                    </a>
                    <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                        <i class="fas fa-save mr-2"></i>Update Student
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Remove Marriage Certificate Confirmation Modal -->
    @if($user->marriage_contract)
    <div id="removeConfirmModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-lg shadow-xl max-w-md w-full overflow-hidden">
            <div class="p-6">
                <div class="flex items-center justify-center w-12 h-12 mx-auto bg-red-100 rounded-full mb-4">
                    <i class="fas fa-exclamation-triangle text-red-600 text-xl"></i>
                </div>
                <h3 class="text-lg font-semibold text-gray-900 text-center mb-2">Remove Marriage Certificate?</h3>
                <p class="text-sm text-gray-600 text-center mb-4">
                    This will permanently delete the marriage certificate and set the student's civil status to "Single". This action cannot be undone.
                </p>
                <div class="flex justify-center gap-3">
                    <button type="button" onclick="closeRemoveConfirmModal()" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors">
                        Cancel
                    </button>
                    <form method="POST" action="{{ route('admin.users.remove-marriage-certificate', $user) }}" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors">
                            <i class="fas fa-trash mr-1"></i>Remove & Reset Status
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Marriage Certificate Modal -->
    @if($user->marriage_contract)
    <div id="certificateModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-lg shadow-xl max-w-4xl w-full max-h-[90vh] overflow-hidden">
            <div class="p-4 border-b flex justify-between items-center">
                <h3 class="text-lg font-semibold text-gray-900">
                    <i class="fas fa-file-contract text-pink-600 mr-2"></i>Marriage Certificate
                </h3>
                <button onclick="closeCertificateModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            <div class="p-4 overflow-auto" style="max-height: calc(90vh - 120px);">
                @php
                    $extension = pathinfo($user->marriage_contract, PATHINFO_EXTENSION);
                @endphp
                @if(in_array(strtolower($extension), ['jpg', 'jpeg', 'png', 'gif']))
                    <img src="{{ asset('storage/' . $user->marriage_contract) }}" alt="Marriage Certificate" class="max-w-full mx-auto">
                @else
                    <iframe src="{{ asset('storage/' . $user->marriage_contract) }}" class="w-full" style="height: 70vh;"></iframe>
                @endif
            </div>
            <div class="p-4 border-t flex justify-end">
                <button onclick="closeCertificateModal()" class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition-colors">
                    Close
                </button>
            </div>
        </div>
    </div>
    @endif

    <script>
        // Civil Status change handler - show/hide maiden name and marriage certificate sections
        function handleCivilStatusChange() {
            const civilStatus = document.getElementById('civil_status').value;
            const maidenNameSection = document.getElementById('maiden-name-section');
            const marriageCertificateSection = document.getElementById('marriage-certificate-section');

            // Hide maiden name section first
            maidenNameSection.style.display = 'none';
            if (marriageCertificateSection) {
                marriageCertificateSection.style.display = 'none';
            }

            // Show maiden name section if married, widowed, or divorced
            if (civilStatus === 'Married' || civilStatus === 'Widowed' || civilStatus === 'Divorced') {
                maidenNameSection.style.display = 'block';
            }

            // Show marriage certificate section only if married (inside maiden name section)
            if (civilStatus === 'Married' && marriageCertificateSection) {
                marriageCertificateSection.style.display = 'block';
            }
        }

        // Add event listener to civil status dropdown
        document.getElementById('civil_status').addEventListener('change', handleCivilStatusChange);

        // View marriage certificate modal
        function viewMarriageCertificate() {
            document.getElementById('certificateModal').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function closeCertificateModal() {
            document.getElementById('certificateModal').classList.add('hidden');
            document.body.style.overflow = '';
        }

        // Close modal on escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeCertificateModal();
            }
        });

        // Close modal on backdrop click
        document.getElementById('certificateModal')?.addEventListener('click', function(e) {
            if (e.target === this) {
                closeCertificateModal();
            }
        });

        // Remove marriage certificate confirmation modal
        function confirmRemoveMarriageCertificate() {
            document.getElementById('removeConfirmModal').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function closeRemoveConfirmModal() {
            document.getElementById('removeConfirmModal').classList.add('hidden');
            document.body.style.overflow = '';
        }

        // Close remove confirm modal on backdrop click
        document.getElementById('removeConfirmModal')?.addEventListener('click', function(e) {
            if (e.target === this) {
                closeRemoveConfirmModal();
            }
        });
    </script>
</body>
</html>
