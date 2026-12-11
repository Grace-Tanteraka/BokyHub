<?php use app\utils\I18n; ?>
<?php
$pageTitle = 'BokyHub - ' . I18n::t('Emprunts');
$statusLabels = ['draft' => I18n::t('En attente de validation'), 'validated' => I18n::t('Validé'), 'delivered' => I18n::t('Remis au lecteur'), 'cancelled' => I18n::t('Annulé')];
$statusClasses = ['draft' => 'bg-warning text-dark', 'validated' => 'bg-info text-dark', 'delivered' => 'bg-success', 'cancelled' => 'bg-secondary'];
$statusLabel = $emprunt['status'] === 'delivered' && !empty($emprunt['date_retour_reelle']) ? I18n::t('Rendu') : ($statusLabels[$emprunt['status']] ?? (string) $emprunt['status']);
require __DIR__ . '/../../partials/header.php';
?>
<p class="mb-3"><a href="/emprunts" class="text-decoration-none">&laquo; <?= I18n::t('Retour à la liste') ?></a></p>
<div class="bh-card p-4">
    <h1><?= I18n::t('Emprunt #') ?><?= (int) $emprunt['id'] ?></h1>
    <dl class="bh-detail-grid">
        <div class="bh-detail-item"><dt><?= I18n::t('Utilisateur') ?></dt><dd><?= htmlspecialchars((string) $emprunt['utilisateur_nom'], ENT_QUOTES, 'UTF-8') ?></dd></div>
        <div class="bh-detail-item"><dt><?= I18n::t('Date emprunt') ?></dt><dd><?= htmlspecialchars((string) $emprunt['date_emprunt'], ENT_QUOTES, 'UTF-8') ?></dd></div>
        <div class="bh-detail-item"><dt><?= I18n::t('Date retour prévue') ?></dt><dd><?= htmlspecialchars((string) $emprunt['date_retour_prevue'], ENT_QUOTES, 'UTF-8') ?></dd></div>
        <div class="bh-detail-item"><dt><?= I18n::t('Date retour réelle') ?></dt><dd><?= htmlspecialchars((string) ($emprunt['date_retour_reelle'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></dd></div>
        <div class="bh-detail-item"><dt><?= I18n::t('Statut') ?></dt><dd><span class="badge <?= $statusClasses[$emprunt['status']] ?? 'bg-secondary' ?>"><?= htmlspecialchars($statusLabel, ENT_QUOTES, 'UTF-8') ?></span></dd></div>
    </dl>
    <h2 class="h4 mt-4"><?= I18n::t('Livres empruntés') ?></h2>
    <div class="table-responsive">
        <table class="table table-hover align-middle bh-table">
            <thead>
                <tr><th><?= I18n::t('Exemplaire') ?></th><th><?= I18n::t('Livre') ?></th><th><?= I18n::t('Prix unitaire (MGA)') ?></th></tr>
            </thead>
            <tbody>
                <?php foreach ($details as $detail): ?>
                    <tr>
                        <td><?= htmlspecialchars((string) $detail['exemplaire_code'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string) $detail['livre_titre'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= number_format((float) $detail['unit_price'], 2, ',', ' ') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="2" class="text-end"><?= I18n::t("Total de l'emprunt") ?></th>
                    <th><?= number_format((float) $emprunt['total_price'], 2, ',', ' ') ?> MGA</th>
                </tr>
            </tfoot>
        </table>
    </div>
    <?php require __DIR__ . '/../../partials/emprunt-historique-statuts.php'; ?>
</div>
<?php require __DIR__ . '/../../partials/footer.php'; ?>
