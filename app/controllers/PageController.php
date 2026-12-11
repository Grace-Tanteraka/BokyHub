<?php

namespace app\controllers;

use app\models\EmpruntModel;
use app\models\LivreModel;
use app\utils\Flash;
use app\utils\I18n;
use app\utils\RoleView;
use flight\Engine;

/**
 * PAGES PROVISOIRES : elles servent à tester la protection des routes.
 * Remplacez chaque méthode par le vrai contrôleur au fur et à mesure
 * (garder la protection dans routes.php).
 */
class PageController
{
    protected Engine $app;

    public function __construct($app)
    {
        $this->app = $app;
    }

    public function tableauDeBord(): void
    {
        $requete = $this->app->request()->query->getData();
        $requete = is_array($requete) ? $requete : [];
        $today = new \DateTimeImmutable('today');
        if (array_key_exists('periode', $requete) && !is_scalar($requete['periode'])) {
            Flash::set('erreur', 'La période sélectionnée est invalide.');
            $this->app->redirect('/tableau-de-bord');
            return;
        }
        $periode = isset($requete['periode']) ? trim((string) $requete['periode']) : 'aujourdhui';

        $presets = [
            'aujourdhui' => [$today, $today, I18n::t('Aujourd’hui')],
            '7-jours' => [$today->modify('-6 days'), $today, I18n::t('7 derniers jours')],
            'mois' => [$today->modify('first day of this month'), $today, I18n::t('Mois en cours')],
        ];

        if ($periode === 'personnalisee') {
            $dateDebut = $this->dateValide($requete['date_debut'] ?? null);
            $dateFin = $this->dateValide($requete['date_fin'] ?? null);
            if ($dateDebut === null || $dateFin === null || $dateDebut > $dateFin) {
                Flash::set('erreur', 'Veuillez saisir une période valide, avec une date de début antérieure ou égale à la date de fin.');
                $this->app->redirect('/tableau-de-bord');
                return;
            }

            $libellePeriode = $dateDebut === $dateFin
                ? I18n::t('Le ') . date('d/m/Y', strtotime($dateDebut))
                : I18n::t('Du ') . date('d/m/Y', strtotime($dateDebut)) . I18n::t(' au ') . date('d/m/Y', strtotime($dateFin));
        } elseif (isset($presets[$periode])) {
            [$debut, $fin, $libellePeriode] = $presets[$periode];
            $dateDebut = $debut->format('Y-m-d');
            $dateFin = $fin->format('Y-m-d');
        } else {
            Flash::set('erreur', 'La période sélectionnée est invalide.');
            $this->app->redirect('/tableau-de-bord');
            return;
        }

        $empruntModel = new EmpruntModel($this->app->db());
        $livreModel = new LivreModel($this->app->db());
        $emprunts = $empruntModel->getForPeriod($dateDebut, $dateFin);
        $indicateurs = $this->calculerIndicateurs($emprunts);
        $graphiqueChiffreAffaires = $indicateurs['revenusParDate'] === []
            ? []
            : $this->preparerGraphiqueChiffreAffaires(
                $dateDebut,
                $dateFin,
                $indicateurs['revenusParDate']
            );

        $this->app->render('partials/tableau-de-bord', [
            'titre' => 'Tableau de bord',
            'periode' => $periode,
            'dateDebut' => $dateDebut,
            'dateFin' => $dateFin,
            'libellePeriode' => $libellePeriode,
            'emprunts' => $emprunts,
            'chiffreAffaires' => $indicateurs['chiffreAffaires'],
            'commandesEnAttente' => $indicateurs['commandesEnAttente'],
            'livresStockBas' => $livreModel->countLowStock(),
            'empruntsEnRetard' => $empruntModel->countOverdue(),
            'graphiqueChiffreAffaires' => $graphiqueChiffreAffaires,
            'flash' => Flash::consume(),
            'nonce' => $this->app->get('csp_nonce'),
        ]);
    }

