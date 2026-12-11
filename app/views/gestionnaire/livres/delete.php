<?php
$pageTitle = 'BokyHub - Confirmer la suppression';
require __DIR__ . '/../../partials/header.php';
$urlRetour = $urlRetour ?? '/livres';
$queryRetour = '?' . http_build_query(['retour' => $urlRetour]);
?>
<p class="mb-3">
    <a href="<?= htmlspecialchars($urlRetour, ENT_QUOTES, 'UTF-8') ?>" class="text-decoration-none">
        <i class="fa-solid fa-arrow-left me-1" aria-hidden="true"></i> Retour à la liste
    </a>
</p>

<div class="bh-card p-4 border-danger">
    <h1 class="mb-3 text-danger">
        <i class="fa-solid fa-triangle-exclamation me-2" aria-hidden="true"></i>Confirmer la suppression
    </h1>
    <p>Voulez-vous vraiment supprimer le livre suivant (mise en corbeille) ?</p>
    <ul>
        <li><strong>Titre :</strong> <?= htmlspecialchars((string) $livre['titre'], ENT_QUOTES, 'UTF-8') ?></li>
        <li><strong>Auteur :</strong> <?= htmlspecialchars((string) $livre['auteur'], ENT_QUOTES, 'UTF-8') ?></li>
        <li><strong>Prix (MGA) :</strong> <?= number_format((float) $livre['prix'], 2, ',', ' ') ?></li>
        <li><strong>Catégorie :</strong> <?= htmlspecialchars((string) $livre['categorie_nom'], ENT_QUOTES, 'UTF-8') ?></li>
    </ul>
    <form method="post" action="<?= htmlspecialchars($actionUrl ?? '/livres/' . (int) $livre['id'] . '/supprimer', ENT_QUOTES, 'UTF-8') ?>" class="d-flex gap-2 mt-4">
        <input type="hidden" name="submission_token" value="<?= htmlspecialchars(\app\utils\Csrf::submissionToken(), ENT_QUOTES, 'UTF-8') ?>">
        <button type="submit" class="btn btn-danger">
            <i class="fa-solid fa-trash me-1" aria-hidden="true"></i> Oui, supprimer
        </button>
        <a href="/livres/<?= (int) $livre['id'] ?><?= htmlspecialchars($queryRetour, ENT_QUOTES, 'UTF-8') ?>" class="btn btn-outline-secondary">Non, annuler</a>
    </form>
</div>
<?php require __DIR__ . '/../../partials/footer.php'; ?>
