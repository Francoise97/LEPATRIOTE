# 📧 Configuration SMTP pour l'envoi de Newsletter

## 🔍 Problème identifié

Les **campagnes newsletter** ne sont pas envoyées car la configuration SMTP n'est pas configurée dans la table `settings`.

**Symptômes :**
- ✅ Les emails transactionnels fonctionnent (confirmation, bienvenue)
- ❌ Les campagnes newsletter n'arrivent pas aux abonnés
- Le driver mail actuel est `log` (emails écrits dans les logs, pas envoyés)

## 🔧 Solution : Configurer SMTP (Brevo recommandé)

### Option A - Via l'interface admin (RECOMMANDÉ) ✨

1. **Connectez-vous à l'admin** : `https://lepatriote.info/[URL-ADMIN-SECRETE]`

2. **Menu → Intégrations & API**

3. **Section "E-mails (SMTP) — Configuration Brevo"**

4. **Remplissez les champs :**
   - **Serveur SMTP** : `smtp-relay.brevo.com`
   - **Port SMTP** : `587`
   - **Utilisateur SMTP** : (votre email de compte Brevo)
   - **Mot de passe SMTP** : (votre clé SMTP Brevo)
   - **Cryptage** : `tls`
   - **Email expéditeur** : `noreply@lepatriote.info` (ou autre)
   - **Nom expéditeur** : `Le Patriote`

5. **Cliquez "Enregistrer"**

6. **Testez** : Admin → Newsletter → Envoyez une newsletter test

### Option B - Via phpMyAdmin (si l'interface admin ne fonctionne pas)

Connectez-vous à phpMyAdmin sur Hostinger et exécutez cette requête SQL :

```sql
-- Remplacez VOTRE_EMAIL_BREVO et VOTRE_CLE_SMTP_BREVO par vos vraies valeurs
INSERT INTO settings (`key`, value) VALUES
('mail_mailer', 'smtp'),
('mail_host', 'smtp-relay.brevo.com'),
('mail_port', '587'),
('mail_username', 'VOTRE_EMAIL_BREVO'),
('mail_password', 'VOTRE_CLE_SMTP_BREVO'),
('mail_encryption', 'tls'),
('mail_from_address', 'noreply@lepatriote.info'),
('mail_from_name', 'Le Patriote')
ON DUPLICATE KEY UPDATE value=VALUES(value);
```

**Après l'insertion SQL, exécutez sur le serveur :**

```bash
cd /var/www/html/backend
php artisan config:clear
```

## 🌐 Comment obtenir les identifiants Brevo (gratuit)

1. **Créer un compte Brevo** : https://www.brevo.com (gratuit jusqu'à 300 emails/jour)

2. **Récupérer la clé SMTP :**
   - Connectez-vous à Brevo
   - Allez dans **Paramètres** (icône roue crantée)
   - **SMTP & API** → **Clés SMTP**
   - Cliquez **"Générer une nouvelle clé SMTP"**
   - Copiez la clé générée (format : `xsmtpsib-...`)

3. **Email expéditeur :**
   - Utilisez `noreply@lepatriote.info` OU
   - L'email vérifié dans votre compte Brevo

## 🧪 Vérifier la configuration

### Sur le serveur de production (Hostinger)

```bash
cd /var/www/html/backend
php check_smtp_production.php
```

Ce script affiche :
- ✅ Configuration SMTP actuelle
- 📊 Statistiques abonnés
- 🔍 Diagnostic des problèmes
- 📝 Instructions de correction

### Tester l'envoi de newsletter

1. **Admin → Newsletter**
2. Ajoutez votre propre email comme abonné test
3. Confirmez l'inscription via l'email reçu
4. Rédigez une newsletter test
5. Cliquez "Envoyer"
6. **Vérifiez votre boîte mail** (et dossier spam)

## 📌 Notes importantes

- **Brevo gratuit** : 300 emails/jour (largement suffisant pour commencer)
- **Alternative** : Gmail SMTP (moins fiable, limité à 100-500/jour)
- **Production** : Toujours utiliser un serveur SMTP dédié (pas `mail()` PHP)
- Après toute modification SMTP : `php artisan config:clear`

## 🔄 Différence emails transactionnels vs campagnes

| Type | Fonctionne ? | Raison |
|------|--------------|--------|
| **Emails transactionnels** (confirmation, bienvenue, reset password) | ✅ Oui | Utilise config `.env` ou SMTP déjà configuré |
| **Campagnes newsletter** (envoi en masse) | ❌ Non | Utilise config depuis table `settings` (vide actuellement) |

## 🆘 Support

Si le problème persiste après configuration :

1. Vérifiez les logs Laravel : `storage/logs/laravel.log`
2. Testez avec un seul email d'abord
3. Vérifiez que le port 587 n'est pas bloqué sur Hostinger
4. Contactez le support Brevo en cas d'erreur d'authentification

---

**Script de diagnostic** : `backend/check_smtp_production.php`  
**Dernière mise à jour** : 2026-12-25
