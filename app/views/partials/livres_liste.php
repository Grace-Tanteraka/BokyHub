<?php

declare(strict_types=1);


use app\utils\ListeUrl;

$e = static fn($valeur): string => htmlspecialchars((string) $valeur, ENT_QUOTES, 'UTF-8');
$peutModifier = $peutModifier ?? false;
$base = '/livres';

// Icônes en SVG intégré (aucune police d'icônes à charger)
$svg = static function (string $nom): string {
    $icones = [
        'loupe'   => '<circle cx="11" cy="11" r="7"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>',
        'croix'   => '<line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>',
        'check'   => '<polyline points="20 6 9 17 4 12"/>',
        'oeil'    => '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>',
        'crayon'  => '<path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>',
        'poubelle' => '<polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>',
    ];
    return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'
        . ($icones[$nom] ?? '') . '</svg>';
};

// En-tête de colonne triable : un clic trie, un second clic inverse le sens.
// La flèche du sens actif est colorée (voir .bh-tri-icone dans bokyhub.css).
$colonneTriable = static function (string $cle, string $libelle) use ($tri, $ordre, $params, $base, $e): void {
    $actif = ($tri === $cle);
    $suivant = ($actif && $ordre === 'asc') ? 'desc' : 'asc';
    $url = ListeUrl::build($base, $params, ['tri' => $cle, 'ordre' => $suivant, 'page' => 1]);
    $aria = $actif ? ($ordre === 'asc' ? 'ascending' : 'descending') : 'none';
    echo '<th scope="col" aria-sort="' . $aria . '">'
        . '<a href="' . $e($url) . '" class="bh-tri" title="Trier par ' . $e(mb_strtolower($libelle)) . '">'
        . '<span>' . $e($libelle) . '</span>'
        . '<svg class="bh-tri-icone" viewBox="0 0 10 14" aria-hidden="true">'
        . '<path class="haut" d="M5 1 9 6H1z"/><path class="bas" d="M5 13 1 8h8z"/></svg>'
        . '</a></th>';
};
?>
<form method="get" action="<?= $base ?>" class="bh-card bh-filtres" role="search" aria-label="Rechercher et filtrer les livres" data-recherche-auto>
    <div class="bh-filtres-grille">
        <div class="bh-champ-filtre bh-champ-recherche">
            <label for="q">Recherche</label>
            <div class="bh-recherche">
                <span class="bh-recherche-icone"><?= $svg('loupe') ?></span>
                <input type="search" id="q" name="q" class="form-control" maxlength="100"
                       placeholder="Titre ou auteur…" autocomplete="off" value="<?= $e($filtres['q']) ?>">
                <?php if ($filtres['q'] !== ''): ?>
                    <a href="<?= $e(ListeUrl::build($base, $params, ['q' => '', 'page' => 1])) ?>"
                       class="bh-recherche-effacer" title="Effacer la recherche" aria-label="Effacer la recherche"><?= $svg('croix') ?></a>
                <?php endif; ?>
            </div>
        </div>
        <div class="bh-champ-filtre bh-champ-large">
            <label for="categorie">Catégorie</label>
            <select id="categorie" name="categorie" class="form-select">
                <option value="">Toutes</option>
                <?php foreach ($categories as $categorie): ?>
                    <option value="<?= (int) $categorie['id'] ?>" <?= (int) $filtres['id_categorie'] === (int) $categorie['id'] ? 'selected' : '' ?>>
                        <?= $e($categorie['nom']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="bh-champ-filtre bh-champ-large">
            <label for="statut">Statut</label>
            <select id="statut" name="statut" class="form-select">
                <option value="">Tous</option>
                <option value="disponible" <?= $filtres['statut'] === 'disponible' ? 'selected' : '' ?>>Disponible</option>
                <option value="indisponible" <?= $filtres['statut'] === 'indisponible' ? 'selected' : '' ?>>Indisponible</option>
            </select>
        </div>
        <div class="bh-champ-filtre">
            <label for="annee_min">Année de</label>
            <input type="number" id="annee_min" name="annee_min" class="form-control" min="1000" max="<?= (int) date('Y') ?>"
                   placeholder="1900" value="<?= $e($filtres['annee_min']) ?>">
        </div>
        <div class="bh-champ-filtre">
            <label for="annee_max">Année à</label>
            <input type="number" id="annee_max" name="annee_max" class="form-control" min="1000" max="<?= (int) date('Y') ?>"
                   placeholder="<?= (int) date('Y') ?>" value="<?= $e($filtres['annee_max']) ?>">
        </div>
    </div>

    <?php /* Le tri est conservé quand on change un filtre ; la page repart à 1 */ ?>
    <?php if ($tri !== ''): ?>
        <input type="hidden" name="tri" value="<?= $e($tri) ?>">
        <input type="hidden" name="ordre" value="<?= $e($ordre) ?>">
    <?php endif; ?>

    <div class="bh-filtres-actions">
        <button type="submit" class="btn btn-bh-primary"><?= $svg('loupe') ?>Rechercher</button>
        <?php if ($filtresActifs || $tri !== ''): ?>
            <a href="<?= $base ?>" class="btn btn-outline-secondary"><?= $svg('croix') ?>Réinitialiser</a>
        <?php endif; ?>
    </div>
</form>

<p class="bh-resultat" aria-live="polite">
    <strong><?= (int) $total ?></strong> livre<?= $total > 1 ? 's' : '' ?><?= $filtresActifs ? ' correspondant à votre recherche' : '' ?>
</p>

<?php if (empty($livres)): ?>
    <div class="bh-empty-state">
        <div class="bh-empty-icon"><i class="fa-solid fa-box-open" aria-hidden="true"></i></div>
        <?php if ($filtresActifs): ?>
            <p class="mb-3">Aucun livre ne correspond à votre recherche. Essayez d'autres mots ou retirez un filtre.</p>
            <a href="<?= $base ?>" class="btn btn-bh-primary">Réinitialiser les filtres</a>
        <?php else: ?>
            <p class="mb-3">Aucun livre enregistré pour le moment.</p>
            <?php if ($peutModifier): ?>
                <a href="/livres/creer" class="btn btn-bh-primary">Ajouter un livre</a>
            <?php endif; ?>
        <?php endif; ?>
    </div>
<?php else: ?>
    <div class="bh-card overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 bh-table">
                <thead>
                    <tr>
                        <?php $colonneTriable('titre', 'Titre'); ?>
                        <?php $colonneTriable('auteur', 'Auteur'); ?>
                        <?php $colonneTriable('annee', 'Année'); ?>
                        <?php $colonneTriable('categorie', 'Catégorie'); ?>
                        <th scope="col">Statut</th>
                        <th scope="col" class="text-end"><?= $peutModifier ? 'Actions' : 'Détail' ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($livres as $livre): ?>
                        <tr>
                            <td class="fw-semibold">
                                <a href="/livres/<?= (int) $livre['id'] ?>" class="text-decoration-none text-dark"><?= $e($livre['titre']) ?></a>
                            </td>
                            <td><?= $e($livre['auteur']) ?></td>
                            <td class="text-muted"><?= $e($livre['annee'] ?? '-') ?></td>
                            <td>
                                <span class="badge bh-badge-category">
                                    <i class="fa-solid fa-tag me-1" aria-hidden="true"></i><?= $e($livre['categorie_nom']) ?>
                                </span>
                            </td>
                            <td>
                                <?php if ((int) $livre['nb_disponibles'] > 0): ?>
                                    <span class="bh-statut bh-statut-ok"><?= $svg('check') ?>Disponible (<?= (int) $livre['nb_disponibles'] ?>)</span>
                                <?php else: ?>
                                    <span class="bh-statut bh-statut-off"><?= $svg('croix') ?>Indisponible</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end text-nowrap">
                                <a href="/livres/<?= (int) $livre['id'] ?>" class="btn btn-sm btn-outline-secondary" title="Détail" aria-label="Détail de <?= $e($livre['titre']) ?>">
                                    <?= $svg('oeil') ?>
                                </a>
                                <?php if ($peutModifier): ?>
                                    <a href="/livres/<?= (int) $livre['id'] ?>/modifier" class="btn btn-sm btn-outline-primary" title="Modifier" aria-label="Modifier <?= $e($livre['titre']) ?>">
                                        <?= $svg('crayon') ?>
                                    </a>
                                    <a href="/livres/<?= (int) $livre['id'] ?>/supprimer" class="btn btn-sm btn-outline-danger" title="Supprimer" aria-label="Supprimer <?= $e($livre['titre']) ?>">
                                        <?= $svg('poubelle') ?>
                                    </a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <?php if ($totalPages > 1): ?>
        <?php
        // Fenêtre de pages : 1 … (page-2 .. page+2) … dernière, pour ne pas afficher des milliers de liens
        $pages = array_unique(array_merge([1], range(max(1, $currentPage - 2), min($totalPages, $currentPage + 2)), [$totalPages]));
        sort($pages);
        $precedent = 0;
        ?>
        <nav class="mt-4" aria-label="Pagination">
            <ul class="pagination justify-content-center flex-wrap">
                <li class="page-item <?= $currentPage <= 1 ? 'disabled' : '' ?>">
                    <a class="page-link" href="<?= $e(ListeUrl::build($base, $params, ['page' => $currentPage - 1])) ?>" aria-label="Page précédente">&laquo;</a>
                </li>
                <?php foreach ($pages as $p): ?>
                    <?php if ($precedent !== 0 && $p - $precedent > 1): ?>
                        <li class="page-item disabled"><span class="page-link">…</span></li>
                    <?php endif; ?>
                    <li class="page-item <?= $p === $currentPage ? 'active' : '' ?>">
                        <a class="page-link" href="<?= $e(ListeUrl::build($base, $params, ['page' => $p])) ?>"
                           <?= $p === $currentPage ? 'aria-current="page"' : '' ?>><?= $p ?></a>
                    </li>
                    <?php $precedent = $p; ?>
                <?php endforeach; ?>
                <li class="page-item <?= $currentPage >= $totalPages ? 'disabled' : '' ?>">
                    <a class="page-link" href="<?= $e(ListeUrl::build($base, $params, ['page' => $currentPage + 1])) ?>" aria-label="Page suivante">&raquo;</a>
                </li>
            </ul>
        </nav>
    <?php endif; ?>
<?php endif; ?>
