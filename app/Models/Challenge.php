<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\{BelongsTo, HasMany, HasManyThrough};
use Illuminate\Database\Eloquent\SoftDeletes;

class Challenge extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'title', 'description', 'teacher_id', 'subject_id', 'level_id',
        'duration_minutes', 'start_date', 'end_date', 'status',
        'max_attempts', 'show_results_immediately', 'bonus_percent',
    ];

    protected $casts = [
        'start_date'                => 'datetime',
        'end_date'                  => 'datetime',
        'show_results_immediately'  => 'boolean',
    ];

    // ── Scopes ────────────────────────────────
    public function scopeActive($query)
    {
        return $query->where('status', 'active')
                     ->where('start_date', '<=', now())
                     ->where('end_date', '>=', now());
    }

    public function scopePublished($query)
    {
        return $query->whereIn('status', ['published', 'active']);
    }

    // ── Relations ─────────────────────────────
    public function teacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    public function level(): BelongsTo
    {
        return $this->belongsTo(Level::class);
    }

    /** Questions du challenge */
    public function questions(): HasMany
    {
        return $this->hasMany(Question::class);
    }

    /** Participants inscrits au challenge */
    public function participants(): HasMany
    {
        return $this->hasMany(ChallengeParticipant::class);
    }

    /** Classement du challenge */
    public function rankings(): HasMany
    {
        return $this->hasMany(Ranking::class);
    }

    /** Nombre de questions */
    public function getMaxScoreAttribute(): int
    {
        return $this->questions->sum('points');
    }

    /**
     * Duplique le challenge avec ses questions et réponses.
     */
    public function duplicate(): self
    {
        $clone = $this->replicate(['status', 'start_date', 'end_date']);
        $clone->title  = "Copie de {$this->title}";
        $clone->status = 'draft';
        $clone->save();

        foreach ($this->questions()->with('answers')->get() as $question) {
            $newQuestion = $question->replicate(['challenge_id']);
            $newQuestion->challenge_id = $clone->id;
            $newQuestion->save();

            foreach ($question->answers as $answer) {
                $newAnswer = $answer->replicate(['question_id']);
                $newAnswer->question_id = $newQuestion->id;
                $newAnswer->save();
            }
        }

        return $clone;
    }
}
