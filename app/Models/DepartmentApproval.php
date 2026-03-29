<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DepartmentApproval extends Model
{
    protected $fillable = [
        'document_request_id',
        'department_account_id',
        'status',
        'notes'
    ];

    protected $casts = [
        'status' => 'string'
    ];

    public function documentRequest(): BelongsTo
    {
        return $this->belongsTo(DocumentRequest::class);
    }

    public function departmentAccount(): BelongsTo
    {
        return $this->belongsTo(DepartmentAccount::class);
    }
}
