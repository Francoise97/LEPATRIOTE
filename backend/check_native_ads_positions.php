<?php
/**
 * Script de diagnostic pour vérifier les publicités natives par position
 * Usage: php check_native_ads_positions.php
 */

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "=== Diagnostic des Publicités Natives ===\n\n";

$ads = \App\Models\NativeAd::all();

echo "Total de publicités natives : " . $ads->count() . "\n\n";

if ($ads->isEmpty()) {
    echo "❌ Aucune publicité native trouvée dans la base de données.\n";
    echo "Créez-en une depuis l'admin : /redaction-kossi-2026/native-ads/create\n";
    exit(0);
}

echo "Liste des publicités:\n";
echo str_repeat("-", 80) . "\n";
printf("%-4s | %-20s | %-15s | %-10s | %-10s\n", "ID", "Titre", "Position", "Active", "Clics");
echo str_repeat("-", 80) . "\n";

foreach ($ads as $ad) {
    printf(
        "%-4s | %-20s | %-15s | %-10s | %-10s\n",
        $ad->id,
        \Illuminate\Support\Str::limit($ad->title, 20),
        $ad->position,
        $ad->is_active ? 'OUI' : 'NON',
        $ad->clicks_count ?? 0
    );
}

echo str_repeat("-", 80) . "\n\n";

// Vérifier par position
$positions = ['homepage', 'article', 'sidebar', 'in_article'];

echo "Publicités actives par position:\n";
foreach ($positions as $position) {
    $count = \App\Models\NativeAd::active()
        ->where('position', $position)
        ->count();
    echo "  $position: $count pub(s)\n";
}

echo "\n";
echo "✅ Diagnostic terminé.\n";
echo "Note: Les publicités avec 'is_active' = NON ne s'affichent pas sur le site.\n";
