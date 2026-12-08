<?php
$pageTitle = "BokyHub - Langues";
require __DIR__ . "/../partials/header.php";
?>
<p><a href="/langues">&laquo; Retour à la liste</a></p>
    <h1>Langue #<?= (int) $langue['id'] ?></h1>
    <dl class="bh-detail-grid">
        <div class="bh-detail-item"><dt>ID</dt><dd><?= (int) $langue['id'] ?></dd></div>
        <div class="bh-detail-item"><dt>Code</dt><dd><?= htmlspecialchars((string) $langue['code'], ENT_QUOTES, 'UTF-8') ?></dd></div>
        <div class="bh-detail-item"><dt>Libellé</dt><dd><?= htmlspecialchars((string) ($langue['libelle'] ?? ''), ENT_QUOTES, 'UTF-8') ?></dd></div>
    </dl>
    <p>
        <a href="/langues/<?= (int) $langue['id'] ?>/modifier">Modifier</a> |
        <a href="/langues/<?= (int) $langue['id'] ?>/supprimer">Supprimer</a>
    </p>
<?php require __DIR__ . "/../partials/footer.php"; ?>
