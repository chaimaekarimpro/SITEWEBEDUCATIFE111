@extends('layouts.teacher')

@section('title', 'Résultats du challenge')

@section('page-title', 'Résultats : ' . $challenge->title)

@section('extra-css')
<style>
    .leaderboard-table {
        width: 100%;
        border-collapse: collapse;
    }
    .leaderboard-table th, .leaderboard-table td {
        padding: 1rem;
        text-align: left;
        border-bottom: 1px solid rgba(255,255,255,0.1);
        color: #f1f5f9;
        font-size: 0.95rem;
    }
    .leaderboard-table th {
        font-weight: 600;
        color: #94a3b8;
    }
    .leaderboard-row:hover {
        background: rgba(255,255,255,0.05);
    }
    .text-success { color: #4ade80; }
    .text-warning { color: #facc15; }
    .text-danger { color: #ef4444; }
</style>
@endsection

@section('content')
<div style="margin-bottom: 1.5rem; display: flex; gap: 1rem;">
    <a href="{{ route('teacher.challenges.show', $challenge) }}" class="btn btn-outline" style="text-decoration:none;"><i class="fas fa-arrow-left"></i> Retour au challenge</a>
</div>

<div class="card">
    <div class="section-header" style="margin-bottom:1.5rem;">
        <h3 style="color:#617993">Performances des élèves</h3>
    </div>

    @if($results->isEmpty())
        <p style="color:#94a3b8; padding: 2rem; text-align: center;">Aucun participant n'est encore inscrit ou n'a complété ce challenge.</p>
    @else
        <div style="overflow-x: auto;">
            <table class="leaderboard-table">
                <thead>
                    <tr>
                        <th>Classement</th>
                        <th>Élève</th>
                        <th>Score</th>
                        <th>Date de complétion</th>
                        <th>Statut de la tentative</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($results as $index => $participant)
                    <tr class="leaderboard-row">
                        <td><strong>{{ $index + 1 }}</strong></td>
                        <td>{{ $participant->student->first_name ?? $participant->student->name }}</td>
                        
                        @if($participant->latestAttempt && $participant->latestAttempt->score)
                            @php
                                $score = $participant->latestAttempt->score->total_score;
                                $maxPossible = 1000; // Fake max score for now, this would normally be calculated based on DB max value possible for this challenge
                                $colorClass = 'text-warning';
                            @endphp
                            <td><strong class="text-success">{{ $score }} pts</strong></td>
                        @else
                            <td style="color:#64748b;">Pas encore passé</td>
                        @endif

                        <td>
                            @if($participant->latestAttempt && $participant->latestAttempt->end_time)
                                {{ $participant->latestAttempt->end_time->format('d/m/Y H:i') }}
                            @else
                                -
                            @endif
                        </td>
                        
                        <td>
                            @if($participant->latestAttempt)
                                <span class="badge {{ $participant->latestAttempt->status === 'submitted' ? 'badge-success' : 'badge-warning' }}">{{ ucfirst($participant->latestAttempt->status) }}</span>
                            @else
                                <span class="badge" style="background:rgba(255,255,255,0.1);">Non commencé</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
