<?php
$pageTitle = "BokyHub - Exemplaires";
require __DIR__ . "/../partials/header.php";
?>
<p><a href="/exemplaires">&laquo; Retour à la liste</a></p>
    <h1>Exemplaire #<?= (int) $exemplaire['id'] ?></h1>
    <dl class="bh-detail-grid">
        <div class="bh-detail-item"><dt>ID</dt><dd><?= (int) $exemplaire['id'] ?></dd></div>
        <div class="bh-detail-item"><dt>Code</dt><dd><?= htmlspecialchars((string) $exemplaire['code'], ENT_QUOTES, 'UTF-8') ?></dd></div>
        <div class="bh-detail-item"><dt>Livre</dt><dd><?= htmlspecialchars((string) $exemplaire['livre_titre'], ENT_QUOTES, 'UTF-8') ?></dd></div>
        <div class="bh-detail-item"><dt>État</dt><dd><?= htmlspecialchars((string) $exemplaire['etat_nom'], ENT_QUOTES, 'UTF-8') ?></dd></div>
    </dl>
    <p>
        <a href="/exemplaires/<?= (int) $exemplaire['id'] ?>/modifier">Modifier</a> |
        <a href="/exemplaires/<?= (int) $exemplaire['id'] ?>/supprimer">Supprimer</a>
    </p>
<?php require __DIR__ . "/../partials/footer.php"; ?>
