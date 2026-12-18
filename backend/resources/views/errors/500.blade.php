<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <title>Erreur serveur — {{ config('site.name') }}</title>
    @include('errors.partials.styles')
</head>
<body>
    @include('errors.partials.header')
        <div class="stage">
            <div class="icon-wrap" style="--accent:#c8202f;--soft:#f9e9ea;">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 3 2.5 20h19L12 3z"/>
                    <path d="M12 9.5v4.5"/>
                    <circle cx="12" cy="17" r=".4" fill="currentColor"/>
                </svg>
            </div>
        </div>
        <div class="code" aria-label="500">
            <span style="--i:0">5</span><span style="--i:1">0</span><span class="accent" style="--i:2">0</span>
        </div>
        <h1>Un dysfonctionnement technique</h1>
        <p class="lead">Le serveur a rencontré un problème inattendu. Notre équipe technique a été notifiée et travaille à rétablir le service.</p>
        <p class="hint">La plupart des pages restent accessibles — réessayez dans quelques instants.</p>
        <div class="actions">
            <a class="btn" href="{{ url('/') }}">Retour à l’accueil</a>
            <a class="btn btn-ghost" href="javascript:location.reload()">Réessayer</a>
        </div>
        <div class="meta">
            <span>Code : <strong>500</strong></span>
            <a href="{{ url('/contact') }}">Contacter la rédaction →</a>
        </div>
</main>
</body>
</html>
