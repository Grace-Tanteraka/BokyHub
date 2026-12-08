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

$hasTable = static function (PDO $db, string $table): bool {
    $stmt = $db->prepare("SELECT 1 FROM sqlite_master WHERE type = 'table' AND name = :name");
    $stmt->execute([':name' => $table]);

    return $stmt->fetchColumn() !== false;
};

$db->exec('PRAGMA foreign_keys = OFF');
$db->beginTransaction();
$backfillTotalPrice = false;
try {
    if (!$hasColumn($db, 'livre', 'prix')) {
        $db->exec('ALTER TABLE livre ADD COLUMN prix DECIMAL(10, 2) NOT NULL DEFAULT 0 CHECK (prix >= 0)');
    }

    if ($hasColumn($db, 'emprunt', 'id_exemplaire') && !$hasColumn($db, 'emprunt', 'unit_price')) {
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

    if ($hasTable($db, 'detail_emprunt') && !$hasColumn($db, 'detail_emprunt', 'unit_price')) {
        $db->exec('ALTER TABLE detail_emprunt ADD COLUMN unit_price DECIMAL(10, 2) NOT NULL DEFAULT 0 CHECK (unit_price >= 0)');
        $db->exec(
            'UPDATE detail_emprunt
             SET unit_price = COALESCE((
             SELECT l.prix
             FROM exemplaire e
             INNER JOIN livre l ON l.id = e.id_livre
             WHERE e.id = detail_emprunt.id_exemplaire
             ), 0)'
        );
    }

    if (!$hasTable($db, 'detail_emprunt') && $hasColumn($db, 'emprunt', 'id_exemplaire')) {
        if ($hasTable($db, 'emprunt_legacy_normalization')) {
            throw new RuntimeException('Une table temporaire de migration existe déjà : emprunt_legacy_normalization.');
        }

        $db->exec('ALTER TABLE emprunt RENAME TO emprunt_legacy_normalization');
        $db->exec(
            "CREATE TABLE emprunt
             (
                 id                 INTEGER PRIMARY KEY AUTOINCREMENT,
                 id_utilisateur     INTEGER NOT NULL,
                 date_emprunt       TEXT NOT NULL DEFAULT CURRENT_DATE,
                 date_retour_prevue TEXT NOT NULL,
                 date_retour_reelle TEXT,
                 status             VARCHAR(20) NOT NULL DEFAULT 'delivered'
                                    CHECK (status IN ('draft', 'validated', 'delivered', 'cancelled')),
                 total_price        DECIMAL(10, 2) NOT NULL DEFAULT 0 CHECK (total_price >= 0),
                 FOREIGN KEY (id_utilisateur) REFERENCES utilisateur (id) ON DELETE RESTRICT
             )"
        );
        $backfillTotalPrice = true;
        $db->exec(
            'CREATE TABLE detail_emprunt
             (
                 id            INTEGER PRIMARY KEY AUTOINCREMENT,
                 id_emprunt    INTEGER NOT NULL,
                 id_exemplaire INTEGER NOT NULL,
                 unit_price    DECIMAL(10, 2) NOT NULL DEFAULT 0 CHECK (unit_price >= 0),
                 UNIQUE (id_emprunt, id_exemplaire),
                 FOREIGN KEY (id_emprunt)    REFERENCES emprunt (id)     ON DELETE CASCADE,
                 FOREIGN KEY (id_exemplaire) REFERENCES exemplaire (id) ON DELETE RESTRICT
             )'
        );
        $db->exec(
            'INSERT INTO emprunt (id, id_utilisateur, date_emprunt, date_retour_prevue, date_retour_reelle, status)
             SELECT id, id_utilisateur, date_emprunt, date_retour_prevue, date_retour_reelle, \'delivered\'
             FROM emprunt_legacy_normalization'
        );
        $db->exec(
            'INSERT INTO detail_emprunt (id, id_emprunt, id_exemplaire, unit_price)
             SELECT id, id, id_exemplaire, unit_price
             FROM emprunt_legacy_normalization'
        );
        $db->exec('DROP TABLE emprunt_legacy_normalization');
    }

    if (!$hasTable($db, 'detail_emprunt')) {
        throw new RuntimeException('La migration ne peut pas trouver une structure emprunt reconnue.');
    }

    if (!$hasColumn($db, 'emprunt', 'status')) {
        $db->exec(
            "ALTER TABLE emprunt
             ADD COLUMN status VARCHAR(20) NOT NULL DEFAULT 'delivered'
             CHECK (status IN ('draft', 'validated', 'delivered', 'cancelled'))"
        );
    }

    if (!$hasColumn($db, 'emprunt', 'total_price')) {
        $db->exec(
            'ALTER TABLE emprunt
             ADD COLUMN total_price DECIMAL(10, 2) NOT NULL DEFAULT 0 CHECK (total_price >= 0)'
        );
        $backfillTotalPrice = true;
    }

    if ($backfillTotalPrice) {
        $db->exec(
            'UPDATE emprunt
             SET total_price = (
                 SELECT COALESCE(SUM(d.unit_price), 0)
                 FROM detail_emprunt d
                 WHERE d.id_emprunt = emprunt.id
             )'
        );
    }

    $db->exec('CREATE INDEX IF NOT EXISTS idx_emprunt_utilisateur ON emprunt (id_utilisateur)');
    $db->exec('CREATE INDEX IF NOT EXISTS idx_emprunt_retour ON emprunt (date_retour_prevue)');
    $db->exec('CREATE INDEX IF NOT EXISTS idx_detail_emprunt_emprunt ON detail_emprunt (id_emprunt)');
    $db->exec('CREATE INDEX IF NOT EXISTS idx_detail_emprunt_exemplaire ON detail_emprunt (id_exemplaire)');

    $foreignKeyErrors = $db->query('PRAGMA foreign_key_check')->fetchAll(PDO::FETCH_ASSOC);
    if ($foreignKeyErrors !== []) {
        throw new RuntimeException('La migration a détecté des références étrangères invalides.');
    }

    $db->commit();
    $db->exec('PRAGMA foreign_keys = ON');
} catch (Throwable $e) {
    if ($db->inTransaction()) {
        $db->rollBack();
    }
    $db->exec('PRAGMA foreign_keys = ON');
    throw $e;
}

echo "Migration des prix, détails et totaux d'emprunt terminée sans supprimer les données existantes.\n";
