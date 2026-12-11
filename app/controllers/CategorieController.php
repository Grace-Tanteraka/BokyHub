<?php

namespace app\controllers;

use app\utils\RoleView;

use flight\Engine;
use app\models\CategorieModel;
use app\models\JournalModel;

class CategorieController
{
    protected Engine $app;
    protected CategorieModel $categorieModel;

    public function __construct($app)
    {
        $this->app = $app;
        $this->categorieModel = new CategorieModel($app->db());
    }

    public function listCategories($page = 1, $limit = 10): void
    {
        $page = max(1, (int) $page);
        $limit = max(1, (int) $limit);
        $offset = ($page - 1) * $limit;

        $categories = $this->categorieModel->getPaginated($limit, $offset);
        $total = $this->categorieModel->countAll();
        $totalPages = ceil($total / $limit);

        $this->app->render(RoleView::path('categories/list'), [
            'categories' => $categories,
            'currentPage' => $page,
            'totalPages' => $totalPages,
        ]);
    }

    public function showCategorie($id): void
    {
        $categorie = $this->findOr404($id);
        if ($categorie === null) {
            return;
        }

        $this->app->render(RoleView::path('categories/detail'), [
            'categorie' => $categorie,
        ]);
    }

    public function creerCategorie(): void
    {
        $this->app->render(RoleView::path('categories/form'), [
            'mode' => 'create',
            'actionUrl' => '/categories/creer',
            'errors' => [],
            'formData' => ['nom' => ''],
        ]);
    }

    public function storeCategorie(): void
    {
        $rawData = $this->app->request()->data->getData();
        [$data, $errors] = $this->categorieModel->validateInput(is_array($rawData) ? $rawData : []);

        if (!empty($errors)) {
            $this->app->response()->status(422);
            $this->app->render(RoleView::path('categories/form'), [
                'mode' => 'create',
                'actionUrl' => '/categories/creer',
                'errors' => $errors,
                'formData' => ['nom' => $data['nom']],
            ]);
            return;
        }

        $newId = $this->categorieModel->create($data['nom']);
        $this->app->redirect('/categories/' . $newId . '?success=Cat%C3%A9gorie+ajout%C3%A9e+avec+succ%C3%A8s.');
    }

    public function editCategorie($id = null): void
    {
        $categorie = $this->findOr404($id);
        if ($categorie === null) {
            return;
        }

        $this->app->render(RoleView::path('categories/form'), [
            'mode' => 'edit',
            'actionUrl' => '/categories/' . (int) $categorie['id'] . '/modifier',
            'errors' => [],
            'formData' => ['nom' => (string) $categorie['nom']],
        ]);
    }

    public function updateCategorie($id = null): void
    {
        $categorie = $this->findOr404($id);
        if ($categorie === null) {
            return;
        }

        $categorieId = (int) $categorie['id'];
        $rawData = $this->app->request()->data->getData();
        [$data, $errors] = $this->categorieModel->validateInput(is_array($rawData) ? $rawData : [], $categorieId);

        if (!empty($errors)) {
            $this->app->response()->status(422);
            $this->app->render(RoleView::path('categories/form'), [
                'mode' => 'edit',
                'actionUrl' => '/categories/' . $categorieId . '/modifier',
                'errors' => $errors,
                'formData' => ['nom' => $data['nom']],
            ]);
            return;
        }

        $this->categorieModel->update($categorieId, $data['nom']);
        $this->app->redirect('/categories/' . $categorieId . '?success=Cat%C3%A9gorie+modifi%C3%A9e+avec+succ%C3%A8s.');
    }

    public function deleteCategorie($id = null): void
    {
        $categorie = $this->findOr404($id);
        if ($categorie === null) {
            return;
        }

        $this->app->render(RoleView::path('categories/delete'), [
            'categorie' => $categorie,
        ]);
    }

    public function confirmDeleteCategorie($id = null): void
    {
        $categorie = $this->findOr404($id);
        if ($categorie === null) {
            return;
        }

        $categorieId = (int) $categorie['id'];
        $journal = new JournalModel($this->app->db());
        if (!$journal->executerEtEnregistrer(
            (int) $_SESSION['user']['id'],
            'suppression_categorie',
            'categorie #' . $categorieId,
            function () use ($categorieId): bool {
                return $this->categorieModel->delete($categorieId);
            }
        )) {
            $this->app->redirect('/categories?error=Suppression+impossible.');
            return;
        }

        $this->app->redirect('/categories?success=Cat%C3%A9gorie+supprim%C3%A9e+avec+succ%C3%A8s.');
    }

    private function findOr404($id): ?array
    {
        $idInt = filter_var($id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $categorie = $idInt !== false ? $this->categorieModel->getById((int) $idInt) : null;

        if ($categorie === null) {
            $this->app->response()->status(404);
            $this->app->render('errors/404', [
                'message' => 'Catégorie introuvable.',
            ]);
            return null;
        }

        return $categorie;
    }
}
