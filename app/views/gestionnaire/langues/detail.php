<?php
$pageTitle = "BokyHub - Langues";
require __DIR__ . "/../../partials/header.php";
?>
<p class="mb-3"><a href="/langues" class="text-decoration-none">&laquo; Retour à la liste</a></p>
<div class="bh-card p-4">
    <h1>Langue #<?= (int) $langue['id'] ?></h1>
    <dl class="bh-detail-grid">
        <div class="bh-detail-item"><dt>ID</dt><dd><?= (int) $langue['id'] ?></dd></div>
        <div class="bh-detail-item"><dt>Code</dt><dd><?= htmlspecialchars((string) $langue['code'], ENT_QUOTES, 'UTF-8') ?></dd></div>
        <div class="bh-detail-item"><dt>Libellé</dt><dd><?= htmlspecialchars((string) ($langue['libelle'] ?? ''), ENT_QUOTES, 'UTF-8') ?></dd></div>
    </dl>
    
    <div class="d-flex gap-2">
        <a href="/langues/<?= (int) $langue['id'] ?>/modifier" class="btn btn-outline-primary">Modifier</a>
        <a href="/langues/<?= (int) $langue['id'] ?>/supprimer" class="btn btn-outline-danger">Supprimer</a>
    </div>
</div>
<?php require __DIR__ . "/../../partials/footer.php"; ?>
