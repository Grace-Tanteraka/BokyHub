<?php

declare(strict_types=1);

namespace app\models;

use PDO;

class JournalModel
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    /**
     * Enregistre une entrée dans le journal d'audit.
     */
    public function enregistrer(?int $idUtilisateur, string $action, string $cible): void
    {
        $this->create($idUtilisateur, $action, $cible);
    }

    public function countAll(): int
    {
        $stmt = $this->db->query('SELECT COUNT(*) FROM journal');
        return (int) $stmt->fetchColumn();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function getPaginated(int $limit, int $offset): array
    {
        $limit = max(1, $limit);
        $offset = max(0, $offset);

        $sql = 'SELECT j.id, j.id_utilisateur, j.action, j.cible, j.date_action,
                       u.nom AS utilisateur_nom
                FROM journal j
                LEFT JOIN utilisateur u ON j.id_utilisateur = u.id
                ORDER BY j.id DESC
                LIMIT :limit OFFSET :offset';

        $stmt = $this->db->prepare($sql);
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

        $sql = 'SELECT j.id, j.id_utilisateur, j.action, j.cible, j.date_action,
                       u.nom AS utilisateur_nom
                FROM journal j
                LEFT JOIN utilisateur u ON j.id_utilisateur = u.id
                WHERE j.id = :id
                LIMIT 1';

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row !== false ? $row : null;
    }

    public function create(?int $idUtilisateur, string $action, string $cible): int
    {
        $stmt = $this->db->prepare('INSERT INTO journal (id_utilisateur, action, cible) VALUES (:id_utilisateur, :action, :cible)');
        $stmt->bindValue(':id_utilisateur', $idUtilisateur, $idUtilisateur === null ? PDO::PARAM_NULL : PDO::PARAM_INT);
        $stmt->bindValue(':action', $action, PDO::PARAM_STR);
        $stmt->bindValue(':cible', $cible, PDO::PARAM_STR);
        $stmt->execute();

        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, ?int $idUtilisateur, string $action, string $cible): bool
    {
        $stmt = $this->db->prepare('UPDATE journal SET id_utilisateur = :id_utilisateur, action = :action, cible = :cible WHERE id = :id');
        $stmt->bindValue(':id_utilisateur', $idUtilisateur, $idUtilisateur === null ? PDO::PARAM_NULL : PDO::PARAM_INT);
        $stmt->bindValue(':action', $action, PDO::PARAM_STR);
        $stmt->bindValue(':cible', $cible, PDO::PARAM_STR);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);

        return $stmt->execute();
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM journal WHERE id = :id');
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);

        return $stmt->execute();
    }

    /**
     * @param array<string, mixed> $input
     * @return array{0: array{id_utilisateur: ?int, action: string, cible: string}, 1: array<string, string>}
     */
    public function validateInput(array $input): array
    {
        $idUtilisateurRaw = trim((string) ($input['id_utilisateur'] ?? ''));
        $idUtilisateur = $idUtilisateurRaw !== '' ? (int) filter_var($idUtilisateurRaw, FILTER_VALIDATE_INT) : null;
        $action = trim((string) ($input['action'] ?? ''));
        $cible = trim((string) ($input['cible'] ?? ''));
        $errors = [];

        if ($idUtilisateur !== null) {
            $utilisateurModel = new UtilisateurModel($this->db);
            if ($idUtilisateur <= 0 || $utilisateurModel->getById($idUtilisateur) === null) {
                $errors['id_utilisateur'] = 'Veuillez sélectionner un utilisateur valide.';
            }
        }

        if ($action === '') {
            $errors['action'] = "L'action est obligatoire.";
        } elseif (mb_strlen($action) > 100) {
            $errors['action'] = "L'action ne doit pas dépasser 100 caractères.";
        }

        if ($cible === '') {
            $errors['cible'] = 'La cible est obligatoire.';
        } elseif (mb_strlen($cible) > 255) {
            $errors['cible'] = 'La cible ne doit pas dépasser 255 caractères.';
        }

        return [
            [
                'id_utilisateur' => $idUtilisateur,
                'action' => $action,
                'cible' => $cible,
            ],
            $errors,
        ];
    }
}