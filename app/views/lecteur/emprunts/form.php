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
        <input type="hidden" name="submission_token" value="<?= htmlspecialchars(\app\utils\Csrf::submissionToken(), ENT_QUOTES, 'UTF-8') ?>">
        <?php require __DIR__ . '/../../partials/emprunt-exemplaires-picker.php'; ?>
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
