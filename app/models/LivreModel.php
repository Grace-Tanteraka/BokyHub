<?php

declare(strict_types=1);

namespace app\models;

use PDO;

class LivreModel
{
    private const STOCK_DISPONIBLE_SQL = "(SELECT COUNT(*)
                                           FROM exemplaire e
                                           INNER JOIN etat_exemplaire s ON s.id = e.id_etat
                                           WHERE e.id_livre = l.id
                                             AND s.nom = 'disponible'
                                             AND NOT EXISTS (
                                                 SELECT 1
                                                 FROM detail_emprunt d
                                                 INNER JOIN emprunt em ON em.id = d.id_emprunt
                                                 WHERE d.id_exemplaire = e.id
                                                   AND em.status IN ('draft', 'validated', 'delivered')
                                                   AND em.date_retour_reelle IS NULL
                                             ))";

    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    /**
     * Compte le nombre total de livres actifs (non supprimés).
     */
    public function countAll(): int
    {
        $sql = 'SELECT COUNT(*) FROM livre WHERE supprime = 0';
        $stmt = $this->db->query($sql);

        return (int) $stmt->fetchColumn();
    }

    /**
     * Récupère une page de livres actifs avec le nom de leur catégorie.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getPaginated(int $limit, int $offset): array
    {
        $limit = max(1, $limit);
        $offset = max(0, $offset);

        $sql = 'SELECT
                    l.id,
                    l.titre,
                    l.auteur,
                    l.annee,
                    l.prix,
                    l.id_categorie,
                    c.nom AS categorie_nom
                FROM livre l
                INNER JOIN categorie c ON l.id_categorie = c.id
                WHERE l.supprime = 0
                ORDER BY l.id DESC
                LIMIT :limit OFFSET :offset';

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function getDeletedBooks(): array
    {
        $sql = 'SELECT l.id, l.titre, l.auteur, l.prix, l.date_suppression,
                       c.nom AS categorie_nom,
                       (SELECT COUNT(*) FROM exemplaire e WHERE e.id_livre = l.id) AS nombre_exemplaires
                FROM livre l
                INNER JOIN categorie c ON c.id = l.id_categorie
                WHERE l.supprime = 1
                ORDER BY l.date_suppression DESC, l.id DESC';

        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * @return array<string, mixed>|null
     */
    public function findDeletedById(int $id): ?array
    {
        if ($id <= 0) {
            return null;
        }

        $stmt = $this->db->prepare(
            'SELECT l.id, l.titre, l.auteur, l.annee, l.prix, l.date_suppression,
                    c.nom AS categorie_nom,
                    (SELECT COUNT(*) FROM exemplaire e WHERE e.id_livre = l.id) AS nombre_exemplaires
             FROM livre l
             INNER JOIN categorie c ON c.id = l.id_categorie
             WHERE l.id = :id AND l.supprime = 1
             LIMIT 1'
        );
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        $livre = $stmt->fetch(PDO::FETCH_ASSOC);

        return $livre !== false ? $livre : null;
    }


    /**
     * Colonnes de tri autorisées (liste blanche) : la clé vient de l'adresse,
     * la valeur est l'expression SQL réellement utilisée.
     * On n'insère JAMAIS directement le texte reçu dans la requête.
     */
    private const TRIS_AUTORISES = [
        'titre'     => 'l.titre COLLATE NOCASE',
        'auteur'    => 'l.auteur COLLATE NOCASE',
        'annee'     => 'l.annee IS NULL, l.annee',   // les livres sans année en dernier
        'categorie' => 'c.nom COLLATE NOCASE',
        'prix'      => 'l.prix',
    ];

    /**
     * Construit la clause WHERE commune à la liste et au comptage.
     *
     * @param array{q?: string, id_categorie?: ?int, statut?: string, annee_min?: ?int, annee_max?: ?int, prix_min?: ?string, prix_max?: ?string, stock_bas?: bool} $criteres
     * @param array<string, array{0: mixed, 1: int}> $liaisons rempli avec les valeurs à lier (nom => [valeur, type PDO])
     */
    private function construireWhere(array $criteres, array &$liaisons): string
    {
        $conditions = ['l.supprime = 0'];

        // Recherche textuelle sur le titre ou l'auteur (les % et _ saisis sont échappés)
        $q = (string) ($criteres['q'] ?? '');
        if ($q !== '') {
            $conditions[] = "(l.titre LIKE :q ESCAPE '\\' OR l.auteur LIKE :q ESCAPE '\\')";
            $liaisons[':q'] = ['%' . addcslashes($q, '%_\\') . '%', PDO::PARAM_STR];
        }

        // Filtre par catégorie
        if (!empty($criteres['id_categorie'])) {
            $conditions[] = 'l.id_categorie = :id_categorie';
            $liaisons[':id_categorie'] = [(int) $criteres['id_categorie'], PDO::PARAM_INT];
        }

        // Filtre par statut : au moins un exemplaire disponible, ou aucun
        $existeDisponible = "EXISTS (SELECT 1 FROM exemplaire e
                                     INNER JOIN etat_exemplaire s ON e.id_etat = s.id
                                     WHERE e.id_livre = l.id AND s.nom = 'disponible')";
        $statut = (string) ($criteres['statut'] ?? '');
        if ($statut === 'disponible') {
            $conditions[] = $existeDisponible;
        } elseif ($statut === 'indisponible') {
            $conditions[] = 'NOT ' . $existeDisponible;
        }

        // Filtre par année de parution (bornes incluses)
        if (!empty($criteres['annee_min'])) {
            $conditions[] = 'l.annee >= :annee_min';
            $liaisons[':annee_min'] = [(int) $criteres['annee_min'], PDO::PARAM_INT];
        }
        if (!empty($criteres['annee_max'])) {
            $conditions[] = 'l.annee <= :annee_max';
            $liaisons[':annee_max'] = [(int) $criteres['annee_max'], PDO::PARAM_INT];
        }

        foreach (['prix_min' => '>=', 'prix_max' => '<='] as $cle => $operateur) {
            if (isset($criteres[$cle]) && $criteres[$cle] !== '') {
                $conditions[] = 'l.prix ' . $operateur . ' :' . $cle;
                $liaisons[':' . $cle] = [(string) $criteres[$cle], PDO::PARAM_STR];
            }
        }

        if (!empty($criteres['stock_bas'])) {
            $conditions[] = 'l.seuil_stock IS NOT NULL AND ' . self::STOCK_DISPONIBLE_SQL . ' <= l.seuil_stock';
        }

        return 'WHERE ' . implode(' AND ', $conditions);
    }

    /**
     * Compte les livres actifs qui correspondent aux critères (pour la pagination).
     *
     * @param array<string, mixed> $criteres
     */
    public function countSearch(array $criteres): int
    {
        $liaisons = [];
        $where = $this->construireWhere($criteres, $liaisons);

        $sql = 'SELECT COUNT(*)
                FROM livre l
                INNER JOIN categorie c ON l.id_categorie = c.id
                ' . $where;

        $stmt = $this->db->prepare($sql);
        foreach ($liaisons as $nom => [$valeur, $type]) {
            $stmt->bindValue($nom, $valeur, $type);
        }
        $stmt->execute();

        return (int) $stmt->fetchColumn();
    }

    public function countLowStock(): int
    {
        return $this->countSearch(['stock_bas' => true]);
    }

    /**
     * Récupère une page de livres actifs : recherche, filtres et tri sont faits
     * dans la requête SQL, donc sur l'ensemble des données (pas seulement la page).
     *
     * @param array<string, mixed> $criteres
     * @return array<int, array<string, mixed>>
     */
    public function search(array $criteres, string $tri, string $ordre, int $limit, int $offset): array
    {
        $limit = max(1, $limit);
        $offset = max(0, $offset);

        $liaisons = [];
        $where = $this->construireWhere($criteres, $liaisons);

        // Tri : colonne prise dans la liste blanche, sens limité à ASC ou DESC
        if (isset(self::TRIS_AUTORISES[$tri])) {
            $sens = strtolower($ordre) === 'desc' ? 'DESC' : 'ASC';
            $orderBy = self::TRIS_AUTORISES[$tri] . ' ' . $sens . ', l.id DESC';
        } else {
            $orderBy = 'l.id DESC'; // par défaut : les plus récents d'abord
        }

        $sql = "SELECT
                    l.id,
                    l.titre,
                    l.auteur,
                    l.annee,
                    l.prix,
                    l.seuil_stock,
                    l.id_categorie,
                    c.nom AS categorie_nom,
                    " . self::STOCK_DISPONIBLE_SQL . " AS nb_disponibles
                FROM livre l
                INNER JOIN categorie c ON l.id_categorie = c.id
                {$where}
                ORDER BY {$orderBy}
                LIMIT :limit OFFSET :offset";

        $stmt = $this->db->prepare($sql);
        foreach ($liaisons as $nom => [$valeur, $type]) {
            $stmt->bindValue($nom, $valeur, $type);
        }
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Récupère un livre actif par son identifiant avec sa catégorie.
     *
     * @return array<string, mixed>|null
     */
    public function findActiveById(int $id): ?array
    {
        if ($id <= 0) {
            return null;
        }

        $sql = 'SELECT
                l.id,
                l.titre,
                l.auteur,
                l.annee,
                l.prix,
                l.seuil_stock,
                l.id_categorie,
                c.nom AS categorie_nom
            FROM livre l
            INNER JOIN categorie c ON l.id_categorie = c.id
            WHERE l.id = :id AND l.supprime = 0
            LIMIT 1';

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        $livre = $stmt->fetch(PDO::FETCH_ASSOC);

        return $livre !== false ? $livre : null;
    }


    /**
     * Insère un nouveau livre actif et retourne son ID.
     */
    public function create(
        string $titre,
        string $auteur,
        ?int $annee,
        string $prix,
        int $idCategorie,
        int $seuilStock
    ): int
    {
        $sql = 'INSERT INTO livre (titre, auteur, annee, prix, seuil_stock, id_categorie, supprime, date_suppression)
            VALUES (:titre, :auteur, :annee, :prix, :seuil_stock, :id_categorie, 0, NULL)';

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':titre', $titre, PDO::PARAM_STR);
        $stmt->bindValue(':auteur', $auteur, PDO::PARAM_STR);

        if ($annee === null) {
            $stmt->bindValue(':annee', null, PDO::PARAM_NULL);
        } else {
            $stmt->bindValue(':annee', $annee, PDO::PARAM_INT);
        }

        $stmt->bindValue(':prix', $prix, PDO::PARAM_STR);
        $stmt->bindValue(':seuil_stock', $seuilStock, PDO::PARAM_INT);
        $stmt->bindValue(':id_categorie', $idCategorie, PDO::PARAM_INT);
        $stmt->execute();

        return (int) $this->db->lastInsertId();
    }

    /**
     * Met à jour un livre actif existant.
     */
    public function update(
        int $id,
        string $titre,
        string $auteur,
        ?int $annee,
        string $prix,
        int $idCategorie,
        int $seuilStock
    ): bool
    {
        $sql = 'UPDATE livre
            SET titre = :titre,
                auteur = :auteur,
                annee = :annee,
                prix = :prix,
                seuil_stock = :seuil_stock,
                id_categorie = :id_categorie
            WHERE id = :id AND supprime = 0';

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->bindValue(':titre', $titre, PDO::PARAM_STR);
        $stmt->bindValue(':auteur', $auteur, PDO::PARAM_STR);

        if ($annee === null) {
            $stmt->bindValue(':annee', null, PDO::PARAM_NULL);
        } else {
            $stmt->bindValue(':annee', $annee, PDO::PARAM_INT);
        }

        $stmt->bindValue(':prix', $prix, PDO::PARAM_STR);
        $stmt->bindValue(':seuil_stock', $seuilStock, PDO::PARAM_INT);
        $stmt->bindValue(':id_categorie', $idCategorie, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->rowCount() > 0;
    }

    /**
     * Effectue la suppression logique d'un livre actif (corbeille).
     */
    public function softDelete(int $id): bool
    {
        $sql = 'UPDATE livre
            SET supprime = 1,
                date_suppression = date(\'now\')
            WHERE id = :id AND supprime = 0';

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->rowCount() > 0;
    }

    /**
     * Restaure un livre depuis la corbeille.
     */
    public function restore(int $id): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE livre
             SET supprime = 0,
                 date_suppression = NULL
             WHERE id = :id AND supprime = 1'
        );
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->rowCount() === 1;
    }

    public function deletePermanently(int $id): bool
    {
        $stmt = $this->db->prepare(
            'DELETE FROM livre
             WHERE id = :id
               AND supprime = 1
               AND NOT EXISTS (
                   SELECT 1
                   FROM exemplaire e
                   WHERE e.id_livre = livre.id
               )'
        );
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->rowCount() === 1;
    }
}
