<?php
$pageTitle = "BokyHub - Exemplaires";
require __DIR__ . "/../../partials/header.php";
?>
<p><a href="/exemplaires">&laquo; Retour à la liste</a></p>
<div class="bh-card bh-crud-form p-4">
    <h1><?= $mode === 'edit' ? 'Modifier un exemplaire' : 'Créer un exemplaire' ?></h1>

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
            <label for="id_livre">Livre :</label>
            <select id="id_livre" name="id_livre" required>
                <option value="">-- Sélectionner --</option>
                <?php foreach ($livres as $livre): ?>
                    <option value="<?= (int) $livre['id'] ?>" <?= (string) ($formData['id_livre'] ?? '') === (string) $livre['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars((string) $livre['titre'] . ' — ' . number_format((float) $livre['prix'], 2, ',', ' ') . ' MGA', ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label for="code">Code :</label>
            <input type="text" id="code" name="code" value="<?= htmlspecialchars((string) ($formData['code'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" required>
        </div>
        <div>
            <label for="id_etat">État :</label>
            <select id="id_etat" name="id_etat" required>
                <option value="">-- Sélectionner --</option>
                <?php foreach ($etats as $etat): ?>
                    <option value="<?= (int) $etat['id'] ?>" <?= (string) ($formData['id_etat'] ?? '') === (string) $etat['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars((string) $etat['nom'], ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-bh-primary"><?= $mode === 'edit' ? 'Enregistrer' : 'Créer' ?></button>
            <a href="/exemplaires">Annuler</a>
        </div>
    </form>
</div>
<?php require __DIR__ . "/../../partials/footer.php"; ?>
