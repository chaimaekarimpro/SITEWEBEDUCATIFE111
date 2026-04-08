<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{User, Challenge, ChallengeAttempt, Score};
use Illuminate\Support\Facades\DB;

/**
 * Tableau de bord administrateur avec statistiques globales.
 */
class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_users'       => User::count(),
            'total_students'    => User::where('role', 'student')->count(),
            'total_teachers'    => User::where('role', 'teacher')->count(),
            'suspended_users'   => User::where('status', 'suspended')->count(),
            'active_challenges' => Challenge::active()->count(),
            'total_challenges'  => Challenge::count(),
            'total_attempts'    => ChallengeAttempt::where('status', 'submitted')->count(),
            'avg_score'         => round(Score::avg('total_score') ?? 0, 1),
        ];

        // Taux de participation global
        $enrolled = DB::table('challenge_participants')->count();
        $attempted = ChallengeAttempt::where('status', 'submitted')
                        ->distinct('participant_id')->count();
        $stats['participation_rate'] = $enrolled > 0
            ? round(($attempted / $enrolled) * 100, 1)
            : 0;

        // Challenges récents
        $recentChallenges = Challenge::with(['teacher', 'subject'])
            ->latest()->limit(5)->get();

        // Inscriptions récentes
        $recentUsers = User::latest()->limit(5)->get();

        return view('admin.dashboard', compact('stats', 'recentChallenges', 'recentUsers'));
    }
}
