<?php include __DIR__ . '/partials/header.php'; ?>

    <section class="auth">
        <nav class="fil-ariane" aria-label="Fil d'Ariane">
            <a href="/">Accueil</a> › <span>Inscription</span>
        </nav>

        <h1>Créer votre compte.</h1>
        <p class="chapeau">Quatre champs, une minute.</p>

        <form method="post" action="/inscription" novalidate data-anti-double-envoi>
            <input type="hidden" name="submission_token" value="<?= htmlspecialchars(\app\utils\Csrf::submissionToken(), ENT_QUOTES, 'UTF-8') ?>">

            <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf, ENT_QUOTES) ?>">

            <div class="champ <?= isset($erreurs['nom']) ? 'champ-erreur' : '' ?>">
                <label for="nom">Nom complet</label>
                <input type="text" id="nom" name="nom" required minlength="2" maxlength="100"
                       autocomplete="name" value="<?= htmlspecialchars($saisie['nom'], ENT_QUOTES) ?>">
                <?php if (isset($erreurs['nom'])): ?>
                    <p class="message-erreur"><span aria-hidden="true">!</span> <?= htmlspecialchars($erreurs['nom'], ENT_QUOTES) ?></p>
                <?php endif; ?>
            </div>

            <div class="champ <?= isset($erreurs['email']) ? 'champ-erreur' : '' ?>">
                <label for="email">Adresse e-mail</label>
                <input type="email" id="email" name="email" required maxlength="255"
                       autocomplete="email" value="<?= htmlspecialchars($saisie['email'], ENT_QUOTES) ?>">
                <?php if (isset($erreurs['email'])): ?>
                    <p class="message-erreur"><span aria-hidden="true">!</span> <?= htmlspecialchars($erreurs['email'], ENT_QUOTES) ?></p>
                <?php endif; ?>
            </div>

            <div class="champ <?= isset($erreurs['mot_de_passe']) ? 'champ-erreur' : '' ?>">
                <label for="mot_de_passe">Mot de passe</label>
                <div class="champ-mdp">
                    <input type="password" id="mot_de_passe" name="mot_de_passe" required minlength="8" maxlength="72"
                           autocomplete="new-password" aria-describedby="aide-mdp">
                </div>
                <p class="aide" id="aide-mdp">8 caractères minimum.</p>
                <?php if (isset($erreurs['mot_de_passe'])): ?>
                    <p class="message-erreur"><span aria-hidden="true">!</span> <?= htmlspecialchars($erreurs['mot_de_passe'], ENT_QUOTES) ?></p>
                <?php endif; ?>
            </div>

            <div class="champ <?= isset($erreurs['confirmation']) ? 'champ-erreur' : '' ?>">
                <label for="confirmation">Confirmer le mot de passe</label>
                <div class="champ-mdp">
                    <input type="password" id="confirmation" name="confirmation" required autocomplete="new-password">
                </div>
                <?php if (isset($erreurs['confirmation'])): ?>
                    <p class="message-erreur"><span aria-hidden="true">!</span> <?= htmlspecialchars($erreurs['confirmation'], ENT_QUOTES) ?></p>
                <?php endif; ?>
            </div>

            <div class="actions">
                <button type="submit" class="bouton">Créer mon compte</button>
                <a href="/" class="lien-simple">Annuler</a>
            </div>

            <p class="lien-bas">Déjà inscrit ? <a href="/connexion">Se connecter</a></p>
        </form>
    </section>

<?php include __DIR__ . '/partials/footer.php'; ?>