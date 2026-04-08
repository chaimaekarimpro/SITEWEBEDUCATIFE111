@extends('layouts.teacher')

@section('title', 'Mes challenges')

@section('page-title', 'Mes challenges')

@section('extra-css')
<style>
    .grid-cols-3 { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px,1fr)); gap: 1.5rem; }
    .challenge-card {
        background: rgba(15, 23, 42, 0.7);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(255,255,255,0.15);
        border-radius: 1rem;
        padding: 1rem;
    }
    .challenge-title { font-size: 1.1rem; font-weight: 600; margin: 0.5rem 0 0.2rem; color: white; }
    .challenge-subject { font-size: 0.8rem; color: #94a3b8; }
    .challenge-meta { display: flex; gap: 1rem; margin: 1rem 0; font-size: 0.8rem; color: #cbd5e6; }
    .challenge-footer { display: flex; justify-content: flex-end; gap: 0.5rem; border-top: 1px solid rgba(255,255,255,0.1); padding-top: 0.8rem; margin-top: 0.5rem; align-items: center; }
    .action-btn { background: transparent; border: none; color: #94a3b8; cursor: pointer; margin: 0 0.2rem; text-decoration: none; font-size: 1rem; }
    .action-btn:hover { color: #38bdf8; }
    .action-btn.text-danger:hover { color: #ef4444; }
    .section-header { display: flex; justify-content: space-between; align-items: center; margin: 1.5rem 0 1rem; }
    form.d-inline { display: inline-block; margin: 0; }
</style>
@endsection

@section('content')
<div class="section-header">
    <h3 style="color:#617993">Tous mes challenges</h3>
    <a href="{{ route('teacher.challenges.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Nouveau challenge</a>
</div>

<div class="grid-cols-3">
    @foreach($challenges as $challenge)
    <div class="card challenge-card">
        <span class="badge {{ $challenge->status === 'published' ? 'badge-success' : 'badge-warning' }}">{{ ucfirst($challenge->status) }}</span>
        <h4 class="challenge-title">{{ $challenge->title }}</h4>
        <div class="challenge-subject">{{ $challenge->subject->name ?? 'Sans matière' }} - {{ $challenge->level->name ?? 'Niveau Libre' }}</div>
        <div class="challenge-meta">
            <span><i class="far fa-clock"></i> {{ $challenge->duration_minutes }} min</span>
            <span><i class="far fa-question-circle"></i> {{ $challenge->questions()->count() }} Q</span>
            <span><i class="fas fa-users"></i> {{ $challenge->participants_count ?? 0 }} </span>
        </div>
        <div class="challenge-footer">
            <a href="{{ route('teacher.challenges.results', $challenge) }}" class="action-btn" title="Résultats"><i class="fas fa-chart-bar"></i></a>
            <a href="{{ route('teacher.challenges.show', $challenge) }}" class="action-btn" title="Gérer & Questions"><i class="fas fa-eye"></i></a>
            <a href="{{ route('teacher.challenges.edit', $challenge) }}" class="action-btn" title="Modifier"><i class="fas fa-edit"></i></a>
            <form action="{{ route('teacher.challenges.destroy', $challenge) }}" method="POST" class="d-inline" onsubmit="return confirm('Voulez-vous vraiment supprimer ce challenge ?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="action-btn text-danger" title="Supprimer"><i class="fas fa-trash"></i></button>
            </form>
        </div>
    </div>
    @endforeach

    @if($challenges->count() === 0)
        <p style="color:#cbd5e6; grid-column: 1 / -1;">Vous n'avez pas encore créé de challenges.</p>
    @endif
</div>

<div style="margin-top: 2rem; display: flex; justify-content: center;">
    {{ $challenges->links() }}
</div>
@endsection
