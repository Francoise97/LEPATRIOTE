<!DOCTYPE html>
<html lang="{{ str_replace("_", "-", app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @php
        $titles = [
            'mentions-legales' => 'Mentions légales',
            'confidentialite' => 'Politique de confidentialité',
            'cgu' => "Conditions d'utilisation",
        ];
        $seoTitle = $titles[$page].' — '.config('site.name');
        $seoDescription = $titles[$page].' — '.config('site.name').'.';
    @endphp
    @include('public.partials.seo')
    <style>
        @include('public.partials.chrome-styles')
        :root {
            color-scheme: light;
            --green: #0a7a3f;
            --green-dark: #075c30;
            --green-soft: #eaf4ee;
            --green-deep: #0f2a1c;
            --red: #c8202f;
            --red-dark: #a21826;
            --ink: #16201a;
            --muted: #6b756f;
            --line: #e4e8e5;
            --paper: #fff;
            --navy: var(--ink);
            --navy-deep: var(--green-deep);
            --serif: 'Merriweather', Georgia, 'Times New Roman', serif;
            --sans: 'Source Sans 3', Arial, sans-serif;
        }
        * { box-sizing: border-box; }
        body { margin: 0; background: var(--paper); color: var(--ink); font-family: var(--sans); }
        a { color: inherit; }
        .container { width: min(820px, calc(100% - 40px)); margin: 0 auto; }
        main { padding: 28px 0 52px; }
        .back-link { display: inline-block; margin-bottom: 20px; color: var(--navy); font-size: 12px; font-weight: 700; text-decoration: none; }
        .back-link:hover { color: var(--red); }
        .page-heading { margin-bottom: 26px; padding: 26px 30px; border-left: 4px solid var(--green); border-radius: 20px; background: rgba(255,255,255,.74); -webkit-backdrop-filter: blur(8px); backdrop-filter: blur(8px); box-shadow: 0 10px 30px rgba(16,32,24,.07); }
        .page-heading p { margin: 0 0 8px; color: var(--red); font-size: 10px; font-weight: 700; letter-spacing: .16em; text-transform: uppercase; }
        .page-heading h1 { margin: 0; color: var(--navy); font: 700 clamp(30px, 5vw, 42px) var(--serif); }
        .legal-body { padding: 30px; border: 1px solid rgba(16,32,24,.07); border-radius: 20px; background: rgba(255,255,255,.74); -webkit-backdrop-filter: blur(8px); backdrop-filter: blur(8px); box-shadow: 0 10px 30px rgba(16,32,24,.07); }
        .legal-body h2 { margin: 26px 0 10px; color: var(--navy); font: 700 20px var(--serif); }
        .legal-body h2:first-child { margin-top: 0; }
        .legal-body p, .legal-body li { color: #3a453e; font-size: 14.5px; line-height: 1.75; }
        .legal-body ul { padding-left: 22px; }
        .legal-body a { color: var(--green); }
        .legal-body strong { color: var(--ink); }
        .legal-nav { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 22px; }
        .legal-nav a { padding: 8px 16px; border: 1.5px solid var(--line); border-radius: 999px; font-size: 13px; font-weight: 600; text-decoration: none; }
        .legal-nav a.active, .legal-nav a:hover { border-color: var(--green); color: var(--green); }
        @media (max-width: 560px) {
            .container { width: calc(100% - 20px); max-width: 100%; }
            main { padding: 20px 0 40px; }
            .page-heading, .legal-body { padding: 16px; }
            .page-heading h1 { font-size: 24px; word-wrap: break-word; overflow-wrap: break-word; }
            .legal-body p, .legal-body li { font-size: 14px; }
            .legal-nav a { font-size: 12px; padding: 6px 12px; }
        }
        @media (max-width: 380px) {
            .page-heading h1 { font-size: 20px; }
            .legal-body h2 { font-size: 17px; }
        }
    </style>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@700;900&family=Source+Sans+3:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body>
        @include('public.partials.header')

    <main class="container" id="contenu">
        <a href="{{ route('home') }}" class="back-link"><span class="material-icons" aria-hidden="true" style="font-size:16px;vertical-align:-3px;">arrow_back</span> Retour à l’accueil</a>
        <header class="page-heading">
            <p>Informations légales</p>
            <h1>{{ $titles[$page] }}</h1>
        </header>

        <nav class="legal-nav" aria-label="Pages légales">
            <a href="{{ route('legal.mentions') }}" class="{{ $page === 'mentions-legales' ? 'active' : '' }}">Mentions légales</a>
            <a href="{{ route('legal.confidentialite') }}" class="{{ $page === 'confidentialite' ? 'active' : '' }}">Confidentialité</a>
            <a href="{{ route('legal.cgu') }}" class="{{ $page === 'cgu' ? 'active' : '' }}">Conditions d’utilisation</a>
        </nav>

        <article class="legal-body">
            @if($page === 'mentions-legales')
                <h2>Éditeur du site</h2>
                <p><strong>{{ $legalInfo['publisher'] ?: config('site.name') }}</strong> est un média d’information en ligne couvrant l’actualité nationale, régionale et internationale.</p>
                <p>
                    @if($legalInfo['director'])Directeur de la publication : {{ $legalInfo['director'] }}.<br>@endif
                    @if($legalInfo['address'])Adresse : {{ $legalInfo['address'] }}.<br>@endif
                    Hébergement : {{ $legalInfo['host'] ?: 'infrastructure du site '.config('site.name') }}.<br>
                    Contact :
                    @if($legalInfo['email'])<a href="mailto:{{ $legalInfo['email'] }}">{{ $legalInfo['email'] }}</a> — @endif
                    <a href="{{ route('contact') }}">formulaire de contact</a>.
                </p>

                <h2>Propriété intellectuelle</h2>
                <p>L’ensemble des contenus publiés sur ce site (textes, photographies, vidéos, infographies, podcasts) est protégé par le droit de la propriété intellectuelle. Toute reproduction, représentation ou diffusion, totale ou partielle, sans autorisation préalable écrite de la rédaction est interdite, sauf pour un usage strictement personnel et privé.</p>
                <p>Les articles reprenant des dépêches d’agence ou des communiqués sont publiés avec mention de leur source. Les photographies non libres de droits sont publiées à des fins d’information et de commentaire.</p>

                <h2>Responsabilité éditoriale</h2>
                <p>La rédaction s’efforce d’assurer l’exactitude des informations publiées. Toutefois, {{ config('site.name') }} ne saurait être tenu responsable des erreurs, omissions ou dommages directs ou indirects résultant de l’utilisation du site ou des informations qui y figurent.</p>
                <p>Les contenus publiés par les lecteurs (commentaires) n’engagent que leurs auteurs. Ils sont modérés avant publication.</p>

                <h2>Droit de réponse</h2>
                <p>Toute personne mentionnée dans un article et souhaitant exercer son droit de réponse peut le faire via le <a href="{{ route('contact') }}">formulaire de contact</a>. Les demandes seront traitées dans les meilleurs délais.</p>

            @elseif($page === 'confidentialite')
                <p><em>Dernière mise à jour : {{ now()->format('d/m/Y') }}. La présente politique décrit comment {{ config('site.name') }} collecte, utilise et protège vos données personnelles, conformément à la réglementation applicable en matière de protection des données.</em></p>

                <h2>1. Responsable du traitement</h2>
                <p>Le responsable de vos données personnelles est <strong>{{ $legalInfo['publisher'] ?: config('site.name') }}</strong>, éditeur du site.
                @if($legalInfo['address'])<br>Adresse : {{ $legalInfo['address'] }}.@endif
                @if($legalInfo['email'])<br>Contact vie privée : <a href="mailto:{{ $legalInfo['email'] }}">{{ $legalInfo['email'] }}</a>.@endif
                @if(!$legalInfo['email'])<br>Contact vie privée : via le <a href="{{ route('contact') }}">formulaire de contact</a>.@endif
                </p>

                <h2>2. Données personnelles collectées</h2>
                <p>Nous collectons uniquement les données nécessaires au fonctionnement du site et aux services que vous utilisez :</p>
                <ul>
                    <li><strong>Newsletter :</strong> votre adresse e-mail, votre consentement à recevoir nos envois, la date d’inscription et le statut de confirmation (double opt-in).</li>
                    <li><strong>Commentaires :</strong> votre nom (public), votre adresse e-mail (jamais affichée), le contenu de votre commentaire et son statut de modération.</li>
                    <li><strong>Formulaire de contact :</strong> votre nom, votre adresse e-mail et le contenu de votre message.</li>
                    <li><strong>Soumission d’offre d’emploi :</strong> les informations fournies par le recruteur (organisme, contact, contenu de l’annonce).</li>
                    <li><strong>Compte utilisateur (rédaction) :</strong> nom, adresse e-mail et préférences de compte. L’activation de la double authentification ajoute un secret TOTP stocké de façon chiffrée.</li>
                    <li><strong>Données techniques :</strong> journaux de connexion anonymisés (adresse IP tronquée, navigateur, pages consultées, date), cookies techniques de session et, avec votre consentement, des cookies de mesure d’audience.</li>
                </ul>
                <p>Nous ne collectons pas de données sensibles (santé, opinions politiques, origines ethniques, etc.) et ne demandons pas de données de paiement sur ce site.</p>

                <h2>3. Finalités et bases légales</h2>
                <ul>
                    <li><strong>Publier les contenus que vous soumettez</strong> (commentaires, offres, messages) — exécution du service demandé.</li>
                    <li><strong>Vous répondre</strong> via le formulaire de contact ou les commentaires — intérêt légitime à traiter vos demandes.</li>
                    <li><strong>Envoyer la newsletter</strong> — votre consentement libre, spécifique et révocable à tout moment via le lien de désinscription présent dans chaque e-mail.</li>
                    <li><strong>Mesurer l’audience</strong> (Google Analytics ou Matomo) — votre consentement, recueilli via la bannière de cookies.</li>
                    <li><strong>Sécuriser le site</strong> (anti-spam reCAPTCHA, protection des formulaires, journaux techniques) — intérêt légitime.</li>
                    <li><strong>Respecter nos obligations légales</strong> (traçabilité des contenus, conservation des journaux).</li>
                </ul>

                <h2>4. Cookies et traceurs</h2>
                <p>Le site utilise deux catégories de cookies :</p>
                <ul>
                    <li><strong>Cookies strictement nécessaires</strong> (toujours actifs, non désactivables) : session de connexion, jeton de sécurité CSRF, souvenir de vos préférences de cookies et de thème.</li>
                    <li><strong>Cookies de mesure d’audience</strong> (uniquement si vous cliquez « Tout accepter » dans la bannière) : Google Analytics 4 et/ou Matomo — statistiques de visites anonymisées ou pseudonymisées.</li>
                </ul>
                <p>La bannière s’affiche lors de votre première visite. Votre choix est conservé 12 mois dans votre navigateur (cookie local). Vous pouvez le modifier à tout moment via le lien « Cookies » en bas de chaque page.</p>

                <h2>5. Durées de conservation</h2>
                <ul>
                    <li><strong>Newsletter :</strong> jusqu’à votre désinscription ou demande de suppression.</li>
                    <li><strong>Commentaires refusés :</strong> purgés automatiquement après 30 jours.</li>
                    <li><strong>Messages de contact :</strong> 24 mois après traitement.</li>
                    <li><strong>Offres d’emploi expirées :</strong> conservées 12 mois à des fins de statistiques, puis anonymisées.</li>
                    <li><strong>Journaux techniques :</strong> 12 mois maximum.</li>
                    <li><strong>Comptes utilisateurs :</strong> pendant la durée de votre collaboration avec la rédaction.</li>
                </ul>

                <h2>6. Destinataires et sous-traitants</h2>
                <p>Vos données peuvent être traitées par les prestataires suivants, strictement nécessaires au service :</p>
                <ul>
                    <li><strong>Brevo</strong> — envoi des e-mails transactionnels et de la newsletter (serveurs situés dans l’Union européenne).</li>
                    <li><strong>Google reCAPTCHA</strong> — protection anti-spam des formulaires (données transmises à Google pour vérification).</li>
                    <li><strong>Google Analytics / Matomo</strong> — mesure d’audience, uniquement avec votre consentement.</li>
                    <li><strong>API-Sports</strong> — scores sportifs affichés sur le site (aucune donnée personnelle n’est transmise).</li>
                    <li><strong>Hébergeur du site</strong> — hébergement technique des données.</li>
                </ul>
                <p>Nous ne vendons jamais vos données et ne les partageons pas à des fins publicitaires ou commerciales avec des tiers.</p>

                <h2>7. Vos droits</h2>
                <p>Vous disposez des droits suivants sur vos données personnelles :</p>
                <ul>
                    <li><strong>Droit d’accès</strong> : obtenir une copie des données vous concernant.</li>
                    <li><strong>Droit de rectification</strong> : corriger des données inexactes ou incomplètes.</li>
                    <li><strong>Droit à l’effacement</strong> : demander la suppression de vos données (« droit à l’oubli »).</li>
                    <li><strong>Droit d’opposition</strong> : vous opposer au traitement de vos données, y compris à des fins de prospection.</li>
                    <li><strong>Droit à la portabilité</strong> : recevoir vos données dans un format structuré.</li>
                    <li><strong>Droit de retirer votre consentement</strong> à tout moment (newsletter, cookies) sans que cela affecte la licéité des traitements antérieurs.</li>
                </ul>
                <p>Pour exercer ces droits, écrivez-nous via le <a href="{{ route('contact') }}">formulaire de contact</a>. Nous répondons sous 30 jours. Vous pouvez également introduire une réclamation auprès de l’autorité de protection des données de votre pays (en France : la CNIL — cnil.fr).</p>

                <h2>8. Sécurité</h2>
                <p>Nous mettons en œuvre les mesures techniques et organisationnelles appropriées : chiffrement des mots de passe, HTTPS, protection CSRF, limitation des tentatives de connexion, stockage masqué des clés API, sauvegardes régulières de la base de données.</p>

                <h2>9. Mineurs</h2>
                <p>Le site n’est pas destiné aux enfants de moins de 15 ans. Nous ne collectons pas sciemment de données concernant des mineurs ; si vous pensez qu’un mineur nous a transmis des données, contactez-nous pour les supprimer.</p>

                <h2>10. Modifications</h2>
                <p>Nous pouvons mettre à jour la présente politique pour refléter l’évolution du site ou de la réglementation. La version en vigueur est celle publiée sur cette page, avec sa date de mise à jour. En cas de modification substantielle, une notification sera visible sur le site.</p>

            @else
                <h2>Objet</h2>
                <p>Les présentes conditions d’utilisation régissent l’accès et l’utilisation du site {{ config('site.name') }}. En naviguant sur ce site, vous acceptez les présentes conditions.</p>

                <h2>Contenus et publications</h2>
                <p>Les articles, analyses, pronostics et offres publiés sur le site sont fournis à titre informatif. Les pronostics sportifs sont des estimations éditoriales et ne constituent ni un conseil en investissement ni une garantie de résultat.</p>
                <p>Les offres d’emploi, stages, bourses et appels d’offres sont publiées sous la responsabilité de leurs annonceurs. {{ config('site.name') }} met en œuvre une vérification éditoriale mais ne garantit ni l’exactitude des informations ni l’aboutissement des candidatures.</p>

                <h2>Commentaires</h2>
                <p>En publiant un commentaire, vous garantissez détenir les droits sur le contenu soumis et accepter qu’il soit modéré avant publication. Sont interdits : les propos diffamatoires, les incitations à la haine, le spam, les contenus commerciaux non sollicités et toute information illégale. La rédaction peut supprimer tout commentaire enfreignant ces règles.</p>

                <h2>Liens externes</h2>
                <p>Le site peut contenir des liens vers des sites tiers. {{ config('site.name') }} n’exerce aucun contrôle sur leur contenu et décline toute responsabilité quant aux informations qui y figurent.</p>

                <h2>Propriété et reproduction</h2>
                <p>Toute reproduction des contenus du site sans autorisation écrite est interdite (voir <a href="{{ route('legal.mentions') }}">Mentions légales</a>).</p>

                <h2>Modification des conditions</h2>
                <p>{{ config('site.name') }} se réserve le droit de modifier les présentes conditions à tout moment. La version en vigueur est celle publiée sur cette page.</p>
            @endif
        </article>
    </main>

        @include('public.partials.footer')

</body>
</html>
