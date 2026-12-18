<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <title>Maintenance — {{ config('site.name') }}</title>
    @include('errors.partials.styles')
</head>
<body>
    @include('errors.partials.header')
        <div class="stage">
            <div class="icon-wrap" style="--accent:#b8860b;--soft:#faf3dd;">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14.7 6.3a4.5 4.5 0 0 0-6 6L3 18l3 3 5.7-5.7a4.5 4.5 0 0 0 6-6L14 13l-3-3 3.7-3.7z"/>
                </svg>
            </div>
        </div>
        <div class="code" aria-label="503">
            <span style="--i:0">5</span><span style="--i:1">0</span><span class="accent" style="--i:2">3</span>
        </div>
        <h1>Maintenance en cours</h1>
        <p class="lead">Le site est momentanément indisponible pendant une opération de maintenance. Nous revenons très vite.</p>
        <p class="hint">Merci de votre patience — vos favoris et articles seront de nouveau accessibles sous peu.</p>
        <div class="actions">
            <a class="btn" href="javascript:location.reload()">Vérifier à nouveau</a>
        </div>
        <div class="meta">
            <span>Code : <strong>503</strong></span>
            <a href="{{ url('/contact') }}">Suivre l’actualité sur nos réseaux →</a>
        </div>
</main>
</body>
</html>
