<?php use app\utils\I18n; ?>
<?php
$statusLabels = [
    'draft' => I18n::t('En attente de validation'),
    'validated' => I18n::t('Validé'),
    'delivered' => I18n::t('Remis au lecteur'),
    'cancelled' => I18n::t('Annulé'),
];
?>
<section class="mt-4" aria-labelledby="historique-statuts-title">
    <h2 class="h4" id="historique-statuts-title"><?= I18n::t('Historique des statuts') ?></h2>
    <?php if ($historiqueStatuts === []): ?>
        <p><?= I18n::t('Aucun changement de statut enregistré.') ?></p>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle bh-table">
                <thead>
                    <tr>
                        <th><?= I18n::t('Date') ?></th>
                        <th><?= I18n::t('Ancien statut') ?></th>
                        <th><?= I18n::t('Nouveau statut') ?></th>
                        <th><?= I18n::t('Modifié par') ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($historiqueStatuts as $changement): ?>
                        <tr>
                            <td><?= htmlspecialchars((string) $changement['date_changement'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($statusLabels[(string) ($changement['ancien_statut'] ?? '')] ?? I18n::t('Création'), ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($statusLabels[$changement['nouveau_statut']] ?? (string) $changement['nouveau_statut'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars((string) ($changement['utilisateur_nom'] ?? 'Utilisateur supprimé'), ENT_QUOTES, 'UTF-8') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
