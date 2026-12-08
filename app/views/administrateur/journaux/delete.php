<?php
$pageTitle = "BokyHub - Journaux";
require __DIR__ . "/../../partials/header.php";
?>
<p><a href="/journaux">&laquo; Retour à la liste</a></p>
    <h1>Confirmer la suppression</h1>
    <p>Voulez-vous vraiment supprimer l'entrée de journal suivante ?</p>
    <ul>
        <li><strong>Action :</strong> <?= htmlspecialchars((string) $journal['action'], ENT_QUOTES, 'UTF-8') ?></li>
        <li><strong>Cible :</strong> <?= htmlspecialchars((string) $journal['cible'], ENT_QUOTES, 'UTF-8') ?></li>
    </ul>
    <form method="post" action="/journaux/<?= (int) $journal['id'] ?>/supprimer">
        <input type="hidden" name="submission_token" value="<?= htmlspecialchars(\app\utils\Csrf::submissionToken(), ENT_QUOTES, 'UTF-8') ?>">
        <button type="submit" class="btn btn-bh-primary">Oui, supprimer</button>
        <a href="/journaux/<?= (int) $journal['id'] ?>">Non, annuler</a>
    </form>
<?php require __DIR__ . "/../../partials/footer.php"; ?>
