<?php include __DIR__ . '/partials/header.php'; ?>

    <section class="auth">
        <nav class="fil-ariane" aria-label="Fil d'Ariane">
            <a href="/">Accueil</a> › <span>Connexion</span>
        </nav>

        <h1>Content de vous revoir.</h1>
        <p class="chapeau">Connectez-vous pour retrouver vos emprunts.</p>

        <form method="post" action="/connexion" novalidate data-anti-double-envoi>
            <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf, ENT_QUOTES) ?>">

            <div class="champ <?= isset($erreurs['email']) ? 'champ-erreur' : '' ?>">
                <label for="email">Adresse e-mail</label>
                <input type="email" id="email" name="email" required maxlength="255"
                       autocomplete="email" value="<?= htmlspecialchars($email, ENT_QUOTES) ?>">
                <?php if (isset($erreurs['email'])): ?>
                    <p class="message-erreur"><span aria-hidden="true">!</span> <?= htmlspecialchars($erreurs['email'], ENT_QUOTES) ?></p>
                <?php endif; ?>
            </div>

            <div class="champ <?= isset($erreurs['mot_de_passe']) ? 'champ-erreur' : '' ?>">
                <label for="mot_de_passe">Mot de passe</label>
                <div class="champ-mdp">
                    <input type="password" id="mot_de_passe" name="mot_de_passe" required maxlength="72"
                           autocomplete="current-password">
                </div>
                <?php if (isset($erreurs['mot_de_passe'])): ?>
                    <p class="message-erreur"><span aria-hidden="true">!</span> <?= htmlspecialchars($erreurs['mot_de_passe'], ENT_QUOTES) ?></p>
                <?php endif; ?>
            </div>

            <div class="actions">
                <button type="submit" class="bouton">Se connecter</button>
                <a href="/" class="lien-simple">Annuler</a>
            </div>

            <p class="lien-bas">Pas encore de compte ? <a href="/inscription">Créer un compte</a></p>
        </form>
    </section>

<?php include __DIR__ . '/partials/footer.php'; ?>