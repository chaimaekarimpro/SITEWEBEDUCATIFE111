<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Score;
use App\Models\ChallengeAttempt;
use App\Models\ChallengeParticipant;
use Illuminate\Support\Facades\DB;

class ProgressionController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Récupère les IDs de participations de l'élève
        $participantIds = ChallengeParticipant::where('student_id', $user->id)
            ->pluck('id');

        // Tentatives complétées
        $completedAttempts = ChallengeAttempt::whereIn('participant_id', $participantIds)
            ->where('status', 'completed')
            ->with(['score', 'participant.challenge.subject'])
            ->latest()
            ->get();

        // Statistiques globales
        $totalCorrectAnswers = Score::whereHas('attempt', function ($q) use ($participantIds) {
            $q->whereIn('participant_id', $participantIds)->where('status', 'completed');
        })->sum('correct_answers');

        $totalAnswers = Score::whereHas('attempt', function ($q) use ($participantIds) {
            $q->whereIn('participant_id', $participantIds)->where('status', 'completed');
        })->sum('total_questions');

        $successRate = $totalAnswers > 0
            ? round(($totalCorrectAnswers / $totalAnswers) * 100)
            : 0;

        // Temps total passé (en heures)
        $totalSeconds = ChallengeAttempt::whereIn('participant_id', $participantIds)
            ->where('status', 'completed')
            ->whereNotNull('end_time')
            ->get()
            ->sum(fn($a) => $a->duration_seconds);
        $totalHours = round($totalSeconds / 3600, 1);

        // Scores par matière pour les barres de progression
        $subjectProgress = $completedAttempts
            ->groupBy(fn($a) => optional($a->participant->challenge->subject)->name ?? 'Autre')
            ->map(function ($attempts, $subject) {
                $total    = $attempts->sum(fn($a) => optional($a->score)->total_questions ?? 0);
                $correct  = $attempts->sum(fn($a) => optional($a->score)->correct_answers ?? 0);
                $pct      = $total > 0 ? round(($correct / $total) * 100) : 0;
                return ['name' => $subject, 'percent' => $pct, 'count' => $attempts->count()];
            })->values();

        // Scores journaliers des 7 derniers jours pour le graphique
        $dailyScores = collect(range(6, 0))->map(function ($daysAgo) use ($participantIds) {
            $date = now()->subDays($daysAgo);
            $pts  = Score::whereHas('attempt', function ($q) use ($participantIds, $date) {
                $q->whereIn('participant_id', $participantIds)
                  ->whereDate('end_time', $date->toDateString());
            })->sum('total_score');
            return ['label' => $date->locale('fr')->isoFormat('ddd'), 'value' => (int)$pts];
        });

        $maxScore = max(1, $dailyScores->max('value'));

        return view('student.progression', compact(
            'successRate',
            'totalCorrectAnswers',
            'totalHours',
            'subjectProgress',
            'dailyScores',
            'maxScore',
            'completedAttempts'
        ));
    }
}
