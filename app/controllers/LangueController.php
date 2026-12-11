<?php

namespace app\controllers;

use app\utils\RoleView;

use flight\Engine;
use app\models\LangueModel;
use app\models\JournalModel;

class LangueController
{
    protected Engine $app;
    protected LangueModel $langueModel;

    public function __construct($app)
    {
        $this->app = $app;
        $this->langueModel = new LangueModel($app->db());
    }

    public function listLangues($page = 1, $limit = 10): void
    {
        $page = max(1, (int) $page);
        $limit = max(1, (int) $limit);
        $offset = ($page - 1) * $limit;

        $langues = $this->langueModel->getPaginated($limit, $offset);
        $total = $this->langueModel->countAll();
        $totalPages = ceil($total / $limit);

        $this->app->render(RoleView::path('langues/list'), [
            'langues' => $langues,
            'currentPage' => $page,
            'totalPages' => $totalPages,
        ]);
    }

    public function showLangue($id): void
    {
        $langue = $this->findOr404($id);
        if ($langue === null) {
            return;
        }

        $this->app->render(RoleView::path('langues/detail'), [
            'langue' => $langue,
        ]);
    }

    public function creerLangue(): void
    {
        $this->app->render(RoleView::path('langues/form'), [
            'mode' => 'create',
            'actionUrl' => '/langues/creer',
            'errors' => [],
            'formData' => ['code' => '', 'libelle' => ''],
        ]);
    }

    public function storeLangue(): void
    {
        $rawData = $this->app->request()->data->getData();
        [$data, $errors] = $this->langueModel->validateInput(is_array($rawData) ? $rawData : []);

        if (!empty($errors)) {
            $this->app->response()->status(422);
            $this->app->render(RoleView::path('langues/form'), [
                'mode' => 'create',
                'actionUrl' => '/langues/creer',
                'errors' => $errors,
                'formData' => [
                    'code' => $data['code'],
                    'libelle' => $data['libelle'] ?? '',
                ],
            ]);
            return;
        }

        $newId = $this->langueModel->create($data['code'], $data['libelle']);
        $this->app->redirect('/langues/' . $newId . '?success=Langue+ajout%C3%A9e+avec+succ%C3%A8s.');
    }

    public function editLangue($id = null): void
    {
        $langue = $this->findOr404($id);
        if ($langue === null) {
            return;
        }

        $this->app->render(RoleView::path('langues/form'), [
            'mode' => 'edit',
            'actionUrl' => '/langues/' . (int) $langue['id'] . '/modifier',
            'errors' => [],
            'formData' => [
                'code' => (string) $langue['code'],
                'libelle' => (string) ($langue['libelle'] ?? ''),
            ],
        ]);
    }

    public function updateLangue($id = null): void
    {
        $langue = $this->findOr404($id);
        if ($langue === null) {
            return;
        }

        $langueId = (int) $langue['id'];
        $rawData = $this->app->request()->data->getData();
        [$data, $errors] = $this->langueModel->validateInput(is_array($rawData) ? $rawData : [], $langueId);

        if (!empty($errors)) {
            $this->app->response()->status(422);
            $this->app->render(RoleView::path('langues/form'), [
                'mode' => 'edit',
                'actionUrl' => '/langues/' . $langueId . '/modifier',
                'errors' => $errors,
                'formData' => [
                    'code' => $data['code'],
                    'libelle' => $data['libelle'] ?? '',
                ],
            ]);
            return;
        }

        $this->langueModel->update($langueId, $data['code'], $data['libelle']);
        $this->app->redirect('/langues/' . $langueId . '?success=Langue+modifi%C3%A9e+avec+succ%C3%A8s.');
    }

    public function deleteLangue($id = null): void
    {
        $langue = $this->findOr404($id);
        if ($langue === null) {
            return;
        }

        $this->app->render(RoleView::path('langues/delete'), [
            'langue' => $langue,
        ]);
    }

    public function confirmDeleteLangue($id = null): void
    {
        $langue = $this->findOr404($id);
        if ($langue === null) {
            return;
        }

        $langueId = (int) $langue['id'];
        $journal = new JournalModel($this->app->db());
        if (!$journal->executerEtEnregistrer(
            (int) $_SESSION['user']['id'],
            'suppression_langue',
            'langue #' . $langueId,
            function () use ($langueId): bool {
                return $this->langueModel->delete($langueId);
            }
        )) {
            $this->app->redirect('/langues?error=Suppression+impossible.');
            return;
        }

        $this->app->redirect('/langues?success=Langue+supprim%C3%A9e+avec+succ%C3%A8s.');
    }

    private function findOr404($id): ?array
    {
        $idInt = filter_var($id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $langue = $idInt !== false ? $this->langueModel->getById((int) $idInt) : null;

        if ($langue === null) {
            $this->app->response()->status(404);
            $this->app->render('errors/404', [
                'message' => 'Langue introuvable.',
            ]);
            return null;
        }

        return $langue;
    }
}
