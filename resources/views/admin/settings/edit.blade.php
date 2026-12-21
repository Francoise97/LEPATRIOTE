@extends('admin.layout')

@section('title', 'Apparence du site')

@section('content')
<div style="max-width: 760px;">
    <h1 style="margin:0 0 8px;color:#16201a;">Apparence du site</h1>
    <p style="margin:0 0 24px;color:#6b756f;">Personnalisez le logo, les couleurs et la signature éditoriale.</p>

    @if(session('success'))
        <p role="status" style="padding:12px 16px;background:#eef2ea;color:#223129;">{{ session('success') }}</p>
    @endif
    @if($errors->any())
        <div role="alert" style="padding:12px 16px;margin-bottom:16px;background:#fdecee;color:#a21826;">
            @foreach($errors->all() as $error)<p style="margin:4px 0;">{{ $error }}</p>@endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" style="display:grid;gap:20px;padding:26px;background:#fff;border:1px solid #e9e7e1;border-radius:12px;">
        @csrf
        @method('PUT')
        <div>
            <label for="brand_slogan" style="display:block;margin-bottom:7px;font-weight:700;">Slogan du site</label>
            <input id="brand_slogan" name="brand_slogan" maxlength="120" required value="{{ old('brand_slogan', $settings['brand_slogan']) }}" style="width:100%;padding:12px;border:1px solid #d5ddd8;border-radius:6px;">
            <small style="display:block;margin-top:8px;color:#6b756f;">Aperçu typographique : <span class="{{ $settings['brand_font'] === 'sans' ? 'slogan-preview--sans' : 'slogan-preview--serif' }}" style="font-family:{{ $settings['brand_font'] === 'sans' ? 'Arial, sans-serif' : 'var(--serif)' }};font-style:italic;">{{ $settings['brand_slogan'] }}</span></small>
        </div>
        <div>
            <label for="brand_font" style="display:block;margin-bottom:7px;font-weight:700;">Typographie du slogan</label>
            <select id="brand_font" name="brand_font" style="padding:10px;border:1px solid #d5ddd8;border-radius:6px;">
                <option value="serif" @selected(old('brand_font', $settings['brand_font']) === 'serif')>Éditoriale — avec empattements</option>
                <option value="sans" @selected(old('brand_font', $settings['brand_font']) === 'sans')>Moderne — sans empattements</option>
            </select>
        </div>
        <div>
            <label for="logo" style="display:block;margin-bottom:7px;font-weight:700;">Logo</label>
            @if($settings['logo'])
                <img src="{{ asset('storage/'.$settings['logo']) }}" alt="Logo actuel" style="display:block;max-width:220px;max-height:90px;object-fit:contain;margin-bottom:12px;">
            @endif
            <input id="logo" type="file" name="logo" accept="image/*" style="display:block;">
            <small style="color:#6b756f;">PNG, JPEG, WebP ou SVG converti en image. Taille maximale : 4 Mo.</small>
        </div>
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:18px;">
            <div>
                <label for="primary_color" style="display:block;margin-bottom:7px;font-weight:700;">Couleur principale</label>
                <input id="primary_color" type="color" name="primary_color" value="{{ old('primary_color', $settings['primary_color']) }}" style="width:100%;height:44px;padding:4px;border:1px solid #d5ddd8;">
            </div>
            <div>
                <label for="accent_color" style="display:block;margin-bottom:7px;font-weight:700;">Couleur d’accent</label>
                <input id="accent_color" type="color" name="accent_color" value="{{ old('accent_color', $settings['accent_color']) }}" style="width:100%;height:44px;padding:4px;border:1px solid #d5ddd8;">
            </div>
        </div>
        <fieldset style="border:1px solid #e9e7e1;border-radius:12px;padding:20px;display:grid;gap:16px;">
            <legend style="padding:0 8px;font-weight:700;color:#16201a;">Informations légales (page Mentions légales)</legend>
            <div>
                <label for="legal_publisher" style="display:block;margin-bottom:7px;font-weight:600;">Éditeur / personne morale</label>
                <input id="legal_publisher" name="legal_publisher" maxlength="255" value="{{ old('legal_publisher', $settings['legal_publisher']) }}" placeholder="Ex : Le Patriote SARL, Ouaga — Togo" style="width:100%;padding:12px;border:1px solid #d5ddd8;border-radius:6px;">
            </div>
            <div>
                <label for="legal_director" style="display:block;margin-bottom:7px;font-weight:600;">Directeur de la publication</label>
                <input id="legal_director" name="legal_director" maxlength="255" value="{{ old('legal_director', $settings['legal_director']) }}" placeholder="Nom et qualité (ex : M. X, Rédacteur en chef)" style="width:100%;padding:12px;border:1px solid #d5ddd8;border-radius:6px;">
            </div>
            <div>
                <label for="legal_address" style="display:block;margin-bottom:7px;font-weight:600;">Adresse postale</label>
                <input id="legal_address" name="legal_address" maxlength="500" value="{{ old('legal_address', $settings['legal_address']) }}" placeholder="Quartier, ville, pays" style="width:100%;padding:12px;border:1px solid #d5ddd8;border-radius:6px;">
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:18px;">
                <div>
                    <label for="legal_host" style="display:block;margin-bottom:7px;font-weight:600;">Hébergeur</label>
                    <input id="legal_host" name="legal_host" maxlength="255" value="{{ old('legal_host', $settings['legal_host']) }}" placeholder="Ex : OVH, nom + adresse" style="width:100%;padding:12px;border:1px solid #d5ddd8;border-radius:6px;">
                </div>
                <div>
                    <label for="legal_email" style="display:block;margin-bottom:7px;font-weight:600;">E-mail de contact légal</label>
                    <input id="legal_email" name="legal_email" type="email" maxlength="255" value="{{ old('legal_email', $settings['legal_email']) }}" placeholder="contact@domaine.com" style="width:100%;padding:12px;border:1px solid #d5ddd8;border-radius:6px;">
                </div>
            </div>
        </fieldset>
        <fieldset style="border:1px solid #e9e7e1;border-radius:12px;padding:20px;display:grid;gap:16px;">
            <legend style="padding:0 8px;font-weight:700;color:#16201a;">Coordonnées — affichées sur la page Contact</legend>
            <div>
                <label for="contact_address" style="display:block;margin-bottom:7px;font-weight:600;">Adresse / localisation</label>
                <input id="contact_address" name="contact_address" maxlength="500" value="{{ old('contact_address', $settings['contact_address']) }}" placeholder="Ex : Rue de la Paix, Lomé — Togo" style="width:100%;padding:12px;border:1px solid #d5ddd8;border-radius:6px;">
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:18px;">
                <div>
                    <label for="contact_phone" style="display:block;margin-bottom:7px;font-weight:600;">Téléphone</label>
                    <input id="contact_phone" name="contact_phone" maxlength="60" value="{{ old('contact_phone', $settings['contact_phone']) }}" placeholder="+228 00 00 00 00" style="width:100%;padding:12px;border:1px solid #d5ddd8;border-radius:6px;">
                </div>
                <div>
                    <label for="contact_email" style="display:block;margin-bottom:7px;font-weight:600;">E-mail de contact</label>
                    <input id="contact_email" name="contact_email" type="email" maxlength="255" value="{{ old('contact_email', $settings['contact_email']) }}" placeholder="contact@domaine.com" style="width:100%;padding:12px;border:1px solid #d5ddd8;border-radius:6px;">
                </div>
            </div>
            <div>
                <label for="contact_hours" style="display:block;margin-bottom:7px;font-weight:600;">Horaires d’ouverture</label>
                <input id="contact_hours" name="contact_hours" maxlength="160" value="{{ old('contact_hours', $settings['contact_hours']) }}" placeholder="Ex : Lun–Ven, 8h–18h" style="width:100%;padding:12px;border:1px solid #d5ddd8;border-radius:6px;">
            </div>
            <small style="color:#6b756f;">Les champs vides n’apparaissent pas sur la page Contact.</small>
        </fieldset>
        <div style="display:flex;gap:12px;align-items:center;">
            <button type="submit" style="width:fit-content;padding:12px 20px;border:0;border-radius:6px;background:#16201a;color:#fff;font-weight:700;cursor:pointer;">Enregistrer l’apparence</button>
            <a href="{{ route('admin.settings.export') }}" style="background:#2f3a33;color:#fff;border:0;padding:12px 20px;border-radius:6px;font-weight:700;cursor:pointer;text-decoration:none;">Exporter JSON</a>
        </div>
    </form>
    
    <form method="POST" action="{{ route('admin.settings.import') }}" enctype="multipart/form-data" style="margin-top:24px;padding:20px;background:var(--alt);border-radius:12px;border:1px solid var(--line);">
        @csrf
        <h3 style="margin:0 0 12px;font-size:16px;">Importer des paramètres</h3>
        <p style="margin:0 0 12px;font-size:13px;color:var(--muted);">Sélectionnez un fichier JSON exporté précédemment pour restaurer tous les paramètres.</p>
        <div>
            <label style="display:block;margin-bottom:8px;font-weight:600;">Fichier JSON</label>
            <input type="file" name="file" accept=".json" style="width:100%;padding:10px;border:1px solid var(--line);border-radius:6px;background:var(--bg);">
        </div>
        <button type="submit" style="margin-top:12px;background:#0a7a3f;color:#fff;border:0;padding:10px 20px;border-radius:6px;font-weight:700;cursor:pointer;">Importer</button>
    </form>
</div>
@endsection
