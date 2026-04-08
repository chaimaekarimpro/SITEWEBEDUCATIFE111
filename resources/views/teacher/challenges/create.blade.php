@extends('layouts.teacher')

@section('title', 'Créer un challenge')

@section('page-title', 'Créer un challenge')

@section('extra-css')
<style>
    .form-container {
        max-width: 800px;
        margin: 0 auto;
    }
    .form-group {
        margin-bottom: 1.5rem;
    }
    .form-group label {
        display: block;
        margin-bottom: 0.5rem;
        color: #94a3b8;
        font-size: 0.9rem;
    }
    .form-control {
        width: 100%;
        background: rgba(255,255,255,0.05);
        border: 1px solid rgba(255,255,255,0.2);
        border-radius: 0.8rem;
        padding: 0.8rem 1rem;
        color: white;
        transition: 0.3s;
    }
    .form-control:focus {
        border-color: #38bdf8;
        background: rgba(255,255,255,0.1);
    }
    .grid-2 {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.5rem;
    }
    .btn-submit {
        background: linear-gradient(90deg, #2563eb, #38bdf8);
        border: none;
        padding: 0.8rem 2rem;
        border-radius: 2rem;
        color: white;
        font-weight: 600;
        cursor: pointer;
        transition: 0.3s;
        text-align: center;
        width: auto;
    }
    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(56,189,248,0.4);
    }
    .checkbox-group {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    .checkbox-group input {
        accent-color: #38bdf8;
        width: 1.2rem;
        height: 1.2rem;
    }
</style>
@endsection

@section('content')
<div class="card form-container">
    <div style="margin-bottom: 2rem;">
        <h3 style="color:#617993; margin-bottom: 0.5rem;">Détails du challenge</h3>
        <p style="color:#94a3b8; font-size:0.9rem;">Configurez les paramètres de base pour ce nouveau challenge.</p>
    </div>

    <form method="POST" action="{{ route('teacher.challenges.store') }}">
        @csrf
        
        <div class="form-group">
            <label>Titre du challenge *</label>
            <input type="text" name="title" class="form-control" placeholder="Ex: Les fondamentaux de l'algèbre" required value="{{ old('title') }}">
            @error('title')<span style="color:#ef4444; font-size:0.8rem;">{{ $message }}</span>@enderror
        </div>
        
        <div class="form-group">
            <label>Description (Optionnelle)</label>
            <textarea name="description" class="form-control" rows="3" placeholder="Description de l'objectif...">{{ old('description') }}</textarea>
        </div>

        <div class="grid-2">
            <div class="form-group">
                <label>Matière *</label>
                <select name="subject_id" class="form-control" required>
                    <option value="">Sélectionner...</option>
                    @foreach($subjects as $subject)
                        <option value="{{ $subject->id }}" {{ old('subject_id') == $subject->id ? 'selected' : '' }}>{{ $subject->name }}</option>
                    @endforeach
                </select>
                @error('subject_id')<span style="color:#ef4444; font-size:0.8rem;">{{ $message }}</span>@enderror
            </div>
            
            <div class="form-group">
                <label>Niveau / Année *</label>
                <select name="level_id" class="form-control" required>
                    <option value="">Sélectionner...</option>
                    @foreach($levels as $level)
                        <option value="{{ $level->id }}" {{ old('level_id') == $level->id ? 'selected' : '' }}>{{ $level->name }}</option>
                    @endforeach
                </select>
                @error('level_id')<span style="color:#ef4444; font-size:0.8rem;">{{ $message }}</span>@enderror
            </div>
        </div>

        <div class="grid-2">
            <div class="form-group">
                <label>Durée allouée (minutes) *</label>
                <input type="number" name="duration_minutes" class="form-control" min="1" max="180" value="{{ old('duration_minutes', 30) }}" required>
            </div>
            
            <div class="form-group">
                <label>Nombre d'essais maximum *</label>
                <input type="number" name="max_attempts" class="form-control" min="1" value="{{ old('max_attempts', 1) }}" required>
            </div>
        </div>

        <div class="grid-2">
            <div class="form-group">
                <label>Date de début (Optionnelle)</label>
                <input type="datetime-local" name="start_date" class="form-control" value="{{ old('start_date') }}">
            </div>
            
            <div class="form-group">
                <label>Date de fin (Optionnelle)</label>
                <input type="datetime-local" name="end_date" class="form-control" value="{{ old('end_date') }}">
            </div>
        </div>

        <div class="form-group">
            <label>Pourcentage de bonus potentiel</label>
            <input type="number" name="bonus_percent" class="form-control" min="0" max="100" value="{{ old('bonus_percent', 0) }}">
        </div>

        <div class="form-group checkbox-group">
            <input type="hidden" name="show_results_immediately" value="0">
            <input type="checkbox" name="show_results_immediately" id="show_results_immediately" value="1" {{ old('show_results_immediately', 1) ? 'checked' : '' }}>
            <label for="show_results_immediately" style="margin-bottom:0;">Afficher les résultats aux étudiants immédiatement après la validation</label>
        </div>

        <div class="form-group checkbox-group" style="margin-bottom: 2rem;">
            <input type="hidden" name="enroll_level" value="0">
            <input type="checkbox" name="enroll_level" id="enroll_level" value="1" {{ old('enroll_level', 1) ? 'checked' : '' }}>
            <label for="enroll_level" style="margin-bottom:0;">Inscrire automatiquement tous les élèves du niveau sélectionné</label>
        </div>

        <div style="display: flex; justify-content: flex-end; gap: 1rem;">
            <a href="{{ route('teacher.challenges.index') }}" class="btn btn-outline" style="text-decoration:none; padding: 0.8rem 2rem;">Annuler</a>
            <button type="submit" class="btn-submit"><i class="fas fa-save"></i> Créer et continuer</button>
        </div>
    </form>
</div>
@endsection
