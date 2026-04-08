@extends('layouts.teacher')

@section('title', 'Ajouter une question')

@section('page-title', 'Ajouter une question')

@section('extra-css')
<style>
    .form-row { display: grid; grid-template-columns: repeat(2,1fr); gap: 1rem; margin-bottom: 1rem; }
    .answer-row { display: flex; align-items: center; gap: 0.8rem; margin-bottom: 0.8rem; }
    .answer-row input[type="checkbox"] { accent-color: #38bdf8; width: 1.2rem; height: 1.2rem;}
</style>
@endsection

@section('content')
<div class="card" style="max-width:800px; margin:0 auto;">
    <div class="section-header" style="margin-top:0;">
        <h3 style="color:#617993">
            {{ $challenge ? "Ajout au challenge : " . $challenge->title : "Nouvelle question dans la banque" }}
        </h3>
    </div>
    
    <form method="POST" action="{{ route('teacher.questions.store') }}">
        @csrf
        @if($challenge)
            <input type="hidden" name="challenge_id" value="{{ $challenge->id }}">
        @endif

        <div style="margin-bottom: 1.5rem;">
            <textarea name="content" class="form-control" rows="3" placeholder="Intitulé de la question..." required>{{ old('content') }}</textarea>
        </div>
        
        <div class="form-row">
            <select name="subject_id" class="form-control">
                <option value="">Sélectionner la matière</option>
                @foreach($subjects as $subject)
                    <option value="{{ $subject->id }}">{{ $subject->name }}</option>
                @endforeach
            </select>
            <select name="level_id" class="form-control">
                <option value="">Sélectionner le niveau cible</option>
                @foreach($levels as $level)
                    <option value="{{ $level->id }}">{{ $level->name }}</option>
                @endforeach
            </select>
        </div>
        
        <div class="form-row">
            <select name="type" class="form-control" required style="grid-column: 1 / -1;">
                <option value="mcq">Choix Multiple (QCM)</option>
            </select>
            <input type="number" name="points" class="form-control" placeholder="Points" value="10" required>
        </div>

        <div style="margin:2rem 0 1rem;">
            <strong style="color:white; display:block; margin-bottom:0.3rem;">Réponses (cochez la ou les bonnes réponses)</strong>
            <span style="color:#94a3b8; font-size:0.8rem;">Laissez le champ vide si vous ne voulez que 2 ou 3 choix.</span>
        </div>
        
        @for($i = 0; $i < 4; $i++)
        <div class="answer-row">
            <input type="checkbox" name="answers[{{ $i }}][is_correct]" value="1" {{ $i === 0 ? 'checked' : '' }}>
            <input type="text" name="answers[{{ $i }}][content]" class="form-control" placeholder="Réponse {{ chr(65 + $i) }}" {{ $i < 2 ? 'required' : '' }}>
        </div>
        @endfor
        
        <div style="display:flex; justify-content:flex-end; gap:1rem; margin-top:2rem;">
            <a href="{{ url()->previous() }}" class="btn btn-outline" style="text-decoration:none; display:inline-flex; align-items:center;">Annuler</a>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Enregistrer la question</button>
        </div>
    </form>
</div>
@endsection
