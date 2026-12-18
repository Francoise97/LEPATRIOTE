<div align="center">

<img src="backend/public/images/logo.png" alt="Le Patriote" width="140" />

# Le Patriote

### Site d'actualités togolais — informations, emplois & newsletter

[![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?style=flat-square&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.5-777BB4?style=flat-square&logo=php&logoColor=white)](https://www.php.net)
[![React](https://img.shields.io/badge/React-19-61DAFB?style=flat-square&logo=react&logoColor=black)](https://react.dev)
[![Inertia](https://img.shields.io/badge/Inertia.js-3-9553E9?style=flat-square&logo=inertia&logoColor=white)](https://inertiajs.com)
[![Vite](https://img.shields.io/badge/Vite-8-646CFF?style=flat-square&logo=vite&logoColor=white)](https://vite.dev)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind-3-06B6D4?style=flat-square&logo=tailwindcss&logoColor=white)](https://tailwindcss.com)
[![Alpine.js](https://img.shields.io/badge/Alpine.js-3-77C1D2?style=flat-square&logo=alpinedotjs&logoColor=white)](https://alpinejs.dev)
[![MySQL](https://img.shields.io/badge/MySQL-8-4479A1?style=flat-square&logo=mysql&logoColor=white)](https://www.mysql.com)
[![SimplePie](https://img.shields.io/badge/RSS-SimplePie-2B6CB0?style=flat-square)](https://simplepie.org)
[![Brevo](https://img.shields.io/badge/Newsletter-Brevo-0B996E?style=flat-square)](https://www.brevo.com)

</div>

---

## Présentation

**Le Patriote** est une plateforme d'information numérique dédiée au Togo : politique, économie, société, sport et international. Le site combine un **portail d'actualités** public, un **back-office de rédaction** complet et une **newsletter professionnelle** avec segmentation et campagnes automatisées.

## Fonctionnalités

### 🌐 Site public
- Page d'accueil moderne : articles à la une, « Les plus lus », rubriques, breaking news
- Articles avec compteur de vues, commentaires modérés et likes
- Rubriques par catégorie avec pagination
- Page **Emplois & Stages** : offres d'emploi, soumission d'offres par les recruteurs
- Formulaire de **contact** avec réception en admin + **reCAPTCHA** anti-spam
- **Scores en direct** : page `/scores` — tous les matchs du jour via API-Sports, toutes compétitions
- **Pages d'erreur animées** (403, 404, 500, 503) + **bannière cookies** avec politique de confidentialité complète
- **Newsletter** : inscription avec double opt-in, désinscription par lien unique
- **SEO complet** : données structurées JSON-LD (NewsArticle, Breadcrumb, Organization), sitemap enrichi, Open Graph
- **Mode sombre** automatique + **responsive** mobile/tablette/desktop
- Partage multi-écrans intégré à l'admin (aperçu réaliste PC, tablette, smartphone)

### ⚙️ Back-office admin (URL secrète via `ADMIN_PATH`)
- **URL personnalisée** : l'admin n'est pas sur `/admin` — le chemin est défini par `ADMIN_PATH` dans `.env` (ex. `/espace-redaction`), accessible par le raccourci `Ctrl+Alt+A`
- **Centre d'aide intégré** : 14 tutoriels illustrés avec flèches (rédaction, modération, intégrations, dépannage)
- **Rédaction** : CRUD articles avec éditeur riche, images optimisées, publication programmée, duplication, brouillons, raccourcis clavier, compteur de mots, type « Pointe de vue »
- **Modération unifiée** : commentaires, offres d'emploi et messages de contact sur une seule page — actions en masse, filtres, badge de notification dans l'onglet navigateur
- **Sources RSS** : agrégation de flux externes (Le Monde, Togo First…) en brouillons, déduplication, mapping des catégories
- **Newsletter** : abonnés, campagnes, exports CSV, génération de contenu par IA, synchronisation Brevo
- **Statistiques** : articles les plus vus, journal d'activité, digest de modération quotidien
- **Configuration sans code** : apparence (logo, couleurs, polices), mentions légales, liens du footer, analytics (GA4/Matomo), réseaux sociaux, clés API, SMTP/Brevo
- **Sécurité** : authentification à deux facteurs (TOTP), rôles admin/éditeur/auteur

### 🤖 Automatisations
| Tâche | Fréquence |
|---|---|
| Publication des articles programmés | Toutes les 5 min |
| Import des flux RSS | Horaire |
| Digest de modération | Quotidien 7h30 |
| Purge des commentaires refusés | Quotidien 4h |
| Optimisation des images | Hebdomadaire |
| Sauvegarde de la base | Quotidien 3h |

## Stack technique

| Couche | Technologie | Rôle |
|---|---|---|
| Backend | ![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?style=flat-square&logo=laravel&logoColor=white) | Framework PHP, routage, Eloquent, files d'attente |
| API front | ![Inertia](https://img.shields.io/badge/Inertia-3-9553E9?style=flat-square) | Pont Laravel ↔ React sans API REST |
| Frontend | ![React](https://img.shields.io/badge/React-19-61DAFB?style=flat-square&logo=react&logoColor=black) | Page d'accueil dynamique |
| Templates | Blade | Pages publiques internes + tout l'admin |
| Build | ![Vite](https://img.shields.io/badge/Vite-8-646CFF?style=flat-square&logo=vite&logoColor=white) | Bundling assets + HMR |
| CSS | ![Tailwind](https://img.shields.io/badge/Tailwind-3-06B6D4?style=flat-square&logo=tailwindcss&logoColor=white) + Alpine.js | Styles utilitaires + interactivité légère |
| BDD | ![MySQL](https://img.shields.io/badge/MySQL-8-4479A1?style=flat-square&logo=mysql&logoColor=white) | Données (SQLite possible en dev) |
| RSS | ![SimplePie](https://img.shields.io/badge/SimplePie-1.9-2B6CB0?style=flat-square) | Agrégation des flux d'actualités |
| Emails | ![Brevo](https://img.shields.io/badge/Brevo-API_v3-0B996E?style=flat-square) | Campagnes newsletter + SMTP |
| IA | OpenAI / Mistral / Anthropic | Génération de newsletters (optionnel) |
| Icônes | Material Icons (WOFF2 auto-hébergé) | Police d'icônes optimisée 128 Ko |
| Images | GD (PHP) | Optimisation automatique JPEG q80, max 1920px |

## Structure du projet

```
LEPATRIOTE/
├── backend/                  # Application Laravel (artisan, app/, routes/, public/)
├── resources/                # Vues Blade + pages React + CSS partagé
│   ├── js/Pages/             #   Composants React (accueil, admin)
│   ├── views/                #   Vues Blade (public, auth, admin)
│   └── css/                  #   Feuille de style globale
├── logo.png                  # Logo officiel du projet
├── backup_lepatriote.sql     # Dump de la base de données (migration prod)
├── DEPLOIEMENT.md            # Checklist de mise en ligne
├── JOURNAL_PROJET.md         # Historique complet des travaux
└── README.md
```

## Installation (développement)

**Prérequis** : PHP 8.3+, Composer, Node.js 20+, MySQL/MariaDB

```bash
# 1. Backend
cd backend
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed

# 2. Frontend (build depuis backend/)
npm install
npm run build        # ou npm run dev pour le HMR

# 3. Lien storage + démarrage
php artisan storage:link
php artisan serve --host=127.0.0.1 --port=8000
```

Le site est accessible sur `http://127.0.0.1:8000` et l'admin sur le chemin défini par `ADMIN_PATH` (ex. `/espace-redaction`) — aucun lien public ne mène à l'admin.

## Commandes utiles

```bash
php artisan test                            # Suite de tests
php artisan rss:import                      # Import de toutes les sources actives
php artisan rss:import "https://flux/rss"   # Import d'un flux précis
php artisan articles:publish-scheduled      # Publie les articles programmés
php artisan moderation:digest               # Digest quotidien de modération
php artisan comments:purge-rejected         # Purge des commentaires refusés (>30 j)
php artisan images:optimize [--dry-run]     # Optimise les images existantes
php artisan backup:database                 # Sauvegarde de la base
php artisan newsletter:ai-draft "sujet"     # Brouillon newsletter par IA
php artisan newsletter:brevo-sync           # Synchronise les contacts Brevo
php artisan newsletter:brevo-send "Objet" --body="..." --dry-run
php artisan admin:promote email@exemple.com # Donne le rôle admin à un compte
php artisan schedule:run                    # Exécute les tâches planifiées
php artisan view:clear                      # Recompile les vues Blade
```

## Configuration

Tout se gère **sans toucher au code** depuis l'admin :

| Besoin | Page admin |
|---|---|
| SMTP, Brevo, emails test | E-mails (SMTP) |
| Clés API, GA4, Matomo, réseaux sociaux, IA | Intégrations & API |
| Logo, couleurs, polices, mentions légales | Apparence |
| Liens du footer | Liens du footer |
| Flux RSS | Sources |

## État du projet

- ✅ **Développement terminé** : site public, back-office, newsletter, SEO, performances, mode sombre, tests automatisés
- ✅ **Configuration 100 % admin** : aucune clé API ni réglage ne nécessite de modifier le code
- ⏳ **En attente** : déploiement en production (voir `DEPLOIEMENT.md`), clés réelles (Brevo, analytics, IA optionnelle), mentions légales, soumission du sitemap

## Déploiement

La mise en ligne complète (hébergeur, domaine, HTTPS, base de données, cron, Search Console) est documentée pas à pas dans **[DEPLOIEMENT.md](DEPLOIEMENT.md)**.

L'historique détaillé des travaux réalisés est dans **[JOURNAL_PROJET.md](JOURNAL_PROJET.md)**.

Le manuel d'utilisation complet (rédaction, modération, configuration, dépannage) est dans **[GUIDE_UTILISATION.md](GUIDE_UTILISATION.md)**.

---

<div align="center">
<sub>Le Patriote — Site d'actualités togolais</sub>
</div>
