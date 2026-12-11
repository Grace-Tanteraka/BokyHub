<?php

declare(strict_types=1);

$databasePath = $argv[1] ?? __DIR__ . '/../bokyhub.db';
if (!is_file($databasePath)) {
    throw new RuntimeException("Base SQLite introuvable : {$databasePath}");
}

$db = new PDO('sqlite:' . $databasePath);
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$hasTable = static function (PDO $db, string $table): bool {
    $stmt = $db->prepare("SELECT 1 FROM sqlite_master WHERE type = 'table' AND name = :name");
    $stmt->execute([':name' => $table]);

    return $stmt->fetchColumn() !== false;
};

$hasColumn = static function (PDO $db, string $table, string $column): bool {
    foreach ($db->query('PRAGMA table_info(' . $table . ')')->fetchAll(PDO::FETCH_ASSOC) as $row) {
        if ($row['name'] === $column) {
            return true;
        }
    }

    return false;
};

if (!$hasTable($db, 'utilisateur')) {
    throw new RuntimeException('La migration nécessite la table utilisateur.');
}

$premiereExecution = !$hasTable($db, 'password_reset_requests');

$db->beginTransaction();
try {
    if (!$hasColumn($db, 'utilisateur', 'token_reset')) {
        $db->exec('ALTER TABLE utilisateur ADD COLUMN token_reset VARCHAR(255)');
    }
    if (!$hasColumn($db, 'utilisateur', 'token_expire')) {
        $db->exec('ALTER TABLE utilisateur ADD COLUMN token_expire TEXT');
    }

    if ($premiereExecution) {
        $db->exec('UPDATE utilisateur SET token_reset = NULL, token_expire = NULL');
    }
    $db->exec(
        'CREATE TABLE IF NOT EXISTS password_reset_requests
         (
             email_hash VARCHAR(64) NOT NULL,
             requested_at TEXT NOT NULL
         )'
    );
    $db->exec('CREATE INDEX IF NOT EXISTS idx_utilisateur_token_reset ON utilisateur (token_reset)');
    $db->exec(
        'CREATE INDEX IF NOT EXISTS idx_password_reset_requests_email_date
         ON password_reset_requests (email_hash, requested_at)'
    );
    $db->commit();
} catch (Throwable $e) {
    if ($db->inTransaction()) {
        $db->rollBack();
    }
    throw $e;
}

echo "Migration du flux de réinitialisation de mot de passe terminée.\n";
