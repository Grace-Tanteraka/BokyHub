<?php use app\utils\I18n; ?>
<?php
$pageTitle = 'BokyHub - ' . I18n::t('Mon profil');
require __DIR__ . '/header.php';
?>
<section class="bh-card bh-profile-card">
    <p class="bh-dashboard-surtitle"><?= I18n::t('Mon compte') ?></p>
    <h1><?= I18n::t('Mon profil') ?></h1>
    <p class="text-muted"><?= I18n::t('Consultez les informations associées à votre compte.') ?></p>

    <dl class="bh-profile-infos">
        <div>
            <dt><?= I18n::t('Nom') ?></dt>
            <dd><?= htmlspecialchars((string) $utilisateur['nom'], ENT_QUOTES, 'UTF-8') ?></dd>
        </div>
        <div>
            <dt><?= I18n::t('Adresse e-mail') ?></dt>
            <dd><?= htmlspecialchars((string) $utilisateur['email'], ENT_QUOTES, 'UTF-8') ?></dd>
        </div>
        <div>
            <dt><?= I18n::t('Vérification') ?></dt>
            <dd><?= I18n::t(!empty($utilisateur['email_verified_at']) ? 'Adresse vérifiée' : 'Adresse non vérifiée') ?></dd>
        </div>
        <div>
            <dt><?= I18n::t('Langue de l’interface') ?></dt>
            <dd><?= htmlspecialchars(I18n::t((string) $utilisateur['langue_code'] === 'en' ? 'English' : 'Français'), ENT_QUOTES, 'UTF-8') ?></dd>
        </div>
        <div>
            <dt><?= I18n::t('Notifications') ?></dt>
            <dd><?= I18n::t((int) $utilisateur['notifications'] === 1 ? 'Activées' : 'Désactivées') ?></dd>
        </div>
    </dl>
    <?php if (!empty($utilisateur['pending_email'])): ?>
        <div class="alert alert-info" role="status">
            <?= I18n::t('Nouvelle adresse en attente de confirmation :') ?>
            <strong><?= htmlspecialchars((string) $utilisateur['pending_email'], ENT_QUOTES, 'UTF-8') ?></strong>.
            <?= I18n::t('L’adresse actuelle reste utilisée jusque-là.') ?>
            <a href="/email/verifier"><?= I18n::t('Renvoyer le lien') ?></a>
        </div>
    <?php endif; ?>

    <a href="/profil/modifier" class="btn btn-bh-primary">
        <i class="fa-solid fa-pen me-1" aria-hidden="true"></i><?= I18n::t('Modifier mes informations') ?>
    </a>
    <a href="/profil/mot-de-passe" class="btn btn-outline-secondary">
        <i class="fa-solid fa-key me-1" aria-hidden="true"></i><?= I18n::t('Changer mon mot de passe') ?>
    </a>
    <a href="/profil/preferences" class="btn btn-outline-secondary">
        <i class="fa-solid fa-sliders me-1" aria-hidden="true"></i><?= I18n::t('Préférences') ?>
    </a>
</section>
<?php require __DIR__ . '/footer.php'; ?>
