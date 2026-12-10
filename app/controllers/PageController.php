<?php

namespace app\controllers;

use app\models\EmpruntModel;
use app\utils\Flash;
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
            'aujourdhui' => [$today, $today, "Aujourd'hui"],
            '7-jours' => [$today->modify('-6 days'), $today, '7 derniers jours'],
            'mois' => [$today->modify('first day of this month'), $today, 'Mois en cours'],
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
                ? 'Le ' . date('d/m/Y', strtotime($dateDebut))
                : 'Du ' . date('d/m/Y', strtotime($dateDebut)) . ' au ' . date('d/m/Y', strtotime($dateFin));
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
        $emprunts = $empruntModel->getForPeriod($dateDebut, $dateFin);

        $this->app->render('partials/tableau-de-bord', [
            'titre' => 'Tableau de bord',
            'periode' => $periode,
            'dateDebut' => $dateDebut,
            'dateFin' => $dateFin,
            'libellePeriode' => $libellePeriode,
            'emprunts' => $emprunts,
            'chiffreAffaires' => $empruntModel->getRevenueForPeriod($dateDebut, $dateFin),
            'commandesEnAttente' => $empruntModel->countPendingForPeriod($dateDebut, $dateFin),
            'flash' => Flash::consume(),
            'nonce' => $this->app->get('csp_nonce'),
        ]);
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

    public function utilisateurs(): void  { $this->page('Gestion des utilisateurs'); }
    public function emprunts(): void      { $this->page('Emprunts'); }
    public function profil(): void        { $this->page('Mon profil'); }

    private function page(string $titre): void
    {
        $this->app->render(RoleView::path('en_construction'), [
            'titre' => $titre,
            'flash' => Flash::consume(),
            'nonce' => $this->app->get('csp_nonce'),
        ]);
    }
}