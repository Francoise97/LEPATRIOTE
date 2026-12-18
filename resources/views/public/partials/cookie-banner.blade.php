<div id="lp-cookie-banner" class="lp-cookie" role="dialog" aria-live="polite" aria-label="Consentement aux cookies" hidden>
    <div class="lp-cookie-text">
        <strong>Cookies &amp; données personnelles</strong>
        Nous utilisons des cookies techniques nécessaires au site et, avec votre accord, des cookies de mesure d’audience (Google Analytics / Matomo).
        <a href="{{ route('legal.confidentialite') }}">Politique de confidentialité</a>
    </div>
    <div class="lp-cookie-actions">
        <button type="button" class="lp-cookie-btn lp-cookie-refuse" id="lp-cookie-refuse">Refuser</button>
        <button type="button" class="lp-cookie-btn lp-cookie-accept" id="lp-cookie-accept">Tout accepter</button>
    </div>
</div>
<style>
.lp-cookie {
    position: fixed; left: 50%; bottom: 18px; transform: translateX(-50%) translateY(140%);
    z-index: 9999; width: min(760px, calc(100% - 28px));
    display: flex; flex-wrap: wrap; align-items: center; gap: 14px; justify-content: space-between;
    padding: 16px 20px; border-radius: 16px;
    background: #16201a; color: #e8efe9;
    box-shadow: 0 18px 44px rgba(10,20,14,.4);
    font-size: 13px; line-height: 1.55;
    transition: transform .45s cubic-bezier(.22,.61,.36,1);
}
.lp-cookie.show { transform: translateX(-50%) translateY(0); }
.lp-cookie-text { flex: 1 1 420px; }
.lp-cookie-text strong { color: #fff; }
.lp-cookie-text a { color: #8fd4ae; font-weight: 600; }
.lp-cookie-actions { display: flex; gap: 10px; flex-shrink: 0; }
.lp-cookie-btn { padding: 9px 18px; border-radius: 999px; font: 700 12.5px 'Source Sans 3', Arial, sans-serif; cursor: pointer; border: 1.5px solid transparent; transition: all .2s; }
.lp-cookie-accept { background: #0a7a3f; color: #fff; }
.lp-cookie-accept:hover { background: #0d8f4b; }
.lp-cookie-refuse { background: transparent; color: #e8efe9; border-color: rgba(255,255,255,.35); }
.lp-cookie-refuse:hover { border-color: #fff; }
@media (max-width: 560px) {
    .lp-cookie { bottom: 10px; padding: 14px 16px; }
    .lp-cookie-actions { width: 100%; }
    .lp-cookie-btn { flex: 1; }
}
</style>
<script>
(function () {
    var KEY = 'lp_cookie_consent';
    var banner = document.getElementById('lp-cookie-banner');
    if (!banner) return;

    function getChoice() {
        try { return JSON.parse(localStorage.getItem(KEY) || '{}').choice || null; } catch (e) { return null; }
    }
    function setChoice(choice) {
        try { localStorage.setItem(KEY, JSON.stringify({ choice: choice, ts: Date.now() })); } catch (e) {}
        hide();
        document.dispatchEvent(new CustomEvent('lp:consent', { detail: choice }));
    }
    function show() { banner.hidden = false; requestAnimationFrame(function () { banner.classList.add('show'); }); }
    function hide() { banner.classList.remove('show'); setTimeout(function () { banner.hidden = true; }, 480); }

    if (!getChoice()) { show(); }

    document.getElementById('lp-cookie-accept').addEventListener('click', function () { setChoice('accepted'); });
    document.getElementById('lp-cookie-refuse').addEventListener('click', function () { setChoice('refused'); });
    document.addEventListener('lp:cookie-settings', show);
    document.querySelectorAll('[data-cookie-settings]').forEach(function (el) {
        el.addEventListener('click', function (e) { e.preventDefault(); show(); });
    });
})();
</script>
