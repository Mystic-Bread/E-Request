<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentClearanceUpload extends Model
{
    protected $fillable = [
        'user_id',
        'document_request_id',
        'file_path',
        'file_name',
        'file_size',
        'mime_type',
        'status',
        'admin_notes'
    ];

    protected $casts = [
        'status' => 'string',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function documentRequest(): BelongsTo
    {
        return $this->belongsTo(DocumentRequest::class);
    }
}
