<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\{ChallengeParticipant, Score, Ranking};
use Illuminate\Support\Facades\DB;

/**
 * Tableau de bord élève : historique, score moyen, classement.
 */
class DashboardController extends Controller
{
    public function index()
    {
        $student = auth()->user();

        // Historique des participations avec scores
        $history = ChallengeParticipant::where('student_id', $student->id)
            ->with(['challenge.subject', 'latestAttempt.score'])
            ->latest()
            ->paginate(10);

        // Statistiques personnelles
        $myScores = Score::whereHas('attempt.participant', fn($q) =>
            $q->where('student_id', $student->id)
        );

        $avgScore    = round($myScores->avg('total_score') ?? 0, 1);
        $bestScore   = $myScores->max('total_score') ?? 0;
        $totalPlayed = $myScores->count();

        // Positions dans les classements
        $rankings = Ranking::where('student_id', $student->id)
            ->with('challenge.subject')
            ->orderBy('rank')
            ->limit(5)
            ->get();

        // Challenges disponibles (inscrits, pas encore tentés)
        $pending = ChallengeParticipant::where('student_id', $student->id)
            ->whereDoesntHave('attempts', fn($q) => $q->where('status', 'submitted'))
            ->with('challenge.subject')
            ->get();

        return view('student.dashboard', compact(
            'history', 'avgScore', 'bestScore', 'totalPlayed', 'rankings', 'pending'
        ));
    }

    public function challenges()
    {
        $student = auth()->user();
        
        $participations = ChallengeParticipant::where('student_id', $student->id)
            ->with(['challenge.subject', 'latestAttempt.score'])
            ->latest()
            ->paginate(12);

        return view('student.challenges', compact('participations'));
    }
}
