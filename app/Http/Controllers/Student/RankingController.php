<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\{Challenge, Ranking};

/**
 * Classement des élèves par challenge.
 */
class RankingController extends Controller
{
    public function show(Challenge $challenge)
    {
        // Vérifier que l'élève est bien inscrit à ce challenge
        abort_unless(
            $challenge->participants()->where('student_id', auth()->id())->exists(),
            403
        );

        $rankings = $challenge->rankings()
            ->with(['student:id,name,first_name,avatar', 'score'])
            ->paginate(20);

        $myRanking = Ranking::where('challenge_id', $challenge->id)
            ->where('student_id', auth()->id())
            ->first();

        return view('student.ranking', compact('challenge', 'rankings', 'myRanking'));
    }
    public function global()
    {
        // Global ranking based on sum of scores from attempts
        $users = \App\Models\User::where('role', 'student')
            ->select('users.*')
            ->withCount(['participations as total_points' => function ($query) {
                // Actually we can sum the score directly if we eager load or just raw query
                $query->select(\Illuminate\Support\Facades\DB::raw('COALESCE(SUM(scores.total_score), 0)'))
                      ->join('challenge_attempts', 'challenge_participants.id', '=', 'challenge_attempts.participant_id')
                      ->join('scores', 'challenge_attempts.id', '=', 'scores.attempt_id');
            }])
            ->withCount(['participations as completed_challenges' => function ($query) {
                $query->join('challenge_attempts', 'challenge_participants.id', '=', 'challenge_attempts.participant_id')
                      ->where('challenge_attempts.status', 'completed');
            }])
            ->orderByDesc('total_points')
            ->get();

        return view('student.rankings.global', compact('users'));
    }

    public function school()
    {
        $school = auth()->user()->school;
        
        $users = \App\Models\User::where('role', 'student')
            ->where('school', $school)
            ->select('users.*')
            ->withCount(['participations as total_points' => function ($query) {
                $query->select(\Illuminate\Support\Facades\DB::raw('COALESCE(SUM(scores.total_score), 0)'))
                      ->join('challenge_attempts', 'challenge_participants.id', '=', 'challenge_attempts.participant_id')
                      ->join('scores', 'challenge_attempts.id', '=', 'scores.attempt_id');
            }])
            ->withCount(['participations as completed_challenges' => function ($query) {
                $query->join('challenge_attempts', 'challenge_participants.id', '=', 'challenge_attempts.participant_id')
                      ->where('challenge_attempts.status', 'completed');
            }])
            ->orderByDesc('total_points')
            ->get();

        return view('student.rankings.school', compact('users', 'school'));
    }
}
