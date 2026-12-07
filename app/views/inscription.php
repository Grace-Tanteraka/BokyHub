<?php include __DIR__ . '/partials/header.php'; ?>
    <nav class="fil-ariane" aria-label="Fil d'Ariane">
        <a href="/">Accueil</a> › <span>Inscription</span>
    </nav>

    <h1>Créer un compte</h1>

    <form method="post" action="/inscription" class="formulaire" novalidate data-anti-double-envoi>
        <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf, ENT_QUOTES) ?>">

        <div class="champ <?= isset($erreurs['nom']) ? 'champ-erreur' : '' ?>">
            <label for="nom">Nom</label>
            <input type="text" id="nom" name="nom" required minlength="2" maxlength="100"
                   autocomplete="name" value="<?= htmlspecialchars($saisie['nom'], ENT_QUOTES) ?>">
            <?php if (isset($erreurs['nom'])): ?>
                <p class="message-erreur"><span aria-hidden="true">✖</span> <?= htmlspecialchars($erreurs['nom'], ENT_QUOTES) ?></p>
            <?php endif; ?>
        </div>

        <div class="champ <?= isset($erreurs['email']) ? 'champ-erreur' : '' ?>">
            <label for="email">Adresse e-mail</label>
            <input type="email" id="email" name="email" required maxlength="255"
                   autocomplete="email" value="<?= htmlspecialchars($saisie['email'], ENT_QUOTES) ?>">
            <?php if (isset($erreurs['email'])): ?>
                <p class="message-erreur"><span aria-hidden="true">✖</span> <?= htmlspecialchars($erreurs['email'], ENT_QUOTES) ?></p>
            <?php endif; ?>
        </div>

        <div class="champ <?= isset($erreurs['mot_de_passe']) ? 'champ-erreur' : '' ?>">
            <label for="mot_de_passe">Mot de passe <small>(8 caractères minimum)</small></label>
            <input type="password" id="mot_de_passe" name="mot_de_passe" required minlength="8" maxlength="72"
                   autocomplete="new-password">
            <?php if (isset($erreurs['mot_de_passe'])): ?>
                <p class="message-erreur"><span aria-hidden="true">✖</span> <?= htmlspecialchars($erreurs['mot_de_passe'], ENT_QUOTES) ?></p>
            <?php endif; ?>
        </div>

        <div class="champ <?= isset($erreurs['confirmation']) ? 'champ-erreur' : '' ?>">
            <label for="confirmation">Confirmer le mot de passe</label>
            <input type="password" id="confirmation" name="confirmation" required autocomplete="new-password">
            <?php if (isset($erreurs['confirmation'])): ?>
                <p class="message-erreur"><span aria-hidden="true">✖</span> <?= htmlspecialchars($erreurs['confirmation'], ENT_QUOTES) ?></p>
            <?php endif; ?>
        </div>

        <div class="actions">
            <a href="/" class="bouton bouton-secondaire">Annuler</a>
            <button type="submit" class="bouton">S'inscrire</button>
        </div>

        <p class="lien-bas">Déjà inscrit ? <a href="/connexion">Se connecter</a></p>
    </form>

<?php include __DIR__ . '/partials/footer.php'; ?>