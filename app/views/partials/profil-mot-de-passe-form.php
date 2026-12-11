<?php
$pageTitle = 'BokyHub - Changer mon mot de passe';
require __DIR__ . '/header.php';
?>
<p class="mb-3"><a href="/profil" class="text-decoration-none">&laquo; Retour à mon profil</a></p>
<section class="bh-card bh-crud-form p-4">
    <h1>Changer mon mot de passe</h1>
    <p>Pour votre sécurité, confirmez votre mot de passe actuel avant d'en choisir un nouveau.</p>

    <?php if ($erreurs !== []): ?>
        <div class="alert alert-danger" role="alert">
            <p class="fw-semibold mb-2">Veuillez corriger les champs suivants :</p>
            <ul class="mb-0">
                <?php foreach ($erreurs as $erreur): ?>
                    <li><?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post" action="/profil/mot-de-passe" data-anti-double-envoi>
        <input type="hidden" name="submission_token" value="<?= htmlspecialchars(\app\utils\Csrf::submissionToken(), ENT_QUOTES, 'UTF-8') ?>">
        <input type="hidden" name="csrf" value="<?= htmlspecialchars(\app\utils\Csrf::token(), ENT_QUOTES, 'UTF-8') ?>">

        <div>
            <label class="form-label" for="ancien_mot_de_passe">Mot de passe actuel</label>
            <input class="form-control<?= isset($erreurs['ancien_mot_de_passe']) ? ' is-invalid' : '' ?>"
                   type="password" id="ancien_mot_de_passe" name="ancien_mot_de_passe" required
                   autocomplete="off"
                   <?= isset($erreurs['ancien_mot_de_passe']) ? 'aria-invalid="true" aria-describedby="erreur-ancien-mot-de-passe"' : '' ?>>
            <?php if (isset($erreurs['ancien_mot_de_passe'])): ?>
                <div class="invalid-feedback" id="erreur-ancien-mot-de-passe"><?= htmlspecialchars($erreurs['ancien_mot_de_passe'], ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>
        </div>

        <div>
            <label class="form-label" for="nouveau_mot_de_passe">Nouveau mot de passe</label>
            <input class="form-control<?= isset($erreurs['nouveau_mot_de_passe']) ? ' is-invalid' : '' ?>"
                   type="password" id="nouveau_mot_de_passe" name="nouveau_mot_de_passe" required minlength="6" maxlength="72"
                   autocomplete="new-password"
                   <?= isset($erreurs['nouveau_mot_de_passe']) ? 'aria-invalid="true" aria-describedby="erreur-nouveau-mot-de-passe"' : '' ?>>
            <?php if (isset($erreurs['nouveau_mot_de_passe'])): ?>
                <div class="invalid-feedback" id="erreur-nouveau-mot-de-passe"><?= htmlspecialchars($erreurs['nouveau_mot_de_passe'], ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>
        </div>

        <div>
            <label class="form-label" for="confirmation">Confirmer le nouveau mot de passe</label>
            <input class="form-control<?= isset($erreurs['confirmation']) ? ' is-invalid' : '' ?>"
                   type="password" id="confirmation" name="confirmation" required minlength="6" maxlength="72"
                   autocomplete="new-password"
                   <?= isset($erreurs['confirmation']) ? 'aria-invalid="true" aria-describedby="erreur-confirmation"' : '' ?>>
            <?php if (isset($erreurs['confirmation'])): ?>
                <div class="invalid-feedback" id="erreur-confirmation"><?= htmlspecialchars($erreurs['confirmation'], ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>
        </div>

        <div class="d-flex flex-wrap">
            <button type="submit" class="btn btn-bh-primary">Enregistrer le nouveau mot de passe</button>
            <a href="/profil" class="btn btn-outline-secondary">Annuler</a>
        </div>
    </form>
</section>
<?php require __DIR__ . '/footer.php'; ?>
