<?php
$pageTitle = 'BokyHub - Demande d’emprunt';
$selectedExemplaires = array_map('intval', $formData['id_exemplaires'] ?? []);
require __DIR__ . '/../../partials/header.php';
?>
<p class="mb-3"><a href="/emprunts" class="text-decoration-none">&laquo; Retour à mes emprunts</a></p>
<div class="bh-card bh-crud-form p-4">
    <h1>Demander un emprunt</h1>

    <?php if (!empty($errors)): ?>
        <ul class="alert alert-danger">
            <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars((string) $error, ENT_QUOTES, 'UTF-8') ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <p>La demande sera transmise au bibliothécaire ou à l’administrateur pour validation.</p>
    <form method="post" action="<?= htmlspecialchars((string) $actionUrl, ENT_QUOTES, 'UTF-8') ?>">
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
        <div>
            <label for="date_emprunt">Date de la demande :</label>
            <input type="date" id="date_emprunt" name="date_emprunt" value="<?= htmlspecialchars((string) ($formData['date_emprunt'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" required>
        </div>
        <div>
            <label for="date_retour_prevue">Date de retour souhaitée :</label>
            <input type="date" id="date_retour_prevue" name="date_retour_prevue" value="<?= htmlspecialchars((string) ($formData['date_retour_prevue'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" required>
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-bh-primary">Envoyer la demande</button>
            <a href="/emprunts">Annuler</a>
        </div>
    </form>
</div>
<?php require __DIR__ . '/../../partials/footer.php'; ?>
