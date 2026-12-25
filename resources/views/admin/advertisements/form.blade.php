@extends('admin.layout')

@section('title', $advertisement->exists ? 'Modifier une publicité' : 'Ajouter une publicité')

@section('content')
<div style="max-width:760px;">
    <h1 style="margin:0 0 20px;color:#16201a;">{{ $advertisement->exists ? 'Modifier une publicité' : 'Ajouter une publicité' }}</h1>
    @if($errors->any())<div role="alert" style="padding:12px 16px;margin-bottom:16px;background:#fdecee;color:#a21826;">@foreach($errors->all() as $error)<p style="margin:4px 0;">{{ $error }}</p>@endforeach</div>@endif
    <form method="POST" action="{{ $advertisement->exists ? route('admin.advertisements.update', $advertisement) : route('admin.advertisements.store') }}" enctype="multipart/form-data" style="display:grid;gap:16px;padding:24px;background:#fff;border:1px solid #e9e7e1;border-radius:10px;">
        @csrf @if($advertisement->exists) @method('PUT') @endif
        
        <div>
            <label for="title" style="display:block;margin-bottom:6px;font-weight:700;">Nom / texte alternatif</label>
            <input id="title" name="title" required maxlength="160" value="{{ old('title', $advertisement->title) }}" style="width:100%;padding:11px;border:1px solid #d5ddd8;border-radius:6px;">
        </div>
        
        <div>
            <label for="target_url" style="display:block;margin-bottom:6px;font-weight:700;">Lien de destination</label>
            <input id="target_url" name="target_url" type="url" required value="{{ old('target_url', $advertisement->target_url) }}" placeholder="https://..." style="width:100%;padding:11px;border:1px solid #d5ddd8;border-radius:6px;">
        </div>
        
        <div>
            <label for="media_type" style="display:block;margin-bottom:6px;font-weight:700;">Type de média</label>
            <select id="media_type" name="media_type" required onchange="toggleMediaFields(this.value)" style="width:100%;padding:10px;border:1px solid #d5ddd8;border-radius:6px;">
                <option value="image" @selected(old('media_type', $advertisement->media_type ?? 'image') === 'image')>📸 Image</option>
                <option value="video" @selected(old('media_type', $advertisement->media_type) === 'video')>🎥 Vidéo</option>
            </select>
        </div>
        
        <div id="image-field">
            <label for="image" style="display:block;margin-bottom:6px;font-weight:700;">Visuel {{ $advertisement->exists ? '(facultatif pour conserver l\'actuel)' : '' }}</label>
            @if(isset($advertisement->image_path) && $advertisement->image_path)
                <img src="{{ asset('storage/'.$advertisement->image_path) }}" alt="" style="display:block;max-width:300px;max-height:120px;object-fit:contain;margin-bottom:10px;border-radius:6px;">
            @endif
            <input id="image" type="file" name="image" accept="image/*">
            <small style="display:block;margin-top:4px;color:#6b756f;">Formats: JPG, PNG, WebP (max 4 MB)</small>
        </div>
        
        <div id="video-field" style="display:none;">
            <label for="video_url" style="display:block;margin-bottom:6px;font-weight:700;">URL de la vidéo</label>
            <input id="video_url" name="video_url" type="url" value="{{ old('video_url', $advertisement->video_url ?? '') }}" placeholder="https://www.youtube.com/watch?v=... ou https://vimeo.com/..." style="width:100%;padding:11px;border:1px solid #d5ddd8;border-radius:6px;">
            @if(isset($advertisement->media_type) && $advertisement->media_type === 'video' && $advertisement->video_url)
                <small style="display:block;margin-top:4px;color:#0a7a3f;font-weight:600;">✓ Vidéo actuelle: {{ \Illuminate\Support\Str::limit($advertisement->video_url, 50) }}</small>
            @endif
            <small style="display:block;margin-top:4px;color:#6b756f;">Formats supportés: YouTube, Vimeo (la vidéo sera en autoplay mute loop)</small>
        </div>
        
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(170px,1fr));gap:14px;">
            <div>
                <label for="placement" style="display:block;margin-bottom:6px;font-weight:700;">Emplacement</label>
                <select id="placement" name="placement" required style="width:100%;padding:10px;border:1px solid #d5ddd8;border-radius:6px;">
                    <option value="home" @selected(old('placement', $advertisement->placement ?: 'home') === 'home')>Accueil</option>
                    <option value="top_banner" @selected(old('placement', $advertisement->placement) === 'top_banner')>🎬 Bandeau supérieur (défilement)</option>
                    <option value="sidebar" @selected(old('placement', $advertisement->placement) === 'sidebar')>Colonne latérale</option>
                    <option value="in_article" @selected(old('placement', $advertisement->placement) === 'in_article')>Dans l'article</option>
                    <option value="post_article" @selected(old('placement', $advertisement->placement) === 'post_article')>Après l'article</option>
                    <option value="footer" @selected(old('placement', $advertisement->placement) === 'footer')>Pied de page</option>
                </select>
            </div>
            <div>
                <label for="sort_order" style="display:block;margin-bottom:6px;font-weight:700;">Ordre d'affichage</label>
                <input id="sort_order" type="number" name="sort_order" min="0" max="10000" value="{{ old('sort_order', $advertisement->sort_order ?? 0) }}" style="width:100%;padding:10px;border:1px solid #d5ddd8;border-radius:6px;">
            </div>
        </div>
        
        <div id="rotation-field" style="display:none;">
            <label for="rotation_interval" style="display:block;margin-bottom:6px;font-weight:700;">Intervalle de rotation (millisecondes)</label>
            <input id="rotation_interval" type="number" name="rotation_interval" min="1000" max="60000" value="{{ old('rotation_interval', $advertisement->rotation_interval ?? 5000) }}" style="width:100%;padding:10px;border:1px solid #d5ddd8;border-radius:6px;">
            <small style="display:block;margin-top:4px;color:#6b756f;">Temps d'affichage avant de passer à la publicité suivante (défaut: 5000ms = 5 secondes)</small>
        </div>
        
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;">
            <div>
                <label for="starts_at" style="display:block;margin-bottom:6px;font-weight:700;">Début de diffusion</label>
                <input id="starts_at" type="datetime-local" name="starts_at" value="{{ old('starts_at', $advertisement->starts_at?->format('Y-m-d\TH:i')) }}" style="width:100%;padding:10px;border:1px solid #d5ddd8;border-radius:6px;">
            </div>
            <div>
                <label for="ends_at" style="display:block;margin-bottom:6px;font-weight:700;">Fin de diffusion</label>
                <input id="ends_at" type="datetime-local" name="ends_at" value="{{ old('ends_at', $advertisement->ends_at?->format('Y-m-d\TH:i')) }}" style="width:100%;padding:10px;border:1px solid #d5ddd8;border-radius:6px;">
            </div>
        </div>
        
        <label style="display:flex;gap:9px;align-items:center;">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $advertisement->exists ? $advertisement->is_active : true))> Publicité active
        </label>
        
        <div style="display:flex;gap:12px;align-items:center;">
            <button type="submit" style="padding:11px 17px;border:0;border-radius:6px;background:#16201a;color:white;font-weight:700;cursor:pointer;">Enregistrer</button>
            <a href="{{ route('admin.advertisements.index') }}" style="color:#6b756f;">Annuler</a>
        </div>
    </form>
