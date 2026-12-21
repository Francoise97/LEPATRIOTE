<!DOCTYPE html>
<html lang="{{ str_replace("_", "-", app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @php
        $seoTitle = 'Toutes les rubriques — '.config('site.name');
        $seoDescription = 'Parcourez toutes les rubriques de '.config('site.name').' : politique, économie, société, sport, international et plus.';
        $seoJsonLd = [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'CollectionPage',
                    'name' => $seoTitle,
                    'description' => $seoDescription,
                    'url' => url()->current(),
                ],
                [
                    '@type' => 'BreadcrumbList',
                    'itemListElement' => [
                        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Accueil', 'item' => route('home')],
                        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Rubriques', 'item' => url()->current()],
                    ],
                ],
            ],
        ];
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
            --ink: #16201a;
            --muted: #6b756f;
            --line: #e4e8e5;
            --alt: #f6f8f6;
            --paper: #fff;
            --navy: var(--ink);
            --serif: 'Merriweather', Georgia, 'Times New Roman', serif;
            --sans: 'Source Sans 3', Arial, sans-serif;
            --radius: 14px;
            --ease: cubic-bezier(.22,.61,.36,1);
        }
        * { box-sizing: border-box; }
        body { margin: 0; background: var(--paper); color: var(--ink); font-family: var(--sans); }
        a { color: inherit; }
        .container { width: min(1180px, calc(100% - 40px)); margin: 0 auto; }
        main { padding: 28px 0 52px; }
        .back-link { display: inline-block; margin-bottom: 20px; color: var(--navy); font-size: 12px; font-weight: 700; text-decoration: none; }
        .back-link:hover { color: var(--red); }
        .page-heading { margin-bottom: 30px; padding: 26px 30px; border-left: 4px solid var(--green); border-radius: 20px; background: rgba(255,255,255,.74); -webkit-backdrop-filter: blur(8px); backdrop-filter: blur(8px); box-shadow: 0 10px 30px rgba(16,32,24,.07); }
        .page-heading p { margin: 0 0 8px; color: var(--red); font-size: 10px; font-weight: 700; letter-spacing: .16em; text-transform: uppercase; }
        .page-heading h1 { margin: 0; color: var(--navy); font: 700 clamp(32px, 5vw, 46px) var(--serif); letter-spacing: -.01em; }
        .page-heading .description { max-width: 760px; margin: 10px 0 0; color: var(--muted); font-size: 14px; line-height: 1.6; }
        .cat-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 20px; }
        .cat-card { display: flex; flex-direction: column; overflow: hidden; border: 1px solid rgba(16,32,24,.07); border-radius: 20px; padding: 22px 24px; background: rgba(255,255,255,.74); -webkit-backdrop-filter: blur(8px); backdrop-filter: blur(8px); box-shadow: 0 10px 30px rgba(16,32,24,.07); transition: transform .3s var(--ease), box-shadow .3s, border-color .3s; }
        .cat-card:hover { border-color: rgba(10,122,63,.35); box-shadow: 0 18px 40px rgba(10,122,63,.16); transform: translateY(-4px); }
        .cat-card h2 { margin: 0; font: 700 22px/1.25 var(--serif); }
        .cat-card h2 a { text-decoration: none; }
        .cat-card h2 a:hover { color: var(--red); }
        .cat-card .desc { margin: 8px 0 0; color: var(--muted); font-size: 13px; line-height: 1.55; }
        .cat-count { display: inline-flex; align-items: center; gap: 6px; margin-top: 14px; color: var(--green-dark); font-size: 11px; font-weight: 700; letter-spacing: .04em; text-transform: uppercase; }
        .cat-count .material-icons { font-size: 15px; }
        .cat-children { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 14px; padding-top: 14px; border-top: 1px solid var(--line); }
        .cat-children a { padding: 5px 12px; border: 1px solid var(--line); border-radius: 999px; background: var(--alt); color: var(--navy); font-size: 11px; font-weight: 600; text-decoration: none; transition: border-color .2s, background .2s; }
        .cat-children a:hover { border-color: var(--green); background: var(--green-soft); }
        .cat-more { display: inline-block; margin-top: 18px; color: var(--green-dark); font-size: 13px; font-weight: 700; text-decoration: none; }
        .cat-more:hover { color: var(--red); }
        @media (max-width: 900px) { .cat-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        @media (max-width: 540px) {
            .container { width: calc(100% - 20px); max-width: 100%; }
            main { padding: 20px 0 40px; }
            .page-heading { padding: 16px; }
            .page-heading h1 { font-size: 26px; word-wrap: break-word; overflow-wrap: break-word; }
            .cat-grid { grid-template-columns: 1fr; }
            .cat-card { padding: 18px 16px; }
            .cat-card h2 { font-size: 18px; }
        }
        @media (max-width: 380px) {
            .page-heading h1 { font-size: 22px; }
            .cat-card h2 { font-size: 17px; }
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
        <header class="page-heading">
            <p>Navigation</p>
            <h1>Toutes les rubriques</h1>
            <p class="description">{{ $categories->count() }} rubrique{{ $categories->count() > 1 ? 's' : '' }} pour explorer l’actualité : suivez vos sujets préférés et découvrez les dernières publications.</p>
        </header>

        <section class="cat-grid" aria-label="Liste des rubriques">
            @foreach($categories as $category)
                <article class="cat-card">
                    <h2><a href="{{ route('category.show', $category->slug) }}">{{ $category->name }}</a></h2>
                    @if($category->description)
                        <p class="desc">{{ $category->description }}</p>
                    @endif
                    <span class="cat-count">
                        <span class="material-icons" aria-hidden="true">article</span>
                        {{ $category->total_articles_count }} article{{ $category->total_articles_count > 1 ? 's' : '' }}
                    </span>
                    @if($category->children->isNotEmpty())
                        <div class="cat-children">
                            @foreach($category->children as $child)
                                <a href="{{ route('category.show', $child->slug) }}">{{ $child->name }}</a>
                            @endforeach
                        </div>
                    @endif
                    <a class="cat-more" href="{{ route('category.show', $category->slug) }}">Voir la rubrique <span class="material-icons" aria-hidden="true" style="font-size:14px;vertical-align:-2px;">arrow_forward</span></a>
                </article>
            @endforeach
        </section>
    </main>

        @include('public.partials.footer')

</body>
</html>
