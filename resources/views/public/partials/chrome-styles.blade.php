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
            .topbar-links a:nth-child(n+2) { display: none; }
            .site-footer .cols { grid-template-columns: 1fr; gap: 24px; }
        }
