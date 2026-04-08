@extends('layouts.admin')

@section('content')
<h1>Gestion des utilisateurs</h1>

@if(session('success'))
    <div style="color: green; margin-bottom: 15px;">{{ session('success') }}</div>
@endif

<a href="{{ route('admin.users.create') }}" style="display:inline-block; margin-bottom: 15px; padding: 5px 10px; background: #007bff; color: white; text-decoration: none; border-radius: 3px;">Créer un nouvel utilisateur</a>

<!-- Simple filter form -->
<form method="GET" action="{{ route('admin.users.index') }}" style="margin-bottom: 20px;">
    <input type="text" name="search" placeholder="Recherche par nom, email..." value="{{ request('search') }}">
    
    <select name="role">
        <option value="">Tous les rôles</option>
        <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Admin</option>
        <option value="teacher" {{ request('role') == 'teacher' ? 'selected' : '' }}>Enseignant</option>
        <option value="student" {{ request('role') == 'student' ? 'selected' : '' }}>Élève</option>
    </select>
    
    <select name="status">
        <option value="">Tous les statuts</option>
        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Actif</option>
        <option value="suspended" {{ request('status') == 'suspended' ? 'selected' : '' }}>Suspendu</option>
        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>En attente</option>
    </select>
    
    <button type="submit">Filtrer</button>
    <a href="{{ route('admin.users.index') }}">Réinitialiser</a>
</form>

<table border="1" cellpadding="10" style="border-collapse: collapse; width: 100%;">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Prénom</th>
            <th>Email</th>
            <th>Rôle</th>
            <th>Statut</th>
            <th>Niveau</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($users as $user)
            <tr style="{{ $user->trashed() ? 'background-color: #f8d7da;' : '' }}">
                <td>{{ $user->id }}</td>
                <td>{{ $user->name }}</td>
                <td>{{ $user->first_name }}</td>
                <td>{{ $user->email }}</td>
                <td>{{ ucfirst($user->role) }}</td>
                <td>{{ ucfirst($user->status) }}</td>
                <td>{{ $user->level ? $user->level->name : '-' }}</td>
                <td>
                    <a href="{{ route('admin.users.edit', $user) }}">Modifier</a>
                    @if($user->trashed())
                        <form method="POST" action="{{ route('admin.users.restore', $user->id) }}" style="display:inline;">
                            @csrf
                            <button type="submit">Restaurer</button>
                        </form>
                    @else
                        <form method="POST" action="{{ route('admin.users.destroy', $user) }}" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Suspendre cet utilisateur ?')">Suspendre</button>
                        </form>
                    @endif
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="8" style="text-align: center;">Aucun utilisateur trouvé.</td>
            </tr>
        @endforelse
    </tbody>
</table>

<div style="margin-top: 15px;">
    {{ $users->links() }}
</div>
@endsection
