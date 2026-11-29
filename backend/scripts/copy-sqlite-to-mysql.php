<?php

/**
 * Copie one-shot des données SQLite -> MySQL (base "lepatriote").
 * Usage : php scripts/copy-sqlite-to-mysql.php
 * La base MySQL doit déjà être migrée (php artisan migrate).
 */

$sqlitePath = __DIR__.'/../database/database.sqlite';
$mysqlDsn = 'mysql:host=127.0.0.1;port=3306;dbname=lepatriote;charset=utf8mb4';

if (! file_exists($sqlitePath)) {
    fwrite(STDERR, "Fichier SQLite introuvable : {$sqlitePath}\n");
    exit(1);
}

$src = new PDO('sqlite:'.$sqlitePath, null, null, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
]);
$dst = new PDO($mysqlDsn, 'root', '', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
]);

$dst->exec('SET FOREIGN_KEY_CHECKS=0');

$tables = $src->query("SELECT name FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%' ORDER BY name")
    ->fetchAll(PDO::FETCH_COLUMN);

$skip = ['migrations']; // déjà à jour via php artisan migrate

foreach ($tables as $table) {
    if (in_array($table, $skip, true)) {
        echo "-- {$table} : ignoré (déjà migré)\n";
        continue;
    }

    // La table doit exister côté MySQL (créée par les migrations).
    $exists = $dst->query('SHOW TABLES LIKE '.var_export($table, true))->fetchColumn();
    if (! $exists) {
        echo "!! {$table} : absente côté MySQL, ignorée\n";
        continue;
    }

    $dst->exec("TRUNCATE TABLE `{$table}`");

    $rows = $src->query("SELECT * FROM `{$table}`")->fetchAll(PDO::FETCH_ASSOC);
    if (! $rows) {
        echo "== {$table} : 0 ligne\n";
        continue;
    }

    $columns = array_keys($rows[0]);
    $colList = '`'.implode('`,`', $columns).'`';
    $stmt = $dst->prepare("INSERT INTO `{$table}` ({$colList}) VALUES (".implode(',', array_fill(0, count($columns), '?')).')');

    foreach ($rows as $row) {
        $stmt->execute(array_map(
            fn ($v) => $v === null ? null : (string) $v,
            array_values($row)
        ));
    }

    echo "== {$table} : ".count($rows)." ligne(s) copiée(s)\n";
}

$dst->exec('SET FOREIGN_KEY_CHECKS=1');
echo "Terminé.\n";
