@php
    $siteName = config('site.name');
    $seoTitle = $seoTitle ?? $siteName;
    $seoDescription = $seoDescription ?? config('site.description');
    $seoCanonical = $seoCanonical ?? url()->current();
    $seoType = $seoType ?? 'website';
    $seoImage = isset($seoImage) && $seoImage ? asset($seoImage) : asset(config('site.image'));
    $seoLocale = 'fr_FR';
@endphp
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>{{ $seoTitle }}</title>
<meta name="description" content="{{ $seoDescription }}">
<link rel="canonical" href="{{ $seoCanonical }}">
<link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
<link rel="preload" as="font" type="font/woff2" href="{{ asset('fonts/material-icons.woff2') }}" crossorigin>
<link rel="alternate" type="application/rss+xml" title="{{ $siteName }} — Fil RSS" href="{{ route('feed') }}">
<meta property="og:site_name" content="{{ $siteName }}">
<meta property="og:locale" content="{{ $seoLocale }}">
<meta property="og:type" content="{{ $seoType }}">
<meta property="og:title" content="{{ $seoTitle }}">
<meta property="og:description" content="{{ $seoDescription }}">
<meta property="og:url" content="{{ $seoCanonical }}">
<meta property="og:image" content="{{ $seoImage }}">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:image:alt" content="{{ $seoTitle }}">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:site" content="@lepatrioteinfo">
<meta name="twitter:creator" content="@lepatrioteinfo">
<meta name="twitter:title" content="{{ $seoTitle }}">
<meta name="twitter:description" content="{{ $seoDescription }}">
<meta name="twitter:image" content="{{ $seoImage }}">
<meta name="twitter:image:alt" content="{{ $seoTitle }}">
@if($seoType === 'article' && !empty($seoPublished))
<meta property="article:published_time" content="{{ $seoPublished }}">
@endif
@if(isset($seoAuthor))
<meta property="article:author" content="{{ $seoAuthor }}">
@endif
@if(isset($seoSection))
<meta property="article:section" content="{{ $seoSection }}">
@endif
@php
    $gtmId = \App\Models\Setting::get('gtm_id') ?: config('analytics.gtm_id');
@endphp
@if($gtmId)
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id={{ $gtmId }}" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
@endif
@if(!empty($seoJsonLd))
<script type="application/ld+json">{!! json_encode($seoJsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endif
<script>(function(){try{var t=localStorage.getItem('lp-theme');if(t==='dark'||(!t&&window.matchMedia('(prefers-color-scheme: dark)').matches)){document.documentElement.setAttribute('data-theme','dark');}}catch(e){}})();</script>
@php
    $gtmId = \App\Models\Setting::get('gtm_id') ?: config('analytics.gtm_id');
    $analyticsGaId = \App\Models\Setting::get('analytics_ga_id') ?: config('analytics.ga_id');
    $analyticsMatomoUrl = \App\Models\Setting::get('analytics_matomo_url') ?: config('analytics.matomo_url');
    $analyticsMatomoId = \App\Models\Setting::get('analytics_matomo_id') ?: config('analytics.matomo_id');
@endphp
@if($gtmId || $analyticsGaId || ($analyticsMatomoUrl && $analyticsMatomoId))
<script>
(function () {
    var gtmId = {!! json_encode($gtmId) !!};
    var gaId = {!! json_encode($analyticsGaId) !!};
    var matomoUrl = {!! json_encode($analyticsMatomoUrl ? rtrim($analyticsMatomoUrl, '/') : null) !!};
    var matomoId = {!! json_encode($analyticsMatomoId) !!};
    var loaded = false;
    function choice() {
        try { return JSON.parse(localStorage.getItem('lp_cookie_consent') || '{}').choice || null; } catch (e) { return null; }
    }
    function load() {
        if (loaded || choice() !== 'accepted') return;
        loaded = true;
        if (gtmId) {
            (function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer',gtmId);
        }
        if (gaId && !gtmId) {
            var s = document.createElement('script');
            s.async = true;
            s.src = 'https://www.googletagmanager.com/gtag/js?id=' + encodeURIComponent(gaId);
            document.head.appendChild(s);
            window.dataLayer = window.dataLayer || [];
            window.gtag = window.gtag || function () { window.dataLayer.push(arguments); };
            window.gtag('js', new Date());
            window.gtag('config', gaId);
        }
        if (matomoUrl && matomoId) {
            window._paq = window._paq || [];
            window._paq.push(['trackPageView']);
            window._paq.push(['enableLinkTracking']);
            (function () {
                var u = matomoUrl + '/';
                window._paq.push(['setTrackerUrl', u + 'matomo.php']);
                window._paq.push(['setSiteId', matomoId]);
                var d = document, g = d.createElement('script'), s = d.getElementsByTagName('script')[0];
                g.async = true; g.src = u + 'matomo.js'; s.parentNode.insertBefore(g, s);
            })();
        }
    }
    document.addEventListener('lp:consent', function (e) { if (e.detail === 'accepted') load(); });
    if (document.readyState === 'loading') { document.addEventListener('DOMContentLoaded', load); } else { load(); }
})();
</script>
@endif
