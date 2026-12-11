<?php
$fichier = __DIR__ . '/bokyhub.db';
if (file_exists($fichier)) {
    unlink($fichier); // on repart d'une base vide
}

$pdo = new PDO('sqlite:' . $fichier);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$pdo->exec(file_get_contents(__DIR__ . '/schema.sql'));
$pdo->exec(file_get_contents(__DIR__ . '/seed.sql'));

$appliquerMigration = static function (string $nomFichier) use ($fichier): void {
    $argv = [PHP_BINARY, $fichier];
    require __DIR__ . '/migrations/' . $nomFichier;
};

$appliquerMigration('20261211_03_mot_de_passe_oublie.php');
$appliquerMigration('20261211_04_verification_email.php');
$appliquerMigration('20261211_05_historique_statut_emprunt.php');
$appliquerMigration('20261211_06_seuil_stock_livre.php');

echo "Base créée : bokyhub.db\n";