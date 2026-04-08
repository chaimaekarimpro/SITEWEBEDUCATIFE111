@extends('layouts.teacher')

@section('title', 'Banque de questions')

@section('page-title', 'Banque de questions')

@section('extra-css')
<style>
    .filter-bar { display: flex; gap: 1rem; flex-wrap: wrap; margin-bottom: 1.5rem; align-items: center; }
    .search-box { flex: 1; display: flex; align-items: center; background: rgba(255,255,255,0.1); border-radius: 2rem; padding: 0.5rem 1rem; }
    .search-box i { color: #94a3b8; margin-right: 0.5rem; }
    .search-box input { background: transparent; border: none; outline: none; color: white; width: 100%; }
    .leaderboard-table { width: 100%; border-collapse: collapse; }
    .leaderboard-table th, .leaderboard-table td { padding: 0.8rem 0.5rem; text-align: left; border-bottom: 1px solid rgba(255,255,255,0.1); color: #f1f5f9; font-size:0.95rem; }
    .leaderboard-table th { color: #94a3b8; font-weight: 500; }
    .action-btn { background: transparent; border: none; color: #94a3b8; cursor: pointer; margin: 0 0.2rem; }
    .action-btn:hover { color: #38bdf8; }
    .action-btn.text-danger:hover { color: #ef4444; }
</style>
@endsection

@section('content')
<div class="filter-bar">
    <form method="GET" action="{{ route('teacher.questions.index') }}" style="display:flex; gap:1rem; width:100%; flex-wrap:wrap; align-items:center;">
        <select name="subject_id" class="form-control" style="width:auto;">
            <option value="">Toutes matières</option>
            @foreach($subjects as $subject)
                <option value="{{ $subject->id }}" {{ request('subject_id') == $subject->id ? 'selected' : '' }}>{{ $subject->name }}</option>
            @endforeach
        </select>
        <select name="level_id" class="form-control" style="width:auto;">
            <option value="">Tous niveaux</option>
            @foreach($levels as $level)
                <option value="{{ $level->id }}" {{ request('level_id') == $level->id ? 'selected' : '' }}>{{ $level->name }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-outline"><i class="fas fa-filter"></i> Filtrer</button>
        <a href="{{ route('teacher.questions.create') }}" class="btn btn-primary" style="margin-left:auto;"><i class="fas fa-plus"></i> Nouvelle Question</a>
    </form>
</div>

<div class="card">
    <div style="overflow-x:auto;">
        <table class="leaderboard-table">
            <thead>
                <tr>
                    <th style="width:50%;">Question</th>
                    <th>Matière</th>
                    <th>Niveau</th>
                    <th>Points</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($questions as $question)
                <tr>
                    <td>{{ Str::limit($question->content, 60) }}</td>
                    <td>{{ $question->subject->name ?? '-' }}</td>
                    <td>{{ $question->level->name ?? '-' }}</td>
                    <td><span class="badge badge-primary">{{ $question->points }} pts</span></td>
                    <td>
                        <form action="{{ route('teacher.questions.destroy', $question) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Supprimer définitivement cette question ?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="action-btn text-danger"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @endforeach
                
                @if($questions->isEmpty())
                <tr>
                    <td colspan="5" style="text-align:center; padding:2rem; color:#94a3b8;">Aucune question trouvée.</td>
                </tr>
                @endif
            </tbody>
        </table>
    </div>
    <div style="margin-top:1.5rem; display:flex; justify-content:center;">
        {{ $questions->links() }}
    </div>
</div>
@endsection
