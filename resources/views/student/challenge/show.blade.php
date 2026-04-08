@extends('layouts.student')

@section('title', 'Détail du challenge')

@section('page-title', $challenge->subject->name ?? 'Matière')

@section('extra-css')
<style>
    .challenge-header {
        text-align: center;
        margin-bottom: 1.5rem;
    }
    .challenge-meta {
        display: flex;
        justify-content: space-around;
        gap: 1rem;
        margin: 1.5rem 0;
        font-size: 0.9rem;
        color: #cbd5e6;
        flex-wrap: wrap;
    }
    .challenge-meta span {
        display: flex;
        align-items: center;
        gap: 0.4rem;
    }
    .btn-start {
        display: inline-block;
        background: linear-gradient(90deg, #2563eb, #38bdf8);
        border: none;
        padding: 0.8rem 1.5rem;
        border-radius: 2rem;
        font-weight: 600;
        color: white;
        text-decoration: none;
        transition: 0.2s;
        cursor: pointer;
        text-align: center;
        width: 100%;
        margin-top: 1rem;
    }
    .btn-start:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(56,189,248,0.4);
    }
    .card-center {
        max-width: 600px;
        margin: 2rem auto;
    }
    .challenge-header h2 {
        font-size: 1.8rem;
        font-weight: 700;
        margin: 0.5rem 0;
        color: white;
    }
    .challenge-header p {
        color: #94a3b8;
        font-size: 0.9rem;
    }
</style>
@endsection

@section('content')
<div class="card card-center">
    <div class="challenge-header">
        <span class="badge badge-primary">{{ $challenge->level->name ?? 'Niveau Libre' }}</span>
        <h2>{{ $challenge->title }}</h2>
        <p>{{ $challenge->subject->name ?? '' }}</p>
    </div>
    
    <p style="color:#e2e8f0; text-align:center;">{{ $challenge->description ?? 'Pas de description fournie.' }}</p>
    
    <div class="challenge-meta">
        <span><i class="far fa-clock"></i> {{ $challenge->duration_minutes }} min</span>
        <span><i class="far fa-question-circle"></i> {{ $challenge->questions()->count() ?? 0 }} questions</span>
        @if($challenge->bonus_percent > 0)
        <span><i class="fas fa-star"></i> +{{ $challenge->bonus_percent }}% bonus</span>
        @endif
    </div>
    
    <form method="POST" action="{{ route('student.attempt.start', $challenge) }}">
        @csrf
        <button type="submit" class="btn-start">Démarrer le challenge</button>
    </form>
</div>
@endsection
