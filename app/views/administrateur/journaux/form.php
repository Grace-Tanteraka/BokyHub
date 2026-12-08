<?php
$pageTitle = "BokyHub - Journaux";
require __DIR__ . "/../../partials/header.php";
?>
<p><a href="/journaux">&laquo; Retour à la liste</a></p>
<div class="bh-card bh-crud-form p-4">
    <h1><?= $mode === 'edit' ? 'Modifier une entrée' : 'Créer une entrée' ?></h1>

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
            <label for="id_utilisateur">Utilisateur (optionnel) :</label>
            <select id="id_utilisateur" name="id_utilisateur">
                <option value="">-- Aucun --</option>
                <?php foreach ($utilisateurs as $u): ?>
                    <option value="<?= (int) $u['id'] ?>" <?= (string) ($formData['id_utilisateur'] ?? '') === (string) $u['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars((string) $u['nom'], ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label for="action">Action :</label>
            <input type="text" id="action" name="action" value="<?= htmlspecialchars((string) ($formData['action'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" required>
        </div>
        <div>
            <label for="cible">Cible :</label>
            <input type="text" id="cible" name="cible" value="<?= htmlspecialchars((string) ($formData['cible'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" required>
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-bh-primary"><?= $mode === 'edit' ? 'Enregistrer' : 'Créer' ?></button>
            <a href="/journaux">Annuler</a>
        </div>
    </form>
</div>
<?php require __DIR__ . "/../../partials/footer.php"; ?>
