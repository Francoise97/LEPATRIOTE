# Journal du projet — Le Patriote

> Historique complet des travaux réalisés sur le projet, des méthodes employées et des règles de travail.
> Couverture : du 4 novembre 2026 (initialisation) au 29 novembre 2026.

---

## 1. Présentation du projet

**Le Patriote** est un site d'actualités togolais (politique, économie, société, sport, international) comprenant :

- Un **site public** : accueil, articles, rubriques, emplois & stages, contact, pages légales, newsletter
- Un **espace admin** : rédaction, modération, sources RSS, publicités, pronostics, statistiques
- Une **newsletter** professionnelle : double opt-in, désinscription, campagnes, automatisation Brevo
- Des modules annexes : pronostics sportifs, fil d'info (breaking news), bannières publicitaires

### Stack technique

| Couche | Technologie |
|---|---|
| Backend | Laravel 13 (PHP 8.5), Inertia.js |
| Frontend | React 19 (accueil) + Blade (pages internes et admin) + Vite 8 |
| Base de données | MySQL/MariaDB (migration depuis SQLite) |
| Flux RSS | SimplePie |
| Emails | SMTP + API Brevo v3 |
| Icônes | Material Icons auto-hébergées (WOFF2) |

### Arborescence

```
LEPATRIOTE/
├── backend/                 # Application Laravel (artisan, app/, routes/)
├── resources/               # Vues Blade + React (js/, views/, css/)
├── DOSSIER_LE_PATRIOTE/     # Cahier des charges, maquette, documentation
├── DEPLOIEMENT.md           # Checklist de mise en ligne
├── JOURNAL_PROJET.md        # Ce fichier
└── README.md
```

> Les vues Laravel sont dans `resources/views` à la racine (le gestionnaire de vues Laravel a deux chemins). Exception : la surcharge de pagination vit dans `backend/resources/views/vendor/pagination/`.

---

## 2. Journal chronologique complet

### 4 novembre 2026 — Initialisation

- Initialisation du dépôt GitHub `Francoise97/LEPATRIOTE`
- Décision de séparer chaque fonctionnalité sur sa propre branche
- Premier commit de structure du projet

### 6 novembre 2026 — Socle applicatif

- Mise en place du socle Laravel + Inertia + React
- Sessions de développement itératives du cœur de la plateforme (points de contrôle réguliers)

### 9 novembre 2026 — Expérience mobile et médias

- Amélioration de l'expérience mobile du site
- Enrichissement des médias (galerie photos/vidéos sur les articles)
- Fusion de la branche de travail dans `main`

### 17 novembre 2026 — Documentation et pipeline RSS

- Rédaction du **cahier des charges initial** et du **cahier des charges de l'état réel** (`DOSSIER_LE_PATRIOTE/`)
- Ajout des **estimations de tâches, coûts et prix marché** par technologie (devis en FCFA pour 2 développeurs)
- **Import de l'image à la une** des articles RSS
- **Correction des flux RSS** : contournement du blocage User-Agent (en-tête navigateur personnalisé)

### 18 novembre 2026 — Administration et automatisation

- **Gestion des utilisateurs** dans l'admin (rôles : admin, éditeur, auteur)
- **Automatisation de l'import RSS** : les sources sont lues depuis la base de données (plus d'URL en dur), import planifié
- Sources actives : Le Monde, Togo First, Togo Actualité — import en **brouillon** uniquement, déduplication par slug, mapping des catégories FR/EN

### 19 novembre 2026 — Module Emplois et refonte design

