@php
    $publicCategories = \App\Models\Category::active()
        ->whereNull('parent_id')
        ->with(['children' => fn ($query) => $query->where('is_active', true)->orderBy('order')->orderBy('name')])
        ->orderBy('order')->orderBy('name')->get();
@endphp
@php
// AdSense global code in head
$adsenseEnabled = \App\Models\Setting::get('adsense_enabled', '0') === '1';
$adsenseGlobalCode = '';
$adsenseMetaTag = '';
if ($adsenseEnabled) {
    $adsenseGlobalCode = htmlspecialchars_decode(\App\Models\Setting::get('adsense_global_code', ''), ENT_QUOTES);
    $adsenseMetaTag = \App\Models\Setting::get('adsense_meta_tag', '');
}
@endphp
<a class="skip-link" href="#contenu">{{ __('messages.skip_to_content') }}</a>
@if($adsenseEnabled && !empty($adsenseGlobalCode))
    {!! $adsenseGlobalCode !!}
@endif
@if($adsenseEnabled && !empty($adsenseMetaTag))
    {!! $adsenseMetaTag !!}
@endif
<header class="site-topbar">
    <div class="w topbar-inner">
        <span>{{ now()->locale(app()->getLocale())->translatedFormat('l d F Y') }}</span>
        <span class="topbar-links">
            @include('public.partials.language-switcher')
            <button type="button" class="theme-toggle" id="theme-toggle" aria-label="{{ __('messages.dark_mode') }} / {{ __('messages.light_mode') }}"><span class="material-icons" aria-hidden="true">dark_mode</span></button>
            <a href="{{ route('home') }}#newsletter">{{ __('messages.newsletter') }}</a>
            <a href="{{ route('jobs.index') }}">{{ __('messages.jobs') }}</a>
            @auth
                <form method="POST" action="{{ url('/logout') }}" style="display:inline">
                    @csrf
                    <button type="submit" class="topbar-link-btn">{{ __('messages.logout') }}</button>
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
            <li class="{{ request()->routeIs('home') ? 'on' : '' }}"><a href="{{ route('home') }}">{{ __('messages.home') }}</a></li>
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
                        <button type="button" class="dd-caret" aria-label="{{ __('messages.rubriques') }}: {{ $navCategory->name }}" aria-expanded="false"><span class="material-icons" aria-hidden="true">expand_more</span></button>
                    @endif
                </li>
            @endforeach
            @if($navOtherCategories->isNotEmpty())
                <li class="has-dd {{ $isOtherCurrent ? 'on' : '' }}">
                    <a href="{{ route('rubriques') }}">{{ __('messages.other') }}</a>
                    <div class="dd">
                        @foreach($navOtherCategories as $otherCategory)
                            <a href="{{ route('category.show', $otherCategory->slug) }}">{{ $otherCategory->name }}</a>
                            @foreach($otherCategory->children as $childCategory)
                                <a href="{{ route('category.show', $childCategory->slug) }}" style="padding-left:22px;">— {{ $childCategory->name }}</a>
                            @endforeach
                        @endforeach
                        <a href="{{ route('rubriques') }}" style="font-weight:700;border-top:1px solid var(--line, #e4e8e5);margin-top:4px;padding-top:8px;">{{ __('messages.all_categories') }} →</a>
                    </div>
                    <button type="button" class="dd-caret" aria-label="{{ __('messages.rubriques') }}" aria-expanded="false"><span class="material-icons" aria-hidden="true">expand_more</span></button>
                </li>
            @endif
            <li class="{{ request()->routeIs('rubriques') ? 'on' : '' }}"><a href="{{ route('rubriques') }}">{{ __('messages.rubriques') }}</a></li>
            <li class="{{ request()->routeIs('scores') ? 'on' : '' }}"><a href="{{ route('scores') }}">{{ __('messages.scores') }}</a></li>
            <li class="{{ request()->routeIs('jobs.*') ? 'on' : '' }}"><a href="{{ route('jobs.index') }}">{{ __('messages.jobs') }}</a></li>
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
