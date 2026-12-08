<?php
$pageTitle = 'BokyHub - Corbeille';
require __DIR__ . '/../partials/header.php';
?>
<p class="mb-3"><a href="/livres" class="text-decoration-none">&laquo; Retour au catalogue</a></p>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="mb-0">Corbeille des livres</h1>
</div>
<p>La suppression définitive est irréversible. Un livre avec des exemplaires liés ne peut pas être supprimé afin de préserver l'historique des emprunts.</p>

<?php if (empty($livres)): ?>
    <div class="bh-empty-state">
        <div class="bh-empty-icon"><i class="fa-solid fa-box-open" aria-hidden="true"></i></div>
        <p class="mb-0">Aucun livre dans la corbeille.</p>
    </div>
<?php else: ?>
    <div class="bh-card overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 bh-table">
                <thead>
                    <tr><th>ID</th><th>Titre</th><th>Auteur</th><th>Catégorie</th><th>Date de suppression</th><th>Exemplaires liés</th><th>Action</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($livres as $livre): ?>
                        <tr>
                            <td class="bh-code">#<?= (int) $livre['id'] ?></td>
                            <td><?= htmlspecialchars((string) $livre['titre'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars((string) $livre['auteur'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars((string) $livre['categorie_nom'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars((string) $livre['date_suppression'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= (int) $livre['nombre_exemplaires'] ?></td>
                            <td class="text-nowrap">
                                <?php if ((int) $livre['nombre_exemplaires'] === 0): ?>
                                    <a href="/corbeille/livres/<?= (int) $livre['id'] ?>/supprimer-definitivement" class="btn btn-sm btn-outline-danger">Supprimer définitivement</a>
                                <?php else: ?>
                                    <span class="text-muted">Conservé pour l'historique</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>
<?php require __DIR__ . '/../partials/footer.php'; ?>
