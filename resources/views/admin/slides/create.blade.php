@extends('admin.layout')

@section('title', 'Créer un Slide')

@section('content')
<div style="max-width:800px;">
    <h1 style="margin:0 0 8px;color:#16201a;">Créer un Slide</h1>
    <p style="margin:0 0 24px;color:#6b756f;">
        Ajoutez un nouveau slide au carrousel publicitaire.
    </p>

    <form method="POST" action="{{ route('admin.slides.store') }}" enctype="multipart/form-data" style="display:grid;gap:16px;max-width:600px;">
        @csrf

        <div>
            <label style="display:block;margin-bottom:8px;font-weight:600;color:var(--ink);">Titre *</label>
            <input type="text" name="title" required placeholder="Titre du slide" style="width:100%;padding:12px;border:1px solid var(--line);border-radius:6px;">
        </div>

        <div>
            <label style="display:block;margin-bottom:8px;font-weight:600;color:var(--ink);">Description</label>
            <textarea name="description" rows="3" placeholder="Description courte" style="width:100%;padding:12px;border:1px solid var(--line);border-radius:6px;resize:vertical;"></textarea>
        </div>

        <div>
            <label style="display:block;margin-bottom:8px;font-weight:600;color:var(--ink);">Image *</label>
            <input type="file" name="image" required accept="image/*" style="width:100%;padding:12px;border:1px solid var(--line);border-radius:6px;">
            <small style="display:block;margin-top:6px;color:var(--muted);">Format recommandé : JPG, PNG, WebP. Taille max : 5MB</small>
        </div>

        <div>
            <label style="display:block;margin-bottom:8px;font-weight:600;color:var(--ink);">Lien</label>
            <input type="url" name="link" placeholder="https://..." style="width:100%;padding:12px;border:1px solid var(--line);border-radius:6px;">
        </div>

        <div>
            <label style="display:block;margin-bottom:8px;font-weight:600;color:var(--ink);">Texte du lien</label>
            <input type="text" name="link_text" value="En savoir plus" placeholder="Texte du bouton" style="width:100%;padding:12px;border:1px solid var(--line);border-radius:6px;">
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
            <div>
                <label style="display:flex;align-items:center;gap:8px;margin-bottom:8px;font-weight:600;color:var(--ink);">
                    <input type="checkbox" name="is_active" value="1" checked>
                    Actif
                </label>
            </div>
            <div>
                <label style="display:block;margin-bottom:8px;font-weight:600;color:var(--ink);">Ordre d'affichage</label>
                <input type="number" name="order" value="0" min="0" style="width:100%;padding:12px;border:1px solid var(--line);border-radius:6px;">
            </div>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
            <div>
                <label style="display:block;margin-bottom:8px;font-weight:600;color:var(--ink);">Date de publication</label>
                <input type="date" name="published_at" style="width:100%;padding:12px;border:1px solid var(--line);border-radius:6px;">
                <small style="display:block;margin-top:6px;color:var(--muted);">Laisser vide pour publier immédiatement</small>
            </div>
            <div>
                <label style="display:block;margin-bottom:8px;font-weight:600;color:var(--ink);">Date d'expiration</label>
                <input type="date" name="expires_at" style="width:100%;padding:12px;border:1px solid var(--line);border-radius:6px;">
                <small style="display:block;margin-top:6px;color:var(--muted);">Laisser vide pour ne pas expirer</small>
            </div>
        </div>

        <div style="margin-top:20px;">
            <button type="submit" style="background:var(--green);color:#fff;border:0;padding:12px 24px;border-radius:6px;font-weight:700;cursor:pointer;">Créer le slide</button>
            <a href="{{ route('admin.slides.index') }}" style="background:var(--ink);color:#fff;border:0;padding:12px 24px;border-radius:6px;font-weight:700;cursor:pointer;text-decoration:none;margin-left:12px;">Annuler</a>
        </div>
    </form>
</div>
@endsection
