<?php

namespace App\Services;

use App\Models\{ChallengeAttempt, AttemptAnswer, Score, Challenge};

/**
 * Service de calcul du score après soumission d'une tentative.
 *
 * Algorithme :
 *  1. Base Score  = somme des points des questions correctement répondues
 *  2. Time Bonus  = function du temps restant
 *     bonus = max(0, (duration - elapsed) / duration) * max_score * (bonus_percent/100)
 *  3. Total Score = base_score + time_bonus
 */
class ScoringService
{
    /**
     * Calculer et persister le score d'une tentative.
     */
    public function calculateScore(ChallengeAttempt $attempt): Score
    {
        // Charger les relations nécessaires
        $attempt->load([
            'participant.challenge.questions',
            'answers.question',
        ]);

        $challenge      = $attempt->participant->challenge;
        $questions      = $challenge->questions;
        $attemptAnswers = $attempt->answers;

        $maxPossibleScore = $questions->sum('points');
        $totalQuestions   = $questions->count();

        // 1. Score de base
        $baseScore      = 0;
        $correctAnswers = 0;
        foreach ($attemptAnswers as $aa) {
            if ($aa->is_correct) {
                $baseScore += $aa->question->points ?? 1;
                $correctAnswers++;
            }
        }

        // 2. Bonus temps
        $timeBonus = $this->computeTimeBonus(
            $attempt,
            $challenge,
            $maxPossibleScore
        );

        $totalScore = $baseScore + $timeBonus;

        // 3. Persister
        $score = Score::updateOrCreate(
            ['attempt_id' => $attempt->id],
            [
                'base_score'          => $baseScore,
                'time_bonus'          => $timeBonus,
                'total_score'         => $totalScore,
                'max_possible_score'  => $maxPossibleScore,
                'correct_answers'     => $correctAnswers,
                'total_questions'     => $totalQuestions,
            ]
        );

        return $score;
    }

    /**
     * Calcule le bonus temps.
     *
     * @param ChallengeAttempt $attempt
     * @param Challenge        $challenge
     * @param int              $maxScore
     * @return int
     */
    private function computeTimeBonus(
        ChallengeAttempt $attempt,
        Challenge $challenge,
        int $maxScore
    ): int {
        if ($maxScore === 0) return 0;

        $allowedSeconds = $challenge->duration_minutes * 60;
        $elapsedSeconds = $attempt->duration_seconds; // accesseur du modèle

        if ($elapsedSeconds >= $allowedSeconds) {
            return 0; // Temps dépassé (anti-triche)
        }

        $remaining = $allowedSeconds - $elapsedSeconds;
        $bonusRatio = $remaining / $allowedSeconds;               // 0.0 → 1.0
        $maxBonus   = $maxScore * ($challenge->bonus_percent / 100); // ex: 20%

        return (int) round($bonusRatio * $maxBonus);
    }

    /**
     * Corrige automatiquement les réponses d'une tentative
     * en comparant les réponses soumises avec les bonnes réponses.
     */
    public function gradePendingAnswers(ChallengeAttempt $attempt): void
    {
        foreach ($attempt->answers as $attemptAnswer) {
            // Questions MCQ / true_false : bonne réponse via answer_id
            if ($attemptAnswer->answer_id) {
                $isCorrect = (bool) optional($attemptAnswer->answer)->is_correct;
            } else {
                // Type 'short' : comparaison de texte insensible à la casse
                $correctAnswer = optional($attemptAnswer->question->correctAnswer())->content ?? '';
                $isCorrect = strtolower(trim($attemptAnswer->short_answer ?? ''))
                          === strtolower(trim($correctAnswer));
            }

            $attemptAnswer->update(['is_correct' => $isCorrect]);
        }
    }
}
