@php
    $footerCategories = \App\Models\Category::active()->orderBy('order')->orderBy('name')->limit(6)->get();
    $footerLinks = \App\Models\FooterLink::active()->ordered()->get();
    // AdSense footer ad
    $adsenseEnabled = \App\Models\Setting::get('adsense_enabled', '0') === '1';
    $adsenseFooterAd = '';
    if ($adsenseEnabled) {
        $adsenseFooterAd = htmlspecialchars_decode(\App\Models\Setting::get('adsense_footer_ad', ''), ENT_QUOTES);
    }
@endphp
@if($adsenseEnabled && !empty($adsenseFooterAd))
    <div class="adsense-container adsense-footer">
        {!! $adsenseFooterAd !!}
    </div>
@endif
<footer class="site-footer">
    <div class="w cols">
        <div class="fcol-brand">
            <a class="flogo" href="{{ route('home') }}">
                <img src="{{ asset('images/logo.png') }}" alt="">
                <span class="flogo-text">LE <b>PATRIOTE</b></span>
            </a>
            <p class="fslogan">L’actualité, au cœur de l’essentiel</p>
        </div>
        <div>
            <h5>{{ $ui['footer.categories'] ?? 'Rubriques' }}</h5>
            @foreach($footerCategories as $footerCategory)
                <a href="{{ route('category.show', $footerCategory->slug) }}">{{ $footerCategory->name }}</a>
            @endforeach
            <a href="{{ route('rubriques') }}" style="font-weight:700;color:var(--green-dark, #075c30);">Toutes les rubriques →</a>
        </div>
        <div>
            <h5>{{ $ui['footer.site'] ?? 'Liens rapides' }}</h5>
            <a href="{{ route('home') }}">{{ $ui['nav.home'] ?? 'Accueil' }}</a>
            <a href="{{ route('jobs.index') }}">{{ $ui['nav.jobs'] ?? 'Emplois & Stages' }}</a>
            <a href="{{ route('home') }}#newsletter">{{ $ui['nav.newsletter'] ?? 'Newsletter' }}</a>
            <a href="{{ route('donations.index') }}">Faire un don</a>
            <a href="{{ route('contact') }}">{{ $ui['nav.contact'] ?? 'Contact' }}</a>
            <a href="{{ route('contact') }}?type=bug_report" style="color:var(--red,#c8202f);font-weight:700;"><span class="material-icons" aria-hidden="true" style="font-size:16px;vertical-align:-3px;margin-right:4px;">bug_report</span>Signaler un bug ou un problème</a>
        </div>
        @if($footerLinks->isNotEmpty())
        <div>
            <h5>{{ $ui['footer.links'] ?? 'Liens & réseaux' }}</h5>
            @foreach($footerLinks as $footerLink)
                <a href="{{ $footerLink->url }}" @if($footerLink->opens_new_tab) target="_blank" rel="noopener noreferrer" @endif>
                    @if($footerLink->icon)<span class="material-icons" aria-hidden="true" style="font-size:15px;vertical-align:-3px;">{{ $footerLink->icon }}</span> @endif{{ $footerLink->label }}
                </a>
            @endforeach
        </div>
        @endif
        <div>
            <h5>{{ $ui['footer.contact'] ?? 'Contact' }}</h5>
            <a href="{{ route('contact') }}">{{ $ui['footer.contact_page'] ?? 'Contactez la rédaction' }}</a>
            <a href="{{ route('jobs.submit') }}">{{ $ui['footer.publish_offer'] ?? 'Publier une offre' }}</a>
            @php($footerPhone = \App\Models\Setting::get('contact_phone'))
            @php($footerEmail = \App\Models\Setting::get('contact_email'))
            @if($footerPhone)
                <a href="tel:{{ preg_replace('/[^+\d]/', '', $footerPhone) }}">{{ $footerPhone }}</a>
            @endif
            @if($footerEmail)
                <a href="mailto:{{ $footerEmail }}">{{ $footerEmail }}</a>
            @endif
        </div>
        <div>
            <h5>{{ $ui['footer.legal'] ?? 'Légal' }}</h5>
            <a href="{{ route('legal.mentions') }}">{{ $ui['footer.legal_mentions'] ?? 'Mentions légales' }}</a>
            <a href="{{ route('legal.confidentialite') }}">{{ $ui['footer.legal_privacy'] ?? 'Confidentialité' }}</a>
            <a href="{{ route('legal.cgu') }}">{{ $ui['footer.legal_cgu'] ?? "Conditions d'utilisation" }}</a>
            <a href="{{ route('donations.index') }}" style="color:var(--green-dark, #075c30);font-weight:700;">❤️ Faire un don</a>
            <a href="{{ route('legal.confidentialite') }}" data-cookie-settings>Cookies</a>
        </div>
    </div>
    <div class="w c">© {{ now()->year }} {{ config('site.name') }} — {{ $ui['footer.rights'] ?? 'Tous droits réservés.' }}</div>
</footer>
<script>
document.addEventListener('keydown', function (e) {
    if (e.ctrlKey && e.altKey && e.key.toLowerCase() === 'a') {
        var t = e.target;
        if (t && /^(INPUT|TEXTAREA|SELECT)$/.test(t.tagName)) return;
        e.preventDefault();
        window.location.href = '{{ route('dashboard') }}';
    }
});
</script>
@include('public.partials.cookie-banner')
