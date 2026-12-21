<!DOCTYPE html>
<html lang="{{ str_replace("_", "-", app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @php
        $seoTitle = $offer->title.' — '.config('site.name');
        $seoDescription = \Illuminate\Support\Str::limit(strip_tags($offer->description), 160);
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
        .container { width: min(900px, calc(100% - 40px)); margin: 0 auto; }
        main { padding: 28px 0 52px; }
        .back-link { display: inline-block; margin-bottom: 20px; color: var(--navy); font-size: 12px; font-weight: 700; text-decoration: none; }
        .back-link:hover { color: var(--red); }
        .offer-card { background: rgba(255,255,255,.74); -webkit-backdrop-filter: blur(8px); backdrop-filter: blur(8px); padding: 38px 42px; border: 1px solid rgba(16,32,24,.07); border-radius: 20px; box-shadow: var(--sh, 0 10px 30px rgba(16,32,24,.07)); }
        .type-badge { display: inline-block; padding: 5px 14px; margin-bottom: 14px; border-radius: 999px; background: var(--green-soft); color: var(--green); font-size: 10px; font-weight: 800; letter-spacing: .08em; text-transform: uppercase; }
        .offer-card h1 { margin: 0 0 8px; color: var(--navy); font: 700 clamp(26px, 4.5vw, 36px)/1.25 var(--serif); }
        .company-line { margin: 0 0 22px; color: #6b756f; font-size: 15px; font-weight: 700; }
        .meta-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 12px; margin-bottom: 26px; padding: 16px; border: 1px solid var(--line); border-radius: 16px; background: var(--alt); }
        .meta-item .label { display: block; margin-bottom: 4px; color: var(--muted); font-size: 10px; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; }
        .meta-item .value { color: var(--navy); font-size: 13px; font-weight: 700; }
        .offer-description { color: #333336; font-size: 15px; line-height: 1.8; white-space: pre-line; }
        .apply-box { margin-top: 32px; padding: 26px 28px; border: 1px solid var(--line); border-left: 4px solid var(--green); border-radius: 20px; background: rgba(255,255,255,.74); }
        .apply-box h2 { margin: 0 0 10px; color: var(--navy); font-size: 18px; font-family: var(--serif); }
        .apply-box p { margin: 0 0 14px; color: #6b756f; font-size: 14px; line-height: 1.6; }
        .apply-button { display: inline-block; padding: 12px 26px; background: linear-gradient(135deg,#d92b3a,#b81a28); color: white; font-size: 13px; font-weight: 700; text-decoration: none; border-radius: 999px; box-shadow: 0 6px 16px rgba(200,32,47,.28); }
        .apply-button:hover { background: linear-gradient(135deg,#e03545,#a21826); }
        .related { margin-top: 44px; }
        .related h2 { margin: 0 0 18px; color: var(--navy); font: 700 22px var(--serif); }
        .related-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 18px; }
        .related-card { background: rgba(255,255,255,.74); -webkit-backdrop-filter: blur(8px); backdrop-filter: blur(8px); padding: 20px; border: 1px solid rgba(16,32,24,.07); border-radius: 20px; box-shadow: var(--sh, 0 10px 30px rgba(16,32,24,.07)); transition: box-shadow .2s, transform .2s, border-color .2s; }
        .related-card:hover { border-color: rgba(10,122,63,.35); box-shadow: 0 18px 40px rgba(10,122,63,.16); transform: translateY(-2px); }
        .related-card h3 { margin: 8px 0; color: var(--navy); font: 700 16px/1.35 var(--serif); }
        .related-card h3 a { text-decoration: none; }
        .related-card h3 a:hover { color: var(--red); }
        @media (max-width: 700px) {
            .container { width: calc(100% - 20px); max-width: 100%; }
            main { padding: 20px 0 40px; }
            .offer-card { padding: 22px 16px; }
            .offer-card h1 { font-size: 24px; word-wrap: break-word; overflow-wrap: break-word; }
            .meta-grid { grid-template-columns: 1fr 1fr; padding: 12px; gap: 10px; }
            .apply-box { padding: 20px 16px; }
            .apply-button { width: 100%; text-align: center; display: block; }
            .related-grid { grid-template-columns: 1fr; }
        }
        @media (max-width: 480px) {
            .offer-card h1 { font-size: 21px; }
            .meta-grid { grid-template-columns: 1fr; }
            .offer-description { font-size: 14px; }
        }
    </style>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@700;900&family=Source+Sans+3:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body>
        @include('public.partials.header')

    <main class="container" id="contenu">
        <a href="{{ route('jobs.index') }}" class="back-link"><span class="material-icons" aria-hidden="true" style="font-size:16px;vertical-align:-3px;">arrow_back</span> Toutes les offres</a>
        <article class="offer-card">
            <span class="type-badge">{{ $offer->typeLabel() }}</span>
            <h1>{{ $offer->title }}</h1>
            <p class="company-line">{{ $offer->company }}@if($offer->location) — {{ $offer->location }}@endif</p>

            <div class="meta-grid">
                <div class="meta-item">
                    <span class="label">Type</span>
                    <span class="value">{{ $offer->typeLabel() }}</span>
                </div>
                @if($offer->contract_type)
                <div class="meta-item">
                    <span class="label">Contrat</span>
                    <span class="value">{{ $offer->contract_type }}</span>
                </div>
                @endif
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

        @include('public.partials.footer')

</body>
</html>
