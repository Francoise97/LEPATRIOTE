@extends('admin.layout')

@section('content')
<h1>Articles</h1>
<a href="/admin/articles/create" style="display: inline-block; background: #24594b; color: white; padding: 12px 24px; text-decoration: none; margin-bottom: 24px; border-radius: 6px;">Créer un article</a>

<table style="width: 100%; border-collapse: collapse; background: white;">
    <thead>
        <tr style="background: #f7f5ee;">
            <th style="padding: 12px; text-align: left;">Image</th>
            <th style="padding: 12px; text-align: left;">Titre</th>
            <th style="padding: 12px; text-align: left;">Catégorie</th>
            <th style="padding: 12px; text-align: left;">Pays</th>
            <th style="padding: 12px; text-align: left;">Source</th>
            <th style="padding: 12px; text-align: left;">Statut</th>
            <th style="padding: 12px; text-align: left;">Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($articles as $article)
        <tr>
            <td style="padding: 12px; border-bottom: 1px solid #e4e0d4;">
                @if($article->featured_image)
                <img src="{{ asset('storage/' . $article->featured_image) }}" alt="{{ $article->title }}" style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px;">
                @else
                <span style="color: #8b938d;">-</span>
                @endif
            </td>
            <td style="padding: 12px; border-bottom: 1px solid #e4e0d4;">{{ $article->title }}</td>
            <td style="padding: 12px; border-bottom: 1px solid #e4e0d4;">{{ $article->category->name ?? '-' }}</td>
            <td style="padding: 12px; border-bottom: 1px solid #e4e0d4;">{{ $article->country?->name ?? '-' }}</td>
            <td style="padding: 12px; border-bottom: 1px solid #e4e0d4;">
                @if($article->source_url)
                    <a href="{{ $article->source_url }}" target="_blank" rel="noopener noreferrer" style="color:#24594b;">Voir</a>
                @else
                    -
                @endif
            </td>
            <td style="padding: 12px; border-bottom: 1px solid #e4e0d4;">{{ $article->status }}</td>
            <td style="padding: 12px; border-bottom: 1px solid #e4e0d4;">
                <a href="/admin/articles/{{ $article->id }}/edit" style="color: #24594b;">Modifier</a>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="7" style="padding: 24px; text-align: center;">Aucun article pour le moment</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection
