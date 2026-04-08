@extends('layouts.student')

@section('title', 'Classement École')

@section('page-title')
Classement - {{ $school ?? 'Mon École' }}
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
    .podium {
        display: flex;
        justify-content: center;
        align-items: flex-end;
        gap: 1rem;
        margin: 2rem 0;
    }
    .podium-item {
        text-align: center;
        background: rgba(15, 23, 42, 0.7);
        backdrop-filter: blur(12px);
        border-radius: 1rem;
        padding: 1rem;
        width: 120px;
        border: 1px solid rgba(255,255,255,0.15);
    }
    .podium-rank-1 { transform: translateY(-20px); }
    .podium-rank-2 { transform: translateY(-10px); }
    .podium-rank-3 { transform: translateY(-5px); }
    .podium-avatar {
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, #38bdf8, #2563eb);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        font-weight: bold;
        margin: 0 auto 0.5rem;
        position: relative;
        color: white;
    }
    .podium-medal { position: absolute; top: -10px; right: -10px; font-size: 1.2rem; }
    .podium-name { font-weight: 600; color: white; }
    .podium-score { font-size: 0.8rem; color: #cbd5e6; }
    .podium-base { margin-top: 0.5rem; font-size: 1.2rem; font-weight: bold; color: #38bdf8; }
    
    .leaderboard-table {
        width: 100%;
        border-collapse: collapse;
    }
    .leaderboard-table th, .leaderboard-table td {
        padding: 0.8rem 0.5rem;
        text-align: left;
        border-bottom: 1px solid rgba(255,255,255,0.1);
        color: #f1f5f9;
        font-size: 0.9rem;
    }
    .leaderboard-table th {
        color: #94a3b8;
        font-weight: 500;
    }
    .rank-number {
        display: inline-block;
        width: 30px;
        text-align: center;
        font-weight: 600;
        color: white;
    }
    .user-cell {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    .user-avatar-small {
        width: 32px;
        height: 32px;
        background: linear-gradient(135deg, #38bdf8, #2563eb);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        color: white;
    }
    .leaderboard-row:hover {
        background: rgba(255,255,255,0.05);
    }
    .leaderboard-row.current-user {
        background: rgba(56,189,248,0.15);
        border-left: 3px solid #38bdf8;
    }
    @media (max-width: 768px) {
        .podium { flex-wrap: wrap; }
        .podium-item { width: 100px; }
        .leaderboard-table th, .leaderboard-table td { font-size: 0.8rem; padding: 0.5rem 0.3rem; }
    }
</style>
@endsection

@section('content')
<div class="leaderboard-header">
    <h2>Meilleurs Élèves de l'école</h2>
    <p>Classement interne - {{ $school ?? 'Votre école' }}</p>

    <!-- Podium pour les 3 premiers -->
    @if($users->count() >= 3)
        @php
            $first = $users[0];
            $second = $users[1];
            $third = $users[2];
        @endphp
        <div class="podium">
            <!-- 2ème -->
            <div class="podium-item podium-rank-2">
                <div class="podium-avatar">{{ substr($second->first_name ?? $second->name, 0, 1) }}<i class="fas fa-medal podium-medal" style="color: #94a3b8;"></i></div>
                <div class="podium-name">{{ $second->first_name ?? $second->name }}</div>
                <div class="podium-score">{{ number_format((float)$second->total_points, 0, ',', ' ') }} pts</div>
                <div class="podium-base">2</div>
            </div>
            <!-- 1er -->
            <div class="podium-item podium-rank-1">
                <div class="podium-avatar" style="width:80px; height:80px; font-size:2rem;">{{ substr($first->first_name ?? $first->name, 0, 1) }}<i class="fas fa-crown podium-medal" style="color: #fbbf24;"></i></div>
                <div class="podium-name" style="font-size:1.125rem;">{{ $first->first_name ?? $first->name }}</div>
                <div class="podium-score">{{ number_format((float)$first->total_points, 0, ',', ' ') }} pts</div>
                <div class="podium-base">1</div>
            </div>
            <!-- 3ème -->
            <div class="podium-item podium-rank-3">
                <div class="podium-avatar">{{ substr($third->first_name ?? $third->name, 0, 1) }}<i class="fas fa-medal podium-medal" style="color: #d97706;"></i></div>
                <div class="podium-name">{{ $third->first_name ?? $third->name }}</div>
                <div class="podium-score">{{ number_format((float)$third->total_points, 0, ',', ' ') }} pts</div>
                <div class="podium-base">3</div>
            </div>
        </div>
    @endif
</div>

<div class="card">
    <div style="overflow-x: auto;">
        <table class="leaderboard-table">
            <thead>
                  <tr>
                    <th style="width:80px; text-align:center;">Position</th>
                    <th>Élève</th>
                    <th>Challenges Réussis</th>
                    <th style="text-align:right;">Score Total</th>
                  </tr>
            </thead>
            <tbody>
                @foreach($users as $index => $user)
                    @if($index >= 3) <!-- Ne pas répéter les 3 premiers si on veut les afficher dans la liste (ici on les affiche tous) -->
                        <tr class="leaderboard-row {{ $user->id == auth()->id() ? 'current-user' : '' }}">
                            <td style="text-align:center;"><span class="rank-number">{{ $index + 1 }}</span></td>
                            <td>
                                <div class="user-cell">
                                    <div class="user-avatar-small">{{ substr($user->first_name ?? $user->name, 0, 1) }}</div>
                                    {{ $user->first_name ?? $user->name }}
                                </div>
                            </td>
                            <td>{{ $user->completed_challenges ?? 0 }}</td>
                            <td style="text-align:right; font-weight:700; color:#38bdf8;">{{ number_format((float)$user->total_points, 0, ',', ' ') }}</td>
                        </tr>
                    @endif
                @endforeach
                
                <!-- Si l'utilisateur est le top 3, il faut s'assurer qu'il voit bien toute la liste -->
                @if($users->count() < 4)
                    <tr>
                        <td colspan="4" style="text-align:center; padding: 2rem;">Les autres élèves suivront dans cette liste.</td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>
@endsection
