<?php
$pageTitle = "BokyHub - Emprunts";
require __DIR__ . "/../../partials/header.php";
?>
<p class="mb-3"><a href="/emprunts" class="text-decoration-none">&laquo; Retour à la liste</a></p>
<div class="bh-card p-4">
    <h1>Emprunt #<?= (int) $emprunt['id'] ?></h1>
    <dl class="bh-detail-grid">
        <div class="bh-detail-item"><dt>ID</dt><dd><?= (int) $emprunt['id'] ?></dd></div>
        <div class="bh-detail-item"><dt>Exemplaire</dt><dd><?= htmlspecialchars((string) $emprunt['exemplaire_code'], ENT_QUOTES, 'UTF-8') ?></dd></div>
        <div class="bh-detail-item"><dt>Utilisateur</dt><dd><?= htmlspecialchars((string) $emprunt['utilisateur_nom'], ENT_QUOTES, 'UTF-8') ?></dd></div>
        <div class="bh-detail-item"><dt>Prix unitaire (MGA)</dt><dd><?= number_format((float) $emprunt['unit_price'], 2, ',', ' ') ?></dd></div>
        <div class="bh-detail-item"><dt>Date emprunt</dt><dd><?= htmlspecialchars((string) $emprunt['date_emprunt'], ENT_QUOTES, 'UTF-8') ?></dd></div>
        <div class="bh-detail-item"><dt>Date retour prévue</dt><dd><?= htmlspecialchars((string) $emprunt['date_retour_prevue'], ENT_QUOTES, 'UTF-8') ?></dd></div>
        <div class="bh-detail-item"><dt>Date retour réelle</dt><dd><?= htmlspecialchars((string) ($emprunt['date_retour_reelle'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></dd></div>
    </dl>
    
    <div class="d-flex gap-2">
        <a href="/emprunts/<?= (int) $emprunt['id'] ?>/modifier" class="btn btn-outline-primary">Modifier</a>
        <a href="/emprunts/<?= (int) $emprunt['id'] ?>/supprimer" class="btn btn-outline-danger">Supprimer</a>
    </div>
</div>
<?php require __DIR__ . "/../../partials/footer.php"; ?>
