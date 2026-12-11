<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    throw new RuntimeException('Cette migration doit être lancée en ligne de commande.');
}

$databasePath = $argv[1] ?? '';
if ($databasePath === '') {
    fwrite(STDERR, "Usage : php 20261211_02_restaurer_emprunts_test.php <base-test.sqlite>\n");
    exit(2);
}

$databasePath = realpath($databasePath);
if ($databasePath === false || !is_file($databasePath)) {
    throw new RuntimeException('La base de test doit déjà exister.');
}

$basePrincipale = realpath(dirname(__DIR__) . '/bokyhub.db');
if ($databasePath === $basePrincipale) {
    throw new RuntimeException('Refus de modifier la base principale du projet. Utilisez une copie de test.');
}

fwrite(STDOUT, "Base ciblée : {$databasePath}\nLa restauration remplacera les emprunts et détails actuels par la sauvegarde.\nTapez « RESTAURER LES EMPRUNTS » pour confirmer : ");
if (trim((string) fgets(STDIN)) !== 'RESTAURER LES EMPRUNTS') {
    fwrite(STDOUT, "Opération annulée.\n");
    exit(1);
}

$db = new PDO('sqlite:' . $databasePath);
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$db->exec('PRAGMA foreign_keys = ON');
if ((int) $db->query('PRAGMA foreign_keys')->fetchColumn() !== 1) {
    throw new RuntimeException('Les clés étrangères SQLite ne sont pas activées.');
}

$hasTable = static function (PDO $db, string $table): bool {
    $stmt = $db->prepare("SELECT 1 FROM sqlite_master WHERE type = 'table' AND name = :name");
    $stmt->execute([':name' => $table]);

    return $stmt->fetchColumn() !== false;
};

foreach (['emprunt', 'detail_emprunt', 'test_backup_emprunt', 'test_backup_detail_emprunt'] as $table) {
    if (!$hasTable($db, $table)) {
        throw new RuntimeException("Table requise introuvable : {$table}. Lancez d’abord la migration de vidage.");
    }
}

$columns = static function (PDO $db, string $table): array {
    return array_column($db->query('PRAGMA table_info(' . $table . ')')->fetchAll(PDO::FETCH_ASSOC), 'name');
};

foreach (['emprunt', 'detail_emprunt'] as $table) {
    $backupTable = 'test_backup_' . $table;
    if ($columns($db, $table) !== $columns($db, $backupTable)) {
        throw new RuntimeException("La structure de {$table} a changé depuis la sauvegarde; restauration annulée.");
    }
}

$db->beginTransaction();
try {
    $nombreEmprunts = (int) $db->query('SELECT COUNT(*) FROM test_backup_emprunt')->fetchColumn();
    $nombreDetails = (int) $db->query('SELECT COUNT(*) FROM test_backup_detail_emprunt')->fetchColumn();

    $db->exec('DELETE FROM emprunt');
    $db->exec('INSERT INTO emprunt SELECT * FROM test_backup_emprunt');
    $db->exec('INSERT INTO detail_emprunt SELECT * FROM test_backup_detail_emprunt');

    $empruntsRestaures = (int) $db->query('SELECT COUNT(*) FROM emprunt')->fetchColumn();
    $detailsRestaures = (int) $db->query('SELECT COUNT(*) FROM detail_emprunt')->fetchColumn();
    if ($empruntsRestaures !== $nombreEmprunts || $detailsRestaures !== $nombreDetails) {
        throw new RuntimeException('Le nombre de lignes restaurées ne correspond pas à la sauvegarde.');
    }

    if ($db->query('PRAGMA foreign_key_check')->fetchAll(PDO::FETCH_ASSOC) !== []) {
        throw new RuntimeException('La restauration a détecté des références étrangères invalides.');
    }

    $db->exec('DROP TABLE test_backup_detail_emprunt');
    $db->exec('DROP TABLE test_backup_emprunt');
    $db->commit();
} catch (Throwable $e) {
    if ($db->inTransaction()) {
        $db->rollBack();
    }
    throw $e;
}

fwrite(STDOUT, "{$nombreEmprunts} emprunt(s) et {$nombreDetails} détail(s) restaurés; la sauvegarde temporaire a été supprimée.\n");
