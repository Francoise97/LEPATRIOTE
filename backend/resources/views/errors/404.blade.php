<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <title>Page introuvable — {{ config('site.name') }}</title>
    @include('errors.partials.styles')
</head>
<body>
    @include('errors.partials.header')
        <div class="stage">
            <div class="icon-wrap" style="--accent:#0a7a3f;--soft:#eaf4ee;">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v15H6.5A2.5 2.5 0 0 0 4 20.5z"/>
                    <path d="M4 5.5v15"/>
                    <path d="M9 7.5h7M9 11h5"/>
                    <circle cx="17.5" cy="17.5" r="3.2" fill="#fff"/>
                    <path d="M20 20l2.2 2.2" stroke-width="2.2"/>
                </svg>
            </div>
        </div>
        <div class="code" aria-label="404">
            <span style="--i:0">4</span><span style="--i:1">0</span><span class="accent" style="--i:2">4</span>
        </div>
        <h1>Cette page s’est envolée</h1>
        <p class="lead">L’adresse que vous cherchez n’existe pas : l’article a peut-être été déplacé, la rubrique renommée, ou le lien mal recopié.</p>
        <p class="hint">Astuce : utilisez le menu « Autres » ou la page <a href="{{ url('/rubriques') }}" style="color:var(--green);font-weight:600;">Toutes les rubriques</a> pour retrouver un contenu.</p>
        <div class="actions">
            <a class="btn" href="{{ url('/') }}">Retour à l’accueil</a>
            <a class="btn btn-ghost" href="{{ url('/contact') }}">Nous signaler le lien</a>
        </div>
        <div class="meta">
            <span>Code : <strong>404</strong></span>
            <a href="{{ url('/rubriques') }}">Voir les rubriques →</a>
        </div>
</main>
</body>
</html>
