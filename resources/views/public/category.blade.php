<!DOCTYPE html>
<html lang="{{ str_replace("_", "-", app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @php
        $seoTitle = $category->name.' — '.config('site.name');
        $seoDescription = $category->description ?: 'Toute l’actualité '.$category->name.' sur '.config('site.name').'.';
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
                        ['@type' => 'ListItem', 'position' => 2, 'name' => $category->name, 'item' => url()->current()],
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
        .category-heading .description { max-width: 760px; margin: 10px 0 0; color: #6b756f; font-size: 14px; line-height: 1.6; }
        .article-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 22px; }
        .article-card { overflow: hidden; border: 1px solid rgba(16,32,24,.07); border-radius: 20px; padding: 12px; background: rgba(255,255,255,.74); -webkit-backdrop-filter: blur(8px); backdrop-filter: blur(8px); box-shadow: var(--sh, 0 10px 30px rgba(16,32,24,.07)); transition: transform .3s var(--ease), box-shadow .3s, border-color .3s; }
        .article-card:hover { border-color: rgba(10,122,63,.35); box-shadow: 0 18px 40px rgba(10,122,63,.16); transform: translateY(-4px); }
        .article-image { display: block; aspect-ratio: 16/10; overflow: hidden; border-radius: 14px; margin-bottom: 12px; background: linear-gradient(135deg, #e4e8e5, #b9c1bc); }
        .article-image img { width: 100%; height: 100%; object-fit: cover; transition: transform .25s ease; }
        .article-card:hover .article-image img { transform: scale(1.035); }
        .article-video-label { display: grid; width: 100%; height: 100%; place-items: center; background: linear-gradient(145deg, #223129, #0f2a1c); color: #fff; font-size: 15px; font-weight: 700; }
        .article-content { padding: 4px 6px 6px; }
        .article-category { color: var(--red); font-size: 10px; font-weight: 800; letter-spacing: .08em; text-decoration: none; text-transform: uppercase; }
        .opinion-badge { display: inline-block; margin-left: 6px; padding: 2px 8px; border-radius: 999px; background: #b45309; color: #fff; font-size: 9px; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; vertical-align: 1px; }
        .article-content h2 { margin: 9px 0; color: var(--navy); font: 700 19px/1.3 var(--serif); }
        .article-content h2 a { text-decoration: none; }
        .article-content h2 a:hover { color: var(--red); }
        .excerpt { margin: 0 0 13px; color: #6b756f; font-size: 13px; line-height: 1.6; }
        .meta { color: var(--muted); font-size: 11px; }
        .sort-bar { display: flex; flex-wrap: wrap; align-items: center; gap: 8px; margin-bottom: 22px; }
        .sort-bar .sort-label { color: var(--muted); font-size: 11px; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; margin-right: 4px; }
        .sort-bar a.sort-opt { padding: 7px 14px; border: 1px solid var(--line); border-radius: 999px; background: white; color: var(--navy); font-size: 12px; font-weight: 600; text-decoration: none; transition: border-color .2s, background .2s; }
        .sort-bar a.sort-opt:hover { border-color: var(--green); }
        .sort-bar a.sort-opt.on { border-color: var(--green); background: var(--green); color: white; }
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
            .sort-bar { flex-direction: column; align-items: flex-start; }
            .sort-bar .sort-label { margin-bottom: 6px; }
            .sort-bar a.sort-opt { width: 100%; text-align: center; }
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
            <p>Rubrique</p>
            <h1>{{ $category->name }}</h1>
            @if($category->description)
                <p class="description">{{ $category->description }}</p>
            @endif
        </header>

        @if($articles->isNotEmpty())
        <div class="sort-bar" role="navigation" aria-label="Trier les articles">
            <span class="sort-label">Trier par</span>
            <a class="sort-opt {{ $sort === 'recent' ? 'on' : '' }}" href="{{ route('category.show', ['slug' => $category->slug, 'sort' => 'recent']) }}">Plus récents</a>
            <a class="sort-opt {{ $sort === 'views' ? 'on' : '' }}" href="{{ route('category.show', ['slug' => $category->slug, 'sort' => 'views']) }}">Plus lus</a>
            <a class="sort-opt {{ $sort === 'oldest' ? 'on' : '' }}" href="{{ route('category.show', ['slug' => $category->slug, 'sort' => 'oldest']) }}">Plus anciens</a>
        </div>
        @endif

        @if($articles->isNotEmpty())
            <section class="article-grid" aria-label="Articles de la rubrique {{ $category->name }}">
                @foreach($articles as $article)
                    <article class="article-card">
                        <a class="article-image" href="{{ route('article.show', $article->slug) }}" aria-label="Lire : {{ $article->title }}">
                            @if($article->featured_image)
                                <img src="{{ asset('storage/' . $article->featured_image) }}" alt="" loading="lazy" decoding="async">
                            @elseif($galleryImage = $article->media->first(fn ($media) => $media->collection_name === 'gallery'))
                                <img src="{{ $galleryImage->publicUrl() }}" alt="" loading="lazy" decoding="async">
                            @elseif($article->media->contains(fn ($media) => $media->collection_name === 'video'))
                                <span class="article-video-label"><span class="material-icons" aria-hidden="true" style="font-size:14px;vertical-align:-2px;">play_arrow</span> Vidéo</span>
                            @endif
                        </a>
                        <div class="article-content">
                            <a class="article-category" href="{{ route('category.show', $category->slug) }}">{{ $category->name }}</a>
                            @if($article->isOpinion())<span class="opinion-badge">Pointe de vue</span>@endif
                            <h2><a href="{{ route('article.show', $article->slug) }}">{{ $article->title }}</a></h2>
                            @if($article->excerpt)
                                <p class="excerpt">{{ $article->excerpt }}</p>
                            @else
                                <p class="excerpt">{{ \Illuminate\Support\Str::limit(strip_tags($article->content), 160) }}</p>
                            @endif
                            <div class="meta">
                                @if($article->author) {{ $article->author->name }} · @endif
                                {{ $article->published_at?->translatedFormat('d F Y à H:i') ?: $article->created_at->translatedFormat('d F Y') }}
                            </div>
                        </div>
                    </article>
                @endforeach
            </section>
            @if($articles->hasPages())
                <nav class="pagination" aria-label="Pagination">
                    {{ $articles->links() }}
                </nav>
            @endif
        @else
            <div class="empty-state">Aucun article n’est publié dans cette rubrique pour le moment.</div>
        @endif
    </main>

        @include('public.partials.footer')

</body>
</html>
