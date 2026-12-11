<?php

declare(strict_types=1);

$databasePath = $argv[1] ?? __DIR__ . '/../bokyhub.db';
if (!is_file($databasePath)) {
    throw new RuntimeException("Base SQLite introuvable : {$databasePath}");
}

$db = new PDO('sqlite:' . $databasePath);
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$hasJournalTable = $db->query(
    "SELECT 1 FROM sqlite_master WHERE type = 'table' AND name = 'journal'"
)->fetchColumn();
if ($hasJournalTable === false) {
    throw new RuntimeException('La migration nécessite la table journal.');
}

$db->beginTransaction();
try {
    $db->exec('CREATE INDEX IF NOT EXISTS idx_journal_action ON journal (action)');
    $db->exec('CREATE INDEX IF NOT EXISTS idx_journal_id_utilisateur ON journal (id_utilisateur)');
    $db->exec('CREATE INDEX IF NOT EXISTS idx_journal_date_action ON journal (date_action)');
    $db->commit();
} catch (Throwable $e) {
    if ($db->inTransaction()) {
        $db->rollBack();
    }
    throw $e;
}

echo "Index du journal d'audit créés.\n";
