@extends('layouts.admin')

@section('content')
<h1>Créer un utilisateur</h1>

@if($errors->any())
    <div style="color: red; margin-bottom: 15px;">
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('admin.users.store') }}">
    @csrf

    <div style="margin-bottom: 10px;">
        <label style="display: block; font-weight: bold;">Nom *</label>
        <input type="text" name="name" value="{{ old('name') }}" required>
    </div>
    
    <div style="margin-bottom: 10px;">
        <label style="display: block; font-weight: bold;">Prénom</label>
        <input type="text" name="first_name" value="{{ old('first_name') }}">
    </div>
    
    <div style="margin-bottom: 10px;">
        <label style="display: block; font-weight: bold;">Email *</label>
        <input type="email" name="email" value="{{ old('email') }}" required>
    </div>
    
    <div style="margin-bottom: 10px;">
        <label style="display: block; font-weight: bold;">Mot de passe *</label>
        <input type="password" name="password" required minlength="8">
    </div>
    
    <div style="margin-bottom: 10px;">
        <label style="display: block; font-weight: bold;">Confirmer le mot de passe *</label>
        <input type="password" name="password_confirmation" required minlength="8">
    </div>
    
    <div style="margin-bottom: 10px;">
        <label style="display: block; font-weight: bold;">Rôle *</label>
        <select name="role" required>
            <option value="student" {{ old('role') == 'student' ? 'selected' : '' }}>Élève</option>
            <option value="teacher" {{ old('role') == 'teacher' ? 'selected' : '' }}>Enseignant</option>
            <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Administrateur</option>
        </select>
    </div>
    
    <div style="margin-bottom: 10px;">
        <label style="display: block; font-weight: bold;">Niveau (Optionnel)</label>
        <select name="level_id">
            <option value="">Sélectionner un niveau</option>
            @foreach($levels as $level)
                <option value="{{ $level->id }}" {{ old('level_id') == $level->id ? 'selected' : '' }}>
                    {{ $level->name }}
                </option>
            @endforeach
        </select>
    </div>
    
    <div style="margin-bottom: 10px;">
        <label style="display: block; font-weight: bold;">École (Optionnel)</label>
        <input type="text" name="school" value="{{ old('school') }}">
    </div>
    
    <div style="margin-top: 20px;">
        <button type="submit" style="padding: 5px 10px; background: #28a745; color: white; border: none; border-radius: 3px;">Créer l'utilisateur</button>
        <a href="{{ route('admin.users.index') }}" style="margin-left: 10px; text-decoration: none; color: #dc3545;">Annuler</a>
    </div>
</form>
@endsection
