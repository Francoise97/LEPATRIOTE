<!DOCTYPE html>
<html lang="{{ str_replace("_", "-", app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @php
        $seoTitle = ($article->meta_title ?: $article->title).' — '.config('site.name');
        $seoDescription = $article->meta_description ?: \Illuminate\Support\Str::limit(strip_tags($article->excerpt ?: $article->content), 160);
        $seoType = 'article';
        $seoImage = $article->featured_image ? 'storage/'.$article->featured_image : null;
        $seoPublished = $article->published_at?->toIso8601String();
        $seoAuthor = $article->author?->name ?? 'La rédaction';
        $seoSection = $article->category?->name ?? 'Actualités';
        $seoJsonLd = [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'NewsArticle',
                    'headline' => $article->title,
                    'description' => $seoDescription,
                    'image' => $seoImage ? [asset($seoImage)] : [asset(config('site.image'))],
                    'datePublished' => $article->published_at?->toIso8601String(),
                    'dateModified' => $article->updated_at?->toIso8601String(),
                    'author' => ['@type' => 'Person', 'name' => $article->author?->name ?? 'La rédaction'],
                    'publisher' => [
                        '@type' => 'Organization',
                        'name' => config('site.name'),
                        'url' => config('site.url'),
                        'logo' => ['@type' => 'ImageObject', 'url' => asset('images/logo.png')],
                    ],
                    'mainEntityOfPage' => ['@type' => 'WebPage', '@id' => url()->current()],
                    'articleSection' => $article->category?->name ?? 'Actualités',
                    'inLanguage' => 'fr-FR',
                    'isAccessibleForFree' => true,
                ],
                [
                    '@type' => 'BreadcrumbList',
                    'itemListElement' => [
                        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Accueil', 'item' => route('home')],
                        ['@type' => 'ListItem', 'position' => 2, 'name' => $article->category?->name ?? 'Actualités', 'item' => $article->category ? route('category.show', $article->category->slug) : null],
                        ['@type' => 'ListItem', 'position' => 3, 'name' => $article->title, 'item' => url()->current()],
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
        .container { width: min(1120px, calc(100% - 40px)); margin: 0 auto; }
        main { padding: 30px 0 50px; }
        .back-link { display: inline-block; margin-bottom: 22px; color: var(--navy); font-size: 13px; font-weight: 700; text-decoration: none; }
        .back-link:hover { color: var(--red); }
        .article-header { max-width: 850px; margin: 0 auto 24px; }
        .eyebrow { display: inline-block; padding: 7px 12px; background: var(--red); color: #fff; font-size: 10px; font-weight: 700; letter-spacing: .14em; text-decoration: none; text-transform: uppercase; box-shadow: 0 3px 10px #a2182644; }
        .opinion-badge { display: inline-block; margin-left: 8px; padding: 7px 12px; background: #b45309; color: #fff; font-size: 10px; font-weight: 700; letter-spacing: .14em; text-transform: uppercase; vertical-align: middle; }
        .article-header h1 { margin: 14px 0 12px; color: var(--navy); font: 700 clamp(32px, 5vw, 52px)/1.08 var(--serif); }
        .article-excerpt { margin: 0 0 22px; color: #6b756f; font: 19px/1.55 var(--serif); }
        .article-byline { display: flex; flex-wrap: wrap; align-items: center; gap: 12px; padding: 15px 0; border-top: 1px solid var(--line); border-bottom: 1px solid var(--line); }
        .author-avatar { width: 42px; height: 42px; display: grid; flex: 0 0 auto; place-items: center; overflow: hidden; border-radius: 50%; background: #e4e8e5; color: var(--navy); font: 700 17px var(--serif); }
        .author-avatar img { width: 100%; height: 100%; object-fit: cover; }
        .author-details { flex: 1 1 180px; }
        .author-details strong, .author-details span { display: block; }
        .author-details strong { color: var(--navy); font-size: 13px; }
        .author-details span, .published-date, .article-stats { margin-top: 5px; color: var(--muted); font-size: 11px; }
        .article-actions { margin-top: 10px; }
        .favorite-btn { display: inline-flex; align-items: center; gap: 6px; padding: 8px 14px; border: 1px solid var(--line); border-radius: 999px; background: #fff; color: var(--navy); font-size: 12px; font-weight: 600; cursor: pointer; transition: all .2s; }
        .favorite-btn:hover { border-color: var(--green); color: var(--green); }
        .favorite-btn.favorited { background: var(--green); color: #fff; border-color: var(--green); }
        .favorite-btn .material-icons { font-size: 18px; }
        .featured-image { margin: 0 0 30px; background: #ffffff; border-radius: 20px; overflow: hidden; box-shadow: var(--sh, 0 10px 30px rgba(16,32,24,.07)); }
        .featured-image img { display: block; width: 100%; max-height: 570px; object-fit: cover; }
        .featured-image figcaption { padding: 10px 13px; color: var(--muted); font-size: 11px; line-height: 1.5; }
        .article-media { margin: 0 0 28px; }
        .article-media h2 { margin: 0 0 14px; color: var(--navy); font: 700 24px var(--serif); }
        .article-gallery { display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 12px; }
        .article-gallery figure { margin: 0; background: var(--white); }
        .article-gallery img { display: block; width: 100%; max-height: 360px; object-fit: cover; }
        .article-gallery figcaption { padding: 9px 11px; color: var(--muted); font-size: 11px; overflow-wrap: anywhere; }
        .gallery-zoom { display: block; width: 100%; padding: 0; border: 0; background: none; cursor: zoom-in; }
        .gallery-zoom img { transition: transform .3s var(--ease, ease); }
        .gallery-zoom:hover img, .gallery-zoom:focus-visible img { transform: scale(1.04); }
        .lightbox { position: fixed; inset: 0; z-index: 300; display: grid; place-items: center; background: rgba(6,14,10,.92); padding: 24px; }
        .lightbox[hidden] { display: none; }
        .lightbox img { max-width: min(1100px, 94vw); max-height: 86vh; border-radius: 12px; box-shadow: 0 24px 80px rgba(0,0,0,.5); }
        .lightbox figcaption { position: absolute; bottom: 18px; left: 0; right: 0; text-align: center; color: #cfe3d6; font-size: 13px; }
        .lightbox-close { position: absolute; top: 14px; right: 18px; width: 44px; height: 44px; border: 0; border-radius: 50%; background: rgba(255,255,255,.14); color: #fff; font-size: 24px; line-height: 1; cursor: pointer; }
        .lightbox-close:hover { background: rgba(255,255,255,.28); }
        .article-video { width: 100%; max-height: 570px; aspect-ratio: 16 / 9; background: #000; }
        .article-document-list { margin: 0; padding: 0; list-style: none; }
        .article-document-list li { padding: 12px 0; border-bottom: 1px solid var(--line); }
        .article-document-list a { color: var(--navy); font-weight: 700; }
        .article-layout { display: grid; grid-template-columns: minmax(0, 1fr) 215px; gap: 34px; align-items: start; }
        .article-content { min-width: 0; color: #2b2b2e; font: 18px/1.85 var(--serif); overflow-wrap: anywhere; }
        .article-content p { margin: 0 0 22px; }
        .article-content h2, .article-content h3 { margin: 32px 0 12px; color: var(--navy); line-height: 1.3; }
        .article-content h2 { font-size: 27px; }
        .article-content h3 { font-size: 22px; }
        .article-content img, .article-content video { max-width: 100%; height: auto; }
        .article-content blockquote { margin: 25px 0; padding: 8px 0 8px 18px; border-left: 4px solid var(--red); color: var(--navy); font-size: 21px; font-style: italic; }
        .share-box { position: sticky; top: 68px; padding: 20px; background: rgba(255,255,255,.74); -webkit-backdrop-filter: blur(8px); backdrop-filter: blur(8px); border: 1px solid rgba(16,32,24,.07); border-top: 3px solid var(--green); border-radius: 20px; box-shadow: var(--sh, 0 10px 30px rgba(16,32,24,.07)); }
        .share-box h2 { margin: 0 0 13px; color: var(--navy); font: 700 19px var(--serif); }
        .share-actions { display: grid; gap: 8px; }
        .share-actions a, .share-actions button { padding: 10px; border: 1px solid var(--line); background: #fff; color: var(--navy); font-size: 12px; text-align: left; text-decoration: none; cursor: pointer; }
        .share-actions a:hover, .share-actions button:hover { border-color: var(--red); color: var(--red); }
        .share-status { min-height: 16px; margin: 8px 0 0; color: var(--muted); font-size: 11px; }
        .article-tags { display: flex; flex-wrap: wrap; gap: 8px; margin: 24px 0; }
        .article-tag { padding: 7px 12px; background: var(--green-soft); color: var(--green); font-size: 11px; font-weight: 700; text-decoration: none; border-radius: 999px; }
        .related-section, .comments-section { margin-top: 38px; }
        .section-heading { margin: 0 0 16px; border-bottom: 1px solid var(--line); }
        .section-heading h2 { display: inline-block; margin: 0; padding: 0 0 10px; border-bottom: 3px solid var(--gold); color: var(--navy); font: 700 24px var(--serif); }
        .related-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 15px; }
        .related-card { padding: 18px; background: rgba(255,255,255,.74); -webkit-backdrop-filter: blur(8px); backdrop-filter: blur(8px); border: 1px solid rgba(16,32,24,.07); border-radius: 20px; box-shadow: var(--sh, 0 10px 30px rgba(16,32,24,.07)); transition: box-shadow .2s, transform .2s, border-color .2s; }
        .related-card:hover { border-color: rgba(10,122,63,.35); box-shadow: 0 18px 40px rgba(10,122,63,.16); transform: translateY(-2px); }
        .related-category { color: var(--red); font-size: 10px; font-weight: 800; letter-spacing: .06em; text-decoration: none; text-transform: uppercase; }
        .related-card h3 { margin: 9px 0; color: var(--navy); font: 700 17px/1.35 var(--serif); }
        .related-card h3 a { text-decoration: none; }
        .related-card h3 a:hover { color: var(--red); }
        .comments-section { padding: 24px; background: rgba(255,255,255,.74); -webkit-backdrop-filter: blur(8px); backdrop-filter: blur(8px); border: 1px solid rgba(16,32,24,.07); border-radius: 20px; box-shadow: var(--sh, 0 10px 30px rgba(16,32,24,.07)); }
        .comment { margin: 16px 0; padding: 17px 19px; background: var(--alt); border-radius: 12px; border-left: 3px solid var(--green); }
        .comment-author { color: var(--navy); font-weight: 700; }
        .comment-date { margin: 4px 0 10px; color: var(--muted); font-size: 11px; }
        .comment-content { line-height: 1.6; overflow-wrap: anywhere; }
        .comment-like-btn { display: inline-flex; align-items: center; gap: 4px; margin-left: 10px; padding: 6px 10px; border: 1px solid var(--line); border-radius: 999px; background: #fff; color: var(--muted); font-size: 11px; cursor: pointer; transition: all .2s; }
        .comment-like-btn:hover { border-color: var(--green); color: var(--green); }
        .comment-like-btn.liked { background: var(--green); color: #fff; border-color: var(--green); }
        .comment-like-btn .material-icons { font-size: 14px; }
        .like-count { font-weight: 700; }
        .comment-reply { margin: 12px 0 0 22px; border-left-color: var(--red); background: rgba(200,32,47,.05); }
        .comment-badge { display: inline-block; margin-left: 8px; padding: 2px 9px; border-radius: 999px; background: var(--green); color: #fff; font-size: 10px; font-weight: 700; letter-spacing: .3px; text-transform: uppercase; vertical-align: 1px; }
        .comments-empty { color: var(--muted); font-size: 13px; }
        .comment-form { margin-top: 24px; padding-top: 20px; border-top: 1px solid var(--line); }
        .comment-form h3 { margin: 0 0 14px; color: var(--navy); font: 700 19px var(--serif); }
        .comment-form label { display: block; margin: 12px 0 5px; color: var(--ink); font-size: 12px; font-weight: 700; }
        .comment-form input, .comment-form textarea { width: 100%; padding: 11px 13px; border: 1px solid var(--line); border-radius: 12px; font: inherit; background: var(--bg); color: var(--text); }
        .comment-form input:focus, .comment-form textarea:focus { outline: 0; border-color: var(--green); box-shadow: 0 0 0 3px var(--green-soft); }
        .comment-form textarea { resize: vertical; }
        .comment-form button { margin-top: 12px; padding: 11px 22px; border: 0; background: linear-gradient(135deg,#d92b3a,#b81a28); color: #fff; font-weight: 700; cursor: pointer; border-radius: 999px; box-shadow: 0 6px 16px rgba(200,32,47,.28); }
        .comment-form button:hover { background: linear-gradient(135deg,#e03545,#a21826); }
        .form-error { margin-top: 5px; color: #c8202f; font-size: 12px; }
        @media (max-width: 760px) {
            .article-layout { grid-template-columns: 1fr; gap: 12px; }
            .share-box { position: static; grid-row: 1; }
            .share-actions { grid-template-columns: repeat(3, minmax(0, 1fr)); }
            .related-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .article-header h1 { font-size: 28px; }
            .article-content h2 { font-size: 22px; }
            .article-content h3 { font-size: 18px; }
        }
        @media (max-width: 520px) {
            .container { width: calc(100% - 20px); max-width: 100%; }
            main { padding: 20px 0 40px; }
            .article-header h1 { font-size: 24px; word-wrap: break-word; overflow-wrap: break-word; }
            .article-excerpt { font-size: 16px; }
            .article-content { font-size: 16px; line-height: 1.7; }
            .article-content h2 { font-size: 20px; }
            .article-content h3 { font-size: 17px; }
            .featured-image img { max-height: 280px; }
            .share-actions { grid-template-columns: 1fr; }
            .related-grid { grid-template-columns: 1fr; }
            .comments-section { padding: 16px; }
            .article-gallery { grid-template-columns: 1fr; }
            .article-byline { flex-direction: column; align-items: flex-start; }
            .author-details { flex: 1 1 auto; }
        }
        @media (max-width: 420px) {
            .article-header h1 { font-size: 22px; }
            .article-excerpt { font-size: 15px; }
            .article-content { font-size: 15px; line-height: 1.65; }
            .article-content h2 { font-size: 18px; }
            .article-content h3 { font-size: 16px; }
            .featured-image img { max-height: 240px; }
            .article-byline { font-size: 13px; }
            .share-box { padding: 12px; }
        }
        @media (max-width: 360px) {
            .article-header h1 { font-size: 20px; }
            .article-excerpt { font-size: 14px; }
            .article-content { font-size: 14px; line-height: 1.6; }
            .article-content h2 { font-size: 17px; }
            .article-content h3 { font-size: 15px; }
            .featured-image img { max-height: 200px; }
            .article-byline { font-size: 12px; }
            .share-box { padding: 10px; }
            .comments-section { padding: 12px; }
        }
    </style>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@700;900&family=Source+Sans+3:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body>
        @include('public.partials.header')

    <main class="container" id="contenu">
        <a href="{{ $article->category ? route('category.show', $article->category->slug) : route('home') }}" class="back-link"><span class="material-icons" aria-hidden="true" style="font-size:16px;vertical-align:-3px;">arrow_back</span> Retour {{ $article->category ? 'à la rubrique ' . $article->category->name : 'aux actualités' }}</a>

        <article>
            <header class="article-header">
                @if($article->category)
                    <a class="eyebrow" href="{{ route('category.show', $article->category->slug) }}">{{ $article->category->name }}</a>
                @else
                    <span class="eyebrow">Actualité</span>
                @endif
                @if($article->isOpinion())
                    <span class="opinion-badge">Pointe de vue</span>
                @endif
                <h1>{{ $article->title }}</h1>
                @if($article->excerpt)
                    <p class="article-excerpt">{{ $article->excerpt }}</p>
                @endif
                <div class="article-byline">
                    <div class="author-avatar">
                        @if($article->author?->avatar)
                            <img src="{{ asset('storage/' . $article->author->avatar) }}" alt="" loading="lazy" decoding="async">
                        @else
                            {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($article->author?->name ?? 'R', 0, 1)) }}
                        @endif
                    </div>
                    <div class="author-details">
                        <strong>{{ $article->author?->name ?? 'La rédaction' }}</strong>
                        @if($article->author?->bio)
                            <span>{{ $article->author->bio }}</span>
                        @else
                            <span>Rédaction du Patriote</span>
                        @endif
                    </div>
                    @if($article->published_at)
                        <time class="published-date" datetime="{{ $article->published_at->toIso8601String() }}">
                            Publié le {{ $article->published_at->translatedFormat('d F Y à H:i') }}
                        </time>
                    @endif
                </div>
                <p class="article-stats">{{ $readingTime }} min de lecture</p>
                <div class="article-actions">
                    <button type="button" id="favorite-btn" class="favorite-btn" data-article-id="{{ $article->id }}">
                        <span class="material-icons" id="favorite-icon">bookmark_border</span>
                        <span id="favorite-text">Sauvegarder</span>
                    </button>
                </div>
            </header>

            @if($article->featured_image)
                <figure class="featured-image">
                    <img src="{{ asset('storage/' . $article->featured_image) }}" alt="{{ $article->title }}" loading="eager" decoding="async">
                    @if($article->excerpt)
                        <figcaption>{{ $article->excerpt }}</figcaption>
                    @endif
                </figure>
            @endif

            {{-- AdSense Article Ad --}}
            @php
            $adsenseEnabled = \App\Models\Setting::get('adsense_enabled', '0') === '1';
            $adsenseArticleAd = '';
            if ($adsenseEnabled) {
                $adsenseArticleAd = htmlspecialchars_decode(\App\Models\Setting::get('adsense_article_ad', ''), ENT_QUOTES);
            }
            @endphp
            @if($adsenseEnabled && !empty($adsenseArticleAd))
                <div class="adsense-container adsense-article">
                    {!! $adsenseArticleAd !!}
                </div>
            @endif

            @php
                $galleryImages = $article->media->where('collection_name', 'gallery');
                $videos = $article->media->where('collection_name', 'video');
                $documents = $article->media->where('collection_name', 'document');
            @endphp
            @if($galleryImages->isNotEmpty())
                <section class="article-media" aria-labelledby="gallery-heading">
                    <h2 id="gallery-heading">Galerie photos</h2>
                    <div class="article-gallery">
                        @foreach($galleryImages as $image)
                            <figure>
                                <button type="button" class="gallery-zoom" data-full="{{ $image->publicUrl() }}" data-label="{{ $image->file_name }}" aria-label="Agrandir : {{ $image->file_name }}">
                                    <img src="{{ $image->publicUrl() }}" alt="{{ $image->file_name }}" loading="lazy" decoding="async">
                                </button>
                                <figcaption>{{ $image->file_name }}</figcaption>
                            </figure>
                        @endforeach
                    </div>
                </section>
            @endif
            @if($videos->isNotEmpty())
                <section class="article-media" aria-labelledby="videos-heading">
                    <h2 id="videos-heading">Vidéos</h2>
                    @foreach($videos as $video)
                        @if($video->file_type === 'video/external' && $video->videoEmbedUrl())
                            <iframe
                                class="article-video"
                                src="{{ $video->videoEmbedUrl() }}"
                                title="Vidéo : {{ $article->title }}"
                                loading="lazy" decoding="async"
                                allow="accelerometer; encrypted-media; gyroscope; picture-in-picture; web-share"
                                referrerpolicy="strict-origin-when-cross-origin"
                                allowfullscreen
                            ></iframe>
                        @elseif($video->file_type !== 'video/external')
                            <video class="article-video" controls preload="metadata">
                                <source src="{{ $video->publicUrl() }}" type="{{ $video->file_type }}">
                                Votre navigateur ne prend pas en charge la lecture vidéo.
                            </video>
                        @endif
                    @endforeach
                </section>
            @endif
            @if($documents->isNotEmpty())
                <section class="article-media" aria-labelledby="documents-heading">
                    <h2 id="documents-heading">Documents</h2>
                    <ul class="article-document-list">
                        @foreach($documents as $document)
                            <li><a href="{{ $document->publicUrl() }}" target="_blank" rel="noopener noreferrer">{{ $document->file_name }} (PDF)</a></li>
                        @endforeach
                    </ul>
                </section>
            @endif

            <div class="article-layout">
                <div>
                    <div class="article-content">
                        {!! nl2br(e($article->content)) !!}
                    </div>

                    @include('public.partials.native-ad', ['position' => 'in_article'])

                    @if($article->tags->isNotEmpty())
                        <nav class="article-tags" aria-label="Mots-clés">
                            @foreach($article->tags as $tag)
                                <a class="article-tag" href="{{ route('category.show', $article->category->slug) }}">#{{ $tag->name }}</a>
                            @endforeach
                        </nav>
                    @endif

                    @if($article->source_url)
                        <p class="article-stats">
                            Source :
                            <a href="{{ $article->source_url }}" target="_blank" rel="noopener noreferrer">
                                consulter la référence de cet article
                            </a>
                        </p>
                    @endif
                </div>

                <aside class="share-box" aria-label="Partager cet article">
                    <h2>Partager l’article</h2>
                    <div class="share-actions">
                        <a href="https://wa.me/?text={{ urlencode($article->title . ' ' . url()->current()) }}" target="_blank" rel="noopener noreferrer">WhatsApp ↗</a>
                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}" target="_blank" rel="noopener noreferrer">Facebook ↗</a>
                        <a href="https://twitter.com/intent/tweet?url={{ urlencode(url()->current()) }}&text={{ urlencode($article->title) }}" target="_blank" rel="noopener noreferrer">X ↗</a>
                        <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(url()->current()) }}" target="_blank" rel="noopener noreferrer">LinkedIn ↗</a>
                        <button type="button" id="copy-article-link">Copier le lien</button>
                    </div>
                    <p class="share-status" id="share-status" role="status" aria-live="polite"></p>
                </aside>
            </div>
        </article>

        @if($relatedArticles->isNotEmpty())
            <section class="related-section" aria-labelledby="related-heading">
                <div class="section-heading"><h2 id="related-heading">À lire aussi</h2></div>
                <div class="related-grid">
                    @foreach($relatedArticles as $relatedArticle)
                        <article class="related-card">
                            @if($relatedArticle->category)
                                <a class="related-category" href="{{ route('category.show', $relatedArticle->category->slug) }}">{{ $relatedArticle->category->name }}</a>
                            @endif
                            <h3><a href="{{ route('article.show', $relatedArticle->slug) }}">{{ $relatedArticle->title }}</a></h3>
                            <span class="published-date">{{ $relatedArticle->published_at?->translatedFormat('d F Y') }}</span>
                        </article>
                    @endforeach
                </div>
            </section>
        @endif

        {{-- Publicité native position "article" --}}
        @include('public.partials.native-ad', ['position' => 'article'])

        <section class="comments-section" aria-labelledby="comments-heading">
            <div class="section-heading"><h2 id="comments-heading">Commentaires ({{ $article->comments()->approved()->count() }})</h2></div>

            @forelse($article->comments as $comment)
                <article class="comment">
                    <div class="comment-author">
                        {{ $comment->author_name ?: 'Lecteur' }}
                        @if($comment->user && in_array($comment->user->role, ['admin', 'editor'], true))
                            <span class="comment-badge">La rédaction</span>
                        @endif
                    </div>
                    <time class="comment-date" datetime="{{ $comment->created_at->toIso8601String() }}">{{ $comment->created_at->translatedFormat('d F Y à H:i') }}</time>
                    <div class="comment-content">{{ $comment->content }}</div>
                    <button type="button" class="comment-like-btn" data-comment-id="{{ $comment->id }}">
                        <span class="material-icons">thumb_up</span>
                        <span class="like-count">{{ $comment->likes_count ?? 0 }}</span>
                    </button>
                    @foreach($comment->replies as $reply)
                        <article class="comment comment-reply">
                            <div class="comment-author">
                                {{ $reply->author_name ?: 'Lecteur' }}
                                @if($reply->user && in_array($reply->user->role, ['admin', 'editor'], true))
                                    <span class="comment-badge">La rédaction</span>
                                @endif
                            </div>
                            <time class="comment-date" datetime="{{ $reply->created_at->toIso8601String() }}">{{ $reply->created_at->translatedFormat('d F Y à H:i') }}</time>
                            <div class="comment-content">{{ $reply->content }}</div>
                        </article>
                    @endforeach
                </article>
            @empty
                <p class="comments-empty">Aucun commentaire pour le moment. Votre réaction sera soumise à modération avant publication.</p>
            @endforelse

            <div class="comment-form">
                <h3>Donner votre avis</h3>
                @if(session('success'))
                    <p role="status">{{ session('success') }}</p>
                @endif
                <form method="POST" action="{{ route('article.comment', $article->slug) }}">
                    @csrf
                    <label for="author_name">Votre nom</label>
                    <input id="author_name" type="text" name="author_name" value="{{ old('author_name') }}" maxlength="255" required>
                    @error('author_name') <p class="form-error" role="alert">{{ $message }}</p> @enderror

                    <label for="author_email">Votre adresse e-mail (non publiée)</label>
                    <input id="author_email" type="email" name="author_email" value="{{ old('author_email') }}" maxlength="255" required>
                    @error('author_email') <p class="form-error" role="alert">{{ $message }}</p> @enderror

                    <label for="comment_content">Votre commentaire</label>
                    <textarea id="comment_content" name="content" rows="5" minlength="10" required>{{ old('content') }}</textarea>
                    @error('content') <p class="form-error" role="alert">{{ $message }}</p> @enderror

                    <button type="submit">Envoyer pour modération</button>
                </form>
            </div>
        </section>
    </main>

        @include('public.partials.footer')


    <div class="lightbox" id="lightbox" hidden role="dialog" aria-modal="true" aria-label="Visionneuse photo">
        <button type="button" class="lightbox-close" id="lightbox-close" aria-label="Fermer la visionneuse">×</button>
        <figure style="margin:0;position:relative">
            <img id="lightbox-img" src="" alt="">
            <figcaption id="lightbox-caption"></figcaption>
        </figure>
    </div>
    <script>
        (function () {
            var box = document.getElementById('lightbox');
            var img = document.getElementById('lightbox-img');
            var caption = document.getElementById('lightbox-caption');
            var closeBtn = document.getElementById('lightbox-close');
            if (!box) return;
            var lastFocus = null;
            function open(url, label) {
                lastFocus = document.activeElement;
                img.src = url;
                img.alt = label || '';
                caption.textContent = label || '';
                box.hidden = false;
                document.body.style.overflow = 'hidden';
                closeBtn.focus();
            }
            function close() {
                box.hidden = true;
                img.removeAttribute('src');
                document.body.style.overflow = '';
                if (lastFocus) lastFocus.focus();
            }
            document.querySelectorAll('.gallery-zoom').forEach(function (btn) {
                btn.addEventListener('click', function () { open(btn.dataset.full, btn.dataset.label); });
            });
            closeBtn.addEventListener('click', close);
            box.addEventListener('click', function (e) { if (e.target === box) close(); });
            box.addEventListener('keydown', function (e) {
                if (e.key !== 'Tab') return;
                var focusables = box.querySelectorAll('button, [href], img');
                if (!focusables.length) return;
                var first = focusables[0], last = focusables[focusables.length - 1];
                if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
                else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
            });
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && !box.hidden) close();
            });
        })();
        document.getElementById('copy-article-link').addEventListener('click', async () => {
            const status = document.getElementById('share-status');
            try {
                await navigator.clipboard.writeText(window.location.href);
                status.textContent = 'Lien copié.';
            } catch {
                status.textContent = 'Copie indisponible dans ce navigateur. Copiez l’adresse depuis la barre d’adresse.';
            }
        });
    </script>
    <script>
    // Favorite button functionality
    document.addEventListener('DOMContentLoaded', function() {
        const favoriteBtn = document.getElementById('favorite-btn');
        const favoriteIcon = document.getElementById('favorite-icon');
        const favoriteText = document.getElementById('favorite-text');
        const articleId = favoriteBtn?.dataset.articleId;

        if (favoriteBtn && articleId) {
            // Check if already favorited
            fetch('{{ route("article.favorite.check", ":id") }}'.replace(':id', articleId))
                .then(r => r.json())
                .then(data => {
                    if (data.favorited) {
                        favoriteBtn.classList.add('favorited');
                        favoriteIcon.textContent = 'bookmark';
                        favoriteText.textContent = 'Sauvegardé';
                    }
                });

            // Toggle favorite
            favoriteBtn.addEventListener('click', function() {
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
                fetch('{{ route("article.favorite", ":id") }}'.replace(':id', articleId), {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({})
                })
                .then(r => r.json())
                .then(data => {
                    if (data.favorited) {
                        favoriteBtn.classList.add('favorited');
                        favoriteIcon.textContent = 'bookmark';
                        favoriteText.textContent = 'Sauvegardé';
                    } else {
                        favoriteBtn.classList.remove('favorited');
                        favoriteIcon.textContent = 'bookmark_border';
                        favoriteText.textContent = 'Sauvegarder';
                    }
                });
            });

        // Comment like buttons
        document.querySelectorAll('.comment-like-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const commentId = this.dataset.commentId;
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
                const likeCount = this.querySelector('.like-count');

                fetch('{{ route("comment.like", ":id") }}'.replace(':id', commentId), {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({})
                })
                .then(r => r.json())
                .then(data => {
                    if (data.liked) {
                        this.classList.add('liked');
                    } else {
                        this.classList.remove('liked');
                    }
                    likeCount.textContent = data.count;
                });
            });
        });
        }
    });
    </script>
</body>
</html>
