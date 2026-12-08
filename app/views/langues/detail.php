<?php
$pageTitle = "BokyHub - Langues";
require __DIR__ . "/../partials/header.php";
?>
<p><a href="/langues">&laquo; Retour à la liste</a></p>
    <h1>Langue #<?= (int) $langue['id'] ?></h1>
    <ul>
        <li><strong>ID :</strong> <?= (int) $langue['id'] ?></li>
        <li><strong>Code :</strong> <?= htmlspecialchars((string) $langue['code'], ENT_QUOTES, 'UTF-8') ?></li>
        <li><strong>Libellé :</strong> <?= htmlspecialchars((string) ($langue['libelle'] ?? ''), ENT_QUOTES, 'UTF-8') ?></li>
    </ul>
    <p>
        <a href="/langues/<?= (int) $langue['id'] ?>/modifier">Modifier</a> |
        <a href="/langues/<?= (int) $langue['id'] ?>/supprimer">Supprimer</a>
    </p>
<?php require __DIR__ . "/../partials/footer.php"; ?>
