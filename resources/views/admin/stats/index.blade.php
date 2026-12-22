@extends('admin.layout')

@section('title', 'Statistiques')

@section('admin-content')
<div class="admin-stats">
    <div style="background: #e8f4ec; padding: 10px; margin-bottom: 10px; border-radius: 8px;">
        Debug: {{ $totalArticles }} articles total, {{ $publishedArticles }} publiés, {{ $topArticles->count() }} top articles
    </div>
    <div class="stats-header">
        <h1>Statistiques</h1>
        <div class="period-selector">
            <a href="{{ route('admin.stats', ['period' => '7days']) }}" class="period-btn {{ $period === '7days' ? 'active' : '' }}">7 jours</a>
            <a href="{{ route('admin.stats', ['period' => '30days']) }}" class="period-btn {{ $period === '30days' ? 'active' : '' }}">30 jours</a>
            <a href="{{ route('admin.stats', ['period' => '90days']) }}" class="period-btn {{ $period === '90days' ? 'active' : '' }}">90 jours</a>
            <a href="{{ route('admin.stats', ['period' => 'year']) }}" class="period-btn {{ $period === 'year' ? 'active' : '' }}">1 an</a>
        </div>
    </div>

    <div class="stats-cards">
        <div class="stat-card">
            <div class="stat-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M5 4.5A2.5 2.5 0 0 1 7.5 2H20v17H7.5A2.5 2.5 0 0 0 5 21.5z"/><path d="M5 4.5v17M9 7h7M9 11h7"/></svg>
            </div>
            <div class="stat-content">
                <div class="stat-label">Articles publiés</div>
                <div class="stat-value">{{ $publishedArticles }}</div>
                <div class="stat-sub">sur {{ $totalArticles }} total</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
            </div>
            <div class="stat-content">
                <div class="stat-label">Vues (période)</div>
                <div class="stat-value">{{ number_format($periodViews) }}</div>
                <div class="stat-sub">total : {{ number_format($totalViews) }}</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
            </div>
            <div class="stat-content">
                <div class="stat-label">Commentaires (période)</div>
                <div class="stat-value">{{ $periodComments }}</div>
                <div class="stat-sub">total : {{ $totalComments }}</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
            </div>
            <div class="stat-content">
                <div class="stat-label">Abonnés (période)</div>
                <div class="stat-value">{{ $periodSubscribers }}</div>
                <div class="stat-sub">total : {{ $totalSubscribers }}</div>
            </div>
        </div>
    </div>

    <div class="stats-sections">
        <div class="stats-section">
            <h2>Articles les plus lus</h2>
            <div class="stats-list">
                @forelse($topArticles as $index => $article)
                    <a href="{{ route('admin.articles.edit', $article) }}" class="stats-item">
                        <span class="stats-rank">{{ $index + 1 }}</span>
                        <div class="stats-info">
                            <div class="stats-title">{{ $article->title }}</div>
                            <div class="stats-meta">
                                {{ $article->published_at?->translatedFormat('d F Y') }}
                                @if($article->category) · {{ $article->category->name }} @endif
                            </div>
                        </div>
                        <div class="stats-value">{{ number_format($article->views_count) }} vues</div>
                    </a>
                @empty
                    <p class="stats-empty">Aucun article publié pour le moment.</p>
                @endforelse
            </div>
        </div>

        <div class="stats-section">
            <h2>Catégories les plus actives</h2>
            <div class="stats-list">
                @forelse($topCategories as $index => $category)
                    <a href="{{ route('admin.categories.edit', $category) }}" class="stats-item">
                        <span class="stats-rank">{{ $index + 1 }}</span>
                        <div class="stats-info">
                            <div class="stats-title">{{ $category->name }}</div>
                        </div>
                        <div class="stats-value">{{ $category->articles_count }} articles</div>
                    </a>
                @empty
                    <p class="stats-empty">Aucune catégorie pour le moment.</p>
                @endforelse
            </div>
        </div>

        <div class="stats-section">
            <h2>Activité récente</h2>
            <div class="stats-list">
                @forelse($recentActivity as $article)
                    <a href="{{ route('admin.articles.edit', $article) }}" class="stats-item">
                        <div class="stats-info">
                            <div class="stats-title">{{ $article->title }}</div>
                            <div class="stats-meta">
                                Mis à jour {{ $article->updated_at->diffForHumans() }}
                                @if($article->author) par {{ $article->author->name }} @endif
                            </div>
                        </div>
                        <span class="stats-status status-{{ $article->status }}">
                            {{ $article->status === 'published' ? 'Publié' : ($article->status === 'scheduled' ? 'Programmé' : 'Brouillon') }}
                        </span>
                    </a>
                @empty
                    <p class="stats-empty">Aucune activité récente.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

