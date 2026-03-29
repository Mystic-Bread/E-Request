@extends('layouts.admin')

@section('title', 'Create New Document')

@section('content')
<div class="container mx-auto p-6">
    <h2 class="text-3xl font-bold text-gray-800 mb-6">Create New Document</h2>

    @if ($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
            <strong class="font-bold">Whoops!</strong>
            <span class="block sm:inline">There were some problems with your input.</span>
            <ul class="mt-3 list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.documents.store') }}" method="POST" enctype="multipart/form-data" class="bg-white shadow-md rounded-lg p-6">
        @csrf
        
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Left Column -->
            <div class="space-y-6">
                <div>
                    <label for="key" class="block text-gray-700 text-sm font-bold mb-2">Document Key:</label>
                    <input type="text" name="key" id="key" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" value="{{ old('key') }}" required>
                    <p class="text-xs text-gray-500 mt-1">Unique identifier for this document (e.g., diploma_replacement)</p>
                </div>

                <div>
                    <label for="name" class="block text-gray-700 text-sm font-bold mb-2">Document Name:</label>
                    <input type="text" name="name" id="name" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" value="{{ old('name') }}" required>
                </div>

                <div>
                    <label for="description" class="block text-gray-700 text-sm font-bold mb-2">Description:</label>
                    <textarea name="description" id="description" rows="3" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>{{ old('description') }}</textarea>
                </div>

                <div class="grid grid-cols-3 gap-4">
                    <div>
                        <label for="price" class="block text-gray-700 text-sm font-bold mb-2">Base Price (₱):</label>
                        <input type="number" name="price" id="price" step="0.01" min="0" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" value="{{ old('price') }}" required>
                    </div>
                    <div>
                        <label for="price_per_page" class="block text-gray-700 text-sm font-bold mb-2">Price Per Page (₱):</label>
                        <input type="number" name="price_per_page" id="price_per_page" step="0.01" min="0" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" value="{{ old('price_per_page') }}" placeholder="e.g., 5.00">
                        <p class="text-xs text-gray-500 mt-1">Leave empty if not applicable</p>
                    </div>
                    <div>
                        <label for="processing_time" class="block text-gray-700 text-sm font-bold mb-2">Processing Time:</label>
                        <input type="text" name="processing_time" id="processing_time" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" value="{{ old('processing_time') }}" required>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2">Choose Icon:</label>
                        <div class="border rounded-lg p-3 bg-gray-50 max-h-48 overflow-y-auto">
                            <div class="grid grid-cols-6 gap-2" id="icon-grid">
                                <!-- Icons will be populated by JavaScript -->
                            </div>
                        </div>
                        <input type="hidden" name="icon" id="icon" value="{{ old('icon', 'fas fa-folder') }}" required>
                        <p class="text-xs text-gray-500 mt-1">Click an icon to select it</p>
                    </div>
                    <div>
                        <label for="color" class="block text-gray-700 text-sm font-bold mb-2">Choose Color:</label>
                        <div class="grid grid-cols-5 gap-2">
                            <button type="button" class="color-option w-12 h-12 bg-yellow-400 rounded-lg border-2 border-transparent hover:border-gray-400 transition-all" data-color="bg-yellow-400" title="Yellow"></button>
                            <button type="button" class="color-option w-12 h-12 bg-blue-400 rounded-lg border-2 border-transparent hover:border-gray-400 transition-all" data-color="bg-blue-400" title="Blue"></button>
                            <button type="button" class="color-option w-12 h-12 bg-green-400 rounded-lg border-2 border-transparent hover:border-gray-400 transition-all" data-color="bg-green-400" title="Green"></button>
                            <button type="button" class="color-option w-12 h-12 bg-red-400 rounded-lg border-2 border-transparent hover:border-gray-400 transition-all" data-color="bg-red-400" title="Red"></button>
                            <button type="button" class="color-option w-12 h-12 bg-purple-400 rounded-lg border-2 border-transparent hover:border-gray-400 transition-all" data-color="bg-purple-400" title="Purple"></button>
                            <button type="button" class="color-option w-12 h-12 bg-pink-400 rounded-lg border-2 border-transparent hover:border-gray-400 transition-all" data-color="bg-pink-400" title="Pink"></button>
                            <button type="button" class="color-option w-12 h-12 bg-indigo-400 rounded-lg border-2 border-transparent hover:border-gray-400 transition-all" data-color="bg-indigo-400" title="Indigo"></button>
                            <button type="button" class="color-option w-12 h-12 bg-teal-400 rounded-lg border-2 border-transparent hover:border-gray-400 transition-all" data-color="bg-teal-400" title="Teal"></button>
                            <button type="button" class="color-option w-12 h-12 bg-orange-400 rounded-lg border-2 border-transparent hover:border-gray-400 transition-all" data-color="bg-orange-400" title="Orange"></button>
                            <button type="button" class="color-option w-12 h-12 bg-gray-400 rounded-lg border-2 border-transparent hover:border-gray-400 transition-all" data-color="bg-gray-400" title="Gray"></button>
                        </div>
                        <input type="hidden" name="color" id="color" value="{{ old('color', 'bg-yellow-400') }}" required>
                        <p class="text-xs text-gray-500 mt-1">Click a color to select it</p>
                    </div>
                </div>

                <div>
                    <label for="document_type" class="block text-gray-700 text-sm font-bold mb-2">Document Type:</label>
                    <select name="document_type" id="document_type" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                        <option value="student" {{ old('document_type', 'student') == 'student' ? 'selected' : '' }}>
                            Student Document (Available to all students)
                        </option>
                        <option value="department" {{ old('document_type') == 'department' ? 'selected' : '' }}>
                            Department Document (Available to all department accounts)
                        </option>
                    </select>
                    <p class="text-xs text-gray-500 mt-1">Choose whether this document is for students or department accounts</p>
                </div>

                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">Clearance Requirement:</label>
                    <div class="flex items-center space-x-4">
                        <label class="flex items-center">
                            <input type="radio" name="requires_clearance" value="1" {{ old('requires_clearance', '1') == '1' ? 'checked' : '' }} class="mr-2">
                            <span class="text-sm text-gray-700">Requires Clearance</span>
                        </label>
                        <label class="flex items-center">
                            <input type="radio" name="requires_clearance" value="0" {{ old('requires_clearance') == '0' ? 'checked' : '' }} class="mr-2">
                            <span class="text-sm text-gray-700">No Clearance Required</span>
                        </label>
                    </div>
                    <p class="text-xs text-gray-500 mt-1">Documents requiring clearance will need students to upload clearance forms</p>
                </div>

                <div>
                    <label for="sort_order" class="block text-gray-700 text-sm font-bold mb-2">Sort Order:</label>
                    <input type="number" name="sort_order" id="sort_order" min="0" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" value="{{ old('sort_order', 0) }}">
                    <p class="text-xs text-gray-500 mt-1">Lower numbers appear first</p>
                </div>
            </div>

            <!-- Right Column -->
            <div class="space-y-6">
                <div>
                    <label for="requirements" class="block text-gray-700 text-sm font-bold mb-2">Requirements:</label>
                    <div id="requirements-container">
                        @if(old('requirements'))
                            @foreach(old('requirements') as $index => $requirement)
                                <div class="requirement-item flex items-center mb-2">
                                    <input type="text" name="requirements[]" value="{{ $requirement }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" placeholder="Enter requirement">
                                    <button type="button" class="remove-requirement ml-2 text-red-600 hover:text-red-800">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            @endforeach
                        @else
                            <div class="requirement-item flex items-center mb-2">
                                <input type="text" name="requirements[]" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" placeholder="Enter requirement">
                                <button type="button" class="remove-requirement ml-2 text-red-600 hover:text-red-800">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        @endif
                    </div>
                    <button type="button" id="add-requirement" class="mt-2 bg-gray-200 text-gray-700 px-3 py-1 rounded text-sm hover:bg-gray-300">
                        <i class="fas fa-plus mr-1"></i> Add Requirement
                    </button>
                </div>

                <div>
                    <label for="file" class="block text-gray-700 text-sm font-bold mb-2">Document File (Optional):</label>
                    <input type="file" name="file" id="file" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                    <p class="text-xs text-gray-500 mt-1">PDF, DOC, DOCX, JPG, JPEG, PNG - Max 10MB</p>
                </div>

                <!-- Preview -->
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">Preview:</label>
                    <div class="border-2 border-dashed border-gray-300 rounded-lg p-4 text-center">
                        <div class="w-16 h-16 mx-auto mb-3 bg-yellow-400 rounded-lg flex items-center justify-center" id="preview-icon">
                            <i class="fas fa-folder text-2xl text-white"></i>
                        </div>
                        <div class="text-sm font-medium text-gray-700" id="preview-name">Document Name</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="flex items-center justify-between mt-8">
            <button type="submit" class="bg-green-600 text-white px-6 py-3 rounded-lg shadow hover:bg-green-700 transition-colors">
                <i class="fas fa-save mr-2"></i> Create Document
            </button>
            <a href="{{ route('admin.documents.index') }}" class="inline-block align-baseline font-bold text-sm text-gray-600 hover:text-gray-800">
                Cancel
            </a>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Icon picker data
    const icons = [
        { class: 'fas fa-folder', name: 'Folder' },
        { class: 'fas fa-graduation-cap', name: 'Graduation' },
        { class: 'fas fa-file-alt', name: 'Document' },
        { class: 'fas fa-file-pdf', name: 'PDF' },
        { class: 'fas fa-file-word', name: 'Word' },
        { class: 'fas fa-file-image', name: 'Image' },
        { class: 'fas fa-certificate', name: 'Certificate' },
        { class: 'fas fa-medal', name: 'Medal' },
        { class: 'fas fa-trophy', name: 'Trophy' },
        { class: 'fas fa-award', name: 'Award' },
        { class: 'fas fa-star', name: 'Star' },
        { class: 'fas fa-heart', name: 'Heart' },
        { class: 'fas fa-book', name: 'Book' },
        { class: 'fas fa-clipboard-check', name: 'Checklist' },
        { class: 'fas fa-file-signature', name: 'Signature' },
        { class: 'fas fa-edit', name: 'Edit' },
        { class: 'fas fa-clock', name: 'Clock' },
        { class: 'fas fa-file-invoice', name: 'Invoice' },
        { class: 'fas fa-stamp', name: 'Stamp' },
        { class: 'fas fa-passport', name: 'Passport' },
        { class: 'fas fa-shield-alt', name: 'Shield' },
        { class: 'fas fa-university', name: 'University' },
        { class: 'fas fa-briefcase', name: 'Briefcase' },
        { class: 'fas fa-school', name: 'School' },
        { class: 'fas fa-fire', name: 'Fire' },
        { class: 'fas fa-chart-line', name: 'Chart' },
        { class: 'fas fa-handshake', name: 'Handshake' },
        { class: 'fas fa-user-check', name: 'User Check' },
        { class: 'fas fa-list', name: 'List' },
        { class: 'fas fa-comments', name: 'Comments' },
        { class: 'fas fa-language', name: 'Language' },
        { class: 'fas fa-envelope', name: 'Envelope' },
        { class: 'fas fa-calculator', name: 'Calculator' },
        { class: 'fas fa-download', name: 'Download' },
        { class: 'fas fa-upload', name: 'Upload' },
        { class: 'fas fa-search', name: 'Search' },
        { class: 'fas fa-plus', name: 'Plus' },
        { class: 'fas fa-minus', name: 'Minus' },
        { class: 'fas fa-check', name: 'Check' },
        { class: 'fas fa-times', name: 'Times' },
        { class: 'fas fa-info-circle', name: 'Info' },
        { class: 'fas fa-question-circle', name: 'Question' },
        { class: 'fas fa-exclamation-circle', name: 'Exclamation' },
        { class: 'fas fa-lock', name: 'Lock' },
        { class: 'fas fa-unlock', name: 'Unlock' },
        { class: 'fas fa-key', name: 'Key' },
        { class: 'fas fa-cog', name: 'Settings' },
        { class: 'fas fa-wrench', name: 'Wrench' },
        { class: 'fas fa-tools', name: 'Tools' }
    ];

    // Populate icon grid
    const iconGrid = document.getElementById('icon-grid');
    icons.forEach(icon => {
        const iconButton = document.createElement('button');
        iconButton.type = 'button';
        iconButton.className = 'icon-option w-10 h-10 bg-white border border-gray-300 rounded-lg flex items-center justify-center hover:border-blue-500 hover:bg-blue-50 transition-all';
        iconButton.innerHTML = `<i class="${icon.class} text-gray-600"></i>`;
        iconButton.title = icon.name;
        iconButton.dataset.iconClass = icon.class;
        iconGrid.appendChild(iconButton);
    });

    // Requirements management
    const container = document.getElementById('requirements-container');
    const addBtn = document.getElementById('add-requirement');
    
    addBtn.addEventListener('click', function() {
        const div = document.createElement('div');
        div.className = 'requirement-item flex items-center mb-2';
        div.innerHTML = `
            <input type="text" name="requirements[]" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" placeholder="Enter requirement">
            <button type="button" class="remove-requirement ml-2 text-red-600 hover:text-red-800">
                <i class="fas fa-trash"></i>
            </button>
        `;
        container.appendChild(div);
    });
    
    container.addEventListener('click', function(e) {
        if (e.target.closest('.remove-requirement')) {
            e.target.closest('.requirement-item').remove();
        }
    });
    
    // Icon selection
    iconGrid.addEventListener('click', function(e) {
        if (e.target.closest('.icon-option')) {
            // Remove previous selection
            iconGrid.querySelectorAll('.icon-option').forEach(btn => {
                btn.classList.remove('border-blue-500', 'bg-blue-100');
                btn.classList.add('border-gray-300', 'bg-white');
            });
            
            // Add selection to clicked button
            const selectedBtn = e.target.closest('.icon-option');
            selectedBtn.classList.remove('border-gray-300', 'bg-white');
            selectedBtn.classList.add('border-blue-500', 'bg-blue-100');
            
            // Update hidden input
            document.getElementById('icon').value = selectedBtn.dataset.iconClass;
            updatePreview();
        }
    });
    
    // Color selection
    const colorOptions = document.querySelectorAll('.color-option');
    colorOptions.forEach(btn => {
        btn.addEventListener('click', function() {
            // Remove previous selection
            colorOptions.forEach(opt => {
                opt.classList.remove('border-gray-600', 'ring-2', 'ring-gray-400');
                opt.classList.add('border-transparent');
            });
            
            // Add selection to clicked button
            this.classList.remove('border-transparent');
            this.classList.add('border-gray-600', 'ring-2', 'ring-gray-400');
            
            // Update hidden input
            document.getElementById('color').value = this.dataset.color;
            updatePreview();
        });
    });
    
    // Preview updates
    const nameInput = document.getElementById('name');
    const iconInput = document.getElementById('icon');
    const colorInput = document.getElementById('color');
    const previewIcon = document.getElementById('preview-icon');
    const previewName = document.getElementById('preview-name');
    
    function updatePreview() {
        previewName.textContent = nameInput.value || 'Document Name';
        previewIcon.className = `w-16 h-16 mx-auto mb-3 ${colorInput.value} rounded-lg flex items-center justify-center`;
        previewIcon.innerHTML = `<i class="${iconInput.value} text-2xl text-white"></i>`;
    }
    
    nameInput.addEventListener('input', updatePreview);
    
    // Set initial selections
    const initialIcon = document.getElementById('icon').value;
    const initialColor = document.getElementById('color').value;
    
    // Select initial icon
    const initialIconBtn = iconGrid.querySelector(`[data-icon-class="${initialIcon}"]`);
    if (initialIconBtn) {
        initialIconBtn.classList.remove('border-gray-300', 'bg-white');
        initialIconBtn.classList.add('border-blue-500', 'bg-blue-100');
    }
    
    // Select initial color
    const initialColorBtn = document.querySelector(`[data-color="${initialColor}"]`);
    if (initialColorBtn) {
        initialColorBtn.classList.remove('border-transparent');
        initialColorBtn.classList.add('border-gray-600', 'ring-2', 'ring-gray-400');
    }
    
    // Initial preview
    updatePreview();
});
</script>
@endsection
