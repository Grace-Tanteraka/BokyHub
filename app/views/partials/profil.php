<?php
$pageTitle = 'BokyHub - Mon profil';
require __DIR__ . '/header.php';
?>
<section class="bh-card bh-profile-card">
    <p class="bh-dashboard-surtitle">Mon compte</p>
    <h1>Mon profil</h1>
    <p class="text-muted">Consultez les informations associées à votre compte.</p>

    <dl class="bh-profile-infos">
        <div>
            <dt>Nom</dt>
            <dd><?= htmlspecialchars((string) $utilisateur['nom'], ENT_QUOTES, 'UTF-8') ?></dd>
        </div>
        <div>
            <dt>Adresse e-mail</dt>
            <dd><?= htmlspecialchars((string) $utilisateur['email'], ENT_QUOTES, 'UTF-8') ?></dd>
        </div>
        <div>
            <dt>Vérification</dt>
            <dd><?= !empty($utilisateur['email_verified_at']) ? 'Adresse vérifiée' : 'Adresse non vérifiée' ?></dd>
        </div>
    </dl>
    <?php if (!empty($utilisateur['pending_email'])): ?>
        <div class="alert alert-info" role="status">
            Nouvelle adresse en attente de confirmation :
            <strong><?= htmlspecialchars((string) $utilisateur['pending_email'], ENT_QUOTES, 'UTF-8') ?></strong>.
            L’adresse actuelle reste utilisée jusque-là.
            <a href="/email/verifier">Renvoyer le lien</a>
        </div>
    <?php endif; ?>

    <a href="/profil/modifier" class="btn btn-bh-primary">
        <i class="fa-solid fa-pen me-1" aria-hidden="true"></i>Modifier mes informations
    </a>
    <a href="/profil/mot-de-passe" class="btn btn-outline-secondary">
        <i class="fa-solid fa-key me-1" aria-hidden="true"></i>Changer mon mot de passe
    </a>
</section>
<?php require __DIR__ . '/footer.php'; ?>
