<?php

namespace app\controllers;

use app\utils\RoleView;

use flight\Engine;
use app\models\JournalModel;
use app\models\UtilisateurModel;

class JournalController
{
    protected Engine $app;
    protected JournalModel $journalModel;
    protected UtilisateurModel $utilisateurModel;

    public function __construct($app)
    {
        $this->app = $app;
        $this->journalModel = new JournalModel($app->db());
        $this->utilisateurModel = new UtilisateurModel($app->db());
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

    public function creerJournal(): void
    {
        $this->app->render(RoleView::path('journaux/form'), [
            'mode' => 'create',
            'actionUrl' => '/journaux/creer',
            'utilisateurs' => $this->utilisateurModel->getAll(),
            'errors' => [],
            'formData' => [
                'id_utilisateur' => '',
                'action' => '',
                'cible' => '',
            ],
        ]);
    }

    public function storeJournal(): void
    {
        $rawData = $this->app->request()->data->getData();
        [$data, $errors] = $this->journalModel->validateInput(is_array($rawData) ? $rawData : []);

        if (!empty($errors)) {
            $this->app->response()->status(422);
            $this->app->render(RoleView::path('journaux/form'), [
                'mode' => 'create',
                'actionUrl' => '/journaux/creer',
                'utilisateurs' => $this->utilisateurModel->getAll(),
                'errors' => $errors,
                'formData' => [
                    'id_utilisateur' => $data['id_utilisateur'] !== null ? (string) $data['id_utilisateur'] : '',
                    'action' => $data['action'],
                    'cible' => $data['cible'],
                ],
            ]);
            return;
        }

        $newId = $this->journalModel->create(
            $data['id_utilisateur'],
            $data['action'],
            $data['cible']
        );

        $this->app->redirect('/journaux/' . $newId . '?success=Entr%C3%A9e+ajout%C3%A9e+avec+succ%C3%A8s.');
    }

    public function editJournal($id = null): void
    {
        $journal = $this->findOr404($id);
        if ($journal === null) {
            return;
        }

        $this->app->render(RoleView::path('journaux/form'), [
            'mode' => 'edit',
            'actionUrl' => '/journaux/' . (int) $journal['id'] . '/modifier',
            'utilisateurs' => $this->utilisateurModel->getAll(),
            'errors' => [],
            'formData' => [
                'id_utilisateur' => $journal['id_utilisateur'] !== null ? (string) $journal['id_utilisateur'] : '',
                'action' => (string) $journal['action'],
                'cible' => (string) $journal['cible'],
            ],
        ]);
    }

    public function updateJournal($id = null): void
    {
        $journal = $this->findOr404($id);
        if ($journal === null) {
            return;
        }

        $journalId = (int) $journal['id'];
        $rawData = $this->app->request()->data->getData();
        [$data, $errors] = $this->journalModel->validateInput(is_array($rawData) ? $rawData : []);

        if (!empty($errors)) {
            $this->app->response()->status(422);
            $this->app->render(RoleView::path('journaux/form'), [
                'mode' => 'edit',
                'actionUrl' => '/journaux/' . $journalId . '/modifier',
                'utilisateurs' => $this->utilisateurModel->getAll(),
                'errors' => $errors,
                'formData' => [
                    'id_utilisateur' => $data['id_utilisateur'] !== null ? (string) $data['id_utilisateur'] : '',
                    'action' => $data['action'],
                    'cible' => $data['cible'],
                ],
            ]);
            return;
        }

        $this->journalModel->update(
            $journalId,
            $data['id_utilisateur'],
            $data['action'],
            $data['cible']
        );

        $this->app->redirect('/journaux/' . $journalId . '?success=Entr%C3%A9e+modifi%C3%A9e+avec+succ%C3%A8s.');
    }

    public function deleteJournal($id = null): void
    {
        $journal = $this->findOr404($id);
        if ($journal === null) {
            return;
        }

        $this->app->render(RoleView::path('journaux/delete'), [
            'journal' => $journal,
        ]);
    }

    public function confirmDeleteJournal($id = null): void
    {
        $journal = $this->findOr404($id);
        if ($journal === null) {
            return;
        }

        $this->journalModel->delete((int) $journal['id']);
        $this->app->redirect('/journaux?success=Entr%C3%A9e+supprim%C3%A9e+avec+succ%C3%A8s.');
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
}
