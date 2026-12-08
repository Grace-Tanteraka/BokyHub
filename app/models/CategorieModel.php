<?php

declare(strict_types=1);

namespace app\models;

use PDO;

class CategorieModel
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    /**
     * Récupère toutes les catégories triées par nom pour les formulaires.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getCategories(): array
    {
        $stmt = $this->db->query('SELECT id, nom FROM categorie ORDER BY nom ASC');
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Récupère une catégorie par son identifiant.
     *
     * @return array<string, mixed>|null
     */
    public function getById(int $categoryId): ?array
    {
        if ($categoryId <= 0) {
            return null;
        }

        $stmt = $this->db->prepare('SELECT id, nom FROM categorie WHERE id = :id LIMIT 1');
        $stmt->bindValue(':id', $categoryId, PDO::PARAM_INT);
        $stmt->execute();

        $category = $stmt->fetch(PDO::FETCH_ASSOC);

        return $category !== false ? $category : null;
    }


    /**
     * Vérifie si une catégorie existe.
     *
     * @param int $categoryId
     * @return bool
     */
    public function categoryExists(int $categoryId): bool
    {
        $category = $this->getById($categoryId);
        return $category !== null;
    }

    public function countAll(): int
    {
        $stmt = $this->db->query('SELECT COUNT(*) FROM categorie');
        return (int) $stmt->fetchColumn();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function getPaginated(int $limit, int $offset): array
    {
        $limit = max(1, $limit);
        $offset = max(0, $offset);

        $stmt = $this->db->prepare('SELECT id, nom FROM categorie ORDER BY id DESC LIMIT :limit OFFSET :offset');
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create(string $nom): int
    {
        $stmt = $this->db->prepare('INSERT INTO categorie (nom) VALUES (:nom)');
        $stmt->bindValue(':nom', $nom, PDO::PARAM_STR);
        $stmt->execute();

        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, string $nom): bool
    {
        $stmt = $this->db->prepare('UPDATE categorie SET nom = :nom WHERE id = :id');
        $stmt->bindValue(':nom', $nom, PDO::PARAM_STR);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);

        return $stmt->execute();
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM categorie WHERE id = :id');
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);

        return $stmt->execute();
    }

    /**
     * @param array<string, mixed> $input
     * @return array{0: array{nom: string}, 1: array<string, string>}
     */
    public function validateInput(array $input, ?int $excludeId = null): array
    {
        $nom = trim((string) ($input['nom'] ?? ''));
        $errors = [];

        if ($nom === '') {
            $errors['nom'] = 'Le nom est obligatoire.';
        } elseif (mb_strlen($nom) > 255) {
            $errors['nom'] = 'Le nom ne doit pas dépasser 255 caractères.';
        } else {
            $sql = 'SELECT id FROM categorie WHERE nom = :nom';
            if ($excludeId !== null) {
                $sql .= ' AND id != :id';
            }
            $stmt = $this->db->prepare($sql . ' LIMIT 1');
            $stmt->bindValue(':nom', $nom, PDO::PARAM_STR);
            if ($excludeId !== null) {
                $stmt->bindValue(':id', $excludeId, PDO::PARAM_INT);
            }
            $stmt->execute();
            if ($stmt->fetch() !== false) {
                $errors['nom'] = 'Cette catégorie existe déjà.';
            }
        }

        return [['nom' => $nom], $errors];
    }
}
