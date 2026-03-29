@extends('layouts.admin')

@section('title', 'Messages')

@section('content')
    <div class="px-6 py-6">
        @if(session('success'))
            <div class="mb-4 p-3 rounded bg-green-100 text-green-800 border border-green-200">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="mb-4 p-3 rounded bg-red-100 text-red-800 border border-red-200">
                <ul class="list-disc list-inside text-sm">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Broadcast at top -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
            <h2 class="text-lg font-semibold text-gray-800 mb-4">Broadcast to All Students</h2>
            <form method="POST" action="{{ route('admin.notifications.broadcast') }}" class="grid grid-cols-1 md:grid-cols-3 gap-4 items-start">
                @csrf
                <input type="text" name="title" required maxlength="255" class="md:col-span-1 w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Enter title">
                <textarea name="message" rows="2" required maxlength="2000" class="md:col-span-2 w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Type your message..."></textarea>
                <div class="md:col-span-3">
                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                        <i class="fas fa-bullhorn mr-2"></i>Send Broadcast
                    </button>
                </div>
            </form>
        </div>

        <!-- Listings UI -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
                <h3 class="text-base font-semibold text-gray-800">Students</h3>
                <div class="text-sm text-gray-600">Total: {{ $users->total() }}</div>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-sm font-medium text-gray-500 uppercase tracking-wider">Student</th>
                            <th class="px-6 py-4 text-left text-sm font-medium text-gray-500 uppercase tracking-wider">Contact</th>
                            <th class="px-6 py-4 text-left text-sm font-medium text-gray-500 uppercase tracking-wider">Credentials</th>
                            <th class="px-6 py-4 text-left text-sm font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-4 text-left text-sm font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($users as $u)
                            @php
                                $uploadedFiles = $u->uploaded_credentials ? json_decode($u->uploaded_credentials, true) : [];
                                $requiredTypes = ['2x2-id', 'birth-certificate', 'good-moral', 'form-138'];
                                $hasCredentials = !empty($uploadedFiles) && count(array_intersect_key($uploadedFiles, array_flip($requiredTypes))) === 4;
                            @endphp
                            <tr class="hover:bg-blue-50 transition-colors duration-200 cursor-pointer" onclick="openMessageModal({ id: {{ $u->id }}, name: @js($u->name), email: @js($u->email) })">
                                <td class="px-6 py-5 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="w-12 h-12 bg-gray-300 rounded-full flex items-center justify-center mr-4 overflow-hidden">
                                            @if($u->profile_picture)
                                                <img src="{{ asset('storage/' . $u->profile_picture) }}" alt="Profile Picture" class="w-full h-full object-cover">
                                            @else
                                                <i class="fas fa-user text-gray-600 text-lg"></i>
                                            @endif
                                        </div>
                                        <div>
                                            <div class="text-base font-medium text-gray-900">{{ $u->name }}</div>
                                            <div class="text-base text-gray-500">{{ $u->student_number ?? 'No student number' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-5 whitespace-nowrap">
                                    <div class="text-base text-gray-900">{{ $u->email }}</div>
                                    <div class="text-base text-gray-500">{{ $u->phone ?? 'No contact number' }}</div>
                                </td>
                                <td class="px-6 py-5 whitespace-nowrap">
                                    @if($hasCredentials)
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                                            <i class="fas fa-check-circle mr-2"></i>
                                            Complete
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-yellow-100 text-yellow-800">
                                            <i class="fas fa-exclamation-triangle mr-2"></i>
                                            Incomplete
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-5 whitespace-nowrap">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                                        <i class="fas fa-circle mr-2"></i>
                                        Active
                                    </span>
                                </td>
                                <td class="px-6 py-5 whitespace-nowrap text-base font-medium">
                                    <div class="flex space-x-3" onclick="event.stopPropagation()">
                                        <button type="button" class="text-green-600 hover:text-green-900 text-lg" onclick="openMessageModal({ id: {{ $u->id }}, name: @js($u->name), email: @js($u->email) })">
                                            <i class="fas fa-paper-plane"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($users->hasPages())
                <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
                    <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                        <div class="text-sm text-gray-700">
                            Showing 
                            <span class="font-semibold">{{ $users->firstItem() }}</span>
                            to 
                            <span class="font-semibold">{{ $users->lastItem() }}</span>
                            of 
                            <span class="font-semibold">{{ $users->total() }}</span>
                            results
                        </div>
                        <div class="flex items-center space-x-1">
                            <!-- Previous Button -->
                            @if($users->onFirstPage())
                                <span class="px-3 py-2 text-sm font-medium text-gray-400 bg-white border border-gray-300 rounded-lg cursor-not-allowed">
                                    <i class="fas fa-chevron-left"></i>
                                </span>
                            @else
                                <a href="{{ $users->previousPageUrl() }}" class="px-3 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
                                    <i class="fas fa-chevron-left"></i>
                                </a>
                            @endif

                            <!-- Page Numbers -->
                            @php
                                $currentPage = $users->currentPage();
                                $lastPage = $users->lastPage();
                                $startPage = max(1, $currentPage - 2);
                                $endPage = min($lastPage, $currentPage + 2);
                                
                                // Always show first page
                                if ($startPage > 1) {
                                    $endPage = min($lastPage, $startPage + 4);
                                }
                                
                                // Always show last page
                                if ($endPage < $lastPage) {
                                    $startPage = max(1, $endPage - 4);
                                }
                            @endphp

                            @if($startPage > 1)
                                <a href="{{ $users->url(1) }}" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
                                    1
                                </a>
                                @if($startPage > 2)
                                    <span class="px-2 py-2 text-sm text-gray-500">...</span>
                                @endif
                            @endif

                            @for($page = $startPage; $page <= $endPage; $page++)
                                @if($page == $currentPage)
                                    <span class="px-4 py-2 text-sm font-semibold text-white bg-blue-600 border border-blue-600 rounded-lg">
                                        {{ $page }}
                                    </span>
                                @else
                                    <a href="{{ $users->url($page) }}" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
                                        {{ $page }}
                                    </a>
                                @endif
                            @endfor

                            @if($endPage < $lastPage)
                                @if($endPage < $lastPage - 1)
                                    <span class="px-2 py-2 text-sm text-gray-500">...</span>
                                @endif
                                <a href="{{ $users->url($lastPage) }}" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
                                    {{ $lastPage }}
                                </a>
                            @endif

                            <!-- Next Button -->
                            @if($users->hasMorePages())
                                <a href="{{ $users->nextPageUrl() }}" class="px-3 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
                                    <i class="fas fa-chevron-right"></i>
                                </a>
                            @else
                                <span class="px-3 py-2 text-sm font-medium text-gray-400 bg-white border border-gray-300 rounded-lg cursor-not-allowed">
                                    <i class="fas fa-chevron-right"></i>
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <!-- Direct Message Modal -->
        <div id="directMessageModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden">
            <div class="flex items-center justify-center min-h-screen p-4">
                <div class="bg-white rounded-lg shadow-xl max-w-2xl w-full">
                    <div class="flex items-center justify-between p-6 border-b border-gray-200">
                        <h3 id="dmTitle" class="text-lg font-semibold text-gray-800">Direct Message</h3>
                        <button onclick="closeMessageModal()" class="text-gray-400 hover:text-gray-600 transition-colors">
                            <i class="fas fa-times text-xl"></i>
                        </button>
                    </div>
                    <form id="directMessageForm" method="POST" action="{{ route('admin.notifications.send-direct') }}" class="p-6 space-y-4">
                        @csrf
                        <input type="hidden" name="user_id" id="dmUserId" required>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Title</label>
                            <input type="text" name="title" required maxlength="255" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Enter title">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Message</label>
                            <textarea name="message" rows="5" required maxlength="2000" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Type your message..."></textarea>
                        </div>
                        <div class="flex items-center justify-end gap-3">
                            <button type="button" onclick="closeMessageModal()" class="bg-gray-300 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-400 transition-colors">Cancel</button>
                            <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition-colors">
                                <i class="fas fa-paper-plane mr-2"></i>Send Direct Message
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function openMessageModal(user) {
            document.getElementById('dmUserId').value = user.id;
            const title = `Direct Message to ${user.name} (${user.email})`;
            document.getElementById('dmTitle').textContent = title;
            document.getElementById('directMessageModal').classList.remove('hidden');
        }
        function closeMessageModal() {
            document.getElementById('directMessageModal').classList.add('hidden');
        }
        // Close when clicking backdrop
        document.getElementById('directMessageModal').addEventListener('click', function(e) {
            if (e.target === this) closeMessageModal();
        });
    </script>
@endsection


