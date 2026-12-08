<?php

declare(strict_types=1);

$databasePath = $argv[1] ?? __DIR__ . '/bokyhub.db';
if (!is_file($databasePath)) {
    throw new RuntimeException("Base SQLite introuvable : {$databasePath}");
}

$db = new PDO('sqlite:' . $databasePath);
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$hasColumn = static function (PDO $db, string $table, string $column): bool {
    $columns = $db->query('PRAGMA table_info(' . $table . ')')->fetchAll(PDO::FETCH_ASSOC);
    foreach ($columns as $row) {
        if ($row['name'] === $column) {
            return true;
        }
    }

    return false;
};

$db->beginTransaction();
try {
    if (!$hasColumn($db, 'livre', 'prix')) {
        $db->exec('ALTER TABLE livre ADD COLUMN prix DECIMAL(10, 2) NOT NULL DEFAULT 0 CHECK (prix >= 0)');
    }

    if (!$hasColumn($db, 'emprunt', 'unit_price')) {
        $db->exec('ALTER TABLE emprunt ADD COLUMN unit_price DECIMAL(10, 2) NOT NULL DEFAULT 0 CHECK (unit_price >= 0)');
        $db->exec(
            'UPDATE emprunt
             SET unit_price = COALESCE((
                 SELECT l.prix
                 FROM exemplaire e
                 INNER JOIN livre l ON l.id = e.id_livre
                 WHERE e.id = emprunt.id_exemplaire
             ), 0)'
        );
    }

    $db->commit();
} catch (Throwable $e) {
    if ($db->inTransaction()) {
        $db->rollBack();
    }
    throw $e;
}

echo "Migration des prix terminée sans supprimer les données existantes.\n";
