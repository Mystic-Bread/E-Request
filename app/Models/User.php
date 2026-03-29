<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Notifications\ResetPasswordNotification;

class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'google_id',
        'student_number',
        'address',
        'phone',
        'course',
        'profile_picture',
        'uploaded_credentials',
        'school_year',
        'semester',
        'student_type',
        'last_name',
        'first_name',
        'middle_name',
        'date_of_birth',
        'place_of_birth',
        'sex',
        'age',
        'civil_status',
        'city_address',
        'parent_spouse',
        'parent_spouse_address',
        'emergency_contact',
        'emergency_telephone',
        'elementary_school',
        'elementary_address',
        'elementary_year',
        'high_school_school',
        'high_school_address',
        'high_school_year',
        'year_level',
        'section',
        'maiden_last_name',
        'maiden_first_name',
        'maiden_middle_name',
        'department_id',
        'marriage_contract',
        'death_certificate',
        'email_verification_token',
        'email_verification_expires_at',
        'email_verified_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Send the password reset notification.
     *
     * @param  string  $token
     * @return void
     */
    public function sendPasswordResetNotification($token)
    {
        $this->notify(new ResetPasswordNotification($token));
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function documentRequests()
    {
        return $this->hasMany(DocumentRequest::class);
    }
}
