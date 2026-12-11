<?php
$pageTitle = "BokyHub - Emprunts";
$statusLabels = ['draft' => 'En attente', 'validated' => 'Validé', 'delivered' => 'Remis au lecteur', 'cancelled' => 'Annulé'];
$statusClasses = ['draft' => 'bg-warning text-dark', 'validated' => 'bg-info text-dark', 'delivered' => 'bg-success', 'cancelled' => 'bg-secondary'];
require __DIR__ . "/../../partials/header.php";
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="mb-0"><?= !empty($filtreRetard) ? 'Emprunts en retard' : 'Liste des emprunts' ?></h1>
    <a href="/emprunts/creer" class="btn btn-bh-primary"><svg class="me-1" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>Ajouter un emprunt</a>
</div>
<?php if (!empty($filtreRetard)): ?>
    <p>Emprunts remis dont la date de retour prévue est dépassée et qui n’ont pas encore été retournés.</p>
    <p><a href="/emprunts" class="btn btn-outline-secondary">Afficher tous les emprunts</a></p>
<?php endif; ?>

    <?php if (empty($emprunts)): ?>
        <div class="bh-empty-state">
            <div class="bh-empty-icon"><i class="fa-solid fa-box-open" aria-hidden="true"></i></div>
            <p class="mb-3">Aucun emprunt enregistré pour le moment.</p>
            <a href="/emprunts/creer" class="btn btn-bh-primary">Créer un emprunt</a>
        </div>
    <?php else: ?>
        <div class="bh-card overflow-hidden"><div class="table-responsive"><table class="table table-hover align-middle mb-0 bh-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre de livres</th>
                    <th>Utilisateur</th>
                    <th>Statut</th>
                    <th>Total de l'emprunt (MGA)</th>
                    <th>Date emprunt</th>
                    <th>Retour prévu</th>
                    <th>Retour réel</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($emprunts as $em): ?>
                    <tr>
                        <?php $statusLabel = $em['status'] === 'delivered' && !empty($em['date_retour_reelle']) ? 'Rendu' : ($statusLabels[$em['status']] ?? (string) $em['status']); ?>
                        <td><?= (int) $em['id'] ?></td>
                        <td><?= (int) $em['nombre_livres'] ?></td>
                        <td><?= htmlspecialchars((string) $em['utilisateur_nom'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><span class="badge <?= $statusClasses[$em['status']] ?? 'bg-secondary' ?>"><?= htmlspecialchars($statusLabel, ENT_QUOTES, 'UTF-8') ?></span></td>
                        <td><?= number_format((float) $em['montant_total'], 2, ',', ' ') ?></td>
                        <td><?= htmlspecialchars((string) $em['date_emprunt'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string) $em['date_retour_prevue'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string) ($em['date_retour_reelle'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></td>
                        <td>
                            <a href="/emprunts/<?= (int) $em['id'] ?>" class="btn btn-sm btn-outline-secondary" title="Détail"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg></a>
                            <?php if ($em['status'] === 'draft'): ?>
                                <a href="/emprunts/<?= (int) $em['id'] ?>/modifier" class="btn btn-sm btn-outline-primary" title="Modifier"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg></a>
                                <a href="/emprunts/<?= (int) $em['id'] ?>/supprimer" class="btn btn-sm btn-outline-danger" title="Supprimer"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg></a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table></div></div>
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
<?php require __DIR__ . "/../../partials/footer.php"; ?>
