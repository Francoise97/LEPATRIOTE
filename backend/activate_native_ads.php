<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "=== ACTIVATION DES PUBLICITÉS NATIVES ===\n\n";

// Activer toutes les pubs natives
$updated = \DB::table('native_ads')
    ->update([
        'is_active' => true,
        'starts_at' => \DB::raw('COALESCE(starts_at, NOW())'),
        'ends_at' => \DB::raw('COALESCE(ends_at, DATE_ADD(NOW(), INTERVAL 1 MONTH))'),
    ]);

echo "Publicités natives mises à jour : {$updated}\n\n";

// Afficher toutes les pubs
$ads = \App\Models\NativeAd::all();
echo "Total après mise à jour : " . $ads->count() . "\n\n";

foreach ($ads as $ad) {
    echo "✓ {$ad->title} - " . ($ad->is_active ? 'ACTIVE' : 'INACTIVE') . "\n";
}

echo "\n=== TEST DU SCOPE ACTIVE ===\n";
$active = \App\Models\NativeAd::active()->count();
echo "Publicités actives détectées : {$active}\n";
