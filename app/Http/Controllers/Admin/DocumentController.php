<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DocumentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Document::ordered();
        
        // Filter by document type if specified
        if ($request->has('type') && $request->type !== 'all') {
            if ($request->type === 'student') {
                $query->forStudents();
            } elseif ($request->type === 'department') {
                $query->forDepartments();
            }
        }
        
        $documents = $query->get();
        
        return view('admin.documents.index', compact('documents'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.documents.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'key' => 'required|string|max:255|unique:documents,key',
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'price_per_page' => 'nullable|numeric|min:0',
            'requirements' => 'required|array',
            'requirements.*' => 'required|string',
            'processing_time' => 'required|string|max:255',
            'icon' => 'required|string|max:255',
            'color' => 'required|string|max:255',
            'file' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:10240',
            'sort_order' => 'nullable|integer|min:0',
            'document_type' => 'required|in:student,department',
            'requires_clearance' => 'nullable|boolean'
        ]);

        $data = $request->except('file', 'requirements');
        $data['requirements'] = $request->requirements;

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $fileName = time() . '_' . Str::slug($request->name) . '.' . $file->getClientOriginalExtension();
            $filePath = $file->storeAs('public/documents', $fileName);
            
            $data['file_path'] = $filePath;
            $data['file_name'] = $fileName;
            $data['file_type'] = $file->getClientMimeType();
            $data['file_size'] = $file->getSize();
        }

        Document::create($data);

        return redirect()->route('admin.documents.index')
            ->with('success', 'Document created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Document $document)
    {
        return view('admin.documents.show', compact('document'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Document $document)
    {
        return view('admin.documents.edit', compact('document'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Document $document)
    {
        $request->validate([
            'key' => 'required|string|max:255|unique:documents,key,' . $document->id,
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'price_per_page' => 'nullable|numeric|min:0',
            'requirements' => 'required|array',
            'requirements.*' => 'required|string',
            'processing_time' => 'required|string|max:255',
            'icon' => 'required|string|max:255',
            'color' => 'required|string|max:255',
            'file' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:10240',
            'sort_order' => 'nullable|integer|min:0',
            'requires_clearance' => 'nullable|boolean'
        ]);

        $data = $request->except('file', 'requirements');
        $data['requirements'] = $request->requirements;
        $data['requires_clearance'] = $request->has('requires_clearance') ? (bool)$request->requires_clearance : true;

        if ($request->hasFile('file')) {
            // Delete old file if exists
            if ($document->file_path) {
                Storage::delete($document->file_path);
            }
            
            // Upload new file
            $file = $request->file('file');
            $fileName = time() . '_' . Str::slug($request->name) . '.' . $file->getClientOriginalExtension();
            $filePath = $file->storeAs('public/documents', $fileName);
            
            $data['file_path'] = $filePath;
            $data['file_name'] = $fileName;
            $data['file_type'] = $file->getClientMimeType();
            $data['file_size'] = $file->getSize();
        }

        $document->update($data);

        return redirect()->route('admin.documents.index')
            ->with('success', 'Document updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Document $document)
    {
        // Delete file if exists
        if ($document->file_path) {
            Storage::delete($document->file_path);
        }
        
        $document->delete();

        return redirect()->route('admin.documents.index')
            ->with('success', 'Document deleted successfully!');
    }

    /**
     * Toggle document status
     */
    public function toggleStatus(Document $document)
    {
        $document->update(['is_active' => !$document->is_active]);
        
        $status = $document->is_active ? 'activated' : 'deactivated';
        return redirect()->back()
            ->with('success', "Document {$status} successfully!");
    }

    /**
     * Download document file
     */
    public function download(Document $document)
    {
        if (!$document->file_path) {
            abort(404, 'File not found');
        }

        return Storage::download($document->file_path, $document->name . '.' . pathinfo($document->file_name, PATHINFO_EXTENSION));
    }
}
