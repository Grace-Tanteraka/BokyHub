<?php

declare(strict_types=1);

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
}