<!DOCTYPE html>
<html lang="{{ str_replace("_", "-", app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @php
        $seoTitle = 'Scores en direct — '.config('site.name');
        $seoDescription = 'Scores de football en direct et résultats du jour : '.config('site.name').' vous tient informé de tous les matchs, toutes compétitions confondues.';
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
                        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Scores', 'item' => url()->current()],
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
        .page-heading { margin-bottom: 26px; padding: 26px 30px; border-left: 4px solid var(--green); border-radius: 20px; background: rgba(255,255,255,.74); -webkit-backdrop-filter: blur(8px); backdrop-filter: blur(8px); box-shadow: 0 10px 30px rgba(16,32,24,.07); }
        .page-heading p { margin: 0 0 8px; color: var(--red); font-size: 10px; font-weight: 700; letter-spacing: .16em; text-transform: uppercase; }
        .page-heading h1 { margin: 0; color: var(--navy); font: 700 clamp(32px, 5vw, 46px) var(--serif); letter-spacing: -.01em; }
        .page-heading .description { max-width: 760px; margin: 10px 0 0; color: var(--muted); font-size: 14px; line-height: 1.6; }
        .live-badge { display: inline-flex; align-items: center; gap: 8px; margin-top: 14px; padding: 6px 14px; border-radius: 999px; background: #fdecee; color: var(--red); font-size: 12px; font-weight: 700; }
        .live-dot { width: 9px; height: 9px; border-radius: 50%; background: var(--red); animation: pulse 1.4s ease-in-out infinite; }
        @keyframes pulse { 0%,100% { opacity: 1; transform: scale(1); } 50% { opacity: .45; transform: scale(.8); } }
        .updated { margin-top: 10px; color: var(--muted); font-size: 12px; }

        .notice { padding: 22px 26px; border: 1px solid var(--line); border-radius: 16px; background: var(--alt); color: var(--muted); font-size: 14px; line-height: 1.6; }
        .notice strong { color: var(--ink); }

        .league { margin-bottom: 22px; overflow: hidden; border: 1px solid rgba(16,32,24,.07); border-radius: 18px; background: rgba(255,255,255,.74); -webkit-backdrop-filter: blur(8px); backdrop-filter: blur(8px); box-shadow: 0 10px 30px rgba(16,32,24,.07); }
        .league-head { display: flex; align-items: center; gap: 12px; padding: 14px 20px; border-bottom: 1px solid var(--line); background: var(--alt); }
        .league-head img { width: 26px; height: 26px; object-fit: contain; }
        .league-head h2 { margin: 0; font: 700 15px var(--serif); }
        .league-head .country { color: var(--muted); font-size: 12px; }
        .league-live { margin-left: auto; padding: 3px 10px; border-radius: 999px; background: #fdecee; color: var(--red); font-size: 10px; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; }

        .match { display: grid; grid-template-columns: 1fr auto 1fr; align-items: center; gap: 14px; padding: 13px 20px; border-bottom: 1px solid var(--line); }
        .match:last-child { border-bottom: 0; }
        .team { display: flex; align-items: center; gap: 10px; min-width: 0; }
        .team img { width: 22px; height: 22px; object-fit: contain; flex-shrink: 0; }
        .team-name { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; font-size: 14px; font-weight: 600; }
        .team.away { justify-content: flex-end; text-align: right; }
        .score-box { display: flex; flex-direction: column; align-items: center; gap: 3px; min-width: 86px; }
        .score { font: 700 19px var(--serif); font-variant-numeric: tabular-nums; }
        .status { font-size: 10.5px; font-weight: 700; letter-spacing: .05em; text-transform: uppercase; }
        .status.live { color: var(--red); }
        .status.upcoming { color: var(--muted); }
        .status.finished { color: var(--muted); }
        .match.live { background: linear-gradient(90deg, rgba(200,32,47,.05), transparent 60%); }
        .time { margin-left: 6px; color: var(--muted); font-size: 11px; font-weight: 600; }

        @media (max-width: 640px) {
            .container { width: calc(100% - 20px); max-width: 100%; }
            main { padding-top: 20px; }
            .page-heading { padding: 16px; }
            .page-heading h1 { font-size: 26px; word-wrap: break-word; overflow-wrap: break-word; }
            .match { grid-template-columns: 1fr auto 1fr; gap: 6px; padding: 10px 12px; }
            .team-name { font-size: 12px; }
            .team img { width: 18px; height: 18px; }
            .score-box { min-width: 56px; }
            .score { font-size: 15px; }
            .league-head { padding: 12px 14px; }
            .league-head h2 { font-size: 14px; }
            .league-head .country { font-size: 11px; }
        }
        @media (max-width: 480px) {
            .match { grid-template-columns: 1fr auto 1fr; gap: 4px; padding: 8px 10px; }
            .team-name { font-size: 11px; max-width: 80px; }
            .team img { width: 16px; height: 16px; }
            .score-box { min-width: 50px; }
            .score { font-size: 14px; }
            .status { font-size: 9px; }
            .league-head { padding: 10px 12px; }
            .league-head h2 { font-size: 13px; }
            .league-head .country { font-size: 10px; }
            .page-heading h1 { font-size: 22px; }
        }
        @media (max-width: 360px) {
            .match { grid-template-columns: 1fr auto 1fr; gap: 3px; padding: 6px 8px; }
            .team-name { font-size: 10px; max-width: 70px; }
            .team img { width: 14px; height: 14px; }
            .score-box { min-width: 45px; }
            .score { font-size: 13px; }
            .status { font-size: 8px; }
            .league-head { padding: 8px 10px; }
            .league-head h2 { font-size: 12px; }
            .page-heading h1 { font-size: 20px; }
        }
        @media (prefers-reduced-motion: reduce) { .live-dot { animation: none; } }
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
            <p>Sport</p>
            <h1>Scores en direct</h1>
            <p class="description">Matchs de football du jour, toutes compétitions confondues — en direct, à venir et résultats.</p>
            @if($liveCount > 0)
                <span class="live-badge"><span class="live-dot"></span>{{ $liveCount }} match{{ $liveCount > 1 ? 's' : '' }} en direct</span>
            @endif
            @if($updatedAt)
                <div class="updated">Dernière mise à jour : {{ \Carbon\Carbon::parse($updatedAt)->format('H:i') }} — actualisation automatique toutes les 15 minutes.</div>
            @endif
        </header>

        @if(!$enabled)
            <div class="notice"><strong>Scores non configurés.</strong> La section s’activera dès qu’une clé API-Sports sera enregistrée dans l’administration (Intégrations &amp; API).</div>
        @elseif($error)
            <div class="notice"><strong>Scores momentanément indisponibles.</strong> Le service de scores ne répond pas — réessayez dans quelques minutes.</div>
        @elseif(empty($groups))
            <div class="notice"><strong>Aucun match aujourd’hui.</strong> Revenez plus tard pour suivre les prochaines rencontres.</div>
        @else
            @foreach($groups as $group)
                @php $liveInGroup = collect($group['matches'])->where('status', 'live')->count(); @endphp
                <section class="league" aria-label="{{ $group['league'] }}">
                    <div class="league-head">
                        @if($group['logo'])<img src="{{ $group['logo'] }}" alt="" loading="lazy">@endif
                        <h2>{{ $group['league'] }}</h2>
                        @if($group['country'])<span class="country">{{ $group['country'] }}</span>@endif
                        @if($liveInGroup > 0)<span class="league-live">{{ $liveInGroup }} en direct</span>@endif
                    </div>
                    @foreach($group['matches'] as $match)
                        <div class="match {{ $match['status'] }}">
                            <div class="team">
                                @if($match['homeLogo'])<img src="{{ $match['homeLogo'] }}" alt="" loading="lazy">@endif
                                <span class="team-name">{{ $match['home'] }}</span>
                            </div>
                            <div class="score-box">
                                <span class="score">
                                    @if($match['status'] === 'upcoming')
                                        {{ $match['time'] ?? '—' }}
                                    @else
                                        {{ $match['homeScore'] ?? 0 }} – {{ $match['awayScore'] ?? 0 }}
                                    @endif
                                </span>
                                <span class="status {{ $match['status'] }}">{{ $match['statusLabel'] }}</span>
                            </div>
                            <div class="team away">
                                <span class="team-name">{{ $match['away'] }}</span>
                                @if($match['awayLogo'])<img src="{{ $match['awayLogo'] }}" alt="" loading="lazy">@endif
                            </div>
                        </div>
                    @endforeach
                </section>
            @endforeach
        @endif
    </main>

        @include('public.partials.footer')

</body>
</html>
