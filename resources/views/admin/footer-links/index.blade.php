@extends('admin.layout')

@section('title', 'Liens du pied de page')

@section('content')
<h1>Liens du pied de page</h1>
<p style="color: #6b756f; margin-top: -12px;">Réseaux sociaux et liens externes affichés dans la colonne « Liens &amp; réseaux » du footer.</p>
<a href="/{{ config('app.admin_path') }}/footer-links/create" style="display: inline-block; background: #16201a; color: white; padding: 12px 24px; text-decoration: none; margin-bottom: 24px; border-radius: 6px;">Ajouter un lien</a>

@if(session('success'))
    <div style="padding:12px 16px;margin-bottom:16px;background:#e8f4ec;color:#1d6b3a;border-radius:8px;">{{ session('success') }}</div>
@endif

<table style="width: 100%; border-collapse: collapse; background: white;">
    <thead>
        <tr style="background: #f6f8f6;">
            <th style="padding: 12px; text-align: left;">Libellé</th>
            <th style="padding: 12px; text-align: left;">URL</th>
            <th style="padding: 12px; text-align: left;">Icône</th>
            <th style="padding: 12px; text-align: left;">Nouvel onglet</th>
            <th style="padding: 12px; text-align: left;">Ordre</th>
            <th style="padding: 12px; text-align: left;">Statut</th>
            <th style="padding: 12px; text-align: left;">Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($links as $link)
        <tr>
            <td style="padding: 12px; border-bottom: 1px solid #e4e8e5; font-weight: 600;">
                @if($link->icon)<span class="material-icons" style="font-size:16px;vertical-align:-3px;">{{ $link->icon }}</span> @endif
                {{ $link->label }}
            </td>
            <td style="padding: 12px; border-bottom: 1px solid #e4e8e5; max-width: 260px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;" title="{{ $link->url }}">{{ $link->url }}</td>
            <td style="padding: 12px; border-bottom: 1px solid #e4e8e5;">{{ $link->icon ?: '—' }}</td>
            <td style="padding: 12px; border-bottom: 1px solid #e4e8e5;">{{ $link->opens_new_tab ? 'Oui' : 'Non' }}</td>
            <td style="padding: 12px; border-bottom: 1px solid #e4e8e5;">{{ $link->sort_order }}</td>
            <td style="padding: 12px; border-bottom: 1px solid #e4e8e5;">
                @if($link->is_active)
                    <span style="background: #e8f4ec; color: #1d6b3a; padding: 3px 10px; border-radius: 999px; font-size: 12px; font-weight: 700;">Actif</span>
                @else
                    <span style="background: #f1f2f0; color: #6b756f; padding: 3px 10px; border-radius: 999px; font-size: 12px; font-weight: 700;">Masqué</span>
                @endif
            </td>
            <td style="padding: 12px; border-bottom: 1px solid #e4e8e5;">
                <a href="/{{ config('app.admin_path') }}/footer-links/{{ $link->id }}/edit" style="color: #16201a; margin-right: 16px;">Modifier</a>
                <form method="POST" action="/{{ config('app.admin_path') }}/footer-links/{{ $link->id }}" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" style="background: none; border: none; color: #c8202f; cursor: pointer;">Supprimer</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="7" style="padding: 24px; text-align: center;">Aucun lien pour le moment — ajoutez vos réseaux sociaux ou liens partenaires.</td>
        </tr>
        @endforelse
    </tbody>
</table>

<div style="margin-top: 16px;">{{ $links->links() }}</div>
@endsection
