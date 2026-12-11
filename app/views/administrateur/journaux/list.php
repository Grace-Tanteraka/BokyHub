<?php
$pageTitle = "BokyHub - Journaux";
require __DIR__ . "/../../partials/header.php";
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="mb-0">Liste des journaux</h1>
</div>

    <?php if (empty($journaux)): ?>
        <div class="bh-empty-state">
            <div class="bh-empty-icon"><i class="fa-solid fa-box-open" aria-hidden="true"></i></div>
            <p class="mb-3">Aucune entrée enregistrée pour le moment.</p>
        </div>
    <?php else: ?>
        <div class="bh-card overflow-hidden"><div class="table-responsive"><table class="table table-hover align-middle mb-0 bh-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Utilisateur</th>
                    <th>Action</th>
                    <th>Cible</th>
                    <th>Date</th>
                    <th>Détail</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($journaux as $j): ?>
                    <tr>
                        <td><?= (int) $j['id'] ?></td>
                        <td><?= htmlspecialchars((string) ($j['utilisateur_nom'] ?? 'Système'), ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string) $j['action'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string) $j['cible'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string) $j['date_action'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td>
                            <a href="/journaux/<?= (int) $j['id'] ?>" class="btn btn-sm btn-outline-secondary" title="Détail"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg></a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table></div></div>
    <?php endif; ?>
<?php require __DIR__ . "/../../partials/footer.php"; ?>
