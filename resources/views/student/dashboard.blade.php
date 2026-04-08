@extends('layouts.student')

@section('title', 'Tableau de bord élève')

@section('page-title')
Bonjour, {{ auth()->user()->first_name ?? auth()->user()->name }} 👋
@endsection

@section('content')
<!-- Stats Cards -->
<div class="grid">
    <div class="card stat-card">
        <div class="stat-icon"><i class="fas fa-star"></i></div>
        <div class="stat-info">
            <div class="stat-value">--</div>
            <div class="stat-label">Points totaux (À venir)</div>
        </div>
    </div>
    <div class="card stat-card">
        <div class="stat-icon"><i class="fas fa-check-circle"></i></div>
        <div class="stat-info">
            <div class="stat-value">{{ \App\Models\ChallengeAttempt::whereIn('participant_id', auth()->user()->participations->pluck('id'))->where('status', 'completed')->count() }}</div>
            <div class="stat-label">Challenges terminés</div>
        </div>
    </div>
</div>

<!-- Challenges disponibles -->
<div class="section-header">
    <h3>Challenges disponibles ({{ \App\Models\Challenge::where('status', 'published')->count() }})</h3>
</div>
<div class="grid">
    @foreach(\App\Models\Challenge::where('status', 'published')->latest()->take(6)->get() as $challenge)
    <div class="card challenge-card">
        <div>
            <span class="badge badge-success">{{ $challenge->level->name }}</span>
            <span class="badge badge-primary">{{ $challenge->subject->name }}</span>
            <h4 class="challenge-title">{{ $challenge->title }}</h4>
        </div>
        <p style="font-size:0.8rem; color:#cbd5e6;">{{ $challenge->description ?? 'Prenez part à ce défi !' }}</p>
        <div class="challenge-meta">
            <span><i class="far fa-clock"></i> {{ $challenge->duration_minutes }} min</span>
            <span><i class="far fa-question-circle"></i> {{ $challenge->questions()->count() }} Questions</span>
        </div>
        <div class="challenge-footer">
            <span>Par: {{ $challenge->teacher->name }}</span>
            <form action="{{ route('student.attempt.start', $challenge) }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-primary" style="padding: 0.4rem 1rem;">Démarrer <i class="fas fa-play" style="margin-left:5px; font-size:10px;"></i></button>
            </form>
        </div>
    </div>
    @endforeach
    
    @if(\App\Models\Challenge::where('status', 'published')->count() === 0)
        <p style="color: #cbd5e6;">Aucun challenge publié pour le moment. Demandez à votre professeur !</p>
    @endif
</div>
@endsection
