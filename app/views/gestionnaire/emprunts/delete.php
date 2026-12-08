<?php
$pageTitle = "BokyHub - Emprunts";
require __DIR__ . "/../../partials/header.php";
?>
<p><a href="/emprunts">&laquo; Retour à la liste</a></p>
    <h1>Confirmer la suppression</h1>
    <p>Voulez-vous vraiment supprimer l'emprunt suivant ?</p>
    <ul>
        <li><strong>Utilisateur :</strong> <?= htmlspecialchars((string) $emprunt['utilisateur_nom'], ENT_QUOTES, 'UTF-8') ?></li>
    </ul>
    <p><strong>Exemplaires et prix enregistrés :</strong></p>
    <ul>
        <?php foreach ($details as $detail): ?>
            <li>
                <?= htmlspecialchars((string) $detail['exemplaire_code'] . ' — ' . $detail['livre_titre'], ENT_QUOTES, 'UTF-8') ?>
                (<?= number_format((float) $detail['unit_price'], 2, ',', ' ') ?> MGA)
            </li>
        <?php endforeach; ?>
    </ul>
    <form method="post" action="/emprunts/<?= (int) $emprunt['id'] ?>/supprimer">
        <input type="hidden" name="submission_token" value="<?= htmlspecialchars(\app\utils\Csrf::submissionToken(), ENT_QUOTES, 'UTF-8') ?>">
        <button type="submit" class="btn btn-bh-primary">Oui, supprimer</button>
        <a href="/emprunts/<?= (int) $emprunt['id'] ?>">Non, annuler</a>
    </form>
<?php require __DIR__ . "/../../partials/footer.php"; ?>
