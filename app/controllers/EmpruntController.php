<?php

namespace app\controllers;

use app\utils\RoleView;
use flight\Engine;
use app\models\EmpruntModel;
use app\models\ExemplaireModel;
use app\models\RoleModel;
use app\models\UtilisateurModel;
use app\models\JournalModel;
use app\utils\Csrf;

class EmpruntController
{
    protected Engine $app;
    protected EmpruntModel $empruntModel;
    protected ExemplaireModel $exemplaireModel;
    protected UtilisateurModel $utilisateurModel;

    public function __construct($app)
    {
        $this->app = $app;
        $this->empruntModel = new EmpruntModel($app->db());
        $this->exemplaireModel = new ExemplaireModel($app->db());
        $this->utilisateurModel = new UtilisateurModel($app->db());
    }

    public function listEmprunts($page = 1, $limit = 10): void
    {
        $idUtilisateur = $this->idUtilisateurLecteur();
        $requete = $this->app->request()->query->getData();
        $requete = is_array($requete) ? $requete : [];
        $pageDemandee = filter_var($requete['page'] ?? $page, FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1],
        ]);
        $page = $pageDemandee === false ? 1 : (int) $pageDemandee;
        $limit = max(1, (int) $limit);
        $enRetard = ($requete['retard'] ?? '') === '1';
        $total = $this->empruntModel->countAll($idUtilisateur, $enRetard);
        $totalPages = max(1, (int) ceil($total / $limit));
        $page = min($page, $totalPages);
        $emprunts = $this->empruntModel->getPaginated($limit, ($page - 1) * $limit, $idUtilisateur, $enRetard);

        $this->app->render(RoleView::path('emprunts/list'), [
            'emprunts' => $emprunts,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'filtreRetard' => $enRetard,
            'nonce' => $this->app->get('csp_nonce'),
        ]);
    }

    public function showEmprunt($id): void
    {
        $emprunt = $this->findOr404($id, $this->idUtilisateurLecteur());
        if ($emprunt === null) {
            return;
        }

        $this->app->render(RoleView::path('emprunts/detail'), [
            'emprunt' => $emprunt,
            'details' => $this->empruntModel->getDetails((int) $emprunt['id']),
            'historiqueStatuts' => $this->empruntModel->getStatusHistory((int) $emprunt['id']),
            'nonce' => $this->app->get('csp_nonce'),
        ]);
    }

    public function creerEmprunt(): void
    {
        $idLecteur = $this->idUtilisateurLecteur();
        $this->app->render(RoleView::path('emprunts/form'), [
            'mode' => 'create',
            'actionUrl' => '/emprunts/creer',
            'exemplaires' => $this->exemplaireModel->getAvailableForLoan(),
            'utilisateurs' => $idLecteur === null ? $this->utilisateurModel->getAll() : [],
            'lecteur' => $idLecteur === null ? null : $this->utilisateurModel->getById($idLecteur),
            'errors' => [],
            'nonce' => $this->app->get('csp_nonce'),
            'formData' => [
                'id_exemplaires' => [],
                'id_utilisateur' => $idLecteur !== null ? (string) $idLecteur : '',
                'date_emprunt' => date('Y-m-d'),
                'date_retour_prevue' => '',
            ],
        ]);
    }

    public function storeEmprunt(): void
    {
        $expectsJson = str_contains(strtolower((string) ($_SERVER['HTTP_ACCEPT'] ?? '')), 'application/json');
        $rawData = $this->app->request()->data->getData();
        $input = is_array($rawData) ? $rawData : [];
        $idLecteur = $this->idUtilisateurLecteur();
        if ($idLecteur !== null) {
            $input['id_utilisateur'] = $idLecteur;
        }
        [$data, $errors] = $this->empruntModel->validateInput($input);

        if (!empty($errors)) {
            if ($expectsJson) {
                $this->app->json([
                    'errors' => array_values($errors),
                    'submissionToken' => Csrf::submissionToken(),
                ], 422);
                return;
            }

            $this->app->response()->status(422);
            $this->app->render(RoleView::path('emprunts/form'), [
                'mode' => 'create',
                'actionUrl' => '/emprunts/creer',
                'exemplaires' => $this->exemplaireModel->getAvailableForLoan(),
                'utilisateurs' => $idLecteur === null ? $this->utilisateurModel->getAll() : [],
                'lecteur' => $idLecteur === null ? null : $this->utilisateurModel->getById($idLecteur),
                'errors' => $errors,
                'nonce' => $this->app->get('csp_nonce'),
                'formData' => [
                    'id_exemplaires' => $data['id_exemplaires'],
                    'id_utilisateur' => $data['id_utilisateur'] > 0 ? (string) $data['id_utilisateur'] : '',
                    'date_emprunt' => $data['date_emprunt'],
                    'date_retour_prevue' => $data['date_retour_prevue'],
                ],
            ]);
            return;
        }

        $newId = $this->empruntModel->create(
            $data['id_exemplaires'],
            $data['id_utilisateur'],
            $data['date_emprunt'],
            $data['date_retour_prevue'],
            (int) ($_SESSION['user']['id'] ?? 0)
        );

        $redirectUrl = '/emprunts/' . $newId . '?success=Demande+d%E2%80%99emprunt+enregistr%C3%A9e+en+attente+de+validation.';
        if ($expectsJson) {
            $this->app->json(['redirectUrl' => $redirectUrl], 201);
            return;
        }

        $this->app->redirect($redirectUrl);
    }

    public function editEmprunt($id = null): void
    {
        $emprunt = $this->findOr404($id);
        if ($emprunt === null) {
            return;
        }
        if (!$this->requireDraft($emprunt)) {
            return;
        }

        $this->app->render(RoleView::path('emprunts/form'), [
            'mode' => 'edit',
            'actionUrl' => '/emprunts/' . (int) $emprunt['id'] . '/modifier',
            'exemplaires' => $this->exemplaireModel->getAvailableForLoan((int) $emprunt['id']),
            'utilisateurs' => $this->utilisateurModel->getAll(),
            'lecteur' => null,
            'errors' => [],
            'nonce' => $this->app->get('csp_nonce'),
            'formData' => [
                'id_exemplaires' => array_map('intval', array_column(
                    $this->empruntModel->getDetails((int) $emprunt['id']),
                    'id_exemplaire'
                )),
                'id_utilisateur' => (string) $emprunt['id_utilisateur'],
                'date_emprunt' => (string) $emprunt['date_emprunt'],
                'date_retour_prevue' => (string) $emprunt['date_retour_prevue'],
            ],
        ]);
    }

    public function updateEmprunt($id = null): void
    {
        $emprunt = $this->findOr404($id);
        if ($emprunt === null) {
            return;
        }
        if (!$this->requireDraft($emprunt)) {
            return;
        }

        $empruntId = (int) $emprunt['id'];
        $rawData = $this->app->request()->data->getData();
        [$data, $errors] = $this->empruntModel->validateInput(is_array($rawData) ? $rawData : [], $empruntId);

        if (!empty($errors)) {
            $this->app->response()->status(422);
            $this->app->render(RoleView::path('emprunts/form'), [
                'mode' => 'edit',
                'actionUrl' => '/emprunts/' . $empruntId . '/modifier',
                'exemplaires' => $this->exemplaireModel->getAvailableForLoan($empruntId),
                'utilisateurs' => $this->utilisateurModel->getAll(),
                'lecteur' => null,
                'errors' => $errors,
                'nonce' => $this->app->get('csp_nonce'),
                'formData' => [
                    'id_exemplaires' => $data['id_exemplaires'],
                    'id_utilisateur' => $data['id_utilisateur'] > 0 ? (string) $data['id_utilisateur'] : '',
                    'date_emprunt' => $data['date_emprunt'],
                    'date_retour_prevue' => $data['date_retour_prevue'],
                ],
            ]);
            return;
        }

        $this->empruntModel->update(
            $empruntId,
            $data['id_exemplaires'],
            $data['id_utilisateur'],
            $data['date_emprunt'],
            $data['date_retour_prevue']
        );

        $this->app->redirect('/emprunts/' . $empruntId . '?success=Emprunt+modifi%C3%A9+avec+succ%C3%A8s.');
    }

    public function deleteEmprunt($id = null): void
    {
        $emprunt = $this->findOr404($id);
        if ($emprunt === null) {
            return;
        }
        if (!$this->requireDraft($emprunt)) {
            return;
        }

        $this->app->render(RoleView::path('emprunts/delete'), [
            'emprunt' => $emprunt,
            'details' => $this->empruntModel->getDetails((int) $emprunt['id']),
            'nonce' => $this->app->get('csp_nonce'),
        ]);
    }

    public function confirmDeleteEmprunt($id = null): void
    {
        $emprunt = $this->findOr404($id);
        if ($emprunt === null) {
            return;
        }

        if (!$this->requireDraft($emprunt)) {
            return;
        }
        $empruntId = (int) $emprunt['id'];
        $journal = new JournalModel($this->app->db());
        if (!$journal->executerEtEnregistrer(
            (int) $_SESSION['user']['id'],
            'suppression_emprunt',
            'emprunt #' . $empruntId,
            function () use ($empruntId): bool {
                return $this->empruntModel->delete($empruntId);
            }
        )) {
            $this->app->redirect('/emprunts/' . (int) $emprunt['id'] . '?error=Seuls+les+brouillons+peuvent+%C3%AAtre+supprim%C3%A9s.');
            return;
        }
        $this->app->redirect('/emprunts?success=Emprunt+supprim%C3%A9+avec+succ%C3%A8s.');
    }

    public function changeStatus($id): void
    {
        $emprunt = $this->findOr404($id);
        if ($emprunt === null) {
            return;
        }

        $rawData = $this->app->request()->data->getData();
        $nextStatus = is_array($rawData) && is_scalar($rawData['status'] ?? null)
            ? (string) $rawData['status']
            : '';
        $idUtilisateur = filter_var($_SESSION['user']['id'] ?? null, FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1],
        ]);
        if ($idUtilisateur === false
            || !$this->empruntModel->transitionStatus((int) $emprunt['id'], $nextStatus, (int) $idUtilisateur)) {
            $this->app->redirect('/emprunts/' . (int) $emprunt['id'] . '?error=Cette+transition+de+statut+n%E2%80%99est+pas+autoris%C3%A9e.');
            return;
        }

        $this->app->redirect('/emprunts/' . (int) $emprunt['id'] . '?success=Statut+de+l%E2%80%99emprunt+mis+%C3%A0+jour.');
    }

    public function recordReturn($id): void
    {
        $emprunt = $this->findOr404($id);
        if ($emprunt === null) {
            return;
        }

        $rawData = $this->app->request()->data->getData();
        $dateRetourReelle = is_array($rawData) && is_scalar($rawData['date_retour_reelle'] ?? null)
            ? trim((string) $rawData['date_retour_reelle'])
            : '';
        if (!$this->empruntModel->returnLoan((int) $emprunt['id'], $dateRetourReelle)) {
            $this->app->redirect('/emprunts/' . (int) $emprunt['id'] . '?error=Retour+invalide+ou+emprunt+non+remis.');
            return;
        }

        $this->app->redirect('/emprunts/' . (int) $emprunt['id'] . '?success=Retour+enregistr%C3%A9.');
    }

    private function findOr404($id, ?int $idUtilisateur = null): ?array
    {
        $idInt = filter_var($id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $emprunt = $idInt !== false ? $this->empruntModel->getById((int) $idInt, $idUtilisateur) : null;

        if ($emprunt === null) {
            $this->app->response()->status(404);
            $this->app->render('errors/404', [
                'message' => 'Emprunt introuvable.',
            ]);
            return null;
        }

        return $emprunt;
    }

    private function idUtilisateurLecteur(): ?int
    {
        if (($_SESSION['user']['role'] ?? null) !== RoleModel::LECTEUR) {
            return null;
        }

        return (int) ($_SESSION['user']['id'] ?? 0);
    }

    private function requireDraft(array $emprunt): bool
    {
        if ($emprunt['status'] === EmpruntModel::STATUS_DRAFT) {
            return true;
        }

        $this->app->redirect('/emprunts/' . (int) $emprunt['id'] . '?error=Seuls+les+brouillons+peuvent+%C3%AAtre+modifi%C3%A9s.');
        return false;
    }
}
