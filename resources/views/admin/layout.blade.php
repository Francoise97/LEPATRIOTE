<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script>(function(){try{var t=localStorage.getItem('lp-theme');if(t==='dark'||(!t&&window.matchMedia('(prefers-color-scheme: dark)').matches)){document.documentElement.setAttribute('data-theme','dark');}}catch(e){}})();</script>
    @php
        $__pendingTotal = \App\Models\Comment::where('status', 'pending')->count()
            + \App\Models\JobOffer::where('status', 'pending')->count()
            + \App\Models\ContactMessage::where('is_read', false)->count();
    @endphp
    <title>@yield('title', 'Administration')@if($__pendingTotal) ({{ $__pendingTotal }})@endif - Le Patriote</title>
    <style>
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
        body { margin: 0; color: var(--ink); background: var(--canvas); font-family: var(--sans); }
        a { color: inherit; }
        [data-theme="dark"] {
            --ink: #e9f0ea; --text: #cfd9d2; --muted: #93a398; --line: #2a3a30;
            --bg: #121a15; --alt: #18211b; --paper: #121a15; --white: #18211b;
            --canvas: #0c130f; --green-soft: #123020; --navy: #0c130f; --navy-deep: #080f0b;
            color-scheme: dark;
        }
        .theme-toggle-admin { display: inline-flex; align-items: center; padding: 6px 10px; border: 1px solid var(--line); border-radius: 999px; background: var(--bg); color: var(--ink); cursor: pointer; }
        .theme-toggle-admin .material-icons { font-size: 18px; }
        .theme-toggle-admin:hover { border-color: var(--green); }
        .admin-shell { min-height: 100vh; }
        .sidebar {
            position: fixed; inset: 0 auto 0 0; z-index: 5; display: flex; width: 252px; flex-direction: column;
            padding: 27px 18px 20px; color: #e4e8e5; background: linear-gradient(165deg, var(--navy) 0%, var(--navy-deep) 100%);
        }
        .brand { display: flex; align-items: center; gap: 12px; padding: 0 10px 31px; color: white; text-decoration: none; }
        .brand-mark { display: grid; width: 44px; height: 44px; place-items: center; border-radius: 12px; background: var(--red); font-family: var(--serif); font-size: 24px; font-weight: 700; }
        .brand-mark--logo { background: #fff; overflow: hidden; }
        .brand-mark--logo img { width: 100%; height: 100%; object-fit: contain; padding: 4px; }
        .brand-name { font-family: var(--serif); font-size: 20px; font-weight: 700; letter-spacing: -.3px; }
        .brand-caption { margin-top: 3px; color: #9fb3a8; font-size: 10px; letter-spacing: 1.15px; text-transform: uppercase; }
        .nav-label { padding: 0 12px; margin: 7px 0 10px; color: #7d948a; font-size: 10px; font-weight: 700; letter-spacing: 1.2px; text-transform: uppercase; }
        .side-nav { display: grid; gap: 5px; flex: 1; min-height: 0; overflow-y: auto; overscroll-behavior: contain; padding-right: 4px; scrollbar-width: thin; scrollbar-color: rgba(255,255,255,.25) transparent; }
        .side-nav::-webkit-scrollbar { width: 5px; }
        .side-nav::-webkit-scrollbar-thumb { background: rgba(255,255,255,.22); border-radius: 4px; }
        .side-nav a { display: flex; min-height: 44px; align-items: center; gap: 12px; padding: 0 12px; border-radius: 9px; color: #d5ddd8; font-size: 13px; font-weight: 550; text-decoration: none; transition: background .18s, color .18s; }
        .side-nav a:hover, .side-nav a.active { color: white; background: rgba(255,255,255,.11); }
        .side-nav a.active { box-shadow: inset 3px 0 #57b98a; }
        .side-nav svg { width: 18px; height: 18px; flex: none; opacity: .9; }
        @font-face { font-family: 'Material Icons'; font-style: normal; font-weight: 400; font-display: block; src: url('/fonts/material-icons.woff2') format('woff2'), url('/fonts/material-icons.ttf') format('truetype'); }
        .material-icons { font-family: 'Material Icons'; font-weight: normal; font-style: normal; font-size: 24px; line-height: 1; letter-spacing: normal; text-transform: none; display: inline-block; white-space: nowrap; word-wrap: normal; direction: ltr; -webkit-font-smoothing: antialiased; text-rendering: optimizeLegibility; }
        .side-nav a > span { width: 18px; text-align: center; font-size: 17px; }
        .sidebar-bottom { margin-top: auto; }
        .sidebar-divider { height: 1px; margin: 18px 8px; background: rgba(255,255,255,.12); }
        .sidebar-footer { padding: 0 12px; color: #9fb3a8; font-size: 11px; line-height: 1.6; }
        .sidebar-footer a { display: inline-block; margin-bottom: 12px; color: #e4e8e5; font-size: 12px; text-decoration: none; }
        .admin-main { min-height: 100vh; margin-left: 252px; }
        .topbar { display: flex; min-height: 74px; align-items: center; justify-content: flex-end; gap: 18px; padding: 0 38px; border-bottom: 1px solid var(--line); background: var(--paper); }
        .topbar-site { margin-right: auto; color: var(--muted); font-size: 12px; text-decoration: none; }
        .topbar-site:hover { color: var(--red); }
        .topbar-user { color: #4a5a52; font-size: 12px; }
        .logout-button { border: 0; padding: 0; color: var(--red); background: none; cursor: pointer; font: inherit; font-size: 12px; }
        .content { width: min(1200px, 100%); min-width: 0; margin: 0 auto; padding: 38px; }
        .content > table { display: block; max-width: 100%; overflow-x: auto; overscroll-behavior-x: contain; }
        @media (max-width: 760px) {
            .sidebar { position: static; width: auto; padding: 16px 18px 12px; }
            .brand { padding: 0 2px 14px; }
            .nav-label, .sidebar-bottom { display: none; }
            .side-nav { display: flex; overflow-x: auto; gap: 6px; padding-bottom: 2px; }
            .side-nav a { min-height: 44px; flex: none; padding: 0 11px; font-size: 12px; }
            .side-nav a.active { box-shadow: inset 0 -2px #57b98a; }
            .admin-main { margin-left: 0; }
            .topbar { min-height: 58px; padding: 0 20px; }
            .content { padding: 26px 18px; }
        }
        @media (max-width: 420px) {
            .topbar { gap: 10px; }
            .topbar-user { display: none; }
            .side-nav a { gap: 7px; }
            .content { padding: 22px 14px; }
            .brand { padding-bottom: 12px; }
            .brand-caption { font-size: 9px; }
        }
    </style>
    @stack('styles')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link rel="preload" as="font" type="font/woff2" href="{{ asset('fonts/material-icons.woff2') }}" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@700;900&family=Source+Sans+3:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="admin-shell">
        <aside class="sidebar">
            <a class="brand" href="{{ route('dashboard') }}">
                <span class="brand-mark brand-mark--logo" aria-hidden="true"><img src="{{ asset('images/logo.png') }}" alt=""></span>
                <span>
                    <span class="brand-name">Le Patriote</span>
                    <span class="brand-caption" style="display:block">Espace rédaction</span>
                </span>
            </a>
            <p class="nav-label">Espace de travail</p>
            @php
                $moderationCount = \App\Models\Comment::where('status', 'pending')->count()
                    + \App\Models\JobOffer::where('status', 'pending')->count()
                    + \App\Models\ContactMessage::where('is_read', false)->count();
                $pendingDonations = \App\Models\Donation::where('status', 'pending')->count();
            @endphp
            <nav class="side-nav" aria-label="Navigation d’administration">
                <a href="{{ route('dashboard') }}" @class(['active' => request()->routeIs('dashboard')])>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="3" width="8" height="8" rx="1.5"/><rect x="14" y="3" width="7" height="5" rx="1.5"/><rect x="14" y="11" width="7" height="10" rx="1.5"/><rect x="3" y="14" width="8" height="7" rx="1.5"/></svg>
                    Tableau de bord
                </a>
                <a href="{{ route('admin.articles.index') }}" @class(['active' => request()->routeIs('admin.articles.*')])>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M5 4.5A2.5 2.5 0 0 1 7.5 2H20v17H7.5A2.5 2.5 0 0 0 5 21.5z"/><path d="M5 4.5v17M9 7h7M9 11h7"/></svg>
                    Articles
                </a>
                <a href="{{ route('admin.calendar') }}" @class(['active' => request()->routeIs('admin.calendar')])">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v6M8 2v6M3 10h18"/></svg>
                    Calendrier
                </a>
                <a href="{{ route('admin.stats') }}" @class(['active' => request()->routeIs('admin.stats')])">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M3 3v18h18"/><path d="M18 17l-5-5-4 4-6-6"/></svg>
                    Statistiques
                </a>
                <a href="{{ route('admin.categories.index') }}" @class(['active' => request()->routeIs('admin.categories.*')])>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="4" width="8" height="7" rx="1.5"/><rect x="13" y="4" width="8" height="7" rx="1.5"/><rect x="3" y="13" width="8" height="7" rx="1.5"/><rect x="13" y="13" width="8" height="7" rx="1.5"/></svg>
                    Catégories
                </a>
                <a href="{{ route('admin.jobs.index') }}" @class(['active' => request()->routeIs('admin.jobs.*')])>
                    <span class="material-icons" aria-hidden="true">work</span> Emplois &amp; Stages
                </a>
                <a href="{{ route('admin.pronostics.index') }}" @class(['active' => request()->routeIs('admin.pronostics.*')])>
                    <span class="material-icons" aria-hidden="true">sports_soccer</span> Pronostics
                </a>
                <a href="{{ route('admin.moderation.index') }}" @class(['active' => request()->routeIs('admin.moderation.*')])>
                    <span class="material-icons" aria-hidden="true">check_circle</span> Modération
                    @if($moderationCount > 0)
                        <span style="margin-left: auto; background: #c8202f; color: white; font-size: 11px; font-weight: 700; padding: 2px 8px; border-radius: 999px;">{{ $moderationCount }}</span>
                    @endif
                </a>
                <a href="{{ route('admin.preview') }}" @class(['active' => request()->routeIs('admin.preview')])>
                    <span class="material-icons" aria-hidden="true">devices</span> Aperçu des écrans
                </a>
                <a href="{{ route('admin.subscriptions.index') }}" @class(['active' => request()->routeIs('admin.subscriptions.index')])">
                    <span class="material-icons" aria-hidden="true">card_membership</span> Abonnements
                </a>
                <a href="{{ route('admin.subscriptions.plans') }}" @class(['active' => request()->routeIs('admin.subscriptions.plans')])">
                    <span class="material-icons" aria-hidden="true">workspace_premium</span> Plans
                </a>
                <a href="{{ route('admin.donations.index') }}" @class(['active' => request()->routeIs('admin.donations.*')])">
                    <span class="material-icons" aria-hidden="true">volunteer_activism</span> Dons
                    @if($pendingDonations > 0)
                        <span style="margin-left: auto; background: #c8202f; color: white; font-size: 11px; font-weight: 700; padding: 2px 8px; border-radius: 999px;">{{ $pendingDonations }}</span>
                    @endif
                </a>
                <a href="{{ route('admin.native-ads.index') }}" @class(['active' => request()->routeIs('admin.native-ads.*')])>
                    <span class="material-icons" aria-hidden="true">campaign</span> Publicités natives
                </a>

                <a href="{{ route('admin.help') }}" @class(['active' => request()->routeIs('admin.help')])>
                    <span class="material-icons" aria-hidden="true">help_outline</span> Centre d’aide
                </a>
                @if(auth()->user()?->isAdmin())
                    <a href="{{ route('admin.sources.index') }}" @class(['active' => request()->routeIs('admin.sources.*')])>
                        <span class="material-icons" aria-hidden="true">rss_feed</span> Sources fiables
                    </a>
                    <a href="{{ route('admin.advertisements.index') }}" @class(['active' => request()->routeIs('admin.advertisements.*')])">
                        <span class="material-icons" aria-hidden="true">ad_units</span> Publicités
                    </a>
                    <a href="{{ route('admin.slides.index') }}" @class(['active' => request()->routeIs('admin.slides.*')])">
                        <span class="material-icons" aria-hidden="true">slideshow</span> Slides
                    </a>
                    <a href="{{ route('admin.slides.index') }}" @class(['active' => request()->routeIs('admin.slides.*')])">
                        <span class="material-icons" aria-hidden="true">slideshow</span> Slides
                    </a>
                    <a href="{{ route('admin.breaking-news.index') }}" @class(['active' => request()->routeIs('admin.breaking-news.*')])>
                        <span class="material-icons" aria-hidden="true">dynamic_feed</span> Fil info
                    </a>
                    <a href="{{ route('admin.newsletter.index') }}" @class(['active' => request()->routeIs('admin.newsletter.*')])>
                        <span class="material-icons" aria-hidden="true">mail</span> Newsletter
                    </a>
                    <a href="{{ route('admin.emails.edit') }}" @class(['active' => request()->routeIs('admin.emails.*')])>
                        <span class="material-icons" aria-hidden="true">outgoing_mail</span> E-mails (SMTP)
                    </a>
                    <a href="{{ route('admin.integrations.edit') }}" @class(['active' => request()->routeIs('admin.integrations.*')])>
                        <span class="material-icons" aria-hidden="true">hub</span> Intégrations &amp; API
                    </a>
                    <a href="{{ route('admin.settings.edit') }}" @class(['active' => request()->routeIs('admin.settings.*')])>
                        <span class="material-icons" aria-hidden="true">settings</span> Apparence
                    </a>
                    <a href="{{ route('admin.footer-links.index') }}" @class(['active' => request()->routeIs('admin.footer-links.*')])>
                        <span class="material-icons" aria-hidden="true">link</span> Liens du footer
                    </a>
                    <a href="{{ route('admin.users.index') }}" @class(['active' => request()->routeIs('admin.users.*')])>
                        <span class="material-icons" aria-hidden="true">group</span> Utilisateurs
                    </a>
                @endif
            </nav>
            <div class="sidebar-bottom">
                <div class="sidebar-divider"></div>
                <div class="sidebar-footer">
                    <a href="{{ route('home') }}"><span class="material-icons" aria-hidden="true" style="font-size:16px;vertical-align:-3px;">arrow_back</span> &nbsp;Voir le site</a>
                    <div>Le Patriote · Administration</div>
                </div>
            </div>
        </aside>
        <div class="admin-main">
            <header class="topbar">
                <a class="topbar-site" href="{{ route('home') }}"><span class="material-icons" aria-hidden="true" style="font-size:16px;vertical-align:-3px;">arrow_back</span> Retour au site</a>
                @auth
                    <span class="topbar-user">{{ auth()->user()->name }}</span>
                    <button type="button" class="theme-toggle-admin" id="theme-toggle-admin" aria-label="Mode sombre / clair"><span class="material-icons" aria-hidden="true">dark_mode</span></button>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="logout-button" type="submit">Déconnexion</button>
                    </form>
                @endauth
            </header>
            <main class="content">
                @yield('content')
            </main>
        </div>
    </div>
    <script>
    (function () {
        var btn = document.getElementById('theme-toggle-admin');
        if (!btn) return;
        var apply = function () {
            var dark = document.documentElement.getAttribute('data-theme') === 'dark';
            btn.innerHTML = '<span class="material-icons" aria-hidden="true">' + (dark ? 'light_mode' : 'dark_mode') + '</span>';
        };
        apply();
        btn.addEventListener('click', function () {
            var dark = document.documentElement.getAttribute('data-theme') !== 'dark';
            if (dark) { document.documentElement.setAttribute('data-theme', 'dark'); } else { document.documentElement.removeAttribute('data-theme'); }
            try { localStorage.setItem('lp-theme', dark ? 'dark' : 'light'); } catch (e) {}
            apply();
        });
    })();
    (function () {
        document.addEventListener('keydown', function (e) {
            var tag = (e.target.tagName || '').toLowerCase();
            if (tag === 'input' || tag === 'textarea' || tag === 'select' || e.target.isContentEditable) return;
            if (e.ctrlKey || e.metaKey || e.altKey) return;
            if (e.key === 'n') { window.location.href = '/{{ config('app.admin_path') }}/articles/create'; }
            if (e.key === 'm') { window.location.href = '/{{ config('app.admin_path') }}/moderation'; }
            if (e.key === 'd') { window.location.href = '/{{ config('app.admin_path') }}'; }
        });
    })();
    </script>
</body>
</html>
