<?php

use app\utils\I18n;

$pageTitle = 'BokyHub - ' . I18n::t('Préférences');
require __DIR__ . '/header.php';
?>
<p class="mb-3"><a href="/profil" class="text-decoration-none">&laquo; <?= I18n::t('Retour à mon profil') ?></a></p>
<section class="bh-card bh-crud-form p-4">
    <h1><?= I18n::t('Préférences de l’utilisateur') ?></h1>
    <p><?= I18n::t('Choisissez la langue de l’interface et votre préférence de notifications.') ?></p>

    <?php if ($erreurs !== []): ?>
        <div class="alert alert-danger" role="alert">
            <p class="fw-semibold mb-2"><?= I18n::t('Veuillez corriger les champs suivants :') ?></p>
            <ul class="mb-0">
                <?php foreach ($erreurs as $erreur): ?>
                    <li><?= htmlspecialchars(I18n::t($erreur), ENT_QUOTES, 'UTF-8') ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post" action="/profil/preferences" data-anti-double-envoi>
        <input type="hidden" name="submission_token" value="<?= htmlspecialchars(\app\utils\Csrf::submissionToken(), ENT_QUOTES, 'UTF-8') ?>">
        <input type="hidden" name="csrf" value="<?= htmlspecialchars(\app\utils\Csrf::token(), ENT_QUOTES, 'UTF-8') ?>">

        <div class="mb-3">
            <label class="form-label" for="langue"><?= I18n::t('Langue de l’interface') ?></label>
            <select class="form-select<?= isset($erreurs['langue']) ? ' is-invalid' : '' ?>" id="langue" name="langue" required>
                <?php foreach ($languesDisponibles as $option): ?>
                    <option value="<?= htmlspecialchars((string) $option['code'], ENT_QUOTES, 'UTF-8') ?>"
                        <?= $langue === (string) $option['code'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars(I18n::t((string) $option['libelle']), ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <?php if (isset($erreurs['langue'])): ?>
                <div class="invalid-feedback"><?= htmlspecialchars(I18n::t($erreurs['langue']), ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>
        </div>

        <div class="mb-3">
            <label class="form-label" for="notifications"><?= I18n::t('Notifications') ?></label>
            <select class="form-select<?= isset($erreurs['notifications']) ? ' is-invalid' : '' ?>" id="notifications" name="notifications" required>
                <option value="1" <?= $notifications === 1 ? 'selected' : '' ?>><?= I18n::t('Activées') ?></option>
                <option value="0" <?= $notifications === 0 ? 'selected' : '' ?>><?= I18n::t('Désactivées') ?></option>
            </select>
            <?php if (isset($erreurs['notifications'])): ?>
                <div class="invalid-feedback"><?= htmlspecialchars(I18n::t($erreurs['notifications']), ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>
            <div class="form-text"><?= I18n::t('Les notifications sont enregistrées comme préférence. Aucun envoi de notification n’est actuellement configuré.') ?></div>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <button type="submit" class="btn btn-bh-primary"><?= I18n::t('Enregistrer les préférences') ?></button>
            <a href="/profil" class="btn btn-outline-secondary"><?= I18n::t('Annuler') ?></a>
        </div>
    </form>
</section>
<?php require __DIR__ . '/footer.php'; ?>
