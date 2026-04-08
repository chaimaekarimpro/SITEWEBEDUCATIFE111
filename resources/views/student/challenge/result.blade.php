@extends('layouts.student')

@section('title', 'Résultat du challenge')

@section('page-title', 'Résultat')

@section('extra-css')
<style>
    .card-result {
        text-align: center;
        max-width: 600px;
        margin: 2rem auto;
    }
    .result-icon {
        width: 80px;
        height: 80px;
        background: rgba(34,197,94,0.2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1rem;
        font-size: 2.5rem;
        color: #4ade80;
    }
    .result-icon.failed {
        background: rgba(239,68,68,0.2);
        color: #ef4444;
    }
    h2 {
        font-size: 1.8rem;
        font-weight: 700;
        margin-bottom: 1rem;
        color: white;
    }
    .score {
        font-size: 2.5rem;
        font-weight: 700;
        color: #38bdf8;
        margin: 1rem 0;
    }
    .points {
        color: #cbd5e6;
        margin-bottom: 2rem;
    }
    .btn {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        background: linear-gradient(90deg, #2563eb, #38bdf8);
        border: none;
        padding: 0.8rem 1.5rem;
        border-radius: 2rem;
        font-weight: 600;
        color: white;
        text-decoration: none;
        transition: 0.2s;
    }
    .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(56,189,248,0.4);
    }
</style>
@endsection

@section('content')
<div class="card card-result">
    @php
        $correctAnswers = $attempt->answers->where('is_correct', true)->count();
        $totalQuestions = $attempt->participant->challenge->questions->count();
        $success = $totalQuestions > 0 ? ($correctAnswers >= ($totalQuestions / 2)) : false;
    @endphp

    <div class="result-icon {{ $success ? '' : 'failed' }}">
        <i class="fas {{ $success ? 'fa-check-circle' : 'fa-times-circle' }}"></i>
    </div>
    
    <h2>{{ $success ? 'Félicitations !' : 'Dommage...' }}</h2>
    
    <div class="score">{{ $correctAnswers }} / {{ $totalQuestions }}</div>
    
    <div class="points">
        Vous avez gagné <strong>{{ optional($attempt->score)->total_score ?? 0 }} points</strong>.
    </div>
    
    <a href="{{ route('student.dashboard') }}" class="btn"><i class="fas fa-home"></i> Retour au tableau de bord</a>
    <a href="{{ route('student.ranking.show', $attempt->participant->challenge->id) }}" class="btn" style="margin-left: 10px; background: rgba(255,255,255,0.1);"><i class="fas fa-medal"></i> Voir le classement</a>
</div>
@endsection
