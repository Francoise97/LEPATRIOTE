@extends('admin.layout')

@section('content')
<div class="native-ads-edit-page">
    <div class="page-header">
        <h1>Modifier la publicité native</h1>
        <a href="{{ route('admin.native-ads.index') }}" class="btn btn-secondary">← Retour</a>
    </div>

    <form method="POST" action="{{ route('admin.native-ads.update', $nativeAd) }}" enctype="multipart/form-data" class="ad-form">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="title">Titre *</label>
            <input type="text" id="title" name="title" required maxlength="200" value="{{ old('title', $nativeAd->title) }}">
            @error('title') <span class="error">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label for="content">Contenu *</label>
            <textarea id="content" name="content" required maxlength="500" rows="4">{{ old('content', $nativeAd->content) }}</textarea>
            @error('content') <span class="error">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label for="link">Lien *</label>
            <input type="url" id="link" name="link" required maxlength="500" value="{{ old('link', $nativeAd->link) }}">
            @error('link') <span class="error">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label for="sponsor_name">Nom du sponsor *</label>
            <input type="text" id="sponsor_name" name="sponsor_name" required maxlength="100" value="{{ old('sponsor_name', $nativeAd->sponsor_name) }}">
            @error('sponsor_name') <span class="error">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label for="position">Position *</label>
            <select id="position" name="position" required>
                <option value="homepage" {{ old('position', $nativeAd->position) === 'homepage' ? 'selected' : '' }}>Accueil</option>
                <option value="article" {{ old('position', $nativeAd->position) === 'article' ? 'selected' : '' }}>Article</option>
                <option value="sidebar" {{ old('position', $nativeAd->position) === 'sidebar' ? 'selected' : '' }}>Sidebar</option>
                <option value="in_article" {{ old('position', $nativeAd->position) === 'in_article' ? 'selected' : '' }}>Dans l'article</option>
            </select>
            @error('position') <span class="error">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label for="image">Image</label>
            <input type="file" id="image" name="image" accept="image/*">
            @if($nativeAd->image)
                <div style="margin-top: 8px;">
                    <img src="{{ asset('storage/' . $nativeAd->image) }}" alt="" style="max-width: 200px; border-radius: 8px;">
                </div>
            @endif
            @error('image') <span class="error">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label for="starts_at">Date de début</label>
            <input type="date" id="starts_at" name="starts_at" value="{{ old('starts_at', $nativeAd->starts_at?->format('Y-m-d')) }}">
            @error('starts_at') <span class="error">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label for="ends_at">Date de fin</label>
            <input type="date" id="ends_at" name="ends_at" value="{{ old('ends_at', $nativeAd->ends_at?->format('Y-m-d')) }}">
            @error('ends_at') <span class="error">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label>
                <input type="checkbox" name="is_active" {{ $nativeAd->is_active ? 'checked' : '' }}>
                Active
            </label>
        </div>

        <button type="submit" class="btn btn-primary">Mettre à jour</button>
    </form>
</div>

<style>
.native-ads-edit-page { padding: 20px; }
.page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
.page-header h1 { margin: 0; }
.btn-primary { background: var(--green); color: white; padding: 12px 24px; border: none; border-radius: 8px; cursor: pointer; }
.btn-secondary { background: var(--muted); color: white; padding: 10px 20px; border: none; border-radius: 8px; cursor: pointer; text-decoration: none; }
.ad-form { background: white; padding: 32px; border-radius: 12px; max-width: 600px; }
.form-group { margin-bottom: 20px; }
.form-group label { display: block; margin-bottom: 8px; font-weight: 600; }
.form-group input, .form-group select, .form-group textarea { width: 100%; padding: 10px; border: 1px solid var(--line); border-radius: 6px; }
.error { color: var(--red); font-size: 12px; margin-top: 4px; }
</style>
@endsection
