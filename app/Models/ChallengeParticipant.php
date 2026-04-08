<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\{BelongsTo, HasMany, HasOne};

class ChallengeParticipant extends Model
{
    protected $fillable = ['challenge_id', 'student_id', 'invited_at'];

    protected $casts = ['invited_at' => 'datetime'];

    public function challenge(): BelongsTo
    {
        return $this->belongsTo(Challenge::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    /** Toutes les tentatives de ce participant */
    public function attempts(): HasMany
    {
        return $this->hasMany(ChallengeAttempt::class, 'participant_id');
    }

    /** Dernière tentative (la plus récente) */
    public function latestAttempt(): HasOne
    {
        return $this->hasOne(ChallengeAttempt::class, 'participant_id')->latestOfMany();
    }
}
