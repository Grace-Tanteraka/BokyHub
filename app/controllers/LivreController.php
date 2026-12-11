<?php

namespace app\controllers;

use app\utils\Breadcrumb;
use app\utils\RoleView;
use app\utils\Csrf;
use flight\Engine;
use app\models\LivreModel;
use app\models\CategorieModel;
use app\models\JournalModel;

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
        $prixOuNull = static function ($valeur): ?string {
            if (!is_scalar($valeur)) {
                return null;
            }

            $prix = trim((string) $valeur);
            if ($prix === '' || !preg_match('/\A\d{1,8}(?:\.\d{1,2})?\z/D', $prix)) {
                return null;
            }

            [$entier, $decimales] = array_pad(explode('.', $prix, 2), 2, '');
            $entier = ltrim($entier, '0');

            return ($entier === '' ? '0' : $entier) . '.' . str_pad($decimales, 2, '0');
        };

        $criteres = [
            'q'            => mb_substr(trim((string) ($requete['q'] ?? '')), 0, 100),
            'id_categorie' => $entierOuNull($requete['categorie'] ?? null, 1, PHP_INT_MAX),
            'statut'       => in_array($requete['statut'] ?? '', ['disponible', 'indisponible'], true) ? $requete['statut'] : '',
            'annee_min'    => $entierOuNull($requete['annee_min'] ?? null, 1000, $anneeMax),
            'annee_max'    => $entierOuNull($requete['annee_max'] ?? null, 1000, $anneeMax),
            'prix_min'     => $prixOuNull($requete['prix_min'] ?? null),
            'prix_max'     => $prixOuNull($requete['prix_max'] ?? null),
            'stock_bas'    => ($requete['stock_bas'] ?? '') === '1',
        ];

        // Bornes inversées : on les remet dans l'ordre plutôt que d'afficher une liste vide
        if ($criteres['annee_min'] !== null && $criteres['annee_max'] !== null && $criteres['annee_min'] > $criteres['annee_max']) {
            [$criteres['annee_min'], $criteres['annee_max']] = [$criteres['annee_max'], $criteres['annee_min']];
        }
        if ($criteres['prix_min'] !== null && $criteres['prix_max'] !== null
            && (float) $criteres['prix_min'] > (float) $criteres['prix_max']) {
            [$criteres['prix_min'], $criteres['prix_max']] = [$criteres['prix_max'], $criteres['prix_min']];
        }

        $trisDisponibles = [
            'id_desc' => ['', 'desc'],
            'titre_asc' => ['titre', 'asc'],
            'titre_desc' => ['titre', 'desc'],
            'auteur_asc' => ['auteur', 'asc'],
            'auteur_desc' => ['auteur', 'desc'],
            'annee_desc' => ['annee', 'desc'],
            'annee_asc' => ['annee', 'asc'],
            'categorie_asc' => ['categorie', 'asc'],
            'categorie_desc' => ['categorie', 'desc'],
            'prix_asc' => ['prix', 'asc'],
            'prix_desc' => ['prix', 'desc'],
        ];
        $triDemande = is_string($requete['tri'] ?? null) ? $requete['tri'] : '';
        if (isset($trisDisponibles[$triDemande])) {
            [$tri, $ordre] = $trisDisponibles[$triDemande];
            $triSelectionne = $triDemande;
        } else {
            $tri = in_array($triDemande, ['titre', 'auteur', 'annee', 'categorie', 'prix'], true) ? $triDemande : '';
            $ordre = ($requete['ordre'] ?? '') === 'desc' ? 'desc' : 'asc';
            $triSelectionne = $tri !== '' ? $tri . '_' . $ordre : 'id_desc';
        }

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
            'prix_min'  => $criteres['prix_min'],
            'prix_max'  => $criteres['prix_max'],
            'stock_bas' => $criteres['stock_bas'] ? '1' : '',
            'tri'       => $tri,
            'ordre'     => $tri !== '' ? $ordre : '',
        ];
        $filtresActifs = ($criteres['q'] !== '' || $criteres['id_categorie'] !== null || $criteres['statut'] !== ''
            || $criteres['annee_min'] !== null || $criteres['annee_max'] !== null
            || $criteres['prix_min'] !== null || $criteres['prix_max'] !== null
            || $criteres['stock_bas']);

        $this->app->render(RoleView::path('livres/list'), [
            'livres'        => $livres,
            'total'         => $total,
            'currentPage'   => $page,
            'totalPages'    => $totalPages,
            'categories'    => $this->categorieModel->getCategories(),
            'filtres'       => $criteres,
            'params'        => $params,
            'tri'           => $tri,
            'triSelectionne' => $triSelectionne,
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
            'urlRetour' => $this->urlRetourListe(),
        ]);
    }

    public function listCorbeille(): void
    {
        $this->app->render(RoleView::path('corbeille'), [
            'livres' => $this->livreModel->getDeletedBooks(),
        ]);
    }

    public function restoreLivre($id = null): void
    {
        $livre = $this->findDeletedLivreOr404($id);
        if ($livre === null) {
            return;
        }

        if (!$this->livreModel->restore((int) $livre['id'])) {
            $this->app->redirect('/corbeille?error=La+restauration+du+livre+a+%C3%A9chou%C3%A9.');
            return;
        }

        $this->app->redirect('/corbeille?success=Livre+restaur%C3%A9+avec+succ%C3%A8s.');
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
                'seuil_stock' => '',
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
                    'seuil_stock' => $data['seuil_stock'] !== null ? (string) $data['seuil_stock'] : '',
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
            $data['id_categorie'],
            $data['seuil_stock']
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
            'actionUrl' => $this->urlAvecRetour('/livres/' . (int) $livre['id'] . '/modifier'),
            'urlRetour' => $this->urlRetourListe(),
            'categories' => $this->categorieModel->getCategories(),
            'errors' => [],
            'formData' => [
                'titre' => (string) $livre['titre'],
                'auteur' => (string) $livre['auteur'],
                'annee' => $livre['annee'] !== null ? (string) $livre['annee'] : '',
                'prix' => (string) $livre['prix'],
                'seuil_stock' => $livre['seuil_stock'] !== null ? (string) $livre['seuil_stock'] : '',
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
                'actionUrl' => $this->urlAvecRetour('/livres/' . $livreId . '/modifier'),
                'urlRetour' => $this->urlRetourListe(),
                'categories' => $this->categorieModel->getCategories(),
                'errors' => $errors,
                'formData' => [
                    'titre' => $data['titre'],
                    'auteur' => $data['auteur'],
                    'annee' => $data['annee'] !== null ? (string) $data['annee'] : '',
                    'prix' => $data['prix'],
                    'seuil_stock' => $data['seuil_stock'] !== null ? (string) $data['seuil_stock'] : '',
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
            $data['id_categorie'],
            $data['seuil_stock']
        );

        $this->app->redirect(
            $this->ajouterMessageQuery(
                $this->urlAvecRetour('/livres/' . $livreId),
                'success',
                'Livre modifié avec succès.'
            )
        );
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
            'urlRetour' => $this->urlRetourListe(),
            'actionUrl' => $this->urlAvecRetour('/livres/' . (int) $livre['id'] . '/supprimer'),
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

        $livreId = (int) $livre['id'];
        $journal = new JournalModel($this->app->db());
        if (!$journal->executerEtEnregistrer(
            (int) $_SESSION['user']['id'],
            'suppression_logique_livre',
            'livre #' . $livreId,
            function () use ($livreId): bool {
                return $this->livreModel->softDelete($livreId);
            }
        )) {
            $this->app->redirect($this->ajouterMessageQuery($this->urlRetourListe(), 'error', 'Suppression impossible.'));
            return;
        }

        $this->app->redirect(
            $this->ajouterMessageQuery($this->urlRetourListe(), 'success', 'Livre supprimé avec succès.')
        );
    }

    private function urlRetourListe(): string
    {
        $query = $this->app->request()->query->getData();
        $returnUrl = is_array($query) ? ($query['retour'] ?? null) : null;

        return Breadcrumb::validatedBookListUrl(is_string($returnUrl) ? $returnUrl : null) ?? '/livres';
    }

    private function urlAvecRetour(string $url): string
    {
        return $url . '?' . http_build_query(['retour' => $this->urlRetourListe()]);
    }

    private function ajouterMessageQuery(string $url, string $type, string $message): string
    {
        return $url . (str_contains($url, '?') ? '&' : '?') . http_build_query([$type => $message]);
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

        $livreId = (int) $livre['id'];
        $journal = new JournalModel($this->app->db());
        if (!$journal->executerEtEnregistrer(
            (int) $_SESSION['user']['id'],
            'suppression_definitive_livre',
            'livre #' . $livreId,
            function () use ($livreId): bool {
                return $this->livreModel->deletePermanently($livreId);
            }
        )) {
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
     * @return array{0: array{titre: string, auteur: string, annee: ?int, prix: string, seuil_stock: ?int, id_categorie: int}, 1: array<string, string>}
     */
    private function validateLivreInput(array $input): array
    {
        $titre = trim((string) ($input['titre'] ?? ''));
        $auteur = trim((string) ($input['auteur'] ?? ''));
        $anneeRaw = trim((string) ($input['annee'] ?? ''));
        $prixInput = $input['prix'] ?? '';
        $prixRaw = is_scalar($prixInput) ? trim((string) $prixInput) : '';
        $catRaw = $input['id_categorie'] ?? '';
        $seuilStockRaw = $input['seuil_stock'] ?? '';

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

        $seuilStock = is_scalar($seuilStockRaw)
            ? filter_var((string) $seuilStockRaw, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]])
            : false;
        if ($seuilStock === false) {
            $errors['seuil_stock'] = 'Saisissez un seuil de stock entier supérieur ou égal à 1.';
            $seuilStock = null;
        }

        return [
            [
                'titre' => $titre,
                'auteur' => $auteur,
                'annee' => $annee,
                'prix' => $prix,
                'seuil_stock' => $seuilStock,
                'id_categorie' => $idCategorie,
            ],
            $errors,
        ];
    }
}
