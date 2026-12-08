<?php
$pageTitle = "BokyHub - Exemplaires";
require __DIR__ . "/../../partials/header.php";
?>
<p><a href="/exemplaires">&laquo; Retour à la liste</a></p>
    <h1>Confirmer la suppression</h1>
    <p>Voulez-vous vraiment supprimer l'exemplaire suivant ?</p>
    <ul>
        <li><strong>Code :</strong> <?= htmlspecialchars((string) $exemplaire['code'], ENT_QUOTES, 'UTF-8') ?></li>
        <li><strong>Livre :</strong> <?= htmlspecialchars((string) $exemplaire['livre_titre'], ENT_QUOTES, 'UTF-8') ?></li>
        <li><strong>Prix du livre (MGA) :</strong> <?= number_format((float) $exemplaire['livre_prix'], 2, ',', ' ') ?></li>
    </ul>
    <form method="post" action="/exemplaires/<?= (int) $exemplaire['id'] ?>/supprimer">
        <input type="hidden" name="submission_token" value="<?= htmlspecialchars(\app\utils\Csrf::submissionToken(), ENT_QUOTES, 'UTF-8') ?>">
        <button type="submit" class="btn btn-bh-primary">Oui, supprimer</button>
        <a href="/exemplaires/<?= (int) $exemplaire['id'] ?>">Non, annuler</a>
    </form>
<?php require __DIR__ . "/../../partials/footer.php"; ?>
