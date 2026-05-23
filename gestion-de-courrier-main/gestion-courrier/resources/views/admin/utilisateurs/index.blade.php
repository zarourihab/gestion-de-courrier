@extends('admin.layout')

@section('title', 'Utilisateurs')
@section('page-title', 'Gestion des utilisateurs')
@section('breadcrumb', 'Utilisateurs')

@section('content')
<div class="admin-card">
    <h3>👥 Liste des utilisateurs</h3>

    <div style="margin-bottom:14px;">
        <a href="{{ route('admin.utilisateurs.create') }}" class="btn-admin btn-success-a">➕ Nouvel utilisateur</a>
    </div>

    @if($users->count())
    <table class="admin-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Nom</th>
                <th>Email</th>
                <th>Rôle</th>
                <th>Créé le</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        @foreach($users as $user)
        <tr>
            <td>{{ $user->id }}</td>
            <td><strong>{{ $user->name }}</strong></td>
            <td>{{ $user->email }}</td>
            <td>
                @php
                    $r = $user->role ?? 'accueil';
                    $roleIcons = [
                        'accueil'          => '🖥',
                        'gestionnaire'     => '📋',
                        'admin'            => '⚙️',
                        'chef_service'     => '👔',
                        'chef_subdivision' => '🏢',
                        'chef_section'     => '📁',
                    ];
                    $roleTexts = [
                        'accueil'          => 'Accueil',
                        'gestionnaire'     => 'Gestionnaire',
                        'admin'            => 'Administrateur',
                        'chef_service'     => 'Chef de Service',
                        'chef_subdivision' => 'Chef de Subdivision',
                        'chef_section'     => 'Chef de Section',
                    ];
                @endphp
                <span class="role-badge role-{{ $r }}">
                    {{ $roleIcons[$r] ?? '' }} {{ $roleTexts[$r] ?? strtoupper($r) }}
                </span>
            </td>
            <td>{{ $user->created_at?->format('d/m/Y') }}</td>
            <td style="white-space:nowrap;">
                <a href="{{ route('admin.utilisateurs.edit', $user->id) }}" class="btn-admin btn-warning-a">✏️ Modifier</a>
                <form method="POST" action="{{ route('admin.utilisateurs.destroy', $user->id) }}"
                      style="display:inline;" onsubmit="return confirm('Supprimer cet utilisateur ?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn-admin btn-danger-a">🗑️ Supprimer</button>
                </form>
            </td>
        </tr>
        @endforeach
        </tbody>
    </table>
    @else
    <p style="color:#888; padding:12px 0;">Aucun utilisateur enregistré.</p>
    @endif
</div>
@endsection
