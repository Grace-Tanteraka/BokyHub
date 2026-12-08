<?php

declare(strict_types=1);

namespace app\models;

use PDO;

class EmpruntModel
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function countAll(?int $idUtilisateur = null): int
    {
        $sql = 'SELECT COUNT(*) FROM emprunt';
        if ($idUtilisateur !== null) {
            $sql .= ' WHERE id_utilisateur = :id_utilisateur';
        }

        $stmt = $this->db->prepare($sql);
        if ($idUtilisateur !== null) {
            $stmt->bindValue(':id_utilisateur', $idUtilisateur, PDO::PARAM_INT);
        }
        $stmt->execute();
        return (int) $stmt->fetchColumn();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function getPaginated(int $limit, int $offset, ?int $idUtilisateur = null): array
    {
        $limit = max(1, $limit);
        $offset = max(0, $offset);

        $sql = 'SELECT em.id, em.id_exemplaire, em.id_utilisateur, em.date_emprunt, em.date_retour_prevue, em.date_retour_reelle, em.unit_price,
                       ex.code AS exemplaire_code, u.nom AS utilisateur_nom
                FROM emprunt em
                INNER JOIN exemplaire ex ON em.id_exemplaire = ex.id
                INNER JOIN utilisateur u ON em.id_utilisateur = u.id';
        if ($idUtilisateur !== null) {
            $sql .= ' WHERE em.id_utilisateur = :id_utilisateur';
        }
        $sql .= ' ORDER BY em.id DESC
                LIMIT :limit OFFSET :offset';

        $stmt = $this->db->prepare($sql);
        if ($idUtilisateur !== null) {
            $stmt->bindValue(':id_utilisateur', $idUtilisateur, PDO::PARAM_INT);
        }
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * @return array<string, mixed>|null
     */
    public function getById(int $id, ?int $idUtilisateur = null): ?array
    {
        if ($id <= 0) {
            return null;
        }

        $sql = 'SELECT em.id, em.id_exemplaire, em.id_utilisateur, em.date_emprunt, em.date_retour_prevue, em.date_retour_reelle, em.unit_price,
                       ex.code AS exemplaire_code, u.nom AS utilisateur_nom
                FROM emprunt em
                INNER JOIN exemplaire ex ON em.id_exemplaire = ex.id
                INNER JOIN utilisateur u ON em.id_utilisateur = u.id
                WHERE em.id = :id';
        if ($idUtilisateur !== null) {
            $sql .= ' AND em.id_utilisateur = :id_utilisateur';
        }
        $sql .= ' LIMIT 1';

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        if ($idUtilisateur !== null) {
            $stmt->bindValue(':id_utilisateur', $idUtilisateur, PDO::PARAM_INT);
        }
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row !== false ? $row : null;
    }

    public function create(int $idExemplaire, int $idUtilisateur, string $dateEmprunt, string $dateRetourPrevue, ?string $dateRetourReelle): int
    {
        $sql = 'INSERT INTO emprunt (id_exemplaire, id_utilisateur, date_emprunt, date_retour_prevue, date_retour_reelle, unit_price)
                SELECT :id_exemplaire, :id_utilisateur, :date_emprunt, :date_retour_prevue, :date_retour_reelle, l.prix
                FROM exemplaire e
                INNER JOIN livre l ON l.id = e.id_livre
                WHERE e.id = :exemplaire_price_id';

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id_exemplaire', $idExemplaire, PDO::PARAM_INT);
        $stmt->bindValue(':id_utilisateur', $idUtilisateur, PDO::PARAM_INT);
        $stmt->bindValue(':date_emprunt', $dateEmprunt, PDO::PARAM_STR);
        $stmt->bindValue(':date_retour_prevue', $dateRetourPrevue, PDO::PARAM_STR);
        $stmt->bindValue(':date_retour_reelle', $dateRetourReelle, $dateRetourReelle === null ? PDO::PARAM_NULL : PDO::PARAM_STR);
        $stmt->bindValue(':exemplaire_price_id', $idExemplaire, PDO::PARAM_INT);
        $stmt->execute();

        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, int $idExemplaire, int $idUtilisateur, string $dateEmprunt, string $dateRetourPrevue, ?string $dateRetourReelle): bool
    {
        $sql = 'UPDATE emprunt
                SET id_exemplaire = :id_exemplaire, id_utilisateur = :id_utilisateur, date_emprunt = :date_emprunt,
                    date_retour_prevue = :date_retour_prevue, date_retour_reelle = :date_retour_reelle,
                    unit_price = (
                        SELECT l.prix
                        FROM exemplaire e
                        INNER JOIN livre l ON l.id = e.id_livre
                        WHERE e.id = :exemplaire_price_id
                    )
                WHERE id = :id';

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id_exemplaire', $idExemplaire, PDO::PARAM_INT);
        $stmt->bindValue(':id_utilisateur', $idUtilisateur, PDO::PARAM_INT);
        $stmt->bindValue(':date_emprunt', $dateEmprunt, PDO::PARAM_STR);
        $stmt->bindValue(':date_retour_prevue', $dateRetourPrevue, PDO::PARAM_STR);
        $stmt->bindValue(':date_retour_reelle', $dateRetourReelle, $dateRetourReelle === null ? PDO::PARAM_NULL : PDO::PARAM_STR);
        $stmt->bindValue(':exemplaire_price_id', $idExemplaire, PDO::PARAM_INT);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);

        return $stmt->execute();
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM emprunt WHERE id = :id');
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);

        return $stmt->execute();
    }

    /**
     * @param array<string, mixed> $input
     * @return array{0: array{id_exemplaire: int, id_utilisateur: int, date_emprunt: string, date_retour_prevue: string, date_retour_reelle: ?string}, 1: array<string, string>}
     */
    public function validateInput(array $input): array
    {
        $idExemplaire = (int) filter_var($input['id_exemplaire'] ?? '', FILTER_VALIDATE_INT);
        $idUtilisateur = (int) filter_var($input['id_utilisateur'] ?? '', FILTER_VALIDATE_INT);
        $dateEmprunt = trim((string) ($input['date_emprunt'] ?? ''));
        $dateRetourPrevue = trim((string) ($input['date_retour_prevue'] ?? ''));
        $dateRetourReelleRaw = trim((string) ($input['date_retour_reelle'] ?? ''));
        $dateRetourReelle = $dateRetourReelleRaw !== '' ? $dateRetourReelleRaw : null;

        $errors = [];

        $exemplaireModel = new ExemplaireModel($this->db);
        if ($idExemplaire <= 0 || $exemplaireModel->getById($idExemplaire) === null) {
            $errors['id_exemplaire'] = 'Veuillez sélectionner un exemplaire valide.';
        }

        $utilisateurModel = new UtilisateurModel($this->db);
        if ($idUtilisateur <= 0 || $utilisateurModel->getById($idUtilisateur) === null) {
            $errors['id_utilisateur'] = 'Veuillez sélectionner un utilisateur valide.';
        }

        if ($dateEmprunt === '') {
            $errors['date_emprunt'] = "La date d'emprunt est obligatoire.";
        }

        if ($dateRetourPrevue === '') {
            $errors['date_retour_prevue'] = 'La date de retour prévue est obligatoire.';
        }

        return [
            [
                'id_exemplaire' => $idExemplaire,
                'id_utilisateur' => $idUtilisateur,
                'date_emprunt' => $dateEmprunt,
                'date_retour_prevue' => $dateRetourPrevue,
                'date_retour_reelle' => $dateRetourReelle,
            ],
            $errors,
        ];
    }
}
