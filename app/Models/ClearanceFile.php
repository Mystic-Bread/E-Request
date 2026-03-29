<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClearanceFile extends Model
{
    protected $fillable = [
        'title',
        'file_path',
        'file_name',
        'file_size',
        'mime_type',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
