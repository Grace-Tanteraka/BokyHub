<?php
$pageTitle = "BokyHub - Langues";
require __DIR__ . "/../../partials/header.php";
?>
<p><a href="/langues">&laquo; Retour à la liste</a></p>
    <h1>Confirmer la suppression</h1>
    <p>Voulez-vous vraiment supprimer la langue suivante ?</p>
    <ul>
        <li><strong>Code :</strong> <?= htmlspecialchars((string) $langue['code'], ENT_QUOTES, 'UTF-8') ?></li>
        <li><strong>Libellé :</strong> <?= htmlspecialchars((string) ($langue['libelle'] ?? ''), ENT_QUOTES, 'UTF-8') ?></li>
    </ul>
    <form method="post" action="/langues/<?= (int) $langue['id'] ?>/supprimer">
        <input type="hidden" name="submission_token" value="<?= htmlspecialchars(\app\utils\Csrf::submissionToken(), ENT_QUOTES, 'UTF-8') ?>">
        <button type="submit" class="btn btn-bh-primary">Oui, supprimer</button>
        <a href="/langues/<?= (int) $langue['id'] ?>">Non, annuler</a>
    </form>
<?php require __DIR__ . "/../../partials/footer.php"; ?>
