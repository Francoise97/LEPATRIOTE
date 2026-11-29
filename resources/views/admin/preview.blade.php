@extends('admin.layout')

@section('title', 'Aperçu multi-écrans')

@push('styles')
    <style>
        .preview-heading { display:flex; flex-wrap:wrap; align-items:flex-start; justify-content:space-between; gap:18px; margin-bottom:22px; }
        .preview-heading h1 { margin:0 0 7px; color:#16201a; font-size:26px; }
        .preview-heading p { margin:0; color:#6b756f; font-size:13px; line-height:1.55; }
        .preview-open-link { display:inline-flex; min-height:40px; align-items:center; padding:0 14px; border-radius:7px; background:#16201a; color:white; font-size:12px; font-weight:700; text-decoration:none; }
        .preview-toolbar { display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:14px; padding:13px 15px; border:1px solid #e9e7e1; border-bottom:0; border-radius:11px 11px 0 0; background:#fff; }
        .preview-modes { display:flex; flex-wrap:wrap; gap:8px; }
        .preview-mode, .preview-reload { min-height:36px; padding:0 12px; border:1px solid #d5ddd8; border-radius:6px; background:#fff; color:#4a5a52; font:inherit; font-size:12px; font-weight:650; cursor:pointer; }
        .preview-mode[aria-pressed="true"] { border-color:#16201a; background:#16201a; color:#fff; }
        .preview-actions { display:flex; align-items:center; gap:8px; }
        .preview-size { min-width:95px; color:#6b756f; font-size:11px; text-align:right; }
        .preview-stage { position:relative; display:flex; justify-content:center; overflow:auto; padding:40px 24px 56px; border:1px solid #e9e7e1; border-radius:0 0 11px 11px; background-color:#e4e8e5; background-image:radial-gradient(#d2cec4 1px, transparent 1px); background-size:18px 18px; perspective:1600px; }
        .preview-stage::before { content:""; position:absolute; inset:0; pointer-events:none; background:radial-gradient(ellipse at 50% 0%, rgba(255,255,255,.5), transparent 60%); }

        /* ---- Coque commune ---- */
        .preview-device { position:relative; height:75vh; min-height:560px; background:#1c1f1e; transition:width .25s ease, transform .18s ease-out; transform-style:preserve-3d; will-change:transform; }
        .preview-bezel { position:absolute; inset:0; overflow:hidden; background:#fff; }
        .preview-frame { display:block; width:100%; height:100%; border:0; background:white; }

        /* ---- Ordinateur : fenêtre de navigateur ---- */
        .preview-device[data-mode="desktop"] { width:100%; min-width:320px; border-radius:12px; box-shadow:0 24px 60px rgba(16,32,24,.28), 0 4px 14px rgba(16,32,24,.14); }
        .preview-chrome { position:absolute; top:0; left:0; right:0; z-index:2; display:none; align-items:center; gap:7px; height:38px; padding:0 14px; background:#e9e7e1; border-bottom:1px solid #d2cec4; }
        .preview-chrome i { width:11px; height:11px; border-radius:50%; }
        .preview-chrome i:nth-child(1) { background:#ff5f57; }
        .preview-chrome i:nth-child(2) { background:#febc2e; }
        .preview-chrome i:nth-child(3) { background:#28c840; }
        .preview-chrome span { margin-left:10px; flex:1; padding:4px 14px; border-radius:7px; background:#fff; color:#8a8578; font-size:11px; text-align:center; }
        .preview-device[data-mode="desktop"] .preview-chrome { display:flex; }
        .preview-device[data-mode="desktop"] .preview-bezel { top:38px; border-radius:0 0 11px 11px; }

        /* ---- Tablette : dalle fine ---- */
        .preview-device[data-mode="tablet"] { width:768px; max-width:100%; border-radius:22px; box-shadow:0 24px 60px rgba(16,32,24,.28); }
        .preview-device[data-mode="tablet"][data-orientation="landscape"] { width:1024px; }
        .preview-device[data-mode="tablet"] .preview-bezel { inset:12px; border-radius:12px; box-shadow:inset 0 0 0 2px #0c0e0d; }

        /* ---- Mobile : smartphone ---- */
        .preview-device[data-mode="mobile"] { width:390px; max-width:calc(100vw - 48px); height:780px; min-height:560px; border-radius:44px; box-shadow:0 28px 70px rgba(16,32,24,.32); }
        .preview-device[data-mode="mobile"][data-orientation="landscape"] { width:780px; height:390px; min-height:340px; border-radius:34px; }
        .preview-device[data-mode="mobile"][data-orientation="landscape"]::before { top:50%; left:10px; transform:translateY(-50%); width:26px; height:110px; }
        .preview-device[data-mode="mobile"][data-orientation="landscape"]::after { right:auto; left:-3px; top:50%; transform:translateY(-50%); width:64px; height:3px; }
        .preview-device[data-mode="mobile"]::before { content:""; position:absolute; top:10px; left:50%; transform:translateX(-50%); width:110px; height:26px; border-radius:20px; background:#0c0e0d; background-image:radial-gradient(circle at 50% 55%, #27435c 0 16%, #10151c 42%, transparent 44%); z-index:5; box-shadow:0 0 0 1px rgba(0,0,0,.15); }
        .preview-device[data-mode="mobile"] .preview-bezel { inset:11px; border-radius:34px; box-shadow:inset 0 0 0 2px #0c0e0d; }
        .preview-device[data-mode="mobile"]::after { content:""; position:absolute; right:-3px; top:170px; width:3px; height:64px; border-radius:2px; background:#3a3f3c; }
        .preview-device[data-mode="mobile"][data-orientation="landscape"] .preview-bezel { border-radius:24px; }

        /* ---- Barre d'état mobile / tablette (heure, réseau, batterie) ---- */
        .device-statusbar { position:absolute; z-index:3; display:none; align-items:center; justify-content:space-between; height:30px; padding:0 18px 0 60px; color:#0c0e0d; font-size:clamp(10px,2.4vw,12px); font-weight:700; letter-spacing:.2px; background:rgba(255,255,255,.72); -webkit-backdrop-filter:blur(8px); backdrop-filter:blur(8px); pointer-events:none; }
        .device-statusbar span { white-space:nowrap; }
        /* Mobile : dans l'écran (inset 11px), coins supérieurs arrondis */
        .preview-device[data-mode="mobile"] .device-statusbar { top:11px; left:11px; right:11px; display:flex; border-radius:22px 22px 0 0; }
        .preview-device[data-mode="mobile"][data-orientation="landscape"] .device-statusbar { top:11px; left:11px; right:11px; height:24px; padding:0 56px 0 40px; border-radius:22px 22px 0 0; font-size:clamp(9px,1.8vw,11px); }
        /* Tablette : dans l'écran (inset 12px) */
        .preview-device[data-mode="tablet"] .device-statusbar { top:12px; left:12px; right:12px; display:flex; height:26px; padding:0 20px; border-radius:10px 10px 0 0; }
        .statusbar-icons { display:flex; align-items:center; gap:.45em; }
        .statusbar-icons svg { width:1.15em; height:1.15em; display:block; }
        .battery { display:flex; align-items:center; gap:.2em; }
        .battery i { display:block; width:1.7em; height:.85em; border:1.5px solid #0c0e0d; border-radius:.2em; position:relative; }
        .battery i::before { content:""; position:absolute; inset:.15em; right:.4em; background:#0c0e0d; border-radius:.1em; }
        .battery i::after { content:""; position:absolute; right:-.35em; top:.2em; width:.2em; height:.45em; background:#0c0e0d; border-radius:0 .2em .2em 0; }
        /* Indicateur home (mobile portrait) */
        .home-indicator { position:absolute; bottom:19px; left:50%; transform:translateX(-50%); z-index:3; width:120px; height:5px; border-radius:4px; background:rgba(12,14,13,.75); display:none; pointer-events:none; }
        .preview-device[data-mode="mobile"]:not([data-orientation="landscape"]) .home-indicator { display:block; }

        /* ---- Bureau Windows : taskbar ---- */
        .win-taskbar { position:absolute; left:0; right:0; bottom:0; z-index:3; display:none; align-items:center; height:48px; padding:0 10px; background:rgba(243,243,243,.86); -webkit-backdrop-filter:blur(14px); backdrop-filter:blur(14px); border-top:1px solid rgba(0,0,0,.08); box-shadow:0 -1px 12px rgba(0,0,0,.08); border-radius:0 0 10px 10px; overflow:hidden; }
        .preview-device[data-mode="desktop"] .win-taskbar { display:flex; }
        .preview-device[data-mode="desktop"][data-theme="dark"] .win-taskbar { background:rgba(32,32,32,.88); border-top-color:rgba(255,255,255,.08); }
        .taskbar-center { position:absolute; left:50%; transform:translateX(-50%); display:flex; align-items:center; gap:4px; height:100%; }
        .taskbar-icon { display:grid; place-items:center; width:40px; height:40px; border-radius:8px; border:0; background:none; cursor:pointer; transition:background .15s; }
        .taskbar-icon:hover { background:rgba(0,0,0,.07); }
        .taskbar-icon svg, .taskbar-icon img { width:24px; height:24px; }
        .taskbar-tray { margin-left:auto; display:flex; align-items:center; gap:12px; color:#1b1b1b; font-size:12px; }
        .preview-device[data-mode="desktop"][data-theme="dark"] .taskbar-tray { color:#eee; }
        .taskbar-clock { text-align:right; line-height:1.25; font-weight:600; }
        .taskbar-clock small { display:block; font-weight:400; font-size:10px; opacity:.75; }
        .win-menu-btn { display:grid; place-items:center; width:40px; height:40px; border-radius:8px; border:0; background:none; cursor:pointer; }
        .win-menu-btn:hover { background:rgba(0,0,0,.07); }
        .win-logo { display:block; width:22px; height:22px; }
        /* Menu Démarrer */
        .start-menu { position:absolute; left:10px; bottom:56px; z-index:4; display:none; width:340px; max-width:calc(100% - 20px); padding:18px 16px 14px; border-radius:12px; background:rgba(250,250,250,.97); -webkit-backdrop-filter:blur(16px); backdrop-filter:blur(16px); box-shadow:0 16px 50px rgba(0,0,0,.28); color:#1b1b1b; }
        .start-menu.open { display:block; }
        .start-search { width:100%; padding:9px 14px; margin-bottom:14px; border:1px solid #e0e0e0; border-radius:6px; background:#fff; font-size:12px; color:#1b1b1b; }
        .start-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:6px; }
        .start-tile { display:flex; flex-direction:column; align-items:center; gap:6px; padding:12px 4px; border:0; border-radius:8px; background:none; font-size:10.5px; color:#1b1b1b; cursor:pointer; }
        .start-tile:hover { background:rgba(0,0,0,.06); }
        .start-tile .tile-icon { display:grid; place-items:center; width:32px; height:32px; border-radius:7px; color:#fff; font-size:15px; font-weight:800; }
        .start-power { position:absolute; right:12px; bottom:10px; width:34px; height:34px; border-radius:7px; border:0; background:none; color:#1b1b1b; cursor:pointer; display:grid; place-items:center; }
        .start-power:hover { background:rgba(0,0,0,.06); }
        /* Boutons fenêtre (desktop) */
        .win-controls { position:absolute; top:0; right:0; z-index:4; display:none; height:38px; align-items:center; border-radius:0 12px 0 0; overflow:hidden; }
        .preview-device[data-mode="desktop"] .win-controls { display:flex; }
        .win-controls button { display:grid; place-items:center; width:46px; height:38px; border:0; background:none; color:#5a5a5a; cursor:pointer; }
        .win-controls button:hover { background:rgba(0,0,0,.08); color:#1b1b1b; }
        .win-controls button.close:hover { background:#e81123; color:#fff; }
        .win-controls svg { width:11px; height:11px; }

        @media (max-width:760px) {
            .preview-stage { padding:20px 10px 40px; }
            .preview-device { height:65vh; min-height:500px; }
            .preview-device[data-mode="mobile"] { height:720px; min-height:500px; }
        }
    </style>
@endpush

@section('content')
    <section aria-labelledby="preview-title">
        <div class="preview-heading">
            <div>
                <h1 id="preview-title">Aperçu des écrans</h1>
                <p>Consultez le site directement dans un aperçu ordinateur, tablette ou mobile.</p>
            </div>
            <a class="preview-open-link" href="{{ $previewUrl }}" target="_blank" rel="noopener noreferrer">Ouvrir le site dans un onglet ↗</a>
        </div>

        <div class="preview-toolbar" role="toolbar" aria-label="Choisir le format de l’aperçu">
            <div class="preview-modes">
                <button class="preview-mode" type="button" data-preview-mode="desktop" aria-pressed="true">Ordinateur</button>
                <button class="preview-mode" type="button" data-preview-mode="tablet" aria-pressed="false">Tablette</button>
                <button class="preview-mode" type="button" data-preview-mode="mobile" aria-pressed="false">Mobile</button>
                <button class="preview-mode" type="button" id="preview-orientation" aria-pressed="false" hidden>⟳ Paysage</button>
            </div>
            <div class="preview-actions">
                <select id="preview-page" aria-label="Page à prévisualiser" style="padding:8px 10px;border:1px solid #d5ddd8;border-radius:6px;font-size:12px;background:#fff;color:#4a5a52;">
                    @foreach($pages as $label => $url)
                        <option value="{{ $url }}" @selected($url === $previewUrl)>{{ $label }}</option>
                    @endforeach
                </select>
                <span class="preview-size" id="preview-size" aria-live="polite">Largeur adaptative</span>
                <button class="preview-reload" type="button" id="preview-reload">Actualiser</button>
            </div>
        </div>

        <div class="preview-stage">
            <div class="preview-device" id="preview-device" data-mode="desktop">
                <div class="preview-chrome" aria-hidden="true"><i></i><i></i><i></i><span>lepatriote.local</span></div>
                <div class="win-controls" aria-hidden="true">
                    <button type="button" title="Réduire"><svg viewBox="0 0 10 10"><path d="M0 5h10" stroke="currentColor" stroke-width="1"/></svg></button>
                    <button type="button" title="Agrandir"><svg viewBox="0 0 10 10"><rect x="1" y="1" width="8" height="8" fill="none" stroke="currentColor" stroke-width="1"/></svg></button>
                    <button type="button" class="close" title="Fermer"><svg viewBox="0 0 10 10"><path d="M0 0l10 10M10 0L0 10" stroke="currentColor" stroke-width="1.2"/></svg></button>
                </div>
                <div class="preview-bezel">
                    <iframe class="preview-frame" id="site-preview-frame" src="{{ $previewUrl }}" title="Aperçu direct du site Le Patriote"></iframe>
                </div>

                {{-- Barre d'état smartphone / tablette --}}
                <div class="device-statusbar" aria-hidden="true">
                    <span id="sb-time">09:41</span>
                    <span class="statusbar-icons">
                        <svg viewBox="0 0 16 12" fill="currentColor"><rect x="0" y="7" width="3" height="5" rx="1"/><rect x="4.5" y="5" width="3" height="7" rx="1"/><rect x="9" y="2.5" width="3" height="9.5" rx="1"/><rect x="13" y="0" width="3" height="12" rx="1" opacity=".35"/></svg>
                        <svg viewBox="0 0 16 12" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"><path d="M1.5 4.5a10 10 0 0 1 13 0M4 7a6.5 6.5 0 0 1 8 0M6.5 9.5a3 3 0 0 1 3 0"/><circle cx="8" cy="11" r="1" fill="currentColor" stroke="none"/></svg>
                        <span class="battery"><i></i></span>
                    </span>
                </div>
                <div class="home-indicator" aria-hidden="true"></div>

                {{-- Taskbar Windows --}}
                <div class="win-taskbar">
                    <button type="button" class="win-menu-btn" id="start-btn" title="Démarrer" aria-label="Ouvrir le menu Démarrer">
                        <svg class="win-logo" viewBox="0 0 88 88" aria-hidden="true"><rect x="0" y="0" width="42" height="42" fill="#f25022"/><rect x="46" y="0" width="42" height="42" fill="#7fba00"/><rect x="0" y="46" width="42" height="42" fill="#00a4ef"/><rect x="46" y="46" width="42" height="42" fill="#ffb900"/></svg>
                    </button>
                    <div class="taskbar-center">
                        <button type="button" class="taskbar-icon" id="tb-search" title="Recherche"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="10.5" cy="10.5" r="6.5"/><path d="m20 20-4.5-4.5"/></svg></button>
                        <button type="button" class="taskbar-icon" id="tb-files" title="Explorateur"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 7a2 2 0 0 1 2-2h4l2 2h8a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg></button>
                        <button type="button" class="taskbar-icon" id="tb-edge" title="Navigateur"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10" fill="#0c88c8"/><path d="M4 12h16M12 4c3 3.5 3 12.5 0 16M12 4c-3 3.5-3 12.5 0 16" stroke="#fff" stroke-width="1.4" fill="none"/></svg></button>
                    </div>
                    <div class="taskbar-tray">
                        <svg width="15" height="15" viewBox="0 0 16 12" fill="currentColor"><rect x="0" y="7" width="3" height="5" rx="1"/><rect x="4.5" y="5" width="3" height="7" rx="1"/><rect x="9" y="2.5" width="3" height="9.5" rx="1"/><rect x="13" y="0" width="3" height="12" rx="1" opacity=".35"/></svg>
                        <svg width="15" height="15" viewBox="0 0 16 12" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"><path d="M1.5 4.5a10 10 0 0 1 13 0M4 7a6.5 6.5 0 0 1 8 0M6.5 9.5a3 3 0 0 1 3 0"/><circle cx="8" cy="11" r="1" fill="currentColor" stroke="none"/></svg>
                        <span class="taskbar-clock"><span id="tb-time">--:--</span><small id="tb-date"></small></span>
                    </div>
                </div>

                {{-- Menu Démarrer --}}
                <div class="start-menu" id="start-menu" role="dialog" aria-label="Menu Démarrer">
                    <input class="start-search" type="text" id="start-search" placeholder="Rechercher une application">
                    <div class="start-grid" id="start-grid"></div>
                    <button type="button" class="start-power" id="start-power" title="Éteindre (ferme l'aperçu)"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 3v8"/><path d="M6.3 6.5a8 8 0 1 0 11.4 0"/></svg></button>
                </div>
            </div>
        </div>
    </section>

    <script>
        (() => {
            const device = document.getElementById('preview-device');
            const stage = document.querySelector('.preview-stage');
            const size = document.getElementById('preview-size');
            const frame = document.getElementById('site-preview-frame');
            const buttons = document.querySelectorAll('[data-preview-mode]');
            const pageSelect = document.getElementById('preview-page');
            const orientationBtn = document.getElementById('preview-orientation');
            const widths = { desktop: 'Largeur adaptative', tablet: '768 px', mobile: '390 px' };
            let landscape = false;

            buttons.forEach((button) => {
                button.addEventListener('click', () => {
                    const mode = button.dataset.previewMode;
                    device.dataset.mode = mode;
                    device.dataset.orientation = landscape ? 'landscape' : 'portrait';
                    size.textContent = mode === 'desktop' ? widths.desktop
                        : mode + (landscape ? ' — paysage' : ' — portrait');
                    buttons.forEach((item) => item.setAttribute('aria-pressed', String(item === button)));
                    orientationBtn.hidden = mode === 'desktop';
                });
            });

            orientationBtn.addEventListener('click', () => {
                if (device.dataset.mode === 'desktop') return;
                landscape = !landscape;
                orientationBtn.setAttribute('aria-pressed', String(landscape));
                orientationBtn.textContent = landscape ? '▯ Portrait' : '⟳ Paysage';
                device.dataset.orientation = landscape ? 'landscape' : 'portrait';
                size.textContent = device.dataset.mode + (landscape ? ' — paysage' : ' — portrait');
            });

            pageSelect.addEventListener('change', () => { frame.src = pageSelect.value; });

            document.getElementById('preview-reload').addEventListener('click', () => {
                frame.src = frame.src;
            });

            // ---- Horloge live (statut mobile + taskbar Windows) ----
            const sbTime = document.getElementById('sb-time');
            const tbTime = document.getElementById('tb-time');
            const tbDate = document.getElementById('tb-date');
            const tick = () => {
                const now = new Date();
                const hh = String(now.getHours()).padStart(2, '0');
                const mm = String(now.getMinutes()).padStart(2, '0');
                const label = `${hh}:${mm}`;
                if (sbTime) sbTime.textContent = label;
                if (tbTime) tbTime.textContent = label;
                if (tbDate) tbDate.textContent = now.toLocaleDateString('fr-FR', { day: '2-digit', month: '2-digit', year: 'numeric' });
            };
            tick();
            setInterval(tick, 10000);

            // ---- Menu Démarrer : tuiles = pages du site ----
            const startMenu = document.getElementById('start-menu');
            const startGrid = document.getElementById('start-grid');
            const startSearch = document.getElementById('start-search');
            const pages = @json($pages);
            const palette = ['#0a7a3f', '#c8202f', '#102b4e', '#b07d10', '#4a3d8f', '#0c88c8'];
            const tiles = Object.entries(pages).map(([label, url], i) => ({ label, url, color: palette[i % palette.length] }));

            const renderTiles = (filter = '') => {
                const q = filter.trim().toLowerCase();
                startGrid.innerHTML = '';
                tiles.filter(t => t.label.toLowerCase().includes(q)).forEach(t => {
                    const btn = document.createElement('button');
                    btn.type = 'button';
                    btn.className = 'start-tile';
                    btn.innerHTML = `<span class="tile-icon" style="background:${t.color}">${t.label.charAt(0).toUpperCase()}</span>${t.label}`;
                    btn.addEventListener('click', () => { frame.src = t.url; closeStart(); });
                    startGrid.appendChild(btn);
                });
                if (!startGrid.children.length) {
                    startGrid.innerHTML = '<p style="grid-column:1/-1;text-align:center;color:#8a8578;font-size:12px;padding:14px 0;">Aucune application</p>';
                }
            };
            renderTiles();
            startSearch.addEventListener('input', () => renderTiles(startSearch.value));

            const openStart = () => { startMenu.classList.add('open'); startSearch.value = ''; renderTiles(); startSearch.focus(); };
            const closeStart = () => startMenu.classList.remove('open');
            document.getElementById('start-btn').addEventListener('click', (e) => { e.stopPropagation(); startMenu.classList.contains('open') ? closeStart() : openStart(); });
            document.getElementById('tb-search').addEventListener('click', openStart);
            document.getElementById('tb-files').addEventListener('click', () => { frame.src = '{{ route('home') }}'; closeStart(); });
            document.getElementById('tb-edge').addEventListener('click', () => { frame.src = '{{ route('home') }}'; closeStart(); });
            stage.addEventListener('click', (e) => {
                if (!e.target.closest('.win-taskbar') && !e.target.closest('.start-menu')) closeStart();
            });
            document.addEventListener('keydown', (e) => { if (e.key === 'Escape') closeStart(); });

            // ---- Bouton power : écran de veille / rallumage ----
            const powerScreen = document.createElement('div');
            powerScreen.style.cssText = 'position:absolute;inset:0;z-index:5;display:none;place-items:center;background:#0c0e0d;color:#e8e8e8;cursor:pointer;';
            powerScreen.innerHTML = '<div style="text-align:center"><div style="font-size:34px;margin-bottom:10px;">⏻</div><div style="font-size:13px;opacity:.8;">Cliquer pour rallumer</div></div>';
            device.appendChild(powerScreen);
            powerScreen.addEventListener('click', () => { powerScreen.style.display = 'none'; });
            document.getElementById('start-power').addEventListener('click', () => {
                closeStart();
                powerScreen.style.display = 'grid';
            });

            // Effet 3D : léger tilt suivant la souris (souris uniquement)
            if (window.matchMedia('(pointer: fine)').matches) {
                stage.addEventListener('mousemove', (e) => {
                    const rect = stage.getBoundingClientRect();
                    const x = (e.clientX - rect.left) / rect.width - 0.5;
                    const y = (e.clientY - rect.top) / rect.height - 0.5;
                    device.style.transform = `rotateY(${(x * 7).toFixed(2)}deg) rotateX(${(-y * 5).toFixed(2)}deg)`;
                });
                stage.addEventListener('mouseleave', () => { device.style.transform = ''; });
            }
        })();
    </script>
@endsection
