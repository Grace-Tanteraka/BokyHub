<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    throw new RuntimeException('Cette migration doit être lancée en ligne de commande.');
}

$databasePath = $argv[1] ?? '';
if ($databasePath === '') {
    fwrite(STDERR, "Usage : php 20261211_01_vider_emprunts_test.php <base-test.sqlite>\n");
    exit(2);
}

$databasePath = realpath($databasePath);
if ($databasePath === false || !is_file($databasePath)) {
    throw new RuntimeException('La base de test doit déjà exister.');
}

$basePrincipale = realpath(dirname(__DIR__) . '/bokyhub.db');
if ($databasePath === $basePrincipale) {
    throw new RuntimeException('Refus de vider la base principale du projet. Utilisez une copie de test.');
}

fwrite(STDOUT, "Base ciblée : {$databasePath}\nCette opération sauvegarde puis vide les emprunts et leurs détails.\nTapez « VIDER LES EMPRUNTS » pour confirmer : ");
if (trim((string) fgets(STDIN)) !== 'VIDER LES EMPRUNTS') {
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

foreach (['emprunt', 'detail_emprunt'] as $table) {
    if (!$hasTable($db, $table)) {
        throw new RuntimeException("Table requise introuvable : {$table}.");
    }
}

foreach (['test_backup_emprunt', 'test_backup_detail_emprunt'] as $table) {
    if ($hasTable($db, $table)) {
        throw new RuntimeException("Une sauvegarde existe déjà ({$table}). Restaurez-la avant de recommencer.");
    }
}

$db->beginTransaction();
try {
    $db->exec('CREATE TABLE test_backup_emprunt AS SELECT * FROM emprunt WHERE 0');
    $db->exec('CREATE TABLE test_backup_detail_emprunt AS SELECT * FROM detail_emprunt WHERE 0');
    $db->exec('INSERT INTO test_backup_emprunt SELECT * FROM emprunt');
    $db->exec('INSERT INTO test_backup_detail_emprunt SELECT * FROM detail_emprunt');

    $nombreEmprunts = (int) $db->query('SELECT COUNT(*) FROM test_backup_emprunt')->fetchColumn();
    $nombreDetails = (int) $db->query('SELECT COUNT(*) FROM test_backup_detail_emprunt')->fetchColumn();

    $db->exec('DELETE FROM emprunt');

    $empruntsRestants = (int) $db->query('SELECT COUNT(*) FROM emprunt')->fetchColumn();
    $detailsRestants = (int) $db->query('SELECT COUNT(*) FROM detail_emprunt')->fetchColumn();
    if ($empruntsRestants !== 0 || $detailsRestants !== 0) {
        throw new RuntimeException('Les emprunts et leurs détails n’ont pas tous été vidés.');
    }

    if ($db->query('PRAGMA foreign_key_check')->fetchAll(PDO::FETCH_ASSOC) !== []) {
        throw new RuntimeException('La vérification des clés étrangères a échoué.');
    }

    $db->commit();
} catch (Throwable $e) {
    if ($db->inTransaction()) {
        $db->rollBack();
    }
    throw $e;
}

fwrite(STDOUT, "Table emprunt vidée. {$nombreEmprunts} emprunt(s) et {$nombreDetails} détail(s) sont sauvegardés pour restauration.\n");
