@php
$adsenseEnabled = \App\Models\Setting::get('adsense_enabled', '0') === '1';
@endphp

@if($adsenseEnabled)
    {{-- Code global AdSense dans le head --}}
    @if($position === 'head')
        @php
        $globalCode = \App\Models\Setting::get('adsense_global_code', '');
        @endphp
        @if(!empty($globalCode))
            {!! $globalCode !!}
        @endif
    @endif

    {{-- Publicité en-tête --}}
    @if($position === 'header')
        @php
        $headerAd = \App\Models\Setting::get('adsense_header_ad', '');
        @endphp
        @if(!empty($headerAd))
            <div class="adsense-container adsense-header">
                {!! $headerAd !!}
            </div>
        @endif
    @endif

    {{-- Publicité article --}}
    @if($position === 'article')
        @php
        $articleAd = \App\Models\Setting::get('adsense_article_ad', '');
        @endphp
        @if(!empty($articleAd))
            <div class="adsense-container adsense-article">
                {!! $articleAd !!}
            </div>
        @endif
    @endif

    {{-- Publicité sidebar --}}
    @if($position === 'sidebar')
        @php
        $sidebarAd = \App\Models\Setting::get('adsense_sidebar_ad', '');
        @endphp
        @if(!empty($sidebarAd))
            <div class="adsense-container adsense-sidebar">
                {!! $sidebarAd !!}
            </div>
        @endif
    @endif

    {{-- Publicité footer --}}
    @if($position === 'footer')
        @php
        $footerAd = \App\Models\Setting::get('adsense_footer_ad', '');
        @endphp
        @if(!empty($footerAd))
            <div class="adsense-container adsense-footer">
                {!! $footerAd !!}
            </div>
        @endif
    @endif
@endif
