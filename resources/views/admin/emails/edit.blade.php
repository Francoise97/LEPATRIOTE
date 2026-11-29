@extends('admin.layout')

@section('title', 'Configuration e-mail')

@section('content')
<div style="max-width:760px;">
    <h1 style="margin:0 0 8px;color:#16201a;">E-mails &amp; Newsletter</h1>
    <p style="margin:0 0 24px;color:#6b756f;">
        Configuration SMTP pour les alertes de modération, la newsletter et les e-mails transactionnels.
        Pour <strong>Brevo</strong> : hôte <code>smtp-relay.brevo.com</code>, port <code>587</code>,
        identifiant = votre e-mail Brevo, mot de passe = votre <strong>clé SMTP</strong> (SMTP &amp; API → onglet SMTP).
    </p>

    @if(session('success'))
        <div style="padding:12px 16px;margin-bottom:16px;background:#e8f4ec;color:#1d6b3a;border-radius:8px;">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div role="alert" style="padding:12px 16px;margin-bottom:16px;background:#fdecee;color:#a21826;border-radius:8px;">{{ session('error') }}</div>
    @endif

    <form method="POST" action="{{ route('admin.emails.update') }}" style="display:grid;gap:18px;padding:26px;background:#fff;border:1px solid #e9e7e1;border-radius:12px;">
        @csrf
        @method('PUT')

        <div>
            <label for="mail_mailer" style="display:block;margin-bottom:7px;font-weight:700;">Transport</label>
            <select id="mail_mailer" name="mail_mailer" style="width:100%;padding:12px;border:1px solid #d5ddd8;border-radius:6px;">
                <option value="log" @selected(old('mail_mailer', $settings['mail_mailer']) === 'log')>Journal (log) — développement, aucun envoi réel</option>
                <option value="smtp" @selected(old('mail_mailer', $settings['mail_mailer']) === 'smtp')>SMTP — Brevo, OVH, Gmail…</option>
            </select>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:18px;">
            <div>
                <label for="mail_host" style="display:block;margin-bottom:7px;font-weight:700;">Hôte SMTP</label>
                <input id="mail_host" name="mail_host" value="{{ old('mail_host', $settings['mail_host']) }}" placeholder="smtp-relay.brevo.com" style="width:100%;padding:12px;border:1px solid #d5ddd8;border-radius:6px;">
            </div>
            <div>
                <label for="mail_port" style="display:block;margin-bottom:7px;font-weight:700;">Port</label>
                <input id="mail_port" name="mail_port" type="number" min="1" max="65535" value="{{ old('mail_port', $settings['mail_port']) }}" placeholder="587" style="width:100%;padding:12px;border:1px solid #d5ddd8;border-radius:6px;">
            </div>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:18px;">
            <div>
                <label for="mail_username" style="display:block;margin-bottom:7px;font-weight:700;">Identifiant SMTP</label>
                <input id="mail_username" name="mail_username" value="{{ old('mail_username', $settings['mail_username']) }}" placeholder="votre@email.com" autocomplete="off" style="width:100%;padding:12px;border:1px solid #d5ddd8;border-radius:6px;">
            </div>
            <div>
                <label for="mail_password" style="display:block;margin-bottom:7px;font-weight:700;">Mot de passe / clé SMTP</label>
                <input id="mail_password" name="mail_password" type="password" value="" placeholder="{{ $hasPassword ? '•••••••• (enregistré — laisser vide pour ne pas changer)' : 'Clé SMTP Brevo ou mot de passe' }}" autocomplete="new-password" style="width:100%;padding:12px;border:1px solid #d5ddd8;border-radius:6px;">
            </div>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:18px;">
            <div>
                <label for="mail_encryption" style="display:block;margin-bottom:7px;font-weight:700;">Chiffrement</label>
                <select id="mail_encryption" name="mail_encryption" style="width:100%;padding:12px;border:1px solid #d5ddd8;border-radius:6px;">
                    <option value="tls" @selected(old('mail_encryption', $settings['mail_encryption']) === 'tls')>TLS (recommandé, port 587)</option>
                    <option value="ssl" @selected(old('mail_encryption', $settings['mail_encryption']) === 'ssl')>SSL (port 465)</option>
                    <option value="null" @selected(old('mail_encryption', $settings['mail_encryption']) === 'null')>Aucun</option>
                </select>
            </div>
            <div>
                <label for="mail_from_name" style="display:block;margin-bottom:7px;font-weight:700;">Nom d’expéditeur</label>
                <input id="mail_from_name" name="mail_from_name" required value="{{ old('mail_from_name', $settings['mail_from_name']) }}" style="width:100%;padding:12px;border:1px solid #d5ddd8;border-radius:6px;">
            </div>
        </div>

        <div>
            <label for="mail_from_address" style="display:block;margin-bottom:7px;font-weight:700;">Adresse d’expédition</label>
            <input id="mail_from_address" name="mail_from_address" type="email" required value="{{ old('mail_from_address', $settings['mail_from_address']) }}" placeholder="newsletter@votre-domaine.com" style="width:100%;padding:12px;border:1px solid #d5ddd8;border-radius:6px;">
            <small style="display:block;margin-top:6px;color:#6b756f;">Doit être une adresse/domain vérifié chez Brevo pour une bonne délivrabilité.</small>
        </div>

        <fieldset style="border:1px solid #e9e7e1;border-radius:12px;padding:20px;display:grid;gap:14px;">
            <legend style="padding:0 8px;font-weight:700;color:#16201a;">API Brevo (automation &amp; campagnes)</legend>
            <p style="margin:0;font-size:13px;color:#6b756f;">
                Clé <code>v3.api-key</code> depuis Brevo → SMTP &amp; API → onglet API. Utilisée par les commandes
                <code>newsletter:brevo-sync</code> et <code>newsletter:brevo-send</code> pour automatiser les envois.
            </p>
            <div>
                <label for="brevo_api_key" style="display:block;margin-bottom:7px;font-weight:600;">Clé API Brevo</label>
                <input id="brevo_api_key" name="brevo_api_key" type="password" value="" autocomplete="off"
                       placeholder="{{ $hasBrevoKey ? '•••••••• (enregistrée — laisser vide pour ne pas changer)' : 'xkeysib-…' }}"
                       style="width:100%;padding:12px;border:1px solid #d5ddd8;border-radius:6px;">
            </div>
        </fieldset>

        <div style="display:flex;gap:12px;">
            <button type="submit" style="background:#16201a;color:#fff;border:0;padding:12px 26px;border-radius:6px;font-weight:700;cursor:pointer;">Enregistrer</button>
        </div>
    </form>

    <form method="POST" action="{{ route('admin.emails.test') }}" style="display:grid;gap:14px;margin-top:24px;padding:26px;background:#fff;border:1px solid #e9e7e1;border-radius:12px;">
        @csrf
        <h2 style="margin:0;font-size:16px;color:#16201a;">Envoyer un e-mail de test</h2>
        <p style="margin:0;color:#6b756f;font-size:13px;">Vérifie que la configuration ci-dessus fonctionne réellement (après enregistrement).</p>
        <div style="display:flex;gap:10px;flex-wrap:wrap;">
            <input type="email" name="test_email" required value="{{ auth()->user()->email }}" placeholder="votre@email.com" style="flex:1;min-width:220px;padding:12px;border:1px solid #d5ddd8;border-radius:6px;">
            <button type="submit" style="background:#0a7a3f;color:#fff;border:0;padding:12px 22px;border-radius:6px;font-weight:700;cursor:pointer;">Tester</button>
        </div>
    </form>
</div>
@endsection
