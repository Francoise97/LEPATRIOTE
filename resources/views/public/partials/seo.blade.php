@php
    $siteName = config('site.name');
    $seoTitle = $seoTitle ?? $siteName;
    $seoDescription = $seoDescription ?? config('site.description');
    $seoCanonical = $seoCanonical ?? url()->current();
    $seoType = $seoType ?? 'website';
    $seoImage = isset($seoImage) && $seoImage ? asset($seoImage) : asset(config('site.image'));
@endphp
<title>{{ $seoTitle }}</title>
<meta name="description" content="{{ $seoDescription }}">
<link rel="canonical" href="{{ $seoCanonical }}">
<link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
<link rel="preload" as="font" type="font/woff2" href="{{ asset('fonts/material-icons.woff2') }}" crossorigin>
<link rel="alternate" type="application/rss+xml" title="{{ $siteName }} — Fil RSS" href="{{ route('feed') }}">
<meta property="og:site_name" content="{{ $siteName }}">
<meta property="og:type" content="{{ $seoType }}">
<meta property="og:title" content="{{ $seoTitle }}">
<meta property="og:description" content="{{ $seoDescription }}">
<meta property="og:url" content="{{ $seoCanonical }}">
<meta property="og:image" content="{{ $seoImage }}">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $seoTitle }}">
<meta name="twitter:description" content="{{ $seoDescription }}">
<meta name="twitter:image" content="{{ $seoImage }}">
@if($seoType === 'article' && !empty($seoPublished))
<meta property="article:published_time" content="{{ $seoPublished }}">
@endif
@if(!empty($seoJsonLd))
<script type="application/ld+json">{!! json_encode($seoJsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endif
<script>(function(){try{var t=localStorage.getItem('lp-theme');if(t==='dark'||(!t&&window.matchMedia('(prefers-color-scheme: dark)').matches)){document.documentElement.setAttribute('data-theme','dark');}}catch(e){}})();</script>
@php
    $analyticsGaId = \App\Models\Setting::get('analytics_ga_id') ?: config('analytics.ga_id');
    $analyticsMatomoUrl = \App\Models\Setting::get('analytics_matomo_url') ?: config('analytics.matomo_url');
    $analyticsMatomoId = \App\Models\Setting::get('analytics_matomo_id') ?: config('analytics.matomo_id');
@endphp
@if($analyticsGaId)
    <script async src="https://www.googletagmanager.com/gtag/js?id={{ $analyticsGaId }}"></script>
    <script>window.dataLayer = window.dataLayer || []; function gtag(){dataLayer.push(arguments);} gtag('js', new Date()); gtag('config', '{{ $analyticsGaId }}');</script>
@endif
@if($analyticsMatomoUrl && $analyticsMatomoId)
    <script>var _paq = _paq || []; _paq.push(['trackPageView']); _paq.push(['enableLinkTracking']); (function(){var u='{{ rtrim($analyticsMatomoUrl, '/') }}/';_paq.push(['setTrackerUrl', u+'matomo.php']);_paq.push(['setSiteId', '{{ $analyticsMatomoId }}']);var d=document,g=d.createElement('script'),s=d.getElementsByTagName('script')[0];g.async=true;g.src=u+'matomo.js';s.parentNode.insertBefore(g,s);})();</script>
@endif
