<?php
$pageTitle = 'BokyHub - Tableau de bord';
$statusLabels = [
    'draft' => 'En attente',
    'validated' => 'Validé',
    'delivered' => 'Remis au lecteur',
    'cancelled' => 'Annulé',
];
$statusClasses = [
    'draft' => 'bg-warning text-dark',
    'validated' => 'bg-info text-dark',
    'delivered' => 'bg-success',
    'cancelled' => 'bg-secondary',
];
require __DIR__ . '/header.php';
?>
<section class="bh-dashboard">
    <div class="bh-dashboard-entete">
        <div>
            <p class="bh-dashboard-surtitle">Vue d'ensemble</p>
            <h1>Tableau de bord</h1>
            <p class="text-muted">Période : <?= htmlspecialchars($libellePeriode, ENT_QUOTES, 'UTF-8') ?>.</p>
        </div>
        <a href="/emprunts/creer" class="btn btn-bh-primary">
            <i class="fa-solid fa-plus me-1" aria-hidden="true"></i>Nouvel emprunt
        </a>
    </div>

    <form class="bh-dashboard-periode bh-card" method="get" action="/tableau-de-bord">
        <div class="bh-dashboard-periode-choix">
            <label class="form-label" for="periode">Choisir une période</label>
            <select class="form-select" id="periode" name="periode">
                <option value="aujourdhui" <?= $periode === 'aujourdhui' ? 'selected' : '' ?>>Aujourd'hui</option>
                <option value="7-jours" <?= $periode === '7-jours' ? 'selected' : '' ?>>7 derniers jours</option>
                <option value="mois" <?= $periode === 'mois' ? 'selected' : '' ?>>Mois en cours</option>
                <option value="personnalisee" <?= $periode === 'personnalisee' ? 'selected' : '' ?>>Période personnalisée</option>
            </select>
        </div>
        <div class="bh-dashboard-periode-date">
            <label class="form-label" for="date_debut">Du</label>
            <input class="form-control" type="date" id="date_debut" name="date_debut" value="<?= htmlspecialchars($dateDebut, ENT_QUOTES, 'UTF-8') ?>">
        </div>
        <div class="bh-dashboard-periode-date">
            <label class="form-label" for="date_fin">Au</label>
            <input class="form-control" type="date" id="date_fin" name="date_fin" value="<?= htmlspecialchars($dateFin, ENT_QUOTES, 'UTF-8') ?>">
        </div>
        <button type="submit" class="btn btn-bh-primary">Appliquer</button>
    </form>

    <div class="bh-dashboard-indicateurs">
        <section class="bh-dashboard-revenue bh-card" aria-labelledby="chiffre-affaires-titre">
            <div>
                <p class="bh-dashboard-surtitle">Sur la période sélectionnée</p>
                <h2 id="chiffre-affaires-titre">Chiffre d'affaires</h2>
                <p class="text-muted mb-0">Emprunts de la période, hors annulations.</p>
            </div>
            <p class="bh-dashboard-revenue-montant">
                <?= number_format((float) $chiffreAffaires, 2, ',', ' ') ?>
                <span>MGA</span>
            </p>
        </section>

        <section class="bh-dashboard-attente bh-card" aria-labelledby="commandes-attente-titre">
            <div>
                <p class="bh-dashboard-surtitle">À traiter</p>
                <h2 id="commandes-attente-titre">Commandes en attente</h2>
                <p class="text-muted mb-0">Demandes non validées sur la période sélectionnée.</p>
            </div>
            <div class="bh-dashboard-attente-actions">
                <span class="bh-dashboard-compteur" aria-label="<?= (int) $commandesEnAttente ?> commandes en attente"><?= (int) $commandesEnAttente ?></span>
                <a href="/emprunts" class="btn btn-outline-primary">Ouvrir la liste</a>
            </div>
        </section>
    </div>

    <section class="bh-dashboard-section" aria-labelledby="emprunts-periode-titre">
        <div class="bh-dashboard-section-entete">
            <div>
                <h2 id="emprunts-periode-titre">Emprunts de la période</h2>
                <p class="text-muted mb-0">Demandes enregistrées pendant la période sélectionnée, tous statuts confondus.</p>
            </div>
            <span class="bh-dashboard-compteur"><?= count($emprunts) ?></span>
        </div>

        <?php if ($emprunts === []): ?>
            <div class="bh-empty-state">
                <div class="bh-empty-icon"><i class="fa-solid fa-book-open" aria-hidden="true"></i></div>
                <p class="mb-0">Aucun emprunt n'a été enregistré sur cette période.</p>
            </div>
        <?php else: ?>
            <div class="bh-card overflow-hidden">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 bh-table">
                        <thead>
                            <tr>
                                <th scope="col">Emprunt</th>
                                <th scope="col">Lecteur</th>
                                <th scope="col">Livres</th>
                                <th scope="col">Statut</th>
                                <th scope="col">Total (MGA)</th>
                                <th scope="col">Retour prévu</th>
                                <th scope="col"><span class="visually-hidden">Actions</span></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($emprunts as $emprunt): ?>
                                <?php
                                $status = (string) $emprunt['status'];
                                $statusLabel = $status === 'delivered' && !empty($emprunt['date_retour_reelle'])
                                    ? 'Rendu'
                                    : ($statusLabels[$status] ?? $status);
                                ?>
                                <tr>
                                    <td><a href="/emprunts/<?= (int) $emprunt['id'] ?>">#<?= (int) $emprunt['id'] ?></a></td>
                                    <td><?= htmlspecialchars((string) $emprunt['utilisateur_nom'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= (int) $emprunt['nombre_livres'] ?></td>
                                    <td><span class="badge <?= $statusClasses[$status] ?? 'bg-secondary' ?>"><?= htmlspecialchars($statusLabel, ENT_QUOTES, 'UTF-8') ?></span></td>
                                    <td><?= number_format((float) $emprunt['montant_total'], 2, ',', ' ') ?></td>
                                    <td><?= htmlspecialchars(date('d/m/Y', strtotime((string) $emprunt['date_retour_prevue'])), ENT_QUOTES, 'UTF-8') ?></td>
                                    <td class="text-nowrap">
                                        <a href="/emprunts/<?= (int) $emprunt['id'] ?>" class="btn btn-sm btn-outline-secondary" aria-label="Voir l'emprunt #<?= (int) $emprunt['id'] ?>">
                                            <i class="fa-regular fa-eye" aria-hidden="true"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>
    </section>
</section>
<?php require __DIR__ . '/footer.php'; ?>
