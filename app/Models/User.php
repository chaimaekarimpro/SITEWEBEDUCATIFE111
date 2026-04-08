<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    /**
     * Attributs assignables en masse.
     */
    protected $fillable = [
        'name',
        'first_name',
        'email',
        'password',
        'role',
        'status',
        'level_id',
        'school',
        'avatar',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }

    // ──────────────────────────────────────────
    // Helpers de rôles
    // ──────────────────────────────────────────

    public function isAdmin(): bool    { return $this->role === 'admin'; }
    public function isTeacher(): bool  { return $this->role === 'teacher'; }
    public function isStudent(): bool  { return $this->role === 'student'; }
    public function isActive(): bool   { return $this->status === 'active'; }

    /** Nom complet */
    public function getFullNameAttribute(): string
    {
        return trim("{$this->first_name} {$this->name}");
    }

    // ──────────────────────────────────────────
    // Relations
    // ──────────────────────────────────────────

    /** Niveau scolaire de l'élève */
    public function level(): BelongsTo
    {
        return $this->belongsTo(Level::class);
    }

    /** Challenges créés par l'enseignant */
    public function challenges(): HasMany
    {
        return $this->hasMany(Challenge::class, 'teacher_id');
    }

    /** Participations de l'élève */
    public function participations(): HasMany
    {
        return $this->hasMany(ChallengeParticipant::class, 'student_id');
    }

    /** Challenges auxquels l'élève est inscrit (via pivot) */
    public function enrolledChallenges()
    {
        return $this->hasManyThrough(
            Challenge::class,
            ChallengeParticipant::class,
            'student_id',   // FK sur challenge_participants
            'id',           // FK sur challenges
            'id',           // PK sur users
            'challenge_id'  // FK sur challenge_participants vers challenges
        );
    }

    /** Questions créées par l'utilisateur */
    public function questions(): HasMany
    {
        return $this->hasMany(Question::class, 'created_by');
    }

    /** Notifications de l'utilisateur */
    public function appNotifications(): HasMany
    {
        return $this->hasMany(Notification::class);
    }
}
