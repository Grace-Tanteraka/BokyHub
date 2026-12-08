<?php

namespace app\controllers;

use app\utils\RoleView;

use flight\Engine;
use app\models\UtilisateurModel;
use app\models\RoleModel;
use app\models\LangueModel;

class UtilisateurController
{
    protected Engine $app;
    protected UtilisateurModel $utilisateurModel;
    protected RoleModel $roleModel;
    protected LangueModel $langueModel;

    public function __construct($app)
    {
        $this->app = $app;
        $this->utilisateurModel = new UtilisateurModel($app->db());
        $this->roleModel = new RoleModel($app->db());
        $this->langueModel = new LangueModel($app->db());
    }

    public function listUtilisateurs($page = 1, $limit = 10): void
    {
        $page = max(1, (int) $page);
        $limit = max(1, (int) $limit);
        $offset = ($page - 1) * $limit;

        $utilisateurs = $this->utilisateurModel->getPaginated($limit, $offset);
        $total = $this->utilisateurModel->countAll();
        $totalPages = ceil($total / $limit);

        $this->app->render(RoleView::path('utilisateurs/list'), [
            'utilisateurs' => $utilisateurs,
            'currentPage' => $page,
            'totalPages' => $totalPages,
        ]);
    }

    public function showUtilisateur($id): void
    {
        $utilisateur = $this->findOr404($id);
        if ($utilisateur === null) {
            return;
        }

        $this->app->render(RoleView::path('utilisateurs/detail'), [
            'utilisateur' => $utilisateur,
        ]);
    }

    public function creerUtilisateur(): void
    {
        $this->app->render(RoleView::path('utilisateurs/form'), [
            'mode' => 'create',
            'actionUrl' => '/utilisateurs/creer',
            'roles' => $this->roleModel->getAll(),
            'langues' => $this->langueModel->getAll(),
            'errors' => [],
            'formData' => [
                'nom' => '',
                'email' => '',
                'id_role' => '',
                'id_langue' => '',
                'notifications' => '1',
                'actif' => '1',
            ],
        ]);
    }

    public function storeUtilisateur(): void
    {
        $rawData = $this->app->request()->data->getData();
        [$data, $errors] = $this->utilisateurModel->validateInput(is_array($rawData) ? $rawData : [], true);

        if (!empty($errors)) {
            $this->app->response()->status(422);
            $this->app->render(RoleView::path('utilisateurs/form'), [
                'mode' => 'create',
                'actionUrl' => '/utilisateurs/creer',
                'roles' => $this->roleModel->getAll(),
                'langues' => $this->langueModel->getAll(),
                'errors' => $errors,
                'formData' => [
                    'nom' => $data['nom'],
                    'email' => $data['email'],
                    'id_role' => $data['id_role'] > 0 ? (string) $data['id_role'] : '',
                    'id_langue' => $data['id_langue'] > 0 ? (string) $data['id_langue'] : '',
                    'notifications' => (string) $data['notifications'],
                    'actif' => (string) $data['actif'],
                ],
            ]);
            return;
        }

        $newId = $this->utilisateurModel->create(
            $data['nom'],
            $data['email'],
            $data['mot_de_passe'],
            $data['id_role'],
            $data['id_langue'],
            $data['notifications'],
            $data['actif']
        );

        $this->app->redirect('/utilisateurs/' . $newId . '?success=Utilisateur+ajout%C3%A9+avec+succ%C3%A8s.');
    }

    public function editUtilisateur($id = null): void
    {
        $utilisateur = $this->findOr404($id);
        if ($utilisateur === null) {
            return;
        }

        $this->app->render(RoleView::path('utilisateurs/form'), [
            'mode' => 'edit',
            'actionUrl' => '/utilisateurs/' . (int) $utilisateur['id'] . '/modifier',
            'roles' => $this->roleModel->getAll(),
            'langues' => $this->langueModel->getAll(),
            'errors' => [],
            'formData' => [
                'nom' => (string) $utilisateur['nom'],
                'email' => (string) $utilisateur['email'],
                'id_role' => (string) $utilisateur['id_role'],
                'id_langue' => (string) $utilisateur['id_langue'],
                'notifications' => (string) $utilisateur['notifications'],
                'actif' => (string) $utilisateur['actif'],
            ],
        ]);
    }

    public function updateUtilisateur($id = null): void
    {
        $utilisateur = $this->findOr404($id);
        if ($utilisateur === null) {
            return;
        }

        $utilisateurId = (int) $utilisateur['id'];
        $rawData = $this->app->request()->data->getData();
        [$data, $errors] = $this->utilisateurModel->validateInput(is_array($rawData) ? $rawData : [], false, $utilisateurId);

        if (!empty($errors)) {
            $this->app->response()->status(422);
            $this->app->render(RoleView::path('utilisateurs/form'), [
                'mode' => 'edit',
                'actionUrl' => '/utilisateurs/' . $utilisateurId . '/modifier',
                'roles' => $this->roleModel->getAll(),
                'langues' => $this->langueModel->getAll(),
                'errors' => $errors,
                'formData' => [
                    'nom' => $data['nom'],
                    'email' => $data['email'],
                    'id_role' => $data['id_role'] > 0 ? (string) $data['id_role'] : '',
                    'id_langue' => $data['id_langue'] > 0 ? (string) $data['id_langue'] : '',
                    'notifications' => (string) $data['notifications'],
                    'actif' => (string) $data['actif'],
                ],
            ]);
            return;
        }

        $this->utilisateurModel->update(
            $utilisateurId,
            $data['nom'],
            $data['email'],
            $data['mot_de_passe'] !== '' ? $data['mot_de_passe'] : null,
            $data['id_role'],
            $data['id_langue'],
            $data['notifications'],
            $data['actif']
        );

        $this->app->redirect('/utilisateurs/' . $utilisateurId . '?success=Utilisateur+modifi%C3%A9+avec+succ%C3%A8s.');
    }

    public function deleteUtilisateur($id = null): void
    {
        $utilisateur = $this->findOr404($id);
        if ($utilisateur === null) {
            return;
        }

        $this->app->render(RoleView::path('utilisateurs/delete'), [
            'utilisateur' => $utilisateur,
        ]);
    }

    public function confirmDeleteUtilisateur($id = null): void
    {
        $utilisateur = $this->findOr404($id);
        if ($utilisateur === null) {
            return;
        }

        $this->utilisateurModel->delete((int) $utilisateur['id']);
        $this->app->redirect('/utilisateurs?success=Utilisateur+supprim%C3%A9+avec+succ%C3%A8s.');
    }

    private function findOr404($id): ?array
    {
        $idInt = filter_var($id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $utilisateur = $idInt !== false ? $this->utilisateurModel->getById((int) $idInt) : null;

        if ($utilisateur === null) {
            $this->app->response()->status(404);
            $this->app->render('errors/404', [
                'message' => 'Utilisateur introuvable.',
            ]);
            return null;
        }

        return $utilisateur;
    }
}
