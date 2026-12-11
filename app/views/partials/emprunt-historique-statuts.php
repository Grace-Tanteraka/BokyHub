<?php
$statusLabels = [
    'draft' => 'En attente de validation',
    'validated' => 'Validé',
    'delivered' => 'Remis au lecteur',
    'cancelled' => 'Annulé',
];
?>
<section class="mt-4" aria-labelledby="historique-statuts-title">
    <h2 class="h4" id="historique-statuts-title">Historique des statuts</h2>
    <?php if ($historiqueStatuts === []): ?>
        <p>Aucun changement de statut enregistré.</p>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle bh-table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Ancien statut</th>
                        <th>Nouveau statut</th>
                        <th>Modifié par</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($historiqueStatuts as $changement): ?>
                        <tr>
                            <td><?= htmlspecialchars((string) $changement['date_changement'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($statusLabels[(string) ($changement['ancien_statut'] ?? '')] ?? 'Création', ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($statusLabels[$changement['nouveau_statut']] ?? (string) $changement['nouveau_statut'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars((string) ($changement['utilisateur_nom'] ?? 'Utilisateur supprimé'), ENT_QUOTES, 'UTF-8') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
