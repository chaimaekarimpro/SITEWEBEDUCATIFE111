@extends('layouts.teacher')

@section('title', 'Modifier un challenge')

@section('page-title', 'Modifier: ' . $challenge->title)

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
</style>
@endsection

@section('content')
<div class="card form-container">
    <div style="margin-bottom: 2rem;">
        <h3 style="color:#617993; margin-bottom: 0.5rem;">Éditer le challenge</h3>
        <p style="color:#94a3b8; font-size:0.9rem;">Mettez à jour les informations du challenge (Statut actuel: {{ $challenge->status }}).</p>
    </div>

    <form method="POST" action="{{ route('teacher.challenges.update', $challenge) }}">
        @csrf
        @method('PUT')
        
        <div class="form-group">
            <label>Titre du challenge *</label>
            <input type="text" name="title" class="form-control" required value="{{ old('title', $challenge->title) }}">
            @error('title')<span style="color:#ef4444; font-size:0.8rem;">{{ $message }}</span>@enderror
        </div>
        
        <div class="form-group">
            <label>Description (Optionnelle)</label>
            <textarea name="description" class="form-control" rows="3">{{ old('description', $challenge->description) }}</textarea>
        </div>

        <div class="grid-2">
            <div class="form-group">
                <label>Matière *</label>
                <select name="subject_id" class="form-control" required>
                    <option value="">Sélectionner...</option>
                    @foreach($subjects as $subject)
                        <option value="{{ $subject->id }}" {{ old('subject_id', $challenge->subject_id) == $subject->id ? 'selected' : '' }}>{{ $subject->name }}</option>
                    @endforeach
                </select>
                @error('subject_id')<span style="color:#ef4444; font-size:0.8rem;">{{ $message }}</span>@enderror
            </div>
            
            <div class="form-group">
                <label>Niveau / Année *</label>
                <select name="level_id" class="form-control" required>
                    <option value="">Sélectionner...</option>
                    @foreach($levels as $level)
                        <option value="{{ $level->id }}" {{ old('level_id', $challenge->level_id) == $level->id ? 'selected' : '' }}>{{ $level->name }}</option>
                    @endforeach
                </select>
                @error('level_id')<span style="color:#ef4444; font-size:0.8rem;">{{ $message }}</span>@enderror
            </div>
        </div>

        <div class="grid-2">
            <div class="form-group">
                <label>Durée allouée (minutes) *</label>
                <input type="number" name="duration_minutes" class="form-control" min="1" max="180" value="{{ old('duration_minutes', $challenge->duration_minutes) }}" required>
            </div>
            <div class="form-group">
                <label>Pourcentage de bonus potentiel</label>
                <input type="number" name="bonus_percent" class="form-control" min="0" max="100" value="{{ old('bonus_percent', $challenge->bonus_percent) }}">
            </div>
        </div>

        <div class="grid-2">
            <div class="form-group">
                <label>Date de début (Optionnelle)</label>
                <input type="datetime-local" name="start_date" class="form-control" value="{{ old('start_date', $challenge->start_date ? $challenge->start_date->format('Y-m-d\TH:i') : '') }}">
            </div>
            
            <div class="form-group">
                <label>Date de fin (Optionnelle)</label>
                <input type="datetime-local" name="end_date" class="form-control" value="{{ old('end_date', $challenge->end_date ? $challenge->end_date->format('Y-m-d\TH:i') : '') }}">
            </div>
        </div>

        <div style="display: flex; justify-content: flex-end; gap: 1rem; margin-top: 2rem;">
            <a href="{{ route('teacher.challenges.show', $challenge) }}" class="btn btn-outline" style="text-decoration:none; padding: 0.8rem 2rem;">Annuler</a>
            <button type="submit" class="btn-submit"><i class="fas fa-save"></i> Enregistrer les modifications</button>
        </div>
    </form>
</div>
@endsection
