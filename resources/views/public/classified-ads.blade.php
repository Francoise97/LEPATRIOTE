@extends('public.layout')

@section('title', 'Annonces classées')

@section('content')
<div class="classified-ads-page">
    <div class="page-header">
        <h1>Annonces classées</h1>
        <a href="{{ route('classified-ads.create') }}" class="btn btn-primary">Publier une annonce</a>
    </div>

    <div class="filters">
        <select id="categoryFilter" onchange="filterAds()">
            <option value="">Toutes les catégories</option>
            @foreach($categories as $category)
                <option value="{{ $category }}" {{ request('category') === $category ? 'selected' : '' }}>{{ $category }}</option>
            @endforeach
        </select>
    </div>

    @if($ads->isEmpty())
        <div class="empty-state">
            <p>Aucune annonce pour le moment.</p>
        </div>
    @else
        <div class="ads-grid">
            @foreach($ads as $ad)
                <a href="{{ route('classified-ads.show', $ad->slug) }}" class="ad-card">
                    @if($ad->image)
                        <div class="ad-image">
                            <img src="{{ asset('storage/' . $ad->image) }}" alt="{{ $ad->title }}" loading="lazy">
                        </div>
                    @endif
                    <div class="ad-content">
                        <span class="ad-category">{{ $ad->category }}</span>
                        <h3>{{ $ad->title }}</h3>
                        @if($ad->price)
                            <p class="ad-price">{{ number_format($ad->price, 0, ',', ' ') }} FCFA</p>
                        @endif
                        @if($ad->location)
                            <p class="ad-location">📍 {{ $ad->location }}</p>
                        @endif
                        <p class="ad-date">Publié {{ $ad->created_at->diffForHumans() }}</p>
                    </div>
                </a>
            @endforeach
        </div>

        <div class="pagination">
            {{ $ads->links() }}
        </div>
    @endif
</div>

<style>
.classified-ads-page { max-width: 1200px; margin: 0 auto; padding: 40px 20px; }
.page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
.page-header h1 { margin: 0; font-size: 2.5rem; color: var(--ink); }
.btn-primary { background: var(--green); color: white; padding: 12px 24px; border-radius: 8px; text-decoration: none; font-weight: 600; }
.btn-primary:hover { background: var(--green-dark); }
.filters { margin-bottom: 30px; }
.filters select { padding: 10px 20px; border: 2px solid var(--line); border-radius: 8px; font-size: 16px; }
.ads-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 24px; }
.ad-card { background: white; border-radius: 16px; overflow: hidden; box-shadow: 0 2px 12px rgba(0,0,0,0.08); text-decoration: none; color: inherit; transition: transform 0.2s ease; }
.ad-card:hover { transform: translateY(-4px); box-shadow: 0 8px 24px rgba(0,0,0,0.12); }
.ad-image { height: 200px; overflow: hidden; }
.ad-image img { width: 100%; height: 100%; object-fit: cover; }
.ad-content { padding: 20px; }
.ad-category { display: inline-block; padding: 4px 12px; background: var(--green-soft); color: var(--green); border-radius: 12px; font-size: 12px; font-weight: 600; margin-bottom: 12px; }
.ad-content h3 { margin: 0 0 8px 0; font-size: 18px; color: var(--ink); }
.ad-price { margin: 0 0 8px 0; font-size: 20px; font-weight: 700; color: var(--green); }
.ad-location { margin: 0 0 8px 0; font-size: 14px; color: var(--muted); }
.ad-date { margin: 0; font-size: 12px; color: var(--muted); }
.empty-state { text-align: center; padding: 60px 20px; color: var(--muted); }
.pagination { margin-top: 40px; }
</style>

<script>
function filterAds() {
    const category = document.getElementById('categoryFilter').value;
    const url = new URL(window.location);
    if (category) {
        url.searchParams.set('category', category);
    } else {
        url.searchParams.delete('category');
    }
    window.location = url.toString();
}
</script>
@endsection
