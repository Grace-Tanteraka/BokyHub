<?php

declare(strict_types=1);

namespace app\models;

use PDO;
use RuntimeException;

/**
 * Table `role`.
 * Les constantes reprennent les noms stockés dans la table (seed.sql). Elles servent à déclarer
 * les droits dans routes.php sans requête SQL. Correspondance avec le cahier des charges :
 * utilisateur = lecteur, gestionnaire = bibliothécaire, administrateur = admin.
 */
class RoleModel
{
    public const LECTEUR      = 'utilisateur';
    public const GESTIONNAIRE = 'gestionnaire';
    public const ADMIN        = 'administrateur';

    public const PERSONNEL = [self::GESTIONNAIRE, self::ADMIN];

    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    /** Tous les rôles (pour une liste déroulante côté administrateur, par exemple). */
    public function lister(): array
    {
        return $this->getAll();
    }

    /** @throws RuntimeException si le rôle n'existe pas en base */
    public function idParNom(string $nom): int
    {
        $stmt = $this->db->prepare('SELECT id FROM role WHERE nom = :nom LIMIT 1');
        $stmt->bindValue(':nom', $nom, PDO::PARAM_STR);
        $stmt->execute();
        $id = $stmt->fetchColumn();

        if ($id === false) {
            throw new RuntimeException("Rôle '$nom' introuvable dans la table role (seed.sql manquant ?)");
        }

        return (int) $id;
    }

    public function countAll(): int
    {
        $stmt = $this->db->query('SELECT COUNT(*) FROM role');
        return (int) $stmt->fetchColumn();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function getAll(): array
    {
        $stmt = $this->db->query('SELECT id, nom FROM role ORDER BY nom ASC');
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function getPaginated(int $limit, int $offset): array
    {
        $limit = max(1, $limit);
        $offset = max(0, $offset);

        $stmt = $this->db->prepare('SELECT id, nom FROM role ORDER BY id DESC LIMIT :limit OFFSET :offset');
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * @return array<string, mixed>|null
     */
    public function getById(int $id): ?array
    {
        if ($id <= 0) {
            return null;
        }

        $stmt = $this->db->prepare('SELECT id, nom FROM role WHERE id = :id LIMIT 1');
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row !== false ? $row : null;
    }

    public function create(string $nom): int
    {
        $stmt = $this->db->prepare('INSERT INTO role (nom) VALUES (:nom)');
        $stmt->bindValue(':nom', $nom, PDO::PARAM_STR);
        $stmt->execute();

        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, string $nom): bool
    {
        $stmt = $this->db->prepare('UPDATE role SET nom = :nom WHERE id = :id');
        $stmt->bindValue(':nom', $nom, PDO::PARAM_STR);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);

        return $stmt->execute();
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM role WHERE id = :id');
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
            $sql = 'SELECT id FROM role WHERE nom = :nom';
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
                $errors['nom'] = 'Ce rôle existe déjà.';
            }
        }

        return [['nom' => $nom], $errors];
    }
}