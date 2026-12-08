<?php
$pageTitle = "BokyHub - Journaux";
require __DIR__ . "/../partials/header.php";
?>
<p><a href="/journaux">&laquo; Retour à la liste</a></p>
    <h1>Journal #<?= (int) $journal['id'] ?></h1>
    <ul>
        <li><strong>ID :</strong> <?= (int) $journal['id'] ?></li>
        <li><strong>Utilisateur :</strong> <?= htmlspecialchars((string) ($journal['utilisateur_nom'] ?? 'Système'), ENT_QUOTES, 'UTF-8') ?></li>
        <li><strong>Action :</strong> <?= htmlspecialchars((string) $journal['action'], ENT_QUOTES, 'UTF-8') ?></li>
        <li><strong>Cible :</strong> <?= htmlspecialchars((string) $journal['cible'], ENT_QUOTES, 'UTF-8') ?></li>
        <li><strong>Date :</strong> <?= htmlspecialchars((string) $journal['date_action'], ENT_QUOTES, 'UTF-8') ?></li>
    </ul>
    <p>
        <a href="/journaux/<?= (int) $journal['id'] ?>/modifier">Modifier</a> |
        <a href="/journaux/<?= (int) $journal['id'] ?>/supprimer">Supprimer</a>
    </p>
<?php require __DIR__ . "/../partials/footer.php"; ?>
