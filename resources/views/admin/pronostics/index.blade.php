@extends('admin.layout')

@section('content')
<h1>Pronostics</h1>
<p style="color: #6b756f; margin-top: -12px;">Matchs et probabilités affichés sur la page d'accueil</p>
<a href="/{{ config('app.admin_path') }}/pronostics/create" style="display: inline-block; background: #16201a; color: white; padding: 12px 24px; text-decoration: none; margin-bottom: 24px; border-radius: 6px;">Ajouter un pronostic</a>

<table style="width: 100%; border-collapse: collapse; background: white;">
    <thead>
        <tr style="background: #f6f8f6;">
            <th style="padding: 12px; text-align: left;">Match</th>
            <th style="padding: 12px; text-align: left;">Sport</th>
            <th style="padding: 12px; text-align: left;">Date</th>
            <th style="padding: 12px; text-align: left;">Pronostic</th>
            <th style="padding: 12px; text-align: left;">Résultat</th>
            <th style="padding: 12px; text-align: left;">Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($pronostics as $pronostic)
        <tr>
            <td style="padding: 12px; border-bottom: 1px solid #e4e8e5; font-weight: 600;">{{ $pronostic->home_team }} — {{ $pronostic->away_team }}</td>
            <td style="padding: 12px; border-bottom: 1px solid #e4e8e5;">{{ $pronostic->sport }}</td>
            <td style="padding: 12px; border-bottom: 1px solid #e4e8e5;">{{ $pronostic->match_at->format('d/m/Y H:i') }}</td>
            <td style="padding: 12px; border-bottom: 1px solid #e4e8e5;">{{ $pronostic->home_pct }} % / {{ $pronostic->draw_pct }} % / {{ $pronostic->away_pct }} %</td>
            <td style="padding: 12px; border-bottom: 1px solid #e4e8e5;">
                @if($pronostic->is_correct === null) En attente
                @elseif($pronostic->is_correct) Réussi
                @else Raté
                @endif
            </td>
            <td style="padding: 12px; border-bottom: 1px solid #e4e8e5;">
                <a href="/{{ config('app.admin_path') }}/pronostics/{{ $pronostic->id }}/edit" style="color: #16201a; margin-right: 16px;">Modifier</a>
                <form method="POST" action="/{{ config('app.admin_path') }}/pronostics/{{ $pronostic->id }}" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" style="background: none; border: none; color: #c8202f; cursor: pointer;">Supprimer</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="6" style="padding: 24px; text-align: center;">Aucun pronostic pour le moment</td>
        </tr>
        @endforelse
    </tbody>
</table>

<div style="margin-top: 16px;">{{ $pronostics->links() }}</div>
@endsection
