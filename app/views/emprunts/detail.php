<?php
$pageTitle = "BokyHub - Emprunts";
require __DIR__ . "/../partials/header.php";
?>
<p><a href="/emprunts">&laquo; Retour à la liste</a></p>
    <h1>Emprunt #<?= (int) $emprunt['id'] ?></h1>
    <dl class="bh-detail-grid">
        <div class="bh-detail-item"><dt>ID</dt><dd><?= (int) $emprunt['id'] ?></dd></div>
        <div class="bh-detail-item"><dt>Exemplaire</dt><dd><?= htmlspecialchars((string) $emprunt['exemplaire_code'], ENT_QUOTES, 'UTF-8') ?></dd></div>
        <div class="bh-detail-item"><dt>Utilisateur</dt><dd><?= htmlspecialchars((string) $emprunt['utilisateur_nom'], ENT_QUOTES, 'UTF-8') ?></dd></div>
        <div class="bh-detail-item"><dt>Date emprunt</dt><dd><?= htmlspecialchars((string) $emprunt['date_emprunt'], ENT_QUOTES, 'UTF-8') ?></dd></div>
        <div class="bh-detail-item"><dt>Date retour prévue</dt><dd><?= htmlspecialchars((string) $emprunt['date_retour_prevue'], ENT_QUOTES, 'UTF-8') ?></dd></div>
        <div class="bh-detail-item"><dt>Date retour réelle</dt><dd><?= htmlspecialchars((string) ($emprunt['date_retour_reelle'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></dd></div>
    </dl>
    <p>
        <a href="/emprunts/<?= (int) $emprunt['id'] ?>/modifier">Modifier</a> |
        <a href="/emprunts/<?= (int) $emprunt['id'] ?>/supprimer">Supprimer</a>
    </p>
<?php require __DIR__ . "/../partials/footer.php"; ?>
