<?php

declare(strict_types=1);

use app\utils\Csrf;

$pageTitle = 'BokyHub - Catalogue des livres';
$peutModifier = $peutModifier ?? true;

$filtres = $filtres ?? [
    'q' => '',
    'categorie' => '',
    'tri' => 'id_desc',
];
$q = (string) ($filtres['q'] ?? '');
$categorieSelectionnee = (string) ($filtres['categorie'] ?? '');
$triSelectionne = (string) ($filtres['tri'] ?? 'id_desc');

$categories = $categories ?? [];
$livres = $livres ?? [];
$currentPage = (int) ($currentPage ?? 1);
$totalPages = (int) ($totalPages ?? 1);

$buildQuery = function (array $override = []) use ($q, $categorieSelectionnee, $triSelectionne, $currentPage): string {
    $params = array_filter([
        'q' => $override['q'] ?? $q,
        'categorie' => $override['categorie'] ?? $categorieSelectionnee,
        'tri' => $override['tri'] ?? $triSelectionne,
        'page' => $override['page'] ?? $currentPage,
    ], fn($val) => $val !== '' && $val !== null);

    return $params ? ('?' . http_build_query($params)) : '';
};

require __DIR__ . '/../../partials/header.php';
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <h1 class="mb-0">Catalogue des livres</h1>
    <?php if ($peutModifier): ?>
        <a href="/livres/creer" class="btn btn-bh-primary">
            <i class="fa-solid fa-plus me-1" aria-hidden="true"></i>Ajouter un livre
        </a>
    <?php endif; ?>
</div>

<form method="get" action="/livres" class="bh-card p-3 mb-4">
    <div class="row g-2 align-items-end">
        <div class="col-md-5">
            <label for="filtre-q" class="form-label mb-1">Recherche (titre ou auteur)</label>
            <div class="input-group">
                <span class="input-group-text"><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i></span>
                <input
                    type="search"
                    id="filtre-q"
                    name="q"
                    class="form-control"
                    placeholder="Ex. Clean Code, Hugo..."
                    value="<?= htmlspecialchars($q, ENT_QUOTES, 'UTF-8') ?>"
                >
            </div>
        </div>

        <div class="col-md-3">
            <label for="filtre-categorie" class="form-label mb-1">Catégorie</label>
            <select id="filtre-categorie" name="categorie" class="form-select">
                <option value="">Toutes les catégories</option>
                <?php foreach ($categories as $cat): ?>
                    <?php $catId = (string) ($cat['id'] ?? ''); ?>
                    <option value="<?= htmlspecialchars($catId, ENT_QUOTES, 'UTF-8') ?>" <?= $categorieSelectionnee === $catId ? 'selected' : '' ?>>
                        <?= htmlspecialchars((string) ($cat['nom'] ?? ''), ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="col-md-2">
            <label for="filtre-tri" class="form-label mb-1">Trier par</label>
            <select id="filtre-tri" name="tri" class="form-select">
                <option value="id_desc" <?= $triSelectionne === 'id_desc' ? 'selected' : '' ?>>Plus récents</option>
                <option value="titre_asc" <?= $triSelectionne === 'titre_asc' ? 'selected' : '' ?>>Titre (A → Z)</option>
                <option value="titre_desc" <?= $triSelectionne === 'titre_desc' ? 'selected' : '' ?>>Titre (Z → A)</option>
                <option value="auteur_asc" <?= $triSelectionne === 'auteur_asc' ? 'selected' : '' ?>>Auteur (A → Z)</option>
                <option value="annee_desc" <?= $triSelectionne === 'annee_desc' ? 'selected' : '' ?>>Année (récent)</option>
                <option value="annee_asc" <?= $triSelectionne === 'annee_asc' ? 'selected' : '' ?>>Année (ancien)</option>
                <option value="prix_asc" <?= $triSelectionne === 'prix_asc' ? 'selected' : '' ?>>Prix (croissant)</option>
                <option value="prix_desc" <?= $triSelectionne === 'prix_desc' ? 'selected' : '' ?>>Prix (décroissant)</option>
            </select>
        </div>

        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-bh-primary flex-grow-1">
                <i class="fa-solid fa-filter me-1" aria-hidden="true"></i>Filtrer
            </button>
            <?php if ($q !== '' || $categorieSelectionnee !== '' || $triSelectionne !== 'id_desc'): ?>
                <a href="/livres" class="btn btn-outline-secondary" title="Réinitialiser">
                    <i class="fa-solid fa-rotate-left" aria-hidden="true"></i>
                </a>
            <?php endif; ?>
        </div>
    </div>
</form>

<?php if (empty($livres)): ?>
    <div class="bh-empty-state">
        <div class="bh-empty-icon"><i class="fa-solid fa-box-open" aria-hidden="true"></i></div>
        <p class="mb-3">Aucun livre trouvé pour le moment.</p>
        <?php if ($q !== '' || $categorieSelectionnee !== ''): ?>
            <a href="/livres" class="btn btn-outline-secondary me-2">
                <i class="fa-solid fa-rotate-left me-1" aria-hidden="true"></i>Réinitialiser les filtres
            </a>
        <?php endif; ?>
        <?php if ($peutModifier): ?>
            <a href="/livres/creer" class="btn btn-bh-primary">
                <i class="fa-solid fa-plus me-1" aria-hidden="true"></i>Ajouter un livre
            </a>
        <?php endif; ?>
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
                        <th>Catégorie</th>
                        <th>Prix (MGA)</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($livres as $livre): ?>
                        <?php
                        $livreId = (int) ($livre['id'] ?? 0);
                        $titre = (string) ($livre['titre'] ?? '');
                        $auteur = (string) ($livre['auteur'] ?? '');
                        $annee = $livre['annee'] ?? null;
                        $categorieNom = (string) ($livre['categorie_nom'] ?? 'Non catégorisé');
                        $prix = isset($livre['prix']) && $livre['prix'] !== null ? number_format((float) $livre['prix'], 2, ',', ' ') : '-';
                        ?>
                        <tr>
                            <td class="fw-semibold">
                                <a href="/livres/<?= $livreId ?>" class="text-decoration-none text-dark">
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
                            <td class="text-end text-nowrap">
                                <a href="/livres/<?= $livreId ?>" class="btn btn-sm btn-outline-secondary" title="Détail">
                                    <i class="fa-solid fa-eye" aria-hidden="true"></i>
                                </a>
                                <?php if ($peutModifier): ?>
                                    <a href="/livres/<?= $livreId ?>/modifier" class="btn btn-sm btn-outline-primary" title="Modifier">
                                        <i class="fa-solid fa-pen" aria-hidden="true"></i>
                                    </a>
                                    <form method="post"
                                          action="/livres/<?= $livreId ?>/supprimer"
                                          class="d-inline form-delete-livre"
                                          data-titre="<?= htmlspecialchars($titre, ENT_QUOTES, 'UTF-8') ?>"
                                          onsubmit="return confirm('Voulez-vous vraiment supprimer le livre « <?= htmlspecialchars(addslashes($titre), ENT_QUOTES, 'UTF-8') ?> » ?');">
                                        <?php if (class_exists(Csrf::class)): ?>
                                            <input type="hidden" name="csrf" value="<?= htmlspecialchars(Csrf::token(), ENT_QUOTES, 'UTF-8') ?>">
                                        <?php endif; ?>
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Supprimer">
                                            <i class="fa-solid fa-trash" aria-hidden="true"></i>
                                        </button>
                                    </form>
                                <?php endif; ?>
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