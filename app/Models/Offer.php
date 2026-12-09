<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Offer extends Model
{
    public const STATUS_OPEN = 'abierta';
    public const STATUS_CLOSED = 'cerrada';

    public const JOB_TYPES = ['Tiempo completo', 'Medio tiempo', 'Prácticas'];
    public const MODALITIES = ['Presencial', 'Remoto', 'Híbrido'];

    protected $fillable = [
        'title', 'company', 'specialty', 'location',
        'job_type', 'modality', 'description', 'requirements',
    ];

    protected $attributes = [
        'status' => self::STATUS_OPEN,
    ];

    public function scopeOpen(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_OPEN);
    }

    public function isOpen(): bool
    {
        return $this->status === self::STATUS_OPEN;
    }

    public function jobApplications(): HasMany
    {
        return $this->hasMany(JobApplication::class);
    }
}