<?php
$pageTitle = "BokyHub - Emprunts";
$statusLabels = ['draft' => 'En attente', 'validated' => 'Validé', 'delivered' => 'Remis au lecteur', 'cancelled' => 'Annulé'];
$statusClasses = ['draft' => 'bg-warning text-dark', 'validated' => 'bg-info text-dark', 'delivered' => 'bg-success', 'cancelled' => 'bg-secondary'];
$statusLabel = $emprunt['status'] === 'delivered' && !empty($emprunt['date_retour_reelle']) ? 'Rendu' : ($statusLabels[$emprunt['status']] ?? (string) $emprunt['status']);
require __DIR__ . "/../../partials/header.php";
?>
<p class="mb-3"><a href="/emprunts" class="text-decoration-none">&laquo; Retour à la liste</a></p>
<div class="bh-card p-4">
    <h1>Emprunt #<?= (int) $emprunt['id'] ?></h1>
    <dl class="bh-detail-grid">
        <div class="bh-detail-item"><dt>ID</dt><dd><?= (int) $emprunt['id'] ?></dd></div>
        <div class="bh-detail-item"><dt>Utilisateur</dt><dd><?= htmlspecialchars((string) $emprunt['utilisateur_nom'], ENT_QUOTES, 'UTF-8') ?></dd></div>
        <div class="bh-detail-item"><dt>Date emprunt</dt><dd><?= htmlspecialchars((string) $emprunt['date_emprunt'], ENT_QUOTES, 'UTF-8') ?></dd></div>
        <div class="bh-detail-item"><dt>Date retour prévue</dt><dd><?= htmlspecialchars((string) $emprunt['date_retour_prevue'], ENT_QUOTES, 'UTF-8') ?></dd></div>
        <div class="bh-detail-item"><dt>Date retour réelle</dt><dd><?= htmlspecialchars((string) ($emprunt['date_retour_reelle'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></dd></div>
        <div class="bh-detail-item"><dt>Statut</dt><dd><span class="badge <?= $statusClasses[$emprunt['status']] ?? 'bg-secondary' ?>"><?= htmlspecialchars($statusLabel, ENT_QUOTES, 'UTF-8') ?></span></dd></div>
    </dl>
    <h2 class="h4 mt-4">Livres empruntés</h2>
    <div class="table-responsive">
        <table class="table table-hover align-middle bh-table">
            <thead>
                <tr><th>Exemplaire</th><th>Livre</th><th>Prix unitaire (MGA)</th></tr>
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
                    <th colspan="2" class="text-end">Total de l'emprunt</th>
                    <th><?= number_format((float) $emprunt['total_price'], 2, ',', ' ') ?> MGA</th>
                </tr>
            </tfoot>
        </table>
    </div>
    <div class="d-flex flex-wrap gap-2 mt-3">
        <?php if ($emprunt['status'] === 'draft'): ?>
            <a href="/emprunts/<?= (int) $emprunt['id'] ?>/modifier" class="btn btn-outline-primary">Modifier le brouillon</a>
            <a href="/emprunts/<?= (int) $emprunt['id'] ?>/supprimer" class="btn btn-outline-danger">Supprimer le brouillon</a>
            <form method="post" action="/emprunts/<?= (int) $emprunt['id'] ?>/statut">
                <input type="hidden" name="submission_token" value="<?= htmlspecialchars(\app\utils\Csrf::submissionToken(), ENT_QUOTES, 'UTF-8') ?>">
                <input type="hidden" name="status" value="validated">
                <button type="submit" class="btn btn-bh-primary">Valider la demande</button>
            </form>
            <form method="post" action="/emprunts/<?= (int) $emprunt['id'] ?>/statut">
                <input type="hidden" name="submission_token" value="<?= htmlspecialchars(\app\utils\Csrf::submissionToken(), ENT_QUOTES, 'UTF-8') ?>">
                <input type="hidden" name="status" value="cancelled">
                <button type="submit" class="btn btn-outline-danger">Annuler la demande</button>
            </form>
        <?php elseif ($emprunt['status'] === 'validated'): ?>
            <form method="post" action="/emprunts/<?= (int) $emprunt['id'] ?>/statut">
                <input type="hidden" name="submission_token" value="<?= htmlspecialchars(\app\utils\Csrf::submissionToken(), ENT_QUOTES, 'UTF-8') ?>">
                <input type="hidden" name="status" value="delivered">
                <button type="submit" class="btn btn-bh-primary">Confirmer la remise des livres</button>
            </form>
            <form method="post" action="/emprunts/<?= (int) $emprunt['id'] ?>/statut">
                <input type="hidden" name="submission_token" value="<?= htmlspecialchars(\app\utils\Csrf::submissionToken(), ENT_QUOTES, 'UTF-8') ?>">
                <input type="hidden" name="status" value="cancelled">
                <button type="submit" class="btn btn-outline-danger">Annuler l'emprunt</button>
            </form>
        <?php elseif ($emprunt['status'] === 'delivered' && empty($emprunt['date_retour_reelle'])): ?>
            <form method="post" action="/emprunts/<?= (int) $emprunt['id'] ?>/retour" class="d-flex flex-wrap align-items-end gap-2">
                <input type="hidden" name="submission_token" value="<?= htmlspecialchars(\app\utils\Csrf::submissionToken(), ENT_QUOTES, 'UTF-8') ?>">
                <div>
                    <label for="date_retour_reelle">Date de retour réelle (commune)</label>
                    <input type="date" id="date_retour_reelle" name="date_retour_reelle" value="<?= date('Y-m-d') ?>" required>
                </div>
                <button type="submit" class="btn btn-outline-primary">Enregistrer le retour</button>
            </form>
        <?php endif; ?>
    </div>
    <?php require __DIR__ . '/../../partials/emprunt-historique-statuts.php'; ?>
</div>
<?php require __DIR__ . "/../../partials/footer.php"; ?>
