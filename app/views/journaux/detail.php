<?php
$pageTitle = "BokyHub - Journaux";
require __DIR__ . "/../partials/header.php";
?>
<p><a href="/journaux">&laquo; Retour à la liste</a></p>
    <h1>Journal #<?= (int) $journal['id'] ?></h1>
    <dl class="bh-detail-grid">
        <div class="bh-detail-item"><dt>ID</dt><dd><?= (int) $journal['id'] ?></dd></div>
        <div class="bh-detail-item"><dt>Utilisateur</dt><dd><?= htmlspecialchars((string) ($journal['utilisateur_nom'] ?? 'Système'), ENT_QUOTES, 'UTF-8') ?></dd></div>
        <div class="bh-detail-item"><dt>Action</dt><dd><?= htmlspecialchars((string) $journal['action'], ENT_QUOTES, 'UTF-8') ?></dd></div>
        <div class="bh-detail-item"><dt>Cible</dt><dd><?= htmlspecialchars((string) $journal['cible'], ENT_QUOTES, 'UTF-8') ?></dd></div>
        <div class="bh-detail-item"><dt>Date</dt><dd><?= htmlspecialchars((string) $journal['date_action'], ENT_QUOTES, 'UTF-8') ?></dd></div>
    </dl>
    <p>
        <a href="/journaux/<?= (int) $journal['id'] ?>/modifier">Modifier</a> |
        <a href="/journaux/<?= (int) $journal['id'] ?>/supprimer">Supprimer</a>
    </p>
<?php require __DIR__ . "/../partials/footer.php"; ?>
