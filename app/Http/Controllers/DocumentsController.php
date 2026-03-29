<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DocumentsController extends Controller
{
    /**
     * Show the Documents page.
     */
    public function index()
    {
        // Only show student documents to students
        $documents = Document::active()->forStudents()->ordered()->get();
        return view('documents', compact('documents'));
    }

    /**
     * Show document details.
     */
    public function show($key)
    {
        $document = Document::active()->forStudents()->where('key', $key)->first();

        if (!$document) {
            abort(404, 'Document not found');
        }

        return view('document-details', compact('document'));
    }

    /**
     * Preview document file.
     */
    public function preview(Document $document)
    {
        // Check if user is authenticated
        if (!auth()->check()) {
            abort(403, 'Authentication required');
        }

        // Check if document is active and for students
        if (!$document->is_active || $document->document_type !== 'student') {
            abort(404, 'Document not available');
        }

        // Check if file exists
        if (!$document->file_path || !Storage::exists($document->file_path)) {
            abort(404, 'File not found');
        }

        // Return the file with appropriate headers
        return Storage::response($document->file_path, $document->file_name, [
            'Content-Disposition' => 'inline; filename="' . $document->file_name . '"',
            'Content-Type' => $document->file_type,
        ]);
    }
}