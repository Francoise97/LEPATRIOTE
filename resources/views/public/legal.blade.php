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
        @media (max-width: 560px) { .container { width: calc(100% - 28px); } main { padding-top: 20px; } .page-heading, .legal-body { padding: 19px; } }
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
                <h2>Données collectées</h2>
                <p>Dans le cadre de son fonctionnement, {{ config('site.name') }} collecte les données suivantes :</p>
                <ul>
                    <li><strong>Newsletter :</strong> votre adresse e-mail, pour vous envoyer nos newsletters.</li>
                    <li><strong>Commentaires :</strong> votre nom et votre adresse e-mail (non publiée), pour modérer et répondre à vos commentaires.</li>
                    <li><strong>Formulaire de contact :</strong> votre nom, e-mail et message, pour vous répondre.</li>
                    <li><strong>Offres d’emploi :</strong> les informations fournies par les recruteurs pour publier et modérer les annonces.</li>
                    <li><strong>Données techniques :</strong> journaux de connexion anonymes (adresse IP, navigateur, pages consultées) à des fins de sécurité et de mesure d’audience.</li>
                </ul>

                <h2>Utilisation des données</h2>
                <p>Vos données sont utilisées exclusivement pour : publier les contenus que vous soumettez, répondre à vos messages, envoyer la newsletter (avec votre consentement) et assurer la sécurité du site. Elles ne sont ni vendues ni partagées avec des tiers à des fins commerciales.</p>

                <h2>Vos droits</h2>
                <p>Conformément à la réglementation applicable en matière de protection des données personnelles, vous disposez d’un droit d’accès, de rectification, d’opposition et de suppression de vos données. Pour l’exercer, contactez-nous via le <a href="{{ route('contact') }}">formulaire de contact</a>.</p>

                <h2>Cookies</h2>
                <p>Le site utilise des cookies techniques nécessaires à son fonctionnement (session, sécurité) et, le cas échéant, des cookies de mesure d’audience. Vous pouvez configurer votre navigateur pour refuser les cookies ; certaines fonctionnalités pourraient alors être limitées.</p>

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
