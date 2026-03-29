<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Test Request Modal</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-4xl mx-auto">
        <h1 class="text-2xl font-bold mb-6">Test Request Modal</h1>
        
        <!-- Test Request Row -->
        <div class="bg-white rounded-lg shadow-lg">
            <div class="bg-gray-800 text-white px-6 py-4 rounded-t-lg">
                <div class="grid grid-cols-12 gap-4 text-sm font-medium">
                    <div class="col-span-2">REQUEST #</div>
                    <div class="col-span-3">DOCUMENTS</div>
                    <div class="col-span-2">PURPOSE</div>
                    <div class="col-span-2">STATUS</div>
                    <div class="col-span-2">DATE</div>
                    <div class="col-span-1">ACTIONS</div>
                </div>
            </div>
            
            <div class="divide-y divide-gray-200">
                <div class="grid grid-cols-12 gap-4 px-6 py-4 bg-white hover:bg-blue-50 transition-colors cursor-pointer request-row" 
                     data-request='{"id": 1, "request_number": "TEST-REQ-001", "documents": "Test Document", "purpose": "Test Purpose", "status": "approved", "date": "Oct 16, 2025 17:15"}'>
                    
                    <!-- REQUEST # Column -->
                    <div class="col-span-2">
                        <span class="text-sm font-medium text-gray-900">TEST-REQ-001</span>
                    </div>
                    
                    <!-- DOCUMENTS Column -->
                    <div class="col-span-3">
                        <span class="text-sm text-gray-600">Test Document</span>
                    </div>
                    
                    <!-- PURPOSE Column -->
                    <div class="col-span-2">
                        <span class="text-sm text-gray-600">Test Purpose</span>
                    </div>
                    
                    <!-- STATUS Column -->
                    <div class="col-span-2">
                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-600">
                            <i class="fas fa-check-circle mr-1"></i>
                            Approved
                        </span>
                    </div>
                    
                    <!-- DATE Column -->
                    <div class="col-span-2">
                        <span class="text-sm text-gray-500">Oct 16, 2025 17:15</span>
                    </div>
                    
                    <!-- ACTIONS Column -->
                    <div class="col-span-1">
                        <button onclick="viewRequestDetails(1)" class="text-blue-600 hover:text-blue-900 p-1 rounded-lg hover:bg-blue-50 transition-colors" title="View Details">
                            <i class="fas fa-eye text-lg"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Request Details Modal -->
    <div id="requestDetailsModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-lg shadow-xl max-w-md w-full mx-4">
            <!-- Modal Header -->
            <div class="flex items-center justify-between p-6 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Request Details</h3>
                <button id="closeRequestModal" class="text-gray-400 hover:text-gray-600 transition-colors">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            
            <!-- Modal Content -->
            <div class="p-6">
                <!-- Request Icon and Title -->
                <div class="flex items-start mb-4">
                    <div id="requestModalIcon" class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mr-4 flex-shrink-0">
                        <i id="requestModalIconClass" class="fas fa-file-alt text-blue-500 text-xl"></i>
                    </div>
                    <div class="flex-1">
                        <h4 id="requestModalTitle" class="text-lg font-semibold text-gray-900 mb-1">Request Title</h4>
                        <p id="requestModalDate" class="text-sm text-gray-500">Date and time</p>
                    </div>
                </div>
                
                <!-- Request Details -->
                <div class="bg-gray-50 rounded-lg p-4 mb-4">
                    <h5 class="font-medium text-gray-900 mb-2">Request Information</h5>
                    <div id="requestModalContent" class="text-gray-700 leading-relaxed">
                        <!-- Content will be populated by JavaScript -->
                    </div>
                </div>
                
                <!-- Status -->
                <div class="flex items-center justify-between">
                    <div>
                        <span class="text-sm text-gray-500">Status: </span>
                        <span id="requestModalStatus" class="text-sm font-medium text-gray-900">Pending</span>
                    </div>
                </div>
            </div>
            
            <!-- Modal Footer -->
            <div class="flex justify-end p-6 border-t border-gray-200">
                <button id="closeRequestModalBtn" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                    Close
                </button>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            console.log('DOM loaded, initializing test page...');
            
            const modal = document.getElementById('requestDetailsModal');
            const closeModal = document.getElementById('closeRequestModal');
            const closeModalBtn = document.getElementById('closeRequestModalBtn');
            const requestRows = document.querySelectorAll('.request-row');
            
            console.log('Found elements:', {
                modal: modal,
                closeModal: closeModal,
                closeModalBtn: closeModalBtn,
                requestRows: requestRows.length
            });
            
            // Request row click handlers
            requestRows.forEach(row => {
                row.addEventListener('click', function(e) {
                    console.log('Row clicked!', e.target);
                    
                    // Don't trigger if clicking on the action button
                    if (e.target.closest('button')) {
                        console.log('Clicked on button, ignoring row click');
                        return;
                    }
                    
                    try {
                        const requestData = JSON.parse(this.dataset.request);
                        console.log('Request data:', requestData);
                        showRequestModal(requestData);
                    } catch (error) {
                        console.error('Error parsing request data:', error);
                    }
                });
            });
            
            // Modal close handlers
            if (closeModal) closeModal.addEventListener('click', hideModal);
            if (closeModalBtn) closeModalBtn.addEventListener('click', hideModal);
            
            // Close modal when clicking outside
            modal.addEventListener('click', function(e) {
                if (e.target === modal) {
                    hideModal();
                }
            });
            
            // Close modal with Escape key
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
                    hideModal();
                }
            });

            function showRequestModal(data) {
                console.log('showRequestModal called with data:', data);
                
                // Update modal content
                document.getElementById('requestModalTitle').textContent = `Request ${data.request_number}`;
                document.getElementById('requestModalDate').textContent = data.date;
                document.getElementById('requestModalStatus').textContent = data.status;
                
                // Update icon based on status
                const iconElement = document.getElementById('requestModalIconClass');
                const iconContainer = document.getElementById('requestModalIcon');
                
                // Reset icon classes
                iconElement.className = 'fas fa-file-alt text-xl';
                iconContainer.className = 'w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mr-4 flex-shrink-0';
                
                // Set appropriate icon and color based on status
                switch(data.status) {
                    case 'approved':
                        iconElement.className = 'fas fa-check-circle text-green-500 text-xl';
                        iconContainer.className = 'w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mr-4 flex-shrink-0';
                        break;
                    case 'rejected':
                        iconElement.className = 'fas fa-times-circle text-red-500 text-xl';
                        iconContainer.className = 'w-12 h-12 bg-red-100 rounded-full flex items-center justify-center mr-4 flex-shrink-0';
                        break;
                    case 'cleared':
                        iconElement.className = 'fas fa-check-double text-blue-600 text-xl';
                        iconContainer.className = 'w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mr-4 flex-shrink-0';
                        break;
                    case 'pending':
                        iconElement.className = 'fas fa-clock text-yellow-500 text-xl';
                        iconContainer.className = 'w-12 h-12 bg-yellow-100 rounded-full flex items-center justify-center mr-4 flex-shrink-0';
                        break;
                    default:
                        iconElement.className = 'fas fa-file-alt text-blue-500 text-xl';
                        iconContainer.className = 'w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mr-4 flex-shrink-0';
                }
                
                // Update request details
                document.getElementById('requestModalContent').innerHTML = `
                    <div class="space-y-2">
                        <p><strong>Documents:</strong> ${data.documents}</p>
                        <p><strong>Purpose:</strong> ${data.purpose}</p>
                        <p><strong>Request Number:</strong> ${data.request_number}</p>
                    </div>
                `;
                
                // Show modal
                console.log('About to show modal, current classes:', modal.classList.toString());
                modal.classList.remove('hidden');
                document.body.style.overflow = 'hidden';
                console.log('Modal shown, new classes:', modal.classList.toString());
            }

            function hideModal() {
                modal.classList.add('hidden');
                document.body.style.overflow = 'auto';
            }

            // Test function for the button
            window.viewRequestDetails = function(requestId) {
                console.log('Button clicked for request ID:', requestId);
                const testData = {
                    id: requestId,
                    request_number: 'TEST-REQ-001',
                    documents: 'Test Document',
                    purpose: 'Test Purpose',
                    status: 'approved',
                    date: 'Oct 16, 2025 17:15'
                };
                showRequestModal(testData);
            };
        });
    </script>
</body>
</html>
