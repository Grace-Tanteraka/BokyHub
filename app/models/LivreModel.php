<?php

declare(strict_types=1);

namespace app\models;

use PDO;

class LivreModel
{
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
    public function create(string $titre, string $auteur, ?int $annee, string $prix, int $idCategorie): int
    {
        $sql = 'INSERT INTO livre (titre, auteur, annee, prix, id_categorie, supprime, date_suppression)
            VALUES (:titre, :auteur, :annee, :prix, :id_categorie, 0, NULL)';

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':titre', $titre, PDO::PARAM_STR);
        $stmt->bindValue(':auteur', $auteur, PDO::PARAM_STR);

        if ($annee === null) {
            $stmt->bindValue(':annee', null, PDO::PARAM_NULL);
        } else {
            $stmt->bindValue(':annee', $annee, PDO::PARAM_INT);
        }

        $stmt->bindValue(':prix', $prix, PDO::PARAM_STR);
        $stmt->bindValue(':id_categorie', $idCategorie, PDO::PARAM_INT);
        $stmt->execute();

        return (int) $this->db->lastInsertId();
    }

    /**
     * Met à jour un livre actif existant.
     */
    public function update(int $id, string $titre, string $auteur, ?int $annee, string $prix, int $idCategorie): bool
    {
        $sql = 'UPDATE livre
            SET titre = :titre,
                auteur = :auteur,
                annee = :annee,
                prix = :prix,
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
}
