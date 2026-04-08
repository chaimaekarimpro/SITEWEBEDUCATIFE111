<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Score extends Model
{
    protected $fillable = [
        'attempt_id', 'base_score', 'time_bonus', 'total_score',
        'max_possible_score', 'correct_answers', 'total_questions',
    ];

    public function attempt(): BelongsTo
    {
        return $this->belongsTo(ChallengeAttempt::class);
    }

    /** Pourcentage de réussite (0-100) */
    public function getSuccessRateAttribute(): float
    {
        if ($this->max_possible_score === 0) return 0;
        return round(($this->base_score / $this->max_possible_score) * 100, 1);
    }
}
