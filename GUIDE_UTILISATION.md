# Guide d'utilisation — Le Patriote

> Manuel complet : site public, back-office admin, automatisations et bonnes pratiques.
> Pour la mise en ligne technique, voir `DEPLOIEMENT.md`. Pour l'historique des travaux, voir `JOURNAL_PROJET.md`.

---

## Sommaire

1. [Vue d'ensemble](#1-vue-densemble)
2. [Le site public](#2-le-site-public)
3. [Se connecter à l'administration](#3-se-connecter-à-ladministration)
4. [Le tableau de bord admin](#4-le-tableau-de-bord-admin)
5. [Rédiger et publier un article](#5-rédiger-et-publier-un-article)
6. [Gérer les rubriques et les sources RSS](#6-gérer-les-rubriques-et-les-sources-rss)
7. [Modérer (commentaires, offres, messages)](#7-modérer-commentaires-offres-messages)
8. [Emplois & Stages](#8-emplois--stages)
9. [Newsletter et e-mails](#9-newsletter-et-e-mails)
10. [Pronostics](#10-pronostics)
11. [Publicités et breaking news](#11-publicités-et-breaking-news)
12. [Configuration du site (sans code)](#12-configuration-du-site-sans-code)
13. [Utilisateurs et droits](#13-utilisateurs-et-droits)
14. [Sécurité (2FA)](#14-sécurité-2fa)
15. [Tâches automatiques (cron)](#15-tâches-automatiques-cron)
16. [Dépannage](#16-dépannage)
17. [Bonnes pratiques éditoriales](#17-bonnes-pratiques-éditoriales)

---

## 1. Vue d'ensemble

**Le Patriote** est un site d'actualités complet composé de :

- un **site public** en français (avec version anglaise) : actualités, rubriques, emplois, contact, newsletter ;
- un **back-office** à **URL secrète** : toute la rédaction, la modération et la configuration ;
- des **automatisations** : import RSS, publication programmée, newsletter, sauvegardes ;
- des **pages utilitaires** : `/rubriques`, `/scores`, `/emplois`, `/contact`, pages légales.

### Les 3 espaces de travail

| Espace | URL | Qui |
|---|---|---|
| Site public | `/` | Tout le monde |
| Administration | **URL secrète** (ex. `/espace-redaction`, configurable via `ADMIN_PATH`) | Rédacteurs et admins |
| Pages utilitaires | `/rubriques`, `/scores`, `/emplois`, `/contact`, `/mentions-legales`… | Public |

---

## 2. Le site public

### Page d'accueil

- **Hero** : les articles à la une défilent automatiquement
- **Fil info** : bandeau défilant en haut (breaking news)
- **Sections par rubrique** : les articles des catégories avec du contenu
- **Emplois & stages**, **pronostics**, **newsletter**, **publicités**
- **Recherche** : champ en haut — tapez un mot-clé, filtrez par rubrique ou pays
- **Tri** : la recherche accepte les filtres rubrique + pays

### Rubriques

- Le menu principal affiche les **5 premières rubriques** ; les autres sont dans le menu **« Autres »**
- Chaque rubrique a sa page avec ses articles
- **Tri possible** sur chaque rubrique : *Plus récents / Plus lus / Plus anciens*
- La page **`/rubriques`** liste toutes les catégories avec le nombre d'articles
- Les sous-rubriques (ex. Société → Éducation, Santé, Environnement) apparaissent en sous-menu

### Articles

- Chaque article affiche : image, rubrique, titre, extrait, auteur, date, compteur de vues, likes
- Les **tribuns** portent un badge orange **« Pointe de vue »**
- Les lecteurs peuvent **commenter** (modérés avant publication) et **liker**
- Partage via les réseaux sociaux

### Newsletter (côté lecteur)

- Inscription dans le bloc newsletter de l'accueil ou via le menu
- **Double opt-in** : le lecteur reçoit un e-mail de confirmation — il n'est abonné qu'après avoir cliqué
- Désinscription en un clic depuis n'importe quel e-mail reçu

### Contact

- Formulaire de message (nom, e-mail, sujet, message) + **reCAPTCHA** anti-spam
- Carte Google Maps + coordonnées (si renseignées dans l'admin)

### Emplois & stages

- Liste des offres actives, filtres par type (emploi, stage, bourse, appel à candidatures)
- Les recruteurs peuvent **soumettre une offre** via `/emplois/soumettre` (modérée avant publication)

---

## 2bis. Scores en direct et pages légales

- **`/scores`** : tous les matchs de football du jour, toutes compétitions confondues, regroupés par championnat — en direct (minute), à venir (heure), terminés (score). L'accueil affiche un bloc « Scores en direct » quand des matchs sont en cours.
- Activation : clé gratuite API-Football dans **Admin → Intégrations & API → Scores football** (100 req/jour, cache 15 min).
- **Bannière cookies** : au premier chargement, le lecteur choisit « Tout accepter » ou « Refuser ». Le choix se change via le lien **Cookies** en bas de page. Les analytics (GA4/Matomo) ne se chargent qu'après consentement.
- **Pages légales** : `/mentions-legales`, `/confidentialite` (politique complète : données, durées, sous-traitants, droits), `/cgu`.

## 3. Se connecter à l'administration

> ⚠️ **L'URL de l'administration est secrète** : elle n'apparaît nulle part sur le site (ni footer, ni menu). L'ancienne adresse `/admin` renvoie une page 404. Demandez l'URL à l'administrateur — en production elle sera un chemin personnalisé (ex. `/redaction-…`).

1. Allez sur l'URL secrète de l'admin
2. Connectez-vous avec votre e-mail et mot de passe
3. Si la **double authentification (2FA)** est activée sur votre compte, entrez le code à 6 chiffres de votre application (Google Authenticator, etc.)
4. **Raccourci** : depuis n'importe quelle page du site public, `Ctrl`+`Alt`+`A` ouvre directement la page de connexion admin

> L'admin est accessible uniquement aux comptes autorisés. Les visiteurs du site public ne voient pas l'admin.

---

## 4. Le tableau de bord admin

Le tableau de bord (`URL_secrète`) affiche en un coup d'œil :

- **Contenu en attente** : articles brouillons, commentaires et offres à modérer
- **Badge dans l'onglet navigateur** : le nombre d'éléments à modérer s'affiche sur l'onglet (ex. `(3) Admin`)
- **Statistiques** : articles les plus vus, activité récente
- **Raccourcis** vers les sections principales

### Raccourcis clavier (sur les pages articles)

| Touche | Action |
|---|---|
| `N` | Nouvel article |
| `M` | Modération |
| `D` | Tableau de bord |
| `Ctrl+S` | Enregistrer un brouillon |

### Centre d'aide intégré

Le menu **« Centre d'aide »** (icône `?` dans la barre latérale) ouvre 14 tutoriels pas à pas avec captures illustrées et flèches : rédaction, rubriques, modération, emplois, newsletter, pronostics, scores, paramètres, intégrations, utilisateurs, sources RSS, publicité, footer et dépannage.

---

## 5. Rédiger et publier un article

### Créer un article

1. **Admin → Articles → Nouvel article**
2. Renseignez :
   - **Titre**, **contenu** (éditeur riche), **extrait**
   - **Rubrique** (obligatoire) et **pays** (optionnel)
   - **Image à la une** et **galerie** (photos, vidéos, PDF — 10 photos max, 3 vidéos, 10 documents)
   - **Tags**
   - **Type d'article** : *Actualité* ou *Pointe de vue / Tribun*
   - **Options** : Mettre à la une, Afficher dans le bandeau défilant
   - **Statut** : Brouillon, Publié ou **Programmé** (choisissez date et heure)
   - **URL source** (optionnel — pour les articles de reprise)
3. **Créer**

### Bon à savoir

- Les images sont **optimisées automatiquement** à l'envoi (poids réduit, format JPEG)
- Le **compteur de mots** s'affiche pendant la rédaction
- `Ctrl+S` enregistre un brouillon sans quitter la page
- **Dupliquer** un article existe dans la liste (actions) — pratique pour les formats récurrents
- Un article **Programmé** passe tout seul en « Publié » à l'heure choisie (vérification automatique toutes les 5 min)

### Modifier / publier

- Dans **Admin → Articles**, chaque ligne a des actions : modifier, dupliquer, changer le statut
- Un brouillon devient public dès que le statut passe à **Publié**
- La **recherche** en haut de la liste filtre par titre
- Le **filtre par statut** isole brouillons / publiés / programmés

### Import RSS

- Les articles importés depuis les flux RSS arrivent en **brouillon** — jamais publiés automatiquement
- Vous les retrouvez dans Articles → filtre « Brouillon »
- Relisez, corrigez, illustrez, puis publiez

---

## 6. Gérer les rubriques et les sources RSS

### Rubriques (`URL_secr�te/categories`)

- Créer, renommer, réorganiser les rubriques
- **Sous-rubriques** : indiquez une rubrique parente (ex. Éducation dans Société)
- Champ **ordre** pour choisir l'ordre d'affichage dans le menu
- Case **active** pour masquer une rubrique sans la supprimer

### Sources RSS (`URL_secr�te/sources`)

- Ajoutez un flux (URL RSS) avec : catégorie par défaut, pays, langue
- Une source doit être **active ET vérifiée** pour être importée
- L'import tourne **toutes les heures** automatiquement — ou manuellement : `php artisan rss:import`
- Chaque article importé : dédupliqué par slug, image à la une téléchargée, classé dans la bonne rubrique

---

## 7. Modérer (commentaires, offres, messages)

**Admin → Modération** centralise tout ce qui attend votre décision :

| Type | Contenu | Après validation |
|---|---|---|
| Commentaire | Avis des lecteurs sur les articles | Publié ou refusé (supprimé après 30 j) |
| Offre d'emploi | Offres soumises par les recruteurs | Publiée sur `/emplois` ou refusée |
| Message de contact | Messages du formulaire | Lu / traité / archivé |

### Actions disponibles

- **Filtrer par type** (commentaires / offres / messages)
- **Actions en masse** : accepter ou refuser plusieurs éléments d'un coup
- **Répondre** à un message ou à une offre directement depuis l'admin
- Le **badge** dans l'onglet navigateur vous prévient quand du contenu attend

---

## 8. Emplois & Stages

**Admin → Emplois** :

- Créer/modifier une offre : titre, entreprise, lieu, type (emploi, stage, bourse, appel), contrat, description, e-mail de contact, lien de candidature, date limite
- **Statut** : en attente (soumise par un recruteur), publié, expiré, refusé
- Les offres expirées (`deadline` dépassée) disparaissent automatiquement de la page publique
- **Export CSV** des offres depuis le tableau de bord

---

## 9. Newsletter et e-mails

### Page Newsletter (`URL_secr�te/newsletter`)

- **Abonnés** : liste, statuts (confirmé / en attente / désinscrit), **export CSV**
- **Envoyer une campagne** : objet + message → choix des destinataires → envoi via Brevo
- **Générer avec l'IA** : décrivez le sujet, l'IA rédige à partir des derniers articles → vous relisez et envoyez (nécessite une clé IA configurée)

### Synchronisation Brevo

- `php artisan newsletter:brevo-sync` : importe les contacts/listes Brevo
- `php artisan newsletter:brevo-send "Objet" --body="..." --dry-run` : campagne depuis la ligne de commande

### E-mails transactionnels (`URL_secr�te/emails`)

- Configuration SMTP (Brevo recommandé) : hôte, port, identifiant, clé SMTP, chiffrement, expéditeur
- **Bouton de test** pour vérifier l'envoi
- Tous les e-mails (confirmation, bienvenue, digest) passent par cette config

---

## 10. Pronostics

**Admin → Pronostics** :

- Créer un pronostic : équipes, sport, date du match, cotes (%, N, X, 2)
- **Forme** des équipes (5 derniers résultats) affichée en pastilles
- Lien d'analyse optionnel
- Les pronostics passés restent consultables ; les stats de réussite s'affichent sur l'accueil

---

## 11. Publicités et breaking news

- **Publicités** (`URL_secr�te/advertisements`) : bannières image + lien, position et ordre d'affichage, dates de diffusion
- **Breaking news** (`URL_secr�te/breaking-news`) : textes du fil défilant + libellé (« FLASH INFO »…), ordre d'affichage, activation

---

## 12. Configuration du site (sans code)

Tout se gère depuis l'admin — **aucun fichier à modifier** :

| Page admin | Contenu |
|---|---|
| **Apparence** | Slogan, police, couleurs, logo, mentions légales, **coordonnées** (adresse/tél/email/horaires → page Contact + footer + carte) |
| **Intégrations & API** | Google Analytics 4, Matomo, **reCAPTCHA**, clés IA, 7 réseaux sociaux |
| **E-mails (SMTP)** | Brevo : SMTP + clé API + test d'envoi |
| **Liens du footer** | Liens externes affichés dans le pied de page (libellé, URL, icône, ordre) |
| **Sources** | Flux RSS à importer |
| **Utilisateurs** | Comptes et rôles |

### reCAPTCHA

1. Créez des clés gratuites sur `google.com/recaptcha` (type **Case à cocher v2**)
2. Ajoutez votre domaine (+ `localhost` pour tester)
3. Collez les 2 clés dans **Intégrations & API**
4. La protection s'applique automatiquement au **formulaire de contact** et au **formulaire d'offre d'emploi**

---

## 13. Utilisateurs et droits

**Admin → Utilisateurs** :

| Rôle | Droits |
|---|---|
| **Admin** | Tout : contenu + configuration + utilisateurs |
| **Éditeur** | Articles, modération, contenus — pas la configuration |
| **Auteur** | Rédaction d'articles uniquement |

- Pour promouvoir un compte : `php artisan admin:promote email@exemple.com`
- Chaque action importante est consignée dans le **journal d'activité**

---

## 14. Sécurité (2FA)

- Activez la double authentification dans votre profil : un QR code à scanner avec Google Authenticator / Authy
- À la connexion, le code à 6 chiffres est demandé en plus du mot de passe
- Recommandé pour tous les comptes admin

---

## 15. Tâches automatiques (cron)

Une fois en production, une seule ligne cron exécute tout :

```
* * * * * cd /chemin/vers/backend && php artisan schedule:run >> /dev/null 2>&1
```

| Tâche | Fréquence |
|---|---|
| Publication des articles programmés | Toutes les 5 min |
| Import des flux RSS | Horaire |
| Digest de modération (rappel e-mail) | Quotidien 7h30 |
| Purge des commentaires refusés (>30 j) | Quotidien 4h |
| Sauvegarde de la base | Quotidien 3h |
| Optimisation des images | Hebdomadaire |

Commandes utiles en manuel : `php artisan schedule:run`, `php artisan backup:database`, `php artisan images:optimize --dry-run`.

---

## 16. Dépannage

| Problème | Solution |
|---|---|
| Page blanche / erreur 500 après modif | `php artisan view:clear` dans `backend/` |
| Styles ou JS cassés | `npm run build` **depuis `backend/`** |
| Modifications invisibles | `Ctrl+Shift+R` (cache navigateur) |
| E-mails non reçus | Vérifier `URL_secr�te/emails` + tester l'envoi |
| Connexion impossible | Vérifier identifiants + 2FA ; `php artisan admin:promote` si besoin |
| Images lourdes | `php artisan images:optimize` (déjà auto à l'upload) |
| RSS ne s'importe pas | Vérifier que la source est active **et** vérifiée dans `URL_secr�te/sources` |

---

## 17. Bonnes pratiques éditoriales

1. **Toujours relire** les articles RSS avant publication (vérifier faits, ton, image)
2. **Image à la une** obligatoire pour un bon rendu — les articles sans image s'affichent dégradés
3. **Extrait** rédigé à la main pour les articles importants (sinon auto-généré)
4. **Rubrique cohérente** : un article dans la bonne section = plus de visibilité
5. **Modérer chaque jour** : commentaires, offres, messages — c'est la vitrine du site
6. **Programmer** les articles du week-end le vendredi
7. **Pointe de vue** : réservé aux tribuns signés — ne pas en abuser
8. Avant toute mise en ligne : remplir mentions légales + coordonnées + clés API

---

*Guide mis à jour le 14/12/2026 — Le Patriote.*
