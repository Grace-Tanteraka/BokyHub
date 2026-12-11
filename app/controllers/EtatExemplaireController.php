<?php

namespace app\controllers;

use app\utils\RoleView;

use flight\Engine;
use app\models\EtatExemplaireModel;
use app\models\JournalModel;

class EtatExemplaireController
{
    protected Engine $app;
    protected EtatExemplaireModel $etatModel;

    public function __construct($app)
    {
        $this->app = $app;
        $this->etatModel = new EtatExemplaireModel($app->db());
    }

    public function listEtats($page = 1, $limit = 10): void
    {
        $page = max(1, (int) $page);
        $limit = max(1, (int) $limit);
        $offset = ($page - 1) * $limit;

        $etats = $this->etatModel->getPaginated($limit, $offset);
        $total = $this->etatModel->countAll();
        $totalPages = ceil($total / $limit);

        $this->app->render(RoleView::path('etats-exemplaires/list'), [
            'etats' => $etats,
            'currentPage' => $page,
            'totalPages' => $totalPages,
        ]);
    }

    public function showEtat($id): void
    {
        $etat = $this->findOr404($id);
        if ($etat === null) {
            return;
        }

        $this->app->render(RoleView::path('etats-exemplaires/detail'), [
            'etat' => $etat,
        ]);
    }

    public function creerEtat(): void
    {
        $this->app->render(RoleView::path('etats-exemplaires/form'), [
            'mode' => 'create',
            'actionUrl' => '/etats-exemplaires/creer',
            'errors' => [],
            'formData' => ['nom' => ''],
        ]);
    }

    public function storeEtat(): void
    {
        $rawData = $this->app->request()->data->getData();
        [$data, $errors] = $this->etatModel->validateInput(is_array($rawData) ? $rawData : []);

        if (!empty($errors)) {
            $this->app->response()->status(422);
            $this->app->render(RoleView::path('etats-exemplaires/form'), [
                'mode' => 'create',
                'actionUrl' => '/etats-exemplaires/creer',
                'errors' => $errors,
                'formData' => ['nom' => $data['nom']],
            ]);
            return;
        }

        $newId = $this->etatModel->create($data['nom']);
        $this->app->redirect('/etats-exemplaires/' . $newId . '?success=%C3%89tat+ajout%C3%A9+avec+succ%C3%A8s.');
    }

    public function editEtat($id = null): void
    {
        $etat = $this->findOr404($id);
        if ($etat === null) {
            return;
        }

        $this->app->render(RoleView::path('etats-exemplaires/form'), [
            'mode' => 'edit',
            'actionUrl' => '/etats-exemplaires/' . (int) $etat['id'] . '/modifier',
            'errors' => [],
            'formData' => ['nom' => (string) $etat['nom']],
        ]);
    }

    public function updateEtat($id = null): void
    {
        $etat = $this->findOr404($id);
        if ($etat === null) {
            return;
        }

        $etatId = (int) $etat['id'];
        $rawData = $this->app->request()->data->getData();
        [$data, $errors] = $this->etatModel->validateInput(is_array($rawData) ? $rawData : [], $etatId);

        if (!empty($errors)) {
            $this->app->response()->status(422);
            $this->app->render(RoleView::path('etats-exemplaires/form'), [
                'mode' => 'edit',
                'actionUrl' => '/etats-exemplaires/' . $etatId . '/modifier',
                'errors' => $errors,
                'formData' => ['nom' => $data['nom']],
            ]);
            return;
        }

        $this->etatModel->update($etatId, $data['nom']);
        $this->app->redirect('/etats-exemplaires/' . $etatId . '?success=%C3%89tat+modifi%C3%A9+avec+succ%C3%A8s.');
    }

    public function deleteEtat($id = null): void
    {
        $etat = $this->findOr404($id);
        if ($etat === null) {
            return;
        }

        $this->app->render(RoleView::path('etats-exemplaires/delete'), [
            'etat' => $etat,
        ]);
    }

    public function confirmDeleteEtat($id = null): void
    {
        $etat = $this->findOr404($id);
        if ($etat === null) {
            return;
        }

        $etatId = (int) $etat['id'];
        $journal = new JournalModel($this->app->db());
        if (!$journal->executerEtEnregistrer(
            (int) $_SESSION['user']['id'],
            'suppression_etat_exemplaire',
            'etat_exemplaire #' . $etatId,
            function () use ($etatId): bool {
                return $this->etatModel->delete($etatId);
            }
        )) {
            $this->app->redirect('/etats-exemplaires?error=Suppression+impossible.');
            return;
        }

        $this->app->redirect('/etats-exemplaires?success=%C3%89tat+supprim%C3%A9+avec+succ%C3%A8s.');
    }

    private function findOr404($id): ?array
    {
        $idInt = filter_var($id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $etat = $idInt !== false ? $this->etatModel->getById((int) $idInt) : null;

        if ($etat === null) {
            $this->app->response()->status(404);
            $this->app->render('errors/404', [
                'message' => "État d'exemplaire introuvable.",
            ]);
            return null;
        }

        return $etat;
    }
}
