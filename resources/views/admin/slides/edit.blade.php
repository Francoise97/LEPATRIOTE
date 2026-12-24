@extends('admin.layout')

@section('title', 'Modifier le Slide')

@section('content')
<div style="max-width:800px;">
    <h1 style="margin:0 0 8px;color:#16201a;">Modifier le Slide</h1>
    <p style="margin:0 0 24px;color:#6b756f;">
        Modifiez les informations du slide.
    </p>

    <form method="POST" action="{{ route('admin.slides.update', $slide) }}" enctype="multipart/form-data" style="display:grid;gap:16px;max-width:600px;">
        @csrf
        @method('PUT')

        <div>
            <label style="display:block;margin-bottom:8px;font-weight:600;color:var(--ink);">Titre *</label>
            <input type="text" name="title" required value="{{ $slide->title }}" placeholder="Titre du slide" style="width:100%;padding:12px;border:1px solid var(--line);border-radius:6px;">
        </div>

        <div>
            <label style="display:block;margin-bottom:8px;font-weight:600;color:var(--ink);">Description</label>
            <textarea name="description" rows="3" placeholder="Description courte" style="width:100%;padding:12px;border:1px solid var(--line);border-radius:6px;resize:vertical;">{{ $slide->description }}</textarea>
        </div>

        <div>
            <label style="display:block;margin-bottom:8px;font-weight:600;color:var(--ink);">Image actuelle</label>
            @if($slide->image_path)
                <img src="{{ asset('storage/' . $slide->image_path) }}" alt="{{ $slide->title }}" style="width:200px;height:100px;object-fit:cover;border-radius:6px;margin-bottom:12px;">
            @else
                <p style="color:var(--muted);font-size:12px;">Aucune image</p>
            @endif
        </div>

        <div>
            <label style="display:block;margin-bottom:8px;font-weight:600;color:var(--ink);">Nouvelle image</label>
            <input type="file" name="image" accept="image/*" style="width:100%;padding:12px;border:1px solid var(--line);border-radius:6px;">
            <small style="display:block;margin-top:6px;color:var(--muted);">Laisser vide pour garder l'image actuelle. Format recommandé : JPG, PNG, WebP. Taille max : 5MB</small>
        </div>

        <div>
            <label style="display:block;margin-bottom:8px;font-weight:600;color:var(--ink);">Lien</label>
            <input type="url" name="link" value="{{ $slide->link }}" placeholder="https://..." style="width:100%;padding:12px;border:1px solid var(--line);border-radius:6px;">
        </div>

        <div>
            <label style="display:block;margin-bottom:8px;font-weight:600;color:var(--ink);">Texte du lien</label>
            <input type="text" name="link_text" value="{{ $slide->link_text }}" placeholder="Texte du bouton" style="width:100%;padding:12px;border:1px solid var(--line);border-radius:6px;">
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
            <div>
                <label style="display:flex;align-items:center;gap:8px;margin-bottom:8px;font-weight:600;color:var(--ink);">
                    <input type="checkbox" name="is_active" value="1" {{ $slide->is_active ? 'checked' : '' }}>
                    Actif
                </label>
            </div>
            <div>
                <label style="display:block;margin-bottom:8px;font-weight:600;color:var(--ink);">Ordre d'affichage</label>
                <input type="number" name="order" value="{{ $slide->order }}" min="0" style="width:100%;padding:12px;border:1px solid var(--line);border-radius:6px;">
            </div>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
            <div>
                <label style="display:block;margin-bottom:8px;font-weight:600;color:var(--ink);">Date de publication</label>
                <input type="date" name="published_at" value="{{ $slide->published_at ? $slide->published_at->format('Y-m-d') : '' }}" style="width:100%;padding:12px;border:1px solid var(--line);border-radius:6px;">
                <small style="display:block;margin-top:6px;color:var(--muted);">Laisser vide pour publier immédiatement</small>
            </div>
            <div>
                <label style="display:block;margin-bottom:8px;font-weight:600;color:var(--ink);">Date d'expiration</label>
                <input type="date" name="expires_at" value="{{ $slide->expires_at ? $slide->expires_at->format('Y-m-d') : '' }}" style="width:100%;padding:12px;border:1px solid var(--line);border-radius:6px;">
                <small style="display:block;margin-top:6px;color:var(--muted);">Laisser vide pour ne pas expirer</small>
            </div>
        </div>

        <div style="margin-top:20px;">
            <button type="submit" style="background:var(--green);color:#fff;border:0;padding:12px 24px;border-radius:6px;font-weight:700;cursor:pointer;">Mettre à jour</button>
            <a href="{{ route('admin.slides.index') }}" style="background:var(--ink);color:#fff;border:0;padding:12px 24px;border-radius:6px;font-weight:700;cursor:pointer;text-decoration:none;margin-left:12px;">Annuler</a>
        </div>
    </form>
</div>
@endsection
