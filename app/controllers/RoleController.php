<?php

namespace app\controllers;

use app\utils\RoleView;

use flight\Engine;
use app\models\RoleModel;
use app\models\JournalModel;

class RoleController
{
    protected Engine $app;
    protected RoleModel $roleModel;

    public function __construct($app)
    {
        $this->app = $app;
        $this->roleModel = new RoleModel($app->db());
    }

    public function listRoles($page = 1, $limit = 10): void
    {
        $page = max(1, (int) $page);
        $limit = max(1, (int) $limit);
        $offset = ($page - 1) * $limit;

        $roles = $this->roleModel->getPaginated($limit, $offset);
        $total = $this->roleModel->countAll();
        $totalPages = ceil($total / $limit);

        $this->app->render(RoleView::path('roles/list'), [
            'roles' => $roles,
            'currentPage' => $page,
            'totalPages' => $totalPages,
        ]);
    }

    public function showRole($id): void
    {
        $role = $this->findOr404($id);
        if ($role === null) {
            return;
        }

        $this->app->render(RoleView::path('roles/detail'), [
            'role' => $role,
        ]);
    }

    public function creerRole(): void
    {
        $this->app->render(RoleView::path('roles/form'), [
            'mode' => 'create',
            'actionUrl' => '/roles/creer',
            'errors' => [],
            'formData' => ['nom' => ''],
        ]);
    }

    public function storeRole(): void
    {
        $rawData = $this->app->request()->data->getData();
        [$data, $errors] = $this->roleModel->validateInput(is_array($rawData) ? $rawData : []);

        if (!empty($errors)) {
            $this->app->response()->status(422);
            $this->app->render(RoleView::path('roles/form'), [
                'mode' => 'create',
                'actionUrl' => '/roles/creer',
                'errors' => $errors,
                'formData' => ['nom' => $data['nom']],
            ]);
            return;
        }

        $newId = $this->roleModel->create($data['nom']);
        $this->app->redirect('/roles/' . $newId . '?success=R%C3%B4le+ajout%C3%A9+avec+succ%C3%A8s.');
    }

    public function editRole($id = null): void
    {
        $role = $this->findOr404($id);
        if ($role === null) {
            return;
        }

        $this->app->render(RoleView::path('roles/form'), [
            'mode' => 'edit',
            'actionUrl' => '/roles/' . (int) $role['id'] . '/modifier',
            'errors' => [],
            'formData' => ['nom' => (string) $role['nom']],
        ]);
    }

    public function updateRole($id = null): void
    {
        $role = $this->findOr404($id);
        if ($role === null) {
            return;
        }

        $roleId = (int) $role['id'];
        $rawData = $this->app->request()->data->getData();
        [$data, $errors] = $this->roleModel->validateInput(is_array($rawData) ? $rawData : [], $roleId);

        if (!empty($errors)) {
            $this->app->response()->status(422);
            $this->app->render(RoleView::path('roles/form'), [
                'mode' => 'edit',
                'actionUrl' => '/roles/' . $roleId . '/modifier',
                'errors' => $errors,
                'formData' => ['nom' => $data['nom']],
            ]);
            return;
        }

        $this->roleModel->update($roleId, $data['nom']);
        $this->app->redirect('/roles/' . $roleId . '?success=R%C3%B4le+modifi%C3%A9+avec+succ%C3%A8s.');
    }

    public function deleteRole($id = null): void
    {
        $role = $this->findOr404($id);
        if ($role === null) {
            return;
        }

        $this->app->render(RoleView::path('roles/delete'), [
            'role' => $role,
        ]);
    }

    public function confirmDeleteRole($id = null): void
    {
        $role = $this->findOr404($id);
        if ($role === null) {
            return;
        }

        $roleId = (int) $role['id'];
        $journal = new JournalModel($this->app->db());
        if (!$journal->executerEtEnregistrer(
            (int) $_SESSION['user']['id'],
            'suppression_role',
            'role #' . $roleId,
            function () use ($roleId): bool {
                return $this->roleModel->delete($roleId);
            }
        )) {
            $this->app->redirect('/roles?error=Suppression+impossible.');
            return;
        }

        $this->app->redirect('/roles?success=R%C3%B4le+supprim%C3%A9+avec+succ%C3%A8s.');
    }

    private function findOr404($id): ?array
    {
        $idInt = filter_var($id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $role = $idInt !== false ? $this->roleModel->getById((int) $idInt) : null;

        if ($role === null) {
            $this->app->response()->status(404);
            $this->app->render('errors/404', [
                'message' => 'Rôle introuvable.',
            ]);
            return null;
        }

        return $role;
    }
}
