<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'role',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_active' => 'boolean',
    ];

    // Relationships
    public function animals()
    {
        return $this->hasMany(Animal::class);
    }

    public function reports()
    {
        return $this->hasMany(Report::class);
    }

    // Helpers
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isSurveyOfficer(): bool
    {
        return in_array($this->role, ['survey_officer', 'field_officer']);
    }

    public function isFieldOfficer(): bool
    {
        return $this->isSurveyOfficer();
    }

    public function isPrivileged(): bool
    {
        return $this->isAdmin() || $this->isSurveyOfficer();
    }
}
