<?php

declare(strict_types=1);

namespace app\models;

use PDO;

class LangueModel
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function countAll(): int
    {
        $stmt = $this->db->query('SELECT COUNT(*) FROM langue');
        return (int) $stmt->fetchColumn();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function getAll(): array
    {
        $stmt = $this->db->query('SELECT id, code, libelle FROM langue ORDER BY code ASC');
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function getPaginated(int $limit, int $offset): array
    {
        $limit = max(1, $limit);
        $offset = max(0, $offset);

        $stmt = $this->db->prepare('SELECT id, code, libelle FROM langue ORDER BY id DESC LIMIT :limit OFFSET :offset');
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

        $stmt = $this->db->prepare('SELECT id, code, libelle FROM langue WHERE id = :id LIMIT 1');
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row !== false ? $row : null;
    }

    public function create(string $code, ?string $libelle): int
    {
        $stmt = $this->db->prepare('INSERT INTO langue (code, libelle) VALUES (:code, :libelle)');
        $stmt->bindValue(':code', $code, PDO::PARAM_STR);
        $stmt->bindValue(':libelle', $libelle, $libelle === null ? PDO::PARAM_NULL : PDO::PARAM_STR);
        $stmt->execute();

        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, string $code, ?string $libelle): bool
    {
        $stmt = $this->db->prepare('UPDATE langue SET code = :code, libelle = :libelle WHERE id = :id');
        $stmt->bindValue(':code', $code, PDO::PARAM_STR);
        $stmt->bindValue(':libelle', $libelle, $libelle === null ? PDO::PARAM_NULL : PDO::PARAM_STR);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);

        return $stmt->execute();
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM langue WHERE id = :id');
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);

        return $stmt->execute();
    }

    /**
     * @param array<string, mixed> $input
     * @return array{0: array{code: string, libelle: ?string}, 1: array<string, string>}
     */
    public function validateInput(array $input, ?int $excludeId = null): array
    {
        $code = trim((string) ($input['code'] ?? ''));
        $libelleRaw = trim((string) ($input['libelle'] ?? ''));
        $libelle = $libelleRaw !== '' ? $libelleRaw : null;
        $errors = [];

        if ($code === '') {
            $errors['code'] = 'Le code est obligatoire.';
        } elseif (mb_strlen($code) > 10) {
            $errors['code'] = 'Le code ne doit pas dépasser 10 caractères.';
        } else {
            $sql = 'SELECT id FROM langue WHERE code = :code';
            if ($excludeId !== null) {
                $sql .= ' AND id != :id';
            }
            $stmt = $this->db->prepare($sql . ' LIMIT 1');
            $stmt->bindValue(':code', $code, PDO::PARAM_STR);
            if ($excludeId !== null) {
                $stmt->bindValue(':id', $excludeId, PDO::PARAM_INT);
            }
            $stmt->execute();
            if ($stmt->fetch() !== false) {
                $errors['code'] = 'Ce code de langue existe déjà.';
            }
        }

        if ($libelle !== null && mb_strlen($libelle) > 255) {
            $errors['libelle'] = 'Le libellé ne doit pas dépasser 255 caractères.';
        }

        return [['code' => $code, 'libelle' => $libelle], $errors];
    }
}
