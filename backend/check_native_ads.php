<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "=== PUBLICITÉS NATIVES ===\n\n";

$ads = \App\Models\NativeAd::all();

echo "Total: " . $ads->count() . " publicité(s) native(s)\n\n";

foreach ($ads as $ad) {
    echo "ID: {$ad->id}\n";
    echo "Titre: {$ad->title}\n";
    echo "Active: " . ($ad->is_active ? 'OUI ✓' : 'NON ✗') . "\n";
    echo "Position: {$ad->position}\n";
    echo "Starts at: " . ($ad->starts_at ? $ad->starts_at->format('Y-m-d H:i') : 'NULL') . "\n";
    echo "Ends at: " . ($ad->ends_at ? $ad->ends_at->format('Y-m-d H:i') : 'NULL') . "\n";
    echo "Image: " . ($ad->image ? 'OUI' : 'NON') . "\n";
    echo "---\n\n";
}

// Test du scope active
echo "=== PUBS NATIVES ACTIVES (via scope) ===\n";
$activeAds = \App\Models\NativeAd::active()->get();
echo "Total actives: " . $activeAds->count() . "\n";
foreach ($activeAds as $ad) {
    echo "- {$ad->title}\n";
}
