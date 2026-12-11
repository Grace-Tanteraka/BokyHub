<?php use app\utils\I18n; ?>
<?php
$pageTitle = 'BokyHub - ' . I18n::t('Modifier mon profil');
require __DIR__ . '/header.php';
?>
<p class="mb-3"><a href="/profil" class="text-decoration-none">&laquo; <?= I18n::t('Retour à mon profil') ?></a></p>
<section class="bh-card bh-crud-form p-4">
    <h1><?= I18n::t('Modifier mes informations') ?></h1>
    <p><?= I18n::t('Modifiez votre nom et votre adresse e-mail. Une nouvelle adresse ne remplacera l’ancienne qu’après confirmation. Le mot de passe n’est pas modifié ici.') ?></p>

    <?php if ($erreurs !== []): ?>
        <div class="alert alert-danger" role="alert">
            <p class="fw-semibold mb-2"><?= I18n::t('Veuillez corriger les champs suivants :') ?></p>
            <ul class="mb-0">
                <?php foreach ($erreurs as $erreur): ?>
                    <li><?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post" action="/profil/modifier" data-anti-double-envoi>
        <input type="hidden" name="submission_token" value="<?= htmlspecialchars(\app\utils\Csrf::submissionToken(), ENT_QUOTES, 'UTF-8') ?>">
        <input type="hidden" name="csrf" value="<?= htmlspecialchars(\app\utils\Csrf::token(), ENT_QUOTES, 'UTF-8') ?>">

        <div>
            <label class="form-label" for="nom"><?= I18n::t('Nom') ?></label>
            <input class="form-control<?= isset($erreurs['nom']) ? ' is-invalid' : '' ?>"
                   type="text" id="nom" name="nom" required minlength="2" maxlength="255"
                   autocomplete="name" value="<?= htmlspecialchars($formData['nom'], ENT_QUOTES, 'UTF-8') ?>"
                   <?= isset($erreurs['nom']) ? 'aria-invalid="true" aria-describedby="erreur-nom"' : '' ?>>
            <?php if (isset($erreurs['nom'])): ?>
                <div class="invalid-feedback" id="erreur-nom"><?= htmlspecialchars($erreurs['nom'], ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>
        </div>

        <div>
            <label class="form-label" for="email"><?= I18n::t('Adresse e-mail') ?></label>
            <input class="form-control<?= isset($erreurs['email']) ? ' is-invalid' : '' ?>"
                   type="email" id="email" name="email" required maxlength="255"
                   autocomplete="email" value="<?= htmlspecialchars($formData['email'], ENT_QUOTES, 'UTF-8') ?>"
                   <?= isset($erreurs['email']) ? 'aria-invalid="true" aria-describedby="erreur-email"' : '' ?>>
            <?php if (isset($erreurs['email'])): ?>
                <div class="invalid-feedback" id="erreur-email"><?= htmlspecialchars($erreurs['email'], ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>
        </div>

        <div class="d-flex flex-wrap">
            <button type="submit" class="btn btn-bh-primary"><?= I18n::t('Enregistrer') ?></button>
            <a href="/profil" class="btn btn-outline-secondary"><?= I18n::t('Annuler') ?></a>
        </div>
    </form>
</section>
<?php require __DIR__ . '/footer.php'; ?>
