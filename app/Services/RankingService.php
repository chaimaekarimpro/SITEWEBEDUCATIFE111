<?php

namespace App\Services;

use App\Models\{Challenge, Ranking, Score, ChallengeAttempt};
use Illuminate\Support\Facades\DB;

/**
 * Service de calcul et mise à jour du classement d'un challenge.
 * Recalculé à chaque soumission de tentative.
 */
class RankingService
{
    /**
     * Recalcule et persiste le classement complet d'un challenge.
     * Stratégie : tri par total_score DESC, puis par durée ASC (ex æquo).
     */
    public function recalculate(Challenge $challenge): void
    {
        // Récupérer les meilleurs scores par participant (au cas où max_attempts > 1)
        $bestScores = DB::table('scores')
            ->join('challenge_attempts', 'scores.attempt_id', '=', 'challenge_attempts.id')
            ->join('challenge_participants', 'challenge_attempts.participant_id', '=', 'challenge_participants.id')
            ->where('challenge_participants.challenge_id', $challenge->id)
            ->where('challenge_attempts.status', 'submitted')
            ->select(
                'challenge_participants.student_id',
                'scores.id as score_id',
                DB::raw('MAX(scores.total_score) as best_total'),
                DB::raw('MIN(TIMESTAMPDIFF(SECOND, challenge_attempts.start_time, challenge_attempts.end_time)) as best_time')
            )
            ->groupBy('challenge_participants.student_id', 'scores.id')
            ->orderByDesc('best_total')
            ->orderBy('best_time')
            ->get();

        // Attribuer les rangs et upsert
        foreach ($bestScores as $rank => $row) {
            Ranking::updateOrCreate(
                [
                    'challenge_id' => $challenge->id,
                    'student_id'   => $row->student_id,
                ],
                [
                    'score_id' => $row->score_id,
                    'rank'     => $rank + 1,
                ]
            );
        }
    }

    /**
     * Retourne le classement paginé d'un challenge (avec les relations eager-loadées).
     */
    public function getRanking(Challenge $challenge, int $perPage = 20)
    {
        return $challenge->rankings()
            ->with(['student:id,name,first_name,avatar', 'score'])
            ->paginate($perPage);
    }
}
