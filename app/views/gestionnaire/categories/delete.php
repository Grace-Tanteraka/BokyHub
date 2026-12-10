<?php
$pageTitle = "BokyHub - Confirmer la suppression";
require __DIR__ . "/../../partials/header.php";
?>
<p class="mb-3"><a href="/categories" class="text-decoration-none"><i class="fa-solid fa-arrow-left me-1" aria-hidden="true"></i> Retour à la liste</a></p>
<div class="bh-card p-4 border-danger">
    <h1 class="mb-3 text-danger"><i class="fa-solid fa-triangle-exclamation me-2" aria-hidden="true"></i>Confirmer la suppression</h1>
    <p>Voulez-vous vraiment supprimer : <strong><?= htmlspecialchars((string) $categorie["nom"], ENT_QUOTES, "UTF-8") ?></strong> ?</p>
    <form method="post" action="/categories/<?= (int) $categorie["id"] ?>/supprimer" class="d-flex gap-2 mt-4">
        <input type="hidden" name="submission_token" value="<?= htmlspecialchars(\app\utils\Csrf::submissionToken(), ENT_QUOTES, 'UTF-8') ?>">
        <button type="submit" class="btn btn-danger"><i class="fa-solid fa-trash me-1" aria-hidden="true"></i> Oui, supprimer</button>
        <a href="/categories/<?= (int) $categorie["id"] ?>" class="btn btn-outline-secondary">Non, annuler</a>
    </form>
</div>
<?php require __DIR__ . "/../../partials/footer.php"; ?>
