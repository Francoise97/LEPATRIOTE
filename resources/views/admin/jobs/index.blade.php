@extends('admin.layout')

@section('content')
<h1>Emplois &amp; Stages</h1>
<p style="color: #6f7772; margin-top: -12px;">Offres publiées sur la page publique /emplois</p>
<a href="/admin/jobs/create" style="display: inline-block; background: #153e35; color: white; padding: 12px 24px; text-decoration: none; margin-bottom: 24px; border-radius: 6px;">Ajouter une offre</a>

<table style="width: 100%; border-collapse: collapse; background: white;">
    <thead>
        <tr style="background: #f7f5ee;">
            <th style="padding: 12px; text-align: left;">Titre</th>
            <th style="padding: 12px; text-align: left;">Type</th>
            <th style="padding: 12px; text-align: left;">Entreprise</th>
            <th style="padding: 12px; text-align: left;">Lieu</th>
            <th style="padding: 12px; text-align: left;">Date limite</th>
            <th style="padding: 12px; text-align: left;">Statut</th>
            <th style="padding: 12px; text-align: left;">Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($offers as $offer)
        <tr>
            <td style="padding: 12px; border-bottom: 1px solid #e4e0d4; font-weight: 600;">{{ $offer->title }}</td>
            <td style="padding: 12px; border-bottom: 1px solid #e4e0d4;">{{ $offer->typeLabel() }}</td>
            <td style="padding: 12px; border-bottom: 1px solid #e4e0d4;">{{ $offer->company }}</td>
            <td style="padding: 12px; border-bottom: 1px solid #e4e0d4;">{{ $offer->location ?? '—' }}</td>
            <td style="padding: 12px; border-bottom: 1px solid #e4e0d4;">{{ $offer->deadline?->format('d/m/Y') ?? '—' }}</td>
            <td style="padding: 12px; border-bottom: 1px solid #e4e0d4;">{{ $offer->is_active ? 'Active' : 'Inactive' }}</td>
            <td style="padding: 12px; border-bottom: 1px solid #e4e0d4;">
                <a href="/admin/jobs/{{ $offer->id }}/edit" style="color: #153e35; margin-right: 16px;">Modifier</a>
                <form method="POST" action="/admin/jobs/{{ $offer->id }}" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" style="background: none; border: none; color: #b83a36; cursor: pointer;">Supprimer</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="7" style="padding: 24px; text-align: center;">Aucune offre pour le moment</td>
        </tr>
        @endforelse
    </tbody>
</table>

<div style="margin-top: 16px;">{{ $offers->links() }}</div>
@endsection
