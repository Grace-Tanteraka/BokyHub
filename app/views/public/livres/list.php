<?php
$pageTitle = 'BokyHub - Catalogue des livres';
require __DIR__ . '/../../partials/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="mb-0">Catalogue des livres</h1>
</div>

<?php if (empty($livres)): ?>
    <div class="bh-empty-state">
        <div class="bh-empty-icon"><i class="fa-solid fa-box-open" aria-hidden="true"></i></div>
        <p class="mb-3">Aucun livre enregistré pour le moment.</p>
    </div>
<?php else: ?>
    <div class="bh-card overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 bh-table">
                <thead>
                    <tr>
                        <th>Titre</th>
                        <th>Auteur</th>
                        <th>Année</th>
                        <th>Prix (MGA)</th>
                        <th>Catégorie</th>
                        <th class="text-end">Détail</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($livres as $livre): ?>
                        <tr>
                            <td class="fw-semibold">
                                <a href="/livres/<?= (int) $livre['id'] ?>" class="text-decoration-none text-dark">
                                    <?= htmlspecialchars((string) $livre['titre'], ENT_QUOTES, 'UTF-8') ?>
                                </a>
                            </td>
                            <td><?= htmlspecialchars((string) $livre['auteur'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td class="text-muted"><?= htmlspecialchars((string) ($livre['annee'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= number_format((float) $livre['prix'], 2, ',', ' ') ?></td>
                            <td>
                                <span class="badge bh-badge-category">
                                    <i class="fa-solid fa-tag me-1" aria-hidden="true"></i>
                                    <?= htmlspecialchars((string) $livre['categorie_nom'], ENT_QUOTES, 'UTF-8') ?>
                                </span>
                            </td>
                            <td class="text-end text-nowrap">
                                <a href="/livres/<?= (int) $livre['id'] ?>" class="btn btn-sm btn-outline-secondary" title="Détail">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <?php if (($totalPages ?? 1) > 1): ?>
        <nav class="mt-4" aria-label="Pagination">
            <ul class="pagination justify-content-center">
                <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                    <li class="page-item <?= $p === (int) ($currentPage ?? 1) ? 'active' : '' ?>">
                        <a class="page-link" href="/livres?page=<?= $p ?>"><?= $p ?></a>
                    </li>
                <?php endfor; ?>
            </ul>
        </nav>
    <?php endif; ?>
<?php endif; ?>
<?php require __DIR__ . '/../../partials/footer.php'; ?>