</div>

<script>
function toggleMediaFields(mediaType) {
    const imageField = document.getElementById('image-field');
    const videoField = document.getElementById('video-field');
    const imageInput = document.getElementById('image');
    const videoInput = document.getElementById('video_url');
    
    if (mediaType === 'video') {
        imageField.style.display = 'none';
        videoField.style.display = 'block';
        imageInput.required = false;
        videoInput.required = true;
    } else {
        imageField.style.display = 'block';
        videoField.style.display = 'none';
        imageInput.required = {{ $advertisement->exists ? 'false' : 'true' }};
        videoInput.required = false;
    }
}

function toggleRotationField(placement) {
    const rotationField = document.getElementById('rotation-field');
    
    // Afficher le champ rotation_interval uniquement pour top_banner
    if (placement === 'top_banner') {
        rotationField.style.display = 'block';
    } else {
        rotationField.style.display = 'none';
    }
}

// Initialiser l'affichage au chargement
document.addEventListener('DOMContentLoaded', function() {
    const mediaType = document.getElementById('media_type').value;
    const placement = document.getElementById('placement').value;
    
    toggleMediaFields(mediaType);
    toggleRotationField(placement);
    
    // Écouter les changements de placement
    document.getElementById('placement').addEventListener('change', function(e) {
        toggleRotationField(e.target.value);
    });
});
</script>
@endsection
