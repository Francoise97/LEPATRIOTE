<?php
/**
 * Script pour afficher les dernières erreurs Laravel
 */

echo "=== Dernières erreurs Laravel ===\n\n";

// Chemin vers le fichier de log
$logFile = __DIR__.'/storage/logs/laravel.log';

if (!file_exists($logFile)) {
    echo "❌ Fichier de log introuvable: $logFile\n";
    exit(1);
}

// Lire les 100 dernières lignes
$lines = file($logFile);
$lastLines = array_slice($lines, -200);

echo implode('', $lastLines);
