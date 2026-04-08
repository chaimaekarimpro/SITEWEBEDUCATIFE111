<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\{BelongsTo, HasMany, HasOne};

class ChallengeAttempt extends Model
{
    protected $fillable = ['participant_id', 'start_time', 'end_time', 'status'];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time'   => 'datetime',
    ];

    public function participant(): BelongsTo
    {
        return $this->belongsTo(ChallengeParticipant::class);
    }

    public function answers(): HasMany
    {
        return $this->hasMany(AttemptAnswer::class, 'attempt_id');
    }

    public function score(): HasOne
    {
        return $this->hasOne(Score::class, 'attempt_id');
    }

    /** Durée réelle en secondes */
    public function getDurationSecondsAttribute(): int
    {
        $end = $this->end_time ?? now();
        return (int) $this->start_time->diffInSeconds($end);
    }

    /** Indique si la tentative est encore en cours */
    public function isInProgress(): bool
    {
        return $this->status === 'in_progress';
    }
}
