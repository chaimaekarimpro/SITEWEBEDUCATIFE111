<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\{Challenge, Level, Subject, Question, Answer};
use App\Services\ChallengeService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Gestion complète des challenges par l'enseignant.
 */
class ChallengeController extends Controller
{
    public function __construct(private ChallengeService $challengeService) {}

    public function index()
    {
        $challenges = Challenge::where('teacher_id', auth()->id())
            ->with(['subject', 'level'])
            ->withCount('participants')
            ->latest()
            ->paginate(12);

        return view('teacher.challenges.index', compact('challenges'));
    }

    public function create()
    {
        return view('teacher.challenges.create', [
            'subjects' => Subject::all(),
            'levels'   => Level::orderBy('order')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'                     => ['required', 'string', 'max:255'],
            'description'               => ['nullable', 'string'],
            'subject_id'                => ['required', 'exists:subjects,id'],
            'level_id'                  => ['required', 'exists:levels,id'],
            'duration_minutes'          => ['required', 'integer', 'min:1', 'max:180'],
            'start_date'                => ['nullable', 'date', 'after_or_equal:today'],
            'end_date'                  => ['nullable', 'date', 'after:start_date'],
            'max_attempts'              => ['integer', 'min:1'],
            'bonus_percent'             => ['integer', 'min:0', 'max:100'],
            'show_results_immediately'  => ['boolean'],
            'enroll_level'              => ['boolean'],
        ]);

        $challenge = Challenge::create($data + ['teacher_id' => auth()->id()]);

        // Inscrire tous les élèves du niveau si coché
        if ($request->boolean('enroll_level')) {
            $this->challengeService->enrollLevel($challenge);
        }

        return redirect()->route('teacher.challenges.show', $challenge)
            ->with('success', 'Challenge créé. Ajoutez maintenant vos questions.');
    }

    public function show(Challenge $challenge)
    {
        $this->authorizeChallenge($challenge);

        $challenge->load(['questions.answers', 'participants.student', 'subject', 'level']);

        return view('teacher.challenges.show', compact('challenge'));
    }

    public function edit(Challenge $challenge)
    {
        $this->authorizeChallenge($challenge);

        return view('teacher.challenges.edit', [
            'challenge' => $challenge,
            'subjects'  => Subject::all(),
            'levels'    => Level::orderBy('order')->get(),
        ]);
    }

    public function update(Request $request, Challenge $challenge)
    {
        $this->authorizeChallenge($challenge);

        $data = $request->validate([
            'title'            => ['required', 'string', 'max:255'],
            'description'      => ['nullable', 'string'],
            'subject_id'       => ['required', 'exists:subjects,id'],
            'level_id'         => ['required', 'exists:levels,id'],
            'duration_minutes' => ['required', 'integer', 'min:1'],
            'start_date'       => ['nullable', 'date'],
            'end_date'         => ['nullable', 'date', 'after:start_date'],
            'bonus_percent'    => ['integer', 'min:0', 'max:100'],
        ]);

        $challenge->update($data);

        return redirect()->route('teacher.challenges.show', $challenge)
            ->with('success', 'Challenge mis à jour.');
    }

    public function destroy(Challenge $challenge)
    {
        $this->authorizeChallenge($challenge);
        $challenge->delete();
        return redirect()->route('teacher.challenges.index')
            ->with('success', 'Challenge supprimé.');
    }

    /** Duplique un challenge existant */
    public function duplicate(Challenge $challenge)
    {
        $this->authorizeChallenge($challenge);
        $clone = $challenge->duplicate();
        return redirect()->route('teacher.challenges.edit', $clone)
            ->with('success', 'Challenge dupliqué en mode brouillon.');
    }

    /** Publie un challenge (status → published + notifications) */
    public function publish(Challenge $challenge)
    {
        $this->authorizeChallenge($challenge);
        $this->challengeService->publish($challenge);
        return back()->with('success', 'Challenge publié et participants notifiés.');
    }

    /** Résultats détaillés d'un challenge */
    public function results(Challenge $challenge)
    {
        $this->authorizeChallenge($challenge);

        $results = $challenge->participants()
            ->with(['student', 'latestAttempt.score'])
            ->get()
            ->sortByDesc(fn($p) => optional(optional($p->latestAttempt)->score)->total_score);

        return view('teacher.challenges.results', compact('challenge', 'results'));
    }

    // ── Helpers ────────────────────────────────
    private function authorizeChallenge(Challenge $challenge): void
    {
        abort_if($challenge->teacher_id !== auth()->id(), 403);
    }
}