    /**
     * @param array<int, array<string, mixed>> $emprunts
     * @return array{chiffreAffaires: float, commandesEnAttente: int, revenusParDate: array<string, int>}
     */
    private function calculerIndicateurs(array $emprunts): array
    {
        $chiffreAffairesCentimes = 0;
        $commandesEnAttente = 0;
        $revenusParDate = [];

        foreach ($emprunts as $emprunt) {
            $status = (string) $emprunt['status'];
            if ($status === EmpruntModel::STATUS_DRAFT) {
                $commandesEnAttente++;
            }
            if ($status === EmpruntModel::STATUS_CANCELLED) {
                continue;
            }

            $montantCentimes = (int) round((float) $emprunt['montant_total'] * 100);
            $chiffreAffairesCentimes += $montantCentimes;
            $dateEmprunt = (string) $emprunt['date_emprunt'];
            $revenusParDate[$dateEmprunt] = ($revenusParDate[$dateEmprunt] ?? 0) + $montantCentimes;
        }

        ksort($revenusParDate);

        return [
            'chiffreAffaires' => (float) ($chiffreAffairesCentimes / 100),
            'commandesEnAttente' => $commandesEnAttente,
            'revenusParDate' => $revenusParDate,
        ];
    }

    private function dateValide($valeur): ?string
    {
        if (!is_scalar($valeur)) {
            return null;
        }

        $date = trim((string) $valeur);
        $dateParsee = \DateTimeImmutable::createFromFormat('!Y-m-d', $date);
        $erreurs = \DateTimeImmutable::getLastErrors();

        return $dateParsee !== false
            && $dateParsee->format('Y-m-d') === $date
            && ($erreurs === false || ($erreurs['warning_count'] === 0 && $erreurs['error_count'] === 0))
                ? $date
                : null;
    }

    /**
     * @param array<string, int> $revenusParDate Montants journaliers en centimes
     * @return array<int, array{libelle: string, etiquette: string, montant: float}>
     */
    private function preparerGraphiqueChiffreAffaires(
        string $dateDebut,
        string $dateFin,
        array $revenusParDate
    ): array {
        $debut = new \DateTimeImmutable($dateDebut);
        $fin = new \DateTimeImmutable($dateFin);
        $nombreJours = (int) $debut->diff($fin)->days + 1;
        $joursParPoint = max(1, (int) ceil($nombreJours / 31));
        $nombrePoints = (int) ceil($nombreJours / $joursParPoint);
        $montantsCentimes = array_fill(0, $nombrePoints, 0);

        foreach ($revenusParDate as $dateEmprunt => $montantCentimes) {
            $date = new \DateTimeImmutable($dateEmprunt);
            $index = intdiv((int) $debut->diff($date)->days, $joursParPoint);
            if (isset($montantsCentimes[$index])) {
                $montantsCentimes[$index] += $montantCentimes;
            }
        }

        $points = [];
        for ($index = 0; $index < $nombrePoints; $index++) {
            $offset = $index * $joursParPoint;
            $debutPoint = $debut->modify('+' . $offset . ' days');
            $finOffset = min($nombreJours - 1, $offset + $joursParPoint - 1);
            $finPoint = $debut->modify('+' . $finOffset . ' days');
            $libelle = $debutPoint->format('d/m/Y');
            if ($debutPoint != $finPoint) {
                $libelle .= ' au ' . $finPoint->format('d/m/Y');
            }

            $points[] = [
                'libelle' => $libelle,
                'etiquette' => ($finOffset - $offset + 1) > 31
                    ? $debutPoint->format('m/Y')
                    : $debutPoint->format('d/m'),
                'montant' => (float) ($montantsCentimes[$index] / 100),
            ];
        }

        return $points;
    }


    public function utilisateurs(): void  { $this->page('Gestion des utilisateurs'); }
    public function emprunts(): void      { $this->page('Emprunts'); }

    private function page(string $titre): void
    {
        $this->app->render(RoleView::path('en_construction'), [
            'titre' => $titre,
            'flash' => Flash::consume(),
            'nonce' => $this->app->get('csp_nonce'),
        ]);
    }
}