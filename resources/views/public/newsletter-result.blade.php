<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $success ? 'Newsletter' : 'Lien invalide' }} — {{ config('site.name') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
</head>
<body style="margin:0;min-height:100vh;display:grid;place-items:center;background:#f6f8f6;font-family:Arial,Helvetica,sans-serif;color:#16201a;">
    <div style="max-width:480px;margin:24px;padding:36px 30px;background:#fff;border:1px solid #e4e8e5;border-radius:16px;text-align:center;">
        <div style="width:52px;height:52px;margin:0 auto 18px;border-radius:50%;display:grid;place-items:center;font-size:26px;color:#fff;background:{{ $success ? '#0a7a3f' : '#c8202f' }};">
            {{ $success ? '✓' : '!' }}
        </div>
        <h1 style="margin:0 0 10px;font-size:20px;">{{ $success ? 'Newsletter' : 'Lien invalide' }}</h1>
        <p style="margin:0 0 24px;font-size:14px;line-height:1.7;color:#2f3a33;">{{ $message }}</p>
        <a href="{{ route('home') }}" style="display:inline-block;padding:11px 24px;border-radius:999px;background:#16201a;color:#fff;font-size:13px;font-weight:700;text-decoration:none;">Retour à l’accueil</a>
    </div>
</body>
</html>
