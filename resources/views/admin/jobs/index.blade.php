@extends('admin.layout')

@section('content')
<h1>Emplois &amp; Stages</h1>
<p style="color: #6b756f; margin-top: -12px;">Offres publiées sur la page publique /emplois</p>
<div style="display:flex;gap:12px;align-items:center;margin-bottom:24px;flex-wrap:wrap;">
    <a href="/{{ config('app.admin_path') }}/jobs/create" style="display: inline-block; background: #16201a; color: white; padding: 12px 24px; text-decoration: none; border-radius: 6px;">Ajouter une offre</a>
    <a href="{{ route('admin.jobs.export') }}" style="display: inline-block; background: #fff; color: #16201a; padding: 12px 20px; text-decoration: none; border: 1px solid #d5ddd8; border-radius: 6px; font-weight: 600;">Exporter CSV</a>
</div>

<table style="width: 100%; border-collapse: collapse; background: white;">
    <thead>
        <tr style="background: #f6f8f6;">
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
            <td style="padding: 12px; border-bottom: 1px solid #e4e8e5; font-weight: 600;">{{ $offer->title }}</td>
            <td style="padding: 12px; border-bottom: 1px solid #e4e8e5;">{{ $offer->typeLabel() }}</td>
            <td style="padding: 12px; border-bottom: 1px solid #e4e8e5;">{{ $offer->company }}</td>
            <td style="padding: 12px; border-bottom: 1px solid #e4e8e5;">{{ $offer->location ?? '—' }}</td>
            <td style="padding: 12px; border-bottom: 1px solid #e4e8e5;">{{ $offer->deadline?->format('d/m/Y') ?? '—' }}</td>
            <td style="padding: 12px; border-bottom: 1px solid #e4e8e5;">
                @if($offer->status === 'pending')
                    <span style="background: #fdf0d5; color: #8a5a00; padding: 3px 10px; border-radius: 999px; font-size: 12px; font-weight: 700;">En attente</span>
                @else
                    {{ $offer->is_active ? 'Active' : 'Inactive' }}
                @endif
            </td>
            <td style="padding: 12px; border-bottom: 1px solid #e4e8e5;">
                <a href="/{{ config('app.admin_path') }}/jobs/{{ $offer->id }}/edit" style="color: #16201a; margin-right: 16px;">Modifier</a>
                <form method="POST" action="/{{ config('app.admin_path') }}/jobs/{{ $offer->id }}" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" style="background: none; border: none; color: #c8202f; cursor: pointer;">Supprimer</button>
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
