<?php

declare(strict_types=1);

namespace app\models;

use PDO;

class ExemplaireModel
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function countAll(): int
    {
        $stmt = $this->db->query('SELECT COUNT(*) FROM exemplaire');
        return (int) $stmt->fetchColumn();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function getAll(): array
    {
        $sql = 'SELECT e.id, e.code, l.titre AS livre_titre, l.prix AS livre_prix
                FROM exemplaire e
                INNER JOIN livre l ON e.id_livre = l.id
                ORDER BY e.code ASC';
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function getAvailableForLoan(?int $empruntId = null): array
    {
        $sql = "SELECT e.id, e.code, l.titre AS livre_titre, l.auteur AS livre_auteur,
                       l.annee AS livre_annee, l.prix AS livre_prix
                FROM exemplaire e
                INNER JOIN livre l ON l.id = e.id_livre
                WHERE NOT EXISTS (
                    SELECT 1
                    FROM detail_emprunt d
                    INNER JOIN emprunt em ON em.id = d.id_emprunt
                    WHERE d.id_exemplaire = e.id
                      AND em.status IN ('draft', 'validated', 'delivered')
                      AND em.date_retour_reelle IS NULL
                )";

        if ($empruntId !== null) {
            $sql .= ' OR EXISTS (
                    SELECT 1
                    FROM detail_emprunt d
                    WHERE d.id_emprunt = :emprunt_id
                      AND d.id_exemplaire = e.id
                )';
        }

        $sql .= ' ORDER BY e.code ASC';
        $stmt = $this->db->prepare($sql);
        if ($empruntId !== null) {
            $stmt->bindValue(':emprunt_id', $empruntId, PDO::PARAM_INT);
        }
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function getPaginated(int $limit, int $offset): array
    {
        $limit = max(1, $limit);
        $offset = max(0, $offset);

        $sql = 'SELECT e.id, e.id_livre, e.code, e.id_etat,
                       l.titre AS livre_titre, l.prix AS livre_prix, ee.nom AS etat_nom
                FROM exemplaire e
                INNER JOIN livre l ON e.id_livre = l.id
                INNER JOIN etat_exemplaire ee ON e.id_etat = ee.id
                ORDER BY e.id DESC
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

        $sql = 'SELECT e.id, e.id_livre, e.code, e.id_etat,
                       l.titre AS livre_titre, l.prix AS livre_prix, ee.nom AS etat_nom
                FROM exemplaire e
                INNER JOIN livre l ON e.id_livre = l.id
                INNER JOIN etat_exemplaire ee ON e.id_etat = ee.id
                WHERE e.id = :id
                LIMIT 1';

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row !== false ? $row : null;
    }

    public function create(int $idLivre, string $code, int $idEtat): int
    {
        $stmt = $this->db->prepare('INSERT INTO exemplaire (id_livre, code, id_etat) VALUES (:id_livre, :code, :id_etat)');
        $stmt->bindValue(':id_livre', $idLivre, PDO::PARAM_INT);
        $stmt->bindValue(':code', $code, PDO::PARAM_STR);
        $stmt->bindValue(':id_etat', $idEtat, PDO::PARAM_INT);
        $stmt->execute();

        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, int $idLivre, string $code, int $idEtat): bool
    {
        $stmt = $this->db->prepare('UPDATE exemplaire SET id_livre = :id_livre, code = :code, id_etat = :id_etat WHERE id = :id');
        $stmt->bindValue(':id_livre', $idLivre, PDO::PARAM_INT);
        $stmt->bindValue(':code', $code, PDO::PARAM_STR);
        $stmt->bindValue(':id_etat', $idEtat, PDO::PARAM_INT);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);

        return $stmt->execute();
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM exemplaire WHERE id = :id');
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);

        return $stmt->execute();
    }

    /**
     * @param array<string, mixed> $input
     * @return array{0: array{id_livre: int, code: string, id_etat: int}, 1: array<string, string>}
     */
    public function validateInput(array $input, ?int $excludeId = null): array
    {
        $idLivre = (int) filter_var($input['id_livre'] ?? '', FILTER_VALIDATE_INT);
        $code = trim((string) ($input['code'] ?? ''));
        $idEtat = (int) filter_var($input['id_etat'] ?? '', FILTER_VALIDATE_INT);
        $errors = [];

        $livreModel = new LivreModel($this->db);
        if ($idLivre <= 0 || $livreModel->findActiveById($idLivre) === null) {
            $errors['id_livre'] = 'Veuillez sélectionner un livre valide.';
        }

        if ($code === '') {
            $errors['code'] = 'Le code est obligatoire.';
        } elseif (mb_strlen($code) > 50) {
            $errors['code'] = 'Le code ne doit pas dépasser 50 caractères.';
        } else {
            $sql = 'SELECT id FROM exemplaire WHERE code = :code';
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
                $errors['code'] = 'Ce code exemplaire existe déjà.';
            }
        }

        $etatModel = new EtatExemplaireModel($this->db);
        if ($idEtat <= 0 || $etatModel->getById($idEtat) === null) {
            $errors['id_etat'] = 'Veuillez sélectionner un état valide.';
        }

        return [
            [
                'id_livre' => $idLivre,
                'code' => $code,
                'id_etat' => $idEtat,
            ],
            $errors,
        ];
    }
}
