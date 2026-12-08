<?php
$pageTitle = "BokyHub - Langues";
require __DIR__ . "/../../partials/header.php";
?>
<p><a href="/langues">&laquo; Retour à la liste</a></p>
<div class="bh-card bh-crud-form p-4">
    <h1><?= $mode === 'edit' ? 'Modifier une langue' : 'Créer une langue' ?></h1>

    <?php if (!empty($errors)): ?>
        <ul class="alert alert-danger">
            <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars((string) $error, ENT_QUOTES, 'UTF-8') ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="post" action="<?= htmlspecialchars((string) $actionUrl, ENT_QUOTES, 'UTF-8') ?>">
        <input type="hidden" name="submission_token" value="<?= htmlspecialchars(\app\utils\Csrf::submissionToken(), ENT_QUOTES, 'UTF-8') ?>">
        <div>
            <label for="code">Code :</label>
            <input type="text" id="code" name="code" value="<?= htmlspecialchars((string) ($formData['code'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" required>
        </div>
        <div>
            <label for="libelle">Libellé :</label>
            <input type="text" id="libelle" name="libelle" value="<?= htmlspecialchars((string) ($formData['libelle'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-bh-primary"><?= $mode === 'edit' ? 'Enregistrer' : 'Créer' ?></button>
            <a href="/langues">Annuler</a>
        </div>
    </form>
</div>
<?php require __DIR__ . "/../../partials/footer.php"; ?>
