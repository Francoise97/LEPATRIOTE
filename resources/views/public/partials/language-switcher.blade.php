<div class="language-switcher">
    <button class="lang-btn" onclick="toggleLanguageMenu()">
        <span class="current-lang">{{ strtoupper(app()->getLocale()) }}</span>
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M6 9l6 6 6-6"/>
        </svg>
    </button>
    <div class="lang-menu" id="langMenu">
        <a href="{{ request()->fullUrlWithQuery(['lang' => 'fr']) }}" class="lang-option {{ app()->getLocale() === 'fr' ? 'active' : '' }}">
            🇫🇷 Français
        </a>
        <a href="{{ request()->fullUrlWithQuery(['lang' => 'en']) }}" class="lang-option {{ app()->getLocale() === 'en' ? 'active' : '' }}">
            🇬🇧 English
        </a>
    </div>
</div>

<style>
.language-switcher {
    position: relative;
    display: inline-block;
}

.lang-btn {
    display: flex;
    align-items: center;
    gap: 6px;
    padding: 8px 16px;
    background: var(--green);
    color: white;
    border: none;
    border-radius: 20px;
    cursor: pointer;
    font-size: 14px;
    font-weight: 600;
    transition: all 0.2s ease;
}

.lang-btn:hover {
    background: var(--green-dark);
    transform: translateY(-1px);
}

.lang-menu {
    position: absolute;
    top: calc(100% + 8px);
    right: 0;
    background: white;
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.15);
    overflow: hidden;
    display: none;
    min-width: 150px;
    z-index: 1000;
}

.lang-menu.show {
    display: block;
}

.lang-option {
    display: block;
    padding: 12px 16px;
    color: var(--text);
    text-decoration: none;
    transition: background 0.2s ease;
}

.lang-option:hover {
    background: var(--alt);
}

.lang-option.active {
    background: var(--green-soft);
    color: var(--green);
    font-weight: 600;
}
</style>

<script>
function toggleLanguageMenu() {
    const menu = document.getElementById('langMenu');
    menu.classList.toggle('show');
}

// Fermer le menu en cliquant ailleurs
document.addEventListener('click', function(e) {
    const switcher = document.querySelector('.language-switcher');
    if (!switcher.contains(e.target)) {
        document.getElementById('langMenu').classList.remove('show');
    }
});
</script>
