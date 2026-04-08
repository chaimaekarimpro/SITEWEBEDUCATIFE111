@extends('layouts.student')

@section('title', 'Classement global')

@section('page-title')
Classement global
@endsection

@section('extra-css')
<style>
    .leaderboard-header {
        text-align: center;
        margin-bottom: 2rem;
    }
    .leaderboard-header h2 {
        font-size: 2rem;
        margin-bottom: 0.5rem;
        color: white;
    }
    .leaderboard-header p {
        color: #a5f3fc;
        opacity: 0.9;
    }
    .leaderboard-table {
        width: 100%;
        border-collapse: collapse;
    }
    .leaderboard-table th, .leaderboard-table td {
        padding: 1rem;
        text-align: left;
        border-bottom: 1px solid rgba(255,255,255,0.1);
        color: #f1f5f9;
        font-size: 0.9rem;
    }
    .leaderboard-table th {
        font-weight: 600;
        color: #94a3b8;
    }
    .leaderboard-row:hover {
        background: rgba(255,255,255,0.05);
    }
    .rank-number {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 2.2rem;
        height: 2.2rem;
        border-radius: 9999px;
        background: rgba(255,255,255,0.1);
        font-weight: 600;
        color: white;
    }
    .leaderboard-row.current-user {
        background: rgba(56,189,248,0.15);
        border-left: 3px solid #38bdf8;
    }
    .medal-gold { color: #fbbf24; margin-right: 4px; }
    .medal-silver { color: #94a3b8; margin-right: 4px; }
    .medal-bronze { color: #d97706; margin-right: 4px; }
    
    @media (max-width: 768px) {
        .leaderboard-table th, .leaderboard-table td { padding: 0.6rem 0.3rem; font-size: 0.8rem; }
    }
</style>
@endsection

@section('content')
<div class="leaderboard-header">
    <h2>🏆 Meilleurs élèves</h2>
    <p>Classement général par points</p>
</div>

<div class="card">
    <div style="overflow-x: auto;">
        <table class="leaderboard-table">
            <thead>
                <tr>
                    <th>Position</th>
                    <th>Élève</th>
                    <th>École</th>
                    <th style="text-align:right;">Points</th>
                    <th style="text-align:center;">Challenges réussis</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $index => $user)
                    @php
                        $rank = $index + 1;
                        $medalClass = '';
                        if($rank == 1) $medalClass = 'medal-gold fas fa-crown';
                        elseif($rank == 2) $medalClass = 'medal-silver fas fa-medal';
                        elseif($rank == 3) $medalClass = 'medal-bronze fas fa-medal';
                    @endphp
                    <tr class="leaderboard-row {{ $user->id == auth()->id() ? 'current-user' : '' }}">
                        <td>
                            <span class="rank-number">
                                @if($medalClass)
                                    <i class="{{ $medalClass }}"></i> {{ $rank }}
                                @else
                                    {{ $rank }}
                                @endif
                            </span>
                        </td>
                        <td>
                            @if($user->id == auth()->id())
                                <strong>{{ $user->first_name ?? $user->name }} (vous)</strong>
                            @else
                                {{ $user->first_name ?? $user->name }}
                            @endif
                        </td>
                        <td>{{ $user->school ?? '-' }}</td>
                        <td style="font-weight:700; color:#38bdf8; text-align:right;">
                            {{ number_format((float)$user->total_points, 0, ',', ' ') }}
                        </td>
                        <td style="text-align:center;">{{ $user->completed_challenges ?? 0 }}</td>
                    </tr>
                @endforeach
                
                @if($users->isEmpty())
                    <tr>
                        <td colspan="5" style="text-align:center; padding: 2rem;">Aucun élève trouvé.</td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
    
    @php
        $myRankIndex = $users->search(fn($u) => $u->id === auth()->id());
        $myRankPosition = $myRankIndex !== false ? $myRankIndex + 1 : '-';
        $totalUsers = $users->count();
    @endphp
    
    <div style="margin-top:1.5rem; text-align:center; font-size:0.9rem; color:#94a3b8;">
        <i class="fas fa-chart-line"></i> Votre position globale : {{ $myRankPosition }}e sur {{ $totalUsers }} élèves inscrits
    </div>
</div>
@endsection
