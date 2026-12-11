<?php

namespace app\controllers;

use app\utils\RoleView;

use flight\Engine;
use app\models\JournalModel;

class JournalController
{
    protected Engine $app;
    protected JournalModel $journalModel;

    public function __construct($app)
    {
        $this->app = $app;
        $this->journalModel = new JournalModel($app->db());
    }

    public function listJournaux($page = 1, $limit = 10): void
    {
        $page = max(1, (int) $page);
        $limit = max(1, (int) $limit);
        $offset = ($page - 1) * $limit;

        $journaux = $this->journalModel->getPaginated($limit, $offset);
        $total = $this->journalModel->countAll();
        $totalPages = ceil($total / $limit);

        $this->app->render(RoleView::path('journaux/list'), [
            'journaux' => $journaux,
            'currentPage' => $page,
            'totalPages' => $totalPages,
        ]);
    }

    public function listAudit(): void
    {
        $requete = $this->app->request()->query->getData();
        $requete = is_array($requete) ? $requete : [];
        $erreurs = [];

        $action = $requete['action'] ?? '';
        if (!is_string($action)) {
            $erreurs['action'] = "Le filtre d'action n'est pas valide.";
            $action = '';
        } else {
            $action = trim($action);
            if (mb_strlen($action) > 100) {
                $erreurs['action'] = "Le filtre d'action est trop long.";
                $action = '';
            }
        }

        $cible = $requete['cible'] ?? '';
        if (!is_string($cible)) {
            $erreurs['cible'] = "Le filtre de cible n'est pas valide.";
            $cible = '';
        } else {
            $cible = trim($cible);
            if (mb_strlen($cible) > 255) {
                $erreurs['cible'] = 'Le filtre de cible est trop long.';
                $cible = '';
            }
        }

        $idUtilisateur = $requete['id_utilisateur'] ?? '';
        if ($idUtilisateur !== '' && (!is_scalar($idUtilisateur)
            || filter_var($idUtilisateur, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) === false)) {
            $erreurs['id_utilisateur'] = "Le filtre d'utilisateur n'est pas valide.";
            $idUtilisateur = '';
        } else {
            $idUtilisateur = $idUtilisateur !== '' ? (string) (int) $idUtilisateur : '';
        }

        $dateDebut = $requete['date_debut'] ?? '';
        if (!is_string($dateDebut) || ($dateDebut !== '' && !$this->dateFiltreValide($dateDebut))) {
            $erreurs['date_debut'] = 'La date de début n’est pas valide.';
            $dateDebut = '';
        }

        $dateFin = $requete['date_fin'] ?? '';
        if (!is_string($dateFin) || ($dateFin !== '' && !$this->dateFiltreValide($dateFin))) {
            $erreurs['date_fin'] = 'La date de fin n’est pas valide.';
            $dateFin = '';
        }

        if ($dateDebut !== '' && $dateFin !== '' && $dateDebut > $dateFin) {
            $erreurs['date_fin'] = 'La date de fin doit être égale ou postérieure à la date de début.';
            $dateFin = '';
        }

        $filters = [
            'action' => $action,
            'cible' => $cible,
            'id_utilisateur' => $idUtilisateur,
            'date_debut' => $dateDebut,
            'date_fin' => $dateFin,
        ];
        $filtresActifs = $action !== '' || $cible !== '' || $idUtilisateur !== ''
            || $dateDebut !== '' || $dateFin !== '';
        $triDemande = $requete['tri'] ?? 'date';
        $tri = is_string($triDemande) && in_array($triDemande, ['date', 'utilisateur', 'action', 'cible'], true)
            ? $triDemande
            : 'date';
        $ordre = ($requete['ordre'] ?? '') === 'asc' ? 'asc' : 'desc';
        $params = array_merge($filters, [
            'tri' => $tri,
            'ordre' => $ordre,
        ]);
        $pageRaw = $requete['page'] ?? 1;
        $page = is_scalar($pageRaw) && filter_var($pageRaw, FILTER_VALIDATE_INT) !== false
            ? max(1, (int) $pageRaw)
            : 1;
        $limit = 10;

        $total = $this->journalModel->countAll($filters);
        $totalPages = max(1, (int) ceil($total / $limit));
        $page = min($page, $totalPages);
        $journaux = $this->journalModel->getPaginated(
            $limit,
            ($page - 1) * $limit,
            $filters,
            $tri,
            $ordre
        );

        $this->app->render(RoleView::path('journaux/audit'), [
            'titre' => 'Journal des actions sensibles',
            'journaux' => $journaux,
            'actions' => $this->journalModel->getActions(),
            'utilisateurs' => $this->journalModel->getUtilisateursFiltres(),
            'filtres' => $filters,
            'filtresActifs' => $filtresActifs,
            'params' => $params,
            'tri' => $tri,
            'ordre' => $ordre,
            'erreurs' => $erreurs,
            'total' => $total,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'nonce' => $this->app->get('csp_nonce'),
        ]);
    }

    public function showJournal($id): void
    {
        $journal = $this->findOr404($id);
        if ($journal === null) {
            return;
        }

        $this->app->render(RoleView::path('journaux/detail'), [
            'journal' => $journal,
        ]);
    }

    private function findOr404($id): ?array
    {
        $idInt = filter_var($id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $journal = $idInt !== false ? $this->journalModel->getById((int) $idInt) : null;

        if ($journal === null) {
            $this->app->response()->status(404);
            $this->app->render('errors/404', [
                'message' => 'Entrée de journal introuvable.',
            ]);
            return null;
        }

        return $journal;
    }

    private function dateFiltreValide(string $date): bool
    {
        $dateFormatee = \DateTimeImmutable::createFromFormat('!Y-m-d', $date);

        return $dateFormatee !== false && $dateFormatee->format('Y-m-d') === $date;
    }
}
