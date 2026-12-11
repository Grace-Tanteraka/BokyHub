<?php
$pageTitle = 'BokyHub - Suppression définitive';
require __DIR__ . '/../../partials/header.php';
?>
<p class="mb-3"><a href="/corbeille" class="text-decoration-none">&laquo; Retour à la corbeille</a></p>

<div class="bh-card p-4 border-danger">
    <h1 class="mb-3 text-danger">Confirmer la suppression définitive</h1>
    <p>Cette action est irréversible et supprimera le livre de la base de données.</p>
    <ul>
        <li><strong>Titre :</strong> <?= htmlspecialchars((string) $livre['titre'], ENT_QUOTES, 'UTF-8') ?></li>
        <li><strong>Auteur :</strong> <?= htmlspecialchars((string) $livre['auteur'], ENT_QUOTES, 'UTF-8') ?></li>
        <li><strong>Catégorie :</strong> <?= htmlspecialchars((string) $livre['categorie_nom'], ENT_QUOTES, 'UTF-8') ?></li>
    </ul>

    <?php if ((int) $livre['nombre_exemplaires'] > 0): ?>
        <div class="alert alert-warning" role="alert">
            Suppression impossible : <?= (int) $livre['nombre_exemplaires'] ?> exemplaire(s) lié(s) doivent être conservés pour protéger l'historique.
        </div>
    <?php else: ?>
        <form method="post" action="/corbeille/livres/<?= (int) $livre['id'] ?>/supprimer-definitivement" class="d-flex gap-2 mt-4">
            <input type="hidden" name="submission_token" value="<?= htmlspecialchars(\app\utils\Csrf::submissionToken(), ENT_QUOTES, 'UTF-8') ?>">
            <input type="hidden" name="csrf" value="<?= htmlspecialchars(\app\utils\Csrf::token(), ENT_QUOTES, 'UTF-8') ?>">
            <button type="submit" class="btn btn-danger">Confirmer la suppression définitive</button>
            <a href="/corbeille" class="btn btn-outline-secondary">Annuler</a>
        </form>
    <?php endif; ?>
</div>
<?php require __DIR__ . '/../../partials/footer.php'; ?>
