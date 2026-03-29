<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Models\ClearanceFile;
use App\Models\StudentClearanceUpload;
use App\Models\DocumentRequest;
use Illuminate\Support\Facades\Storage;
use App\Models\Document;
use App\Services\NotificationService;

class DocumentRequestController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Check if user has uploaded minimum required credentials (2x2 ID and Birth Certificate)
        // Good Moral and Form 138/ToR are optional as they take time to obtain
        $uploadedFiles = $user->uploaded_credentials ? json_decode($user->uploaded_credentials, true) : [];
        $requiredTypes = ['2x2-id', 'birth-certificate']; // Only these are required
        $optionalTypes = ['good-moral', 'form-138']; // These are optional
        $hasRequiredCredentials = !empty($uploadedFiles) && count(array_intersect_key($uploadedFiles, array_flip($requiredTypes))) === 2;
        
        // If minimum credentials are not uploaded, redirect to upload credentials page
        if (!$hasRequiredCredentials) {
            $missing = [];
            if (!isset($uploadedFiles['2x2-id'])) $missing[] = '2x2 ID';
            if (!isset($uploadedFiles['birth-certificate'])) $missing[] = 'Birth Certificate';
            $message = "Please upload the required credentials before requesting documents. Missing: " . implode(', ', $missing) . ".";
            
            return redirect()->route('upload-credentials')->with('error', $message);
        }
        
        // Check if user has completed their profile (Personal Data Sheet)
        $requiredProfileFields = ['student_number', 'first_name', 'last_name', 'phone', 'course'];
        $missingProfileFields = [];
        foreach ($requiredProfileFields as $field) {
            if (empty($user->$field)) {
                $missingProfileFields[] = $field;
            }
        }
        
        if (!empty($missingProfileFields)) {
            return redirect()->route('personal-data-sheet')->with('error', 'Please complete your Personal Data Sheet before requesting documents. Missing required information.');
        }
        
        // Get active student documents from DB; only show documents for students
        $documents = [];
        Document::active()->forStudents()->ordered()->get()->each(function ($doc) use (&$documents) {
            $documents[$doc->key] = [
                'name' => $doc->name,
                'price' => (float) $doc->price,
                'price_per_page' => (float) ($doc->price_per_page ?? 0),
                'requires_clearance' => $doc->requires_clearance ?? true,
            ];
        });
        
        return view('document-request', compact('user', 'documents'));
    }
    
    public function store(Request $request)
    {
        Log::info('Document Request Store - Request received at: ' . now());
        Log::info('Document Request Store - Auth check: ' . (Auth::check() ? 'true' : 'false'));
        Log::info('Document Request Store - Session ID: ' . $request->session()->getId());
        Log::info('Document Request Store - CSRF Token: ' . $request->input('_token'));
        Log::info('Document Request Store - Request method: ' . $request->method());
        Log::info('Document Request Store - Request URL: ' . $request->fullUrl());
        Log::info('Document Request Store - Request headers: ' . json_encode($request->headers->all()));
        
        if (!Auth::check()) {
            Log::info('Document Request Store - User not authenticated, redirecting to login');
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Authentication required. Please log in again.',
                    'redirect' => route('login')
                ], 401);
            }
            return redirect()->route('login');
        }
        
        $user = Auth::user();
        
        Log::info('Document Request Store - User ID: ' . $user->id);
        
        // Check if user has uploaded minimum required credentials (2x2 ID and Birth Certificate)
        // Good Moral and Form 138/ToR are optional as they take time to obtain
        $uploadedFiles = $user->uploaded_credentials ? json_decode($user->uploaded_credentials, true) : [];
        $requiredTypes = ['2x2-id', 'birth-certificate']; // Only these are required
        $hasRequiredCredentials = !empty($uploadedFiles) && count(array_intersect_key($uploadedFiles, array_flip($requiredTypes))) === 2;
        
        Log::info('Document Request Store - Uploaded files: ' . json_encode($uploadedFiles));
        Log::info('Document Request Store - Has required credentials: ' . ($hasRequiredCredentials ? 'Yes' : 'No'));
        
        // If minimum credentials are not uploaded, redirect back with error
        if (!$hasRequiredCredentials) {
            $missing = [];
            if (!isset($uploadedFiles['2x2-id'])) $missing[] = '2x2 ID';
            if (!isset($uploadedFiles['birth-certificate'])) $missing[] = 'Birth Certificate';
            $message = "Please upload the required credentials before requesting documents. Missing: " . implode(', ', $missing) . ".";
            
            Log::info('Document Request Store - Credentials incomplete, redirecting back with error: ' . $message);
            
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => $message,
                    'redirect' => route('upload-credentials')
                ], 400);
            }
            
            return redirect()->back()->with('error', $message);
        }
        
        // Debug request data
        Log::info('Document Request Store - All request data: ' . json_encode($request->all()));
        Log::info('Document Request Store - Documents data: ' . json_encode($request->input('documents', [])));
        
        // Filter out documents with 0 quantity before validation
        $documents = $request->input('documents', []);
        $filteredDocuments = array_filter($documents, function($qty) {
            return intval($qty) > 0;
        });
        
        Log::info('Document Request Store - Filtered documents: ' . json_encode($filteredDocuments));
        
        // Check if any documents were selected
        if (empty($filteredDocuments)) {
            Log::info('Document Request Store - No documents selected');
            return redirect()->back()->with('error', 'Please select at least one document.');
        }
        
        // Merge filtered documents back into request for validation
        $request->merge(['documents' => $filteredDocuments]);
        
        // Validate the request
        try {
            $request->validate([
                'student_number' => 'required|string|max:255',
                'email' => 'nullable|email|max:255',
                'contact_no' => 'required|string|max:20',
                'surname' => 'required|string|max:255',
                'first_name' => 'required|string|max:255',
                'middle_initial' => 'nullable|string|max:10',
                'course_program' => 'required|string|max:255',
                'documents' => 'required|array|min:1',
                'documents.*' => 'required|integer|min:1',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::info('Document Request Store - Validation failed: ' . json_encode($e->errors()));
            
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $e->errors()
                ], 422);
            }
            
            throw $e;
        }
        
        // Process the request
        $selectedDocuments = [];
        $totalAmount = 0;
        $requiresClearance = false;
        
        Log::info('Document Request Store - Raw documents data: ' . json_encode($request->documents));
        
        // Get document models to check clearance requirements
        $documentModels = Document::whereIn('key', array_keys($request->documents))
            ->get()
            ->keyBy('key');
        
        foreach ($request->documents as $documentKey => $quantity) {
            if ($quantity > 0) {
                $selectedDocuments[$documentKey] = $quantity;
                Log::info("Document Request Store - Selected: {$documentKey} = {$quantity}");
                
                // Check if this document requires clearance
                $docModel = $documentModels->get($documentKey);
                if ($docModel && ($docModel->requires_clearance ?? true)) {
                    $requiresClearance = true;
                }
                
                // Calculate total amount based on document pricing
                // This would need to be implemented based on your pricing logic
            }
        }
        
        Log::info('Document Request Store - Processed selected documents: ' . json_encode($selectedDocuments));
        Log::info('Document Request Store - Requires clearance: ' . ($requiresClearance ? 'Yes' : 'No'));
        
        // Store form data in session - DO NOT create the request yet
        // Request will be created when user clicks "Request Now" on submit page
        // or after uploading clearance if clearance is required
        session([
            'pending_request_data' => [
                'user_id' => $user->id,
                'student_number' => $request->student_number,
                'email' => $request->email,
                'contact_no' => $request->contact_no,
                'surname' => $request->surname,
                'first_name' => $request->first_name,
                'middle_initial' => $request->middle_initial,
                'course_program' => $request->course_program,
                'requested_documents' => $selectedDocuments,
                'requires_clearance' => $requiresClearance,
            ]
        ]);
        
        Log::info('Document Request Store - Data stored in session, redirecting based on clearance requirement');
        
        // If no clearance is required, redirect to submit request page
        if (!$requiresClearance) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Please review and submit your request.',
                    'redirect' => route('submit-request')
                ]);
            }
            
            return redirect()->route('submit-request');
        }
        
        // If clearance is required, redirect to clearance page
        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Please proceed to download and fill out your clearance document.',
                'redirect' => route('clearance')
            ]);
        }
        
        return redirect()->route('clearance')->with('success', 'Please proceed to download and fill out your clearance document.');
    }
    
    public function clearance(Request $request)
    {
        $user = Auth::user();
        
        // Get pending request data from session
        $pendingData = session('pending_request_data');
        
        Log::info('Clearance Page - Pending data: ' . json_encode($pendingData));
        
        if (!$pendingData) {
            return redirect()->route('document-request')->with('error', 'No pending document request found. Please select documents first.');
        }
        
        $selectedDocuments = $pendingData['requested_documents'] ?? [];
        $studentInfo = [
            'student_number' => $pendingData['student_number'] ?? '',
            'email' => $pendingData['email'] ?? '',
            'contact_no' => $pendingData['contact_no'] ?? '',
            'surname' => $pendingData['surname'] ?? '',
            'first_name' => $pendingData['first_name'] ?? '',
            'middle_initial' => $pendingData['middle_initial'] ?? '',
            'course_program' => $pendingData['course_program'] ?? '',
        ];
        
        // Active student documents
        $documents = [];
        Document::active()->forStudents()->ordered()->get()->each(function ($doc) use (&$documents) {
            $documents[$doc->key] = [
                'name' => $doc->name,
                'price' => (float) $doc->price,
                'requires_clearance' => $doc->requires_clearance ?? true,
            ];
        });
        
        // Get active clearance files
        $clearanceFiles = ClearanceFile::where('is_active', true)->orderBy('created_at', 'desc')->get();
        
        return view('clearance', compact('user', 'documents', 'selectedDocuments', 'studentInfo', 'clearanceFiles'));
    }
    
    public function submitClearance(Request $request)
    {
        $request->validate([
            'agreement' => 'required|array|min:4',
            'agreement.*' => 'required|in:1,2,3,4',
            'digital_signature' => 'required|string|min:3',
        ]);
        
        // Get the request ID from the URL or session
        $requestId = $request->get('request_id') ?? session('pending_document_request_id');
        
        if ($requestId) {
            // Update the document request status from draft to pending
            $documentRequest = DocumentRequest::find($requestId);
            if ($documentRequest && $documentRequest->status === 'draft') {
                $documentRequest->update(['status' => 'pending']);
            }
        }
        
        return redirect()->route('clearance')->with('success', 'Clearance form submitted successfully! You will be redirected to the payment page.');
    }
    
    public function uploadClearance(Request $request)
    {
        $request->validate([
            'clearance_file' => 'required|file|mimes:pdf,doc,docx|max:10240', // Max 10MB - PDF or Word documents only
        ], [
            'clearance_file.mimes' => 'Only PDF or Word documents (.pdf, .doc, .docx) are accepted. Image files (JPG, PNG) are not allowed. Please upload the edited clearance document.',
        ]);

        $user = Auth::user();

        // Get the pending request data from session
        $pendingData = session('pending_request_data');
        
        if (!$pendingData) {
            return redirect()->route('document-request')->with('error', 'No pending document request found. Please select documents first.');
        }

        if ($request->hasFile('clearance_file')) {
            $file = $request->file('clearance_file');
            $filename = 'student_clearance_' . $user->id . '_' . time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('student_clearance_uploads', $filename, 'public');

            // NOW create the document request (only when clearance is uploaded)
            $documentRequest = DocumentRequest::create([
                'user_id' => $pendingData['user_id'],
                'student_number' => $pendingData['student_number'],
                'email' => $pendingData['email'],
                'contact_no' => $pendingData['contact_no'],
                'surname' => $pendingData['surname'],
                'first_name' => $pendingData['first_name'],
                'middle_initial' => $pendingData['middle_initial'],
                'course_program' => $pendingData['course_program'],
                'request_number' => 'REQ-' . str_pad(DocumentRequest::count() + 1, 6, '0', STR_PAD_LEFT) . '-' . date('Ymd'),
                'requested_documents' => $pendingData['requested_documents'],
                'status' => 'pending',
                'requested_by' => 'student'
            ]);

            // Create clearance upload record linked to the document request
            $clearanceUpload = StudentClearanceUpload::create([
                'user_id' => $user->id,
                'document_request_id' => $documentRequest->id,
                'file_path' => $path,
                'file_name' => $file->getClientOriginalName(),
                'file_size' => $file->getSize(),
                'mime_type' => $file->getMimeType(),
                'status' => 'pending',
            ]);

            // Send notification to registrar admins
            try {
                Log::info('Upload Clearance - Sending notification for request ID: ' . $documentRequest->id);
                NotificationService::notifyDocumentRequest($user, $documentRequest);
                Log::info('Upload Clearance - Notification sent successfully');
            } catch (\Exception $e) {
                Log::error('Upload Clearance - Failed to send notification: ' . $e->getMessage());
            }

            // Clear the session
            session()->forget('pending_request_data');

            return redirect()->route('dashboard')->with('success', 'Your request has been sent to the office successfully! Your document request and clearance file are now pending review. You will be notified via email once it has been reviewed.');
        }

        return redirect()->route('upload-clearance')->with('error', 'Failed to upload clearance document.');
    }
    
    public function deleteStudentRequest($id)
    {
        $user = Auth::user();
        $documentRequest = DocumentRequest::where('id', $id)
            ->where('user_id', $user->id)
            ->first();
            
        if (!$documentRequest) {
            return redirect()->route('request-history')->with('error', 'Request not found or you do not have permission to delete it.');
        }
        
        // Only allow deletion of draft or pending requests
        if (!in_array($documentRequest->status, ['draft', 'pending'])) {
            return redirect()->route('request-history')->with('error', 'You can only delete draft or pending requests.');
        }
        
        $documentRequest->delete();
        
        return redirect()->route('request-history')->with('success', 'Request deleted successfully.');
    }
    
    public function uploadClearancePage(Request $request)
    {
        $user = Auth::user();
        
        // Get pending request data from session (request not created yet)
        $pendingData = session('pending_request_data');
        
        Log::info('Upload Clearance Page - Pending data: ' . json_encode($pendingData));
        
        if (!$pendingData) {
            return redirect()->route('document-request')->with('error', 'No pending document request found. Please select documents first.');
        }
        
        $selectedDocuments = $pendingData['requested_documents'] ?? [];
        
        // Active student documents for preview
        $documents = [];
        Document::active()->forStudents()->ordered()->get()->each(function ($doc) use (&$documents) {
            $documents[$doc->key] = [
                'name' => $doc->name,
                'price' => (float) $doc->price,
                'requires_clearance' => $doc->requires_clearance ?? true,
            ];
        });
        
        // Get student's clearance uploads (for display purposes)
        $studentClearanceUploads = StudentClearanceUpload::where('user_id', $user->id)->orderBy('created_at', 'desc')->get();
        
        // Pass pendingData to view instead of currentDocumentRequest
        return view('upload-clearance', compact('user', 'studentClearanceUploads', 'selectedDocuments', 'documents', 'pendingData'));
    }
    
    public function submitRequestPage(Request $request)
    {
        $user = Auth::user();
        
        // Get pending request data from session (request not created yet)
        $pendingData = session('pending_request_data');
        
        if (!$pendingData) {
            return redirect()->route('document-request')->with('error', 'No pending document request found. Please select documents first.');
        }
        
        $selectedDocuments = $pendingData['requested_documents'] ?? [];
        
        // Verify that documents don't require clearance
        if (!empty($selectedDocuments)) {
            $documentModels = Document::whereIn('key', array_keys($selectedDocuments))
                ->get()
                ->keyBy('key');
            
            $requiresClearance = false;
            foreach ($selectedDocuments as $docKey => $quantity) {
                if ($quantity > 0) {
                    $docModel = $documentModels->get($docKey);
                    if ($docModel && ($docModel->requires_clearance ?? true)) {
                        $requiresClearance = true;
                        break;
                    }
                }
            }
            
            // If any document requires clearance, redirect to clearance page
            if ($requiresClearance) {
                return redirect()->route('clearance');
            }
        }
        
        // Active student documents for preview
        $documents = [];
        Document::active()->forStudents()->ordered()->get()->each(function ($doc) use (&$documents) {
            $documents[$doc->key] = [
                'name' => $doc->name,
                'price' => (float) $doc->price,
                'price_per_page' => (float) ($doc->price_per_page ?? 0),
                'requires_clearance' => $doc->requires_clearance ?? true,
            ];
        });
        
        // Pass pending data to view (no currentDocumentRequest yet - it will be created on submit)
        $currentDocumentRequest = null;
        
        return view('submit-request', compact('user', 'currentDocumentRequest', 'selectedDocuments', 'documents', 'pendingData'));
    }
    
    public function submitRequest(Request $request)
    {
        $user = Auth::user();
        
        // Get pending request data from session
        $pendingData = session('pending_request_data');
        
        if (!$pendingData) {
            return redirect()->route('document-request')->with('error', 'No pending document request found. Please select documents first.');
        }
        
        $selectedDocuments = $pendingData['requested_documents'] ?? [];
        
        // Verify documents don't require clearance
        if (!empty($selectedDocuments)) {
            $documentModels = Document::whereIn('key', array_keys($selectedDocuments))
                ->get()
                ->keyBy('key');
            
            foreach ($selectedDocuments as $docKey => $quantity) {
                if ($quantity > 0) {
                    $docModel = $documentModels->get($docKey);
                    if ($docModel && ($docModel->requires_clearance ?? true)) {
                        return redirect()->route('clearance')
                            ->with('error', 'Some documents in your request require clearance. Please upload your clearance document.');
                    }
                }
            }
        }
        
        // NOW create the document request (only when "Request Now" is clicked)
        $documentRequest = DocumentRequest::create([
            'user_id' => $pendingData['user_id'],
            'student_number' => $pendingData['student_number'],
            'email' => $pendingData['email'],
            'contact_no' => $pendingData['contact_no'],
            'surname' => $pendingData['surname'],
            'first_name' => $pendingData['first_name'],
            'middle_initial' => $pendingData['middle_initial'],
            'course_program' => $pendingData['course_program'],
            'request_number' => 'REQ-' . str_pad(DocumentRequest::count() + 1, 6, '0', STR_PAD_LEFT) . '-' . date('Ymd'),
            'requested_documents' => $selectedDocuments,
            'status' => 'pending',
            'requested_by' => 'student'
        ]);
        
        Log::info('Submit Request - Document request created with ID: ' . $documentRequest->id);
        
        // Send notification to registrar admins
        try {
            NotificationService::notifyDocumentRequest($user, $documentRequest);
            Log::info('Submit Request - Notification sent successfully');
        } catch (\Exception $e) {
            Log::error('Submit Request - Failed to send notification: ' . $e->getMessage());
        }
        
        // Clear the session
        session()->forget('pending_request_data');
        
        return redirect()->route('dashboard')->with('success', 'Your request has been sent to the office successfully! Your document request is now pending review. You will be notified via email once it has been reviewed.');
    }
    
    public function deleteClearanceUpload($id)
    {
        $user = Auth::user();
        $clearanceUpload = StudentClearanceUpload::where('id', $id)
            ->where('user_id', $user->id)
            ->first();
            
        if (!$clearanceUpload) {
            return redirect()->route('upload-clearance')->with('error', 'Clearance upload not found or you do not have permission to delete it.');
        }
        
        // Delete file from storage
        if (Storage::disk('public')->exists($clearanceUpload->file_path)) {
            Storage::disk('public')->delete($clearanceUpload->file_path);
        }
        
        // Delete record from database
        $clearanceUpload->delete();
        
        return redirect()->route('upload-clearance')->with('success', 'Clearance document deleted successfully.');
    }
    
    public function deleteDocumentRequest($id)
    {
        $user = Auth::user();
        $documentRequest = DocumentRequest::where('id', $id)
            ->where('user_id', $user->id)
            ->first();
            
        if (!$documentRequest) {
            return redirect()->route('upload-clearance')->with('error', 'Document request not found or you do not have permission to delete it.');
        }
        
        // Delete associated clearance uploads
        $clearanceUploads = StudentClearanceUpload::where('user_id', $user->id)->get();
        foreach ($clearanceUploads as $clearanceUpload) {
            if (Storage::disk('public')->exists($clearanceUpload->file_path)) {
                Storage::disk('public')->delete($clearanceUpload->file_path);
            }
            $clearanceUpload->delete();
        }
        
        // Delete document request
        $documentRequest->delete();
        
        return redirect()->route('upload-clearance')->with('success', 'Document request and all associated files deleted successfully.');
    }
}
