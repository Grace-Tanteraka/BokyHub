<?php

namespace app\controllers;

use app\utils\RoleView;
use app\utils\Csrf;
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

    /**
     * Liste des livres avec recherche, filtres, tri et pagination.
     * Tout vient de l'adresse (GET), par exemple :
     * /livres?q=dune&categorie=2&statut=disponible&tri=titre&ordre=asc&page=2
     */
    public function listLivres(): void
    {
        $limit = 10;
        $requete = $this->app->request()->query->getData();
        $requete = is_array($requete) ? $requete : [];

        // 1. Lecture et validation des paramètres (on ne fait jamais confiance à l'adresse)
        $anneeMax = (int) date('Y');
        $entierOuNull = static function ($valeur, int $min, int $max): ?int {
            $nombre = filter_var($valeur, FILTER_VALIDATE_INT, ['options' => ['min_range' => $min, 'max_range' => $max]]);
            return $nombre === false ? null : (int) $nombre;
        };

        $criteres = [
            'q'            => mb_substr(trim((string) ($requete['q'] ?? '')), 0, 100),
            'id_categorie' => $entierOuNull($requete['categorie'] ?? null, 1, PHP_INT_MAX),
            'statut'       => in_array($requete['statut'] ?? '', ['disponible', 'indisponible'], true) ? $requete['statut'] : '',
            'annee_min'    => $entierOuNull($requete['annee_min'] ?? null, 1000, $anneeMax),
            'annee_max'    => $entierOuNull($requete['annee_max'] ?? null, 1000, $anneeMax),
        ];

        // Bornes inversées : on les remet dans l'ordre plutôt que d'afficher une liste vide
        if ($criteres['annee_min'] !== null && $criteres['annee_max'] !== null && $criteres['annee_min'] > $criteres['annee_max']) {
            [$criteres['annee_min'], $criteres['annee_max']] = [$criteres['annee_max'], $criteres['annee_min']];
        }

        $tri = in_array($requete['tri'] ?? '', ['titre', 'auteur', 'annee', 'categorie'], true) ? $requete['tri'] : '';
        $ordre = ($requete['ordre'] ?? '') === 'desc' ? 'desc' : 'asc';

        // 2. Requêtes SQL : le total d'abord, pour borner la page demandée
        $total = $this->livreModel->countSearch($criteres);
        $totalPages = max(1, (int) ceil($total / $limit));
        $page = min(max(1, (int) ($requete['page'] ?? 1)), $totalPages);

        $livres = $this->livreModel->search($criteres, $tri, $ordre, $limit, ($page - 1) * $limit);

        // 3. Paramètres à conserver dans les liens (tri, pagination) et dans le formulaire
        $params = [
            'q'         => $criteres['q'],
            'categorie' => $criteres['id_categorie'],
            'statut'    => $criteres['statut'],
            'annee_min' => $criteres['annee_min'],
            'annee_max' => $criteres['annee_max'],
            'tri'       => $tri,
            'ordre'     => $tri !== '' ? $ordre : '',
        ];
        $filtresActifs = ($criteres['q'] !== '' || $criteres['id_categorie'] !== null || $criteres['statut'] !== ''
            || $criteres['annee_min'] !== null || $criteres['annee_max'] !== null);

        $this->app->render(RoleView::path('livres/list'), [
            'livres'        => $livres,
            'total'         => $total,
            'currentPage'   => $page,
            'totalPages'    => $totalPages,
            'categories'    => $this->categorieModel->getCategories(),
            'filtres'       => $criteres,
            'params'        => $params,
            'tri'           => $tri,
            'ordre'         => $ordre,
            'filtresActifs' => $filtresActifs,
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

    public function listCorbeille(): void
    {
        $this->app->render(RoleView::path('corbeille'), [
            'livres' => $this->livreModel->getDeletedBooks(),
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

    public function deleteLivrePermanently($id = null): void
    {
        $livre = $this->findDeletedLivreOr404($id);
        if ($livre === null) {
            return;
        }

        $this->app->render(RoleView::path('livres/delete-permanently'), [
            'livre' => $livre,
        ]);
    }

    public function confirmDeleteLivrePermanently($id = null): void
    {
        $csrfToken = $this->app->request()->data->csrf ?? null;
        if (!is_string($csrfToken) || !Csrf::verify($csrfToken)) {
            $this->app->redirect('/corbeille?error=Jeton+de+s%C3%A9curit%C3%A9+invalide.+R%C3%A9essayez.');
            return;
        }

        $livre = $this->findDeletedLivreOr404($id);
        if ($livre === null) {
            return;
        }

        if (!$this->livreModel->deletePermanently((int) $livre['id'])) {
            $this->app->redirect('/corbeille?error=Suppression+impossible+tant+que+des+exemplaires+sont+li%C3%A9s+%C3%A0+ce+livre.');
            return;
        }

        $this->app->redirect('/corbeille?success=Livre+supprim%C3%A9+d%C3%A9finitivement.');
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
     * @return array<string, mixed>|null
     */
    private function findDeletedLivreOr404($id): ?array
    {
        $idInt = filter_var($id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $livre = $idInt !== false ? $this->livreModel->findDeletedById((int) $idInt) : null;

        if ($livre === null) {
            $this->app->response()->status(404);
            $this->app->render('errors/404', [
                'message' => 'Livre introuvable dans la corbeille.',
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
