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
    <form method="post"
          action="<?= htmlspecialchars((string) $actionUrl, ENT_QUOTES, 'UTF-8') ?>"
          data-network-resilient
          data-network-offline-message="<?= htmlspecialchars(I18n::t('Vous êtes hors ligne. Votre formulaire est conservé. Reconnectez-vous pour réessayer.'), ENT_QUOTES, 'UTF-8') ?>"
          data-network-failure-message="<?= htmlspecialchars(I18n::t('L’envoi a échoué à cause du réseau. Vos données sont conservées; vous pouvez réessayer.'), ENT_QUOTES, 'UTF-8') ?>"
          data-network-online-message="<?= htmlspecialchars(I18n::t('Connexion rétablie. Vos données sont conservées; vous pouvez réessayer.'), ENT_QUOTES, 'UTF-8') ?>"
          data-network-duplicate-message="<?= htmlspecialchars(I18n::t('Ce formulaire a déjà été envoyé ou a expiré. Rechargez la page pour vérifier le résultat avant de recommencer.'), ENT_QUOTES, 'UTF-8') ?>"
          data-network-server-error-message="<?= htmlspecialchars(I18n::t('Le serveur a répondu avec une erreur. Rechargez la page pour vérifier le résultat avant de recommencer.'), ENT_QUOTES, 'UTF-8') ?>"
          data-network-validation-message="<?= htmlspecialchars(I18n::t('Veuillez corriger les champs indiqués avant de réessayer.'), ENT_QUOTES, 'UTF-8') ?>"
          data-network-loading-message="<?= htmlspecialchars(I18n::t('Traitement...'), ENT_QUOTES, 'UTF-8') ?>">
        <input type="hidden" name="submission_token" value="<?= htmlspecialchars(\app\utils\Csrf::submissionToken(), ENT_QUOTES, 'UTF-8') ?>">
        <p class="alert alert-warning" role="status" aria-live="polite" data-network-message hidden></p>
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
            <button type="button" class="btn btn-outline-primary" data-network-retry hidden disabled><?= I18n::t('Réessayer') ?></button>
            <a href="/emprunts"><?= I18n::t('Annuler') ?></a>
        </div>
    </form>
</div>
<?php require __DIR__ . '/../../partials/footer.php'; ?>
