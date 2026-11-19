<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ \Illuminate\Support\Str::limit(strip_tags($offer->description), 160) }}">
    <title>{{ $offer->title }} - Le Patriote</title>
    <style>
        :root {
            --navy: #153e35;
            --navy-deep: #0e2b25;
            --red: #b83a36;
            --ink: #202824;
            --muted: #6f7772;
            --line: #e4e0d4;
            --paper: #f5f1e8;
            --white: #fff;
        }
        * { box-sizing: border-box; }
        body { margin: 0; background: var(--paper); color: var(--ink); font-family: 'Manrope', Inter, Arial, Helvetica, sans-serif; }
        a { color: inherit; }
        .container { width: min(900px, calc(100% - 40px)); margin: 0 auto; }
        .topbar { background: var(--navy-deep); color: #e2ddd0; font-size: 12px; }
        .topbar-inner { min-height: 34px; display: flex; justify-content: space-between; align-items: center; gap: 16px; }
        .topbar a, .topbar button { color: white; text-decoration: none; }
        .topbar form { display: inline; }
        .topbar button { padding: 0; border: 0; background: none; font: inherit; cursor: pointer; }
        .masthead { background: var(--white); }
        .masthead-inner { min-height: 94px; display: flex; align-items: center; justify-content: space-between; gap: 20px; }
        .brand img { display: block; width: auto; max-width: 240px; height: 72px; object-fit: contain; }
        .brand-text { color: var(--navy); font: 700 34px 'Source Serif 4', Georgia, 'Times New Roman', serif; text-decoration: none; }
        .masthead-note { color: var(--muted); font: italic 15px 'Source Serif 4', Georgia, 'Times New Roman', serif; }
        .category-nav { position: sticky; top: 0; z-index: 4; background: linear-gradient(180deg, #1a4a3f, var(--navy)); box-shadow: 0 6px 20px #0c262026; }
        .category-nav-inner { min-height: 47px; display: flex; align-items: center; gap: 25px; overflow-x: auto; scrollbar-width: thin; }
        .category-nav a { flex: 0 0 auto; color: #f0ece1; font-family: 'Source Serif 4', Georgia, serif; font-size: 12.5px; font-weight: 600; letter-spacing: .06em; text-decoration: none; text-transform: uppercase; }
        .category-nav a:hover, .category-nav a.active { color: #d9b877; }
        main { padding: 28px 0 52px; }
        .back-link { display: inline-block; margin-bottom: 20px; color: var(--navy); font-size: 12px; font-weight: 700; text-decoration: none; }
        .back-link:hover { color: var(--red); }
        .offer-card { background: #fffdf9; padding: 38px 42px; border-radius: 12px; box-shadow: 0 4px 20px #153e3514; }
        .type-badge { display: inline-block; padding: 5px 12px; margin-bottom: 14px; border-radius: 4px; background: #f3e4e0; color: var(--red); font-size: 10px; font-weight: 800; letter-spacing: .08em; text-transform: uppercase; }
        .offer-card h1 { margin: 0 0 8px; color: var(--navy); font: 700 clamp(26px, 4.5vw, 36px)/1.25 'Source Serif 4', Georgia, 'Times New Roman', serif; }
        .company-line { margin: 0 0 22px; color: #5f6a63; font-size: 15px; font-weight: 700; }
        .meta-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 12px; margin-bottom: 26px; padding: 16px; border: 1px solid var(--line); background: #faf8f2; }
        .meta-item .label { display: block; margin-bottom: 4px; color: var(--muted); font-size: 10px; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; }
        .meta-item .value { color: var(--navy); font-size: 13px; font-weight: 700; }
        .offer-description { color: #3d4a44; font-size: 15px; line-height: 1.8; white-space: pre-line; }
        .apply-box { margin-top: 32px; padding: 26px 28px; border-left: 4px solid var(--gold); border-radius: 0 10px 10px 0; background: #faf8f2; }
        .apply-box h2 { margin: 0 0 10px; color: var(--navy); font-size: 18px; font-family: 'Source Serif 4', Georgia, serif; }
        .apply-box p { margin: 0 0 14px; color: #5f6a63; font-size: 14px; line-height: 1.6; }
        .apply-button { display: inline-block; padding: 12px 26px; background: var(--red); color: white; font-size: 13px; font-weight: 700; text-decoration: none; border-radius: 6px; }
        .apply-button:hover { background: #8f312d; }
        .related { margin-top: 44px; }
        .related h2 { margin: 0 0 18px; color: var(--navy); font: 700 22px 'Source Serif 4', Georgia, serif; }
        .related-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 18px; }
        .related-card { background: #fffdf9; padding: 20px; border-radius: 10px; box-shadow: 0 2px 10px #153e350c; transition: box-shadow .2s, transform .2s; }
        .related-card:hover { box-shadow: 0 8px 24px #153e3518; transform: translateY(-2px); }
        .related-card h3 { margin: 8px 0; color: var(--navy); font: 700 16px/1.35 'Source Serif 4', Georgia, serif; }
        .related-card h3 a { text-decoration: none; }
        .related-card h3 a:hover { color: var(--red); }
        .footer { margin-top: 10px; padding: 25px 0; background: var(--navy-deep); color: #ddd8c8; font-size: 12px; }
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
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;600;700;800&family=Source+Serif+4:opsz,wght@8..60,600;8..60,700&display=swap" rel="stylesheet">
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
