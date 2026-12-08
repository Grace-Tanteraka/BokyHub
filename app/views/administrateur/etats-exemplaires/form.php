<?php
$pageTitle = "BokyHub - " . ($mode === "edit" ? "Modifier" : "Créer");
require __DIR__ . "/../../partials/header.php";
?>
<p class="mb-3"><a href="/etats-exemplaires" class="text-decoration-none"><i class="fa-solid fa-arrow-left me-1" aria-hidden="true"></i> Retour à la liste</a></p>
<div class="bh-card bh-crud-form p-4">
    <h1 class="mb-4"><?= $mode === "edit" ? "Modifier" : "Créer" ?></h1>
    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger d-flex align-items-center" role="alert"><i class="fa-solid fa-circle-xmark me-2" aria-hidden="true"></i><span>Veuillez corriger les erreurs ci-dessous.</span></div>
    <?php endif; ?>
    <form method="post" action="<?= htmlspecialchars((string) $actionUrl, ENT_QUOTES, "UTF-8") ?>">
        <input type="hidden" name="submission_token" value="<?= htmlspecialchars(\app\utils\Csrf::submissionToken(), ENT_QUOTES, 'UTF-8') ?>">
        <div class="mb-4">
            <label for="nom" class="form-label">Nom <span class="text-danger">*</span></label>
            <input type="text" id="nom" name="nom" class="form-control <?= isset($errors["nom"]) ? "is-invalid" : "" ?>" value="<?= htmlspecialchars((string) ($formData["nom"] ?? ""), ENT_QUOTES, "UTF-8") ?>" required>
            <?php if (isset($errors["nom"])): ?><div class="invalid-feedback"><i class="fa-solid fa-circle-xmark me-1" aria-hidden="true"></i><?= htmlspecialchars((string) $errors["nom"], ENT_QUOTES, "UTF-8") ?></div><?php endif; ?>
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-bh-primary"><i class="fa-solid fa-circle-check me-1" aria-hidden="true"></i> <?= $mode === "edit" ? "Enregistrer" : "Créer" ?></button>
            <a href="/etats-exemplaires" class="btn btn-outline-secondary">Annuler</a>
        </div>
    </form>
</div>
<?php require __DIR__ . "/../../partials/footer.php"; ?>
