<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\{BelongsTo, HasMany, HasOne};
use Illuminate\Database\Eloquent\SoftDeletes;

class Question extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'content', 'type', 'points', 'subject_id', 'level_id',
        'challenge_id', 'created_by', 'order',
    ];

    // ── Scopes ─────────────────────────
    /** Questions de la banque globale (non rattachées à un challenge) */
    public function scopeBank($query)
    {
        return $query->whereNull('challenge_id');
    }

    // ── Relations ──────────────────────
    public function challenge(): BelongsTo
    {
        return $this->belongsTo(Challenge::class);
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    public function level(): BelongsTo
    {
        return $this->belongsTo(Level::class);
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function answers(): HasMany
    {
        return $this->hasMany(Answer::class);
    }

    public function correctAnswer(): HasOne
    {
        return $this->hasOne(Answer::class)->where('is_correct', true);
    }
}
