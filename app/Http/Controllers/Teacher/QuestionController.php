<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\{Question, Answer, Subject, Level, Challenge};
use Illuminate\Http\Request;

/**
 * Gestion de la banque de questions (création/édition/suppression).
 */
class QuestionController extends Controller
{
    /** Liste des questions (banque ou liées à un challenge) */
    public function index(Request $request)
    {
        $query = Question::with(['subject', 'level', 'challenge'])
            ->where('created_by', auth()->id());

        if ($request->filled('subject_id')) $query->where('subject_id', $request->subject_id);
        if ($request->filled('level_id'))   $query->where('level_id', $request->level_id);
        if ($request->filled('type'))       $query->where('type', $request->type);
        if ($request->filled('challenge_id')) {
            $query->where('challenge_id', $request->challenge_id);
        } else {
            $query->bank(); // Banque globale uniquement
        }

        $questions = $query->latest()->paginate(20)->withQueryString();
        $subjects  = Subject::all();
        $levels    = Level::orderBy('order')->get();

        return view('teacher.questions.index', compact('questions', 'subjects', 'levels'));
    }

    public function create(Request $request)
    {
        $challenge = $request->filled('challenge_id')
            ? Challenge::findOrFail($request->challenge_id)
            : null;

        return view('teacher.questions.create', [
            'subjects'  => Subject::all(),
            'levels'    => Level::orderBy('order')->get(),
            'challenge' => $challenge,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'content'      => ['required', 'string'],
            'type'         => ['required', 'in:mcq,true_false,short'],
            'points'       => ['required', 'integer', 'min:1'],
            'subject_id'   => ['nullable', 'exists:subjects,id'],
            'level_id'     => ['nullable', 'exists:levels,id'],
            'challenge_id' => ['nullable', 'exists:challenges,id'],
            'answers'             => ['required_if:type,mcq,true_false', 'array', 'min:2'],
            'answers.*.content'   => ['required_if:type,mcq,true_false', 'string'],
            'answers.*.is_correct'=> ['boolean'],
        ]);

        $question = Question::create([
            'content'      => $data['content'],
            'type'         => $data['type'],
            'points'       => $data['points'],
            'subject_id'   => $data['subject_id'] ?? null,
            'level_id'     => $data['level_id'] ?? null,
            'challenge_id' => $data['challenge_id'] ?? null,
            'created_by'   => auth()->id(),
        ]);

        // Créer les réponses
        if (! empty($data['answers'])) {
            foreach ($data['answers'] as $order => $answerData) {
                Answer::create([
                    'question_id' => $question->id,
                    'content'     => $answerData['content'],
                    'is_correct'  => $answerData['is_correct'] ?? false,
                    'order'       => $order,
                ]);
            }
        }

        if ($request->filled('challenge_id')) {
            return redirect()->route('teacher.challenges.show', $data['challenge_id'])
                ->with('success', 'Question ajoutée au challenge.');
        }

        return redirect()->route('teacher.questions.index')
            ->with('success', 'Question ajoutée à la banque.');
    }

    public function destroy(Question $question)
    {
        abort_if($question->created_by !== auth()->id(), 403);
        $question->delete();
        return back()->with('success', 'Question supprimée.');
    }
}
