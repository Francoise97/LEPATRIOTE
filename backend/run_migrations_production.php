<?php
/**
 * Script pour exécuter les migrations en production
 * Usage: php run_migrations_production.php
 */

echo "=== Exécution des migrations en production ===\n\n";

// Exécuter la commande de migration
passthru('php artisan migrate --force 2>&1', $returnCode);

if ($returnCode === 0) {
    echo "\n✅ Migrations exécutées avec succès !\n";
} else {
    echo "\n❌ Erreur lors de l'exécution des migrations.\n";
    exit($returnCode);
}

echo "\n=== Vérification des tables ===\n\n";

// Charger Laravel
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

// Vérifier les colonnes de native_ads
echo "Colonnes de la table 'native_ads':\n";
$nativeAdsColumns = \Illuminate\Support\Facades\DB::select('SHOW COLUMNS FROM native_ads');
foreach ($nativeAdsColumns as $column) {
    echo "  - {$column->Field} ({$column->Type})\n";
}

echo "\nColonnes de la table 'advertisements':\n";
$adsColumns = \Illuminate\Support\Facades\DB::select('SHOW COLUMNS FROM advertisements');
foreach ($adsColumns as $column) {
    echo "  - {$column->Field} ({$column->Type})\n";
}

echo "\n✅ Vérification terminée.\n";
