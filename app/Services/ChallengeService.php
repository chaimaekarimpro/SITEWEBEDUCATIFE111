<?php

namespace App\Services;

use App\Models\{Challenge, ChallengeParticipant, User, Notification};

/**
 * Service de gestion des challenges (création, duplication, planification).
 */
class ChallengeService
{
    /**
     * Crée un challenge et notifie les élèves inscrits.
     */
    public function publish(Challenge $challenge): void
    {
        $challenge->update(['status' => 'published']);

        // Notifier les participants
        foreach ($challenge->participants as $participant) {
            Notification::create([
                'user_id' => $participant->student_id,
                'type'    => 'challenge_published',
                'title'   => 'Nouveau challenge disponible !',
                'body'    => "Le challenge « {$challenge->title} » est disponible.",
                'data'    => ['challenge_id' => $challenge->id],
            ]);
        }
    }

    /**
     * Inscrit plusieurs élèves à un challenge.
     *
     * @param Challenge $challenge
     * @param array     $studentIds
     */
    public function enrollStudents(Challenge $challenge, array $studentIds): void
    {
        foreach ($studentIds as $studentId) {
            ChallengeParticipant::firstOrCreate([
                'challenge_id' => $challenge->id,
                'student_id'   => $studentId,
            ], ['invited_at' => now()]);
        }
    }

    /**
     * Inscrit tous les élèves d'un niveau au challenge.
     */
    public function enrollLevel(Challenge $challenge): void
    {
        $students = User::where('role', 'student')
            ->where('level_id', $challenge->level_id)
            ->where('status', 'active')
            ->pluck('id')
            ->toArray();

        $this->enrollStudents($challenge, $students);
    }
}
