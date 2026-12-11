<?php
$pageTitle = 'Journal des actions sensibles';
$e = static fn($valeur): string => htmlspecialchars((string) $valeur, ENT_QUOTES, 'UTF-8');
$base = '/admin/journal';
$colonneTriable = static function (string $cle, string $libelle) use ($tri, $ordre, $params, $base, $e): void {
    $actif = $tri === $cle;
    $suivant = ($actif && $ordre === 'asc') ? 'desc' : 'asc';
    $url = \app\utils\ListeUrl::build($base, $params, ['tri' => $cle, 'ordre' => $suivant, 'page' => 1]);
    $aria = $actif ? ($ordre === 'asc' ? 'ascending' : 'descending') : 'none';
    echo '<th scope="col" aria-sort="' . $aria . '">'
        . '<a href="' . $e($url) . '" class="bh-tri" title="Trier par ' . $e(mb_strtolower($libelle)) . '">'
        . '<span>' . $e($libelle) . '</span>'
        . '<svg class="bh-tri-icone" viewBox="0 0 10 14" aria-hidden="true">'
        . '<path class="haut" d="M5 1 9 6H1z"/><path class="bas" d="M5 13 1 8h8z"/></svg>'
        . '</a></th>';
};
require __DIR__ . '/../../partials/header.php';
?>

<section class="mb-4">
    <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
        <div>
            <h1 class="mb-1">Journal des actions sensibles</h1>
            <p class="bh-resultat" aria-live="polite">
                <strong><?= (int) $total ?></strong> événement(s)<?= $filtresActifs ? ' correspondant aux filtres' : '' ?>
            </p>
        </div>
    </div>

    <?php if ($erreurs !== []): ?>
        <div class="alert alert-danger" role="alert">
            <strong>Filtres invalides :</strong>
            <ul class="mb-0">
                <?php foreach ($erreurs as $erreur): ?>
                    <li><?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="get" action="/admin/journal" class="bh-card bh-filtres" role="search" aria-label="Filtrer le journal des actions">
        <div class="bh-filtres-grille bh-filtres-grille-journal">
            <div class="bh-champ-filtre">
                <label for="date-debut">Date de début</label>
                <input type="date" id="date-debut" name="date_debut" class="form-control"
                       aria-label="Date de début"
                       value="<?= htmlspecialchars($filtres['date_debut'], ENT_QUOTES, 'UTF-8') ?>">
            </div>
            <div class="bh-champ-filtre">
                <label for="date-fin">Date de fin</label>
                <input type="date" id="date-fin" name="date_fin" class="form-control"
                       aria-label="Date de fin"
                       value="<?= htmlspecialchars($filtres['date_fin'], ENT_QUOTES, 'UTF-8') ?>">
            </div>
            <div class="bh-champ-filtre">
                <label for="filtre-utilisateur">Utilisateur</label>
                <select id="filtre-utilisateur" name="id_utilisateur" class="form-select">
                    <option value="">Tous les utilisateurs</option>
                    <?php foreach ($utilisateurs as $utilisateur): ?>
                        <option value="<?= (int) $utilisateur['id'] ?>"
                            <?= $filtres['id_utilisateur'] === (string) $utilisateur['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars((string) $utilisateur['nom'], ENT_QUOTES, 'UTF-8') ?>
                            (#<?= (int) $utilisateur['id'] ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="bh-champ-filtre">
                <label for="filtre-action">Action</label>
                <select id="filtre-action" name="action" class="form-select">
                    <option value="">Toutes les actions</option>
                    <?php foreach ($actions as $action): ?>
                        <option value="<?= htmlspecialchars((string) $action, ENT_QUOTES, 'UTF-8') ?>"
                            <?= $filtres['action'] === $action ? 'selected' : '' ?>>
                            <?= htmlspecialchars((string) $action, ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="bh-champ-filtre">
                <label for="filtre-cible">Cible</label>
                <input type="search" id="filtre-cible" name="cible" class="form-control" maxlength="255"
                       placeholder="Rechercher une cible"
                       value="<?= htmlspecialchars($filtres['cible'], ENT_QUOTES, 'UTF-8') ?>">
            </div>
        </div>

        <div class="bh-filtres-actions">
            <button type="submit" class="btn btn-bh-primary">
                <i class="fa-solid fa-filter me-1" aria-hidden="true"></i>Filtrer
            </button>
            <input type="hidden" name="tri" value="<?= $e($tri) ?>">
            <input type="hidden" name="ordre" value="<?= $e($ordre) ?>">
            <?php if ($filtresActifs): ?>
                <a href="/admin/journal" class="btn btn-outline-secondary">
                    <i class="fa-solid fa-rotate-left me-1" aria-hidden="true"></i>Réinitialiser
                </a>
            <?php endif; ?>
        </div>
    </form>

    <?php if ($journaux === []): ?>
        <div class="bh-empty-state">
            <p class="mb-0">Aucune action sensible ne correspond aux filtres.</p>
        </div>
    <?php else: ?>
        <div class="bh-card overflow-hidden">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 bh-table">
                    <thead>
                        <tr>
                                <?php $colonneTriable('date', 'Date'); ?>
                                <?php $colonneTriable('utilisateur', 'Utilisateur'); ?>
                                <?php $colonneTriable('action', 'Action'); ?>
                                <?php $colonneTriable('cible', 'Cible'); ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($journaux as $journal): ?>
                            <tr>
                                <td><?= htmlspecialchars((string) $journal['date_action'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td>
                                    <?= htmlspecialchars((string) ($journal['utilisateur_nom'] ?? 'Système ou compte supprimé'), ENT_QUOTES, 'UTF-8') ?>
                                    <?php if ($journal['id_utilisateur'] !== null): ?>
                                        <small class="text-secondary">(#<?= (int) $journal['id_utilisateur'] ?>)</small>
                                    <?php endif; ?>
                                </td>
                                <td><?= htmlspecialchars((string) $journal['action'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars((string) $journal['cible'], ENT_QUOTES, 'UTF-8') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <?php if ($totalPages > 1): ?>
            <nav aria-label="Pagination du journal" class="mt-4">
                <ul class="pagination justify-content-center">
                    <li class="page-item<?= $currentPage <= 1 ? ' disabled' : '' ?>">
                        <?php if ($currentPage > 1): ?>
                            <a class="page-link" href="<?= $e(\app\utils\ListeUrl::build($base, $params, ['page' => $currentPage - 1])) ?>">Précédent</a>
                        <?php else: ?>
                            <span class="page-link">Précédent</span>
                        <?php endif; ?>
                    </li>
                    <li class="page-item disabled">
                        <span class="page-link">Page <?= (int) $currentPage ?> sur <?= (int) $totalPages ?></span>
                    </li>
                    <li class="page-item<?= $currentPage >= $totalPages ? ' disabled' : '' ?>">
                        <?php if ($currentPage < $totalPages): ?>
                            <a class="page-link" href="<?= $e(\app\utils\ListeUrl::build($base, $params, ['page' => $currentPage + 1])) ?>">Suivant</a>
                        <?php else: ?>
                            <span class="page-link">Suivant</span>
                        <?php endif; ?>
                    </li>
                </ul>
            </nav>
        <?php endif; ?>
    <?php endif; ?>
</section>

<?php require __DIR__ . '/../../partials/footer.php'; ?>
