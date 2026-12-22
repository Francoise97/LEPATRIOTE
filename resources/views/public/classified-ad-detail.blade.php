@extends('public.layout')

@section('title', $ad->title)

@section('content')
<div class="classified-ad-detail-page">
    <div class="ad-header">
        @if($ad->image)
            <div class="ad-hero-image">
                <img src="{{ asset('storage/' . $ad->image) }}" alt="{{ $ad->title }}">
            </div>
        @endif
        <div class="ad-hero-content">
            <span class="ad-category-badge">{{ $ad->category }}</span>
            <h1>{{ $ad->title }}</h1>
            @if($ad->price)
                <p class="ad-price">{{ number_format($ad->price, 0, ',', ' ') }} FCFA</p>
            @endif
            @if($ad->location)
                <p class="ad-location">📍 {{ $ad->location }}</p>
            @endif
            <p class="ad-date">Publié {{ $ad->created_at->translatedFormat('l d F Y') }}</p>
        </div>
    </div>

    <div class="ad-body">
        <div class="ad-main">
            <div class="ad-description">
                <h2>Description</h2>
                <p>{{ nl2br($ad->description) }}</p>
            </div>

            <div class="ad-contact">
                <h2>Contact</h2>
                <p><strong>Nom :</strong> {{ $ad->contact_name }}</p>
                <p><strong>Email :</strong> <a href="mailto:{{ $ad->contact_email }}">{{ $ad->contact_email }}</a></p>
                @if($ad->contact_phone)
                    <p><strong>Téléphone :</strong> <a href="tel:{{ $ad->contact_phone }}">{{ $ad->contact_phone }}</a></p>
                @endif
            </div>
        </div>
    </div>
</div>

<style>
.classified-ad-detail-page { max-width: 1200px; margin: 0 auto; padding: 40px 20px; }
.ad-header { margin-bottom: 40px; }
.ad-hero-image { width: 100%; height: 400px; overflow: hidden; border-radius: 16px; margin-bottom: 24px; }
.ad-hero-image img { width: 100%; height: 100%; object-fit: cover; }
.ad-hero-content { padding: 0 20px; }
.ad-category-badge { display: inline-block; padding: 8px 16px; background: var(--green); color: white; border-radius: 20px; font-size: 14px; font-weight: 600; margin-bottom: 16px; }
.ad-hero-content h1 { margin: 0 0 16px 0; font-size: 2.5rem; color: var(--ink); }
.ad-price { margin: 0 0 12px 0; font-size: 2rem; font-weight: 700; color: var(--green); }
.ad-location { margin: 0 0 12px 0; font-size: 16px; color: var(--muted); }
.ad-date { margin: 0; font-size: 14px; color: var(--muted); }
.ad-body { max-width: 800px; }
.ad-main { min-width: 0; }
.ad-description { margin-bottom: 40px; }
.ad-description h2 { margin: 0 0 20px 0; font-size: 20px; color: var(--ink); }
.ad-description p { font-size: 16px; line-height: 1.8; color: var(--text); white-space: pre-wrap; }
.ad-contact { background: var(--alt); padding: 32px; border-radius: 16px; }
.ad-contact h2 { margin: 0 0 20px 0; font-size: 20px; color: var(--ink); }
.ad-contact p { margin: 12px 0; font-size: 16px; color: var(--text); }
.ad-contact a { color: var(--green); text-decoration: none; }
.ad-contact a:hover { text-decoration: underline; }
</style>
@endsection
