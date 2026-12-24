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
            <label for="media_type">Type de média *</label>
            <select id="media_type" name="media_type" required onchange="toggleMediaFields(this.value)">
                <option value="image" {{ old('media_type', $nativeAd->media_type ?? 'image') === 'image' ? 'selected' : '' }}>Image</option>
                <option value="video" {{ old('media_type', $nativeAd->media_type) === 'video' ? 'selected' : '' }}>Vidéo</option>
            </select>
            @error('media_type') <span class="error">{{ $message }}</span> @enderror
        </div>

        <div class="form-group" id="image-field">
            <label for="image">Image</label>
            <input type="file" id="image" name="image" accept="image/*">
            @if($nativeAd->image)
                <div style="margin-top: 8px;">
                    <img src="{{ asset('storage/' . $nativeAd->image) }}" alt="" style="max-width: 200px; border-radius: 8px;">
                </div>
            @endif
            <small>Formats acceptés: JPG, PNG, GIF (max 5 MB)</small>
            @error('image') <span class="error">{{ $message }}</span> @enderror
        </div>

        <div class="form-group" id="video-field" style="display: none;">
            <label for="video_url">URL de la vidéo</label>
            <input type="url" id="video_url" name="video_url" maxlength="500" value="{{ old('video_url', $nativeAd->video_url) }}" placeholder="https://www.youtube.com/watch?v=... ou https://vimeo.com/...">
            @if($nativeAd->media_type === 'video' && $nativeAd->video_url)
                <div style="margin-top: 8px;">
                    <small><strong>Vidéo actuelle:</strong> {{ $nativeAd->video_url }}</small>
                </div>
            @endif
            <small>Formats acceptés: YouTube, Vimeo, ou lien direct vers vidéo</small>
            @error('video_url') <span class="error">{{ $message }}</span> @enderror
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
.form-group small { display: block; margin-top: 4px; color: var(--muted); font-size: 12px; }
.error { color: var(--red); font-size: 12px; margin-top: 4px; display: block; }
</style>

<script>
function toggleMediaFields(mediaType) {
    const imageField = document.getElementById('image-field');
    const videoField = document.getElementById('video-field');
    
    if (mediaType === 'video') {
        imageField.style.display = 'none';
        videoField.style.display = 'block';
        document.getElementById('image').required = false;
        document.getElementById('video_url').required = true;
    } else {
        imageField.style.display = 'block';
        videoField.style.display = 'none';
        document.getElementById('image').required = false;
        document.getElementById('video_url').required = false;
    }
}

// Initialiser l'affichage au chargement de la page
document.addEventListener('DOMContentLoaded', function() {
    const mediaType = document.getElementById('media_type').value;
    toggleMediaFields(mediaType);
});
</script>
@endsection
