@php
    $nativeAd = \App\Models\NativeAd::active()
        ->where('position', $position ?? 'sidebar')
        ->inRandomOrder()
        ->first();
@endphp

@if($nativeAd)
    <div class="native-ad native-ad-{{ $position ?? 'sidebar' }}">
        <div class="native-ad-label">Publicité</div>
        
        @if($nativeAd->media_type === 'video' && $nativeAd->video_url)
            <div class="native-ad-video">
                @if($nativeAd->getVideoEmbedUrl())
                    <iframe 
                        src="{{ $nativeAd->getVideoEmbedUrl() }}" 
                        frameborder="0" 
                        allow="autoplay; encrypted-media" 
                        allowfullscreen
                        loading="lazy"
                    ></iframe>
                @endif
            </div>
        @elseif($nativeAd->image)
            <div class="native-ad-image">
                <img src="{{ asset('storage/' . $nativeAd->image) }}" alt="{{ $nativeAd->title }}" loading="lazy">
            </div>
        @endif
        
        <div class="native-ad-content">
            <h3>{{ $nativeAd->title }}</h3>
            <p>{{ $nativeAd->content }}</p>
            <p class="native-ad-sponsor">Sponsorisé par {{ $nativeAd->sponsor_name }}</p>
            <a href="{{ route('native-ads.public-click', $nativeAd) }}" target="_blank" rel="noopener noreferrer" class="native-ad-cta">En savoir plus →</a>
        </div>
    </div>

    <style>
        .native-ad {
            background: var(--alt, #f6f8f6);
            border: 1px solid var(--line, #e4e8e5);
            border-radius: 12px;
            padding: 20px;
            margin: 20px 0;
            position: relative;
        }
        .native-ad-label {
            position: absolute;
            top: 8px;
            right: 8px;
            font-size: 10px;
            font-weight: 700;
            color: var(--muted, #6b756f);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .native-ad-image, .native-ad-video {
            margin-bottom: 16px;
            border-radius: 8px;
            overflow: hidden;
        }
        .native-ad-image img {
            width: 100%;
            height: auto;
            display: block;
        }
        .native-ad-video {
            position: relative;
            padding-bottom: 56.25%; /* 16:9 aspect ratio */
            height: 0;
            overflow: hidden;
        }
        .native-ad-video iframe {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
        }
        .native-ad-content h3 {
            margin: 0 0 8px 0;
            font-size: 16px;
            color: var(--ink, #16201a);
        }
        .native-ad-content p {
            margin: 0 0 8px 0;
            font-size: 14px;
            color: var(--text, #2f3a33);
            line-height: 1.5;
        }
        .native-ad-sponsor {
            font-size: 12px;
            color: var(--muted, #6b756f);
            font-style: italic;
        }
        .native-ad-cta {
            display: inline-block;
            margin-top: 12px;
            color: var(--green, #0a7a3f);
            font-weight: 600;
            text-decoration: none;
        }
        .native-ad-cta:hover {
            text-decoration: underline;
        }
        @media (max-width: 768px) {
            .native-ad {
                padding: 16px;
                margin: 16px 0;
            }
            .native-ad-content h3 {
                font-size: 14px;
            }
            .native-ad-content p {
                font-size: 13px;
            }
        }
    </style>
@endif
