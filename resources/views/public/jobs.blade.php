<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Emplois, stages, alternances et offres d'emploi au Togo - Le Patriote.">
    <title>Emplois &amp; Stages - Le Patriote</title>
    <style>
        @include('public.partials.chrome-styles')
        :root {
            color-scheme: light;
            --green: #0a7a3f;
            --green-dark: #075c30;
            --green-soft: #eaf4ee;
            --green-deep: #0f2a1c;
            --red: #c8202f;
            --red-dark: #a21826;
            --ink: #16201a;
            --text: #2f3a33;
            --muted: #6b756f;
            --line: #e4e8e5;
            --bg: #fff;
            --alt: #f6f8f6;
            --paper: #fff;
            --white: #fff;
            --canvas: #f6f8f6;
            --navy: var(--ink);
            --navy-deep: var(--green-deep);
            --navy-soft: var(--green-dark);
            --gold: var(--green);
            --gold-soft: #3cb878;
            --serif: 'Merriweather', Georgia, 'Times New Roman', serif;
            --sans: 'Source Sans 3', Arial, sans-serif;
            --radius: 14px;
            --shadow-sm: 0 1px 2px rgba(16,32,24,.05), 0 10px 30px rgba(16,32,24,.07);
            --shadow-md: var(--shadow-sm);
            --shadow-lg: var(--shadow-sm);
            --ease: cubic-bezier(.22,.61,.36,1);
        }
        * { box-sizing: border-box; }
        body { margin: 0; background: var(--paper); color: var(--ink); font-family: var(--sans); }
        a { color: inherit; }
        .container { width: min(1180px, calc(100% - 40px)); margin: 0 auto; }
        .topbar { background: var(--navy-deep); color: #dfe4df; font-size: 12px; }
        .topbar-inner { min-height: 34px; display: flex; justify-content: space-between; align-items: center; gap: 16px; }
        .topbar a, .topbar button { color: white; text-decoration: none; }
        .topbar form { display: inline; }
        .topbar button { padding: 0; border: 0; background: none; font: inherit; cursor: pointer; }
        .masthead { background: var(--white); }
        .masthead-inner { min-height: 94px; display: flex; align-items: center; justify-content: space-between; gap: 20px; }
        .brand img { display: block; width: auto; max-width: 240px; height: 72px; object-fit: contain; }
        .brand-text { color: var(--navy); font: 700 34px var(--serif); text-decoration: none; }
        .masthead-note { color: var(--muted); font: italic 15px var(--serif); }
        .category-nav { position: sticky; top: 0; z-index: 4; background: linear-gradient(180deg, #1d2b24, var(--navy)); box-shadow: 0 6px 20px #0f2a1c26; }
        .category-nav-inner { min-height: 47px; display: flex; align-items: center; gap: 25px; overflow-x: auto; scrollbar-width: thin; }
        .category-nav a { flex: 0 0 auto; color: #f0ece1; font-family: var(--serif); font-size: 12.5px; font-weight: 600; letter-spacing: .06em; text-decoration: none; text-transform: uppercase; }
        .category-nav a:hover, .category-nav a.active { color: #3cb878; }
        main { padding: 28px 0 52px; }
        .back-link { display: inline-block; margin-bottom: 20px; color: var(--navy); font-size: 12px; font-weight: 700; text-decoration: none; }
        .back-link:hover { color: var(--red); }
        .category-heading { margin-bottom: 30px; padding: 26px 30px; border-left: 4px solid var(--gold); border-radius: 0 10px 10px 0; background: #ffffff; box-shadow: 0 2px 10px #153e350c; }
        .category-heading p { margin: 0 0 8px; color: var(--red); font-size: 10px; font-weight: 700; letter-spacing: .16em; text-transform: uppercase; }
        .category-heading h1 { margin: 0; color: var(--navy); font: 700 clamp(32px, 5vw, 46px) var(--serif); letter-spacing: -.01em; }
        .type-filters { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 24px; }
        .type-filters a { padding: 8px 16px; border: 1px solid var(--line); background: white; color: var(--navy); font-size: 12px; font-weight: 700; text-decoration: none; border-radius: 20px; }
        .type-filters a.active, .type-filters a:hover { border-color: var(--green); background: var(--green); color: white; }
        .article-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 22px; }
        .article-card { overflow: hidden; background: #ffffff; border-radius: 20px; box-shadow: 0 1px 2px #16201a10, 0 2px 8px #16201a08; transition: box-shadow .25s, transform .25s; }
        .article-card:hover { box-shadow: 0 10px 30px #16201a1c; transform: translateY(-3px); }
        .article-content { padding: 18px 20px 21px; }
        .type-badge { display: inline-block; padding: 4px 10px; margin-bottom: 10px; border-radius: 4px; background: #fdecee; color: var(--red); font-size: 10px; font-weight: 800; letter-spacing: .07em; text-transform: uppercase; }
        .article-content h2 { margin: 9px 0; color: var(--navy); font: 700 19px/1.3 var(--serif); }
        .article-content h2 a { text-decoration: none; }
        .article-content h2 a:hover { color: var(--red); }
        .company { margin: 0 0 8px; color: #6b756f; font-size: 13px; font-weight: 700; }
        .excerpt { margin: 0 0 13px; color: #6b756f; font-size: 13px; line-height: 1.6; }
        .meta { color: var(--muted); font-size: 11px; }
        .empty-state { padding: 30px; background: white; color: var(--muted); text-align: center; }
        .pagination { display: flex; justify-content: center; margin-top: 30px; }
        .pagination nav { display: flex; justify-content: center; }
        .pagination nav > div { display: flex; flex-wrap: wrap; gap: 5px; }
        .pagination a, .pagination span[aria-current] > span, .pagination button {
            display: inline-flex; min-width: 38px; min-height: 38px; align-items: center; justify-content: center;
            padding: 7px 11px; border: 1px solid var(--line); background: white; color: var(--navy); font-size: 12px; text-decoration: none;
        }
        .pagination a:hover { border-color: var(--green); }
        .pagination span[aria-current] > span { border-color: var(--green); background: var(--green); color: white; }
        .footer { margin-top: 10px; padding: 25px 0; background: var(--navy-deep); color: #d5ddd8; font-size: 12px; }
        .footer p { margin: 0; }
        @media (max-width: 800px) { .article-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        @media (max-width: 540px) {
            .container { width: calc(100% - 28px); }
            .masthead-inner { min-height: 78px; }
            .brand img { max-width: 190px; height: 64px; }
            .masthead-note { display: none; }
            .category-nav-inner { min-height: 44px; gap: 20px; }
            main { padding-top: 20px; }
            .category-heading { padding: 19px; }
            .article-grid { grid-template-columns: 1fr; }
        }
    </style>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@700;900&family=Source+Sans+3:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body>
        @include('public.partials.header')

    <main class="container">
        <a href="{{ route('home') }}" class="back-link">← Retour à l’accueil</a>
        <header class="category-heading">
            <p>Petites annonces &amp; recrutement</p>
            <h1>Emplois &amp; Stages</h1>
        </header>

        <div class="type-filters">
            <a href="{{ route('jobs.index') }}" class="{{ !$selectedType ? 'active' : '' }}">Toutes</a>
            @foreach($types as $value => $label)
                <a href="{{ route('jobs.index', ['type' => $value]) }}" class="{{ $selectedType === $value ? 'active' : '' }}">{{ $label }}s</a>
            @endforeach
        </div>

        @if($offers->isNotEmpty())
            <section class="article-grid" aria-label="Offres d'emploi et de stage">
                @foreach($offers as $offer)
                    <article class="article-card">
                        <div class="article-content">
                            <span class="type-badge">{{ $offer->typeLabel() }}</span>
                            <h2><a href="{{ route('jobs.show', $offer->slug) }}">{{ $offer->title }}</a></h2>
                            <p class="company">{{ $offer->company }}@if($offer->location) · {{ $offer->location }}@endif</p>
                            <p class="excerpt">{{ \Illuminate\Support\Str::limit(strip_tags($offer->description), 160) }}</p>
                            <div class="meta">
                                @if($offer->deadline)
                                    Candidature avant le {{ $offer->deadline->translatedFormat('d F Y') }}
                                @else
                                    {{ $offer->created_at->translatedFormat('d F Y') }}
                                @endif
                            </div>
                        </div>
                    </article>
                @endforeach
            </section>
            @if($offers->hasPages())
                <nav class="pagination" aria-label="Pagination">
                    {{ $offers->links() }}
                </nav>
            @endif
        @else
            <div class="empty-state">Aucune offre n’est publiée pour le moment. Revenez bientôt.</div>
        @endif
    </main>

        @include('public.partials.footer')

</body>
</html>
