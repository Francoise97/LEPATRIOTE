# Checklist de déploiement — Le Patriote

> À suivre avant et pendant la mise en production. Chaque point est obligatoire sauf mention contraire.

## 0. Déploiement via Coolify (VPS Hostinger)

Le projet contient un `Dockerfile` multi-étages (Node pour les assets Vite + PHP 8.4/Apache) et `docker-entrypoint.sh` (migrations auto + caches au démarrage). Étapes dans Coolify :

1. **New Project** → *Public Repository* → `Francoise97/LEPATRIOTE` → build pack **Dockerfile** (chemin `Dockerfile` à la racine).
2. **Base de données** : ajouter un service **MariaDB** (ou MySQL) dans le même projet → récupérer `DB_HOST` (nom du service), `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`.
3. **Variables d'environnement** de l'application :
   ```
   APP_NAME="Le Patriote"
   APP_ENV=production
   APP_DEBUG=false
   APP_KEY=base64:…            # générer une clé (voir ci-dessous)
   APP_URL=https://lepatriote.tg   # ou l'URL du service Coolify
   ADMIN_PATH=chemin-secret-unique
   DB_CONNECTION=mysql
   DB_HOST=<nom-du-service-mariadb>
   DB_PORT=3306
   DB_DATABASE=<base>
   DB_USERNAME=<user>
   DB_PASSWORD=<mdp>
   SESSION_DRIVER=database
   SESSION_SECURE_COOKIE=true
   CACHE_STORE=database
   QUEUE_CONNECTION=database
   SITE_NAME="Le Patriote"
   ```
   Générer `APP_KEY` : `php artisan key:generate --show` en local, ou `php -r "echo 'base64:'.base64_encode(random_bytes(32));"`.
