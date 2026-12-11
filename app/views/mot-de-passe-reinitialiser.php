<?php include __DIR__ . '/partials/header.php'; ?>

    <section class="auth">
        <nav class="fil-ariane" aria-label="Fil d'Ariane">
            <a href="/">Accueil</a> › <a href="/connexion">Connexion</a> › <span>Réinitialiser le mot de passe</span>
        </nav>

        <h1>Choisir un nouveau mot de passe.</h1>

        <?php if (!$valide): ?>
            <p class="message-erreur" role="alert"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p>
            <p class="lien-bas"><a href="/mot-de-passe-oublie">Demander un nouveau lien</a></p>
        <?php else: ?>
            <p class="chapeau">Choisissez un mot de passe d'au moins 8 caractères.</p>

            <form method="post" action="/mot-de-passe/reinitialiser" novalidate data-anti-double-envoi>
                <input type="hidden" name="submission_token" value="<?= htmlspecialchars(\app\utils\Csrf::submissionToken(), ENT_QUOTES, 'UTF-8') ?>">
                <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf, ENT_QUOTES, 'UTF-8') ?>">
                <input type="hidden" name="token" value="<?= htmlspecialchars($token, ENT_QUOTES, 'UTF-8') ?>">

                <div class="champ <?= isset($erreurs['mot_de_passe']) ? 'champ-erreur' : '' ?>">
                    <label for="mot_de_passe">Nouveau mot de passe</label>
                    <input type="password" id="mot_de_passe" name="mot_de_passe" required minlength="8" maxlength="72"
                           autocomplete="new-password"
                           <?= isset($erreurs['mot_de_passe']) ? 'aria-invalid="true" aria-describedby="erreur-mot-de-passe"' : '' ?>>
                    <?php if (isset($erreurs['mot_de_passe'])): ?>
                        <p class="message-erreur" id="erreur-mot-de-passe"><span aria-hidden="true">!</span> <?= htmlspecialchars($erreurs['mot_de_passe'], ENT_QUOTES, 'UTF-8') ?></p>
                    <?php endif; ?>
                </div>

                <div class="champ <?= isset($erreurs['confirmation']) ? 'champ-erreur' : '' ?>">
                    <label for="confirmation">Confirmer le mot de passe</label>
                    <input type="password" id="confirmation" name="confirmation" required autocomplete="new-password"
                           <?= isset($erreurs['confirmation']) ? 'aria-invalid="true" aria-describedby="erreur-confirmation"' : '' ?>>
                    <?php if (isset($erreurs['confirmation'])): ?>
                        <p class="message-erreur" id="erreur-confirmation"><span aria-hidden="true">!</span> <?= htmlspecialchars($erreurs['confirmation'], ENT_QUOTES, 'UTF-8') ?></p>
                    <?php endif; ?>
                </div>

                <div class="actions">
                    <button type="submit" class="bouton">Modifier le mot de passe</button>
                    <a href="/connexion" class="lien-simple">Annuler</a>
                </div>
            </form>
        <?php endif; ?>
    </section>

<?php include __DIR__ . '/partials/footer.php'; ?>
