<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\{Challenge, ChallengeParticipant, ChallengeAttempt, AttemptAnswer, Answer};
use App\Services\{ScoringService, RankingService};
use Illuminate\Http\Request;

/**
 * Gestion du déroulement d'un challenge côté élève.
 */
class AttemptController extends Controller
{
    public function __construct(
        private ScoringService $scoring,
        private RankingService $ranking,
    ) {}

    /** Page de démarrage du challenge */
    public function show(Challenge $challenge)
    {
        $participant = $this->getParticipant($challenge);

        // Vérification : nombre de tentatives max
        $attemptsDone = $participant->attempts()
            ->where('status', 'submitted')->count();

        abort_if($attemptsDone >= $challenge->max_attempts, 403, 'Nombre de tentatives maximum atteint.');

        // Vérification : challenge actif
        abort_if($challenge->status !== 'active', 403, 'Ce challenge n\'est pas encore actif.');

        return view('student.challenge.show', compact('challenge', 'participant'));
    }

    /** Démarre une nouvelle tentative (côté backend) */
    public function start(Challenge $challenge)
    {
        $participant = $this->getParticipant($challenge);

        // Bloquer si tentative en cours
        $existingAttempt = $participant->attempts()->where('status', 'in_progress')->first();
        if ($existingAttempt !== null) {
            return redirect()->route('student.attempt.play', $existingAttempt->id);
        }

        $attempt = ChallengeAttempt::create([
            'participant_id' => $participant->id,
            'start_time'     => now(),
            'status'         => 'in_progress',
        ]);

        return redirect()->route('student.attempt.play', $attempt->id);
    }

    /** Affiche les questions de la tentative en cours */
    public function play(ChallengeAttempt $attempt)
    {
        $this->authorizeAttempt($attempt);
        abort_if(! $attempt->isInProgress(), 403, 'Cette tentative est déjà terminée.');

        $attempt->load('participant.challenge.questions.answers');
        $challenge = $attempt->participant->challenge;

        // Calcul du temps restant (secondes)
        $elapsed    = $attempt->start_time->diffInSeconds(now());
        $remaining  = max(0, ($challenge->duration_minutes * 60) - $elapsed);

        // Si temps écoulé → soumettre automatiquement
        if ($remaining <= 0) {
            return $this->forceSubmit($attempt);
        }

        return view('student.challenge.play', compact('attempt', 'challenge', 'remaining'));
    }

    /** Soumet les réponses d'une tentative */
    public function submit(Request $request, ChallengeAttempt $attempt)
    {
        $this->authorizeAttempt($attempt);
        abort_if(! $attempt->isInProgress(), 403);

        $request->validate([
            'answers'   => ['array'],
            'answers.*' => ['nullable', 'exists:answers,id'],
        ]);

        // Enregistrer les réponses
        $questions = $attempt->participant->challenge->questions;

        foreach ($questions as $question) {
            $submittedAnswerId = $request->input("answers.{$question->id}");
            $answer            = $submittedAnswerId ? Answer::find($submittedAnswerId) : null;

            AttemptAnswer::updateOrCreate(
                ['attempt_id' => $attempt->id, 'question_id' => $question->id],
                [
                    'answer_id'  => $submittedAnswerId,
                    'is_correct' => $answer ? $answer->is_correct : false,
                ]
            );
        }

        // Marquer la tentative comme soumise
        $attempt->update(['end_time' => now(), 'status' => 'submitted']);

        // Calculer le score
        $score = $this->scoring->calculateScore($attempt);

        // Recalculer le classement du challenge
        $this->ranking->recalculate($attempt->participant->challenge);

        if ($attempt->participant->challenge->show_results_immediately) {
            return redirect()->route('student.attempt.result', $attempt->id);
        }

        return redirect()->route('student.dashboard')
            ->with('success', 'Challenge soumis avec succès !');
    }

    /** Affiche les résultats d'une tentative */
    public function result(ChallengeAttempt $attempt)
    {
        $this->authorizeAttempt($attempt);
        $attempt->load(['score', 'answers.question.answers', 'participant.challenge']);
        return view('student.challenge.result', compact('attempt'));
    }

    // ── Helpers ───────────────────────────────────────────────────────

    private function getParticipant(Challenge $challenge): ChallengeParticipant
    {
        return ChallengeParticipant::where('challenge_id', $challenge->id)
            ->where('student_id', auth()->id())
            ->firstOrFail();
    }

    private function authorizeAttempt(ChallengeAttempt $attempt): void
    {
        abort_if($attempt->participant->student_id !== auth()->id(), 403);
    }

    /** Soumet automatiquement si le temps est écoulé */
    private function forceSubmit(ChallengeAttempt $attempt)
    {
        $attempt->update(['end_time' => now(), 'status' => 'expired']);
        $this->scoring->calculateScore($attempt);
        $this->ranking->recalculate($attempt->participant->challenge);

        return redirect()->route('student.dashboard')
            ->with('info', 'Temps écoulé. Votre tentative a été soumise automatiquement.');
    }
}
