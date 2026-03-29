<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransactionDay extends Model
{
    protected $fillable = [
        'day',
        'time',
        'is_published',
    ];

    protected $casts = [
        'is_published' => 'boolean',
    ];
}
