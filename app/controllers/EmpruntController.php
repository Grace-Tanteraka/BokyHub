<?php

namespace app\controllers;

use app\utils\RoleView;
use flight\Engine;
use app\models\EmpruntModel;
use app\models\ExemplaireModel;
use app\models\RoleModel;
use app\models\UtilisateurModel;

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
        $page = max(1, (int) $page);
        $limit = max(1, (int) $limit);
        $offset = ($page - 1) * $limit;

        $idUtilisateur = $this->idUtilisateurLecteur();
        $emprunts = $this->empruntModel->getPaginated($limit, $offset, $idUtilisateur);
        $total = $this->empruntModel->countAll($idUtilisateur);
        $totalPages = ceil($total / $limit);

        $this->app->render(RoleView::path('emprunts/list'), [
            'emprunts' => $emprunts,
            'currentPage' => $page,
            'totalPages' => $totalPages,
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
        ]);
    }

    public function creerEmprunt(): void
    {
        $this->app->render(RoleView::path('emprunts/form'), [
            'mode' => 'create',
            'actionUrl' => '/emprunts/creer',
            'exemplaires' => $this->exemplaireModel->getAll(),
            'utilisateurs' => $this->utilisateurModel->getAll(),
            'errors' => [],
            'formData' => [
                'id_exemplaire' => '',
                'id_utilisateur' => '',
                'date_emprunt' => date('Y-m-d'),
                'date_retour_prevue' => '',
                'date_retour_reelle' => '',
            ],
        ]);
    }

    public function storeEmprunt(): void
    {
        $rawData = $this->app->request()->data->getData();
        [$data, $errors] = $this->empruntModel->validateInput(is_array($rawData) ? $rawData : []);

        if (!empty($errors)) {
            $this->app->response()->status(422);
            $this->app->render(RoleView::path('emprunts/form'), [
                'mode' => 'create',
                'actionUrl' => '/emprunts/creer',
                'exemplaires' => $this->exemplaireModel->getAll(),
                'utilisateurs' => $this->utilisateurModel->getAll(),
                'errors' => $errors,
                'formData' => [
                    'id_exemplaire' => $data['id_exemplaire'] > 0 ? (string) $data['id_exemplaire'] : '',
                    'id_utilisateur' => $data['id_utilisateur'] > 0 ? (string) $data['id_utilisateur'] : '',
                    'date_emprunt' => $data['date_emprunt'],
                    'date_retour_prevue' => $data['date_retour_prevue'],
                    'date_retour_reelle' => $data['date_retour_reelle'] ?? '',
                ],
            ]);
            return;
        }

        $newId = $this->empruntModel->create(
            $data['id_exemplaire'],
            $data['id_utilisateur'],
            $data['date_emprunt'],
            $data['date_retour_prevue'],
            $data['date_retour_reelle']
        );

        $this->app->redirect('/emprunts/' . $newId . '?success=Emprunt+ajout%C3%A9+avec+succ%C3%A8s.');
    }

    public function editEmprunt($id = null): void
    {
        $emprunt = $this->findOr404($id);
        if ($emprunt === null) {
            return;
        }

        $this->app->render(RoleView::path('emprunts/form'), [
            'mode' => 'edit',
            'actionUrl' => '/emprunts/' . (int) $emprunt['id'] . '/modifier',
            'exemplaires' => $this->exemplaireModel->getAll(),
            'utilisateurs' => $this->utilisateurModel->getAll(),
            'errors' => [],
            'formData' => [
                'id_exemplaire' => (string) $emprunt['id_exemplaire'],
                'id_utilisateur' => (string) $emprunt['id_utilisateur'],
                'date_emprunt' => (string) $emprunt['date_emprunt'],
                'date_retour_prevue' => (string) $emprunt['date_retour_prevue'],
                'date_retour_reelle' => (string) ($emprunt['date_retour_reelle'] ?? ''),
            ],
        ]);
    }

    public function updateEmprunt($id = null): void
    {
        $emprunt = $this->findOr404($id);
        if ($emprunt === null) {
            return;
        }

        $empruntId = (int) $emprunt['id'];
        $rawData = $this->app->request()->data->getData();
        [$data, $errors] = $this->empruntModel->validateInput(is_array($rawData) ? $rawData : []);

        if (!empty($errors)) {
            $this->app->response()->status(422);
            $this->app->render(RoleView::path('emprunts/form'), [
                'mode' => 'edit',
                'actionUrl' => '/emprunts/' . $empruntId . '/modifier',
                'exemplaires' => $this->exemplaireModel->getAll(),
                'utilisateurs' => $this->utilisateurModel->getAll(),
                'errors' => $errors,
                'formData' => [
                    'id_exemplaire' => $data['id_exemplaire'] > 0 ? (string) $data['id_exemplaire'] : '',
                    'id_utilisateur' => $data['id_utilisateur'] > 0 ? (string) $data['id_utilisateur'] : '',
                    'date_emprunt' => $data['date_emprunt'],
                    'date_retour_prevue' => $data['date_retour_prevue'],
                    'date_retour_reelle' => $data['date_retour_reelle'] ?? '',
                ],
            ]);
            return;
        }

        $this->empruntModel->update(
            $empruntId,
            $data['id_exemplaire'],
            $data['id_utilisateur'],
            $data['date_emprunt'],
            $data['date_retour_prevue'],
            $data['date_retour_reelle']
        );

        $this->app->redirect('/emprunts/' . $empruntId . '?success=Emprunt+modifi%C3%A9+avec+succ%C3%A8s.');
    }

    public function deleteEmprunt($id = null): void
    {
        $emprunt = $this->findOr404($id);
        if ($emprunt === null) {
            return;
        }

        $this->app->render(RoleView::path('emprunts/delete'), [
            'emprunt' => $emprunt,
        ]);
    }

    public function confirmDeleteEmprunt($id = null): void
    {
        $emprunt = $this->findOr404($id);
        if ($emprunt === null) {
            return;
        }

        $this->empruntModel->delete((int) $emprunt['id']);
        $this->app->redirect('/emprunts?success=Emprunt+supprim%C3%A9+avec+succ%C3%A8s.');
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
}
