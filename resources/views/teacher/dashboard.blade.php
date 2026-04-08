@extends('layouts.teacher')

@section('title', 'Tableau de bord')

@section('page-title', 'Tableau de bord Enseignant')

@section('extra-css')
<style>
    .stat-card {
        display: flex;
        align-items: center;
        gap: 1.2rem;
    }
    .stat-icon {
        width: 56px;
        height: 56px;
        background: rgba(56,189,248,0.2);
        border-radius: 1rem;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.8rem;
        color: #38bdf8;
    }
    .stat-info .stat-value {
        font-size: 2rem;
        font-weight: 700;
        color: white;
    }
    .stat-info .stat-label {
        color: #cbd5e6;
        font-size: 0.9rem;
    }
    .view-all {
        color: #38bdf8;
        text-decoration: none;
        font-size: 0.9rem;
    }
    .form-row {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
        align-items: end;
    }
    .challenge-card {
        background: rgba(15, 23, 42, 0.7);
        backdrop-filter: blur(12px);
        border-radius: 1rem;
        padding: 1rem;
        border: 1px solid rgba(255,255,255,0.15);
    }
    .challenge-title {
        font-size: 1rem;
        font-weight: 600;
        color: white;
        margin: 0.5rem 0;
    }
    .challenge-meta {
        display: flex;
        gap: 1rem;
        font-size: 0.75rem;
        color: #cbd5e6;
        margin: 0.5rem 0;
    }
    .challenge-footer {
        display: flex;
        justify-content: flex-end;
        gap: 0.5rem;
        margin-top: 0.5rem;
    }
</style>
@endsection

@section('content')
<div class="grid">
    <div class="card stat-card">
        <div class="stat-icon"><i class="fas fa-trophy"></i></div>
        <div class="stat-info"><div class="stat-value">{{ \App\Models\Challenge::where('teacher_id', auth()->id())->count() }}</div><div class="stat-label">Challenges créés</div></div>
    </div>
    <div class="card stat-card">
        <div class="stat-icon"><i class="fas fa-question-circle"></i></div>
        <div class="stat-info"><div class="stat-value">{{ \App\Models\Question::where('created_by', auth()->id())->count() }}</div><div class="stat-label">Questions créées</div></div>
    </div>
</div>

<div class="card" style="margin-top:1.5rem;">
    <div class="section-header"><h3 style="color:#617993">Créer un nouveau challenge (Rapide)</h3></div>
    <form action="{{ route('teacher.challenges.store') }}" method="POST" class="form-row">
        @csrf
        <input type="text" name="title" class="form-control" placeholder="Titre du challenge" required>
        <select name="subject_id" class="form-control" required>
            <option value="">Sélectionner une Matière</option>
            @foreach(\App\Models\Subject::all() as $subject)
                <option value="{{ $subject->id }}">{{ $subject->name }}</option>
            @endforeach
        </select>
        <select name="level_id" class="form-control" required>
            <option value="">Niveau cible</option>
            @foreach(\App\Models\Level::all() as $level)
                <option value="{{ $level->id }}">{{ $level->name }}</option>
            @endforeach
        </select>
        <input type="number" name="duration_minutes" class="form-control" placeholder="Durée (min)" required value="30">
        <button type="submit" class="btn btn-primary">Créer</button>
    </form>
</div>

<div class="card" style="margin-top: 1.5rem">
    <div class="section-header"><h3 style="color:#617993">Mes challenges récents</h3><a href="{{ route('teacher.challenges.index') }}" class="view-all">Voir tout</a></div>
    <div class="grid">
        @foreach(\App\Models\Challenge::where('teacher_id', auth()->id())->latest()->take(3)->get() as $challenge)
        <div class="challenge-card">
            <h4 class="challenge-title">{{ $challenge->title }}</h4>
            <div class="challenge-meta">
                <span><i class="far fa-clock"></i> {{ $challenge->duration_minutes }} min</span>
                <span>{{ $challenge->questions()->count() }} questions</span>
                <span class="badge {{ $challenge->status == 'published' ? 'badge-success' : 'badge-warning' }}">{{ $challenge->status }}</span>
            </div>
            <div class="challenge-footer">
                <a href="{{ route('teacher.challenges.show', $challenge) }}" class="btn btn-outline" style="padding:0.2rem 0.8rem; font-size: 0.8rem; text-decoration:none;">Gérer</a>
            </div>
        </div>
        @endforeach
        @if(\App\Models\Challenge::where('teacher_id', auth()->id())->count() === 0)
            <p style="color: #cbd5e6;">Aucun challenge créé pour le moment.</p>
        @endif
    </div>
</div>
@endsection
