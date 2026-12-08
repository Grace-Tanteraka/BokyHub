<?php
$pageTitle = "BokyHub - Utilisateurs";
require __DIR__ . "/../../partials/header.php";
?>
<p class="mb-3"><a href="/utilisateurs" class="text-decoration-none">&laquo; Retour à la liste</a></p>
<div class="bh-card p-4">
    <h1>Utilisateur #<?= (int) $utilisateur['id'] ?></h1>
    <dl class="bh-detail-grid">
        <div class="bh-detail-item"><dt>ID</dt><dd><?= (int) $utilisateur['id'] ?></dd></div>
        <div class="bh-detail-item"><dt>Nom</dt><dd><?= htmlspecialchars((string) $utilisateur['nom'], ENT_QUOTES, 'UTF-8') ?></dd></div>
        <div class="bh-detail-item"><dt>Email</dt><dd><?= htmlspecialchars((string) $utilisateur['email'], ENT_QUOTES, 'UTF-8') ?></dd></div>
        <div class="bh-detail-item"><dt>Rôle</dt><dd><?= htmlspecialchars((string) $utilisateur['role_nom'], ENT_QUOTES, 'UTF-8') ?></dd></div>
        <div class="bh-detail-item"><dt>Langue</dt><dd><?= htmlspecialchars((string) $utilisateur['langue_code'], ENT_QUOTES, 'UTF-8') ?></dd></div>
        <div class="bh-detail-item"><dt>Notifications</dt><dd><?= (int) $utilisateur['notifications'] === 1 ? 'Oui' : 'Non' ?></dd></div>
        <div class="bh-detail-item"><dt>Actif</dt><dd><?= (int) $utilisateur['actif'] === 1 ? 'Oui' : 'Non' ?></dd></div>
        <div class="bh-detail-item"><dt>Date de création</dt><dd><?= htmlspecialchars((string) $utilisateur['date_creation'], ENT_QUOTES, 'UTF-8') ?></dd></div>
    </dl>
    
    <div class="d-flex gap-2">
        <a href="/utilisateurs/<?= (int) $utilisateur['id'] ?>/modifier" class="btn btn-outline-primary">Modifier</a>
        <a href="/utilisateurs/<?= (int) $utilisateur['id'] ?>/supprimer" class="btn btn-outline-danger">Supprimer</a>
    </div>
</div>
<?php require __DIR__ . "/../../partials/footer.php"; ?>
