<?php

namespace app\controllers;

use app\utils\RoleView;

use flight\Engine;
use app\models\ExemplaireModel;
use app\models\LivreModel;
use app\models\EtatExemplaireModel;
use app\models\JournalModel;

class ExemplaireController
{
    protected Engine $app;
    protected ExemplaireModel $exemplaireModel;
    protected LivreModel $livreModel;
    protected EtatExemplaireModel $etatModel;

    public function __construct($app)
    {
        $this->app = $app;
        $this->exemplaireModel = new ExemplaireModel($app->db());
        $this->livreModel = new LivreModel($app->db());
        $this->etatModel = new EtatExemplaireModel($app->db());
    }

    public function listExemplaires($page = 1, $limit = 10): void
    {
        $page = max(1, (int) $page);
        $limit = max(1, (int) $limit);
        $offset = ($page - 1) * $limit;

        $exemplaires = $this->exemplaireModel->getPaginated($limit, $offset);
        $total = $this->exemplaireModel->countAll();
        $totalPages = ceil($total / $limit);

        $this->app->render(RoleView::path('exemplaires/list'), [
            'exemplaires' => $exemplaires,
            'currentPage' => $page,
            'totalPages' => $totalPages,
        ]);
    }

    public function showExemplaire($id): void
    {
        $exemplaire = $this->findOr404($id);
        if ($exemplaire === null) {
            return;
        }

        $this->app->render(RoleView::path('exemplaires/detail'), [
            'exemplaire' => $exemplaire,
        ]);
    }

    public function creerExemplaire(): void
    {
        $this->app->render(RoleView::path('exemplaires/form'), [
            'mode' => 'create',
            'actionUrl' => '/exemplaires/creer',
            'livres' => $this->livreModel->getPaginated(1000, 0),
            'etats' => $this->etatModel->getAll(),
            'errors' => [],
            'formData' => [
                'id_livre' => '',
                'code' => '',
                'id_etat' => '',
            ],
        ]);
    }

    public function storeExemplaire(): void
    {
        $rawData = $this->app->request()->data->getData();
        [$data, $errors] = $this->exemplaireModel->validateInput(is_array($rawData) ? $rawData : []);

        if (!empty($errors)) {
            $this->app->response()->status(422);
            $this->app->render(RoleView::path('exemplaires/form'), [
                'mode' => 'create',
                'actionUrl' => '/exemplaires/creer',
                'livres' => $this->livreModel->getPaginated(1000, 0),
                'etats' => $this->etatModel->getAll(),
                'errors' => $errors,
                'formData' => [
                    'id_livre' => $data['id_livre'] > 0 ? (string) $data['id_livre'] : '',
                    'code' => $data['code'],
                    'id_etat' => $data['id_etat'] > 0 ? (string) $data['id_etat'] : '',
                ],
            ]);
            return;
        }

        $newId = $this->exemplaireModel->create(
            $data['id_livre'],
            $data['code'],
            $data['id_etat']
        );

        $this->app->redirect('/exemplaires/' . $newId . '?success=Exemplaire+ajout%C3%A9+avec+succ%C3%A8s.');
    }

    public function editExemplaire($id = null): void
    {
        $exemplaire = $this->findOr404($id);
        if ($exemplaire === null) {
            return;
        }

        $this->app->render(RoleView::path('exemplaires/form'), [
            'mode' => 'edit',
            'actionUrl' => '/exemplaires/' . (int) $exemplaire['id'] . '/modifier',
            'livres' => $this->livreModel->getPaginated(1000, 0),
            'etats' => $this->etatModel->getAll(),
            'errors' => [],
            'formData' => [
                'id_livre' => (string) $exemplaire['id_livre'],
                'code' => (string) $exemplaire['code'],
                'id_etat' => (string) $exemplaire['id_etat'],
            ],
        ]);
    }

    public function updateExemplaire($id = null): void
    {
        $exemplaire = $this->findOr404($id);
        if ($exemplaire === null) {
            return;
        }

        $exemplaireId = (int) $exemplaire['id'];
        $rawData = $this->app->request()->data->getData();
        [$data, $errors] = $this->exemplaireModel->validateInput(is_array($rawData) ? $rawData : [], $exemplaireId);

        if (!empty($errors)) {
            $this->app->response()->status(422);
            $this->app->render(RoleView::path('exemplaires/form'), [
                'mode' => 'edit',
                'actionUrl' => '/exemplaires/' . $exemplaireId . '/modifier',
                'livres' => $this->livreModel->getPaginated(1000, 0),
                'etats' => $this->etatModel->getAll(),
                'errors' => $errors,
                'formData' => [
                    'id_livre' => $data['id_livre'] > 0 ? (string) $data['id_livre'] : '',
                    'code' => $data['code'],
                    'id_etat' => $data['id_etat'] > 0 ? (string) $data['id_etat'] : '',
                ],
            ]);
            return;
        }

        $this->exemplaireModel->update(
            $exemplaireId,
            $data['id_livre'],
            $data['code'],
            $data['id_etat']
        );

        $this->app->redirect('/exemplaires/' . $exemplaireId . '?success=Exemplaire+modifi%C3%A9+avec+succ%C3%A8s.');
    }

    public function deleteExemplaire($id = null): void
    {
        $exemplaire = $this->findOr404($id);
        if ($exemplaire === null) {
            return;
        }

        $this->app->render(RoleView::path('exemplaires/delete'), [
            'exemplaire' => $exemplaire,
        ]);
    }

    public function confirmDeleteExemplaire($id = null): void
    {
        $exemplaire = $this->findOr404($id);
        if ($exemplaire === null) {
            return;
        }

        $exemplaireId = (int) $exemplaire['id'];
        $journal = new JournalModel($this->app->db());
        if (!$journal->executerEtEnregistrer(
            (int) $_SESSION['user']['id'],
            'suppression_exemplaire',
            'exemplaire #' . $exemplaireId,
            function () use ($exemplaireId): bool {
                return $this->exemplaireModel->delete($exemplaireId);
            }
        )) {
            $this->app->redirect('/exemplaires?error=Suppression+impossible.');
            return;
        }

        $this->app->redirect('/exemplaires?success=Exemplaire+supprim%C3%A9+avec+succ%C3%A8s.');
    }

    private function findOr404($id): ?array
    {
        $idInt = filter_var($id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $exemplaire = $idInt !== false ? $this->exemplaireModel->getById((int) $idInt) : null;

        if ($exemplaire === null) {
            $this->app->response()->status(404);
            $this->app->render('errors/404', [
                'message' => 'Exemplaire introuvable.',
            ]);
            return null;
        }

        return $exemplaire;
    }
}
