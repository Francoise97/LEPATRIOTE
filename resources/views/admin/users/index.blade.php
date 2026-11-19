@extends('admin.layout')

@section('content')
<h1>Utilisateurs</h1>
<a href="/admin/users/create" style="display: inline-block; background: #153e35; color: white; padding: 12px 24px; text-decoration: none; margin-bottom: 24px; border-radius: 6px;">Créer un utilisateur</a>

<table style="width: 100%; border-collapse: collapse; background: white;">
    <thead>
        <tr style="background: #f7f5ee;">
            <th style="padding: 12px; text-align: left;">Nom</th>
            <th style="padding: 12px; text-align: left;">Email</th>
            <th style="padding: 12px; text-align: left;">Rôle</th>
            <th style="padding: 12px; text-align: left;">Statut</th>
            <th style="padding: 12px; text-align: left;">Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($users as $user)
        <tr>
            <td style="padding: 12px; border-bottom: 1px solid #e4e0d4;">{{ $user->name }}</td>
            <td style="padding: 12px; border-bottom: 1px solid #e4e0d4;">{{ $user->email }}</td>
            <td style="padding: 12px; border-bottom: 1px solid #e4e0d4;">{{ $user->role }}</td>
            <td style="padding: 12px; border-bottom: 1px solid #e4e0d4;">{{ $user->is_active ? 'Actif' : 'Inactif' }}</td>
            <td style="padding: 12px; border-bottom: 1px solid #e4e0d4;">
                <a href="/admin/users/{{ $user->id }}/edit" style="color: #153e35; margin-right: 16px;">Modifier</a>
                @if($user->id !== auth()->id())
                <form method="POST" action="/admin/users/{{ $user->id }}" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" style="background: none; border: none; color: #b83a36; cursor: pointer;">Supprimer</button>
                </form>
                @endif
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="5" style="padding: 24px; text-align: center;">Aucun utilisateur</td>
        </tr>
        @endforelse
    </tbody>
</table>

<div style="margin-top: 16px;">{{ $users->links() }}</div>
@endsection
