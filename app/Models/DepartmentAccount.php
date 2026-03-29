<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * @method HasMany unreadNotifications()
 */
class DepartmentAccount extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'department_id',
        'username',
        'email',
        'password',
        'name',
        'position',
        'phone',
        'profile_picture',
        'is_active',
        'last_login_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'password' => 'hashed',
        'is_active' => 'boolean',
        'last_login_at' => 'datetime',
    ];

    /**
     * Get the name of the unique identifier for the user.
     *
     * @return string
     */
    public function getAuthIdentifierName()
    {
        return 'email';
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function documentRequests(): HasMany
    {
        return $this->hasMany(DocumentRequest::class);
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class, 'notifiable_id')
                    ->where('notifiable_type', 'App\Models\DepartmentAccount');
    }

    public function unreadNotifications(): HasMany
    {
        return $this->hasMany(Notification::class, 'notifiable_id')
                    ->where('notifiable_type', 'App\Models\DepartmentAccount')
                    ->where('is_read', false);
    }

    public function departmentApprovals(): HasMany
    {
        return $this->hasMany(DepartmentApproval::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
