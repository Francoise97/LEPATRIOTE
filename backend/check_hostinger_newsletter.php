<?php

/**
 * Script à exécuter sur HOSTINGER pour vérifier newsletter
 * 
 * USAGE:
 * cd /var/www/html/backend
 * php check_hostinger_newsletter.php
 */

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "╔═══════════════════════════════════════════════════════════╗\n";
echo "║   DIAGNOSTIC NEWSLETTER - PRODUCTION HOSTINGER            ║\n";
echo "╚═══════════════════════════════════════════════════════════╝\n\n";

// 1. Abonnés
echo "👥 1. ABONNÉS NEWSLETTER\n";
echo str_repeat("─", 60) . "\n";

try {
    $subscribers = \App\Models\Newsletter::all();
    $active = $subscribers->where('status', 'active')->whereNotNull('confirmed_at');
    $pending = $subscribers->where('status', 'active')->whereNull('confirmed_at');
    $unsubscribed = $subscribers->where('status', 'unsubscribed');

    echo "Total abonnés: {$subscribers->count()}\n";
    echo "  ✅ Actifs confirmés: {$active->count()}\n";
    echo "  ⏳ En attente confirmation: {$pending->count()}\n";
    echo "  ❌ Désinscrits: {$unsubscribed->count()}\n\n";

    if ($active->count() > 0) {
        echo "✅ Vous avez des abonnés actifs prêts à recevoir des newsletters!\n\n";
        echo "Derniers inscrits:\n";
        foreach ($active->sortByDesc('confirmed_at')->take(5) as $sub) {
            echo "  • {$sub->email} (confirmé le " . $sub->confirmed_at->format('Y-m-d H:i') . ")\n";
        }
        echo "\n";
    } else {
        echo "⚠️  Aucun abonné actif confirmé.\n\n";
    }
} catch (\Throwable $e) {
    echo "❌ ERREUR lecture abonnés: " . $e->getMessage() . "\n\n";
}

// 2. Configuration SMTP
echo "📧 2. CONFIGURATION SMTP\n";
echo str_repeat("─", 60) . "\n";

$smtpSettings = [
    'mail_mailer' => 'Type mailer',
    'mail_host' => 'Serveur SMTP',
    'mail_port' => 'Port',
    'mail_username' => 'Utilisateur',
    'mail_password' => 'Mot de passe',
    'mail_encryption' => 'Cryptage',
    'mail_from_address' => 'Email expéditeur',
    'mail_from_name' => 'Nom expéditeur',
];

$configured = 0;
$missing = [];

foreach ($smtpSettings as $key => $label) {
    try {
        $value = \App\Models\Setting::where('key', $key)->value('value');
        
        if ($value) {
            $configured++;
            if ($key === 'mail_password') {
                echo "  ✅ $label: " . str_repeat('*', 20) . "\n";
            } elseif ($key === 'mail_username') {
                $parts = explode('@', $value);
                echo "  ✅ $label: " . substr($parts[0], 0, 3) . "***@" . ($parts[1] ?? '') . "\n";
            } else {
                echo "  ✅ $label: $value\n";
            }
        } else {
            $missing[] = $key;
            echo "  ❌ $label: (NON CONFIGURÉ)\n";
        }
    } catch (\Throwable $e) {
        echo "  ❌ $label: ERREUR - " . $e->getMessage() . "\n";
    }
}

echo "\n";

if ($configured >= 7) {
    echo "✅ Configuration SMTP semble complète ($configured/8 paramètres)\n\n";
} else {
    echo "❌ Configuration SMTP incomplète ($configured/8 paramètres)\n";
    echo "   Paramètres manquants: " . implode(', ', $missing) . "\n\n";
}

// 3. Test configuration runtime
echo "🔍 3. CONFIGURATION RUNTIME (config() actuel)\n";
echo str_repeat("─", 60) . "\n";
echo "Driver mail: " . config('mail.default') . "\n";
echo "Host SMTP: " . config('mail.mailers.smtp.host') . "\n";
echo "From address: " . config('mail.from.address') . "\n";
echo "From name: " . config('mail.from.name') . "\n\n";

