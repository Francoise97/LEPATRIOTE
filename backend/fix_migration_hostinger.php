<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "=== VÉRIFICATION MIGRATION ADVERTISEMENTS ===\n\n";

// Vérifier si les colonnes existent
$columns = \DB::select("SHOW COLUMNS FROM advertisements LIKE 'rotation_interval'");

if (!empty($columns)) {
    echo "✓ Les colonnes existent déjà dans la table advertisements\n\n";
    
    // Vérifier si la migration est enregistrée
    $migrationExists = \DB::table('migrations')
        ->where('migration', '2026_12_24_120000_extend_advertisements_table')
        ->exists();
    
    if ($migrationExists) {
        echo "✓ La migration est déjà enregistrée dans la table migrations\n";
    } else {
        echo "✗ La migration n'est PAS enregistrée dans la table migrations\n";
        echo "→ Insertion de l'enregistrement...\n";
        
        // Trouver le dernier batch
        $lastBatch = \DB::table('migrations')->max('batch') ?? 0;
        
        \DB::table('migrations')->insert([
            'migration' => '2026_12_24_120000_extend_advertisements_table',
            'batch' => $lastBatch + 1
        ]);
        
        echo "✓ Migration enregistrée avec succès (batch " . ($lastBatch + 1) . ")\n";
    }
} else {
    echo "✗ Les colonnes n'existent pas encore\n";
    echo "→ La migration doit être exécutée normalement\n";
}

echo "\n=== COLONNES ACTUELLES DE LA TABLE ADVERTISEMENTS ===\n";
$allColumns = \DB::select("SHOW COLUMNS FROM advertisements");
foreach ($allColumns as $col) {
    echo "- {$col->Field} ({$col->Type})\n";
}
