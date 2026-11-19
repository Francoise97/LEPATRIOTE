<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ \Illuminate\Support\Str::limit(strip_tags($offer->description), 160) }}">
    <title>{{ $offer->title }} - Le Patriote</title>
    <style>
        :root {
            --navy: #102b4e;
            --navy-deep: #091b31;
            --red: #a51d35;
            --ink: #202b39;
            --muted: #748093;
            --line: #e2e6eb;
            --paper: #f5f6f8;
            --white: #fff;
        }
        * { box-sizing: border-box; }
        body { margin: 0; background: var(--paper); color: var(--ink); font-family: Arial, Helvetica, sans-serif; }
        a { color: inherit; }
        .container { width: min(900px, calc(100% - 40px)); margin: 0 auto; }
        .topbar { background: var(--navy-deep); color: #d7dfeb; font-size: 12px; }
        .topbar-inner { min-height: 34px; display: flex; justify-content: space-between; align-items: center; gap: 16px; }
        .topbar a, .topbar button { color: white; text-decoration: none; }
        .topbar form { display: inline; }
        .topbar button { padding: 0; border: 0; background: none; font: inherit; cursor: pointer; }
        .masthead { background: var(--white); }
        .masthead-inner { min-height: 94px; display: flex; align-items: center; justify-content: space-between; gap: 20px; }
        .brand img { display: block; width: auto; max-width: 240px; height: 72px; object-fit: contain; }
        .brand-text { color: var(--navy); font: 700 34px Georgia, 'Times New Roman', serif; text-decoration: none; }
        .masthead-note { color: var(--muted); font: italic 15px Georgia, 'Times New Roman', serif; }
        .category-nav { position: sticky; top: 0; z-index: 4; background: var(--navy); box-shadow: 0 3px 12px #0a1d3520; }
        .category-nav-inner { min-height: 47px; display: flex; align-items: center; gap: 25px; overflow-x: auto; scrollbar-width: thin; }
        .category-nav a { flex: 0 0 auto; color: white; font-size: 11px; font-weight: 700; letter-spacing: .07em; text-decoration: none; text-transform: uppercase; }
        .category-nav a:hover, .category-nav a.active { color: #ffd27b; }
        main { padding: 28px 0 52px; }
        .back-link { display: inline-block; margin-bottom: 20px; color: var(--navy); font-size: 12px; font-weight: 700; text-decoration: none; }
        .back-link:hover { color: var(--red); }
        .offer-card { background: white; padding: 34px 38px; }
        .type-badge { display: inline-block; padding: 5px 12px; margin-bottom: 14px; border-radius: 4px; background: #f3e7ea; color: var(--red); font-size: 10px; font-weight: 800; letter-spacing: .08em; text-transform: uppercase; }
        .offer-card h1 { margin: 0 0 8px; color: var(--navy); font: 700 clamp(26px, 4.5vw, 36px)/1.25 Georgia, 'Times New Roman', serif; }
        .company-line { margin: 0 0 22px; color: #586477; font-size: 15px; font-weight: 700; }
        .meta-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 12px; margin-bottom: 26px; padding: 16px; border: 1px solid var(--line); background: #fafbfc; }
        .meta-item .label { display: block; margin-bottom: 4px; color: var(--muted); font-size: 10px; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; }
        .meta-item .value { color: var(--navy); font-size: 13px; font-weight: 700; }
        .offer-description { color: #39485c; font-size: 15px; line-height: 1.8; white-space: pre-line; }
        .apply-box { margin-top: 30px; padding: 24px; border-left: 4px solid var(--red); background: #fafbfc; }
        .apply-box h2 { margin: 0 0 10px; color: var(--navy); font-size: 18px; font-family: Georgia, serif; }
        .apply-box p { margin: 0 0 14px; color: #586477; font-size: 14px; line-height: 1.6; }
        .apply-button { display: inline-block; padding: 12px 26px; background: var(--red); color: white; font-size: 13px; font-weight: 700; text-decoration: none; border-radius: 6px; }
        .apply-button:hover { background: #8c182b; }
        .related { margin-top: 44px; }
        .related h2 { margin: 0 0 18px; color: var(--navy); font: 700 22px Georgia, serif; }
        .related-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 18px; }
        .related-card { background: white; padding: 18px; }
        .related-card h3 { margin: 8px 0; color: var(--navy); font: 700 16px/1.35 Georgia, serif; }
        .related-card h3 a { text-decoration: none; }
        .related-card h3 a:hover { color: var(--red); }
        .footer { margin-top: 10px; padding: 25px 0; background: var(--navy-deep); color: #d1d9e3; font-size: 12px; }
        .footer p { margin: 0; }
        @media (max-width: 700px) {
            .container { width: calc(100% - 28px); }
            .masthead-inner { min-height: 78px; }
            .brand img { max-width: 190px; height: 64px; }
            .masthead-note { display: none; }
            .category-nav-inner { min-height: 44px; gap: 20px; }
            .offer-card { padding: 24px 20px; }
            .related-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <header>
        <div class="topbar">
            <div class="container topbar-inner">
                <span>{{ now()->translatedFormat('l d F Y') }}</span>
                <span>
                    @auth
                        <a href="{{ url('/admin') }}">Administration</a>
                        <span aria-hidden="true"> · </span>
                        <form method="POST" action="{{ url('/logout') }}">
                            @csrf
                            <button type="submit">Déconnexion</button>
                        </form>
                    @else
                        <a href="{{ url('/login') }}">Connexion</a>
                    @endauth
                </span>
            </div>
        </div>
        <div class="masthead">
            <div class="container masthead-inner">
                <a class="brand" href="{{ route('home') }}" aria-label="Le Patriote, accueil">
                    @if(file_exists(public_path('images/logo.png')))
                        <img src="{{ asset('images/logo.png') }}" alt="Le Patriote">
                    @else
                        <span class="brand-text">LE PATRIOTE</span>
                    @endif
                </a>
                <span class="masthead-note">L'actualité, au cœur de l'essentiel</span>
            </div>
        </div>
        <nav class="category-nav" aria-label="Rubriques">
            <div class="container category-nav-inner">
                <a href="{{ route('home') }}">Accueil</a>
                @foreach($categories as $navCategory)
                    <a href="{{ route('category.show', $navCategory->slug) }}">{{ $navCategory->name }}</a>
                @endforeach
                <a href="{{ route('jobs.index') }}" class="active">Emplois &amp; Stages</a>
            </div>
        </nav>
    </header>

    <main class="container">
        <a href="{{ route('jobs.index') }}" class="back-link">← Toutes les offres</a>
        <article class="offer-card">
            <span class="type-badge">{{ $offer->typeLabel() }}</span>
            <h1>{{ $offer->title }}</h1>
            <p class="company-line">{{ $offer->company }}@if($offer->location) — {{ $offer->location }}@endif</p>

            <div class="meta-grid">
                <div class="meta-item">
                    <span class="label">Type</span>
                    <span class="value">{{ $offer->typeLabel() }}</span>
                </div>
                @if($offer->location)
                <div class="meta-item">
                    <span class="label">Lieu</span>
                    <span class="value">{{ $offer->location }}</span>
                </div>
                @endif
                @if($offer->deadline)
                <div class="meta-item">
                    <span class="label">Date limite</span>
                    <span class="value">{{ $offer->deadline->translatedFormat('d F Y') }}</span>
                </div>
                @endif
                <div class="meta-item">
                    <span class="label">Publiée le</span>
                    <span class="value">{{ $offer->created_at->translatedFormat('d F Y') }}</span>
                </div>
            </div>

            <div class="offer-description">{{ $offer->description }}</div>

            @if($offer->contact_email || $offer->contact_url)
            <div class="apply-box">
                <h2>Candidater</h2>
                @if($offer->contact_email)
                    <p>Envoyez votre candidature à <strong>{{ $offer->contact_email }}</strong>.</p>
                @endif
                @if($offer->contact_url)
                    <a class="apply-button" href="{{ $offer->contact_url }}" target="_blank" rel="noopener noreferrer">Postuler en ligne</a>
                @endif
            </div>
            @endif
        </article>

        @if($relatedOffers->isNotEmpty())
        <section class="related">
            <h2>Offres similaires</h2>
            <div class="related-grid">
                @foreach($relatedOffers as $related)
                    <div class="related-card">
                        <span class="type-badge">{{ $related->typeLabel() }}</span>
                        <h3><a href="{{ route('jobs.show', $related->slug) }}">{{ $related->title }}</a></h3>
                        <p class="company-line" style="margin:0;">{{ $related->company }}</p>
                    </div>
                @endforeach
            </div>
        </section>
        @endif
    </main>

    <footer class="footer">
        <div class="container"><p>© {{ now()->year }} Le Patriote — Tous droits réservés.</p></div>
    </footer>
</body>
</html>
