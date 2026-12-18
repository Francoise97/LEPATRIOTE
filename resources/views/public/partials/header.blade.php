@php
    $publicCategories = \App\Models\Category::active()
        ->whereNull('parent_id')
        ->with(['children' => fn ($query) => $query->where('is_active', true)->orderBy('order')->orderBy('name')])
        ->orderBy('order')->orderBy('name')->get();
@endphp
<a class="skip-link" href="#contenu">{{ $ui['common.skip_to_content'] ?? 'Aller au contenu' }}</a>
<header class="site-topbar">
    <div class="w topbar-inner">
        <span>{{ now()->locale(app()->getLocale())->translatedFormat('l d F Y') }}</span>
        <span class="topbar-links">
            <span class="lang-switch" aria-label="Langue / Language">
                <a href="{{ request()->fullUrlWithQuery(['lang' => 'fr']) }}" class="{{ app()->getLocale() === 'fr' ? 'on' : '' }}" @if(app()->getLocale()==='fr') aria-current="true" @endif>FR</a>
                <a href="{{ request()->fullUrlWithQuery(['lang' => 'en']) }}" class="{{ app()->getLocale() === 'en' ? 'on' : '' }}" @if(app()->getLocale()==='en') aria-current="true" @endif>EN</a>
            </span>
            <button type="button" class="theme-toggle" id="theme-toggle" aria-label="Mode sombre / clair"><span class="material-icons" aria-hidden="true">dark_mode</span></button>
            <a href="{{ route('home') }}#newsletter">{{ $ui['nav.newsletter'] ?? 'Newsletter' }}</a>
            <a href="{{ route('jobs.index') }}">{{ $ui['nav.jobs'] ?? 'Emplois & Stages' }}</a>
            @auth
                <form method="POST" action="{{ url('/logout') }}" style="display:inline">
                    @csrf
                    <button type="submit" class="topbar-link-btn">{{ $ui['nav.logout'] ?? 'Déconnexion' }}</button>
                </form>
            @endauth
        </span>
    </div>
</header>

<div class="masthead">
    <div class="w masthead-inner">
        <a class="brand" href="{{ route('home') }}" aria-label="Le Patriote, accueil">
            <img class="lg" src="{{ asset('images/logo.png') }}" alt="">
            <span class="brand-text">LE <b>PATRIOTE</b></span>
        </a>
        <p class="slo">{{ $ui['topbar.tagline'] ?? 'L’actualité, au cœur de l’essentiel' }}</p>
    </div>
</div>

<nav class="site-nav" aria-label="Rubriques">
    <div class="w">
        <ul>
            <li class="{{ request()->routeIs('home') ? 'on' : '' }}"><a href="{{ route('home') }}">{{ $ui['nav.home'] ?? 'Accueil' }}</a></li>
            @php
                $navMainCategories = $publicCategories->take(5);
                $navOtherCategories = $publicCategories->skip(5);
                $otherSlugs = $navOtherCategories->pluck('slug')
                    ->merge($navOtherCategories->flatMap(fn ($c) => $c->children->pluck('slug')));
                $isOtherCurrent = request()->routeIs('category.show') && $otherSlugs->contains(request()->route('slug'));
            @endphp
            @foreach($navMainCategories as $navCategory)
                @php($isCurrent = request()->routeIs('category.show') && request()->route('slug') === $navCategory->slug)
                <li class="{{ $isCurrent ? 'on' : '' }}{{ $navCategory->children->isNotEmpty() ? ' has-dd' : '' }}">
                    <a href="{{ route('category.show', $navCategory->slug) }}">{{ $navCategory->name }}</a>
                    @if($navCategory->children->isNotEmpty())
                        <div class="dd">
                            @foreach($navCategory->children as $childCategory)
                                <a href="{{ route('category.show', $childCategory->slug) }}">{{ $childCategory->name }}</a>
                            @endforeach
                        </div>
                        <button type="button" class="dd-caret" aria-label="Sous-rubriques de {{ $navCategory->name }}" aria-expanded="false"><span class="material-icons" aria-hidden="true">expand_more</span></button>
                    @endif
                </li>
            @endforeach
            @if($navOtherCategories->isNotEmpty())
                <li class="has-dd {{ $isOtherCurrent ? 'on' : '' }}">
                    <a href="{{ route('rubriques') }}">Autres</a>
                    <div class="dd">
                        @foreach($navOtherCategories as $otherCategory)
                            <a href="{{ route('category.show', $otherCategory->slug) }}">{{ $otherCategory->name }}</a>
                            @foreach($otherCategory->children as $childCategory)
                                <a href="{{ route('category.show', $childCategory->slug) }}" style="padding-left:22px;">— {{ $childCategory->name }}</a>
                            @endforeach
                        @endforeach
                        <a href="{{ route('rubriques') }}" style="font-weight:700;border-top:1px solid var(--line, #e4e8e5);margin-top:4px;padding-top:8px;">Toutes les rubriques →</a>
                    </div>
                    <button type="button" class="dd-caret" aria-label="Autres rubriques" aria-expanded="false"><span class="material-icons" aria-hidden="true">expand_more</span></button>
                </li>
            @endif
            <li class="{{ request()->routeIs('rubriques') ? 'on' : '' }}"><a href="{{ route('rubriques') }}">Rubriques</a></li>
            <li class="{{ request()->routeIs('scores') ? 'on' : '' }}"><a href="{{ route('scores') }}">Scores</a></li>
            <li class="{{ request()->routeIs('jobs.*') ? 'on' : '' }}"><a href="{{ route('jobs.index') }}">{{ $ui['nav.jobs'] ?? 'Emplois & Stages' }}</a></li>
        </ul>
    </div>
</nav>
<script>
(function () {
    document.querySelectorAll('.dd-caret').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var item = btn.closest('li');
            var open = item.classList.toggle('open');
            btn.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
    });
})();
</script>
<script>
(function () {
    var btn = document.getElementById('theme-toggle');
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
</script>
