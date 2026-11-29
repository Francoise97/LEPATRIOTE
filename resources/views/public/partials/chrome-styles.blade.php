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
        body { margin: 0; background: var(--bg); color: var(--text); font: 16px/1.6 var(--sans); }
        a { color: inherit; }
        h1, h2, h3, h4, h5 { font-family: var(--serif); color: var(--ink); line-height: 1.25; }
        .container, .w { width: min(1180px, calc(100% - 48px)); margin: 0 auto; }

        /* Barre supérieure verte */
        .site-topbar { background: var(--green); color: #fff; font-size: 12px; }
        .topbar-inner { min-height: 36px; display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap; padding-top: 6px; padding-bottom: 6px; }
        .topbar-links a, .topbar-link-btn { margin-left: 18px; color: #fff; opacity: .9; text-decoration: none; font: inherit; background: none; border: 0; padding: 0; cursor: pointer; }
        .topbar-links a:hover, .topbar-link-btn:hover { opacity: 1; text-decoration: underline; }
        @font-face { font-family: 'Material Icons'; font-style: normal; font-weight: 400; font-display: block; src: url('/fonts/material-icons.woff2') format('woff2'), url('/fonts/material-icons.ttf') format('truetype'); }
        .material-icons { font-family: 'Material Icons'; font-weight: normal; font-style: normal; font-size: 24px; line-height: 1; letter-spacing: normal; text-transform: none; display: inline-block; white-space: nowrap; word-wrap: normal; direction: ltr; -webkit-font-smoothing: antialiased; text-rendering: optimizeLegibility; }
        .theme-toggle { margin-left: 10px; padding: 4px 10px; border: 1px solid rgba(255,255,255,.4); border-radius: 999px; background: none; color: #fff; font-size: 13px; cursor: pointer; opacity: .9; display: inline-flex; align-items: center; }
        .theme-toggle:hover { opacity: 1; }
        .theme-toggle .material-icons { font-size: 19px; vertical-align: -3px; }
        :focus-visible { outline: 2px solid var(--red); outline-offset: 2px; border-radius: 4px; }
        .skip-link { position: absolute; left: -9999px; top: 0; z-index: 100; background: var(--green); color: #fff; padding: 10px 18px; border-radius: 0 0 12px 0; font-weight: 700; text-decoration: none; }
        .skip-link:focus { left: 0; }

        /* En-tête : grand logo + slogan */
        .masthead { padding: 26px 24px 20px; }
        .masthead-inner { display: flex; align-items: center; justify-content: space-between; gap: 20px; flex-wrap: wrap; }
        .brand { display: flex; align-items: center; text-decoration: none; }
        .brand .lg { height: 104px; width: auto; max-width: 100%; display: block; transition: transform .4s var(--ease); }
        .brand:hover .lg { transform: scale(1.04); }
        .brand-text { font: 900 32px var(--serif); color: var(--ink); letter-spacing: -.5px; line-height: 1; }
        .brand-text b { color: var(--green); }
        .flogo-text { font: 900 20px var(--serif); color: var(--ink); letter-spacing: -.3px; }
        .flogo-text b { color: var(--green); }
        .slo { margin: 0; font: italic 700 17px var(--serif); color: var(--green); display: flex; align-items: center; gap: 12px; }
        .slo::before { content: ''; width: 32px; height: 3px; background: var(--red); flex: none; }

        /* Navigation pilules */
        .site-nav { position: sticky; top: 0; z-index: 40; background: rgba(255,255,255,.82); -webkit-backdrop-filter: saturate(1.4) blur(14px); backdrop-filter: saturate(1.4) blur(14px); border-bottom: 1px solid var(--line); }
        .site-nav .w { display: flex; align-items: center; }
        .site-nav ul { list-style: none; margin: 0; padding: 8px 0; display: flex; flex-wrap: wrap; gap: 4px; }
        .site-nav li { position: relative; }
        .site-nav li a { display: block; padding: 8px 16px; border-radius: 999px; font-weight: 700; font-size: 14px; color: var(--ink); text-decoration: none; transition: background .25s, color .25s; }
        .site-nav li:hover a { background: var(--green-soft); color: var(--green); }
        .site-nav li.on a { background: var(--green); color: #fff; }
        .site-nav li.has-dd > a::after { content: '▾'; margin-left: 6px; font-size: 10px; opacity: .6; }
        .dd { position: absolute; top: 100%; left: 0; min-width: 190px; background: var(--bg); border: 1px solid var(--line); border-top: 2px solid var(--green); border-radius: 14px; box-shadow: var(--sh, 0 10px 30px rgba(16,32,24,.07)); opacity: 0; visibility: hidden; transform: translateY(6px); transition: .25s var(--ease); z-index: 45; overflow: hidden; }
        .site-nav li.has-dd:hover .dd, .site-nav li.has-dd:focus-within .dd, .site-nav li.has-dd.open .dd { opacity: 1; visibility: visible; transform: none; }
        .dd-caret { display: none; }
        .dd a { display: block; padding: 10px 16px; font-size: 14px; color: var(--ink); text-decoration: none; }
        .dd a:hover { background: var(--green-soft); color: var(--green); }
        .admin-lock { display: inline-flex; align-items: center; margin-left: 10px; color: #b8c4bc; opacity: .65; vertical-align: -2px; transition: opacity .25s, color .25s; }
        .admin-lock:hover { opacity: 1; color: #fff; }
        .admin-lock svg { width: 14px; height: 14px; }

        /* Pied de page */
        .site-footer { position: relative; overflow: hidden; margin-top: 30px; background: linear-gradient(180deg,#0f2a1c,#0a1c13); color: #b8c4bc; font-size: 14px; border-radius: 32px 32px 0 0; }
        .site-footer::before { content: 'Le Patriote'; position: absolute; left: 50%; top: 6px; transform: translateX(-50%); font: 900 clamp(50px,12vw,150px)/1 var(--serif); color: #fff; opacity: .05; white-space: nowrap; pointer-events: none; letter-spacing: -3px; }
        .site-footer .cols { position: relative; display: grid; grid-template-columns: 2fr 1fr 1fr 1fr; gap: 32px; padding: 44px 24px 30px; }
        .fcol-brand .flogo { display: inline-flex; align-items: center; gap: 10px; background: #fff; padding: 8px 14px; border-radius: 12px; margin-bottom: 12px; }
        .flogo img { height: 52px; width: auto; display: block; }
        .flogo { text-decoration: none; }
        .fslogan { margin: 0; font: italic 600 14px var(--serif); color: #9fb3a8; }
        .site-footer h5 { color: #fff; margin: 0 0 12px; font: 700 15px var(--serif); }
        .site-footer a { display: block; padding: 3px 0; color: #b8c4bc; text-decoration: none; transition: color .25s, padding-left .25s; }
        .site-footer a:hover { color: #fff; padding-left: 6px; }
        .site-footer .c { position: relative; border-top: 1px solid #234032; text-align: center; padding: 16px; font-size: 13px; }

        @media (max-width: 991px) {
            .site-footer .cols { grid-template-columns: 1fr 1fr; }
        }
        @media (max-width: 700px) {
            .w, .container { padding: 0 16px; }
            .masthead { padding: 20px 16px 16px; }
            .brand .lg { height: 84px; }
            .brand-text { font-size: 24px; }
            .flogo-text { font-size: 17px; }
            .slo { display: none; }
            .topbar-inner > span:first-child { display: none; }
            .topbar-links a:nth-child(n+2) { display: none; }
            .dd-caret { display: inline-flex; align-items: center; justify-content: center; width: 26px; height: 26px; margin-left: 2px; padding: 0; border: 0; border-radius: 8px; background: none; color: var(--ink); cursor: pointer; vertical-align: middle; }
            .dd-caret .material-icons { font-size: 18px; }
            .dd-caret[aria-expanded="true"] .material-icons { transform: rotate(180deg); }
            .site-nav li { flex: none; }
            .site-nav a { white-space: nowrap; }
            .site-footer .cols { grid-template-columns: 1fr; gap: 24px; }
        }

/* Language switcher */
.lang-switch { display: inline-flex; margin-left: 14px; border: 1px solid rgba(255,255,255,.4); border-radius: 999px; overflow: hidden; vertical-align: middle; }
.lang-switch a { padding: 2px 10px; font-size: 11px; font-weight: 700; color: #fff; text-decoration: none; opacity: .75; }
.lang-switch a.on { background: rgba(255,255,255,.22); opacity: 1; }
.lang-switch a + a { border-left: 1px solid rgba(255,255,255,.4); }

/* ===== Mode sombre ===== */
html[data-theme="dark"] {
    --ink: #e9f0ea;
    --text: #cfd9d2;
    --muted: #93a398;
    --line: #2a3a30;
    --bg: #0c130f;
    --alt: #131c16;
    --paper: #0c130f;
    --canvas: #0c130f;
    --white: #16211b;
    --green-soft: #123020;
    --navy: #e9f0ea;
    --navy-deep: #0c130f;
    --navy-soft: #075c30;
    --sh: 0 1px 2px rgba(0,0,0,.4), 0 10px 30px rgba(0,0,0,.45);
    color-scheme: dark;
}
[data-theme="dark"] body { background: var(--bg); }
[data-theme="dark"] .category-heading, [data-theme="dark"] .page-heading, [data-theme="dark"] .article-card, [data-theme="dark"] .info-card, [data-theme="dark"] .contact-form, [data-theme="dark"] .offer-form, [data-theme="dark"] .legal-body, [data-theme="dark"] .related-card, [data-theme="dark"] .comment, [data-theme="dark"] .share-box, [data-theme="dark"] .article-hero { background: rgba(24,34,28,.85); border-color: rgba(255,255,255,.08); }
[data-theme="dark"] .offer-card, [data-theme="dark"] .apply-box, [data-theme="dark"] .comments-section { background: rgba(24,34,28,.85); border-color: rgba(255,255,255,.08); }
[data-theme="dark"] .featured-image { background: #101a14; }
[data-theme="dark"] .article-gallery figure { background: #101a14; }
[data-theme="dark"] .share-actions a, [data-theme="dark"] .share-actions button { background: #101a14; color: var(--text); border-color: var(--line); }
[data-theme="dark"] .author-avatar { background: #1c2620; color: var(--text); }
[data-theme="dark"] .back-link { color: var(--green); }
[data-theme="dark"] .site-nav { background: rgba(12,19,15,.85); border-bottom-color: var(--line); }
[data-theme="dark"] .site-nav li a { color: var(--text); }
[data-theme="dark"] .dd { background: #16211a; }
[data-theme="dark"] .dd a { color: var(--text); }
[data-theme="dark"] .type-filters a { background: #101a14; color: var(--text); border-color: var(--line); }
[data-theme="dark"] input, [data-theme="dark"] select, [data-theme="dark"] textarea { background: #101a14; color: var(--text); border-color: var(--line); }
[data-theme="dark"] .site-footer { background: #080d0a; }
[data-theme="dark"] .theme-toggle { border-color: rgba(255,255,255,.4); }
[data-theme="dark"] .pagination a, [data-theme="dark"] .pagination .pg-item { background: #101a14; color: var(--text); border-color: var(--line); }
[data-theme="dark"] .pagination a:hover { border-color: var(--green); color: var(--green); }
[data-theme="dark"] .pagination span[aria-current] > span { background: var(--green); color: #fff; border-color: var(--green); }
/* Pagination */
.pagination { display: flex; justify-content: center; margin-top: 30px; }
.pagination nav { display: flex; justify-content: center; }
.pagination nav > div { display: flex; flex-wrap: wrap; gap: 6px; justify-content: center; }
.pagination .pg-item { display: inline-flex; min-width: 38px; min-height: 38px; align-items: center; justify-content: center; padding: 7px 11px; border: 1px solid var(--line); background: var(--white, #fff); color: var(--navy); font-size: 12px; font-weight: 700; text-decoration: none; border-radius: 10px; transition: border-color .2s, color .2s, background .2s; }
.pagination a.pg-item:hover { border-color: var(--green); color: var(--green); }
.pagination .pg-disabled { opacity: .4; cursor: default; }
.pagination .pg-ellipsis { padding: 7px 4px; color: var(--muted); font-size: 12px; }
.pagination span[aria-current] > span.pg-item, .pagination span[aria-current] > span { border-color: var(--green); background: var(--green); color: #fff; }
@media (max-width: 540px) { .pagination .pg-item { min-width: 34px; min-height: 34px; padding: 6px 9px; font-size: 11px; } }
