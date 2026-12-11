<?php use app\utils\I18n; ?>
<?php
$pageTitle = 'BokyHub - ' . I18n::t('Emprunts');
require __DIR__ . '/../../partials/header.php';
?>
<h1 class="mb-4"><?= I18n::t(!empty($filtreRetard) ? 'Mes emprunts en retard' : 'Mes emprunts') ?></h1>
<?php if (!empty($filtreRetard)): ?>
    <p><?= I18n::t('Emprunts remis dont la date de retour prévue est dépassée et qui n’ont pas encore été retournés.') ?></p>
    <p><a href="/emprunts" class="btn btn-outline-secondary"><?= I18n::t('Afficher tous mes emprunts') ?></a></p>
<?php endif; ?>
<p><a href="/emprunts/creer" class="btn btn-bh-primary"><?= I18n::t('Demander un emprunt') ?></a></p>

<?php
$statusLabels = ['draft' => I18n::t('En attente'), 'validated' => I18n::t('Validé'), 'delivered' => I18n::t('Remis au lecteur'), 'cancelled' => I18n::t('Annulé')];
$statusClasses = ['draft' => 'bg-warning text-dark', 'validated' => 'bg-info text-dark', 'delivered' => 'bg-success', 'cancelled' => 'bg-secondary'];
?>

<?php if (empty($emprunts)): ?>
    <div class="bh-empty-state">
        <div class="bh-empty-icon"><i class="fa-solid fa-box-open" aria-hidden="true"></i></div>
        <p><?= I18n::t('Aucun emprunt enregistré pour le moment.') ?></p>
    </div>
<?php else: ?>
    <div class="bh-card overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 bh-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th><?= I18n::t('Nombre de livres') ?></th>
                        <th><?= I18n::t('Statut') ?></th>
                        <th><?= I18n::t('Total de l’emprunt (MGA)') ?></th>
                        <th><?= I18n::t('Date emprunt') ?></th>
                        <th><?= I18n::t('Retour prévu') ?></th>
                        <th><?= I18n::t('Retour réel') ?></th>
                        <th><?= I18n::t('Détail') ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($emprunts as $em): ?>
                        <tr>
                            <?php $statusLabel = $em['status'] === 'delivered' && !empty($em['date_retour_reelle']) ? I18n::t('Rendu') : ($statusLabels[$em['status']] ?? (string) $em['status']); ?>
                            <td><?= (int) $em['id'] ?></td>
                            <td><?= (int) $em['nombre_livres'] ?></td>
                            <td><span class="badge <?= $statusClasses[$em['status']] ?? 'bg-secondary' ?>"><?= htmlspecialchars($statusLabel, ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td><?= number_format((float) $em['montant_total'], 2, ',', ' ') ?></td>
                            <td><?= htmlspecialchars((string) $em['date_emprunt'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars((string) $em['date_retour_prevue'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars((string) ($em['date_retour_reelle'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></td>
                            <td>
                                <a href="/emprunts/<?= (int) $em['id'] ?>" class="btn btn-sm btn-outline-secondary" title="<?= I18n::t('Détail') ?>">
                                    <i class="fa-solid fa-eye" aria-hidden="true"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>

<?php if ($totalPages > 1): ?>
    <nav class="mt-4" aria-label="Pagination des emprunts">
        <ul class="pagination justify-content-center">
            <?php for ($page = 1; $page <= $totalPages; $page++): ?>
                <?php $query = http_build_query(array_filter(['page' => $page, 'retard' => !empty($filtreRetard) ? '1' : null])); ?>
                <li class="page-item <?= $page === $currentPage ? 'active' : '' ?>">
                    <a class="page-link" href="/emprunts?<?= htmlspecialchars($query, ENT_QUOTES, 'UTF-8') ?>"><?= $page ?></a>
                </li>
            <?php endfor; ?>
        </ul>
    </nav>
<?php endif; ?>

<?php require __DIR__ . '/../../partials/footer.php'; ?>
