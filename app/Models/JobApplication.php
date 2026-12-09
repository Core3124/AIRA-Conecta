<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JobApplication extends Model
{
    public const STATUS_IN_REVIEW = 'En revisión';
    public const STATUS_IN_PROGRESS = 'En proceso';
    public const STATUS_FINISHED = 'Finalizado';

    public const STATUSES = [self::STATUS_IN_REVIEW, self::STATUS_IN_PROGRESS, self::STATUS_FINISHED];

    protected $fillable = ['offer_id'];

    protected $attributes = [
        'status' => self::STATUS_IN_REVIEW,
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function offer(): BelongsTo
    {
        return $this->belongsTo(Offer::class);
    }
}