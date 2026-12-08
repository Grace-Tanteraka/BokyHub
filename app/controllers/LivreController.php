<?php

namespace app\controllers;

use app\utils\RoleView;
use flight\Engine;
use app\models\LivreModel;
use app\models\CategorieModel;

class LivreController
{

    protected Engine $app;
    protected LivreModel $livreModel;
    protected CategorieModel $categorieModel;

    public function __construct($app)
    {
        $this->app = $app;
        $this->livreModel = new LivreModel($app->db());
        $this->categorieModel = new CategorieModel($app->db());
    }

    public function listLivres($page = 1, $limit = 10)
    {
        $page = max(1, (int) $page);
        $limit = max(1, (int) $limit);
        $offset = ($page - 1) * $limit;

        $livres = $this->livreModel->getPaginated($limit, $offset);
        $totalLivres = $this->livreModel->countAll();
        $totalPages = ceil($totalLivres / $limit);

        // Render the view with the list of livres and pagination info
        $this->app->render(RoleView::path('livres/list'), [
            'livres' => $livres,
            'currentPage' => $page,
            'totalPages' => $totalPages,
        ]);
    }

    public function showLivre($id): void
    {
        $livre = $this->findLivreOr404($id);
        if ($livre === null) {
            return;
        }

        $this->app->render(RoleView::path('livres/detail'), [
            'livre' => $livre,
        ]);
    }

    /**
     * Affiche le formulaire de création d'un livre (GET /livres/creer).
     */
    public function creerLivre(): void
    {
        $this->app->render(RoleView::path('livres/form'), [
            'mode' => 'create',
            'actionUrl' => '/livres/creer',
            'categories' => $this->categorieModel->getCategories(),
            'errors' => [],
            'formData' => [
                'titre' => '',
                'auteur' => '',
                'annee' => '',
                'prix' => '0.00',
                'id_categorie' => '',
            ],
        ]);
    }

    /**
     * Traite la soumission du formulaire de création (POST /livres/creer).
     */
    public function storeLivre(): void
    {
        $rawData = $this->app->request()->data->getData();
        [$data, $errors] = $this->validateLivreInput(is_array($rawData) ? $rawData : []);

        if (!empty($errors)) {
            $this->app->response()->status(422);
            $this->app->render(RoleView::path('livres/form'), [
                'mode' => 'create',
                'actionUrl' => '/livres/creer',
                'categories' => $this->categorieModel->getCategories(),
                'errors' => $errors,
                'formData' => [
                    'titre' => $data['titre'],
                    'auteur' => $data['auteur'],
                    'annee' => $data['annee'] !== null ? (string) $data['annee'] : '',
                    'prix' => $data['prix'],
                    'id_categorie' => $data['id_categorie'] > 0 ? (string) $data['id_categorie'] : '',
                ],
            ]);
            return;
        }

        $newId = $this->livreModel->create(
            $data['titre'],
            $data['auteur'],
            $data['annee'],
            $data['prix'],
            $data['id_categorie']
        );

        $this->app->redirect('/livres/' . $newId . '?success=Livre+ajout%C3%A9+avec+succ%C3%A8s.');
    }

    /**
     * Affiche le formulaire de modification d'un livre (GET /livres/@id/modifier).
     */
    public function editLivre($id = null): void
    {
        $livre = $this->findLivreOr404($id);
        if ($livre === null) {
            return;
        }

        $this->app->render(RoleView::path('livres/form'), [
            'mode' => 'edit',
            'actionUrl' => '/livres/' . (int) $livre['id'] . '/modifier',
            'categories' => $this->categorieModel->getCategories(),
            'errors' => [],
            'formData' => [
                'titre' => (string) $livre['titre'],
                'auteur' => (string) $livre['auteur'],
                'annee' => $livre['annee'] !== null ? (string) $livre['annee'] : '',
                'prix' => (string) $livre['prix'],
                'id_categorie' => (string) $livre['id_categorie'],
            ],
        ]);
    }

    /**
     * Traite la soumission de modification d'un livre (POST /livres/@id/modifier).
     */
    public function updateLivre($id = null): void
    {
        $livre = $this->findLivreOr404($id);
        if ($livre === null) {
            return;
        }

        $livreId = (int) $livre['id'];
        $rawData = $this->app->request()->data->getData();
        [$data, $errors] = $this->validateLivreInput(is_array($rawData) ? $rawData : []);

        if (!empty($errors)) {
            $this->app->response()->status(422);
            $this->app->render(RoleView::path('livres/form'), [
                'mode' => 'edit',
                'actionUrl' => '/livres/' . $livreId . '/modifier',
                'categories' => $this->categorieModel->getCategories(),
                'errors' => $errors,
                'formData' => [
                    'titre' => $data['titre'],
                    'auteur' => $data['auteur'],
                    'annee' => $data['annee'] !== null ? (string) $data['annee'] : '',
                    'prix' => $data['prix'],
                    'id_categorie' => $data['id_categorie'] > 0 ? (string) $data['id_categorie'] : '',
                ],
            ]);
            return;
        }

        $this->livreModel->update(
            $livreId,
            $data['titre'],
            $data['auteur'],
            $data['annee'],
            $data['prix'],
            $data['id_categorie']
        );

        $this->app->redirect('/livres/' . $livreId . '?success=Livre+modifi%C3%A9+avec+succ%C3%A8s.');
    }

