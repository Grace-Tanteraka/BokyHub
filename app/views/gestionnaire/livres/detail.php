<?php
$pageTitle = 'BokyHub - Détail du livre';
require __DIR__ . '/../../partials/header.php';
?>
<p class="mb-3">
    <a href="/livres" class="text-decoration-none">
        <i class="fa-solid fa-arrow-left me-1" aria-hidden="true"></i> Retour à la liste
    </a>
</p>

<div class="bh-card p-4">
    <div class="d-flex justify-content-between align-items-start mb-3">
        <h1 class="mb-0"><?= htmlspecialchars((string) $livre['titre'], ENT_QUOTES, 'UTF-8') ?></h1>
        <span class="badge bh-badge-category">
            <i class="fa-solid fa-tag me-1" aria-hidden="true"></i>
            <?= htmlspecialchars((string) $livre['categorie_nom'], ENT_QUOTES, 'UTF-8') ?>
        </span>
    </div>
    <dl class="bh-detail-grid">
        <div class="bh-detail-item"><dt>Auteur</dt><dd><?= htmlspecialchars((string) $livre['auteur'], ENT_QUOTES, 'UTF-8') ?></dd></div>
        <div class="bh-detail-item"><dt>Année</dt><dd><?= htmlspecialchars((string) ($livre['annee'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></dd></div>
        <div class="bh-detail-item"><dt>Prix (MGA)</dt><dd><?= number_format((float) $livre['prix'], 2, ',', ' ') ?></dd></div>
    </dl>
    <div class="d-flex gap-2">
        <a href="/livres/<?= (int) $livre['id'] ?>/modifier" class="btn btn-outline-primary">
            <i class="fa-solid fa-pen-to-square me-1" aria-hidden="true"></i> Modifier
        </a>
        <a href="/livres/<?= (int) $livre['id'] ?>/supprimer" class="btn btn-outline-danger">
            <i class="fa-solid fa-trash me-1" aria-hidden="true"></i> Supprimer
        </a>
    </div>
</div>
<?php require __DIR__ . '/../../partials/footer.php'; ?>
