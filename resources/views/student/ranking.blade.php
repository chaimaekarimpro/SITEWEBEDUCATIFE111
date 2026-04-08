@extends('layouts.student')

@section('title', 'Classement du challenge')

@section('page-title', 'Classement: ' . $challenge->title)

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
        width: 2rem;
        height: 2rem;
        border-radius: 9999px;
        background: rgba(255,255,255,0.1);
        font-weight: 600;
        color: white;
    }
    .leaderboard-row.current-user {
        background: rgba(56,189,248,0.15);
        border-left: 3px solid #38bdf8;
    }
    .medal-gold { color: #fbbf24; }
    .medal-silver { color: #94a3b8; }
    .medal-bronze { color: #d97706; }
</style>
@endsection

@section('content')
<div class="leaderboard-header">
    <h2>🏆 Meilleurs élèves</h2>
    <p>Classement du challenge : {{ $challenge->title }}</p>
</div>

<div class="card">
    <div style="overflow-x: auto;">
        <table class="leaderboard-table">
            <thead>
                <tr>
                    <th>Position</th>
                    <th>Élève</th>
                    <th>Points</th>
                </tr>
            </thead>
            <tbody>
                @foreach($rankings as $index => $ranking)
                    @php
                        $position = $rankings->firstItem() + $index;
                    @endphp
                    <tr class="leaderboard-row {{ $ranking->student_id === auth()->id() ? 'current-user' : '' }}">
                        <td>
                            <span class="rank-number">
                                @if($position === 1)
                                    <i class="fas fa-crown medal-gold"></i>
                                @elseif($position === 2)
                                    <i class="fas fa-medal medal-silver"></i>
                                @elseif($position === 3)
                                    <i class="fas fa-medal medal-bronze"></i>
                                @else
                                    {{ $position }}
                                @endif
                            </span>
                        </td>
                        <td>
                            @if($ranking->student_id === auth()->id())
                                <strong>{{ $ranking->student->first_name ?? $ranking->student->name }} (vous)</strong>
                            @else
                                {{ $ranking->student->first_name ?? $ranking->student->name }}
                            @endif
                        </td>
                        <td style="font-weight:700; color:#38bdf8;">
                            {{ optional($ranking->score)->total_score ?? 0 }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    
    <div style="margin-top: 1.5rem; display: flex; justify-content: center;">
        {{ $rankings->links() }}
    </div>

    @if($myRanking)
        <div style="margin-top:1.5rem; text-align:center; font-size:0.9rem; color:#94a3b8;">
            <i class="fas fa-chart-line"></i> Votre position : {{ $myRanking->rank }}e sur le challenge actuel
        </div>
    @endif
</div>
@endsection
