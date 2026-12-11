<?php

declare(strict_types=1);

$databasePath = $argv[1] ?? __DIR__ . '/../bokyhub.db';
if (!is_file($databasePath)) {
    throw new RuntimeException("Base SQLite introuvable : {$databasePath}");
}

$db = new PDO('sqlite:' . $databasePath);
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$hasColumn = static function (PDO $db, string $table, string $column): bool {
    foreach ($db->query('PRAGMA table_info(' . $table . ')')->fetchAll(PDO::FETCH_ASSOC) as $row) {
        if ($row['name'] === $column) {
            return true;
        }
    }

    return false;
};

$hadVerificationColumn = $hasColumn($db, 'utilisateur', 'email_verified_at');
$db->beginTransaction();
try {
    foreach ([
        'email_verified_at' => 'TEXT',
        'pending_email' => 'VARCHAR(255)',
        'email_verification_token' => 'VARCHAR(64)',
        'email_verification_expires' => 'TEXT',
        'email_verification_sent_at' => 'TEXT',
    ] as $column => $type) {
        if (!$hasColumn($db, 'utilisateur', $column)) {
            $db->exec('ALTER TABLE utilisateur ADD COLUMN ' . $column . ' ' . $type);
        }
    }

    if (!$hadVerificationColumn) {
        $db->exec('UPDATE utilisateur SET email_verified_at = CURRENT_TIMESTAMP WHERE email_verified_at IS NULL');
    }
    $db->exec(
        'CREATE INDEX IF NOT EXISTS idx_utilisateur_email_verification_token
         ON utilisateur (email_verification_token)'
    );
    $db->exec(
        'CREATE UNIQUE INDEX IF NOT EXISTS idx_utilisateur_pending_email
         ON utilisateur (pending_email)
         WHERE pending_email IS NOT NULL'
    );
    $db->exec(
        'CREATE TABLE IF NOT EXISTS email_verification_requests
         (
             email_hash VARCHAR(64) NOT NULL,
             requested_at TEXT NOT NULL
         )'
    );
    $db->exec(
        'CREATE INDEX IF NOT EXISTS idx_email_verification_requests_email_date
         ON email_verification_requests (email_hash, requested_at)'
    );
    $db->commit();
} catch (Throwable $e) {
    if ($db->inTransaction()) {
        $db->rollBack();
    }
    throw $e;
}

echo "Migration de vérification des adresses e-mail terminée.\n";
