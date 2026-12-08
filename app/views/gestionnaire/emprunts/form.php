<?php
$pageTitle = "BokyHub - Emprunts";
require __DIR__ . "/../../partials/header.php";
?>
<p><a href="/emprunts">&laquo; Retour à la liste</a></p>
<div class="bh-card bh-crud-form p-4">
    <h1><?= $mode === 'edit' ? 'Modifier un emprunt' : 'Créer un emprunt' ?></h1>

    <?php if (!empty($errors)): ?>
        <ul class="alert alert-danger">
            <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars((string) $error, ENT_QUOTES, 'UTF-8') ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="post" action="<?= htmlspecialchars((string) $actionUrl, ENT_QUOTES, 'UTF-8') ?>">
        <div>
            <label for="id_exemplaire">Exemplaire :</label>
            <select id="id_exemplaire" name="id_exemplaire" required>
                <option value="">-- Sélectionner --</option>
                <?php foreach ($exemplaires as $ex): ?>
                    <option value="<?= (int) $ex['id'] ?>" <?= (string) ($formData['id_exemplaire'] ?? '') === (string) $ex['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars((string) $ex['code'] . ' (' . $ex['livre_titre'] . ', ' . number_format((float) $ex['livre_prix'], 2, ',', ' ') . ' MGA)', ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <p>Le prix unitaire est enregistré depuis le prix courant du livre lors de la création ou modification de l'emprunt.</p>
        <div>
            <label for="id_utilisateur">Utilisateur :</label>
            <select id="id_utilisateur" name="id_utilisateur" required>
                <option value="">-- Sélectionner --</option>
                <?php foreach ($utilisateurs as $u): ?>
                    <option value="<?= (int) $u['id'] ?>" <?= (string) ($formData['id_utilisateur'] ?? '') === (string) $u['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars((string) $u['nom'], ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label for="date_emprunt">Date d'emprunt :</label>
            <input type="date" id="date_emprunt" name="date_emprunt" value="<?= htmlspecialchars((string) ($formData['date_emprunt'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" required>
        </div>
        <div>
            <label for="date_retour_prevue">Date de retour prévue :</label>
            <input type="date" id="date_retour_prevue" name="date_retour_prevue" value="<?= htmlspecialchars((string) ($formData['date_retour_prevue'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" required>
        </div>
        <div>
            <label for="date_retour_reelle">Date de retour réelle :</label>
            <input type="date" id="date_retour_reelle" name="date_retour_reelle" value="<?= htmlspecialchars((string) ($formData['date_retour_reelle'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-bh-primary"><?= $mode === 'edit' ? 'Enregistrer' : 'Créer' ?></button>
            <a href="/emprunts">Annuler</a>
        </div>
    </form>
</div>
<?php require __DIR__ . "/../../partials/footer.php"; ?>
