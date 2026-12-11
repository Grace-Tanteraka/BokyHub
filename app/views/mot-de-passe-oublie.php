<?php include __DIR__ . '/partials/header.php'; ?>

    <section class="auth">
        <nav class="fil-ariane" aria-label="Fil d'Ariane">
            <a href="/">Accueil</a> › <a href="/connexion">Connexion</a> › <span>Mot de passe oublié</span>
        </nav>

        <h1>Retrouver votre compte.</h1>
        <p class="chapeau">Saisissez l'adresse e-mail associée à votre compte. Si elle existe, un lien de réinitialisation vous sera envoyé.</p>

        <form method="post" action="/mot-de-passe-oublie" novalidate data-anti-double-envoi>
            <input type="hidden" name="submission_token" value="<?= htmlspecialchars(\app\utils\Csrf::submissionToken(), ENT_QUOTES, 'UTF-8') ?>">
            <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf, ENT_QUOTES, 'UTF-8') ?>">

            <div class="champ <?= isset($erreurs['email']) ? 'champ-erreur' : '' ?>">
                <label for="email">Adresse e-mail</label>
                <input type="email" id="email" name="email" required maxlength="255"
                       autocomplete="email" value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>"
                       <?= isset($erreurs['email']) ? 'aria-invalid="true" aria-describedby="erreur-email"' : '' ?>>
                <?php if (isset($erreurs['email'])): ?>
                    <p class="message-erreur" id="erreur-email"><span aria-hidden="true">!</span> <?= htmlspecialchars($erreurs['email'], ENT_QUOTES, 'UTF-8') ?></p>
                <?php endif; ?>
            </div>

            <div class="actions">
                <button type="submit" class="bouton">Envoyer le lien</button>
                <a href="/connexion" class="lien-simple">Retour à la connexion</a>
            </div>
        </form>
    </section>

<?php include __DIR__ . '/partials/footer.php'; ?>
