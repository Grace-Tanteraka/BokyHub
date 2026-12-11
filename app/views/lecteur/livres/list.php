<?php

declare(strict_types=1);

use app\utils\I18n;

$pageTitle = 'BokyHub - ' . I18n::t('Catalogue des livres');
$peutModifier = false;

$filtres = $filtres ?? [
    'q' => '',
    'categorie' => '',
    'tri' => 'id_desc',
];
$q = (string) ($filtres['q'] ?? '');
$categorieSelectionnee = (string) ($filtres['id_categorie'] ?? '');
$triSelectionne = (string) ($triSelectionne ?? 'id_desc');
$prixMin = (string) ($filtres['prix_min'] ?? '');
$prixMax = (string) ($filtres['prix_max'] ?? '');
$stockBas = !empty($filtres['stock_bas']);

$categories = $categories ?? [];
$livres = $livres ?? [];
$currentPage = (int) ($currentPage ?? 1);
$totalPages = (int) ($totalPages ?? 1);

$buildQuery = function (array $override = []) use ($q, $categorieSelectionnee, $triSelectionne, $prixMin, $prixMax, $stockBas, $currentPage): string {
    $params = array_filter([
        'q' => $override['q'] ?? $q,
        'categorie' => $override['categorie'] ?? $categorieSelectionnee,
        'tri' => $override['tri'] ?? $triSelectionne,
        'prix_min' => $override['prix_min'] ?? $prixMin,
        'prix_max' => $override['prix_max'] ?? $prixMax,
        'stock_bas' => $override['stock_bas'] ?? ($stockBas ? '1' : ''),
        'page' => $override['page'] ?? $currentPage,
    ], fn($val) => $val !== '' && $val !== null);

    return $params ? ('?' . http_build_query($params)) : '';
};
$queryRetour = '?retour=' . rawurlencode('/livres' . $buildQuery());

require __DIR__ . '/../../partials/header.php';
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <h1 class="mb-0"><?= I18n::t($stockBas ? 'Livres sous leur seuil de stock' : 'Catalogue des livres') ?></h1>
</div>

<?php require __DIR__ . '/../../partials/livres-filtres.php'; ?>

<?php if (empty($livres)): ?>
    <div class="bh-empty-state">
        <div class="bh-empty-icon"><i class="fa-solid fa-box-open" aria-hidden="true"></i></div>
        <p class="mb-3"><?= I18n::t($stockBas ? 'Aucun livre n’est sous son seuil de stock disponible.' : 'Aucun livre enregistré pour le moment.') ?></p>
        <?php if ($q !== '' || $categorieSelectionnee !== ''): ?>
            <a href="/livres" class="btn btn-outline-secondary">
                <i class="fa-solid fa-rotate-left me-1" aria-hidden="true"></i><?= I18n::t('Réinitialiser les filtres') ?>
            </a>
        <?php endif; ?>
    </div>
<?php else: ?>
    <div class="bh-card overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 bh-table">
                <thead>
                    <tr>
                        <?php require __DIR__ . '/../../partials/livres-tri-entete.php'; ?>
                        <th><?= I18n::t('Stock (disponible / seuil)') ?></th>
                        <th class="text-end"><?= I18n::t('Détail') ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($livres as $livre): ?>
                        <?php
                        $livreId = (int) ($livre['id'] ?? 0);
                        $titre = (string) ($livre['titre'] ?? '');
                        $auteur = (string) ($livre['auteur'] ?? '');
                        $annee = $livre['annee'] ?? null;
                        $categorieNom = I18n::t((string) ($livre['categorie_nom'] ?? 'Non catégorisé'));
                        $prix = isset($livre['prix']) && $livre['prix'] !== null ? number_format((float) $livre['prix'], 2, ',', ' ') : '-';
                        ?>
                        <tr>
                            <td class="fw-semibold">
                                <a href="/livres/<?= $livreId ?><?= htmlspecialchars($queryRetour, ENT_QUOTES, 'UTF-8') ?>" class="text-decoration-none text-dark">
                                    <?= htmlspecialchars($titre, ENT_QUOTES, 'UTF-8') ?>
                                </a>
                            </td>
                            <td><?= htmlspecialchars($auteur, ENT_QUOTES, 'UTF-8') ?></td>
                            <td class="text-muted">
                                <?= ($annee !== null && $annee !== '') ? htmlspecialchars((string) $annee, ENT_QUOTES, 'UTF-8') : '-' ?>
                            </td>
                            <td>
                                <span class="badge bh-badge-category">
                                    <i class="fa-solid fa-tag me-1" aria-hidden="true"></i>
                                    <?= htmlspecialchars($categorieNom, ENT_QUOTES, 'UTF-8') ?>
                                </span>
                            </td>
                            <td>
                                <?= $prix !== '-' ? htmlspecialchars($prix, ENT_QUOTES, 'UTF-8') : '<span class="text-muted">-</span>' ?>
                            </td>
                            <td><?= (int) $livre['nb_disponibles'] ?> / <?= $livre['seuil_stock'] !== null ? (int) $livre['seuil_stock'] : '—' ?></td>
                            <td class="text-end text-nowrap">
                                <a href="/livres/<?= $livreId ?><?= htmlspecialchars($queryRetour, ENT_QUOTES, 'UTF-8') ?>" class="btn btn-sm btn-outline-secondary" title="<?= I18n::t('Détail') ?>">
                                    <i class="fa-solid fa-eye" aria-hidden="true"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <?php if ($totalPages > 1): ?>
        <nav class="mt-4" aria-label="Pagination">
            <ul class="pagination justify-content-center">
                <li class="page-item <?= $currentPage <= 1 ? 'disabled' : '' ?>">
                    <a class="page-link" href="/livres<?= htmlspecialchars($buildQuery(['page' => max(1, $currentPage - 1)]), ENT_QUOTES, 'UTF-8') ?>" aria-label="Précédent">
                        &laquo;
                    </a>
                </li>
                <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                    <li class="page-item <?= $p === $currentPage ? 'active' : '' ?>">
                        <a class="page-link" href="/livres<?= htmlspecialchars($buildQuery(['page' => $p]), ENT_QUOTES, 'UTF-8') ?>">
                            <?= $p ?>
                        </a>
                    </li>
                <?php endfor; ?>
                <li class="page-item <?= $currentPage >= $totalPages ? 'disabled' : '' ?>">
                    <a class="page-link" href="/livres<?= htmlspecialchars($buildQuery(['page' => min($totalPages, $currentPage + 1)]), ENT_QUOTES, 'UTF-8') ?>" aria-label="Suivant">
                        &raquo;
                    </a>
                </li>
            </ul>
        </nav>
    <?php endif; ?>
<?php endif; ?>

<?php require __DIR__ . '/../../partials/footer.php'; ?>