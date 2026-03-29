<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Department extends Model
{
    protected $fillable = [
        'name',
        'code',
        'description',
        'head_name',
        'head_email',
        'head_phone',
        'is_active',
        'department_type'
    ];

    protected $casts = [
        'is_active' => 'boolean'
    ];

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function departmentAccounts(): HasMany
    {
        return $this->hasMany(DepartmentAccount::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeNeutral($query)
    {
        return $query->where('department_type', 'neutral');
    }

    public function scopeAcademic($query)
    {
        return $query->where('department_type', 'academic');
    }

    public function isNeutral()
    {
        return $this->department_type === 'neutral';
    }
}