    /**
     * Affiche la page de confirmation avant suppression logique (GET /livres/@id/supprimer).
     */
    public function deleteLivre($id = null): void
    {
        $livre = $this->findLivreOr404($id);
        if ($livre === null) {
            return;
        }

        $this->app->render(RoleView::path('livres/delete'), [
            'livre' => $livre,
        ]);
    }

    /**
     * Exécute la suppression logique après confirmation (POST /livres/@id/supprimer).
     */
    public function confirmDeleteLivre($id = null): void
    {
        $livre = $this->findLivreOr404($id);
        if ($livre === null) {
            return;
        }

        $this->livreModel->softDelete((int) $livre['id']);
        $this->app->redirect('/livres?success=Livre+supprim%C3%A9+avec+succ%C3%A8s.');
    }

    /**
     * Valide un ID et retourne le livre actif ou rend une 404.
     *
     * @return array<string, mixed>|null
     */
    private function findLivreOr404($id): ?array
    {
        $idInt = filter_var($id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $livre = $idInt !== false ? $this->livreModel->findActiveById((int) $idInt) : null;

        if ($livre === null) {
            $this->app->response()->status(404);
            $this->app->render('errors/404', [
                'message' => 'Livre introuvable ou déjà supprimé.',
            ]);
            return null;
        }

        return $livre;
    }

    /**
     * Validation côté serveur des champs d'un livre.
     *
     * @param array<string, mixed> $input
     * @return array{0: array{titre: string, auteur: string, annee: ?int, prix: string, id_categorie: int}, 1: array<string, string>}
     */
    private function validateLivreInput(array $input): array
    {
        $titre = trim((string) ($input['titre'] ?? ''));
        $auteur = trim((string) ($input['auteur'] ?? ''));
        $anneeRaw = trim((string) ($input['annee'] ?? ''));
        $prixInput = $input['prix'] ?? '';
        $prixRaw = is_scalar($prixInput) ? trim((string) $prixInput) : '';
        $catRaw = $input['id_categorie'] ?? '';

        $errors = [];

        if ($titre === '') {
            $errors['titre'] = 'Le titre est obligatoire.';
        } elseif (mb_strlen($titre) > 255) {
            $errors['titre'] = 'Le titre ne doit pas dépasser 255 caractères.';
        }

        if ($auteur === '') {
            $errors['auteur'] = "L'auteur est obligatoire.";
        } elseif (mb_strlen($auteur) > 255) {
            $errors['auteur'] = "L'auteur ne doit pas dépasser 255 caractères.";
        }

        $prix = $prixRaw;
        if (!preg_match('/^\d{1,8}(?:[.,]\d{1,2})?$/D', $prixRaw)) {
            $errors['prix'] = 'Le prix doit être compris entre 0 et 99 999 999,99.';
        } else {
            $prixParts = explode('.', str_replace(',', '.', $prixRaw), 2);
            $partieEntiere = ltrim($prixParts[0], '0');
            $partieEntiere = $partieEntiere !== '' ? $partieEntiere : '0';
            $prix = $partieEntiere . '.' . str_pad($prixParts[1] ?? '', 2, '0');
        }

        $annee = null;
        if ($anneeRaw !== '') {
            $anneeVal = filter_var($anneeRaw, FILTER_VALIDATE_INT);
            $currentYear = (int) date('Y');
            if ($anneeVal === false || $anneeVal < 1000 || $anneeVal > $currentYear) {
                $errors['annee'] = "L'année doit être un entier compris entre 1000 et " . $currentYear . '.';
            } else {
                $annee = (int) $anneeVal;
            }
        }

        $idCategorie = (int) filter_var($catRaw, FILTER_VALIDATE_INT);
        if ($idCategorie <= 0 || !$this->categorieModel->categoryExists($idCategorie)) {
            $errors['id_categorie'] = 'Veuillez sélectionner une catégorie valide.';
        }

        return [
            [
                'titre' => $titre,
                'auteur' => $auteur,
                'annee' => $annee,
                'prix' => $prix,
                'id_categorie' => $idCategorie,
            ],
            $errors,
        ];
    }
}