4. **Domaine** : onglet *Domains* → ajouter le domaine → Coolify fournit le HTTPS (Let's Encrypt) automatiquement.
5. **Stockage persistant** : *Persistent Storage* → monter `backend/storage/app/public` (images uploadées) et idéalement `backend/storage/app` entier pour ne pas perdre les fichiers au redéploiement.
6. **Tâches planifiées** : *Scheduled Tasks* → commande `php artisan schedule:run`, fréquence `* * * * *` (RSS, publications programmées, backups, modération).
7. **Redéployer** : chaque push sur `main` → *Redeploy* dans Coolify (ou activer le webhook GitHub auto-deploy).

Le conteneur exécute automatiquement `migrate --force`, `storage:link`, `config:cache`, `route:cache`, `view:cache` au démarrage (`docker-entrypoint.sh`).

## État actuel du projet (17/12/2026)

- **Base de données locale** : MariaDB/MySQL (XAMPP, base `lepatriote`).
- **Sécurité** : 2FA TOTP, login limité à 5 tentatives/minute, index FULLTEXT, **reCAPTCHA** sur Contact + offres (clés dans admin → Intégrations), **bannière cookies** avec consentement avant chargement des analytics.
- **Administration à URL secrète** : l'admin n'est plus sur `/admin` mais sur un chemin personnalisé via `ADMIN_PATH` (ex. `/espace-redaction`), accessible par le raccourci **Ctrl+Alt+A**. `/admin` renvoie une 404 animée.
- **Pages d'erreur personnalisées** : 403, 404, 500, 503 animées aux couleurs du site.
- **Scores en direct** : page `/scores` + bloc accueil, via API-Sports (clé gratuite dans admin → Intégrations, cache 15 min).
- **Contenu** : types d'article « Pointe de vue », tri des rubriques (récent/plus vus/ancien), page `/rubriques`, **Centre d'aide** intégré à l'admin (`/espace-redaction/aide`), coordonnées + carte Google Maps sur `/contact`.
- **Newsletter** : double opt-in, envois via Brevo (SMTP + clé API configurables dans l'admin).
- **Automatisations** : imports RSS horaires, publication programmée, purge commentaires refusés (30 j), backups quotidiens.

## 1. Configuration `.env`

- [ ] `APP_ENV=production`
- [ ] `APP_DEBUG=false` (obligatoire — sinon les erreurs exposent des données sensibles)
- [ ] `APP_URL=https://votre-domaine` (l'URL publique réelle)
- [ ] `APP_KEY` valide (`php artisan key:generate` si nouveau serveur)
- [ ] `SITE_NAME`, `SITE_DESCRIPTION`, `SITE_IMAGE` si besoin de personnaliser
- [ ] **`ADMIN_PATH` = chemin secret personnalisé** (ex. `redaction-kossi-2026`) — ne jamais utiliser `admin` ou `espace-redaction` en production
- [ ] `SESSION_SECURE_COOKIE=true` (HTTPS actif)

## 2. Base de données

- [ ] En production : MySQL/MariaDB dédié (Ne PAS utiliser root sans mot de passe comme en local)
- [ ] Créer la base + un utilisateur SQL dédié avec droits limités :
  ```sql
  CREATE DATABASE lepatriote CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
  CREATE USER 'lepatriote'@'localhost' IDENTIFIED BY 'mot-de-passe-fort';
  GRANT ALL PRIVILEGES ON lepatriote.* TO 'lepatriote'@'localhost';
  ```
- [ ] Renseigner `DB_CONNECTION=mysql`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`
- [ ] `php artisan migrate --force`
- [ ] **Migrer les données** : soit exporter/importer la base locale, soit repartir de zéro + `php artisan db:seed`

## 3. E-mails (indispensable)

Deux façons de configurer — **la page admin est recommandée** (modifiable sans redéploiement) :

### Option A — Depuis l'admin (recommandé)

1. Se connecter à l'URL secrète (`ADMIN_PATH`, ex. `/espace-redaction`) → menu **« E-mails (SMTP) »**
2. Transport : `smtp`, puis remplir :
   - **Brevo** : hôte `smtp-relay.brevo.com`, port `587`, identifiant = email du compte Brevo, mot de passe = **clé SMTP** (dashboard Brevo → SMTP & API → onglet SMTP), chiffrement `TLS`
   - Ou tout autre SMTP (OVH, Gmail avec mot de passe d'application…)
3. `mail_from_address` : adresse vérifiée chez Brevo (sinon spam)
4. Cliquer **« Envoyer un e-mail de test »** pour valider
5. Les réglages sont stockés en base (`settings`, groupe `mail`) et appliqués à chaud — `.env` sert de fallback

### Option B — Via `.env`

- [ ] `MAIL_MAILER=smtp` + `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`, `MAIL_FROM_ADDRESS`, `MAIL_FROM_NAME`
- [ ] `php artisan config:cache` après modification

### Brevo — checklist compte

- [ ] Compte Brevo créé (gratuit : 300 e-mails/jour)
- [ ] Domaine ou adresse expéditrice **vérifié** (SPF/DKIM via les DNS indiqués dans Brevo)
- [ ] Clé SMTP générée et collée dans l'admin
- [ ] **Clé API Brevo** (`xkeysib-…`, onglet API) collée dans `ADMIN_PATH/e-mails` → active les commandes d'automatisation :
  - `php artisan newsletter:brevo-sync` — pousse les abonnés confirmés vers Brevo (option `--list=ID`)
  - `php artisan newsletter:brevo-send "Objet" --body="Texte"` — campagne API avec lien de désinscription (`--file=`, `--limit=`, `--dry-run`)
- [ ] Test d'envoi réussi depuis `ADMIN_PATH/e-mails`

### Vérifications fonctionnelles

- [ ] Soumettre une offre sur `/emplois/soumettre` → l'admin et le recruteur doivent recevoir un mail
- [ ] S'inscrire à la newsletter → e-mail de **confirmation** reçu → cliquer « Confirmer » → e-mail de bienvenue
- [ ] Envoyer une campagne depuis `ADMIN_PATH/newsletter` → le mail contient le lien « Se désinscrire » fonctionnel

## 3b. Services externes (à configurer dans l'admin après mise en ligne)

Tout se règle dans **Admin → Intégrations & API** et **Apparence** — aucune clé dans `.env` requise :

- [ ] **reCAPTCHA** (anti-spam Contact + offres) : clés « Case à cocher v2 » sur google.com/recaptcha (ajouter le domaine de prod)
- [ ] **Scores en direct** : clé gratuite API-Football sur dashboard.api-football.com (100 req/jour)
- [ ] **Coordonnées** : adresse/téléphone/e-mail/horaires dans Apparence → affichés sur `/contact` + footer + carte Maps
- [ ] **Analytics** : GA4 ou Matomo — **chargés uniquement après consentement** (bannière cookies)
- [ ] **Réseaux sociaux** : URLs dans Intégrations (SEO `sameAs`)
- [ ] **Mentions légales** : remplir éditeur/directeur/hébergeur dans Apparence ou paramètres légaux

## 4. HTTPS

- [ ] Certificat SSL actif (Let's Encrypt, cPanel, Cloudflare…)
- [ ] Forcer la redirection HTTP → HTTPS
- [ ] `SESSION_SECURE_COOKIE=true` dans `.env`

## 5. Comptes & accès

- [ ] Changer le mot de passe admin (`/profile` une fois connecté)
- [ ] **Activer la 2FA** pour chaque compte admin/éditeur : `/profile` → « Configurer la 2FA » → scanner/entrer le secret dans Google Authenticator, Authy ou 1Password
- [ ] **Note accès** : l'URL admin (`ADMIN_PATH`) n'est affichée nulle part — la communiquer uniquement aux comptes autorisés. Raccourci : `Ctrl+Alt+A` sur le site.
- [ ] Vérifier les comptes : `php artisan tinker` → `App\Models\User::all(['name','email','role'])`
- [ ] Supprimer les comptes de test

## 6. Assets & cache

- [ ] `npm install && npm run build` (dans `backend/`)
- [ ] `php artisan storage:link` (pour les images uploadées)
- [ ] `php artisan config:cache && php artisan route:cache && php artisan view:cache`
- [ ] Vérifier que `public/build/` est déployé

## 7. Cron (tâches planifiées)

- [ ] Ajouter dans le crontab du serveur :
  `* * * * * cd /chemin/vers/backend && php artisan schedule:run >> /dev/null 2>&1`
- [ ] Ce cron exécute : imports RSS horaires (`rss-import-all-sources`) + backup quotidien 3h (`backup:database` — supporte SQLite **et** MySQL via `mysqldump`, automatique selon `DB_CONNECTION`)
- [x] Backup MySQL : `backup:database` utilise `mysqldump` automatiquement quand `DB_CONNECTION=mysql` (testé en local)

## 8. Sauvegardes

- [ ] `php artisan backup:database` copie la base dans `storage/app/backups/` (14 dernières conservées) — génère un `.sqlite` ou un `.sql` (mysqldump) selon le pilote
- [ ] **Important** : prévoir une copie externe (cron + envoi vers stockage distant type S3/Backblaze, ou sauvegarde hébergeur) — la copie locale ne suffit pas
- [ ] Tester une restauration avant la mise en service

## 9. SEO & découverte

- [ ] Soumettre `https://domaine/sitemap.xml` dans Google Search Console
- [ ] Vérifier `https://domaine/robots.txt` (doit contenir la ligne Sitemap)
- [ ] Vérifier le flux RSS `https://domaine/feed.xml`
- [ ] Tester le partage d'un article (Open Graph) via un débogueur (ex. metatags.io)

## 10. Analytics (optionnel)

- [ ] `ANALYTICS_GA_ID=G-XXXXXXX` (Google Analytics 4) **ou**
- [ ] `ANALYTICS_MATOMO_URL` + `ANALYTICS_MATOMO_ID` (Matomo)

## 11. Tests post-déploiement

- [ ] Page d'accueil 200, articles, rubriques, `/rubriques`, `/scores`, `/emplois`, `/contact`, pages légales
- [ ] **Bannière cookies** visible au premier chargement → accepter → analytics chargés ; refuser → aucun traceur
- [ ] `/admin` → 404 animée ; `ADMIN_PATH` → login → dashboard
- [ ] Centre d'aide admin accessible (`ADMIN_PATH/aide`)
- [ ] `/scores` : avec clé API-Sports → matchs du jour ; sans clé → message discret
- [ ] `/contact` : coordonnées + carte Maps visibles (si remplies dans Apparence)
- [ ] Recherche avec mot-clé (FULLTEXT MySQL actif)
- [ ] Soumission d'une offre → badge « En attente » dans `ADMIN_PATH/moderation` → publication
- [ ] Réponse rédaction à un commentaire → visible en « La rédaction » sur l'article
- [ ] 2FA : login → URL secrète → demande du code → accès après vérification
- [ ] Galerie photo article : clic → visionneuse plein écran
- [ ] Mode sombre, sélecteur FR/EN, menu mobile, apercu admin multi-appareils
- [ ] Page 404 personnalisée sur une URL inexistante
- [ ] E-mail de confirmation newsletter reçu + inscription confirmée
- [ ] E-mail de test SMTP envoyé depuis `ADMIN_PATH/e-mails`
- [ ] Liens du footer : ajouter un lien test dans `ADMIN_PATH/footer-links` → visible dans le footer public

## Fichiers utiles du projet

- Routes : `backend/routes/web.php`
- Config site : `backend/config/site.php`
- Config analytics : `backend/config/analytics.php`
- Traductions interface : `backend/config/ui.php`
- Backup : `backend/app/Console/Commands/BackupDatabase.php`
- Copie SQLite→MySQL : `backend/scripts/copy-sqlite-to-mysql.php`
- Pages d'erreur : `backend/resources/views/errors/` (403, 404, 500, 503)
- Scores : `backend/app/Services/SportsScoreService.php`
- Centre d'aide admin : `resources/views/admin/help.blade.php`
- Bannière cookies : `resources/views/public/partials/cookie-banner.blade.php`
- 2FA : `backend/app/Support/Totp.php`, `backend/app/Http/Middleware/RequireTwoFactor.php`, `resources/views/profile/two-factor.blade.php`
- Modération : `backend/app/Http/Controllers/Admin/ModerationController.php`
- E-mails : `resources/views/emails/transactional.blade.php`, `newsletter.blade.php`
- Config SMTP admin : `backend/app/Http/Controllers/Admin/EmailSettingsController.php`, `backend/app/Support/MailSettings.php`
- Newsletter (double opt-in) : `backend/app/Http/Controllers/NewsletterController.php`
- Liens footer : `backend/app/Http/Controllers/Admin/FooterLinkController.php`, table `footer_links`
