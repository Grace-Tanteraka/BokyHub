<?php include __DIR__ . '/partials/header.php'; ?>
    <nav class="fil-ariane" aria-label="Fil d'Ariane">
        <a href="/">Accueil</a> › <span>Connexion</span>
    </nav>

    <h1>Connexion</h1>

    <form method="post" action="/connexion" class="formulaire" novalidate data-anti-double-envoi>
        <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf, ENT_QUOTES) ?>">

        <div class="champ <?= isset($erreurs['email']) ? 'champ-erreur' : '' ?>">
            <label for="email">Adresse e-mail</label>
            <input type="email" id="email" name="email" required maxlength="255"
                   autocomplete="email" value="<?= htmlspecialchars($email, ENT_QUOTES) ?>">
            <?php if (isset($erreurs['email'])): ?>
                <p class="message-erreur"><span aria-hidden="true">✖</span> <?= htmlspecialchars($erreurs['email'], ENT_QUOTES) ?></p>
            <?php endif; ?>
        </div>

        <div class="champ <?= isset($erreurs['mot_de_passe']) ? 'champ-erreur' : '' ?>">
            <label for="mot_de_passe">Mot de passe</label>
            <input type="password" id="mot_de_passe" name="mot_de_passe" required maxlength="72"
                   autocomplete="current-password">
            <?php if (isset($erreurs['mot_de_passe'])): ?>
                <p class="message-erreur"><span aria-hidden="true">✖</span> <?= htmlspecialchars($erreurs['mot_de_passe'], ENT_QUOTES) ?></p>
            <?php endif; ?>
        </div>

        <div class="actions">
            <a href="/" class="bouton bouton-secondaire">Annuler</a>
            <button type="submit" class="bouton">Se connecter</button>
        </div>

        <p class="lien-bas">Pas encore de compte ? <a href="/inscription">S'inscrire</a></p>
    </form>

<?php include __DIR__ . '/partials/footer.php'; ?>