if (config('mail.default') === 'log') {
    echo "⚠️  WARNING: Driver = 'log' → emails vont dans storage/logs!\n";
    echo "   Les newsletters NE SERONT PAS envoyées aux abonnés.\n\n";
}

// 4. Dernières campagnes
echo "📨 4. HISTORIQUE CAMPAGNES (activity_logs)\n";
echo str_repeat("─", 60) . "\n";

try {
    // Vérifier la structure de la table activity_logs
    $columns = \Illuminate\Support\Facades\DB::select("SHOW COLUMNS FROM activity_logs");
    $columnNames = array_map(fn($col) => $col->Field, $columns);
    
    echo "Colonnes disponibles: " . implode(', ', $columnNames) . "\n\n";
    
    // Chercher les logs de newsletter (adapter selon la structure réelle)
    if (in_array('activity', $columnNames)) {
        $logs = \App\Models\ActivityLog::where('activity', 'like', '%newsletter%')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();
    } else {
        // Essayer avec 'details' ou autre colonne
        $logs = \App\Models\ActivityLog::where('details', 'like', '%Newsletter%')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();
    }
    
    if ($logs->count() > 0) {
        echo "Dernières campagnes envoyées:\n";
        foreach ($logs as $log) {
            $details = $log->details ?? $log->activity ?? 'N/A';
            echo "  📮 " . $log->created_at->format('Y-m-d H:i') . " - $details\n";
        }
    } else {
        echo "ℹ️  Aucune campagne trouvée dans les logs récents.\n";
    }
} catch (\Throwable $e) {
    echo "⚠️  Impossible de lire l'historique: " . $e->getMessage() . "\n";
}

echo "\n";

// 5. Diagnostic final
echo "╔═══════════════════════════════════════════════════════════╗\n";
echo "║                   DIAGNOSTIC FINAL                        ║\n";
echo "╚═══════════════════════════════════════════════════════════╝\n\n";

$issues = [];
$success = [];

if (!isset($active) || $active->count() === 0) {
    $issues[] = "Aucun abonné actif confirmé";
} else {
    $success[] = "{$active->count()} abonné(s) actif(s) confirmé(s)";
}

if ($configured < 7) {
    $issues[] = "Configuration SMTP incomplète";
} else {
    $success[] = "Configuration SMTP OK";
}

if (config('mail.default') === 'log') {
    $issues[] = "Driver mail = 'log' (emails pas envoyés)";
} else {
    $success[] = "Driver mail = '" . config('mail.default') . "'";
}

if (count($success) > 0) {
    echo "✅ POINTS POSITIFS:\n";
    foreach ($success as $item) {
        echo "   • $item\n";
    }
    echo "\n";
}

if (count($issues) > 0) {
    echo "❌ PROBLÈMES DÉTECTÉS:\n";
    foreach ($issues as $item) {
        echo "   • $item\n";
    }
    echo "\n";
    
    echo "🔧 ACTIONS RECOMMANDÉES:\n";
    if (in_array("Configuration SMTP incomplète", $issues)) {
        echo "   1. Admin → Intégrations & API → Configurer SMTP Brevo\n";
    }
    if (in_array("Driver mail = 'log' (emails pas envoyés)", $issues)) {
        echo "   2. Après config SMTP: php artisan config:clear\n";
    }
    if (in_array("Aucun abonné actif confirmé", $issues)) {
        echo "   3. Tester avec un email test d'abord\n";
    }
} else {
    echo "🎉 TOUT SEMBLE OK!\n";
    echo "   Vous pouvez envoyer des newsletters via Admin → Newsletter.\n";
}

echo "\n";
echo "═══════════════════════════════════════════════════════════\n";
echo "Pour mettre à jour le code: cd /var/www/html && git pull\n";
echo "Puis: cd backend && php artisan config:clear\n";
echo "═══════════════════════════════════════════════════════════\n";