- **Module Emplois & Stages** complet : CRUD admin + pages publiques (`/emplois`, soumission d'offre, fiche offre)
- **Refonte de la charte UI/UX** : plusieurs itérations de design (identité magazine, palette vert éditorial/ivoire/rouge/or)
- **Intégration de la maquette officielle** : header/footer partagés, grille moderne, onglets « Les plus lus », nouveau **logo officiel** (emblème PNG transparent + wordmark)

### 20-21 novembre 2026 — Modules complémentaires et fiabilisation

- **Pronostics sportifs** : module admin CRUD + affichage public
- **Messages de contact** : formulaire public + réception en admin avec modération
- **Authentification renforcée** : double authentification TOTP (2FA) avec page de challenge
- **Index plein texte MySQL** sur les articles (recherche rapide)
- **Liens du footer** gérables en admin (libellé, URL, icône, ordre, visibilité)
- **Newsletter** : passage au **double opt-in** (confirmation par email) + désinscription par lien unique
- **Journal d'activité** admin : traçabilité des actions de rédaction
- Migration SQLite → **MySQL/MariaDB** (78 articles transférés)

### 29 novembre 2026 — Fiabilisation globale (grosse itération)

#### Administration
- **Modération unifiée** : commentaires + offres + messages sur une seule page, **actions en masse**, filtres par type, **badge compteur dans l'onglet navigateur**, réponse au recruteur par email
- **Publication programmée** des articles (statut « Programmé », publication auto toutes les 5 min)
- **Duplication d'article**, recherche admin, filtre par statut, raccourcis clavier (N/M/D), Ctrl+S brouillon, compteur de mots
- **Exports CSV** (offres, abonnés) compatibles Excel
- **Journal d'activité** visible sur le tableau de bord + stats « articles les plus vus »
- **Tâches planifiées** : digest modération 7h30, purge commentaires refusés >30j (4h), optimisation images hebdo, backup BDD 3h
- **Aperçu multi-écrans** réaliste : bureau Windows (taskbar, horloge live, menu Démarrer fonctionnel, veille), tablette, smartphone (barre d'état, encoce caméra, paysage/portrait, effet 3D)
- **Sidebar admin** : menu scrollable (plus d'items coupés)

#### Newsletter et emails
- **Page admin E-mails (SMTP)** : configuration Brevo complète (hôte, port, identifiant, clé SMTP, chiffrement, expéditeur) + **test d'envoi** — tout en BDD, sans `.env`
- **Clé API Brevo** pour l'automatisation : `newsletter:brevo-sync` (contacts/listes) et `newsletter:brevo-send` (campagnes, `--dry-run`, `--limit`)
- **Génération de newsletter par IA** : fournisseurs OpenAI/Mistral/Anthropic, clé en admin, bouton « Générer avec l'IA » dans la page Newsletter + commande `newsletter:ai-draft`
- **Double opt-in** complet : confirmation, bienvenue, désinscription par abonné dans chaque email

#### Configuration sans code
- **Intégrations & API** : Google Analytics 4, Matomo, 7 réseaux sociaux (→ SEO `sameAs`), clé IA
- **Apparence** : slogan, polices, couleurs, logo, **mentions légales éditables**
- **Liens du footer** : colonne « Liens & réseaux » sur toutes les pages

#### SEO
- **Données structurées JSON-LD** : NewsArticle + BreadcrumbList (articles), CollectionPage (catégories), Organization + WebSite + sameAs (accueil)
- **Sitemap enrichi** avec `lastmod`, meta `article:published_time`
- **Pagination personnalisée** aux couleurs du site (numéros, flèches, mode sombre, mobile)

#### Performance et données mobiles
- **Icônes Material Icons** : TTF 356 Ko → WOFF2 128 Ko, `font-display: block` + preload
- **Optimisation images** : `ImageOptimizer` (JPEG q80, max 1920px) — −4,5 Mo sur les uploads, appliquée aux imports RSS et uploads admin, commande `images:optimize` planifiée
- **`.htaccess`** : cache navigateur (assets 1 an, images 30j) + compression gzip
- **Compteur de vues** enfin fonctionnel : dédupliqué par session, robots et équipe exclus

#### Mode sombre et responsive
- **Mode sombre complet** : `html[data-theme="dark"]` + overrides de toutes les surfaces (bug des `:root` locaux corrigé)
- **Mobile** : topbar épurée, sections fluides, chips en scroll horizontal
- **Pages publiques** : lien « Connexion » retiré de la topbar, bouton thème stylé

#### Divers
- **Confiance proxy** (`TrustProxies`) pour le partage via tunnel ngrok
- **Documentation** : `DEPLOIEMENT.md` (checklist mise en ligne), `JOURNAL_PROJET.md`
- **Tests** : 58 tests / 319 assertions, tous verts

---

## 3. Comment les choses ont été faites

### Patterns et conventions

- **Configuration en BDD** : `App\Models\Setting::get/set` — toute clé API, SMTP, analytics, réseaux sociaux, mentions légales se gèrent en admin sans toucher `.env`
- **Vues partagées** : `partials/seo` (meta + JSON-LD + analytics), `partials/chrome-styles` (CSS + dark mode), `partials/header`/`footer`
- **Commandes artisan** pour l'automatisation : RSS, Brevo, digest, purge, publication, optimisation images, backup, génération IA
- **Middleware** : `SetLocale`, `RequireTwoFactor`, `TrustProxies`, `EnsureEditor`
- **Imports RSS** : brouillons uniquement, jamais de publication automatique, déduplication par slug

### Commandes essentielles

```bash
# Serveur local (depuis backend/)
php artisan serve --host=127.0.0.1 --port=8000

# Frontend (OBLIGATOIRE depuis backend/)
cd backend && npm run build

# Après modification d'une vue Blade
php artisan view:clear    # view:cache en production

# Tests
php artisan test

# Commandes métier
php artisan images:optimize [--dry-run]
php artisan newsletter:ai-draft "sujet" [--articles=5] [--file=x.txt]
php artisan newsletter:brevo-sync [--list=ID]
php artisan newsletter:brevo-send "Sujet" --body="..." [--dry-run] [--limit=50]
php artisan moderation:digest
php artisan backup:database
```

### Partage externe (ngrok)

```powershell
ngrok http --url=<domaine-ngrok-free> 8000
```

Le middleware `TrustProxies` est requis pour que Laravel génère les bonnes URL à travers le tunnel.

---

## 4. Règles de travail

### Git

- **Auteur des commits** : `AZONOUTSOU KOSSI SAMVICdev <SAMVICdev@users.noreply.github.com>`
- **Ne jamais committer** : `.env`, `.env.sqlite-backup`, `.env.production`, `.vite/`, `storage/` (couvert par `.gitignore`)
- Messages de commit en français, style descriptif
- Ne pas pousser sans demande explicite

### Code

- **Blade** : toujours un espace avant `@directive` collé à du texte (`mot @endif` correct / `mot@endif` incorrect — non compilé)
- **Pages publiques** : inclure `partials/seo` + `partials/chrome-styles` + `partials/header`/`footer`
- **Secrets** : jamais en dur — `Setting` (admin) ou `config/*.php` + `.env`
- **Images uploadées** : toujours via `ImageOptimizer`
- **Nouvelles pages admin** : entrée menu dans `admin/layout.blade.php` + routes groupe `admin.` + contrôle d'accès (`ensureAdministrator()` ou middleware `editor`)
- Code compact, pas de commentaires superflus

### Vérifications avant de finir

1. `php artisan view:clear` après modif Blade
2. `npm run build` (depuis `backend/`) après modif React/CSS
3. `php artisan test` si logique PHP touchée
4. Pages vérifiées en 200
5. **Mode sombre** et **mobile** vérifiés pour tout nouvel élément public

### Pièges connus

| Piège | Solution |
|---|---|
| `artisan serve` meurt avec le shell | Relancer en processus détaché PowerShell `Start-Process` |
| ngrok tombe | `ngrok http --url=<domaine> 8000` |
| Erreur 500 après modif Blade | `php artisan view:clear` |
| Build Vite | Toujours `cd backend` d'abord |
| Surcharge `pagination::` | Dans `backend/resources/views/vendor/pagination/` |
| Emails en local | `MAIL_MAILER=log` → `laravel.log` |

---

## 5. État actuel et reste à faire

### ✅ Terminé

Tout le développement : site public, admin complet, newsletter/Brevo/IA, SEO, performances, mode sombre, responsive, aperçus réalistes, documentation. **58/58 tests verts, code poussé sur GitHub.**

### ⏳ Reste (hors code)

1. **Déploiement** : hébergeur + domaine + HTTPS + cron `schedule:run` → `DEPLOIEMENT.md`
2. **Clés réelles** en admin : Brevo SMTP/API, analytics, réseaux sociaux, IA (optionnel)
3. **Mentions légales** : vraies informations dans l'admin
4. **Google Search Console** : soumettre `sitemap.xml` après mise en ligne
5. **Contenu** : publier les brouillons RSS, vraie rédaction

### 💡 Idées non réalisées (sur demande)

- Page « Toutes les actualités » (`/actualites`) paginée
- Page auteur + filtre admin par rédacteur
- WebP/AVIF avec `<picture>`
- Bannière cookies (si analytics activé)
- PWA complète

---

*Journal mis à jour au 29/11/2026 — à maintenir à chaque phase de travail.*
