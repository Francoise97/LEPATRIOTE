@extends('admin.layout')

@section('content')
<h1>{{ $pronostic->exists ? 'Modifier le pronostic' : 'Ajouter un pronostic' }}</h1>

<form method="POST" action="{{ $pronostic->exists ? url(config('app.admin_path').'/pronostics/'.$pronostic->id) : url(config('app.admin_path').'/pronostics') }}" style="max-width: 640px; background: white; padding: 24px; border-radius: 8px;">
    @csrf
    @if($pronostic->exists) @method('PUT') @endif

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;">
        <div>
            <label for="home_team" style="display: block; margin-bottom: 6px; font-weight: 600;">Équipe / Candidat 1</label>
            <input type="text" id="home_team" name="home_team" value="{{ old('home_team', $pronostic->home_team) }}" required
                   style="width: 100%; padding: 10px; border: 1px solid #d4d0c8; border-radius: 6px;">
            @error('home_team')<p style="color: #c8202f; font-size: 13px; margin-top: 4px;">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="away_team" style="display: block; margin-bottom: 6px; font-weight: 600;">Équipe / Candidat 2</label>
            <input type="text" id="away_team" name="away_team" value="{{ old('away_team', $pronostic->away_team) }}" required
                   style="width: 100%; padding: 10px; border: 1px solid #d4d0c8; border-radius: 6px;">
            @error('away_team')<p style="color: #c8202f; font-size: 13px; margin-top: 4px;">{{ $message }}</p>@enderror
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;">
        <div>
            <label for="sport" style="display: block; margin-bottom: 6px; font-weight: 600;">Sport / Discipline</label>
            <input type="text" id="sport" name="sport" value="{{ old('sport', $pronostic->sport) }}" placeholder="Football, Basketball…" required
                   style="width: 100%; padding: 10px; border: 1px solid #d4d0c8; border-radius: 6px;">
            @error('sport')<p style="color: #c8202f; font-size: 13px; margin-top: 4px;">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="match_at" style="display: block; margin-bottom: 6px; font-weight: 600;">Date et heure du match</label>
            <input type="datetime-local" id="match_at" name="match_at" value="{{ old('match_at', $pronostic->match_at?->format('Y-m-d\TH:i')) }}" required
                   style="width: 100%; padding: 10px; border: 1px solid #d4d0c8; border-radius: 6px;">
            @error('match_at')<p style="color: #c8202f; font-size: 13px; margin-top: 4px;">{{ $message }}</p>@enderror
        </div>
    </div>

    <fieldset style="border: 1px solid #e4e8e5; border-radius: 8px; padding: 16px; margin: 0 0 16px;">
        <legend style="padding: 0 8px; font-weight: 600;">Probabilités (total = 100 %)</legend>
        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 16px;">
            <div>
                <label for="home_pct" style="display: block; margin-bottom: 6px; font-weight: 600;">Victoire {{ old('home_team', $pronostic->home_team ?: 'équipe 1') }}</label>
                <input type="number" id="home_pct" name="home_pct" value="{{ old('home_pct', $pronostic->home_pct) }}" min="0" max="100" required
                       style="width: 100%; padding: 10px; border: 1px solid #d4d0c8; border-radius: 6px;">
                @error('home_pct')<p style="color: #c8202f; font-size: 13px; margin-top: 4px;">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="draw_pct" style="display: block; margin-bottom: 6px; font-weight: 600;">Nul</label>
                <input type="number" id="draw_pct" name="draw_pct" value="{{ old('draw_pct', $pronostic->draw_pct) }}" min="0" max="100" required
                       style="width: 100%; padding: 10px; border: 1px solid #d4d0c8; border-radius: 6px;">
                @error('draw_pct')<p style="color: #c8202f; font-size: 13px; margin-top: 4px;">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="away_pct" style="display: block; margin-bottom: 6px; font-weight: 600;">Victoire {{ old('away_team', $pronostic->away_team ?: 'équipe 2') }}</label>
                <input type="number" id="away_pct" name="away_pct" value="{{ old('away_pct', $pronostic->away_pct) }}" min="0" max="100" required
                       style="width: 100%; padding: 10px; border: 1px solid #d4d0c8; border-radius: 6px;">
                @error('away_pct')<p style="color: #c8202f; font-size: 13px; margin-top: 4px;">{{ $message }}</p>@enderror
            </div>
        </div>
    </fieldset>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;">
        <div>
            <label for="home_form" style="display: block; margin-bottom: 6px; font-weight: 600;">Forme équipe 1</label>
            <input type="text" id="home_form" name="home_form" value="{{ old('home_form', $pronostic->home_form) }}" placeholder="VVNVD" maxlength="12"
                   style="width: 100%; padding: 10px; border: 1px solid #d4d0c8; border-radius: 6px;">
            <p style="color: #6b756f; font-size: 12px; margin-top: 4px;">V = victoire, N = nul, D = défaite.</p>
            @error('home_form')<p style="color: #c8202f; font-size: 13px; margin-top: 4px;">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="away_form" style="display: block; margin-bottom: 6px; font-weight: 600;">Forme équipe 2</label>
            <input type="text" id="away_form" name="away_form" value="{{ old('away_form', $pronostic->away_form) }}" placeholder="VDVNN" maxlength="12"
                   style="width: 100%; padding: 10px; border: 1px solid #d4d0c8; border-radius: 6px;">
            @error('away_form')<p style="color: #c8202f; font-size: 13px; margin-top: 4px;">{{ $message }}</p>@enderror
        </div>
    </div>

    <div style="margin-bottom: 16px;">
        <label for="analysis_url" style="display: block; margin-bottom: 6px; font-weight: 600;">Lien de l’analyse (optionnel)</label>
        <input type="url" id="analysis_url" name="analysis_url" value="{{ old('analysis_url', $pronostic->analysis_url) }}"
               style="width: 100%; padding: 10px; border: 1px solid #d4d0c8; border-radius: 6px;">
        @error('analysis_url')<p style="color: #c8202f; font-size: 13px; margin-top: 4px;">{{ $message }}</p>@enderror
    </div>

    <div style="margin-bottom: 20px;">
        <label for="result" style="display: block; margin-bottom: 6px; font-weight: 600;">Résultat du pronostic</label>
        <select id="result" name="result" style="padding: 10px; border: 1px solid #d4d0c8; border-radius: 6px;">
            @php($currentResult = old('result', $pronostic->exists ? ($pronostic->is_correct === null ? 'pending' : ($pronostic->is_correct ? 'won' : 'lost')) : 'pending'))
            <option value="pending" @selected($currentResult === 'pending')>En attente</option>
            <option value="won" @selected($currentResult === 'won')>Réussi</option>
            <option value="lost" @selected($currentResult === 'lost')>Raté</option>
        </select>
        <p style="color: #6b756f; font-size: 12px; margin-top: 4px;">Sert au calcul de la fiabilité affichée sur le site.</p>
        @error('result')<p style="color: #c8202f; font-size: 13px; margin-top: 4px;">{{ $message }}</p>@enderror
    </div>

    <button type="submit" style="background: #16201a; color: white; padding: 12px 24px; border: none; border-radius: 6px; cursor: pointer;">
        {{ $pronostic->exists ? 'Enregistrer' : 'Publier' }}
    </button>
    <a href="{{ url(config('app.admin_path').'/pronostics') }}" style="margin-left: 12px; color: #16201a;">Annuler</a>
</form>
@endsection
