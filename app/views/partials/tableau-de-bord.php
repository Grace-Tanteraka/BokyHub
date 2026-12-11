<?php use app\utils\I18n; ?>
<?php
$pageTitle = I18n::t('BokyHub - Tableau de bord');
$statusLabels = [
    'draft' => I18n::t('En attente'),
    'validated' => I18n::t('Validé'),
    'delivered' => I18n::t('Remis au lecteur'),
    'cancelled' => I18n::t('Annulé'),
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
            <p class="bh-dashboard-surtitle"><?= I18n::t('Vue d’ensemble') ?></p>
            <h1><?= I18n::t('Tableau de bord') ?></h1>
            <p class="text-muted"><?= I18n::t('Période :') ?> <?= htmlspecialchars($libellePeriode, ENT_QUOTES, 'UTF-8') ?>.</p>
        </div>
        <a href="/emprunts/creer" class="btn btn-bh-primary">
            <i class="fa-solid fa-plus me-1" aria-hidden="true"></i><?= I18n::t('Nouvel emprunt') ?>
        </a>
    </div>

    <form class="bh-card bh-filtres" method="get" action="/tableau-de-bord">
        <div class="bh-filtres-grille bh-filtres-grille-compact">
            <div class="bh-champ-filtre bh-champ-large">
                <label for="periode"><?= I18n::t('Période') ?></label>
                <select class="form-select" id="periode" name="periode">
                    <option value="aujourdhui" <?= $periode === 'aujourdhui' ? 'selected' : '' ?>><?= I18n::t('Aujourd’hui') ?></option>
                    <option value="7-jours" <?= $periode === '7-jours' ? 'selected' : '' ?>><?= I18n::t('7 derniers jours') ?></option>
                    <option value="mois" <?= $periode === 'mois' ? 'selected' : '' ?>><?= I18n::t('Mois en cours') ?></option>
                    <option value="personnalisee" <?= $periode === 'personnalisee' ? 'selected' : '' ?>><?= I18n::t('Période personnalisée') ?></option>
                </select>
            </div>
            <div class="bh-champ-filtre">
                <label for="date_debut"><?= I18n::t('Du') ?></label>
                <input class="form-control" type="date" id="date_debut" name="date_debut" value="<?= htmlspecialchars($dateDebut, ENT_QUOTES, 'UTF-8') ?>">
            </div>
            <div class="bh-champ-filtre">
                <label for="date_fin"><?= I18n::t('Au') ?></label>
                <input class="form-control" type="date" id="date_fin" name="date_fin" value="<?= htmlspecialchars($dateFin, ENT_QUOTES, 'UTF-8') ?>">
            </div>
        </div>
        <div class="bh-filtres-actions">
            <button type="submit" class="btn btn-bh-primary">
                <i class="fa-solid fa-filter me-1" aria-hidden="true"></i><?= I18n::t('Filtrer') ?>
            </button>
        </div>
    </form>

    <div class="bh-dashboard-indicateurs">
        <section class="bh-dashboard-revenue bh-card" aria-labelledby="chiffre-affaires-titre">
            <div>
                <p class="bh-dashboard-surtitle"><?= I18n::t('Sur la période sélectionnée') ?></p>
                <h2 id="chiffre-affaires-titre"><?= I18n::t('Chiffre d’affaires') ?></h2>
                <p class="text-muted mb-0"><?= I18n::t('Emprunts de la période, hors annulations.') ?></p>
            </div>
            <p class="bh-dashboard-revenue-montant">
                <?= number_format((float) $chiffreAffaires, 2, ',', ' ') ?>
                <span>MGA</span>
            </p>
        </section>

        <section class="bh-dashboard-attente bh-card" aria-labelledby="commandes-attente-titre">
            <div>
                <p class="bh-dashboard-surtitle"><?= I18n::t('À traiter') ?></p>
                <h2 id="commandes-attente-titre"><?= I18n::t('Commandes en attente') ?></h2>
                <p class="text-muted mb-0"><?= I18n::t('Demandes non validées sur la période sélectionnée.') ?></p>
            </div>
            <div class="bh-dashboard-attente-actions">
                <span class="bh-dashboard-compteur" aria-label="<?= sprintf(I18n::t('%d commandes en attente'), (int) $commandesEnAttente) ?>"><?= (int) $commandesEnAttente ?></span>
                <a href="/emprunts" class="btn btn-outline-primary"><?= I18n::t('Ouvrir la liste') ?></a>
            </div>
        </section>

        <section class="bh-dashboard-attente bh-card" aria-labelledby="stock-bas-titre">
            <div>
                <p class="bh-dashboard-surtitle"><i class="fa-solid fa-triangle-exclamation me-1" aria-hidden="true"></i><?= I18n::t('Stock à surveiller') ?></p>
                <h2 id="stock-bas-titre"><?= I18n::t('Livres sous leur seuil') ?></h2>
                <p class="text-muted mb-0"><?= I18n::t('Exemplaires disponibles inférieurs ou égaux au seuil configuré. Les livres sans seuil ne sont pas comptés.') ?></p>
            </div>
            <div class="bh-dashboard-attente-actions">
                <span class="bh-dashboard-compteur" aria-label="<?= sprintf(I18n::t('%d livres sous leur seuil'), (int) $livresStockBas) ?>"><?= (int) $livresStockBas ?></span>
                <a href="/livres?stock_bas=1" class="btn btn-outline-primary"><?= I18n::t('Voir les livres') ?></a>
            </div>
        </section>

        <section class="bh-dashboard-attente bh-card" aria-labelledby="emprunts-retard-titre">
            <div>
                <p class="bh-dashboard-surtitle"><i class="fa-solid fa-clock me-1" aria-hidden="true"></i><?= I18n::t('Retour attendu') ?></p>
                <h2 id="emprunts-retard-titre"><?= I18n::t('Emprunts en retard') ?></h2>
                <p class="text-muted mb-0"><?= I18n::t('Emprunts remis, non retournés, dont la date prévue est passée.') ?></p>
            </div>
            <div class="bh-dashboard-attente-actions">
                <span class="bh-dashboard-compteur" aria-label="<?= sprintf(I18n::t('%d emprunts en retard'), (int) $empruntsEnRetard) ?>"><?= (int) $empruntsEnRetard ?></span>
                <a href="/emprunts?retard=1" class="btn btn-outline-primary"><?= I18n::t('Voir les emprunts') ?></a>
            </div>
        </section>
    </div>

    <section class="bh-dashboard-section" aria-labelledby="graphique-ca-titre">
        <div>
            <h2 id="graphique-ca-titre"><?= I18n::t('Évolution du chiffre d’affaires') ?></h2>
            <p class="text-muted mb-0"><?= I18n::t('Courbe des montants par date; les périodes longues sont regroupées en 31 intervalles maximum.') ?></p>
        </div>
        <?php if ($graphiqueChiffreAffaires === []): ?>
            <div class="bh-empty-state">
                <p class="mb-0"><?= I18n::t('Aucune donnée de chiffre d’affaires sur cette période.') ?></p>
            </div>
        <?php else: ?>
            <?php
            $largeurGraphique = 900;
            $hauteurGraphique = 320;
            $margeGauche = 88;
            $margeDroite = 20;
            $margeHaute = 20;
            $margeBasse = 50;
            $largeurTrace = $largeurGraphique - $margeGauche - $margeDroite;
            $hauteurTrace = $hauteurGraphique - $margeHaute - $margeBasse;
            $nombrePoints = count($graphiqueChiffreAffaires);
            $montantMax = max(array_column($graphiqueChiffreAffaires, 'montant'));
            $echelleMax = $montantMax > 0 ? $montantMax : 1;
            $intervalleEtiquettes = max(1, (int) ceil($nombrePoints / 6));
            $coordonnees = [];

            foreach ($graphiqueChiffreAffaires as $index => $point) {
                $x = $nombrePoints === 1
                    ? $margeGauche + ($largeurTrace / 2)
                    : $margeGauche + ($index / ($nombrePoints - 1)) * $largeurTrace;
                $y = $margeHaute + $hauteurTrace - ((float) $point['montant'] / $echelleMax) * $hauteurTrace;
                $coordonnees[] = [
                    'x' => number_format($x, 2, '.', ''),
                    'y' => number_format($y, 2, '.', ''),
                    'point' => $point,
                ];
            }

            $cheminGraphique = 'M ' . $coordonnees[0]['x'] . ' ' . $coordonnees[0]['y'];
            foreach (array_slice($coordonnees, 1) as $coord):
                $cheminGraphique .= ' L ' . $coord['x'] . ' ' . $coord['y'];
            endforeach;
            ?>
            <div class="bh-card bh-dashboard-chart">
                <div class="bh-dashboard-chart-scroll">
                    <svg viewBox="0 0 <?= $largeurGraphique ?> <?= $hauteurGraphique ?>" role="img" aria-labelledby="graphique-ca-svg-titre graphique-ca-svg-description">
                        <title id="graphique-ca-svg-titre"><?= I18n::t('Chiffre d’affaires au cours de la période sélectionnée') ?></title>
                        <desc id="graphique-ca-svg-description"><?= sprintf(I18n::t('Courbe sur %d intervalle(s). Les montants sont exprimés en ariary.'), $nombrePoints) ?></desc>
                        <?php for ($graduation = 0; $graduation <= 4; $graduation++):
                            $y = $margeHaute + ($hauteurTrace * $graduation / 4);
                            $montantGraduation = $echelleMax * (4 - $graduation) / 4;
                            ?>
                            <line x1="<?= $margeGauche ?>" y1="<?= number_format($y, 2, '.', '') ?>" x2="<?= $largeurGraphique - $margeDroite ?>" y2="<?= number_format($y, 2, '.', '') ?>" class="bh-chart-grille"></line>
                            <text x="<?= $margeGauche - 10 ?>" y="<?= number_format($y + 5, 2, '.', '') ?>" text-anchor="end" class="bh-chart-axe"><?= number_format($montantGraduation, $montantMax < 100 ? 2 : 0, ',', ' ') ?></text>
                        <?php endfor; ?>
                        <path d="<?= htmlspecialchars($cheminGraphique, ENT_QUOTES, 'UTF-8') ?>" class="bh-chart-ligne"></path>
                        <?php foreach ($coordonnees as $index => $coord):
                            $point = $coord['point'];
                            ?>
                            <circle cx="<?= $coord['x'] ?>" cy="<?= $coord['y'] ?>" r="4.5" class="bh-chart-point">
                                <title><?= htmlspecialchars($point['libelle'] . ' : ' . number_format((float) $point['montant'], 2, ',', ' ') . ' MGA', ENT_QUOTES, 'UTF-8') ?></title>
                            </circle>
                            <?php if ($index % $intervalleEtiquettes === 0 || $index === $nombrePoints - 1):
                                $ancre = $index === 0 ? 'start' : ($index === $nombrePoints - 1 ? 'end' : 'middle');
                                ?>
                                <text x="<?= $coord['x'] ?>" y="<?= $hauteurGraphique - 14 ?>" text-anchor="<?= $ancre ?>" class="bh-chart-axe"><?= htmlspecialchars($point['etiquette'], ENT_QUOTES, 'UTF-8') ?></text>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </svg>
                </div>
            </div>
        <?php endif; ?>
    </section>

    <section class="bh-dashboard-section" aria-labelledby="emprunts-periode-titre">
        <div class="bh-dashboard-section-entete">
            <div>
                <h2 id="emprunts-periode-titre"><?= I18n::t('Emprunts de la période') ?></h2>
                <p class="text-muted mb-0"><?= I18n::t('Demandes enregistrées pendant la période sélectionnée, tous statuts confondus.') ?></p>
            </div>
            <span class="bh-dashboard-compteur"><?= count($emprunts) ?></span>
        </div>

        <?php if ($emprunts === []): ?>
            <div class="bh-empty-state">
                <div class="bh-empty-icon"><i class="fa-solid fa-book-open" aria-hidden="true"></i></div>
                <p class="mb-0"><?= I18n::t('Aucun emprunt n’a été enregistré sur cette période.') ?></p>
            </div>
        <?php else: ?>
            <div class="bh-card overflow-hidden">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 bh-table">
                        <thead>
                            <tr>
                                <th scope="col"><?= I18n::t('Emprunts') ?></th>
                                <th scope="col"><?= I18n::t('Lecteur') ?></th>
                                <th scope="col"><?= I18n::t('Livres') ?></th>
                                <th scope="col"><?= I18n::t('Statut') ?></th>
                                <th scope="col"><?= I18n::t('Total (MGA)') ?></th>
                                <th scope="col"><?= I18n::t('Retour prévu') ?></th>
                                <th scope="col"><span class="visually-hidden">Actions</span></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($emprunts as $emprunt): ?>
                                <?php
                                $status = (string) $emprunt['status'];
                                $statusLabel = $status === 'delivered' && !empty($emprunt['date_retour_reelle'])
                                    ? I18n::t('Rendu')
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
                                        <a href="/emprunts/<?= (int) $emprunt['id'] ?>" class="btn btn-sm btn-outline-secondary" aria-label="<?= I18n::t('Voir l’emprunt') ?> #<?= (int) $emprunt['id'] ?>">
                                            <i class="fa-regular fa-eye" aria-hidden="true"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <th scope="row" colspan="4"><?= I18n::t('Emprunts affichés') ?></th>
                                <td colspan="3"><?= count($emprunts) ?></td>
                            </tr>
                            <tr>
                                <th scope="row" colspan="4"><?= I18n::t('Demandes en attente') ?></th>
                                <td colspan="3"><?= (int) $commandesEnAttente ?></td>
                            </tr>
                            <tr>
                                <th scope="row" colspan="4"><?= I18n::t('Chiffre d’affaires (hors annulations)') ?></th>
                                <td><?= number_format((float) $chiffreAffaires, 2, ',', ' ') ?></td>
                                <td colspan="2"></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        <?php endif; ?>
    </section>
</section>
<?php require __DIR__ . '/footer.php'; ?>
