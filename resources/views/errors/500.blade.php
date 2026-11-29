<!DOCTYPE html>
<html lang="{{ str_replace("_", "-", app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Erreur serveur — {{ config('site.name') }}</title>
    <meta name="robots" content="noindex">
    <style>
        @include('public.partials.chrome-styles')
        :root { --green:#0a7a3f; --green-dark:#075c30; --green-soft:#eaf4ee; --red:#c8202f; --ink:#16201a; --muted:#6b756f; --line:#e4e8e5; --paper:#fff; --navy:var(--ink); --serif:'Merriweather',Georgia,serif; --sans:'Source Sans 3',Arial,sans-serif; }
        * { box-sizing: border-box; }
        body { margin: 0; background: var(--paper); color: var(--ink); font-family: var(--sans); }
        a { color: inherit; }
        main { min-height: 60vh; display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; padding: 60px 20px; }
        .code { font: 900 clamp(80px, 14vw, 150px)/1 var(--serif); color: var(--red); }
        h1 { margin: 18px 0 10px; font: 700 26px var(--serif); color: var(--navy); }
        p { margin: 0 0 26px; color: var(--muted); font-size: 15px; max-width: 460px; line-height: 1.6; }
        .btn { display: inline-block; padding: 13px 30px; border-radius: 999px; background: linear-gradient(135deg, var(--red), #a21826); color: #fff; font: 700 14px var(--sans); text-decoration: none; box-shadow: 0 8px 20px rgba(200,32,47,.3); }
        .btn:hover { transform: translateY(-2px); }
    </style>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@700;900&family=Source+Sans+3:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <header style="border-bottom: 1px solid var(--line);">
        <div style="width:min(1180px,calc(100% - 40px));margin:0 auto;padding:18px 0;">
            <a href="{{ url('/') }}" style="display:inline-flex;align-items:center;gap:12px;text-decoration:none;">
                <img src="{{ asset('images/logo.png') }}" alt="" style="height:44px;">
                <span style="font:900 20px 'Merriweather',Georgia,serif;color:var(--ink);">LE <span style="color:var(--green);">PATRIOTE</span></span>
            </a>
        </div>
    </header>
    <main>
        <div class="code">500</div>
        <h1>Une erreur est survenue</h1>
        <p>Nos équipes ont été informées. Merci de réessayer dans quelques instants — l’essentiel de l’actualité reste disponible.</p>
        <a class="btn" href="{{ route('home') }}">Retour à l’accueil</a>
    </main>
</body>
</html>