<style>
.admin-stats {
    padding: 24px;
}

.stats-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 24px;
}

.stats-header h1 {
    margin: 0;
    font-size: 28px;
    color: #102018;
}

.period-selector {
    display: flex;
    gap: 8px;
}

.period-btn {
    padding: 8px 16px;
    background: #f6f8f6;
    border: 1px solid #e4e8e5;
    border-radius: 8px;
    color: #2f3a33;
    text-decoration: none;
    font-weight: 600;
    font-size: 14px;
    transition: all 0.2s;
}

.period-btn:hover {
    background: #e4e8e5;
}

.period-btn.active {
    background: #0a7a3f;
    color: #fff;
    border-color: #0a7a3f;
}

.stats-cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    gap: 16px;
    margin-bottom: 32px;
}

.stat-card {
    display: flex;
    align-items: center;
    gap: 16px;
    padding: 20px;
    background: #fff;
    border: 1px solid #e4e8e5;
    border-radius: 12px;
    box-shadow: 0 1px 2px rgba(16,32,24,0.05);
}

.stat-icon {
    width: 48px;
    height: 48px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #eaf4ee;
    border-radius: 12px;
    color: #0a7a3f;
}

.stat-icon svg {
    width: 24px;
    height: 24px;
}

.stat-content {
    flex: 1;
}

.stat-label {
    font-size: 12px;
    font-weight: 600;
    color: #6b756f;
    text-transform: uppercase;
    letter-spacing: 0.06em;
}

.stat-value {
    font-size: 28px;
    font-weight: 700;
    color: #102018;
    line-height: 1.2;
}

.stat-sub {
    font-size: 12px;
    color: #6b756f;
}

.stats-sections {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
    gap: 24px;
}

.stats-section {
    background: #fff;
    border: 1px solid #e4e8e5;
    border-radius: 12px;
    padding: 20px;
}

.stats-section h2 {
    margin: 0 0 16px;
    font-size: 18px;
    color: #102018;
}

.stats-list {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.stats-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px;
    background: #f6f8f6;
    border-radius: 8px;
    text-decoration: none;
    transition: all 0.2s;
}

.stats-item:hover {
    background: #eaf4ee;
    transform: translateX(2px);
}

.stats-rank {
    width: 28px;
    height: 28px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #0a7a3f;
    color: #fff;
    font-weight: 700;
    font-size: 14px;
    border-radius: 6px;
}

.stats-info {
    flex: 1;
    min-width: 0;
}

.stats-title {
    font-weight: 600;
    color: #102018;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.stats-meta {
    font-size: 12px;
    color: #6b756f;
}

.stats-value {
    font-weight: 700;
    color: #0a7a3f;
    font-size: 14px;
}

.stats-status {
    padding: 4px 8px;
    border-radius: 6px;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
}

.stats-status.status-published {
    background: #eaf4ee;
    color: #0a7a3f;
}

.stats-status.status-scheduled {
    background: #fee8e9;
    color: #c8202f;
}

.stats-status.status-draft {
    background: #f6f8f6;
    color: #6b756f;
}

.stats-empty {
    padding: 20px;
    text-align: center;
    color: #6b756f;
    font-size: 14px;
    margin: 0;
}

@media (max-width: 768px) {
    .stats-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 16px;
    }

    .stats-cards {
        grid-template-columns: 1fr;
    }

    .stats-sections {
        grid-template-columns: 1fr;
    }
}
</style>
@endsection
