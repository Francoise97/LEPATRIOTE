@extends('admin.layout')

@section('title', 'Centre d’aide')

@section('content')
<style>
.help-doc { max-width: 960px; }
.help-doc h1 { margin: 0 0 6px; color: #16201a; }
.help-doc .intro { color: #6b756f; margin: 0 0 22px; font-size: 14px; }
.help-toc { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 30px; }
.help-toc a { padding: 7px 14px; border: 1px solid #e4e8e5; border-radius: 999px; background: #fff; color: #16201a; font-size: 12.5px; font-weight: 600; text-decoration: none; transition: all .2s; }
.help-toc a:hover { border-color: #0a7a3f; color: #0a7a3f; }

.guide { margin-bottom: 34px; scroll-margin-top: 90px; }
.guide > h2 { display: flex; align-items: center; gap: 12px; margin: 0 0 6px; padding-bottom: 12px; border-bottom: 2px solid #e4e8e5; color: #16201a; font-size: 21px; }
.guide > h2 .material-icons { color: #0a7a3f; font-size: 26px; }
.guide > .g-desc { margin: 0 0 16px; color: #6b756f; font-size: 13.5px; line-height: 1.6; }

.steps { margin: 0 0 18px; padding: 0; list-style: none; counter-reset: step; display: grid; gap: 10px; }
.steps li { counter-increment: step; position: relative; padding: 13px 16px 13px 52px; border: 1px solid #e9e7e1; border-radius: 12px; background: #fff; font-size: 13.5px; line-height: 1.6; color: #3c463f; }
.steps li::before { content: counter(step); position: absolute; left: 14px; top: 13px; width: 26px; height: 26px; border-radius: 50%; background: #0a7a3f; color: #fff; font-size: 13px; font-weight: 700; display: flex; align-items: center; justify-content: center; }
.steps li strong { color: #16201a; }
.steps li code { background: #eef2ef; padding: 1px 6px; border-radius: 5px; font-size: 12px; }

.tip { margin: 0 0 18px; padding: 12px 16px; border-left: 4px solid #0a7a3f; border-radius: 0 10px 10px 0; background: #eaf4ee; font-size: 13px; color: #1d4a32; line-height: 1.6; }
.tip.warn { border-color: #c8202f; background: #fdecee; color: #7a1420; }
.tip strong { display: block; margin-bottom: 2px; }

/* ===== Captures illustrées ===== */
.shot { position: relative; margin: 0 0 20px; border: 1px solid #e4e8e5; border-radius: 14px; overflow: hidden; background: #f6f8f6; box-shadow: 0 8px 24px rgba(16,32,24,.08); }
.shot-bar { display: flex; align-items: center; gap: 6px; padding: 9px 14px; background: #fff; border-bottom: 1px solid #e4e8e5; }
.shot-bar i { width: 10px; height: 10px; border-radius: 50%; background: #d5ddd8; }
.shot-bar i:first-child { background: #c8202f; }
.shot-bar i:nth-child(2) { background: #e0a83c; }
.shot-bar i:nth-child(3) { background: #0a7a3f; }
.shot-bar span { margin-left: 10px; padding: 3px 12px; border-radius: 6px; background: #eef2ef; font-size: 11px; color: #6b756f; font-family: monospace; }
.shot-body { position: relative; padding: 18px; min-height: 120px; }

.mock { border: 1px solid #e4e8e5; border-radius: 10px; background: #fff; padding: 12px 14px; font-size: 12px; color: #6b756f; }
.mock .row { display: flex; align-items: center; justify-content: space-between; gap: 10px; padding: 7px 0; border-bottom: 1px dashed #e4e8e5; }
.mock .row:last-child { border-bottom: 0; }
.mock .lbl { font-weight: 700; color: #16201a; font-size: 11px; text-transform: uppercase; letter-spacing: .05em; }
.mock .inp { height: 26px; border: 1px solid #d5ddd8; border-radius: 6px; background: #fafbfa; flex: 1; max-width: 220px; }
.mock .btn-m { display: inline-block; padding: 7px 14px; border-radius: 7px; background: #16201a; color: #fff; font-size: 11px; font-weight: 700; }
.mock .btn-g { display: inline-block; padding: 7px 14px; border-radius: 7px; border: 1px solid #d5ddd8; background: #fff; color: #16201a; font-size: 11px; font-weight: 700; }
.mock .badge { display: inline-block; padding: 2px 9px; border-radius: 999px; font-size: 10px; font-weight: 700; }
.mock .badge.g { background: #eaf4ee; color: #0a7a3f; }
.mock .badge.r { background: #fdecee; color: #c8202f; }
.mock .badge.o { background: #fdf3e3; color: #a16207; }
.mock .grid2 { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }

.pointer { position: absolute; z-index: 5; display: flex; align-items: center; gap: 6px; pointer-events: none; }
.pointer svg { display: block; filter: drop-shadow(0 2px 3px rgba(200,32,47,.35)); }
.pointer em { font-style: normal; background: #c8202f; color: #fff; font-size: 10.5px; font-weight: 700; padding: 4px 9px; border-radius: 7px; white-space: nowrap; box-shadow: 0 4px 10px rgba(200,32,47,.3); }

.sub { margin: 18px 0 8px; color: #16201a; font-size: 15px; font-weight: 700; }
.kbd { display: inline-block; padding: 2px 8px; border: 1px solid #d5ddd8; border-bottom-width: 2px; border-radius: 6px; background: #fff; font-size: 11.5px; font-weight: 700; font-family: monospace; }

.faq { border: 1px solid #e9e7e1; border-radius: 12px; background: #fff; overflow: hidden; }
.faq details { border-bottom: 1px solid #eee; }
.faq details:last-child { border-bottom: 0; }
.faq summary { padding: 13px 16px; cursor: pointer; font-size: 13.5px; font-weight: 700; color: #16201a; list-style: none; display: flex; align-items: center; gap: 10px; }
.faq summary::before { content: '＋'; color: #0a7a3f; font-weight: 900; }
.faq details[open] summary::before { content: '–'; }
.faq .faq-body { padding: 0 16px 14px 38px; font-size: 13px; color: #6b756f; line-height: 1.65; }
</style>

<div class="help-doc">
    <h1>Centre d’aide — Le Patriote</h1>
    <p class="intro">Guides pas à pas pour gérer le site. Chaque tutoriel indique <strong>où cliquer</strong> (flèches rouges sur les captures) et <strong>quoi remplir</strong>. Si vous bloquez, la section <a href="#depannage">Dépannage</a> répond aux problèmes courants.</p>

    <div class="tip warn"><strong>⚠️ IMPORTANT — Ne modifiez PAS les clés API, la configuration technique ou le stockage si vous n’êtes pas développeur.</strong> En cas d’urgence ou de problème technique, contactez le développeur : <a href="https://www.linkedin.com/in/kossi-victoire-azonoutsou/" target="_blank" rel="noopener noreferrer"><strong>SAMVICdev</strong> (LinkedIn)</a>. Une mauvaise manipulation peut entraîner la perte de données ou un dysfonctionnement du site.</div>

    <nav class="help-toc" aria-label="Sommaire de l’aide">
        <a href="#prise-en-main">Prise en main</a>
        <a href="#article">Rédiger un article</a>
        <a href="#categories">Rubriques</a>
        <a href="#moderation">Modération</a>
        <a href="#emplois">Emplois &amp; Stages</a>
        <a href="#newsletter">Newsletter</a>
        <a href="#pronostics">Pronostics</a>
        <a href="#scores">Scores en direct</a>
        <a href="#apparence">Apparence &amp; contact</a>
        <a href="#integrations">Intégrations</a>
        <a href="#adsense">Google AdSense</a>
        <a href="#dons">Dons</a>
        <a href="#abonnements">Abonnements</a>
        <a href="#utilisateurs">Utilisateurs &amp; 2FA</a>
        <a href="#sources">Sources RSS</a>
        <a href="#publicites">Publicités &amp; Fil info</a>
        <a href="#liens-footer">Liens du footer</a>
        <a href="#bonnes-pratiques">Bonnes pratiques</a>
        <a href="#sauvegarde">Sauvegarde &amp; Restauration</a>
        <a href="#depannage">Dépannage</a>
    </nav>

    {{-- ============ PRISE EN MAIN ============ --}}
    <section class="guide" id="prise-en-main">
        <h2><span class="material-icons">dashboard</span> Prise en main</h2>
        <p class="g-desc">Le tableau de bord est votre point de départ : statistiques du site, articles récents, contenus les plus lus et journal d’activité.</p>

        <div class="shot">
            <div class="shot-bar"><i></i><i></i><i></i><span>/espace-redaction</span></div>
            <div class="shot-body">
                <div class="mock">
                    <div class="row"><span class="lbl">Statistiques</span><span class="badge g">78 articles · 12 400 vues</span></div>
                    <div class="row"><span>Articles récents</span><span class="badge o">3 à modérer</span></div>
                    <div class="row"><span>Journal d'activité</span><span class="badge g">À jour</span></div>
                </div>
                <span class="pointer" style="top:14px;right:26px;flex-direction:row-reverse;"><svg width="90" height="34" viewBox="0 0 90 34"><path d="M4 6 C 40 6, 60 20, 84 26" fill="none" stroke="#c8202f" stroke-width="3" stroke-linecap="round"/><path d="M76 18 L88 27 L82 13 Z" fill="#c8202f"/></svg><em>Badge onglet : alertes en attente</em></span>
            </div>
        </div>

        <ol class="steps">
            <li><strong>Connectez-vous</strong> via l’URL secrète de l’administration (demandez-la à l’administrateur si vous ne l’avez pas). L’ancienne adresse <code>/admin</code> n’existe plus.</li>
            <li><strong>Repérez le badge rouge</strong> sur l’onglet « Modération » : il indique le nombre de commentaires, offres et messages en attente de validation.</li>
            <li><strong>Utilisez le menu latéral</strong> pour naviguer : chaque rubrique a son icône. Les sections réservées à l’administrateur (Sources, Publicités, Newsletter, Intégrations, Apparence, Utilisateurs) n’apparaissent que pour les comptes admin.</li>
            <li><strong>Raccourcis clavier</strong> : sur la liste des articles, <span class="kbd">N</span> = nouvel article, <span class="kbd">M</span> = modération, <span class="kbd">D</span> = tableau de bord. Dans l’éditeur, <span class="kbd">Ctrl</span>+<span class="kbd">S</span> enregistre un brouillon.</li>
            <li><strong>« Retour au site »</strong> en haut à droite pour prévisualiser le rendu public.</li>
        </ol>
    </section>

    {{-- ============ ARTICLE ============ --}}
    <section class="guide" id="article">
        <h2><span class="material-icons">article</span> Rédiger un article</h2>
        <p class="g-desc">De la création à la publication : tous les champs expliqués, avec le parcours exact dans l’interface.</p>

        <div class="shot">
            <div class="shot-bar"><i></i><i></i><i></i><span>/articles/create</span></div>
            <div class="shot-body">
                <div class="mock">
                    <div class="row"><span class="lbl">Titre</span><div class="inp"></div></div>
                    <div class="row"><span class="lbl">Catégorie</span><div class="inp"></div></div>
                    <div class="row"><span class="lbl">Type d’article</span><div class="inp"></div></div>
                    <div class="row"><span class="lbl">Contenu</span><div class="inp" style="height:54px;"></div></div>
                    <div class="row"><span></span><span class="btn-m">Publier</span> <span class="btn-g">Brouillon</span></div>
                </div>
                <span class="pointer" style="top:110px;right:20px;"><svg width="80" height="46" viewBox="0 0 80 46"><path d="M6 6 C 30 6, 55 30, 72 38" fill="none" stroke="#c8202f" stroke-width="3" stroke-linecap="round"/><path d="M64 30 L74 39 L68 24 Z" fill="#c8202f"/></svg><em>Statut : Publié ou Brouillon</em></span>
            </div>
        </div>

        <ol class="steps">
            <li><strong>Menu « Articles » → « Créer un article »</strong> (ou touche <span class="kbd">N</span> sur la liste).</li>
            <li><strong>Titre</strong> : clair et factuel — il apparaît dans le fil d’actualité, les réseaux et Google.</li>
            <li><strong>Catégorie</strong> : choisissez la rubrique principale. Les sous-rubriques se gèrent dans « Catégories ».</li>
            <li><strong>Type d’article</strong> : « Actualité » (défaut) ou « Pointe de vue / Tribun » — le second affiche un badge orange sur le site.</li>
            <li><strong>Contenu</strong> : rédigez le corps de l’article. Le compteur de mots s’affiche en bas — un article complet fait 400-800 mots.</li>
            <li><strong>Extrait</strong> : 1-2 phrases de résumé, affichées sur les cartes et dans la newsletter.</li>
            <li><strong>Image</strong> : importez une photo (formats JPG/PNG/WebP conseillés, ~1200 px de large). Sans image, le site utilise un visuel par défaut.</li>
            <li><strong>Options</strong> : « Article en vedette » (mis en avant à l’accueil), « Actualité urgente » (bandeau fil info), tags pour le référencement interne.</li>
            <li><strong>Publication programmée</strong> : au lieu de « Publié », choisissez une date/heure future — l’article partira tout seul (cron requis sur le serveur).</li>
            <li><strong>Enregistrer</strong> : « Créer ». L’article est en brouillon tant que vous ne passez pas le statut à « Publié ».</li>
        </ol>

        <div class="shot">
            <div class="shot-bar"><i></i><i></i><i></i><span>/articles</span></div>
            <div class="shot-body">
                <div class="mock">
                    <div class="row"><span>Liste des articles</span><span><span class="badge g">Publié</span> <span class="badge o">Brouillon</span></span></div>
                    <div class="row"><span>Actions par ligne</span><span class="btn-g">Modifier</span> <span class="badge r">Supprimer</span></div>
                </div>
                <span class="pointer" style="top:52px;left:14px;"><svg width="110" height="30" viewBox="0 0 110 30"><path d="M106 8 C 80 8, 60 16, 40 20" fill="none" stroke="#c8202f" stroke-width="3" stroke-linecap="round"/><path d="M48 12 L38 21 L50 23 Z" fill="#c8202f"/></svg><em>Dupliquer un article existant</em></span>
            </div>
        </div>

        <div class="tip"><strong>Astuce productivité</strong> — Sur la page de modification, <span class="kbd">Ctrl</span>+<span class="kbd">S</span> enregistre le brouillon sans quitter l’éditeur. Utilisez « Dupliquer » pour recycler un article (utile pour les revues de presse ou les points hebdomadaires).</div>
    </section>

    {{-- ============ CATEGORIES ============ --}}
    <section class="guide" id="categories">
        <h2><span class="material-icons">category</span> Gérer les rubriques</h2>
        <p class="g-desc">Les rubriques structurent le site : menu de navigation, pages catégories, sitemap et newsletter.</p>
        <ol class="steps">
            <li><strong>Menu « Catégories »</strong> : la liste affiche chaque rubrique avec son statut actif/inactif.</li>
            <li><strong>Créer</strong> : nom (ex. « Économie »), slug généré automatiquement, description courte (visible sur la page rubrique et /rubriques).</li>
            <li><strong>Sous-rubriques</strong> : dans le formulaire, choisissez une « catégorie parente » (ex. Société → Santé). Elles apparaissent en menu déroulant « Autres ».</li>
            <li><strong>Ordre</strong> : le champ « ordre » détermine la position dans le menu — les 5 premières rubriques sont visibles directement, les autres dans « Autres ».</li>
            <li><strong>Activer/désactiver</strong> : une rubrique inactive disparaît du site mais conserve ses articles.</li>
        </ol>
        <div class="tip"><strong>Bon à savoir</strong> — La page publique <code>/rubriques</code> liste automatiquement toutes les rubriques avec le nombre d’articles. Rien à maintenir : elle se met à jour toute seule.</div>
    </section>

    {{-- ============ MODERATION ============ --}}
    <section class="guide" id="moderation">
        <h2><span class="material-icons">check_circle</span> Modération</h2>
        <p class="g-desc">Commentaires de lecteurs, offres d’emploi soumises et messages de contact — tout passe par ici avant publication.</p>

        <div class="shot">
            <div class="shot-bar"><i></i><i></i><i></i><span>/moderation</span></div>
            <div class="shot-body">
                <div class="mock">
                    <div class="row"><span class="lbl">File d’attente</span><span><span class="badge r">En attente (3)</span> <span class="badge g">Approuvés</span> <span class="badge o">Refusés</span></span></div>
                    <div class="row"><span>Commentaire sur « … »</span><span class="btn-m" style="background:#0a7a3f">Approuver</span> <span class="btn-g">Refuser</span></div>
                </div>
                <span class="pointer" style="top:56px;right:18px;"><svg width="80" height="44" viewBox="0 0 80 44"><path d="M8 8 C 34 8, 56 30, 72 36" fill="none" stroke="#c8202f" stroke-width="3" stroke-linecap="round"/><path d="M64 28 L74 37 L68 22 Z" fill="#c8202f"/></svg><em>Actions en masse en haut</em></span>
            </div>
        </div>

        <ol class="steps">
            <li><strong>Onglets par type</strong> : Combinés dans une file unique ou filtrés — commentaires, offres d’emploi, messages de contact.</li>
            <li><strong>Lire puis décider</strong> : « Approuver » publie immédiatement, « Refuser » masque le contenu. Les commentaires refusés sont purgés automatiquement après 30 jours.</li>
            <li><strong>Actions en masse</strong> : cochez plusieurs éléments → « Tout approuver » / « Tout refuser » en haut de liste. Gain de temps sur les pics de commentaires.</li>
            <li><strong>Messages de contact</strong> : marquer « lu » après avoir répondu — le badge du tableau de bord se met à jour.</li>
            <li><strong>Offres soumises</strong> : une offre approuvée passe en ligne sur /emplois ; refusez les doublons ou hors-sujet.</li>
        </ol>
    </section>

    {{-- ============ EMPLOIS ============ --}}
    <section class="guide" id="emplois">
        <h2><span class="material-icons">work</span> Emplois &amp; Stages</h2>
        <p class="g-desc">Publiez des offres d’emploi, stages, bourses et appels à candidatures.</p>
        <ol class="steps">
            <li><strong>Menu « Emplois &amp; Stages » → « Ajouter une offre »</strong>.</li>
            <li><strong>Titre + structure</strong> : organisme, lieu, type de contrat, date limite (l’offre expire automatiquement à cette date).</li>
            <li><strong>Type</strong> : Emploi, Stage, Bourse ou Appel — chaque type a son badge couleur sur le site.</li>
            <li><strong>Contenu</strong> : missions, profil requis, comment postuler (lien ou e-mail).</li>
            <li><strong>Statut</strong> : Publié = visible sur /emplois ; Brouillon = caché ; les offres expirées disparaissent d’elles-mêmes.</li>
            <li><strong>Export</strong> : la liste peut être exportée en CSV pour archivage ou reporting.</li>
        </ol>
        <div class="tip"><strong>Les visiteurs aussi publient</strong> — le formulaire public <code>/emplois/soumettre</code> envoie les offres en modération : vous les retrouvez dans l’onglet « offres » de la Modération.</div>
    </section>

    {{-- ============ NEWSLETTER ============ --}}
    <section class="guide" id="newsletter">
        <h2><span class="material-icons">mail</span> Newsletter</h2>
        <p class="g-desc">Gérez les abonnés et envoyez des campagnes e-mail à vos lecteurs.</p>
        <ol class="steps">
            <li><strong>Menu « Newsletter »</strong> : liste des abonnés avec statut (confirmé en double opt-in, désinscrit).</li>
            <li><strong>Nouvelle campagne</strong> : rédigez l’objet et le contenu.</li>
            <li><strong>Envoi</strong> : les campagnes partent via Brevo (SMTP configuré dans « E-mails (SMTP) »). Brevo est gratuit jusqu’à 300 e-mails/jour. Testez d’abord sur votre propre adresse.</li>
            <li><strong>Export CSV</strong> : récupérez la liste des abonnés confirmés à tout moment.</li>
            <li><strong>Synchronisation Brevo</strong> : les contacts peuvent être synchronisés automatiquement avec votre compte Brevo.</li>
        </ol>
    </section>

    {{-- ============ PRONOSTICS ============ --}}
    <section class="guide" id="pronostics">
        <h2><span class="material-icons">sports_soccer</span> Pronostics</h2>
        <p class="g-desc">Les pronostics de matchs affichés sur l’accueil avec vos pourcentages et statistiques de réussite.</p>
        <ol class="steps">
            <li><strong>Menu « Pronostics » → « Ajouter »</strong>.</li>
            <li><strong>Match</strong> : équipes domicile/extérieur, sport, date et heure du match.</li>
            <li><strong>Pronostic</strong> : trois pourcentages (victoire domicile / nul / victoire extérieur) — <strong>la somme doit faire exactement 100 %</strong>, sinon le formulaire refuse.</li>
            <li><strong>Forme</strong> : les 5 derniers résultats de chaque équipe (V/N/D) s’affichent sous forme de pastilles.</li>
            <li><strong>Analyse</strong> : un lien optionnel vers votre article d’analyse complète.</li>
            <li>Après le match, marquez le pronostic « réussi » ou « raté » — les statistiques de réussite s’affichent automatiquement sur l’accueil.</li>
        </ol>
    </section>

    {{-- ============ SCORES ============ --}}
    <section class="guide" id="scores">
        <h2><span class="material-icons">scoreboard</span> Scores en direct</h2>
        <p class="g-desc">La page publique <code>/scores</code> affiche tous les matchs du jour, toutes compétitions confondues.</p>

        <div class="shot">
            <div class="shot-bar"><i></i><i></i><i></i><span>/scores</span></div>
            <div class="shot-body">
                <div class="mock">
                    <div class="row"><span class="lbl">Ligue 1 Togo</span><span class="badge r">2 en direct</span></div>
                    <div class="row"><span>Dynamo ↔ ASKO</span><span><b>1 – 0</b> <span class="badge r">67'</span></span></div>
                    <div class="row"><span>Ligue des Champions</span><span><b>2 – 2</b> <span class="badge r">81'</span></span></div>
                </div>
                <span class="pointer" style="top:14px;left:16px;"><svg width="90" height="34" viewBox="0 0 90 34"><path d="M86 6 C 60 6, 44 18, 30 24" fill="none" stroke="#c8202f" stroke-width="3" stroke-linecap="round"/><path d="M38 16 L28 25 L40 27 Z" fill="#c8202f"/></svg><em>Matchs en direct en haut de page</em></span>
            </div>
        </div>

        <ol class="steps">
            <li><strong>Obtenez une clé gratuite</strong> sur dashboard.api-football.com → inscription → « My Access » → copiez la clé API.</li>
            <li><strong>Admin → Intégrations &amp; API</strong> → section « Scores football en direct — API-Sports » → collez la clé → Enregistrer.</li>
            <li><strong>Vérifiez</strong> : la page <code>/scores</code> liste les matchs du jour groupés par championnat, et l’accueil affiche un bloc « Scores en direct » quand des matchs sont en cours.</li>
            <li><strong>Limites</strong> : l’offre gratuite = 100 requêtes/jour ; le site met en cache 15 minutes pour rester dans la limite.</li>
        </ol>
    </section>

    {{-- ============ APPARENCE ============ --}}
    <section class="guide" id="apparence">
        <h2><span class="material-icons">palette</span> Apparence &amp; coordonnées</h2>
        <p class="g-desc">Personnalisez l’identité du site et les informations affichées sur la page Contact.</p>

        <div class="shot">
            <div class="shot-bar"><i></i><i></i><i></i><span>/settings</span></div>
            <div class="shot-body">
                <div class="mock">
                    <div class="row"><span class="lbl">Coordonnées</span><span class="badge g">Page Contact + footer</span></div>
                    <div class="row"><span>Adresse / localisation</span><div class="inp"></div></div>
                    <div class="grid2"><div class="row"><span>Téléphone</span><div class="inp"></div></div><div class="row"><span>E-mail</span><div class="inp"></div></div></div>
                </div>
                <span class="pointer" style="top:70px;right:16px;"><svg width="80" height="48" viewBox="0 0 80 48"><path d="M6 42 C 34 42, 56 20, 72 12" fill="none" stroke="#c8202f" stroke-width="3" stroke-linecap="round"/><path d="M64 4 L73 13 L60 17 Z" fill="#c8202f"/></svg><em>L’adresse active la carte Google Maps</em></span>
            </div>
        </div>

        <ol class="steps">
            <li><strong>Menu « Apparence »</strong> : logo, slogan, police, couleurs principale et d’accent.</li>
            <li><strong>Bloc « Coordonnées »</strong> : adresse, téléphone, e-mail, horaires — affichés sur la page Contact <em>et</em> dans le footer du site.</li>
            <li><strong>Carte Google Maps</strong> : dès que l’adresse est remplie, une carte interactive apparaît automatiquement sous les coordonnées (aucune clé nécessaire).</li>
            <li><strong>Fil info</strong> : le texte du bandeau d’actualités urgentes se règle ici aussi.</li>
        </ol>
    </section>

    {{-- ============ INTEGRATIONS ============ --}}
    <section class="guide" id="integrations">
        <h2><span class="material-icons">hub</span> Intégrations &amp; API</h2>
        <p class="g-desc">Toutes les clés de services externes au même endroit — aucune modification de fichier nécessaire.</p>

        <div class="tip warn"><strong>⚠️ DANGER — Ne modifiez PAS ces clés si vous n’êtes pas développeur.</strong> Une clé incorrecte peut bloquer des fonctionnalités (scores, newsletter, protection anti-spam). En cas de doute, contactez <a href="https://www.linkedin.com/in/kossi-victoire-azonoutsou/" target="_blank" rel="noopener noreferrer">SAMVICdev</a>.</div>

        <div class="shot">
            <div class="shot-bar"><i></i><i></i><i></i><span>/integrations</span></div>
            <div class="shot-body">
                <div class="mock">
                    <div class="row"><span class="lbl">reCAPTCHA</span><span>Clé de site + clé secrète</span></div>
                    <div class="row"><span class="lbl">Scores (API-Sports)</span><span>Clé API</span></div>
                    <div class="row"><span class="lbl">IA (optionnel)</span><span>Fournisseur + modèle + clé</span></div>
                </div>
                <span class="pointer" style="top:14px;right:20px;"><svg width="80" height="40" viewBox="0 0 80 40"><path d="M74 6 C 54 6, 40 18, 26 24" fill="none" stroke="#c8202f" stroke-width="3" stroke-linecap="round"/><path d="M34 16 L24 25 L36 27 Z" fill="#c8202f"/></svg><em>Une clé = un service</em></span>
            </div>
        </div>

        <ol class="steps">
            <li><strong>Google reCAPTCHA</strong> (anti-spam, gratuit) : créez une clé « Case à cocher v2 » sur google.com/recaptcha → collez les 2 clés. La protection s’applique au formulaire Contact <em>et</em> à la publication d’offres.</li>
            <li><strong>Scores en direct</strong> (offre gratuite) : voir la section <a href="#scores">Scores</a> ci-dessus.</li>
            <li><strong>Google Analytics 4</strong> (gratuit) : ID « G-… » pour suivre les visiteurs. Configurez-le dans Google Analytics → créez une propriété → copiez l’ID de mesure.</li>
            <li><strong>Réseaux sociaux</strong> : les URLs alimentent les balises SEO <code>sameAs</code> et peuvent être affichées via « Liens du footer ».</li>
            <li>Toutes les clés secrètes sont <strong>stockées masquées</strong> : le champ affiche « •••••••• » et laisser vide ne change rien.</li>
        </ol>
    </section>

    {{-- ============ ADSENSE ============ --}}
    <section class="guide" id="adsense">
        <h2><span class="material-icons">attach_money</span> Google AdSense</h2>
        <p class="g-desc">Gérez les publicités Google AdSense directement depuis l'admin sans modifier le code.</p>

        <div class="shot">
            <div class="shot-bar"><i></i><i></i><i></i><span>/integrations</span></div>
            <div class="shot-body">
                <div class="mock">
                    <div class="row"><span class="lbl">Google AdSense</span><span class="badge g">Activer les pubs</span></div>
                    <div class="row"><span>Code global (script head)</span><div class="inp"></div></div>
                    <div class="row"><span>Publicité en-tête</span><div class="inp"></div></div>
                    <div class="row"><span>Publicité article</span><div class="inp"></div></div>
                </div>
                <span class="pointer" style="top:14px;right:20px;"><svg width="80" height="40" viewBox="0 0 80 40"><path d="M74 6 C 54 6, 40 18, 26 24" fill="none" stroke="#c8202f" stroke-width="3" stroke-linecap="round"/><path d="M34 16 L24 25 L36 27 Z" fill="#c8202f"/></svg><em>Cochez pour activer</em></span>
            </div>
        </div>

        <ol class="steps">
            <li><strong>Créez un compte AdSense</strong> sur adsense.google.com → validez la propriété du site (code script, ads.txt ou balise meta).</li>
            <li><strong>Admin → Intégrations &amp; API</strong> → section « Google AdSense — Publicités ».</li>
            <li><strong>Cochez « Activer les publicités AdSense »</strong> pour activer le système.</li>
            <li><strong>Collez le code global</strong> (script avec ca-pub-XXXXX) dans le champ « Code global (script &lt;head&gt;) ».</li>
            <li><strong>Créez des unités publicitaires</strong> dans AdSense (bannière horizontale, dans l'article, sidebar) et collez chaque code dans le champ correspondant.</li>
            <li><strong>Enregistrez</strong> — les pubs s'affichent immédiatement sans redeployer. Désactivez en 1 clic en décochant la case.</li>
        </ol>
        <div class="tip"><strong>Méthodes de validation alternatives</strong> — Si le code script ne fonctionne pas, utilisez le fichier ads.txt (collez la ligne fournie par AdSense) ou la balise meta. Les deux options sont disponibles dans le formulaire.</div>
    </section>

    {{-- ============ DONS ============ --}}
    <section class="guide" id="dons">
        <h2><span class="material-icons">volunteer_activism</span> Dons</h2>
        <p class="g-desc">Les visiteurs peuvent faire des dons sur le site. Gérez-les depuis l'admin.</p>

        <div class="shot">
            <div class="shot-bar"><i></i><i></i><i></i><span>/dons</span></div>
            <div class="shot-body">
                <div class="mock">
                    <div class="row"><span class="lbl">Liste des dons</span><span><span class="badge r">En attente (2)</span> <span class="badge g">Payé</span></div>
                    <div class="row"><span>Jean Dupont - 5000 FCFA</span><span class="btn-g">Marquer payé</span></div>
                    <div class="row"><span>Anonyme - 10000 FCFA</span><span class="btn-g">Marquer payé</span></div>
                </div>
                <span class="pointer" style="top:14px;right:20px;"><svg width="80" height="40" viewBox="0 0 80 40"><path d="M74 6 C 54 6, 40 18, 26 24" fill="none" stroke="#c8202f" stroke-width="3" stroke-linecap="round"/><path d="M34 16 L24 25 L36 27 Z" fill="#c8202f"/></svg><em>Compteur de dons en attente</em></span>
            </div>
        </div>

        <ol class="steps">
            <li><strong>Page publique</strong> : les visiteurs accèdent à <code>/dons</code> pour faire un don (nom, email, montant, message, option anonyme).</li>
            <li><strong>Admin → Dons</strong> : liste tous les dons reçus avec statut (En attente, Payé, Échoué).</li>
            <li><strong>Compteur</strong> : le badge rouge sur l'onglet « Dons » indique le nombre de dons en attente de paiement.</li>
            <li><strong>Changer le statut</strong> : utilisez le menu déroulant pour marquer un don comme payé après réception du paiement (Mobile Money, carte, etc.).</li>
            <li><strong>Anonymat</strong> : les dons anonymes n'affichent ni nom ni email, seulement le montant et le message.</li>
        </ol>
    </section>

    {{-- ============ ABONNEMENTS ============ --}}
    <section class="guide" id="abonnements">
        <h2><span class="material-icons">card_membership</span> Abonnements</h2>
        <p class="g-desc">Créez des plans d'abonnement premium et gérez les abonnés.</p>

        <div class="shot">
            <div class="shot-bar"><i></i><i></i><i></i><span>/subscriptions/plans</span></div>
            <div class="shot-body">
                <div class="mock">
                    <div class="row"><span class="lbl">Créer un plan</span><span class="btn-m">Créer le plan</span></div>
                    <div class="row"><span>Nom (ex: Premium)</span><div class="inp"></div></div>
                    <div class="row"><span>Prix mensuel (FCFA)</span><div class="inp"></div></div>
                    <div class="row"><span>Max articles / Max pubs</span><div class="inp"></div></div>
                </div>
                <span class="pointer" style="top:70px;right:20px;"><svg width="80" height="48" viewBox="0 0 80 48"><path d="M6 42 C 34 42, 56 20, 72 12" fill="none" stroke="#c8202f" stroke-width="3" stroke-linecap="round"/><path d="M64 4 L73 13 L60 17 Z" fill="#c8202f"/></svg><em>Limitez les fonctionnalités</em></span>
            </div>
        </div>

        <ol class="steps">
            <li><strong>Admin → Plans</strong> : créez des plans d'abonnement (ex: Gratuit, Standard, Premium).</li>
            <li><strong>Configuration du plan</strong> : nom, slug, description, prix mensuel/annuel, fonctionnalités (stockées en JSON), limites (max articles, max pubs).</li>
            <li><strong>Activation</strong> : cochez « Actif » pour rendre le plan disponible aux utilisateurs.</li>
            <li><strong>Admin → Abonnements</strong> : liste des utilisateurs abonnés avec leur plan, prix, période et statut.</li>
            <li><strong>Statuts</strong> : En attente (paiement à confirmer), Actif (abonnement en cours), Annulé (annulé par l'utilisateur), Expiré (date dépassée).</li>
            <li><strong>Page publique</strong> : les utilisateurs s'abonnent via <code>/subscriptions</code> en choisissant un plan et la période (mensuel/annuel).</li>
        </ol>
        <div class="tip"><strong>Objectif des abonnements</strong> — Monétisation du site avec des fonctionnalités premium : accès illimité aux articles, réduction ou suppression des publicités pour les abonnés, support prioritaire. Les limites configurées (max articles, max pubs) peuvent être appliquées dans le code selon vos besoins.</div>
    </section>

    {{-- ============ UTILISATEURS ============ --}}
    <section class="guide" id="utilisateurs">
        <h2><span class="material-icons">group</span> Utilisateurs &amp; sécurité</h2>
        <p class="g-desc">Gérez les comptes de l’équipe rédactionnelle et la double authentification.</p>

        <div class="shot">
            <div class="shot-bar"><i></i><i></i><i></i><span>/users</span></div>
            <div class="shot-body">
                <div class="mock">
                    <div class="row"><span>admin@…</span><span class="badge g">Administrateur</span></div>
                    <div class="row"><span>rédacteur@…</span><span class="badge o">Éditeur</span></div>
                    <div class="row"><span>auteur@…</span><span class="badge r">Auteur</span></div>
                </div>
                <span class="pointer" style="top:14px;right:18px;"><svg width="80" height="42" viewBox="0 0 80 42"><path d="M6 36 C 30 36, 52 14, 70 10" fill="none" stroke="#c8202f" stroke-width="3" stroke-linecap="round"/><path d="M62 2 L71 11 L58 15 Z" fill="#c8202f"/></svg><em>Le rôle détermine les droits</em></span>
            </div>
        </div>

        <ol class="steps">
            <li><strong>Menu « Utilisateurs »</strong> (admin uniquement) : créez un compte avec nom, e-mail et rôle.</li>
            <li><strong>Rôles</strong> : <strong>Administrateur</strong> = tout + configuration ; <strong>Éditeur</strong> = articles, rubriques, modération ; <strong>Auteur</strong> = rédaction d’articles uniquement.</li>
            <li><strong>Double authentification (2FA)</strong> : chaque utilisateur peut l’activer dans son profil — un code à 6 chiffres est demandé à chaque connexion (application d’authentification type Google Authenticator).</li>
            <li><strong>Mot de passe oublié</strong> : le lien de réinitialisation arrive par e-mail (nécessite le SMTP Brevo configuré).</li>
        </ol>
    </section>

    {{-- ============ SOURCES ============ --}}
    <section class="guide" id="sources">
        <h2><span class="material-icons">rss_feed</span> Sources RSS</h2>
        <p class="g-desc">Importez automatiquement des articles depuis des flux RSS vérifiés.</p>
        <ol class="steps">
            <li><strong>Menu « Sources fiables »</strong> : chaque source a une URL de flux, une catégorie de destination et un statut actif/inactif.</li>
            <li><strong>Ajouter</strong> : collez l’URL du flux RSS (ex. <code>https://…/feed</code>), choisissez la rubrique cible et la fréquence.</li>
            <li><strong>Import manuel</strong> : bouton « Importer » sur une source pour récupérer les derniers articles immédiatement.</li>
            <li><strong>Automatique</strong> : le cron serveur lance l’import toutes les heures — les articles arrivent en <strong>brouillon</strong> pour relecture avant publication.</li>
            <li><strong>Relecture conseillée</strong> : vérifiez titre, image et rubrique des articles importés — les flux RSS varient en qualité.</li>
        </ol>
    </section>

    {{-- ============ PUBLICITES ============ --}}
    <section class="guide" id="publicites">
        <h2><span class="material-icons">ad_units</span> Publicités &amp; Publicités natives</h2>
        <p class="g-desc">Système complet de publicités avec support vidéo (YouTube/Vimeo) : bannières en défilement automatique style Grand Reporter, publicités natives intégrées au contenu. Pour Google AdSense, voir la section <a href="#adsense">Google AdSense</a>.</p>
        
        <div class="tip"><strong>Différence clé</strong> — <strong>Publicités</strong> (menu Publicités) = bannières autonomes avec rotation automatique et 6 emplacements dont le bandeau supérieur en défilement. <strong>Publicités natives</strong> (menu séparé) = contenus sponsorisés intégrés dans le flux éditorial (homepage, articles, sidebar).</div>

        <div class="sub">🎬 Publicités (bannières avec rotation vidéo)</div>
        <ol class="steps">
            <li><strong>Menu « Publicités » → « Ajouter publicité »</strong> : système principal pour bannières image <strong>ou vidéo</strong> (YouTube/Vimeo).</li>
            <li><strong>Type de média</strong> : choisissez « Image » ou « Vidéo » — le formulaire s'adapte automatiquement.
                <ul style="margin:8px 0 0 20px; font-size:12.5px; color:#6b756f;">
                    <li><strong>Image</strong> : uploadez JPG/PNG/WebP (facultatif pour conserver l'actuel lors d'une modification)</li>
                    <li><strong>Vidéo</strong> : collez l'URL YouTube ou Vimeo (ex: https://www.youtube.com/watch?v=xxxxx ou https://vimeo.com/xxxxx) — la vidéo s'affiche en autoplay silencieux en boucle</li>
                </ul>
            </li>
            <li><strong>6 emplacements disponibles</strong> :
                <ul style="margin:8px 0 0 20px; font-size:12.5px; color:#6b756f;">
                    <li>🏠 <strong>Page d'accueil</strong> : bloc central sous le slider</li>
                    <li>🎬 <strong>Bandeau supérieur (défilement)</strong> : carrousel de publicités en haut de page, au niveau de la navbar — comme Grand Reporter. Configurez l'<strong>intervalle de rotation</strong> (ex: 5 secondes) pour faire défiler plusieurs pubs vidéo ou image automatiquement.</li>
                    <li>📌 <strong>Barre latérale</strong> : colonne droite (desktop)</li>
                    <li>🔽 <strong>Pied de page</strong> : bas de toutes les pages</li>
                    <li>📰 <strong>Dans l'article (après X paragraphes)</strong> : publicité insérée après le paragraphe spécifié (ex: 2 = après le 2ème §)</li>
                    <li>📄 <strong>Fin d'article</strong> : bannière post-contenu</li>
                </ul>
            </li>
            <li><strong>Rotation automatique (bandeau supérieur uniquement)</strong> : si vous créez 3 publicités avec emplacement « Bandeau supérieur », elles défilent automatiquement toutes les X secondes (intervalle configurable). Parfait pour 3 vidéos YouTube qui se succèdent comme sur Grand Reporter.</li>
            <li><strong>URL cible</strong> : lien de redirection au clic (facultatif pour vidéos informatives sans CTA).</li>
            <li><strong>Période d'affichage</strong> : dates début/fin optionnelles — la pub apparaît et disparaît automatiquement.</li>
            <li><strong>Ordre &amp; rotation</strong> : si plusieurs pubs actives pour un même emplacement (sauf top_banner qui a sa propre rotation), elles s'affichent aléatoirement à chaque visite.</li>
            <li><strong>Tracking</strong> : impressions (affichages) et clics comptabilisés automatiquement dans la liste.</li>
        </ol>

        <div class="shot">
            <div class="shot-bar"><i></i><i></i><i></i><span>/advertisements/create</span></div>
            <div class="shot-body">
                <div class="mock">
                    <div class="row"><span class="lbl">Type de média</span><span class="badge g">Image</span> <span class="badge o">Vidéo</span></div>
                    <div class="row"><span>Emplacement</span><div class="inp" style="width:220px;"></div></div>
                    <div class="row"><span>Intervalle rotation (top_banner)</span><div class="inp" style="width:120px;"></div></div>
                    <div class="row"><span>URL vidéo YouTube/Vimeo</span><div class="inp"></div></div>
                </div>
                <span class="pointer" style="top:30px;right:18px;"><svg width="80" height="42" viewBox="0 0 80 42"><path d="M6 36 C 30 36, 52 14, 70 10" fill="none" stroke="#c8202f" stroke-width="3" stroke-linecap="round"/><path d="M62 2 L71 11 L58 15 Z" fill="#c8202f"/></svg><em>L'intervalle apparaît pour top_banner</em></span>
            </div>
        </div>

        <div class="tip"><strong>Exemple d'utilisation — Style Grand Reporter</strong> : créez 3 publicités avec emplacement « 🎬 Bandeau supérieur », type « Vidéo », collez 3 URLs YouTube différentes, et réglez l'intervalle à 5 secondes. Les 3 vidéos défilent automatiquement en haut de page en autoplay silencieux (respecte les politiques navigateurs).</div>

        <div class="sub">📰 Publicités natives (contenus sponsorisés)</div>
        <ol class="steps">
            <li><strong>Menu « Publicités natives » → « Créer »</strong> : contenus sponsorisés intégrés naturellement dans le flux éditorial (look &amp; feel article).</li>
            <li><strong>Type de média</strong> : Image <strong>ou Vidéo</strong> (YouTube/Vimeo) — même principe que les publicités classiques.</li>
            <li><strong>4 positions disponibles</strong> :
                <ul style="margin:8px 0 0 20px; font-size:12.5px; color:#6b756f;">
                    <li><strong>Homepage</strong> : mélangé dans la grille d'articles de l'accueil</li>
                    <li><strong>Article</strong> : encart sponsorisé dans la page article (au-dessus des commentaires)</li>
                    <li><strong>Sidebar</strong> : barre latérale contextuelle</li>
                    <li><strong>In-article</strong> : intégré dans le flux de lecture</li>
                </ul>
            </li>
            <li><strong>Contenu</strong> : titre, texte d'accroche, nom du sponsor (badge « Sponsorisé par [nom] »).</li>
            <li><strong>Lien de redirection</strong> : cliquer sur la native ad incrémente automatiquement le compteur de clics et redirige vers l'URL configurée (route publique <code>/pub/native-ads/{id}/click</code>).</li>
            <li><strong>Période &amp; activation</strong> : dates optionnelles + statut actif/inactif — même logique que les publicités classiques.</li>
            <li><strong>Rotation intelligente</strong> : si plusieurs native ads actives pour une position, elles s'affichent aléatoirement à chaque visite.</li>
        </ol>

        <div class="sub">⚙️ Bonnes pratiques publicités vidéo</div>
        <ol class="steps">
            <li><strong>Format vidéo</strong> : privilégiez YouTube/Vimeo plutôt qu'upload serveur — plus léger, pas de stockage, bande passante illimitée.</li>
            <li><strong>Autoplay navigateurs</strong> : les vidéos démarrent automatiquement <strong>en mode silencieux</strong> (mute=1) pour respecter les politiques Chrome/Firefox/Safari. L'utilisateur peut activer le son manuellement.</li>
            <li><strong>Ratio 16:9 conseillé</strong> : pour le bandeau supérieur, utilisez des vidéos au format paysage (1920x1080, 1280x720) — le responsive s'adapte automatiquement.</li>
            <li><strong>Durée idéale</strong> : 10-30 secondes pour les pubs en rotation — au-delà, l'utilisateur risque de scroller avant la fin.</li>
            <li><strong>Testez toujours</strong> : après création, vérifiez sur le site public (« Retour au site ») que la vidéo s'affiche et démarre correctement.</li>
            <li><strong>Désactivation rapide</strong> : statut inactif masque immédiatement la pub sans supprimer les stats (impressions/clics conservées).</li>
        </ol>

        <div class="tip warn"><strong>⚠️ Rotation bandeau supérieur</strong> — L'intervalle de rotation (en secondes) ne s'applique <strong>qu'au placement « Bandeau supérieur »</strong>. Pour les autres emplacements, si plusieurs pubs sont actives, le système en choisit une aléatoirement à chaque chargement de page (pas de rotation temporelle).</div>

        <div class="sub">🔗 Liens de redirection &amp; tracking</div>
        <ol class="steps">
            <li><strong>Publicités classiques</strong> : l'URL cible redirige directement (compteur clics incrémenté côté backend).</li>
            <li><strong>Publicités natives</strong> : route publique <code>/pub/native-ads/{id}/click</code> (sans authentification requise) — incrémente le compteur puis redirige vers l'URL configurée.</li>
            <li><strong>Vérifiez les URLs</strong> : testez toujours le lien de redirection après création — une URL invalide génère une erreur 404 ou page d'authentification (si route protégée par erreur).</li>
            <li><strong>Stats en temps réel</strong> : impressions (affichages) et clics visibles dans la liste admin — exportez en CSV pour reporting.</li>
        </ol>

        <div class="tip"><strong>Fil info (breaking news)</strong> — Le bandeau d'actualités urgentes en défilement se gère dans <strong>Menu « Fil info »</strong> (ou marquez un article « Actualité urgente » dans l'éditeur). Le texte du bandeau fil info se configure dans <strong>Menu « Apparence »</strong>.</div>
    </section>

    {{-- ============ LIENS FOOTER ============ --}}
    <section class="guide" id="liens-footer">
        <h2><span class="material-icons">link</span> Liens du footer</h2>
        <p class="g-desc">Personnalisez la colonne « Liens &amp; réseaux » en bas de chaque page.</p>
        <ol class="steps">
            <li><strong>Menu « Liens du footer » → « Ajouter un lien »</strong>.</li>
            <li>Libellé (ex. « Notre chaîne YouTube »), URL, icône optionnelle, ordre d’affichage.</li>
            <li>Cochez « ouvrir dans un nouvel onglet » pour les réseaux sociaux — recommandé.</li>
            <li>Les liens inactifs restent en base mais disparaissent du site.</li>
        </ol>
    </section>

    {{-- ============ BONNES PRATIQUES ============ --}}
    <section class="guide" id="bonnes-pratiques">
        <h2><span class="material-icons">verified_user</span> Bonnes pratiques &amp; Précautions</h2>
        <p class="g-desc">Règles à suivre pour éviter les erreurs et la perte de données depuis l’administration.</p>

        <div class="tip warn"><strong>AVANT toute modification importante</strong> : exportez vos paramètres (Intégrations → Exporter JSON) et vérifiez que les sauvegardes automatiques sont actives dans Coolify.</div>

        <div class="sub">Articles &amp; Contenu</div>
        <ol class="steps">
            <li><strong>Publiez en brouillon d’abord</strong> : rédigez et enregistrez en brouillon, relisez sur le site public (« Retour au site »), puis passez en publié.</li>
            <li><strong>Vérifiez les images</strong> : après upload, cliquez sur « Retour au site » pour confirmer que l’image s’affiche correctement. Si l’image est trop lourde (> 2 Mo), redimensionnez-la avant upload.</li>
            <li><strong>Ne supprimez pas une catégorie utilisée</strong> : désactivez-la plutôt — les articles associés restent accessibles. Si vous devez supprimer, déplacez d’abord les articles vers une autre catégorie.</li>
            <li><strong>Programmez avec précaution</strong> : vérifiez la date/heure et le fuseau horaire avant de programmer une publication. Une erreur d’heure peut publier un article en pleine nuit.</li>
        </ol>

        <div class="sub">Intégrations &amp; Clés API</div>
        <ol class="steps">
            <li><strong>Testez les clés API</strong> : après avoir collé une clé (reCAPTCHA, Scores, IA), testez sur le site public avant de confirmer. Une clé invalide peut bloquer des fonctionnalités.</li>
            <li><strong>Ne partagez pas les clés secrètes</strong> : les clés API ne doivent jamais être partagées ou envoyées par e-mail. Si vous devez collaborer, partagez l’accès admin au lieu des clés.</li>
            <li><strong>Une clé à la fois</strong> : modifiez une seule intégration à la fois et testez avant de passer à la suivante. Modifier plusieurs clés en même temps rend le dépannage difficile.</li>
            <li><strong>Exportez avant modification</strong> : avant de changer les intégrations, exportez le JSON des paramètres pour pouvoir revenir en arrière si nécessaire.</li>
        </ol>

        <div class="sub">Modération &amp; Utilisateurs</div>
        <ol class="steps">
            <li><strong>Validez les contenus avant publication</strong> : relisez les commentaires, offres et messages avant de les approuver. Un contenu inapproprié peut nuire à la réputation du site.</li>
            <li><strong>Attribuez les bons rôles</strong> : ne donnez le rôle Administrateur qu’aux personnes de confiance. Pour les rédacteurs, utilisez le rôle Auteur ; pour les modérateurs, Éditeur.</li>
            <li><strong>Activez la 2FA</strong> : encouragez tous les membres de l’équipe à activer la double authentification pour sécuriser les comptes.</li>
            <li><strong>Surveillez le journal d’activité</strong> : vérifiez régulièrement qui fait quoi. Une activité suspecte peut indiquer un compte compromis.</li>
        </ol>

        <div class="sub">Stockage &amp; Sauvegardes</div>
        <div class="tip warn"><strong>⚠️ DANGER — Ne modifiez PAS le stockage persistant, les volumes Docker ou la configuration Coolify si vous n’êtes pas développeur.</strong> Une mauvaise manipulation peut entraîner la perte définitive de toutes les données (articles, images, utilisateurs). Contactez <a href="https://www.linkedin.com/in/kossi-victoire-azonoutsou/" target="_blank" rel="noopener noreferrer">SAMVICdev</a> pour toute intervention technique.</div>
        <ol class="steps">
            <li><strong>Ne modifiez pas le stockage persistant sans sauvegarde</strong> : avant de changer ou supprimer un volume Docker, faites une sauvegarde manuelle via Coolify.</li>
            <li><strong>Vérifiez les sauvegardes</strong> : confirmez que les sauvegardes automatiques s’exécutent (Coolify → Sauvegardes → Exécutions). « Waiting » n’est pas suffisant — il faut voir des exécutions réussies.</li>
            <li><strong>Testez la restauration</strong> : faites un test de restauration sur un environnement de test avant d’en avoir besoin en production.</li>
            <li><strong>Conservez des copies locales</strong> : exportez régulièrement les paramètres en JSON et gardez une copie sur votre ordinateur.</li>
        </ol>

        <div class="tip"><strong>En cas de doute</strong> : n’hésitez pas à contacter le support technique ou à demander conseil dans le journal d’activité avant une action risquée (suppression de données, modification de configuration). Il vaut mieux perdre 5 minutes à demander que des heures à corriger une erreur.</div>
    </section>

    {{-- ============ SAUVEGARDE ============ --}}
    <section class="guide" id="sauvegarde">
        <h2><span class="material-icons">backup</span> Sauvegarde &amp; Restauration</h2>
        <p class="g-desc">Exportez et restaurez vos paramètres en un clic — idéal avant de modifier l’apparence ou les intégrations.</p>

        <div class="shot">
            <div class="shot-bar"><i></i><i></i><i></i><span>/integrations</span></div>
            <div class="shot-body">
                <div class="mock">
                    <div class="row"><span class="lbl">Actions de sauvegarde</span><span class="btn-m">Exporter JSON</span> <span class="btn-g">Importer JSON</span></div>
                    <div class="row"><span>Fichier téléchargé</span><span class="badge g">lepatriote-settings-2026-12-21.json</span></div>
                </div>
                <span class="pointer" style="top:14px;right:18px;"><svg width="80" height="38" viewBox="0 0 80 38"><path d="M6 32 C 30 32, 52 12, 70 8" fill="none" stroke="#c8202f" stroke-width="3" stroke-linecap="round"/><path d="M62 0 L71 9 L58 13 Z" fill="#c8202f"/></svg><em>Exporte tous les paramètres</em></span>
            </div>
        </div>

        <ol class="steps">
            <li><strong>Exporter les paramètres</strong> : Admin → Intégrations &amp; API (ou Apparence) → bouton « Exporter JSON ». Un fichier <code>lepatriote-settings-YYYY-MM-DD.json</code> se télécharge avec tous vos réglages (couleurs, réseaux sociaux, clés API, contact, etc.).</li>
            <li><strong>Stocker les sauvegardes</strong> : renommez le fichier pour identifier la version (ex. <code>settings-avant-redesign.json</code>, <code>settings-production.json</code>). Gardez plusieurs versions sur votre ordinateur.</li>
            <li><strong>Restaurer</strong> : Admin → Intégrations &amp; API → formulaire d'import → sélectionnez le fichier JSON → cliquez « Importer ». Tous les paramètres sont restaurés en un clic.</li>
            <li><strong>Quand utiliser</strong> : avant un changement de design, avant de modifier les intégrations, ou pour basculer entre plusieurs configurations (test vs production).</li>
        </ol>

        <div class="tip"><strong>Les clés API sont sécurisées</strong> — le fichier JSON contient toutes les clés mais elles sont stockées chiffrées dans la base. Si vous partagez un fichier JSON, révisez les clés sensibles avant import.</div>
    </section>

    {{-- ============ DEPANNAGE ============ --}}
    <section class="guide" id="depannage">
        <h2><span class="material-icons">build</span> Dépannage &amp; questions fréquentes</h2>
        <p class="g-desc">Les problèmes les plus courants et leurs solutions.</p>
        <div class="faq">
            <details>
                <summary>Je n’arrive pas à me connecter à l’administration</summary>
                <div class="faq-body">Vérifiez l’URL secrète (demandez-la à l’administrateur), l’e-mail et le mot de passe. Si le compte a la 2FA, saisissez le code de votre application d’authentification. Après 5 échecs, patientez quelques minutes.</div>
            </details>
            <details>
                <summary>La page /scores affiche « Scores non configurés »</summary>
                <div class="faq-body">Il manque la clé API-Sports. <strong>Ne modifiez PAS cette clé si vous n’êtes pas développeur.</strong> Contactez <a href="https://www.linkedin.com/in/kossi-victoire-azonoutsou/" target="_blank" rel="noopener noreferrer">SAMVICdev</a> pour configurer les intégrations.</div>
            </details>
            <details>
                <summary>Les scores ne se mettent pas à jour</summary>
                <div class="faq-body">C’est normal : le site interroge l’API toutes les 15 minutes pour respecter la limite gratuite. Les matchs en direct peuvent donc avoir jusqu’à 15 min de retard — suffisant pour un site d’info, pas pour un suivi minute par minute.</div>
            </details>
            <details>
                <summary>Le formulaire de contact n’affiche pas la case « Je ne suis pas un robot »</summary>
                <div class="faq-body">Les clés reCAPTCHA ne sont pas encore configurées. <strong>Ne modifiez PAS ces clés si vous n’êtes pas développeur.</strong> Contactez <a href="https://www.linkedin.com/in/kossi-victoire-azonoutsou/" target="_blank" rel="noopener noreferrer">SAMVICdev</a> pour configurer les intégrations.</div>
            </details>
            <details>
                <summary>Les commentaires n’arrivent pas / les e-mails ne partent pas</summary>
                <div class="faq-body">Vérifiez la configuration SMTP dans « E-mails (SMTP) ». <strong>Ne modifiez PAS la configuration SMTP si vous n’êtes pas développeur.</strong> Contactez <a href="https://www.linkedin.com/in/kossi-victoire-azonoutsou/" target="_blank" rel="noopener noreferrer">SAMVICdev</a> pour tout problème technique.</div>
            </details>
            <details>
                <summary>Un article importé par RSS est hors sujet ou mal classé</summary>
                <div class="faq-body">Les imports arrivent en brouillon : ouvrez-le dans Articles, corrigez la rubrique/type, ajustez le titre si besoin, puis publiez — ou supprimez-le si la source est défaillante.</div>
            </details>
            <details>
                <summary>Je veux changer l’adresse de l’administration</summary>
                <div class="faq-body"><strong>Modification technique réservée aux développeurs.</strong> La variable ADMIN_PATH dans le fichier backend/.env (puis <code>php artisan config:clear</code>). Contactez <a href="https://www.linkedin.com/in/kossi-victoire-azonoutsou/" target="_blank" rel="noopener noreferrer">SAMVICdev</a> pour cette modification.</div>
            </details>
            <details>
                <summary>Comment ajouter un membre à l’équipe ?</summary>
                <div class="faq-body">Admin → Utilisateurs → « Créer » : nom, e-mail, rôle (Auteur = rédaction, Éditeur = + modération, Administrateur = tout). Il reçoit un e-mail pour définir son mot de passe.</div>
            </details>
            <details>
                <summary>Les images ne s’affichent plus après un déploiement</summary>
                <div class="faq-body">Le stockage persistant doit être configuré dans Coolify. <strong>Ne modifiez PAS le stockage persistant si vous n’êtes pas développeur.</strong> Contactez <a href="https://www.linkedin.com/in/kossi-victoire-azonoutsou/" target="_blank" rel="noopener noreferrer">SAMVICdev</a> pour cette intervention technique.</div>
            </details>
            <details>
                <summary>Les articles ont disparu après un déploiement</summary>
                <div class="faq-body">Assurez-vous que la base de données MariaDB a un volume persistant. <strong>Ne modifiez PAS la configuration Coolify ou les volumes Docker si vous n’êtes pas développeur.</strong> Contactez <a href="https://www.linkedin.com/in/kossi-victoire-azonoutsou/" target="_blank" rel="noopener noreferrer">SAMVICdev</a> pour cette intervention technique.</div>
            </details>
            <details>
                <summary>Google AdSense ne valide pas mon site</summary>
                <div class="faq-body">Le code AdSense doit être inséré dans le &lt;head&gt; de la page. Vérifiez que le code est bien dans le source de la page d'accueil (clic droit → Afficher le code source → cherchez ca-pub-XXXXX). Si le code est là mais AdSense refuse, utilisez la méthode ads.txt ou la balise meta (disponibles dans Intégrations). Le crawler AdSense peut prendre quelques heures à scanner le site.</div>
            </details>
            <details>
                <summary>Les pubs AdSense ne s'affichent pas</summary>
                <div class="faq-body">Vérifiez que la case « Activer les publicités AdSense » est cochée dans Intégrations, que le code global est collé, et que les codes d'unités publicitaires sont dans les bons champs. AdSense peut mettre 24-48h à commencer à diffuser des pubs après validation.</div>
            </details>
            <details>
                <summary>Comment gérer les dons reçus ?</summary>
                <div class="faq-body">Admin → Dons : liste tous les dons avec leur statut. Changez le statut de « En attente » à « Payé » après avoir reçu le paiement (Mobile Money, carte, etc.). Le compteur rouge sur l'onglet Dons indique les dons en attente.</div>
            </details>
            <details>
                <summary>Comment créer des plans d'abonnement ?</summary>
                <div class="faq-body">Admin → Plans : créez un plan avec nom, slug, description, prix mensuel/annuel, fonctionnalités et limites (max articles, max pubs). Cochez « Actif » pour le rendre disponible aux utilisateurs. Les utilisateurs s'abonnent via /subscriptions.</div>
            </details>
            <details>
                <summary>Comment sauvegarder mes paramètres avant modification ?</summary>
                <div class="faq-body">Admin → Intégrations &amp; API → bouton « Exporter JSON ». Le fichier téléchargé contient tous vos réglages. Pour restaurer, utilisez le formulaire d'import sur la même page. Voir la section <a href="#sauvegarde">Sauvegarde &amp; Restauration</a>.</div>
            </details>
        </div>
    </section>
</div>
@endsection
