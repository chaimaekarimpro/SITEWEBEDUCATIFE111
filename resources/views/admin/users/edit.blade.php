@extends('layouts.admin')

@section('content')
<h1>Modifier l'utilisateur : {{ $user->name }}</h1>

@if($errors->any())
    <div style="color: red; margin-bottom: 15px;">
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('admin.users.update', $user) }}">
    @csrf
    @method('PUT')

    <div style="margin-bottom: 10px;">
        <label style="display: block; font-weight: bold;">Nom *</label>
        <input type="text" name="name" value="{{ old('name', $user->name) }}" required>
    </div>
    
    <div style="margin-bottom: 10px;">
        <label style="display: block; font-weight: bold;">Prénom</label>
        <input type="text" name="first_name" value="{{ old('first_name', $user->first_name) }}">
    </div>
    
    <div style="margin-bottom: 10px;">
        <label style="display: block; font-weight: bold;">Email *</label>
        <input type="email" name="email" value="{{ old('email', $user->email) }}" required>
    </div>
    
    <div style="margin-bottom: 10px;">
        <label style="display: block; font-weight: bold;">Nouveau mot de passe (laisser vide pour ne pas modifier)</label>
        <input type="password" name="password">
    </div>
    
    <div style="margin-bottom: 10px;">
        <label style="display: block; font-weight: bold;">Confirmer le nouveau mot de passe</label>
        <input type="password" name="password_confirmation">
    </div>
    
    <div style="margin-bottom: 10px;">
        <label style="display: block; font-weight: bold;">Rôle *</label>
        <select name="role" required>
            <option value="student" {{ old('role', $user->role) == 'student' ? 'selected' : '' }}>Élève</option>
            <option value="teacher" {{ old('role', $user->role) == 'teacher' ? 'selected' : '' }}>Enseignant</option>
            <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Administrateur</option>
        </select>
    </div>
    
    <div style="margin-bottom: 10px;">
        <label style="display: block; font-weight: bold;">Statut *</label>
        <select name="status" required>
            <option value="active" {{ old('status', $user->status) == 'active' ? 'selected' : '' }}>Actif</option>
            <option value="suspended" {{ old('status', $user->status) == 'suspended' ? 'selected' : '' }}>Suspendu</option>
            <option value="pending" {{ old('status', $user->status) == 'pending' ? 'selected' : '' }}>En attente</option>
        </select>
    </div>
    
    <div style="margin-bottom: 10px;">
        <label style="display: block; font-weight: bold;">Niveau (Optionnel)</label>
        <select name="level_id">
            <option value="">Sélectionner un niveau</option>
            @foreach($levels as $level)
                <option value="{{ $level->id }}" {{ old('level_id', $user->level_id) == $level->id ? 'selected' : '' }}>
                    {{ $level->name }}
                </option>
            @endforeach
        </select>
    </div>
    
    <div style="margin-bottom: 10px;">
        <label style="display: block; font-weight: bold;">École (Optionnel)</label>
        <input type="text" name="school" value="{{ old('school', $user->school) }}">
    </div>
    
    <div style="margin-top: 20px;">
        <button type="submit" style="padding: 5px 10px; background: #007bff; color: white; border: none; border-radius: 3px;">Mettre à jour l'utilisateur</button>
        <a href="{{ route('admin.users.index') }}" style="margin-left: 10px; text-decoration: none; color: #6c757d;">Annuler</a>
    </div>
</form>
@endsection
