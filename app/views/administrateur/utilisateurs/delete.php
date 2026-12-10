<?php
$pageTitle = "BokyHub - Utilisateurs";
require __DIR__ . "/../../partials/header.php";
?>
<p><a href="/utilisateurs">&laquo; Retour à la liste</a></p>
    <h1>Confirmer la suppression</h1>
    <p>Voulez-vous vraiment supprimer l'utilisateur suivant ?</p>
    <ul>
        <li><strong>Nom :</strong> <?= htmlspecialchars((string) $utilisateur['nom'], ENT_QUOTES, 'UTF-8') ?></li>
        <li><strong>Email :</strong> <?= htmlspecialchars((string) $utilisateur['email'], ENT_QUOTES, 'UTF-8') ?></li>
    </ul>
    <form method="post" action="/utilisateurs/<?= (int) $utilisateur['id'] ?>/supprimer">
        <input type="hidden" name="submission_token" value="<?= htmlspecialchars(\app\utils\Csrf::submissionToken(), ENT_QUOTES, 'UTF-8') ?>">
        <button type="submit" class="btn btn-bh-primary">Oui, supprimer</button>
        <a href="/utilisateurs/<?= (int) $utilisateur['id'] ?>">Non, annuler</a>
    </form>
<?php require __DIR__ . "/../../partials/footer.php"; ?>
