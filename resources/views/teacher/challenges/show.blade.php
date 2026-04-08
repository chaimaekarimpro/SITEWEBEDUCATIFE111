@extends('layouts.teacher')

@section('title', 'Détails du challenge')

@section('page-title', 'Challenge : ' . $challenge->title)

@section('extra-css')
<style>
    .show-container {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 1.5rem;
    }
    .info-card {
        background: rgba(15, 23, 42, 0.7);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(255,255,255,0.15);
        border-radius: 1rem;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
    }
    .info-title {
        color: #94a3b8;
        font-size: 0.9rem;
        margin-bottom: 0.3rem;
    }
    .info-value {
        font-size: 1.1rem;
        color: white;
        font-weight: 500;
        margin-bottom: 1rem;
    }
    .btn-action {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        background: rgba(56,189,248,0.15);
        color: #38bdf8;
        border: 1px solid rgba(56,189,248,0.3);
        padding: 0.6rem 1.2rem;
        border-radius: 2rem;
        text-decoration: none;
        transition: 0.3s;
        margin-bottom: 0.5rem;
        width: 100%;
        justify-content: center;
    }
    .btn-action:hover {
        background: rgba(56,189,248,0.25);
    }
    .btn-publish {
        background: linear-gradient(90deg, #22c55e, #16a34a);
        color: white;
        border: none;
    }
    .question-list-item {
        background: rgba(255,255,255,0.05);
        border-left: 3px solid #38bdf8;
        padding: 1rem;
        border-radius: 0 0.5rem 0.5rem 0;
        margin-bottom: 1rem;
    }
    .question-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .question-content {
        font-weight: 600;
        color: white;
        margin-top: 0.5rem;
    }
    @media (max-width: 768px) {
        .show-container { grid-template-columns: 1fr; }
    }
</style>
@endsection

@section('content')
<div class="show-container">
    <div>
        <div class="info-card">
            <div style="display:flex; justify-content: space-between; align-items:flex-start;">
                <div>
                    <h3 style="color:#617993; margin-bottom:1rem;">Informations Générales</h3>
                    
                    <div class="info-title">Description</div>
                    <div class="info-value">{{ $challenge->description ?? 'Aucune description' }}</div>
                    
                    <div style="display:grid; grid-template-columns: 1fr 1fr; gap:1rem;">
                        <div>
                            <div class="info-title">Matière</div>
                            <div class="info-value">{{ $challenge->subject->name ?? '-' }}</div>
                            <div class="info-title">Niveau</div>
                            <div class="info-value">{{ $challenge->level->name ?? '-' }}</div>
                        </div>
                        <div>
                            <div class="info-title">Durée</div>
                            <div class="info-value"><i class="far fa-clock"></i> {{ $challenge->duration_minutes }} min</div>
                            <div class="info-title">Status</div>
                            <div class="info-value">
                                <span class="badge {{ $challenge->status === 'published' ? 'badge-success' : 'badge-warning' }}">{{ ucfirst($challenge->status) }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="info-card">
            <h3 style="color:#617993; margin-bottom:1rem; display:flex; justify-content:space-between; align-items:center;">
                Banque de questions associées ({{ $challenge->questions->count() }})
                <!-- For a real app, one could add a button to link existing questions or create new ones directly here -->
            </h3>
            
            @if($challenge->questions->isEmpty())
                <p style="color:#94a3b8; font-style:italic;">Aucune question n'a été ajoutée à ce challenge.</p>
                <div style="margin-top:1rem;">
                    <a href="{{ route('teacher.questions.create') }}?challenge_id={{ $challenge->id }}" class="btn btn-outline" style="text-decoration:none;"><i class="fas fa-plus"></i> Créer la première question</a>
                </div>
            @else
                @foreach($challenge->questions as $index => $question)
                <div class="question-list-item">
                    <div class="question-header">
                        <span style="color:#94a3b8; font-size:0.8rem;">Question {{ $index + 1 }}</span>
                        <span class="badge badge-primary">{{ $question->points }} pts</span>
                    </div>
                    <div class="question-content">{{ $question->content }}</div>
                </div>
                @endforeach
            @endif
        </div>
    </div>

    <div>
        <div class="info-card">
            <h3 style="color:#617993; margin-bottom:1rem;">Actions</h3>
            
            @if($challenge->status === 'draft')
                <form action="{{ route('teacher.challenges.publish', $challenge) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn-action btn-publish" onclick="return confirm('Êtes-vous sûr de vouloir publier ce challenge ? Les élèves pourront y participer.')"><i class="fas fa-paper-plane"></i> Publier le challenge</button>
                </form>
            @endif
            
            <a href="{{ route('teacher.challenges.edit', $challenge) }}" class="btn-action"><i class="fas fa-edit"></i> Modifier</a>
            
            <form action="{{ route('teacher.challenges.duplicate', $challenge) }}" method="POST">
                @csrf
                <button type="submit" class="btn-action"><i class="fas fa-copy"></i> Dupliquer</button>
            </form>
            
            <a href="{{ route('teacher.challenges.results', $challenge) }}" class="btn-action"><i class="fas fa-chart-bar"></i> Voir les résultats</a>
        </div>
        
        <div class="info-card">
            <h3 style="color:#617993; margin-bottom:1rem;">Statistiques Rapides</h3>
            <div class="info-title">Participants inscrits</div>
            <div class="info-value"><i class="fas fa-users"></i> {{ $challenge->participants->count() }}</div>
        </div>
    </div>
</div>
@endsection
