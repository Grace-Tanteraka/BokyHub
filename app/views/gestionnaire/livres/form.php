<?php
$pageTitle = 'BokyHub - ' . ($mode === 'edit' ? 'Modifier un livre' : 'Ajouter un livre');
require __DIR__ . '/../../partials/header.php';
$urlRetour = $urlRetour ?? '/livres';
?>
<p class="mb-3">
    <a href="<?= htmlspecialchars($urlRetour, ENT_QUOTES, 'UTF-8') ?>" class="text-decoration-none">
        <i class="fa-solid fa-arrow-left me-1" aria-hidden="true"></i> Retour à la liste
    </a>
</p>

<div class="bh-card bh-crud-form p-4">
    <h1 class="mb-4"><?= $mode === 'edit' ? 'Modifier un livre' : 'Ajouter un livre' ?></h1>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger d-flex align-items-center" role="alert">
            <i class="fa-solid fa-circle-xmark me-2" aria-hidden="true"></i>
            <span>Veuillez corriger les erreurs ci-dessous.</span>
        </div>
    <?php endif; ?>

    <form method="post" action="<?= htmlspecialchars((string) $actionUrl, ENT_QUOTES, 'UTF-8') ?>">
        <input type="hidden" name="submission_token" value="<?= htmlspecialchars(\app\utils\Csrf::submissionToken(), ENT_QUOTES, 'UTF-8') ?>">
        <div class="mb-3">
            <label for="titre" class="form-label">Titre <span class="text-danger">*</span></label>
            <input type="text" id="titre" name="titre" class="form-control <?= isset($errors['titre']) ? 'is-invalid' : '' ?>" value="<?= htmlspecialchars((string) ($formData['titre'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" required>
            <?php if (isset($errors['titre'])): ?>
                <div class="invalid-feedback"><i class="fa-solid fa-circle-xmark me-1" aria-hidden="true"></i><?= htmlspecialchars((string) $errors['titre'], ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>
        </div>

        <div class="mb-3">
            <label for="auteur" class="form-label">Auteur <span class="text-danger">*</span></label>
            <input type="text" id="auteur" name="auteur" class="form-control <?= isset($errors['auteur']) ? 'is-invalid' : '' ?>" value="<?= htmlspecialchars((string) ($formData['auteur'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" required>
            <?php if (isset($errors['auteur'])): ?>
                <div class="invalid-feedback"><i class="fa-solid fa-circle-xmark me-1" aria-hidden="true"></i><?= htmlspecialchars((string) $errors['auteur'], ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>
        </div>

        <div class="mb-3">
            <label for="annee" class="form-label">Année</label>
            <input type="number" id="annee" name="annee" class="form-control <?= isset($errors['annee']) ? 'is-invalid' : '' ?>" value="<?= htmlspecialchars((string) ($formData['annee'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
            <?php if (isset($errors['annee'])): ?>
                <div class="invalid-feedback"><i class="fa-solid fa-circle-xmark me-1" aria-hidden="true"></i><?= htmlspecialchars((string) $errors['annee'], ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>
        </div>

        <div class="mb-3">
            <label for="prix" class="form-label">Prix (MGA) <span class="text-danger">*</span></label>
            <input type="number" id="prix" name="prix" min="0" max="99999999.99" step="0.01" class="form-control <?= isset($errors['prix']) ? 'is-invalid' : '' ?>" value="<?= htmlspecialchars((string) ($formData['prix'] ?? '0.00'), ENT_QUOTES, 'UTF-8') ?>" required>
            <?php if (isset($errors['prix'])): ?>
                <div class="invalid-feedback"><i class="fa-solid fa-circle-xmark me-1" aria-hidden="true"></i><?= htmlspecialchars((string) $errors['prix'], ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>
        </div>

        <div class="mb-3">
            <label for="seuil_stock" class="form-label">Seuil d’alerte de stock disponible <span class="text-danger">*</span></label>
            <input type="number" id="seuil_stock" name="seuil_stock" min="1" step="1" class="form-control <?= isset($errors['seuil_stock']) ? 'is-invalid' : '' ?>" value="<?= htmlspecialchars((string) ($formData['seuil_stock'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" required>
            <div class="form-text">L’alerte apparaît lorsque le nombre d’exemplaires disponibles est inférieur ou égal à ce seuil.</div>
            <?php if (isset($errors['seuil_stock'])): ?>
                <div class="invalid-feedback"><i class="fa-solid fa-circle-xmark me-1" aria-hidden="true"></i><?= htmlspecialchars((string) $errors['seuil_stock'], ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>
        </div>

        <div class="mb-4">
            <label for="id_categorie" class="form-label">Catégorie <span class="text-danger">*</span></label>
            <select id="id_categorie" name="id_categorie" class="form-select <?= isset($errors['id_categorie']) ? 'is-invalid' : '' ?>" required>
                <option value="">-- Sélectionner --</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= (int) $cat['id'] ?>" <?= (string) ($formData['id_categorie'] ?? '') === (string) $cat['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars((string) $cat['nom'], ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <?php if (isset($errors['id_categorie'])): ?>
                <div class="invalid-feedback"><i class="fa-solid fa-circle-xmark me-1" aria-hidden="true"></i><?= htmlspecialchars((string) $errors['id_categorie'], ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-bh-primary">
                <i class="fa-solid fa-circle-check me-1" aria-hidden="true"></i> <?= $mode === 'edit' ? 'Enregistrer' : 'Créer' ?>
            </button>
            <a href="/livres" class="btn btn-outline-secondary">Annuler</a>
        </div>
    </form>
</div>
<?php require __DIR__ . '/../../partials/footer.php'; ?>
