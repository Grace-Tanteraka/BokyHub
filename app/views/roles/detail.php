<?php
$pageTitle = "BokyHub - Détail";
require __DIR__ . "/../partials/header.php";
?>
<p class="mb-3"><a href="/roles" class="text-decoration-none"><i class="fa-solid fa-arrow-left me-1" aria-hidden="true"></i> Retour à la liste</a></p>
<div class="bh-card p-4">
    <h1 class="mb-3"><?= htmlspecialchars((string) $role["nom"], ENT_QUOTES, "UTF-8") ?></h1>
    <dl class="row mb-4">
        <dt class="col-sm-3 text-muted">ID</dt><dd class="col-sm-9"><span class="bh-code">#<?= (int) $role["id"] ?></span></dd>
        <dt class="col-sm-3 text-muted">Nom</dt><dd class="col-sm-9"><?= htmlspecialchars((string) $role["nom"], ENT_QUOTES, "UTF-8") ?></dd>
    </dl>
    <div class="d-flex gap-2">
        <a href="/roles/<?= (int) $role["id"] ?>/modifier" class="btn btn-outline-primary"><i class="fa-solid fa-pen-to-square me-1" aria-hidden="true"></i> Modifier</a>
        <a href="/roles/<?= (int) $role["id"] ?>/supprimer" class="btn btn-outline-danger"><i class="fa-solid fa-trash me-1" aria-hidden="true"></i> Supprimer</a>
    </div>
</div>
<?php require __DIR__ . "/../partials/footer.php"; ?>
