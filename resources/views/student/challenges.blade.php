@extends('layouts.student')

@section('title', 'Mes Challenges')

@section('page-title', 'Mes Challenges')

@section('extra-css')
<style>
    .grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
        gap: 1.5rem;
    }
    .challenge-card {
        display: flex;
        flex-direction: column;
        gap: 0.8rem;
    }
    .challenge-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
    }
    .challenge-title {
        font-size: 1.1rem;
        font-weight: 600;
        margin: 0.3rem 0;
        color: white;
    }
    .challenge-subject {
        font-size: 0.8rem;
        color: #94a3b8;
    }
    .challenge-meta {
        display: flex;
        gap: 1rem;
        font-size: 0.75rem;
        color: #cbd5e6;
    }
    .progress-header {
        display: flex;
        justify-content: space-between;
        margin-bottom: 0.3rem;
        color: #e2e8f0;
        font-size: 0.75rem;
    }
    .progress-bar-bg {
        background: rgba(255,255,255,0.1);
        border-radius: 1rem;
        height: 0.4rem;
        overflow: hidden;
    }
    .progress-bar-fill {
        height: 100%;
        background: #38bdf8;
        border-radius: 1rem;
        width: 0;
    }
    .challenge-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 0.5rem;
    }
    .btn {
        background: rgba(56,189,248,0.2);
        border: none;
        padding: 0.4rem 1rem;
        border-radius: 2rem;
        color: #38bdf8;
        cursor: pointer;
        transition: 0.2s;
        text-decoration: none;
        display: inline-block;
    }
    .btn-primary {
        background: linear-gradient(90deg, #2563eb, #38bdf8);
        color: white;
    }
    .btn-outline {
        background: rgba(255,255,255,0.1);
        color: #e2e8f0;
    }
    .stat-icon {
        width: 40px;
        height: 40px;
        background: rgba(56,189,248,0.2);
        border-radius: 1rem;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        color: #38bdf8;
    }
    .tabs {
        display: flex;
        gap: 0.5rem;
        margin-bottom: 1.5rem;
    }
    .tab {
        background: rgba(255,255,255,0.1);
        border: none;
        padding: 0.5rem 1rem;
        border-radius: 2rem;
        color: #e2e8f0;
        cursor: pointer;
        transition: 0.2s;
        text-decoration: none;
    }
    .tab.active {
        background: linear-gradient(90deg, #2563eb, #38bdf8);
        color: white;
    }
</style>
@endsection

@section('content')

<div class="tabs">
    <span class="tab active">Mes challenges ({{ $participations->total() }})</span>
    <a href="{{ route('student.dashboard') }}" class="tab">Retour au tableau de bord</a>
</div>

<div class="grid">
    @foreach($participations as $participant)
    @php
        $challenge = $participant->challenge;
        $latestAttempt = $participant->latestAttempt;
        
        $status = 'Non commencé';
        $badgeClass = 'badge-warning';
        if ($latestAttempt) {
            if ($latestAttempt->status === 'submitted') {
                $status = 'Terminé';
                $badgeClass = 'badge-success';
            } else {
                $status = 'En cours';
                $badgeClass = 'badge-primary';
            }
        }
    @endphp
    
    <div class="card challenge-card">
        <div class="challenge-header">
            <div>
                <span class="badge {{ $badgeClass }}">{{ $status }}</span>
                <h4 class="challenge-title">{{ $challenge->title }}</h4>
                <div class="challenge-subject">{{ $challenge->subject->name ?? '-' }}</div>
            </div>
            <div class="stat-icon"><i class="fas fa-book-open"></i></div>
        </div>
        <div class="challenge-meta">
            <span><i class="far fa-clock"></i> {{ $challenge->duration_minutes }} min</span>
        </div>
        
        @if($latestAttempt && $latestAttempt->score)
        <div>
            <div class="progress-header"><span>Résultat calculé</span><span>{{ $latestAttempt->score->total_score ?? 0 }} pts</span></div>
            <div class="progress-bar-bg"><div class="progress-bar-fill" style="width:100%; background:#4ade80;"></div></div>
        </div>
        @elseif($latestAttempt && $latestAttempt->status === 'in_progress')
        <div>
            <div class="progress-header"><span>Progression</span><span>En cours</span></div>
            <div class="progress-bar-bg"><div class="progress-bar-fill" style="width:50%; background:#38bdf8;"></div></div>
        </div>
        @else
        <div>
            <div class="progress-header"><span>Progression</span><span>0%</span></div>
            <div class="progress-bar-bg"><div class="progress-bar-fill" style="width:0%;"></div></div>
        </div>
        @endif
        
        <div class="challenge-footer">
            @if($status === 'Terminé')
                <span style="color:#94a3b8;">Fini le {{ $latestAttempt->end_time ? $latestAttempt->end_time->format('d/m/Y') : '-' }}</span>
                <a href="{{ route('student.attempt.result', $latestAttempt->id) }}" class="btn btn-outline">Score</a>
            @else
                <span style="color:#94a3b8;">Niveau: {{ $challenge->level->name ?? '-' }}</span>
                <a href="{{ route('student.challenge.show', $challenge->id) }}" class="btn btn-primary">Jouer</a>
            @endif
        </div>
    </div>
    @endforeach

    @if($participations->isEmpty())
        <div style="grid-column: 1 / -1; color: #cbd5e6; text-align:center; padding: 2rem;">
            Vous n'êtes inscrit à aucun challenge pour le moment.
        </div>
    @endif
</div>

<div style="margin-top: 2rem; display: flex; justify-content: center;">
    {{ $participations->links() }}
</div>

@endsection
