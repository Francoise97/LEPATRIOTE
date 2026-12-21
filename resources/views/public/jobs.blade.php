<!DOCTYPE html>
<html lang="{{ str_replace("_", "-", app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @php
        $seoTitle = 'Emplois & Stages — '.config('site.name');
        $seoDescription = 'Emplois, stages, alternances, bourses et appels d’offres au Togo — '.config('site.name').'.';
    @endphp
    @include('public.partials.seo')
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
        main { padding: 28px 0 52px; }
        .back-link { display: inline-block; margin-bottom: 20px; color: var(--navy); font-size: 12px; font-weight: 700; text-decoration: none; }
        .back-link:hover { color: var(--red); }
        .category-heading { margin-bottom: 30px; padding: 26px 30px; border-left: 4px solid var(--green); border-radius: 20px; background: rgba(255,255,255,.74); -webkit-backdrop-filter: blur(8px); backdrop-filter: blur(8px); box-shadow: var(--sh, 0 10px 30px rgba(16,32,24,.07)); }
        .category-heading p { margin: 0 0 8px; color: var(--red); font-size: 10px; font-weight: 700; letter-spacing: .16em; text-transform: uppercase; }
        .category-heading h1 { margin: 0; color: var(--navy); font: 700 clamp(32px, 5vw, 46px) var(--serif); letter-spacing: -.01em; }
        .type-filters { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 24px; }
        .type-filters a { padding: 8px 18px; border: 1.5px solid var(--line); background: var(--bg); color: var(--ink); font-size: 13px; font-weight: 600; text-decoration: none; border-radius: 999px; transition: border-color .25s, color .25s, background .25s, transform .25s; }
        .type-filters a:hover { border-color: var(--green); color: var(--green); transform: translateY(-2px); }
        .type-filters a.active { border-color: var(--green); background: var(--green); color: #fff; }
        .article-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 22px; }
        .article-card { display: flex; flex-direction: column; border: 1px solid rgba(16,32,24,.07); border-radius: 20px; padding: 16px; background: rgba(255,255,255,.74); -webkit-backdrop-filter: blur(8px); backdrop-filter: blur(8px); box-shadow: var(--sh, 0 10px 30px rgba(16,32,24,.07)); transition: transform .3s var(--ease), box-shadow .3s, border-color .3s; }
        .article-card:hover { border-color: rgba(10,122,63,.35); box-shadow: 0 18px 40px rgba(10,122,63,.16); transform: translateY(-4px); }
        .article-content { display: flex; flex-direction: column; flex: 1; padding: 0; }
        .type-badge { display: inline-block; align-self: flex-start; padding: 4px 12px; margin-bottom: 10px; border-radius: 999px; background: var(--green-soft); color: var(--green); font-size: 10px; font-weight: 800; letter-spacing: .07em; text-transform: uppercase; }
        .article-content h2 { margin: 9px 0; color: var(--navy); font: 700 19px/1.3 var(--serif); }
        .article-content h2 a { text-decoration: none; }
        .article-content h2 a:hover { color: var(--red); }
        .company { margin: 0 0 8px; color: #6b756f; font-size: 13px; font-weight: 700; }
        .excerpt { margin: 0 0 13px; color: #6b756f; font-size: 13px; line-height: 1.6; }
        .meta { color: var(--muted); font-size: 11px; }
        .empty-state { padding: 30px; border: 1px dashed var(--line); border-radius: 16px; background: var(--alt); color: var(--muted); text-align: center; }
        .pagination { display: flex; justify-content: center; margin-top: 30px; }
        .pagination nav { display: flex; justify-content: center; }
        .pagination nav > div { display: flex; flex-wrap: wrap; gap: 5px; }
        .pagination a, .pagination span[aria-current] > span, .pagination button {
            display: inline-flex; min-width: 38px; min-height: 38px; align-items: center; justify-content: center;
            padding: 7px 11px; border: 1px solid var(--line); background: white; color: var(--navy); font-size: 12px; text-decoration: none;
        }
        .pagination a:hover { border-color: var(--green); }
        .pagination span[aria-current] > span { border-color: var(--green); background: var(--green); color: white; }
        @media (max-width: 800px) { .article-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        @media (max-width: 540px) {
            .container { width: calc(100% - 20px); max-width: 100%; }
            main { padding: 20px 0 40px; }
            .category-heading { padding: 16px; }
            .category-heading h1 { font-size: 26px; word-wrap: break-word; overflow-wrap: break-word; }
            .article-grid { grid-template-columns: 1fr; }
            .type-filters a { font-size: 12px; padding: 7px 14px; }
        }
        @media (max-width: 380px) {
            .category-heading h1 { font-size: 22px; }
            .article-content h2 { font-size: 16px; }
        }
    </style>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@700;900&family=Source+Sans+3:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body>
        @include('public.partials.header')

    <main class="container" id="contenu">
        <a href="{{ route('home') }}" class="back-link"><span class="material-icons" aria-hidden="true" style="font-size:16px;vertical-align:-3px;">arrow_back</span> Retour à l’accueil</a>
        <header class="category-heading">
            <p>Petites annonces &amp; recrutement</p>
            <h1>Emplois &amp; Stages</h1>
        </header>

        @if(session('success'))
            <p class="flash-ok" role="status" style="padding: 14px 18px; margin-bottom: 22px; border: 1px solid #bfe6cf; border-radius: 14px; background: var(--green-soft); color: var(--green-dark); font-size: 14px; font-weight: 600;">{{ session('success') }}</p>
        @endif

        <div class="type-filters">
            <a href="{{ route('jobs.index') }}" class="{{ !$selectedType ? 'active' : '' }}">Toutes</a>
            @foreach($types as $value => $label)
                <a href="{{ route('jobs.index', ['type' => $value]) }}" class="{{ $selectedType === $value ? 'active' : '' }}">{{ $label }}s</a>
            @endforeach
            <a href="{{ route('jobs.submit') }}" style="margin-left: auto; border-color: var(--green); color: var(--green);">+ Publier une offre</a>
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
                                @if($offer->contract_type) {{ $offer->contract_type }} · @endif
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
