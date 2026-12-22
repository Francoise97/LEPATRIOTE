@extends('admin.layout')

@section('title', 'Calendrier éditorial')

@section('admin-content')
<div class="admin-calendar">
    <div style="background: #e8f4ec; padding: 10px; margin-bottom: 10px; border-radius: 8px;">
        Debug: {{ count($calendar) }} jours dans le calendrier, {{ $calendar[0]['articles']->count() ?? 0 }} articles le premier jour
    </div>
    <div class="calendar-header">
        <h1>Calendrier éditorial</h1>
        <div class="calendar-nav">
            <a href="{{ route('admin.calendar', ['year' => $previousMonth->year, 'month' => $previousMonth->month]) }}" class="btn btn-secondary">
                ← {{ $previousMonth->translatedFormat('F Y') }}
            </a>
            <span class="calendar-current-month">{{ $firstDay->translatedFormat('F Y') }}</span>
            <a href="{{ route('admin.calendar', ['year' => $nextMonth->year, 'month' => $nextMonth->month]) }}" class="btn btn-secondary">
                {{ $nextMonth->translatedFormat('F Y') }} →
            </a>
        </div>
    </div>

    <div class="calendar-grid">
        <div class="calendar-day-header">Lun</div>
        <div class="calendar-day-header">Mar</div>
        <div class="calendar-day-header">Mer</div>
        <div class="calendar-day-header">Jeu</div>
        <div class="calendar-day-header">Ven</div>
        <div class="calendar-day-header">Sam</div>
        <div class="calendar-day-header">Dim</div>

        @foreach($calendar as $day)
            <div class="calendar-day {{ $day['isCurrentMonth'] ? 'current-month' : 'other-month' }}">
                <div class="calendar-day-number">
                    {{ $day['date']->day }}
                    @if($day['date']->isToday()) <span class="today-badge">Aujourd'hui</span> @endif
                </div>
                <div class="calendar-day-articles">
                    @foreach($day['articles'] as $article)
                        <a href="{{ route('admin.articles.edit', $article) }}" class="calendar-article {{ $article->status }}">
                            <span class="article-status">{{ $article->status === 'published' ? 'Publié' : 'Programmé' }}</span>
                            <span class="article-title">{{ Str::limit($article->title, 35) }}</span>
                            @if($article->category)
                                <span class="article-category">{{ $article->category->name }}</span>
                            @endif
                        </a>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
</div>

<style>
.admin-calendar {
    padding: 24px;
}

.calendar-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 24px;
}

.calendar-header h1 {
    margin: 0;
    font-size: 28px;
    color: #102018;
}

.calendar-nav {
    display: flex;
    align-items: center;
    gap: 16px;
}

.calendar-current-month {
    font-size: 18px;
    font-weight: 700;
    color: #102018;
    min-width: 150px;
    text-align: center;
}

.btn-secondary {
    padding: 8px 16px;
    background: #f6f8f6;
    border: 1px solid #e4e8e5;
    border-radius: 8px;
    color: #2f3a33;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.2s;
}

.btn-secondary:hover {
    background: #e4e8e5;
    border-color: #0a7a3f;
}

.calendar-grid {
    display: grid;
    grid-template-columns: repeat(7, 1fr);
    gap: 1px;
    background: #e4e8e5;
    border: 1px solid #e4e8e5;
    border-radius: 12px;
    overflow: hidden;
}

.calendar-day-header {
    background: #0a7a3f;
    color: #fff;
    padding: 12px;
    text-align: center;
    font-weight: 700;
    font-size: 14px;
}

.calendar-day {
    background: #fff;
    min-height: 120px;
    padding: 8px;
    position: relative;
}

.calendar-day.other-month {
    background: #f6f8f6;
    opacity: 0.6;
}

.calendar-day-number {
    font-weight: 700;
    font-size: 16px;
    color: #102018;
    margin-bottom: 8px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.today-badge {
    font-size: 10px;
    background: #c8202f;
    color: #fff;
    padding: 2px 6px;
    border-radius: 4px;
    font-weight: 700;
}

.calendar-day-articles {
    display: flex;
    flex-direction: column;
    gap: 4px;
}

.calendar-article {
    display: block;
    padding: 6px 8px;
    background: #f6f8f6;
    border-radius: 6px;
    border-left: 3px solid #0a7a3f;
    text-decoration: none;
    transition: all 0.2s;
}

.calendar-article:hover {
    background: #eaf4ee;
    transform: translateX(2px);
}

.calendar-article.published {
    border-left-color: #0a7a3f;
}

.calendar-article.scheduled {
    border-left-color: #c8202f;
}

.article-status {
    display: block;
    font-size: 10px;
    font-weight: 700;
    text-transform: uppercase;
    margin-bottom: 2px;
}

.calendar-article.published .article-status {
    color: #0a7a3f;
}

.calendar-article.scheduled .article-status {
    color: #c8202f;
}

.article-title {
    display: block;
    font-size: 12px;
    font-weight: 600;
    color: #102018;
    line-height: 1.3;
}

.article-category {
    display: block;
    font-size: 10px;
    color: #6b756f;
    margin-top: 2px;
}

@media (max-width: 768px) {
    .calendar-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 16px;
    }

    .calendar-grid {
        grid-template-columns: 1fr;
    }

    .calendar-day-header {
        display: none;
    }

    .calendar-day {
        min-height: auto;
    }
}
</style>
@endsection
