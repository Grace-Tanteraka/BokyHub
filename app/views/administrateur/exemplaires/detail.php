<?php
$pageTitle = "BokyHub - Exemplaires";
require __DIR__ . "/../../partials/header.php";
?>
<p class="mb-3"><a href="/exemplaires" class="text-decoration-none">&laquo; Retour à la liste</a></p>
<div class="bh-card p-4">
    <h1>Exemplaire #<?= (int) $exemplaire['id'] ?></h1>
    <dl class="bh-detail-grid">
        <div class="bh-detail-item"><dt>ID</dt><dd><?= (int) $exemplaire['id'] ?></dd></div>
        <div class="bh-detail-item"><dt>Code</dt><dd><?= htmlspecialchars((string) $exemplaire['code'], ENT_QUOTES, 'UTF-8') ?></dd></div>
        <div class="bh-detail-item"><dt>Livre</dt><dd><?= htmlspecialchars((string) $exemplaire['livre_titre'], ENT_QUOTES, 'UTF-8') ?></dd></div>
        <div class="bh-detail-item"><dt>Prix du livre (MGA)</dt><dd><?= number_format((float) $exemplaire['livre_prix'], 2, ',', ' ') ?></dd></div>
        <div class="bh-detail-item"><dt>État</dt><dd><?= htmlspecialchars((string) $exemplaire['etat_nom'], ENT_QUOTES, 'UTF-8') ?></dd></div>
    </dl>
    
    <div class="d-flex gap-2">
        <a href="/exemplaires/<?= (int) $exemplaire['id'] ?>/modifier" class="btn btn-outline-primary">Modifier</a>
        <a href="/exemplaires/<?= (int) $exemplaire['id'] ?>/supprimer" class="btn btn-outline-danger">Supprimer</a>
    </div>
</div>
<?php require __DIR__ . "/../../partials/footer.php"; ?>
