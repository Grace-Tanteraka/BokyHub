<?php
$pageTitle = "BokyHub - Exemplaires";
require __DIR__ . "/../../partials/header.php";
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="mb-0">Liste des exemplaires</h1>
    <a href="/exemplaires/creer" class="btn btn-bh-primary"><svg class="me-1" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>Ajouter un exemplaire</a>
</div>

    <?php if (empty($exemplaires)): ?>
        <div class="bh-empty-state">
            <div class="bh-empty-icon"><i class="fa-solid fa-box-open" aria-hidden="true"></i></div>
            <p class="mb-3">Aucun exemplaire enregistré pour le moment.</p>
            <a href="/exemplaires/creer" class="btn btn-bh-primary">Ajouter un exemplaire</a>
        </div>
    <?php else: ?>
        <div class="bh-card overflow-hidden"><div class="table-responsive"><table class="table table-hover align-middle mb-0 bh-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Code</th>
                    <th>Livre</th>
                    <th>Prix (MGA)</th>
                    <th>État</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($exemplaires as $ex): ?>
                    <tr>
                        <td><?= (int) $ex['id'] ?></td>
                        <td><?= htmlspecialchars((string) $ex['code'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string) $ex['livre_titre'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= number_format((float) $ex['livre_prix'], 2, ',', ' ') ?></td>
                        <td><?= htmlspecialchars((string) $ex['etat_nom'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td>
                            <a href="/exemplaires/<?= (int) $ex['id'] ?>" class="btn btn-sm btn-outline-secondary" title="Détail"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg></a> <a href="/exemplaires/<?= (int) $ex['id'] ?>/modifier" class="btn btn-sm btn-outline-primary" title="Modifier"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg></a> <a href="/exemplaires/<?= (int) $ex['id'] ?>/supprimer" class="btn btn-sm btn-outline-danger" title="Supprimer"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg></a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table></div></div>
    <?php endif; ?>
<?php require __DIR__ . "/../../partials/footer.php"; ?>
