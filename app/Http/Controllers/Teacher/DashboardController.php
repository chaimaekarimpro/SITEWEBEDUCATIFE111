<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\{Challenge, ChallengeAttempt, Score, User};
use Illuminate\Support\Facades\DB;

/**
 * Tableau de bord enseignant : résultats, progression des élèves.
 */
class DashboardController extends Controller
{
    public function index()
    {
        $teacher = auth()->user();

        $myChallenges = Challenge::where('teacher_id', $teacher->id)
            ->withCount('participants')
            ->latest()->get();

        $activeChallenges = $myChallenges->where('status', 'active')->count();

        // Nombre total d'élèves inscrits à mes challenges
        $totalEnrolled = DB::table('challenge_participants')
            ->join('challenges', 'challenge_participants.challenge_id', '=', 'challenges.id')
            ->where('challenges.teacher_id', $teacher->id)
            ->count();

        // Nombre de tentatives soumises
        $totalAttempts = ChallengeAttempt::whereHas('participant.challenge', function ($q) use ($teacher) {
            $q->where('teacher_id', $teacher->id);
        })->where('status', 'submitted')->count();

        $participationRate = $totalEnrolled > 0
            ? round(($totalAttempts / $totalEnrolled) * 100, 1) : 0;

        // Score moyen sur mes challenges
        $avgScore = Score::whereHas('attempt.participant.challenge', fn($q) =>
            $q->where('teacher_id', $teacher->id)
        )->avg('total_score');

        return view('teacher.dashboard', compact(
            'myChallenges', 'activeChallenges',
            'totalEnrolled', 'participationRate', 'avgScore'
        ));
    }
}
