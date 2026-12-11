<?php

declare(strict_types=1);

$databasePath = $argv[1] ?? __DIR__ . '/../bokyhub.db';
if (!is_file($databasePath)) {
    throw new RuntimeException("Base SQLite introuvable : {$databasePath}");
}

$db = new PDO('sqlite:' . $databasePath);
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$hasColumn = false;
foreach ($db->query('PRAGMA table_info(livre)')->fetchAll(PDO::FETCH_ASSOC) as $column) {
    if ($column['name'] === 'seuil_stock') {
        $hasColumn = true;
        break;
    }
}

if (!$hasColumn) {
    $db->exec('ALTER TABLE livre ADD COLUMN seuil_stock INTEGER CHECK (seuil_stock IS NULL OR seuil_stock > 0)');
}

echo "Migration des seuils de stock des livres terminée.\n";
