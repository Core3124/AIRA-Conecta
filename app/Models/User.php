<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable([
    'name', 'email', 'password', 'phone', 'location', 'specialty', 
    'academic_level', 'availability_status', 'skills', 'experiences', 'courses', 'languages'
])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    use HasFactory, Notifiable;

    public const ROLE_STUDENT = 'estudiante';
    public const ROLE_ADMIN = 'admin';

    public const SPECIALTIES = ['Desarrollo Web', 'Contabilidad', 'Secretariado Ejecutivo', 'Diseño Publicitario'];
    public const ACADEMIC_LEVELS = ['Primer año', 'Segundo año', 'Tercer año'];
    public const AVAILABILITY_STATUSES = ['Disponible para trabajar', 'Disponible próximamente', 'No disponible'];

    protected $attributes = [
        'role' => self::ROLE_STUDENT,
        'is_active' => true,
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'skills' => 'array',      
            'experiences' => 'array',
            'courses' => 'array',
            'languages' => 'array',
        ];
    }

    public function jobApplications(): HasMany
    {
        return $this->hasMany(JobApplication::class);
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isStudent(): bool
    {
        return $this->role === self::ROLE_STUDENT;
    }

    public function isActive(): bool
    {
        return (bool) $this->is_active;
    }
}