@extends('admin.layout')

@section('title', $link->exists ? 'Modifier le lien' : 'Ajouter un lien')

@section('content')
<div style="max-width:760px;">
    <h1 style="margin:0 0 8px;color:#16201a;">{{ $link->exists ? 'Modifier le lien' : 'Ajouter un lien au pied de page' }}</h1>
    <p style="margin:0 0 24px;color:#6b756f;">Ce lien apparaîtra dans la colonne « Liens &amp; réseaux » du footer public.</p>

    @if($errors->any())
        <div role="alert" style="padding:12px 16px;margin-bottom:16px;background:#fdecee;color:#a21826;">
            @foreach($errors->all() as $error)<p style="margin:4px 0;">{{ $error }}</p>@endforeach
        </div>
    @endif

    <form method="POST" action="{{ $link->exists ? route('admin.footer-links.update', $link) : route('admin.footer-links.store') }}" style="display:grid;gap:18px;padding:26px;background:#fff;border:1px solid #e9e7e1;border-radius:12px;">
        @csrf
        @if($link->exists) @method('PUT') @endif
        <div>
            <label for="label" style="display:block;margin-bottom:7px;font-weight:700;">Libellé</label>
            <input id="label" name="label" required maxlength="60" value="{{ old('label', $link->label) }}" placeholder="Ex : Facebook, Notre partenaire…" style="width:100%;padding:12px;border:1px solid #d5ddd8;border-radius:6px;">
        </div>
        <div>
            <label for="url" style="display:block;margin-bottom:7px;font-weight:700;">URL</label>
            <input id="url" name="url" type="url" required maxlength="500" value="{{ old('url', $link->url) }}" placeholder="https://facebook.com/lepatriote" style="width:100%;padding:12px;border:1px solid #d5ddd8;border-radius:6px;">
        </div>
        <div>
            <label for="icon" style="display:block;margin-bottom:7px;font-weight:700;">Icône Material (facultatif)</label>
            <input id="icon" name="icon" maxlength="60" list="mi-icons" value="{{ old('icon', $link->icon) }}" placeholder="Ex : facebook, public, link, language…" style="width:100%;padding:12px;border:1px solid #d5ddd8;border-radius:6px;">
            <datalist id="mi-icons">
                <option value="public"></option>
                <option value="language"></option>
                <option value="link"></option>
                <option value="share"></option>
                <option value="travel_explore"></option>
                <option value="groups"></option>
                <option value="rss_feed"></option>
            </datalist>
            <small style="display:block;margin-top:6px;color:#6b756f;">Nom d’icône Google Material Icons (ex. : <code>public</code>, <code>language</code>). Laissez vide pour un lien texte simple.</small>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:18px;">
            <div>
                <label for="sort_order" style="display:block;margin-bottom:7px;font-weight:700;">Ordre d’affichage</label>
                <input id="sort_order" name="sort_order" type="number" min="0" max="9999" value="{{ old('sort_order', $link->sort_order ?? 0) }}" style="width:100%;padding:12px;border:1px solid #d5ddd8;border-radius:6px;">
            </div>
            <div style="display:flex;flex-direction:column;justify-content:flex-end;gap:10px;">
                <label style="display:flex;align-items:center;gap:8px;font-weight:600;">
                    <input type="checkbox" name="opens_new_tab" value="1" @checked(old('opens_new_tab', $link->opens_new_tab)) style="width:16px;height:16px;">
                    Ouvrir dans un nouvel onglet
                </label>
                <label style="display:flex;align-items:center;gap:8px;font-weight:600;">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $link->exists ? $link->is_active : true)) style="width:16px;height:16px;">
                    Visible sur le site
                </label>
            </div>
        </div>
        <div style="display:flex;gap:12px;">
            <button type="submit" style="background:#16201a;color:#fff;border:0;padding:12px 26px;border-radius:6px;font-weight:700;cursor:pointer;">{{ $link->exists ? 'Enregistrer' : 'Ajouter' }}</button>
            <a href="/{{ config('app.admin_path') }}/footer-links" style="padding:12px 20px;color:#16201a;text-decoration:none;">Annuler</a>
        </div>
    </form>
</div>
@endsection
