<?php
$pageTitle = "BokyHub - Emprunts";
require __DIR__ . "/../../partials/header.php";
?>
<p><a href="/emprunts">&laquo; Retour à la liste</a></p>
    <h1>Confirmer la suppression</h1>
    <p>Voulez-vous vraiment supprimer l'emprunt suivant ?</p>
    <ul>
        <li><strong>Exemplaire :</strong> <?= htmlspecialchars((string) $emprunt['exemplaire_code'], ENT_QUOTES, 'UTF-8') ?></li>
        <li><strong>Utilisateur :</strong> <?= htmlspecialchars((string) $emprunt['utilisateur_nom'], ENT_QUOTES, 'UTF-8') ?></li>
    </ul>
    <form method="post" action="/emprunts/<?= (int) $emprunt['id'] ?>/supprimer">
        <input type="hidden" name="submission_token" value="<?= htmlspecialchars(\app\utils\Csrf::submissionToken(), ENT_QUOTES, 'UTF-8') ?>">
        <button type="submit" class="btn btn-bh-primary">Oui, supprimer</button>
        <a href="/emprunts/<?= (int) $emprunt['id'] ?>">Non, annuler</a>
    </form>
<?php require __DIR__ . "/../../partials/footer.php"; ?>
