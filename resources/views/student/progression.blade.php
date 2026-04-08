@extends('layouts.student')

@section('title', 'Ma Progression')
@section('page-title', 'Ma Progression')

@section('extra-css')
<style>
    .stat-card { display: flex; align-items: center; gap: 1.2rem; }
    .stat-icon {
        width: 56px; height: 56px;
        background: rgba(56,189,248,0.2);
        border-radius: 1rem;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.8rem; color: #38bdf8;
        flex-shrink: 0;
    }
    .stat-value { font-size: 2rem; font-weight: 700; color: white; }
    .stat-label { color: #cbd5e6; font-size: 0.9rem; }
    .grid-cols-2 { display: grid; grid-template-columns: repeat(2, 1fr); gap: 1.5rem; }
    .section-title { font-size: 1.1rem; font-weight: 600; color: white; margin-bottom: 1rem; }

    /* Bar chart */
    .chart-container {
        width: 100%; height: 250px;
        display: flex; align-items: flex-end; justify-content: space-around;
        padding-top: 2rem; position: relative;
        border-bottom: 2px solid rgba(255,255,255,0.2);
        margin-bottom: 2rem;
    }
    .chart-bar {
        width: 38px;
        background: linear-gradient(to top, #2563eb, #38bdf8);
        border-radius: 0.5rem 0.5rem 0 0;
        position: relative;
        transition: height 1s ease-out;
        cursor: pointer;
        min-height: 4px;
    }
    .chart-bar:hover { opacity: 0.85; }
    .chart-bar::after {
        content: attr(data-label);
        position: absolute; bottom: -24px; left: 50%;
        transform: translateX(-50%);
        font-size: 0.72rem; color: #cbd5e6; font-weight: 500; white-space: nowrap;
    }
    .chart-bar::before {
        content: attr(data-value);
        position: absolute; top: -22px; left: 50%;
        transform: translateX(-50%);
        font-size: 0.72rem; color: #e2e8f0; font-weight: 600;
        opacity: 0; transition: opacity 0.2s;
    }
    .chart-bar:hover::before { opacity: 1; }

    /* Badge list */
    .badge-list { display: flex; flex-wrap: wrap; gap: 1rem; margin-bottom: 1.5rem; }
    .badge-item { display: flex; flex-direction: column; align-items: center; gap: 0.5rem; width: 90px; text-align: center; }
    .badge-icon {
        width: 56px; height: 56px;
        border-radius: 50%;
        background: rgba(255,255,255,0.1);
        display: flex; align-items: center; justify-content: center;
        font-size: 1.6rem; color: #94a3b8;
    }
    .badge-icon.earned { background: rgba(250,204,21,0.2); color: #facc15; box-shadow: 0 0 15px rgba(250,204,21,0.2); }
    .badge-title { font-size: 0.72rem; font-weight: 600; color: #cbd5e6; }

    /* Progression bars */
    .progress-container { margin-bottom: 0.8rem; }
    .progress-header { display: flex; justify-content: space-between; margin-bottom: 0.3rem; color: #e2e8f0; font-size: 0.8rem; }
    .progress-bar-bg { background: rgba(255,255,255,0.1); border-radius: 1rem; height: 0.45rem; overflow: hidden; }
    .progress-bar-fill { height: 100%; background: #38bdf8; border-radius: 1rem; transition: width 1s ease; }

    @media (max-width: 768px) {
        .grid-cols-2 { grid-template-columns: 1fr; }
        .chart-bar { width: 24px; }
    }
</style>
@endsection

@section('content')

{{-- Stats Cards --}}
<div class="grid" style="margin-bottom:2rem;">
    <div class="card stat-card">
        <div class="stat-icon"><i class="fas fa-bullseye"></i></div>
        <div>
            <div class="stat-value">{{ $successRate }}%</div>
            <div class="stat-label">Taux de réussite</div>
        </div>
    </div>
    <div class="card stat-card">
        <div class="stat-icon"><i class="fas fa-bolt"></i></div>
        <div>
            <div class="stat-value">{{ $totalCorrectAnswers }}</div>
            <div class="stat-label">Bonnes réponses</div>
        </div>
    </div>
    <div class="card stat-card">
        <div class="stat-icon"><i class="fas fa-hourglass-half"></i></div>
        <div>
            <div class="stat-value">{{ $totalHours }}h</div>
            <div class="stat-label">Temps passé</div>
        </div>
    </div>
    <div class="card stat-card">
        <div class="stat-icon"><i class="fas fa-star"></i></div>
        <div>
            <div class="stat-value">{{ $completedAttempts->count() }}</div>
            <div class="stat-label">Challenges réussis</div>
        </div>
    </div>
</div>

{{-- Graphique + Badges & Progression --}}
<div class="grid-cols-2">
    {{-- Graphe journalier --}}
    <div class="card">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1rem;">
            <h3 class="section-title" style="margin:0;">Évolution des points (7 derniers jours)</h3>
        </div>
        <div class="chart-container">
            @foreach($dailyScores as $day)
                @php $height = $maxScore > 0 ? round(($day['value'] / $maxScore) * 100) : 4; @endphp
                <div class="chart-bar"
                     style="height:{{ max(4, $height) }}%;"
                     data-value="{{ $day['value'] }}"
                     data-label="{{ $day['label'] }}"></div>
            @endforeach
        </div>
    </div>

    {{-- Badges & matières --}}
    <div class="card">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1rem;">
            <h3 class="section-title" style="margin:0;">Mes Badges récents</h3>
        </div>
        <div class="badge-list">
            <div class="badge-item">
                <div class="badge-icon earned"><i class="fas fa-fire"></i></div>
                <span class="badge-title">Flamme de départ</span>
            </div>
            <div class="badge-item">
                <div class="badge-icon earned"><i class="fas fa-book"></i></div>
                <span class="badge-title">Érudit</span>
            </div>
            <div class="badge-item">
                <div class="badge-icon earned"><i class="fas fa-brain"></i></div>
                <span class="badge-title">Génie Math</span>
            </div>
            <div class="badge-item">
                <div class="badge-icon"><i class="fas fa-crown"></i></div>
                <span class="badge-title">Champion</span>
            </div>
        </div>

        <hr style="border:none;height:1px;background:rgba(255,255,255,0.1);margin:1rem 0;">

        <h3 class="section-title">Matières maîtrisées</h3>
        @forelse($subjectProgress as $sp)
            @php
                $colors = ['#38bdf8','#4ade80','#8B5CF6','#facc15','#f87171'];
                $color = $colors[$loop->index % count($colors)];
            @endphp
            <div class="progress-container">
                <div class="progress-header">
                    <span>{{ $sp['name'] }}</span>
                    <span>{{ $sp['percent'] }}% ({{ $sp['count'] }} challenge{{ $sp['count'] > 1 ? 's' : '' }})</span>
                </div>
                <div class="progress-bar-bg">
                    <div class="progress-bar-fill" style="width:{{ $sp['percent'] }}%; background:{{ $color }};"></div>
                </div>
            </div>
        @empty
            <p style="color:#94a3b8;font-size:0.85rem;">Aucun challenge complété encore. Commencez à jouer !</p>
        @endforelse
    </div>
</div>
@endsection
