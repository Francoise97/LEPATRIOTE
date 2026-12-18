<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <title>Accès refusé — {{ config('site.name') }}</title>
    @include('errors.partials.styles')
</head>
<body>
    @include('errors.partials.header')
        <div class="stage">
            <div class="icon-wrap" style="--accent:#0a7a3f;--soft:#eaf4ee;">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="4.5" y="10.5" width="15" height="10" rx="2"/>
                    <path d="M8 10.5V7.5a4 4 0 0 1 8 0v3"/>
                    <circle cx="12" cy="15.5" r="1.6" fill="currentColor" stroke="none"/>
                </svg>
            </div>
        </div>
        <div class="code" aria-label="403">
            <span style="--i:0">4</span><span style="--i:1">0</span><span class="accent" style="--i:2">3</span>
        </div>
        <h1>Accès refusé</h1>
        <p class="lead">Cette page est réservée : vous devez être connecté avec un compte autorisé pour la consulter.</p>
        <p class="hint">Si vous pensez qu’il s’agit d’une erreur, vérifiez que vous êtes bien connecté ou contactez la rédaction.</p>
        <div class="actions">
            <a class="btn" href="{{ url('/') }}">Retour à l’accueil</a>
            <a class="btn btn-ghost" href="{{ url('/contact') }}">Demander un accès</a>
        </div>
        <div class="meta">
            <span>Code : <strong>403</strong></span>
            <a href="{{ url('/login') }}">Se connecter →</a>
        </div>
</main>
</body>
</html>
