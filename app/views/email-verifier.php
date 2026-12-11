<?php
$pageTitle = 'BokyHub - Vérifier mon adresse e-mail';
require __DIR__ . '/partials/header.php';
?>
<section class="auth">
    <h1>Vérifier votre adresse e-mail</h1>
    <?php if ($valide): ?>
        <p>Confirmez l’adresse en cliquant ci-dessous. Le lien expire après 30 minutes et ne peut être utilisé qu’une seule fois.</p>
        <form method="post" action="/email/verifier" data-anti-double-envoi>
            <input type="hidden" name="submission_token" value="<?= htmlspecialchars(\app\utils\Csrf::submissionToken(), ENT_QUOTES, 'UTF-8') ?>">
            <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf, ENT_QUOTES, 'UTF-8') ?>">
            <input type="hidden" name="token" value="<?= htmlspecialchars($token, ENT_QUOTES, 'UTF-8') ?>">
            <button type="submit" class="bouton">Confirmer mon adresse</button>
        </form>
    <?php else: ?>
        <p>Un lien de vérification est nécessaire avant de pouvoir vous connecter. Les comptes existants peuvent demander un nouveau lien ci-dessous.</p>
    <?php endif; ?>

    <h2 class="h5 mt-4">Renvoyer le lien</h2>
    <form method="post" action="/email/renvoyer" data-anti-double-envoi>
        <input type="hidden" name="submission_token" value="<?= htmlspecialchars(\app\utils\Csrf::submissionToken(), ENT_QUOTES, 'UTF-8') ?>">
        <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf, ENT_QUOTES, 'UTF-8') ?>">
        <div class="champ">
            <label for="email">Adresse e-mail</label>
            <input type="email" id="email" name="email" required maxlength="255" autocomplete="email"
                   value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>">
        </div>
        <button type="submit" class="bouton">Renvoyer le lien</button>
    </form>
    <p class="lien-bas"><a href="/connexion">Retour à la connexion</a></p>
</section>
<?php require __DIR__ . '/partials/footer.php'; ?>
