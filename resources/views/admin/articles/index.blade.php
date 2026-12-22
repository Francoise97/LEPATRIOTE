@extends('admin.layout')

@section('content')
<h1>Articles</h1>
<div style="display:flex;flex-wrap:wrap;gap:14px;align-items:center;margin-bottom:20px;">
    <a href="/{{ config('app.admin_path') }}/articles/create" style="display: inline-block; background: #223129; color: white; padding: 12px 24px; text-decoration: none; border-radius: 6px;">Créer un article</a>
    <form method="GET" action="/{{ config('app.admin_path') }}/articles" style="display:flex;gap:8px;flex:1;min-width:260px;flex-wrap:wrap;">
        <input type="search" name="q" value="{{ $q }}" placeholder="Rechercher par titre…  ( / )" style="flex:1;min-width:200px;padding:10px 12px;border:1px solid #d4d0c8;border-radius:6px;">
        <select name="status" style="padding:10px;border:1px solid #d4d0c8;border-radius:6px;">
            <option value="">Tous les statuts</option>
            <option value="draft" @selected($statusFilter === 'draft')>Brouillon</option>
            <option value="published" @selected($statusFilter === 'published')>Publié</option>
            <option value="scheduled" @selected($statusFilter === 'scheduled')>Programmé</option>
        </select>
        <select name="category_id" style="padding:10px;border:1px solid #d4d0c8;border-radius:6px;">
            <option value="">Toutes catégories</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" @selected($selectedCategory == $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
        <select name="author_id" style="padding:10px;border:1px solid #d4d0c8;border-radius:6px;">
            <option value="">Tous auteurs</option>
            @foreach($authors as $author)
                <option value="{{ $author->id }}" @selected($selectedAuthor == $author->id)>{{ $author->name }}</option>
            @endforeach
        </select>
        <select name="tag" style="padding:10px;border:1px solid #d4d0c8;border-radius:6px;">
            <option value="">Tous tags</option>
            @foreach($tags as $tag)
                <option value="{{ $tag->name }}" @selected($selectedTag == $tag->name)>{{ $tag->name }}</option>
            @endforeach
        </select>
        <input type="date" name="date_from" value="{{ $dateFrom }}" placeholder="Du" style="padding:10px;border:1px solid #d4d0c8;border-radius:6px;">
        <input type="date" name="date_to" value="{{ $dateTo }}" placeholder="Au" style="padding:10px;border:1px solid #d4d0c8;border-radius:6px;">
        <button type="submit" style="padding:10px 18px;background:#223129;color:#fff;border:0;border-radius:6px;cursor:pointer;">Filtrer</button>
        @if($q || $statusFilter || $selectedCategory || $selectedAuthor || $selectedTag || $dateFrom || $dateTo)
            <a href="/{{ config('app.admin_path') }}/articles" style="padding:10px 18px;background:#c8202f;color:#fff;border:0;border-radius:6px;cursor:pointer;text-decoration:none;">Réinitialiser</a>
        @endif
    </form>
</div>

@if($q || $statusFilter || $selectedCategory || $selectedAuthor || $selectedTag || $dateFrom || $dateTo)
    <p style="color:#6b756f;font-size:13px;margin-top:-12px;">{{ $articles->total() }} résultat(s){{ $q ? ' pour « '.$q.' »' : '' }} — <a href="/{{ config('app.admin_path') }}/articles">réinitialiser</a></p>
@endif

@if($articles->count() === 0 && !$q && !$statusFilter)
    <div style="padding: 40px; text-align: center; background: #f6f8f6; border-radius: 12px; margin-bottom: 20px;">
        <p style="color: #6b756f; font-size: 16px; margin: 0 0 12px;">Aucun article pour le moment</p>
        <a href="/{{ config('app.admin_path') }}/articles/create" style="display: inline-block; background: #0a7a3f; color: white; padding: 12px 24px; text-decoration: none; border-radius: 6px;">Créer le premier article</a>
    </div>
@endif

