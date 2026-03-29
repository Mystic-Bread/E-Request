<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DocumentRequest extends Model
{
    protected $fillable = [
        'user_id',
        'student_number',
        'email',
        'contact_no',
        'surname',
        'first_name',
        'middle_initial',
        'course_program',
        'request_number',
        'requested_documents',
        'status',
        'admin_notes',
        'notes',
        'or_number',
        'pickup_date',
        'payment_amount',
        'pickup_instructions',
        'requested_by',
        'department_account_id',
    ];

    protected $casts = [
        'requested_documents' => 'array',
        'status' => 'string',
        'pickup_date' => 'datetime',
        'payment_amount' => 'decimal:2',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function departmentAccount(): BelongsTo
    {
        return $this->belongsTo(DepartmentAccount::class);
    }

    public function clearanceUploads(): HasMany
    {
        return $this->hasMany(StudentClearanceUpload::class, 'document_request_id', 'id');
    }

    public function departmentApprovals(): HasMany
    {
        return $this->hasMany(DepartmentApproval::class);
    }

    public function getDocumentNamesAttribute()
    {
        $documentMap = [
            'diploma_replacement' => 'Diploma Replacement',
            'evaluation' => 'Evaluation',
            'honorable_dismissal' => 'Honorable Dismissal',
            'correction_of_name' => 'Correction of Name',
            'transcript_of_records' => 'Transcript of Records',
            'rush_fee' => 'Rush Fee',
            'form_137' => 'Form 137',
            'authentication' => 'Authentication',
            'cav_certification_thru' => 'CAV Certification Thru',
            'dfa' => 'DFA',
            'pnp' => 'PNP',
            'ched' => 'CHED',
            'poae' => 'POAE',
            'bfp' => 'BFP',
            'dep_ed' => 'DEP-ED',
            'permit_to_study' => 'Permit to study',
            'gpa' => 'GPA',
            'endorsement' => 'Endorsement',
            'officially_enrolled' => 'Officially Enrolled',
            'subjects_enrolled' => 'Subjects Enrolled',
            'ustp_conversation' => 'USTP Conversation',
            'english_medium_of_instruction' => 'English Medium of Instruction',
            'authorization_letter' => 'Authorization Letter',
            'graduated' => 'Graduated',
            'earned_units' => 'Earned units',
            'grading_system' => 'Grading System',
            'subjects_with_grades' => 'Subjects w/ grades',
        ];

        $requestedDocuments = $this->requested_documents ?? [];
        $documentNames = [];

        foreach ($requestedDocuments as $key => $quantity) {
            if ($quantity > 0) {
                $name = $documentMap[$key] ?? $key;
                $documentNames[] = $name . ' (' . $quantity . ')';
            }
        }

        return $documentNames;
    }

    /**
     * Check if this document request requires clearance
     * Returns true if any of the requested documents require clearance
     */
    public function requiresClearance(): bool
    {
        $requestedDocuments = $this->requested_documents ?? [];
        
        if (empty($requestedDocuments)) {
            return false;
        }

        // Get all document models
        $documentModels = Document::whereIn('key', array_keys($requestedDocuments))->get()->keyBy('key');
        
        foreach ($requestedDocuments as $docKey => $quantity) {
            if ($quantity > 0) {
                $docModel = $documentModels->get($docKey);
                if ($docModel && ($docModel->requires_clearance ?? true)) {
                    return true;
                }
            }
        }
        
        return false;
    }

    /**
     * Calculate the total payment amount based on requested documents and their prices
     * Returns the calculated total from document prices * quantities
     */
    public function calculateTotalPayment(): float
    {
        $requestedDocuments = $this->requested_documents ?? [];
        
        if (empty($requestedDocuments)) {
            return 0.00;
        }

        // Get all document models with their prices
        $documentModels = Document::whereIn('key', array_keys($requestedDocuments))->get()->keyBy('key');
        
        $total = 0.00;
        foreach ($requestedDocuments as $docKey => $quantity) {
            if ($quantity > 0) {
                $docModel = $documentModels->get($docKey);
                if ($docModel) {
                    $total += (float) ($docModel->price ?? 0) * (int) $quantity;
                }
            }
        }
        
        return $total;
    }

    /**
     * Check if any requested document has per-page pricing
     */
    public function hasPerPagePricing(): bool
    {
        $requestedDocuments = $this->requested_documents ?? [];
        
        if (empty($requestedDocuments)) {
            return false;
        }

        $documentModels = Document::whereIn('key', array_keys($requestedDocuments))->get()->keyBy('key');
        
        foreach ($requestedDocuments as $docKey => $quantity) {
            if ($quantity > 0) {
                $docModel = $documentModels->get($docKey);
                if ($docModel && $docModel->price_per_page && $docModel->price_per_page > 0) {
                    return true;
                }
            }
        }
        
        return false;
    }

    /**
     * Get the payment amount - use stored value if set, otherwise calculate from documents
     */
    public function getTotalPaymentAttribute(): float
    {
        // If payment_amount is set and greater than 0, use it
        if ($this->payment_amount && $this->payment_amount > 0) {
            return (float) $this->payment_amount;
        }
        
        // Otherwise calculate from documents
        return $this->calculateTotalPayment();
    }
}
