<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Le Patriote') }}</title>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@700;900&family=Source+Sans+3:wght@400;600;700&display=swap" rel="stylesheet">
        <style>
            :root { --green:#0a7a3f; --green-dark:#075c30; --green-soft:#eaf4ee; --red:#c8202f; --ink:#16201a; --text:#2f3a33; --muted:#6b756f; --line:#e4e8e5; --serif:'Merriweather',Georgia,serif; --sans:'Source Sans 3',Arial,sans-serif; }
            body { margin:0; background:#f6f8f6; color:var(--text); font:16px/1.6 var(--sans); }
            .auth-wrap { min-height:100vh; display:flex; flex-direction:column; align-items:center; justify-content:center; padding:32px 16px; }
            .auth-brand { display:flex; align-items:center; gap:12px; text-decoration:none; margin-bottom:26px; }
            .auth-brand img { height:72px; width:auto; display:block; }
            .auth-brand span { font:900 30px var(--serif); color:var(--ink); letter-spacing:-.5px; }
            .auth-brand b { color:var(--green); }
            .auth-card { width:100%; max-width:420px; background:#fff; border:1px solid rgba(16,32,24,.07); border-radius:20px; box-shadow:0 1px 2px rgba(16,32,24,.05),0 10px 30px rgba(16,32,24,.07); padding:30px 30px 26px; }
            .auth-card h1 { margin:0 0 18px; font:700 24px var(--serif); color:var(--ink); }
            .auth-card label { display:block; margin:14px 0 5px; font-size:13px; font-weight:700; color:var(--ink); }
            .auth-card input { width:100%; padding:11px 13px; border:1px solid var(--line); border-radius:12px; font:inherit; background:#fff; color:var(--text); }
            .auth-card input:focus { outline:0; border-color:var(--green); box-shadow:0 0 0 3px var(--green-soft); }
            .auth-card button[type=submit], .auth-card .btn-primary { width:100%; margin-top:20px; padding:12px; border:0; border-radius:999px; background:linear-gradient(135deg,#d92b3a,#b81a28); color:#fff; font:700 15px var(--sans); cursor:pointer; box-shadow:0 6px 16px rgba(200,32,47,.28); }
            .auth-card a { color:var(--green); font-size:13px; font-weight:700; }
            .auth-card .text-sm { font-size:13px; }
            .auth-footer { margin-top:22px; font-size:12px; color:var(--muted); }
        </style>
    </head>
    <body>
        <div class="auth-wrap">
            <a class="auth-brand" href="{{ route('home') }}" aria-label="Le Patriote, accueil">
                <img src="{{ asset('images/logo.png') }}" alt="">
                <span>LE <b>PATRIOTE</b></span>
            </a>
            <div class="auth-card">
                {{ $slot }}
            </div>
            <p class="auth-footer">© {{ now()->year }} Le Patriote — Espace rédaction</p>
        </div>
    </body>
</html>
