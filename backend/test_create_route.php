<?php
/**
 * Script pour tester la route create des advertisements
 */

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "=== Test de la route advertisements.create ===\n\n";

try {
    // Créer un nouvel Advertisement
    $advertisement = new \App\Models\Advertisement();
    
    echo "✓ Objet Advertisement créé\n";
    echo "  - exists: " . ($advertisement->exists ? 'true' : 'false') . "\n";
    echo "  - media_type: " . ($advertisement->media_type ?? 'null') . "\n";
    echo "  - image_path: " . ($advertisement->image_path ?? 'null') . "\n";
    echo "  - video_url: " . ($advertisement->video_url ?? 'null') . "\n\n";
    
    // Tester le rendu de la vue
    echo "Test du rendu de la vue...\n";
    $view = view('admin.advertisements.form', ['advertisement' => $advertisement]);
    $html = $view->render();
    
    echo "✓ Vue rendue avec succès !\n";
    echo "  Taille du HTML: " . strlen($html) . " caractères\n\n";
    
    echo "✅ Tout fonctionne !\n";
    
} catch (\Exception $e) {
    echo "❌ ERREUR:\n";
    echo "Message: " . $e->getMessage() . "\n";
    echo "Fichier: " . $e->getFile() . ":" . $e->getLine() . "\n\n";
    echo "Trace:\n" . $e->getTraceAsString() . "\n";
    exit(1);
}
