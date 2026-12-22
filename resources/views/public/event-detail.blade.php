@extends('public.layout')

@section('title', $event->title)

@section('content')
<div class="event-detail-page">
    <div class="event-header">
        @if($event->image)
            <div class="event-hero-image">
                <img src="{{ asset('storage/' . $event->image) }}" alt="{{ $event->title }}">
            </div>
        @endif
        <div class="event-hero-content">
            @if($event->category)
                <span class="event-category-badge">{{ $event->category }}</span>
            @endif
            <h1>{{ $event->title }}</h1>
            <div class="event-meta">
                <div class="meta-item">
                    <span class="meta-icon">📅</span>
                    <span>{{ $event->start_date->translatedFormat('l d F Y') }}</span>
                    @if($event->end_date && $event->end_date != $event->start_date)
                        <span> - {{ $event->end_date->translatedFormat('l d F Y') }}</span>
                    @endif
                </div>
                @if($event->start_time)
                    <div class="meta-item">
                        <span class="meta-icon">⏰</span>
                        <span>{{ $event->start_time }}</span>
                        @if($event->end_time)
                            <span> - {{ $event->end_time }}</span>
                        @endif
                    </div>
                @endif
                @if($event->location)
                    <div class="meta-item">
                        <span class="meta-icon">📍</span>
                        <span>{{ $event->location }}</span>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="event-body">
        <div class="event-main">
            @if($event->description)
                <div class="event-description">
                    {!! $event->description !!}
                </div>
            @endif

            @if($event->organizer || $event->contact_email || $event->contact_phone || $event->website_url)
                <div class="event-contact">
                    <h2>Informations de contact</h2>
                    @if($event->organizer)
                        <p><strong>Organisateur :</strong> {{ $event->organizer }}</p>
                    @endif
                    @if($event->contact_email)
                        <p><strong>Email :</strong> <a href="mailto:{{ $event->contact_email }}">{{ $event->contact_email }}</a></p>
                    @endif
                    @if($event->contact_phone)
                        <p><strong>Téléphone :</strong> <a href="tel:{{ $event->contact_phone }}">{{ $event->contact_phone }}</a></p>
                    @endif
                    @if($event->website_url)
                        <p><strong>Site web :</strong> <a href="{{ $event->website_url }}" target="_blank" rel="noopener">{{ $event->website_url }}</a></p>
                    @endif
                </div>
            @endif
        </div>

        @if($relatedEvents->isNotEmpty())
            <aside class="event-sidebar">
                <h3>Événements similaires</h3>
                <div class="related-events">
                    @foreach($relatedEvents as $relatedEvent)
                        <a href="{{ route('events.show', $relatedEvent->slug) }}" class="related-event">
                            <div class="related-date">
                                <span class="day">{{ $relatedEvent->start_date->day }}</span>
                                <span class="month">{{ $relatedEvent->start_date->translatedFormat('M') }}</span>
                            </div>
                            <div class="related-info">
                                <h4>{{ $relatedEvent->title }}</h4>
                                @if($relatedEvent->location)
                                    <p>📍 {{ $relatedEvent->location }}</p>
                                @endif
                            </div>
                        </a>
                    @endforeach
                </div>
            </aside>
        @endif
    </div>
</div>

<style>
.event-detail-page {
    max-width: 1200px;
    margin: 0 auto;
    padding: 40px 20px;
}

.event-header {
    margin-bottom: 40px;
}

.event-hero-image {
    width: 100%;
    height: 400px;
    overflow: hidden;
    border-radius: 16px;
    margin-bottom: 24px;
}

.event-hero-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.event-hero-content {
    padding: 0 20px;
}

.event-category-badge {
    display: inline-block;
    padding: 8px 16px;
    background: var(--green);
    color: white;
    border-radius: 20px;
    font-size: 14px;
    font-weight: 600;
    margin-bottom: 16px;
}

.event-hero-content h1 {
    margin: 0 0 20px 0;
    font-size: 2.5rem;
    color: var(--ink);
}

.event-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 24px;
}

.meta-item {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 16px;
    color: var(--muted);
}

.meta-icon {
    font-size: 20px;
}

.event-body {
    display: grid;
    grid-template-columns: 1fr 350px;
    gap: 40px;
}

.event-main {
    min-width: 0;
}

.event-description {
    font-size: 18px;
    line-height: 1.8;
    color: var(--text);
    margin-bottom: 40px;
}

.event-contact {
    background: var(--alt);
    padding: 32px;
    border-radius: 16px;
}

.event-contact h2 {
    margin: 0 0 20px 0;
    font-size: 20px;
    color: var(--ink);
}

.event-contact p {
    margin: 12px 0;
    color: var(--text);
}

.event-contact a {
    color: var(--green);
    text-decoration: none;
}

.event-contact a:hover {
    text-decoration: underline;
}

.event-sidebar {
    padding: 0 20px;
}

.event-sidebar h3 {
    margin: 0 0 20px 0;
    font-size: 20px;
    color: var(--ink);
}

.related-events {
    display: flex;
    flex-direction: column;
    gap: 16px;
}

.related-event {
    display: flex;
    gap: 16px;
    padding: 16px;
    background: white;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.06);
    text-decoration: none;
    color: inherit;
    transition: box-shadow 0.2s ease;
}

.related-event:hover {
    box-shadow: 0 4px 16px rgba(0,0,0,0.1);
}

.related-date {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    min-width: 50px;
    height: 50px;
    background: var(--green-soft);
    border-radius: 10px;
    color: var(--green);
}

.related-date .day {
    font-size: 20px;
    font-weight: 700;
    line-height: 1;
}

.related-date .month {
    font-size: 10px;
    text-transform: uppercase;
    margin-top: 4px;
}

.related-info h4 {
    margin: 0 0 4px 0;
    font-size: 16px;
    color: var(--ink);
}

.related-info p {
    margin: 0;
    font-size: 14px;
    color: var(--muted);
}

@media (max-width: 900px) {
    .event-body {
        grid-template-columns: 1fr;
    }

    .event-sidebar {
        padding: 0;
    }
}

@media (max-width: 768px) {
    .event-hero-image {
        height: 250px;
    }

    .event-hero-content h1 {
        font-size: 1.8rem;
    }

    .event-meta {
        flex-direction: column;
        gap: 12px;
    }
}
</style>
@endsection
