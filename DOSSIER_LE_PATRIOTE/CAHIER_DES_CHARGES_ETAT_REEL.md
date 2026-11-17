# CAHIER DES CHARGES — ÉTAT RÉEL DU PROJET
## Le Patriote — Site d'actualité

> Document de référence décrivant **ce qui est réellement implémenté** dans le code
> (novembre 2026), par opposition au cahier des charges initial.

---

## 1. STACK TECHNIQUE

| Couche | Technologie |
|---|---|
| Backend | Laravel 13 (PHP 8.5) |
| Frontend public | Blade + React 19 via Inertia.js |
| Frontend admin | Vite 8 + Tailwind CSS 3 + Alpine.js |
| Base de données | SQLite (dev) / MariaDB prévu (dump `backup_lepatriote.sql`) |
| Flux RSS | SimplePie |
| Build | Composer + npm |

---

## 2. MODULES IMPLÉMENTÉS

### 2.1 Site public
- Page d'accueil avec articles publiés, articles à la une
- Page article (`/article/{slug}`) : contenu, auteur, catégorie, images
- Pages catégories (`/category/{slug}`)
- Commentaires sur les articles
- Likes sur les articles
- Newsletter (inscription)
- Breaking news (fil d'info en haut de page)
- Publicités (bannières gérées en admin)

### 2.2 Back-office admin (`/admin`)
| Section | Route | Fonction |
|---|---|---|
| Dashboard | `/admin` | Vue d'ensemble |
| Articles | `/admin/articles` | CRUD complet, publication |
| Catégories | `/admin/categories` | CRUD rubriques |
| Publicités | `/admin/advertisements` | CRUD bannières |
| Breaking news | `/admin/breaking-news` | Fil d'info + libellé |
| Sources RSS | `/admin/sources` | Ajout flux, import, confiance |
| Paramètres | `/admin/settings` | Configuration du site |
| Aperçu | `/admin/preview` | Prévisualisation du site |

### 2.3 Pipeline d'import RSS (agrégateur)
1. **Enregistrement** : l'admin ajoute une source (URL du flux, catégorie par défaut, pays) dans `/admin/sources`
2. **Validation** : la source doit être `is_active` **et** `is_trusted` pour être importée
3. **Import** : `php artisan rss:import` (SimplePie) — planifié **toutes les heures**
4. **Résultat** : articles créés en **brouillon** (`status = draft`), jamais publiés automatiquement
5. **Classement** : catégories du flux mappées vers les rubriques du site (alias FR/EN : `sports`→`sport`, `politics`→`politique`, etc.)
6. **Déduplication** : par slug — un article déjà présent est ignoré
7. **Images** : image à la une téléchargée et stockée localement (vignette media, enclosure, ou premier `<img>`)
8. **Relecture** : l'éditeur modifie puis passe le statut à `published` dans `/admin/articles`

Sources planifiées dans `routes/console.php` :
- `https://www.lemonde.fr/rss/une.xml` ✅ fonctionnel
- `https://www.togofirst.com/feed` ⚠️ timeout
- `https://www.republicoftogo.com/feed` ⚠️ URL morte (404)

### 2.4 Rôles utilisateurs
| Rôle | Accès |
|---|---|
| `admin` | Tout (sources, paramètres, articles) |
| `editor` | Articles, catégories, contenu |
| `author` | Ses propres articles |
| Lecteur | Site public uniquement |

Middlewares : `auth` (connecté) + `editor` (éditeur/admin).

---

## 3. MODÈLE DE DONNÉES (tables principales)

`users`, `categories`, `articles`, `tags`, `article_tag`, `comments`,
`article_likes`, `countries`, `media`, `settings`, `newsletters`,
`news_sources`, `advertisements`, `breaking_news`

Champs notables sur `articles` : `status` (draft/published), `source_id`,
`source_url`, `country_id`, `is_featured`, `is_breaking`, `views_count`,
`likes_count`, `reading_time`, `meta_title`, `meta_description`.

---

## 4. CE QUI RESTE À FAIRE

### Sécurité / Production
- [ ] `APP_ENV=production` + `APP_DEBUG=false` au déploiement
- [ ] HTTPS obligatoire
- [ ] Mot de passe admin robuste (actuellement `password` en local)
- [ ] Sauvegardes automatiques de la BDD
- [ ] Compte cron/scheduler en production (`schedule:run`)

### Fonctionnel
- [ ] Corriger les URLs des flux togofirst / republicoftogo
- [ ] Filtres par mots-clés sur les sources (actuellement : catégories seules)
- [ ] Page "Brouillons à valider" dédiée avec publication rapide
- [ ] Vérifier l'envoi réel des newsletters (actuellement `MAIL_MAILER=log`)

### Contenu / Légal
- [ ] Politique de republication (droits d'auteur des articles importés)
- [ ] Pages légales : À propos, Contact, Mentions légales
- [ ] Tests responsive mobile complets

---

## 5. COMPTES DE TEST (local)

| Rôle | Email | Mot de passe |
|---|---|---|
| Admin | `admin@lepatriote.local` | `password` |

---

## 6. COMMANDES UTILES

```bash
# Démarrer le site (2 terminaux)
php artisan serve
npm run dev

# Scheduler RSS (requis pour les imports auto)
php artisan schedule:work

# Import manuel
php artisan rss:import "URL_DU_FLUX" --category=slug
php artisan rss:import --source=ID_SOURCE

# Base de données
php artisan migrate
php artisan db:seed
```
