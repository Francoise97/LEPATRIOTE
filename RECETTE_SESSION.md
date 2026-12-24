<div align="center">

# 📰 RECETTE

## Session du 22-23 Décembre 2026

### Guide des nouvelles fonctionnalités - Le Patriote

---

<div align="center">

```
LE PATRIOTE
L'actualité, au cœur de l'essentiel
```

</div>

---

## 📋 Table des matières

1. [🔑 Google AdSense](#1-google-adsense)
2. [💰 Dons](#2-dons)
3. [📦 Abonnements](#3-abonnements)
4. [📚 Centre d'aide](#4-centre-daide)
5. [🚀 Déploiement](#5-deploiement)
6. [💾 Sauvegardes](#6-sauvegardes)
7. [⚠️ Notes importantes](#7-notes-importantes)
8. [📞 Support](#8-support)

---

## 1. 🔑 Google AdSense

### Configuration dans l'admin

#### Étape 1 : Activer AdSense
```
📍 Va sur : /redaction-kossi-2026/integrations
📍 Scroll vers "Google AdSense — Publicités"
📍 Coche "Activer les publicités AdSense"
```

#### Étape 2 : Configurer le code global
```
📍 Dans AdSense, copie le code script
📍 Colle-le dans "Code global (script <head>)"

Exemple de code :
<script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-XXXXX" crossorigin="anonymous"></script>
```

#### Étape 3 : Configurer les unités publicitaires
```
📍 Dans AdSense, crée des unités (bannière horizontale, dans l'article, sidebar)
📍 Colle chaque code dans le champ correspondant :

┌─────────────────────────────────────────┐
│ CHAMP                    → UNITÉ ADSENSE  │
├─────────────────────────────────────────┤
│ Publicité en-tête        → Bannière horizontale │
│ Publicité dans les articles → Bannière article     │
│ Publicité sidebar        → Bannière verticale   │
│ Publicité pied de page    → Bannière footer      │
└─────────────────────────────────────────┘
```

#### Étape 4 : Méthodes alternatives de validation
```
Si le code script ne fonctionne pas, utilise :

Option A : ads.txt
📍 Colle la ligne fournie par AdSense dans "Fichier ads.txt"
📍 Exemple : google.com, pub-2637986500380452, DIRECT, f08c47fec0942fa0

Option B : Balise meta
📍 Colle la balise meta dans "Balise meta"
📍 Exemple : <meta name="google-adsense-account" content="ca-pub-2637986500380452">
```

#### Étape 5 : Enregistrer
```
📍 Clique sur "Enregistrer"
✅ Les pubs s'affichent immédiatement (pas besoin de redeployer)
```

### ✅ Vérification

- ✅ Le code AdSense est inséré automatiquement dans le `<head>` de toutes les pages
- ✅ Les pubs s'affichent aux emplacements configurés
- ✅ Désactivez en 1 clic en décochant la case
- ✅ **Site validé par Google AdSense !**

---

## 2. 💰 Dons

### Pour les utilisateurs

```
📍 Page publique : https://lepatriote.info/dons

📝 Formulaire :
├─ Nom (optionnel si anonyme)
├─ Email (optionnel si anonyme)
├─ Montant en FCFA
├─ Message
└─ Option "Anonyme"
```

### Pour l'admin

```
📍 Page admin : /redaction-kossi-2026/dons

📋 Liste des dons avec :
├─ Date
├─ Donateur (ou "Anonyme")
├─ Email
├─ Montant
├─ Message
└─ Statut (En attente / Payé / Échoué)
```

#### Actions

```
🔄 Changer le statut
📍 Utilise le menu déroulant pour marquer un don comme payé
📍 Après avoir reçu le paiement (Mobile Money, carte, etc.)

🔴 Compteur
📍 Le badge rouge sur l'onglet "Dons" indique les dons en attente
```

---

## 3. 📦 Abonnements

### Créer des plans d'abonnement

```
📍 Page admin : /redaction-kossi-2026/subscriptions/plans

📝 Créer un nouveau plan :
├─ Nom (ex: "Premium")
├─ Slug (identifiant unique, ex: "premium")
├─ Description
├─ Prix mensuel (FCFA)
├─ Prix annuel (FCFA)
├─ Fonctionnalités (tableau JSON)
├─ Max articles (limite, vide = illimité)
├─ Max pubs (limite, vide = illimité)
└─ Cochez "Actif" pour rendre disponible
```

#### Modifier un plan existant
```
📍 Les plans s'affichent en cartes
📍 Modifiez directement dans les champs
📍 Cliquez "Mettre à jour"
```

### Gérer les abonnés

```
📍 Page admin : /redaction-kossi-2026/subscriptions

📋 Liste des abonnés avec :
├─ Date
├─ Utilisateur
├─ Plan
├─ Prix
├─ Période (Mensuel / Annuel)
├─ Expiration
└─ Statut (En attente / Actif / Annulé / Expiré)
```

#### Actions
```
🔄 Changer le statut
📍 Utilise le menu déroulant pour changer le statut
```

### Pour les utilisateurs

```
📍 Page publique : https://lepatriote.info/subscriptions
📍 Choix du plan et de la période
📍 Paiement (à configurer avec un provider de paiement)
```

### 🎯 Objectif des abonnements

```
💰 Monétisation du site avec des fonctionnalités premium

┌─────────────────────────────────────────┐
│ FONCTIONNALITÉS CONFIGURABLES           │
├─────────────────────────────────────────┤
│ • Accès illimité aux articles          │
│ • Réduction ou suppression des pubs    │
│ • Support prioritaire                  │
│ • Limites d'articles/pubs configurables│
└─────────────────────────────────────────┘

⚠️ NOTE : Les limites (max articles, max pubs) sont
configurables mais pas encore appliquées dans le code.
Pour les appliquer, il faut modifier les contrôleurs et les vues.
```

---

## 4. 📚 Centre d'aide

Le centre d'aide a été mis à jour avec :

```
✅ Section "Google AdSense" avec guide complet
✅ Section "Dons" avec guide d'utilisation
✅ Section "Abonnements" avec explication de l'objectif
✅ FAQ pour AdSense, Dons et Abonnements
✅ Mise à jour de la section "Publicités"
```

**Accès** : `/redaction-kossi-2026/aide`

---

## 5. 🚀 Déploiement

### Appliquer les changements

```
📍 Dernier commit : 92f1ce5
📍 Redeploy dans Coolify
✅ Les nouvelles fonctionnalités seront actives après le déploiement
```

### Variables d'environnement importantes

Dans `backend/.env` :

```
┌─────────────────────────────────────────┐
│ VARIABLES .ENV                          │
├─────────────────────────────────────────┤
│ APP_ENV=production                     │
│ APP_URL=https://lepatriote.info        │
│ DB_HOST, DB_DATABASE, DB_USERNAME, DB_PASSWORD │
│ ADMIN_PATH=redaction-kossi-2026       │
│ MAIL_MAILER, MAIL_HOST, MAIL_PORT, MAIL_USERNAME, MAIL_PASSWORD │
│ Clés API (reCAPTCHA, AdSense, API-Sports, etc.) │
└─────────────────────────────────────────┘
```

---

## 6. 💾 Sauvegardes

### Exporter les configurations

```
📍 Intégrations : /redaction-kossi-2026/integrations → "Exporter JSON"
📍 Settings : /redaction-kossi-2026/settings → "Exporter JSON"
```

Ces fichiers contiennent :
- ✅ Toutes les intégrations (AdSense, reCAPTCHA, Analytics, etc.)
- ✅ Réseaux sociaux
- ✅ Coordonnées de contact
- ✅ Apparence (couleurs, logo, slogan)
- ✅ Fil info

### Restaurer les configurations

```
📍 Intégrations : /redaction-kossi-2026/integrations
   → Formulaire d'import → Sélectionner le fichier JSON → "Importer"

📍 Settings : /redaction-kossi-2026/settings
   → Formulaire d'import → Sélectionner le fichier JSON → "Importer"
```

### Sauvegarde automatique de la base de données

```
💾 Commande : php artisan backup:run
✅ Crée une sauvegarde complète de la base de données
⏰ Peut être exécutée manuellement ou via cron
```

---

## 7. ⚠️ Notes importantes

### Google AdSense

```
✅ Site validé par Google AdSense
⏰ Les pubs peuvent prendre 24-48h à apparaître après validation
🔧 Le code est décodé automatiquement (htmlspecialchars_decode)
```

### Dons

```
🔒 Les dons anonymes n'affichent ni nom ni email
⏳ Le statut par défaut est "En attente"
💰 Marque comme "Payé" après réception du paiement
```

### Abonnements

```
⚠️ Les limites (max articles, max pubs) sont configurables
   mais pas encore appliquées dans le code
🔧 Pour appliquer les limites, il faut modifier les contrôleurs et les vues
💳 Les abonnements nécessitent un provider de paiement
   (Mobile Money, carte, etc.)
```

### Déploiement

```
🌐 Le déploiement actuel fonctionne sur Coolify
🔗 Le site est accessible sur https://lepatriote.info
🔄 Pour appliquer les changements, redeploy dans Coolify
   avec le commit 92f1ce5
```

---

## 8. 📞 Support

### Équipe

```
┌─────────────────────────────────────────┐
│ 👨‍💻 Kossi Victoire AZONOUTSOU           │
│    Développeur Full Stack              │
│    SAMVICdev                           │
├─────────────────────────────────────────┤
│ LinkedIn :                              │
│ https://www.linkedin.com/in/           │
│ kossi-victoire-azonoutsou/             │
└─────────────────────────────────────────┘

┌─────────────────────────────────────────┐
│ 👩 Françoise FOLLY-ADJON                │
│    Assistante Projet                   │
├─────────────────────────────────────────┤
│ Session : 22-23 Décembre 2026          │
│ Fonctionnalités :                      │
│ • Google AdSense                       │
│ • Dons                                 │
│ • Abonnements                          │
│ • Centre d'aide                        │
└─────────────────────────────────────────┘
```

### Ressources

```
📚 Centre d'aide : /redaction-kossi-2026/aide
📝 Journal d'activité : Dans l'admin
💾 Sauvegardes : Intégrations → Exporter JSON
```

---

<div align="center">

```
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
    LE PATRIOTE
    L'actualité, au cœur de l'essentiel

    Client : SOGLO Agbeko Marcel
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
```

**Document créé le 23 Décembre 2026**  
**Ne pas committer - Document interne**  
**Session : AdSense, Dons, Abonnements, Centre d'aide**

</div>
