<?php
$pageTitle = "BokyHub - Emprunts";
$selectedExemplaires = array_map('intval', $formData['id_exemplaires'] ?? []);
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
        <input type="hidden" name="submission_token" value="<?= htmlspecialchars(\app\utils\Csrf::submissionToken(), ENT_QUOTES, 'UTF-8') ?>">
        <div>
            <label for="id_exemplaires">Livres / exemplaires :</label>
            <select id="id_exemplaires" name="id_exemplaires[]" multiple size="8" required>
                <?php foreach ($exemplaires as $ex): ?>
                    <option value="<?= (int) $ex['id'] ?>" <?= in_array((int) $ex['id'], $selectedExemplaires, true) ? 'selected' : '' ?>>
                        <?= htmlspecialchars((string) $ex['code'] . ' (' . $ex['livre_titre'] . ', ' . number_format((float) $ex['livre_prix'], 2, ',', ' ') . ' MGA)', ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <small>Vous pouvez sélectionner plusieurs exemplaires avec Ctrl (Windows/Linux) ou Cmd (Mac).</small>
        </div>
        <p>Le prix courant de chaque livre est enregistré dans son détail au moment de la création. La date de retour réelle s'applique à tout l'emprunt.</p>
        <?php if (!empty($lecteur)): ?>
            <p>Demande pour <?= htmlspecialchars((string) $lecteur['nom'], ENT_QUOTES, 'UTF-8') ?>. Elle sera enregistrée en brouillon et devra être validée par le personnel.</p>
        <?php else: ?>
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
        <?php endif; ?>
        <div>
            <label for="date_emprunt">Date d'emprunt :</label>
            <input type="date" id="date_emprunt" name="date_emprunt" value="<?= htmlspecialchars((string) ($formData['date_emprunt'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" required>
        </div>
        <div>
            <label for="date_retour_prevue">Date de retour prévue :</label>
            <input type="date" id="date_retour_prevue" name="date_retour_prevue" value="<?= htmlspecialchars((string) ($formData['date_retour_prevue'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" required>
        </div>
        <p>La demande reste en brouillon jusqu'à sa validation par un bibliothécaire ou un administrateur.</p>
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-bh-primary"><?= $mode === 'edit' ? 'Enregistrer' : 'Créer' ?></button>
            <a href="/emprunts">Annuler</a>
        </div>
    </form>
</div>
<?php require __DIR__ . "/../../partials/footer.php"; ?>