<table style="width: 100%; border-collapse: collapse; background: white;">
    <thead>
        <tr style="background: #f6f8f6;">
            <th style="padding: 12px; text-align: left;">Image</th>
            <th style="padding: 12px; text-align: left;">Titre</th>
            <th style="padding: 12px; text-align: left;">Catégorie</th>
            <th style="padding: 12px; text-align: left;">Auteur</th>
            <th style="padding: 12px; text-align: left;">Statut</th>
            <th style="padding: 12px; text-align: left;">Vues</th>
            <th style="padding: 12px; text-align: left;">Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($articles as $article)
        <tr>
            <td style="padding: 12px; border-bottom: 1px solid #e4e8e5;">
                @if($article->featured_image)
                <img src="{{ asset('storage/' . $article->featured_image) }}" alt="{{ $article->title }}" style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px;">
                @else
                <span style="color: #7d948a;">-</span>
                @endif
            </td>
            <td style="padding: 12px; border-bottom: 1px solid #e4e8e5; font-weight:600;">{{ $article->title }}</td>
            <td style="padding: 12px; border-bottom: 1px solid #e4e8e5;">{{ $article->category->name ?? '-' }}</td>
            <td style="padding: 12px; border-bottom: 1px solid #e4e8e5;">{{ $article->author?->name ?? '—' }}</td>
            <td style="padding: 12px; border-bottom: 1px solid #e4e8e5;">
                @php
                    $statusMeta = [
                        'published' => ['Publié', '#e8f4ec', '#1d6b3a'],
                        'draft' => ['Brouillon', '#f1f2f0', '#6b756f'],
                        'scheduled' => ['Programmé', '#fdf0d5', '#8a5a00'],
                    ][$article->status] ?? [$article->status, '#f1f2f0', '#6b756f'];
                @endphp
                <span style="background:{{ $statusMeta[1] }};color:{{ $statusMeta[2] }};padding:3px 10px;border-radius:999px;font-size:12px;font-weight:700;">{{ $statusMeta[0] }}</span>
                @if($article->status === 'scheduled' && $article->published_at)
                    <br><small style="color:#8a5a00;">{{ $article->published_at->format('d/m/Y H:i') }}</small>
                @endif
            </td>
            <td style="padding: 12px; border-bottom: 1px solid #e4e8e5;">{{ number_format($article->views_count) }}</td>
            <td style="padding: 12px; border-bottom: 1px solid #e4e8e5; white-space:nowrap;">
                <a href="/{{ config('app.admin_path') }}/articles/{{ $article->id }}/edit" style="color: #223129; margin-right: 14px;">Modifier</a>
                <form method="POST" action="/{{ config('app.admin_path') }}/articles/{{ $article->id }}/duplicate" style="display:inline;">
                    @csrf
                    <button type="submit" style="background:none;border:0;color:#0a7a3f;cursor:pointer;font-size:13px;padding:0;">Dupliquer</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="7" style="padding: 24px; text-align: center;">Aucun article{{ $q ? ' pour cette recherche' : ' pour le moment' }}</td>
        </tr>
        @endforelse
    </tbody>
</table>

<div style="margin-top: 16px; display: flex; justify-content: center; gap: 8px; align-items: center;">
    @if($articles->hasPages())
        @if($articles->onFirstPage())
            <span style="padding: 8px 12px; color: #6b756f;">← Précédent</span>
        @else
            <a href="{{ $articles->previousPageUrl() }}" style="padding: 8px 12px; background: #f6f8f6; color: #2f3a33; text-decoration: none; border-radius: 6px;">← Précédent</a>
        @endif

        @foreach($articles->getUrlRange(1, $articles->lastPage()) as $page => $url)
            @if($page == $articles->currentPage())
                <span style="padding: 8px 12px; background: #0a7a3f; color: #fff; border-radius: 6px; font-weight: 700;">{{ $page }}</span>
            @else
                <a href="{{ $url }}" style="padding: 8px 12px; background: #f6f8f6; color: #2f3a33; text-decoration: none; border-radius: 6px;">{{ $page }}</a>
            @endif
        @endforeach

        @if($articles->hasMorePages())
            <a href="{{ $articles->nextPageUrl() }}" style="padding: 8px 12px; background: #f6f8f6; color: #2f3a33; text-decoration: none; border-radius: 6px;">Suivant →</a>
        @else
            <span style="padding: 8px 12px; color: #6b756f;">Suivant →</span>
        @endif
    @endif
</div>
@endsection
