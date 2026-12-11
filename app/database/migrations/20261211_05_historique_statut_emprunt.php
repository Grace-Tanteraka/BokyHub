<?php

declare(strict_types=1);

$databasePath = $argv[1] ?? __DIR__ . '/../bokyhub.db';
if (!is_file($databasePath)) {
    throw new RuntimeException("Base SQLite introuvable : {$databasePath}");
}

$db = new PDO('sqlite:' . $databasePath);
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$db->exec('PRAGMA foreign_keys = ON');

$db->beginTransaction();
try {
    $db->exec(
        "CREATE TABLE IF NOT EXISTS historique_statut_emprunt
         (
             id INTEGER PRIMARY KEY AUTOINCREMENT,
             id_emprunt INTEGER NOT NULL,
             ancien_statut VARCHAR(20),
             nouveau_statut VARCHAR(20) NOT NULL
                 CHECK (nouveau_statut IN ('draft', 'validated', 'delivered', 'cancelled')),
             id_utilisateur INTEGER,
             date_changement TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
             CHECK (ancien_statut IS NULL OR ancien_statut IN ('draft', 'validated', 'delivered', 'cancelled')),
             FOREIGN KEY (id_emprunt) REFERENCES emprunt (id) ON DELETE CASCADE,
             FOREIGN KEY (id_utilisateur) REFERENCES utilisateur (id) ON DELETE SET NULL
         )"
    );
    $db->exec(
        'CREATE INDEX IF NOT EXISTS idx_historique_statut_emprunt_date
         ON historique_statut_emprunt (id_emprunt, date_changement, id)'
    );
    $db->commit();
} catch (Throwable $e) {
    if ($db->inTransaction()) {
        $db->rollBack();
    }
    throw $e;
}

echo "Migration de l’historique des statuts d’emprunt terminée.\n";
