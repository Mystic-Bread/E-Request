<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    protected $fillable = [
        'key',
        'name',
        'description',
        'price',
        'price_per_page',
        'requirements',
        'processing_time',
        'icon',
        'color',
        'file_path',
        'file_name',
        'file_type',
        'file_size',
        'is_active',
        'sort_order',
        'document_type',
        'requires_clearance'
    ];

    protected $casts = [
        'requirements' => 'array',
        'price' => 'decimal:2',
        'price_per_page' => 'decimal:2',
        'is_active' => 'boolean',
        'requires_clearance' => 'boolean'
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }

    public function scopeForStudents($query)
    {
        return $query->where('document_type', 'student');
    }

    public function scopeForDepartments($query)
    {
        return $query->where('document_type', 'department');
    }

    public function getFileSizeFormattedAttribute()
    {
        if (!$this->file_size) return null;
        
        $bytes = $this->file_size;
        $units = ['B', 'KB', 'MB', 'GB'];
        
        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }
        
        return round($bytes, 2) . ' ' . $units[$i];
    }
}
