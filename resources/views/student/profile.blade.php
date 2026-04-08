@extends('layouts.student')

@section('title', 'Mon Profil')
@section('page-title', 'Mon Profil')

@section('extra-css')
<style>
    .profile-header {
        display: flex;
        align-items: center;
        gap: 2rem;
        background: rgba(30, 58, 138, 0.4);
        backdrop-filter: blur(12px);
        border-radius: 1.5rem;
        padding: 2rem;
        margin-bottom: 2rem;
        border: 1px solid rgba(255,255,255,0.15);
    }
    .profile-avatar-large {
        position: relative;
        width: 100px;
        height: 100px;
        background: linear-gradient(135deg, #38bdf8, #2563eb);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 3rem;
        font-weight: 600;
        color: white;
        flex-shrink: 0;
    }
    .edit-avatar-btn {
        position: absolute;
        bottom: 0; right: 0;
        background: rgba(15,23,42,0.8);
        border-radius: 50%;
        width: 32px; height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        backdrop-filter: blur(4px);
        border: 1px solid rgba(255,255,255,0.3);
        color: white;
        font-size: 0.75rem;
    }
    .profile-info h2 { font-size: 1.5rem; font-weight: 600; color: white; margin-bottom: 0.5rem; }
    .profile-info p  { color: #cbd5e6; margin: 0.3rem 0; }
    .settings-grid {
        display: grid;
        grid-template-columns: 260px 1fr;
        gap: 1.5rem;
    }
    .settings-nav { display: flex; flex-direction: column; gap: 0.5rem; }
    .settings-nav-item {
        padding: 0.7rem 1rem;
        border-radius: 1rem;
        color: #e2e8f0;
        cursor: pointer;
        transition: 0.2s;
        display: flex;
        align-items: center;
        gap: 0.8rem;
    }
    .settings-nav-item i { width: 1.5rem; }
    .settings-nav-item.active { background: rgba(56,189,248,0.2); color: #38bdf8; }
    .settings-nav-item:hover:not(.active) { background: rgba(255,255,255,0.07); }
    .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem; }
    .form-group { display: flex; flex-direction: column; gap: 0.3rem; }
    .form-label { font-size: 0.8rem; color: #cbd5e6; }
    .form-control {
        background: rgba(255,255,255,0.1);
        border: 1px solid rgba(255,255,255,0.2);
        border-radius: 1rem;
        padding: 0.6rem 1rem;
        color: white;
        outline: none;
        width: 100%;
        font-family: inherit;
    }
    .form-control::placeholder { color: #64748b; }
    .form-control[readonly] { background: rgba(255,255,255,0.05); cursor: not-allowed; }
    .form-control option { background: #1e3a8a; color: white; }
    .divider { margin: 1.5rem 0; border: none; height: 1px; background: rgba(255,255,255,0.1); }
    .btn {
        padding: 0.5rem 1.2rem;
        border-radius: 2rem;
        cursor: pointer;
        transition: 0.2s;
        font-size: 0.9rem;
        font-family: inherit;
        border: none;
    }
    .btn-primary { background: linear-gradient(90deg, #2563eb, #38bdf8); color: white; }
    .btn-outline { background: transparent; border: 1px solid rgba(255,255,255,0.3); color: #e2e8f0; }
    .alert-success {
        background: rgba(34,197,94,0.15);
        border: 1px solid rgba(34,197,94,0.3);
        color: #4ade80;
        border-radius: 1rem;
        padding: 0.8rem 1.2rem;
        margin-bottom: 1.5rem;
    }
    @media (max-width: 768px) {
        .profile-header { flex-direction: column; text-align: center; }
        .settings-grid  { grid-template-columns: 1fr; }
        .form-row       { grid-template-columns: 1fr; }
    }
</style>
@endsection

@section('content')
{{-- Alerte succès --}}
@if(session('success'))
    <div class="alert-success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
@endif

{{-- En-tête profil --}}
<div class="profile-header">
    <div class="profile-avatar-large">
        {{ strtoupper(substr($user->first_name ?? $user->name, 0, 1)) }}
        <div class="edit-avatar-btn" title="Modifier la photo"><i class="fas fa-camera"></i></div>
    </div>
    <div class="profile-info">
        <h2>{{ $user->first_name }} {{ $user->name }}</h2>
        <p><i class="far fa-envelope"></i> {{ $user->email }}</p>
        <p><i class="fas fa-school"></i> {{ $user->school ?? 'École non renseignée' }}
           @if($user->level) — {{ $user->level->name }} @endif
        </p>
        <div style="margin-top: 1rem; display: flex; gap: 0.5rem; flex-wrap:wrap;">
            <span class="badge badge-primary">Élève</span>
            @if($user->level)<span class="badge badge-success">{{ $user->level->name }}</span>@endif
        </div>
    </div>
</div>

{{-- Grille paramètres --}}
<div class="settings-grid">
    {{-- Menu latéral --}}
    <div class="card" style="align-self: start; padding: 1rem;">
        <nav class="settings-nav">
            <div class="settings-nav-item active"><i class="far fa-user"></i> Informations Personnelles</div>
            <div class="settings-nav-item"><i class="fas fa-shield-alt"></i> Sécurité & Mot de passe</div>
            <div class="settings-nav-item"><i class="far fa-bell"></i> Préférences de Notification</div>
            <div class="settings-nav-item"><i class="fas fa-history"></i> Historique d'Activité</div>
            <div class="settings-nav-item" style="color: #f87171;"><i class="fas fa-trash-alt"></i> Supprimer mon compte</div>
        </nav>
    </div>

    {{-- Formulaire --}}
    <div class="card">
        <div style="margin-bottom:1.5rem;">
            <h3 style="font-size:1.2rem;font-weight:600;color:white;">Informations Personnelles</h3>
        </div>

        <form method="POST" action="{{ route('student.profile.update') }}">
            @csrf
            @method('PUT')

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Prénom</label>
                    <input type="text" name="first_name" class="form-control" value="{{ old('first_name', $user->first_name) }}" required>
                    @error('first_name')<span style="color:#f87171;font-size:0.75rem;">{{ $message }}</span>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Nom</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                    @error('name')<span style="color:#f87171;font-size:0.75rem;">{{ $message }}</span>@enderror
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Adresse Email</label>
                    <input type="email" class="form-control" value="{{ $user->email }}" readonly>
                </div>
                <div class="form-group">
                    <label class="form-label">Téléphone (Optionnel)</label>
                    <input type="tel" name="phone" class="form-control" placeholder="+33 6 12 34 56 78" value="{{ old('phone', $user->phone ?? '') }}">
                </div>
            </div>

            <hr class="divider">

            <div style="margin-bottom:1.5rem;">
                <h3 style="font-size:1.2rem;font-weight:600;color:white;">Informations Scolaires</h3>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">École / Établissement</label>
                    <input type="text" class="form-control" value="{{ $user->school ?? 'Non renseigné' }}" readonly>
                </div>
                <div class="form-group">
                    <label class="form-label">Niveau Scolaire</label>
                    <select name="level_id" class="form-control">
                        <option value="">-- Choisir un niveau --</option>
                        @foreach($levels as $level)
                            <option value="{{ $level->id }}" {{ $user->level_id == $level->id ? 'selected' : '' }}>
                                {{ $level->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 1rem; margin-top: 2rem;">
                <button type="button" class="btn btn-outline" onclick="history.back()">Annuler</button>
                <button type="submit" class="btn btn-primary">Enregistrer les modifications</button>
            </div>
        </form>
    </div>
</div>
@endsection
