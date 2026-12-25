<?php

/**
 * Script de diagnostic SMTP pour production
 * Usage: php check_smtp_production.php
 */

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "╔═══════════════════════════════════════════════════════════╗\n";
echo "║      DIAGNOSTIC SMTP - Le Patriote Newsletter            ║\n";
echo "╚═══════════════════════════════════════════════════════════╝\n\n";

// 1. Vérifier la config actuelle
echo "📧 1. CONFIGURATION SMTP ACTUELLE\n";
echo str_repeat("─", 60) . "\n";

$mailSettings = [
    'mail_mailer' => 'Type de mailer (smtp/log)',
    'mail_host' => 'Serveur SMTP',
    'mail_port' => 'Port SMTP',
    'mail_username' => 'Utilisateur SMTP',
    'mail_password' => 'Mot de passe SMTP',
    'mail_encryption' => 'Cryptage (tls/ssl)',
    'mail_from_address' => 'Email expéditeur',
    'mail_from_name' => 'Nom expéditeur',
];

$configured = 0;
$missing = [];

foreach ($mailSettings as $key => $label) {
    $value = \App\Models\Setting::where('key', $key)->value('value');
    
    if ($value) {
        $configured++;
        if ($key === 'mail_password') {
            $displayValue = str_repeat('*', min(strlen($value), 20));
        } else {
            $displayValue = $value;
        }
        echo "  ✅ $label: $displayValue\n";
    } else {
        $missing[] = $key;
        echo "  ❌ $label: (NON CONFIGURÉ)\n";
    }
}

echo "\n";

// 2. Diagnostic
echo "🔍 2. DIAGNOSTIC\n";
echo str_repeat("─", 60) . "\n";

$mailDriver = config('mail.default');
echo "Driver actif: $mailDriver\n";

if ($mailDriver === 'log') {
    echo "⚠️  WARNING: Les emails vont dans les LOGS, pas envoyés !\n";
    echo "   → Les emails transactionnels (confirmation, bienvenue)\n";
    echo "     fonctionnent peut-être car config .env différente,\n";
    echo "     mais les CAMPAGNES newsletter utilisent cette config.\n\n";
}

if (count($missing) > 0) {
    echo "\n❌ PROBLÈME DÉTECTÉ:\n";
    echo "   Configuration SMTP incomplète ou manquante.\n";
    echo "   Paramètres manquants: " . implode(', ', $missing) . "\n\n";
}

// 3. Statistiques abonnés
echo "👥 3. STATISTIQUES ABONNÉS\n";
echo str_repeat("─", 60) . "\n";

$active = \App\Models\Newsletter::where('status', 'active')->whereNotNull('confirmed_at')->count();
$pending = \App\Models\Newsletter::where('status', 'active')->whereNull('confirmed_at')->count();
$unsubscribed = \App\Models\Newsletter::where('status', 'unsubscribed')->count();
$total = \App\Models\Newsletter::count();

echo "  ✅ Actifs confirmés: $active\n";
echo "  ⏳ En attente confirmation: $pending\n";
echo "  ❌ Désinscrits: $unsubscribed\n";
echo "  📊 Total: $total\n\n";

// 4. Instructions de configuration
if (count($missing) > 0 || $mailDriver === 'log') {
    echo "🔧 4. COMMENT CONFIGURER SMTP (BREVO RECOMMANDÉ)\n";
    echo str_repeat("─", 60) . "\n";
    echo "Option A - Via l'interface admin (RECOMMANDÉ):\n";
    echo "  1. Connectez-vous à l'admin: https://lepatriote.info/[URL-ADMIN]\n";
    echo "  2. Menu → Intégrations & API\n";
    echo "  3. Section 'E-mails (SMTP) — Configuration Brevo'\n";
    echo "  4. Remplissez les champs:\n";
    echo "     • Serveur SMTP: smtp-relay.brevo.com\n";
    echo "     • Port SMTP: 587\n";
    echo "     • Utilisateur: (votre email Brevo)\n";
    echo "     • Mot de passe: (clé SMTP Brevo)\n";
    echo "     • Cryptage: tls\n";
    echo "     • Email expéditeur: noreply@lepatriote.info\n";
    echo "     • Nom expéditeur: Le Patriote\n";
    echo "  5. Cliquez 'Enregistrer'\n\n";
    
    echo "Option B - Via requête SQL directe:\n";
    echo "  Exécutez ces requêtes SQL dans phpMyAdmin:\n\n";
    echo "  INSERT INTO settings (setting_key, value) VALUES\n";
    echo "  ('mail_mailer', 'smtp'),\n";
    echo "  ('mail_host', 'smtp-relay.brevo.com'),\n";
    echo "  ('mail_port', '587'),\n";
    echo "  ('mail_username', 'VOTRE_EMAIL_BREVO'),\n";
    echo "  ('mail_password', 'VOTRE_CLE_SMTP_BREVO'),\n";
    echo "  ('mail_encryption', 'tls'),\n";
    echo "  ('mail_from_address', 'noreply@lepatriote.info'),\n";
    echo "  ('mail_from_name', 'Le Patriote')\n";
    echo "  ON DUPLICATE KEY UPDATE value=VALUES(value);\n\n";
    
    echo "📌 NOTES IMPORTANTES:\n";
    echo "  • Brevo offre 300 emails/jour GRATUIT\n";
    echo "  • Créez un compte sur: https://www.brevo.com\n";
    echo "  • Récupérez votre clé SMTP dans: Paramètres → Clés SMTP\n";
    echo "  • APRÈS configuration: php artisan config:clear\n\n";
}

// 5. Test d'envoi (optionnel)
if ($configured >= 7) {
    echo "🧪 5. TESTER L'ENVOI\n";
    echo str_repeat("─", 60) . "\n";
    echo "Pour tester l'envoi de newsletter:\n";
    echo "  1. Admin → Newsletter\n";
    echo "  2. Ajoutez votre propre email comme abonné test\n";
    echo "  3. Confirmez l'inscription\n";
    echo "  4. Envoyez une newsletter test\n";
    echo "  5. Vérifiez votre boîte mail (et spam)\n\n";
}

echo "╔═══════════════════════════════════════════════════════════╗\n";
echo "║                   FIN DU DIAGNOSTIC                       ║\n";
echo "╚═══════════════════════════════════════════════════════════╝\n";
