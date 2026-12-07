<?php
$fichier = __DIR__ . '/bokyhub.db';
if (file_exists($fichier)) {
    unlink($fichier); // on repart d'une base vide
}

$pdo = new PDO('sqlite:' . $fichier);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$pdo->exec(file_get_contents(__DIR__ . '/schema.sql'));
$pdo->exec(file_get_contents(__DIR__ . '/seed.sql'));

echo "Base créée : bokyhub.db\n";