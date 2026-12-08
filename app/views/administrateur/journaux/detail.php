<?php
$pageTitle = "BokyHub - Journaux";
require __DIR__ . "/../../partials/header.php";
?>
<p class="mb-3"><a href="/journaux" class="text-decoration-none">&laquo; Retour à la liste</a></p>
<div class="bh-card p-4">
    <h1>Journal #<?= (int) $journal['id'] ?></h1>
    <dl class="bh-detail-grid">
        <div class="bh-detail-item"><dt>ID</dt><dd><?= (int) $journal['id'] ?></dd></div>
        <div class="bh-detail-item"><dt>Utilisateur</dt><dd><?= htmlspecialchars((string) ($journal['utilisateur_nom'] ?? 'Système'), ENT_QUOTES, 'UTF-8') ?></dd></div>
        <div class="bh-detail-item"><dt>Action</dt><dd><?= htmlspecialchars((string) $journal['action'], ENT_QUOTES, 'UTF-8') ?></dd></div>
        <div class="bh-detail-item"><dt>Cible</dt><dd><?= htmlspecialchars((string) $journal['cible'], ENT_QUOTES, 'UTF-8') ?></dd></div>
        <div class="bh-detail-item"><dt>Date</dt><dd><?= htmlspecialchars((string) $journal['date_action'], ENT_QUOTES, 'UTF-8') ?></dd></div>
    </dl>
    
    <div class="d-flex gap-2">
        <a href="/journaux/<?= (int) $journal['id'] ?>/modifier" class="btn btn-outline-primary">Modifier</a>
        <a href="/journaux/<?= (int) $journal['id'] ?>/supprimer" class="btn btn-outline-danger">Supprimer</a>
    </div>
</div>
<?php require __DIR__ . "/../../partials/footer.php"; ?>
