<?php use app\utils\I18n; ?>
<?php
$pageTitle = 'BokyHub - ' . I18n::t('Demande d’emprunt');
$selectedExemplaires = array_map('intval', $formData['id_exemplaires'] ?? []);
require __DIR__ . '/../../partials/header.php';
?>
<p class="mb-3"><a href="/emprunts" class="text-decoration-none">&laquo; <?= I18n::t('Retour à mes emprunts') ?></a></p>
<div class="bh-card bh-crud-form p-4">
    <h1><?= I18n::t('Demander un emprunt') ?></h1>

    <?php if (!empty($errors)): ?>
        <ul class="alert alert-danger">
            <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars(I18n::t((string) $error), ENT_QUOTES, 'UTF-8') ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <p><?= I18n::t('La demande sera transmise au bibliothécaire ou à l’administrateur pour validation.') ?></p>
    <form method="post" action="<?= htmlspecialchars((string) $actionUrl, ENT_QUOTES, 'UTF-8') ?>">
        <input type="hidden" name="submission_token" value="<?= htmlspecialchars(\app\utils\Csrf::submissionToken(), ENT_QUOTES, 'UTF-8') ?>">
        <?php require __DIR__ . '/../../partials/emprunt-exemplaires-picker.php'; ?>
        <div>
            <label for="date_emprunt"><?= I18n::t('Date de la demande :') ?></label>
            <input type="date" id="date_emprunt" name="date_emprunt" value="<?= htmlspecialchars((string) ($formData['date_emprunt'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" required>
        </div>
        <div>
            <label for="date_retour_prevue"><?= I18n::t('Date de retour souhaitée :') ?></label>
            <input type="date" id="date_retour_prevue" name="date_retour_prevue" value="<?= htmlspecialchars((string) ($formData['date_retour_prevue'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" required>
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-bh-primary"><?= I18n::t('Envoyer la demande') ?></button>
            <a href="/emprunts"><?= I18n::t('Annuler') ?></a>
        </div>
    </form>
</div>
<?php require __DIR__ . '/../../partials/footer.php'; ?>
