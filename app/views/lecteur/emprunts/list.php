<?php
$pageTitle = 'BokyHub - Emprunts';
require __DIR__ . '/../../partials/header.php';
?>
<h1 class="mb-4">Mes emprunts</h1>

<?php if (empty($emprunts)): ?>
    <div class="bh-empty-state">
        <div class="bh-empty-icon"><i class="fa-solid fa-box-open" aria-hidden="true"></i></div>
        <p>Aucun emprunt enregistré pour le moment.</p>
    </div>
<?php else: ?>
    <div class="bh-card overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 bh-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Exemplaire</th>
                        <th>Utilisateur</th>
                        <th>Prix unitaire (MGA)</th>
                        <th>Date emprunt</th>
                        <th>Retour prévu</th>
                        <th>Retour réel</th>
                        <th>Détail</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($emprunts as $em): ?>
                        <tr>
                            <td><?= (int) $em['id'] ?></td>
                            <td><?= htmlspecialchars((string) $em['exemplaire_code'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars((string) $em['utilisateur_nom'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= number_format((float) $em['unit_price'], 2, ',', ' ') ?></td>
                            <td><?= htmlspecialchars((string) $em['date_emprunt'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars((string) $em['date_retour_prevue'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars((string) ($em['date_retour_reelle'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></td>
                            <td>
                                <a href="/emprunts/<?= (int) $em['id'] ?>" class="btn btn-sm btn-outline-secondary" title="Détail">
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

<?php require __DIR__ . '/../../partials/footer.php'; ?>
