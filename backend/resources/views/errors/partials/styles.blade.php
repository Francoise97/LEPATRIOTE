<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex">
<style>
    @include('public.partials.chrome-styles')
    :root {
        --green:#0a7a3f; --green-dark:#075c30; --green-soft:#eaf4ee;
        --red:#c8202f; --ink:#16201a; --muted:#6b756f; --line:#e4e8e5;
        --paper:#fff; --navy:var(--ink);
        --serif:'Merriweather',Georgia,serif; --sans:'Source Sans 3',Arial,sans-serif;
    }
    * { box-sizing: border-box; }
    body { margin: 0; background: var(--paper); color: var(--ink); font-family: var(--sans); overflow-x: hidden; }
    a { color: inherit; }

    /* ---------- décor animé ---------- */
    .bg-dots {
        position: fixed; inset: 0; pointer-events: none; z-index: 0;
        background-image: radial-gradient(rgba(10,122,63,.10) 1.5px, transparent 1.5px);
        background-size: 34px 34px;
        mask-image: radial-gradient(ellipse 80% 60% at 50% 40%, #000 30%, transparent 75%);
        -webkit-mask-image: radial-gradient(ellipse 80% 60% at 50% 40%, #000 30%, transparent 75%);
    }
    .orb {
        position: fixed; border-radius: 50%; filter: blur(70px); opacity: .35;
        pointer-events: none; z-index: 0;
    }
    .orb-1 { width: 420px; height: 420px; background: #bfe6cf; top: -120px; left: -100px; animation: drift1 14s ease-in-out infinite alternate; }
    .orb-2 { width: 360px; height: 360px; background: #f6d9dc; bottom: -100px; right: -80px; animation: drift2 17s ease-in-out infinite alternate; }
    @keyframes drift1 { to { transform: translate(70px, 50px) scale(1.1); } }
    @keyframes drift2 { to { transform: translate(-60px, -60px) scale(.92); } }

    /* ---------- mise en page ---------- */
    main {
        position: relative; z-index: 1;
        min-height: 62vh; display: flex; flex-direction: column; align-items: center;
        justify-content: center; text-align: center; padding: 64px 20px;
    }
    .stage { position: relative; margin-bottom: 8px; }

    /* ---------- code animé ---------- */
    .code {
        font: 900 clamp(84px, 15vw, 160px)/1 var(--serif);
        letter-spacing: -4px; display: inline-flex;
    }
    .code span {
        display: inline-block;
        animation: digitIn .7s cubic-bezier(.2,1.4,.4,1) both;
        animation-delay: calc(var(--i) * .12s);
    }
    @keyframes digitIn {
        0% { opacity: 0; transform: translateY(46px) rotate(6deg) scale(.6); filter: blur(6px); }
        60% { opacity: 1; transform: translateY(-8px) rotate(-2deg) scale(1.06); filter: blur(0); }
        100% { transform: translateY(0) rotate(0) scale(1); }
    }
    .code .accent { color: var(--accent, var(--green)); }

    /* ---------- icône animée ---------- */
    .icon-wrap {
        width: 92px; height: 92px; margin: 0 auto 10px; border-radius: 26px;
        display: flex; align-items: center; justify-content: center;
        background: var(--soft, var(--green-soft)); color: var(--accent, var(--green));
        animation: iconFloat 4.5s ease-in-out infinite;
        box-shadow: 0 14px 34px rgba(10,122,63,.16);
    }
    @keyframes iconFloat {
        0%, 100% { transform: translateY(0) rotate(-2deg); }
        50% { transform: translateY(-10px) rotate(2deg); }
    }
    .icon-wrap svg { width: 46px; height: 46px; }

    /* ---------- texte ---------- */
    h1 {
        margin: 20px 0 10px; font: 700 clamp(22px, 3.4vw, 30px) var(--serif);
        color: var(--navy); animation: fadeUp .8s ease .35s both;
    }
    .lead {
        margin: 0 0 12px; color: var(--muted); font-size: 16px; max-width: 520px;
        line-height: 1.7; animation: fadeUp .8s ease .45s both;
    }
    .hint {
        margin: 0 0 30px; color: var(--muted); font-size: 13.5px; max-width: 520px;
        line-height: 1.6; animation: fadeUp .8s ease .55s both;
    }
    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(18px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* ---------- boutons ---------- */
    .actions { display: flex; gap: 14px; flex-wrap: wrap; justify-content: center; animation: fadeUp .8s ease .65s both; }
    .btn {
        display: inline-block; padding: 13px 30px; border-radius: 999px;
        background: linear-gradient(135deg, var(--red), #a21826); color: #fff;
        font: 700 14px var(--sans); text-decoration: none;
        box-shadow: 0 8px 20px rgba(200,32,47,.3);
        transition: transform .18s ease, box-shadow .18s ease;
    }
    .btn:hover { transform: translateY(-2px); box-shadow: 0 12px 26px rgba(200,32,47,.38); }
    .btn-ghost {
        background: #fff; color: var(--ink); border: 1.5px solid var(--line);
        box-shadow: none;
    }
    .btn-ghost:hover { border-color: var(--accent, var(--green)); color: var(--accent, var(--green)); box-shadow: 0 8px 18px rgba(10,122,63,.12); }

    /* ---------- fil d'ariane / suggestion ---------- */
    .meta {
        margin-top: 34px; display: flex; gap: 18px; flex-wrap: wrap; justify-content: center;
        font-size: 13px; color: var(--muted); animation: fadeUp .8s ease .75s both;
    }
    .meta a { color: var(--accent, var(--green)); font-weight: 600; text-decoration: none; }
    .meta a:hover { text-decoration: underline; }

    /* ---------- header minimal ---------- */
    .topbar { border-bottom: 1px solid var(--line); position: relative; z-index: 2; }
    .topbar-in { width: min(1180px, calc(100% - 40px)); margin: 0 auto; padding: 18px 0; display: flex; align-items: center; justify-content: space-between; }
    .brand { display: inline-flex; align-items: center; gap: 12px; text-decoration: none; }
    .brand img { height: 44px; }
    .brand span { font: 900 20px var(--serif); color: var(--ink); }
    .brand span b { color: var(--green); }
    .topbar-links { display: flex; gap: 18px; font-size: 13.5px; }
    .topbar-links a { color: var(--muted); text-decoration: none; font-weight: 600; }
    .topbar-links a:hover { color: var(--green); }

    @media (prefers-reduced-motion: reduce) {
        *, *::before, *::after { animation: none !important; transition: none !important; }
    }
</style>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@700;900&family=Source+Sans+3:wght@400;600;700&display=swap" rel="stylesheet">
