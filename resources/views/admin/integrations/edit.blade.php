@extends('admin.layout')

@section('title', 'Intégrations & API')

@section('content')
<div style="max-width:760px;">
    <h1 style="margin:0 0 8px;color:#16201a;">Intégrations &amp; services externes</h1>
    <p style="margin:0 0 24px;color:#6b756f;">
        Toutes les clés et adresses de services tiers se configurent ici — plus besoin de toucher aux fichiers <code>.env</code>.
    </p>

    @if(session('success'))
        <div style="padding:12px 16px;margin-bottom:16px;background:#e8f4ec;color:#1d6b3a;border-radius:8px;">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div role="alert" style="padding:12px 16px;margin-bottom:16px;background:#fdecee;color:#a21826;border-radius:8px;">
            @foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('admin.integrations.update') }}" style="display:grid;gap:22px;">
        @csrf
        @method('PUT')

        <fieldset style="border:1px solid var(--line);border-radius:12px;padding:22px;background:var(--paper);display:grid;gap:14px;">
            <legend style="padding:0 8px;font-weight:700;color:var(--ink);">Analytics &amp; mesure d’audience</legend>
            <p style="margin:0;font-size:13px;color:#6b756f;">Laissez vide pour désactiver. Google Tag Manager prioritaire sur GA4.</p>

            <div>
                <label for="gtm_id" style="display:block;margin-bottom:7px;font-weight:600;">Google Tag Manager — ID de conteneur</label>
                <input id="gtm_id" name="gtm_id" value="{{ old('gtm_id', $settings['gtm_id']) }}" placeholder="GTM-XXXXXXXXXX" style="width:100%;padding:12px;border:1px solid #d5ddd8;border-radius:6px;">
                <small style="display:block;margin-top:6px;color:#6b756f;">tagmanager.google.com → Admin → ID de conteneur (ex. GTM-PCJSL6R9).</small>
            </div>

            <div>
                <label for="analytics_ga_id" style="display:block;margin-bottom:7px;font-weight:600;">Google Analytics 4 — ID de mesure (optionnel si GTM)</label>
                <input id="analytics_ga_id" name="analytics_ga_id" value="{{ old('analytics_ga_id', $settings['analytics_ga_id']) }}" placeholder="G-XXXXXXXXXX" style="width:100%;padding:12px;border:1px solid #d5ddd8;border-radius:6px;">
                <small style="display:block;margin-top:6px;color:#6b756f;">analytics.google.com → Admin → Flux de données → ID de mesure.</small>
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:18px;">
                <div>
                    <label for="analytics_matomo_url" style="display:block;margin-bottom:7px;font-weight:600;">Matomo — URL</label>
                    <input id="analytics_matomo_url" name="analytics_matomo_url" type="url" value="{{ old('analytics_matomo_url', $settings['analytics_matomo_url']) }}" placeholder="https://stats.mondomaine.com" style="width:100%;padding:12px;border:1px solid #d5ddd8;border-radius:6px;">
                </div>
                <div>
                    <label for="analytics_matomo_id" style="display:block;margin-bottom:7px;font-weight:600;">Matomo — ID site</label>
                    <input id="analytics_matomo_id" name="analytics_matomo_id" value="{{ old('analytics_matomo_id', $settings['analytics_matomo_id']) }}" placeholder="1" style="width:100%;padding:12px;border:1px solid #d5ddd8;border-radius:6px;">
                </div>
            </div>
        </fieldset>

        <fieldset style="border:1px solid var(--line);border-radius:12px;padding:22px;background:var(--paper);display:grid;gap:14px;">
            <legend style="padding:0 8px;font-weight:700;color:var(--ink);">Intelligence artificielle</legend>
            <p style="margin:0;font-size:13px;color:#6b756f;">
                Pour la génération automatique de newsletters et de résumés. La clé est stockée chiffrée en base et n'est jamais affichée.
            </p>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:18px;">
                <div>
                    <label for="ai_provider" style="display:block;margin-bottom:7px;font-weight:600;">Fournisseur</label>
                    <select id="ai_provider" name="ai_provider" style="width:100%;padding:12px;border:1px solid #d5ddd8;border-radius:6px;">
                        <option value="" @selected(old('ai_provider', $settings['ai_provider']) === '')>— Non configuré —</option>
                        <option value="openai" @selected(old('ai_provider', $settings['ai_provider']) === 'openai')>OpenAI (GPT)</option>
                        <option value="mistral" @selected(old('ai_provider', $settings['ai_provider']) === 'mistral')>Mistral AI</option>
                        <option value="anthropic" @selected(old('ai_provider', $settings['ai_provider']) === 'anthropic')>Anthropic (Claude)</option>
                    </select>
                </div>
                <div>
                    <label for="ai_model" style="display:block;margin-bottom:7px;font-weight:600;">Modèle</label>
                    <input id="ai_model" name="ai_model" value="{{ old('ai_model', $settings['ai_model']) }}" placeholder="ex. mistral-small-latest, gpt-4o-mini" style="width:100%;padding:12px;border:1px solid #d5ddd8;border-radius:6px;">
                </div>
            </div>
            <div>
                <label for="ai_api_key" style="display:block;margin-bottom:7px;font-weight:600;">Clé API</label>
                <input id="ai_api_key" name="ai_api_key" type="password" value="" autocomplete="off"
                       placeholder="{{ $settings['ai_api_key_set'] ? '•••••••• (enregistrée — laisser vide pour ne pas changer)' : 'sk-… ou clé Mistral' }}"
                       style="width:100%;padding:12px;border:1px solid #d5ddd8;border-radius:6px;">
                @if($settings['ai_api_key_set'])
                    <label style="display:flex;align-items:center;gap:8px;margin-top:8px;font-size:13px;color:#6b756f;">
                        <input type="checkbox" name="ai_api_key_clear" value="1"> Supprimer la clé enregistrée
                    </label>
                @endif
            </div>
        </fieldset>

        <fieldset style="border:1px solid var(--line);border-radius:12px;padding:22px;background:var(--paper);display:grid;gap:14px;">
            <legend style="padding:0 8px;font-weight:700;color:var(--ink);">Protection anti-spam — Google reCAPTCHA</legend>
            <p style="margin:0;font-size:13px;color:#6b756f;">
                Case à cocher « Je ne suis pas un robot » sur le formulaire de contact. Créez les clés gratuites sur
                <a href="https://www.google.com/recaptcha/admin" target="_blank" rel="noopener">google.com/recaptcha</a>
                (type <strong>Case à cocher v2</strong>) en y ajoutant le domaine du site.
                Laissez la clé de site vide pour désactiver la protection.
            </p>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:18px;">
                <div>
                    <label for="recaptcha_site_key" style="display:block;margin-bottom:7px;font-weight:600;">Clé de site (publique)</label>
                    <input id="recaptcha_site_key" name="recaptcha_site_key" value="{{ old('recaptcha_site_key', $settings['recaptcha_site_key']) }}" placeholder="6L…" autocomplete="off" style="width:100%;padding:12px;border:1px solid #d5ddd8;border-radius:6px;">
                </div>
                <div>
                    <label for="recaptcha_secret_key" style="display:block;margin-bottom:7px;font-weight:600;">Clé secrète</label>
                    <input id="recaptcha_secret_key" name="recaptcha_secret_key" type="password" value="" autocomplete="off"
                           placeholder="{{ $settings['recaptcha_secret_key_set'] ? '•••••••• (enregistrée — laisser vide pour ne pas changer)' : '6L…' }}"
                           style="width:100%;padding:12px;border:1px solid #d5ddd8;border-radius:6px;">
                    @if($settings['recaptcha_secret_key_set'])
                        <label style="display:flex;align-items:center;gap:8px;margin-top:8px;font-size:13px;color:#6b756f;">
                            <input type="checkbox" name="recaptcha_secret_key_clear" value="1"> Supprimer la clé enregistrée
                        </label>
                    @endif
                </div>
            </div>
        </fieldset>

        <fieldset style="border:1px solid var(--line);border-radius:12px;padding:22px;background:var(--paper);display:grid;gap:14px;">
            <legend style="padding:0 8px;font-weight:700;color:var(--ink);">Scores football en direct — API-Sports</legend>
            <p style="margin:0;font-size:13px;color:#6b756f;">
                Affiche les matchs en direct et du jour sur la page <a href="{{ url('/scores') }}">/scores</a> et en accueil.
                Clé gratuite sur <a href="https://dashboard.api-football.com/register" target="_blank" rel="noopener">api-football.com</a>
                (offre gratuite : 100 requêtes/jour, toutes compétitions). La clé est stockée en base et jamais affichée.
                Laissez vide pour désactiver la section.
            </p>
            <div>
                <label for="sports_api_key" style="display:block;margin-bottom:7px;font-weight:600;">Clé API</label>
                <input id="sports_api_key" name="sports_api_key" type="password" value="" autocomplete="off"
                       placeholder="{{ $settings['sports_api_key_set'] ? '•••••••• (enregistrée — laisser vide pour ne pas changer)' : 'Clé API-Sports…' }}"
                       style="width:100%;padding:12px;border:1px solid #d5ddd8;border-radius:6px;">
                @if($settings['sports_api_key_set'])
                    <label style="display:flex;align-items:center;gap:8px;margin-top:8px;font-size:13px;color:#6b756f;">
                        <input type="checkbox" name="sports_api_key_clear" value="1"> Supprimer la clé enregistrée
                    </label>
                @endif
            </div>
        </fieldset>

        <fieldset style="border:1px solid var(--line);border-radius:12px;padding:22px;background:var(--paper);display:grid;gap:14px;">
            <legend style="padding:0 8px;font-weight:700;color:var(--ink);">Google AdSense — Publicités</legend>
            <p style="margin:0;font-size:13px;color:#6b756f;">
                Affiche les publicités Google AdSense sur le site. Activez le service sur
                <a href="https://adsense.google.com" target="_blank" rel="noopener">adsense.google.com</a>
                puis collez les codes ci-dessous. Laissez vide pour désactiver.
            </p>
            <div>
                <label style="display:flex;align-items:center;gap:8px;margin-bottom:7px;font-weight:600;">
                    <input type="checkbox" name="adsense_enabled" value="1" @checked(old('adsense_enabled', $settings['adsense_enabled']) === '1')>
                    Activer les publicités AdSense
                </label>
            </div>
            <div>
                <label for="adsense_global_code" style="display:block;margin-bottom:7px;font-weight:600;">Code global (script &lt;head&gt;)</label>
                <textarea id="adsense_global_code" name="adsense_global_code" rows="4" placeholder="&lt;script async src=&quot;https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-XXXXXXXXXXXXXXX&quot; crossorigin=&quot;anonymous&quot;&gt;&lt;/script&gt;" style="width:100%;padding:12px;border:1px solid #d5ddd8;border-radius:6px;font-family:monospace;font-size:12px;">{{ old('adsense_global_code', $settings['adsense_global_code']) }}</textarea>
                <small style="display:block;margin-top:6px;color:#6b756f;">Le script principal à insérer dans le &lt;head&gt; de toutes les pages.</small>
            </div>
            <div>
                <label for="adsense_header_ad" style="display:block;margin-bottom:7px;font-weight:600;">Publicité en-tête (bannière horizontale)</label>
                <textarea id="adsense_header_ad" name="adsense_header_ad" rows="3" placeholder="&lt;ins class=&quot;adsbygoogle&quot; style=&quot;display:block&quot; data-ad-client=&quot;ca-pub-XXXXXXXXXXXXXXX&quot; data-ad-slot=&quot;XXXXXXXXXX&quot; data-ad-format=&quot;horizontal&quot;&gt;&lt;/ins&gt;" style="width:100%;padding:12px;border:1px solid #d5ddd8;border-radius:6px;font-family:monospace;font-size:12px;">{{ old('adsense_header_ad', $settings['adsense_header_ad']) }}</textarea>
            </div>
            <div>
                <label for="adsense_article_ad" style="display:block;margin-bottom:7px;font-weight:600;">Publicité dans les articles</label>
                <textarea id="adsense_article_ad" name="adsense_article_ad" rows="3" placeholder="&lt;ins class=&quot;adsbygoogle&quot; style=&quot;display:block&quot; data-ad-client=&quot;ca-pub-XXXXXXXXXXXXXXX&quot; data-ad-slot=&quot;XXXXXXXXXX&quot;&gt;&lt;/ins&gt;" style="width:100%;padding:12px;border:1px solid #d5ddd8;border-radius:6px;font-family:monospace;font-size:12px;">{{ old('adsense_article_ad', $settings['adsense_article_ad']) }}</textarea>
            </div>
            <div>
                <label for="adsense_sidebar_ad" style="display:block;margin-bottom:7px;font-weight:600;">Publicité sidebar (verticale)</label>
                <textarea id="adsense_sidebar_ad" name="adsense_sidebar_ad" rows="3" placeholder="&lt;ins class=&quot;adsbygoogle&quot; style=&quot;display:block&quot; data-ad-client=&quot;ca-pub-XXXXXXXXXXXXXXX&quot; data-ad-slot=&quot;XXXXXXXXXX&quot; data-ad-format=&quot;vertical&quot;&gt;&lt;/ins&gt;" style="width:100%;padding:12px;border:1px solid #d5ddd8;border-radius:6px;font-family:monospace;font-size:12px;">{{ old('adsense_sidebar_ad', $settings['adsense_sidebar_ad']) }}</textarea>
            </div>
            <div>
                <label for="adsense_footer_ad" style="display:block;margin-bottom:7px;font-weight:600;">Publicité pied de page</label>
                <textarea id="adsense_footer_ad" name="adsense_footer_ad" rows="3" placeholder="&lt;ins class=&quot;adsbygoogle&quot; style=&quot;display:block&quot; data-ad-client=&quot;ca-pub-XXXXXXXXXXXXXXX&quot; data-ad-slot=&quot;XXXXXXXXXX&quot;&gt;&lt;/ins&gt;" style="width:100%;padding:12px;border:1px solid #d5ddd8;border-radius:6px;font-family:monospace;font-size:12px;">{{ old('adsense_footer_ad', $settings['adsense_footer_ad']) }}</textarea>
            </div>
            <div>
                <label for="adsense_ads_txt" style="display:block;margin-bottom:7px;font-weight:600;">Fichier ads.txt (méthode alternative de validation)</label>
                <textarea id="adsense_ads_txt" name="adsense_ads_txt" rows="2" placeholder="google.com, pub-2637986500380452, DIRECT, f08c47fec0942fa0" style="width:100%;padding:12px;border:1px solid #d5ddd8;border-radius:6px;font-family:monospace;font-size:12px;">{{ old('adsense_ads_txt', $settings['adsense_ads_txt']) }}</textarea>
                <small style="display:block;margin-top:6px;color:#6b756f;">Si vous avez créé un fichier ads.txt, colle son contenu ici. Le fichier sera servi automatiquement à https://lepatriote.info/ads.txt</small>
            </div>
            <div>
                <label for="adsense_meta_tag" style="display:block;margin-bottom:7px;font-weight:600;">Balise meta (méthode alternative de validation)</label>
                <input id="adsense_meta_tag" name="adsense_meta_tag" value="{{ old('adsense_meta_tag', $settings['adsense_meta_tag']) }}" placeholder='<meta name="google-adsense-account" content="ca-pub-2637986500380452">' style="width:100%;padding:12px;border:1px solid #d5ddd8;border-radius:6px;font-family:monospace;font-size:12px;">
                <small style="display:block;margin-top:6px;color:#6b756f;">La balise meta sera insérée dans le &lt;head&gt; de toutes les pages comme alternative de validation.</small>
            </div>
        </fieldset>

        <fieldset style="border:1px solid var(--line);border-radius:12px;padding:22px;background:var(--paper);display:grid;gap:14px;">
            <legend style="padding:0 8px;font-weight:700;color:var(--ink);">Réseaux sociaux</legend>
            <p style="margin:0;font-size:13px;color:#6b756f;">
                Ces URLs alimentent les balises <code>sameAs</code> du site (SEO) et peuvent être affichées via
                <a href="{{ route('admin.footer-links.index') }}">Liens du footer</a>.
            </p>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;">
                @foreach($socialNetworks as $key => $label)
                    <div>
                        <label for="{{ $key }}" style="display:block;margin-bottom:7px;font-weight:600;">{{ $label }}</label>
                        <input id="{{ $key }}" name="{{ $key }}" type="url" value="{{ old($key, $settings[$key]) }}" placeholder="https://…" style="width:100%;padding:12px;border:1px solid #d5ddd8;border-radius:6px;">
                    </div>
                @endforeach
            </div>
        </fieldset>

        <fieldset style="border:1px solid var(--line);border-radius:12px;padding:22px;background:var(--paper);display:grid;gap:10px;">
            <legend style="padding:0 8px;font-weight:700;color:var(--ink);">Autres services</legend>
            <p style="margin:0;font-size:13px;color:#6b756f;">
                <strong>Brevo</strong> (e-mails, clé SMTP + clé API) →
                <a href="{{ route('admin.emails.edit') }}">page E-mails (SMTP)</a>.
                <strong>Liens du footer</strong> → <a href="{{ route('admin.footer-links.index') }}">page dédiée</a>.
            </p>
        </fieldset>

        <div style="display:flex;gap:12px;align-items:center;">
            <button type="submit" style="background:#16201a;color:#fff;border:0;padding:12px 26px;border-radius:6px;font-weight:700;cursor:pointer;">Enregistrer</button>
            <a href="{{ route('admin.integrations.export') }}" style="background:#2f3a33;color:#fff;border:0;padding:12px 20px;border-radius:6px;font-weight:700;cursor:pointer;text-decoration:none;">Exporter JSON</a>
        </div>
    </form>
    
    <form method="POST" action="{{ route('admin.integrations.import') }}" enctype="multipart/form-data" style="margin-top:24px;padding:20px;background:var(--alt);border-radius:12px;border:1px solid var(--line);">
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
