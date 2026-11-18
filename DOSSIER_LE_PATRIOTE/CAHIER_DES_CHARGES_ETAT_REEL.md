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
3. **Import** : `php artisan rss:import` (SimplePie) — **automatique toutes les heures** pour toutes les sources `actives + vérifiées` de la base (plus d'URL en dur)
4. **Résultat** : articles créés en **brouillon** (`status = draft`), jamais publiés automatiquement
5. **Classement** : catégories du flux mappées vers les rubriques du site (alias FR/EN : `sports`→`sport`, `politics`→`politique`, etc.)
6. **Déduplication** : par slug — un article déjà présent est ignoré
7. **Images** : image à la une téléchargée et stockée localement (vignette media, enclosure, ou premier `<img>`)
8. **Relecture** : l'éditeur modifie puis passe le statut à `published` dans `/admin/articles`

Sources enregistrées (`news_sources`, via `NewsSourceSeeder`) et importées automatiquement :
- `Le Monde` → `lemonde.fr/rss/une.xml` ✅ fonctionnel (catégorie : international)
- `Togo First` → `togofirst.com/fr/rss-fr` ✅ fonctionnel (catégorie : société)
- `Togo Actualité` → `togoactualite.com/feed` ✅ fonctionnel (catégorie : société)

> Pour ajouter une source : `/admin/sources` → cocher **active** + **vérifiée** →
> elle sera importée automatiquement à la prochaine exécution horaire.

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
- [ ] `APP_ENV=production` +                                                                                                `APP_DEBUG=false` au déploiement
- [ ] HTTPS obligatoire
- [ ] Mot de passe admin robuste (actuellement `password` en local)
- [ ] Sauvegardes automatiques de la BDD
- [ ] Compte cron/scheduler en production (`schedule:run`)

### Fonctionnel
- [x] Corriger les URLs des flux RSS (togofirst → `/fr/rss-fr`, republicoftogo → togoactualite.com)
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

---

## 7. COÛTS — PRIX NORMAUX DU MARCHÉ

### 7.1 Technologies du projet (licences)

Toutes les technologies utilisées sont **open source et gratuites** :

| Technologie | Licence | Coût |
|---|---|---|
| PHP 8.5 | Licence PHP (open source) | Gratuit |
| Laravel 13 | MIT | Gratuit |
| React 19 + Inertia.js | MIT | Gratuit |
| Tailwind CSS | MIT | Gratuit |
| Vite, Alpine.js | MIT | Gratuit |
| SimplePie (RSS) | BSD | Gratuit |
| SQLite / MariaDB | Domaine public / GPL | Gratuit |
| Composer, npm | Open source | Gratuit |
| **Sous-total licences** | | **0 €** |

### 7.2 Services d'hébergement (obligatoires en production)

| Service | Fourchette de prix normale | Exemple concret |
|---|---|---|
| **Hébergement web mutualisé** (PHP + MySQL) | 3 – 10 €/mois | o2switch ~6 €/mois, Hostinger ~3 €/mois, LWS ~5 €/mois |
| **VPS** (si besoin de plus de contrôle) | 5 – 20 €/mois | Hetzner CX22 ~4 €/mois, OVH VPS Starter ~5 €/mois, DigitalOcean ~6 €/mois |
| **Nom de domaine** (.com / .fr / .tg) | 8 – 20 €/an | .com ~12 €/an, .fr ~8 €/an, .tg ~30 €/an |
| **Certificat SSL** | 0 € (Let's Encrypt) | Inclus chez la plupart des hébergeurs |
| **Base de données** | Incluse | MariaDB/MySQL incluse dans l'hébergement |
| **Sauvegardes automatiques** | 0 – 5 €/mois | Souvent inclus ; sinon backup externe ~2 €/mois |

### 7.3 Services recommandés (optionnels)

| Service | Prix normal | Usage pour Le Patriote |
|---|---|---|
| **CDN / Protection DDoS** (Cloudflare) | Gratuit (ou 20 $/mois Pro) | Accélération + sécurité, recommandé |
| **Emails professionnels** (OVH / Google Workspace / Microsoft 365) | 1,5 – 7 €/utilisateur/mois | Adresse `contact@lep...` au lieu de Gmail |
| **Service email transactionnel** (Brevo / Mailgun / Resend) | Gratuit jusqu'à ~300 emails/jour, puis ~15 – 30 €/mois | Envoi des newsletters et notifications |
| **Monitoring uptime** (UptimeRobot / Better Stack) | Gratuit | Alerte si le site tombe |
| **Recherche / Logs** | 0 € | Laravel Pail + logs fichiers suffisent au début |

### 7.4 Budget mensuel estimé

| Scénario | Coût mensuel | Coût annuel |
|---|---|---|
| **Minimal** (mutualisé + domaine + SSL gratuit) | ~6 – 10 € | ~80 – 130 € |
| **Recommandé** (+ CDN + email pro + sauvegardes) | ~15 – 25 € | ~200 – 320 € |
| **VPS + services pro** | ~25 – 45 € | ~320 – 560 € |

> ⚠️ Les prix sont indicatifs (ordre de grandeur du marché français/européen fin 2026).
> Le site actuel tourne **en local = 0 €** jusqu'au déploiement.

---

## 8. ESTIMATION DES TÂCHES — FACTURATION DÉVELOPPEMENT

### 8.1 Hypothèses de facturation

| Paramètre | Valeur |
|---|---|
| Équipe | **2 développeurs** |
| Taux journalier | 35 000 FCFA / jour / développeur (soit ~70 000 FCFA/jour l'équipe) |
| Durée journalière | 7 heures effectives |
| Devise | **FCFA (XOF)** — 1 € ≈ 655 FCFA |
| Périmètre | 1 « jour-homme » = 1 jour de travail d'**un** développeur |

> Fourchette de référence marché Togo/Ouest-afrique : freelance junior
> ~20 000 – 30 000 FCFA/jour, confirmé/senior ~40 000 – 80 000 FCFA/jour.
> Le taux de 35 000 FCFA/jour se situe en milieu de gamme.

### 8.2 Tâches déjà réalisées

| # | Tâche | Jours-homme (2 devs) | Coût estimé |
|---|---|---|---|
| 1 | Mise en place du projet (Laravel + React/Inertia + Tailwind + Vite) | 3 j | 210 000 FCFA |
| 2 | Site public (accueil, article, catégories, recherche visuelle) | 8 j | 560 000 FCFA |
| 3 | Back-office admin : articles + catégories (CRUD, éditeur, publication) | 8 j | 560 000 FCFA |
| 4 | Authentification + rôles (admin / editor / author) | 3 j | 210 000 FCFA |
| 5 | Modules admin : publicités, breaking news, paramètres, aperçu | 5 j | 350 000 FCFA |
| 6 | **Pipeline RSS** : sources, commande d'import, planification, déduplication | 6 j | 420 000 FCFA |
| 7 | **Import des images à la une** depuis les flux RSS | 2 j | 140 000 FCFA |
| 8 | Commentaires, likes, newsletter (inscription) | 4 j | 280 000 FCFA |
| 9 | Tests, corrections et ajustements | 4 j | 280 000 FCFA |
| | **TOTAL DÉJÀ RÉALISÉ** | **43 j** | **≈ 3 000 000 FCFA** |

### 8.3 Tâches restantes à réaliser

| # | Tâche | Priorité | Jours-homme (2 devs) | Coût estimé |
|---|---|---|---|---|
| 1 | Corriger les flux RSS cassés (togofirst, republicoftogo) | Haute | 1 j | 70 000 FCFA |
| 2 | Page « Brouillons à valider » + publication rapide | Haute | 2 j | 140 000 FCFA |
| 3 | Filtres par mots-clés inclus/exclus sur les sources | Moyenne | 3 j | 210 000 FCFA |
| 4 | Envoi réel des newsletters (Brevo/Mailgun + templates) | Haute | 3 j | 210 000 FCFA |
| 5 | Pages légales : À propos, Contact, Mentions légales | Moyenne | 2 j | 140 000 FCFA |
| 6 | SEO : meta automatiques, sitemap, Open Graph | Moyenne | 2 j | 140 000 FCFA |
| 7 | Tests responsive mobile complets + corrections | Haute | 3 j | 210 000 FCFA |
| 8 | Déploiement production (hébergement, BDD, HTTPS, cron) | Haute | 3 j | 210 000 FCFA |
| 9 | Sauvegardes automatiques + monitoring | Moyenne | 1 j | 70 000 FCFA |
| 10 | Durcissement sécurité (rate limiting, validation uploads) | Haute | 2 j | 140 000 FCFA |
| | **TOTAL RESTANT (estimation)** | | **22 j** | **≈ 1 540 000 FCFA** |

### 8.4 Récapitulatif budgétaire

| Poste | Montant |
|---|---|
| Développement déjà réalisé | ≈ 3 000 000 FCFA |
| Développement restant estimé | ≈ 1 540 000 FCFA |
| Hébergement annuel (scénario recommandé) | ≈ 130 000 – 210 000 FCFA/an |
| **Projet complet (dev + 1ʳᵉ année d'exploitation)** | **≈ 4 700 000 – 4 800 000 FCFA** |

### 8.5 Conditions de facturation suggérées

- **Acompte** : 30 – 50 % à la signature / au démarrage de chaque lot
- **Échéancier** : facturation par lot de tâches (ex. « Lot RSS », « Lot Mise en production »)
- **Maintenance** : forfait mensuel recommandé de **50 000 – 100 000 FCFA/mois**
  (petites corrections, mises à jour, surveillance) pour 2 développeurs
- **Hébergement** : refacturé au client ou payé directement par le client (recommandé)

> ⚠️ Montants indicatifs à ajuster selon le contrat réel avec la cliente
> (Francoise97). Ne pas oublier : TVA éventuelle, retenue à la source,
> et modalités de paiement locales (mobile money, virement, etc.).
