<?php

declare(strict_types=1);

namespace app\models;

use DateTimeImmutable;
use PDO;
use RuntimeException;
use Throwable;
use Flight;

class EmpruntModel
{
    public const STATUS_DRAFT = 'draft';
    public const STATUS_VALIDATED = 'validated';
    public const STATUS_DELIVERED = 'delivered';
    public const STATUS_CANCELLED = 'cancelled';

    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function countAll(?int $idUtilisateur = null, bool $enRetard = false): int
    {
        $sql = 'SELECT COUNT(*) FROM emprunt';
        $conditions = [];
        if ($idUtilisateur !== null) {
            $conditions[] = 'id_utilisateur = :id_utilisateur';
        }
        if ($enRetard) {
            $conditions[] = "status = 'delivered' AND date_retour_reelle IS NULL AND date_retour_prevue < date('now')";
        }
        if ($conditions !== []) {
            $sql .= ' WHERE ' . implode(' AND ', $conditions);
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
    public function getPaginated(int $limit, int $offset, ?int $idUtilisateur = null, bool $enRetard = false): array
    {
        $limit = max(1, $limit);
        $offset = max(0, $offset);

        $sql = 'SELECT em.id, em.id_utilisateur, em.date_emprunt, em.date_retour_prevue, em.date_retour_reelle, em.status,
                       em.total_price AS montant_total,
                       u.nom AS utilisateur_nom, COUNT(d.id) AS nombre_livres
                FROM emprunt em
                INNER JOIN utilisateur u ON u.id = em.id_utilisateur
                LEFT JOIN detail_emprunt d ON d.id_emprunt = em.id';
        $conditions = [];
        if ($idUtilisateur !== null) {
            $conditions[] = 'em.id_utilisateur = :id_utilisateur';
        }
        if ($enRetard) {
            $conditions[] = "em.status = 'delivered' AND em.date_retour_reelle IS NULL AND em.date_retour_prevue < date('now')";
        }
        if ($conditions !== []) {
            $sql .= ' WHERE ' . implode(' AND ', $conditions);
        }
        $sql .= ' GROUP BY em.id, em.total_price, u.nom
                  ORDER BY em.id DESC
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

    public static function lister(?string $statut = null, ?int $limite = null, int $decalage = 0): array
    {
        $pdo = Flight::db();
        $sql = 'SELECT * FROM emprunt';
        $params = [];

        if ($statut !== null && trim($statut) !== '') {
            $sql .= ' WHERE status = :statut';
            $params[':statut'] = trim($statut);
        }

        $sql .= ' ORDER BY id';

        if ($limite !== null) {
            $limite = max(1, $limite);
            $decalage = max(0, $decalage);
            $sql .= ' LIMIT :limite OFFSET :decalage';
        }

        $stmt = $pdo->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value, PDO::PARAM_STR);
        }
        if ($limite !== null) {
            $stmt->bindValue(':limite', $limite, PDO::PARAM_INT);
            $stmt->bindValue(':decalage', $decalage, PDO::PARAM_INT);
        }
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function compter(?string $statut = null): int
    {
        $pdo = Flight::db();
        $sql = 'SELECT COUNT(*) FROM emprunt';
        $params = [];

        if ($statut !== null && trim($statut) !== '') {
            $sql .= ' WHERE status = :statut';
            $params[':statut'] = trim($statut);
        }

        $stmt = $pdo->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value, PDO::PARAM_STR);
        }
        $stmt->execute();

        return (int) $stmt->fetchColumn();
    }

    public static function trouver(int $id): ?array
    {
        $pdo = Flight::db();
        $sql = 'SELECT * FROM emprunt WHERE id = :id LIMIT 1';
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row !== false ? $row : null;
    }


    public static function creer(array $data): int
    {
        $pdo = Flight::db();
        $stmt = $pdo->prepare(
            'INSERT INTO emprunt (id_utilisateur, date_emprunt, date_retour_prevue, status)
             VALUES (:id_utilisateur, :date_emprunt, :date_retour_prevue, :status)'
        );
        $stmt->execute([
            ':id_utilisateur' => $data['id_utilisateur'] ?? 0,
            ':date_emprunt' => $data['date_emprunt'] ?? '',
            ':date_retour_prevue' => $data['date_retour_prevue'] ?? '',
            ':status' => $data['status'] ?? self::STATUS_DRAFT,
        ]);

        return (int) $pdo->lastInsertId();
    }

    public static function modifier(int $id, array $data): bool
    {
        $columns = [
            'id_utilisateur',
            'date_emprunt',
            'date_retour_prevue',
            'date_retour_reelle',
            'status',
        ];
        $updates = [];
        $params = [':id' => $id];

        foreach ($columns as $column) {
            if (array_key_exists($column, $data)) {
                $placeholder = ':' . $column;
                $updates[] = $column . ' = ' . $placeholder;
                $params[$placeholder] = $data[$column];
            }
        }

        if ($updates === []) {
            return false;
        }

        $stmt = Flight::db()->prepare(
            'UPDATE emprunt SET ' . implode(', ', $updates) . ' WHERE id = :id'
        );
        $stmt->execute($params);

        return $stmt->rowCount() > 0;
    }

    public static function supprimer(int $id): bool
    {
        $stmt = Flight::db()->prepare('DELETE FROM emprunt WHERE id = :id');
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->rowCount() > 0;
    }

    public function countOverdue(?int $idUtilisateur = null): int
    {
        return $this->countAll($idUtilisateur, true);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function getForPeriod(string $dateDebut, string $dateFin): array
    {
        $stmt = $this->db->prepare(
            'SELECT em.id, em.date_emprunt, em.date_retour_prevue, em.date_retour_reelle, em.status,
                    em.total_price AS montant_total,
                    u.nom AS utilisateur_nom, COUNT(d.id) AS nombre_livres
             FROM emprunt em
             INNER JOIN utilisateur u ON u.id = em.id_utilisateur
             LEFT JOIN detail_emprunt d ON d.id_emprunt = em.id
             WHERE em.date_emprunt BETWEEN :date_debut AND :date_fin
             GROUP BY em.id, em.total_price, u.nom
             ORDER BY em.id DESC'
        );
        $stmt->bindValue(':date_debut', $dateDebut, PDO::PARAM_STR);
        $stmt->bindValue(':date_fin', $dateFin, PDO::PARAM_STR);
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

        $sql = 'SELECT em.id, em.id_utilisateur, em.date_emprunt, em.date_retour_prevue, em.date_retour_reelle, em.status,
                       em.total_price,
                       u.nom AS utilisateur_nom
                FROM emprunt em
                INNER JOIN utilisateur u ON u.id = em.id_utilisateur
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

    /**
     * @return array<int, array<string, mixed>>
     */
    public function getDetails(int $idEmprunt): array
    {
        $stmt = $this->db->prepare(
            'SELECT d.id, d.id_exemplaire, d.unit_price, e.code AS exemplaire_code, l.titre AS livre_titre
             FROM detail_emprunt d
             INNER JOIN exemplaire e ON e.id = d.id_exemplaire
             INNER JOIN livre l ON l.id = e.id_livre
             WHERE d.id_emprunt = :id_emprunt
             ORDER BY d.id'
        );
        $stmt->bindValue(':id_emprunt', $idEmprunt, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function getStatusHistory(int $idEmprunt): array
    {
        $stmt = $this->db->prepare(
            'SELECT h.ancien_statut, h.nouveau_statut, h.date_changement,
                    u.nom AS utilisateur_nom
             FROM historique_statut_emprunt h
             LEFT JOIN utilisateur u ON u.id = h.id_utilisateur
             WHERE h.id_emprunt = :id_emprunt
             ORDER BY h.date_changement ASC, h.id ASC'
        );
        $stmt->bindValue(':id_emprunt', $idEmprunt, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * @param array<int, int> $idExemplaires
     */
    public function create(
        array $idExemplaires,
        int $idUtilisateur,
        string $dateEmprunt,
        string $dateRetourPrevue,
        int $idCreateur
    ): int {
        $this->db->beginTransaction();
        try {
            foreach ($idExemplaires as $idExemplaire) {
                if (!$this->isExemplaireAvailable($idExemplaire)) {
                    throw new RuntimeException('Un des exemplaires sélectionnés n’est plus disponible.');
                }
            }

            $stmt = $this->db->prepare(
                'INSERT INTO emprunt (id_utilisateur, date_emprunt, date_retour_prevue, status)
                 VALUES (:id_utilisateur, :date_emprunt, :date_retour_prevue, :status)'
            );
            $stmt->bindValue(':id_utilisateur', $idUtilisateur, PDO::PARAM_INT);
            $stmt->bindValue(':date_emprunt', $dateEmprunt, PDO::PARAM_STR);
            $stmt->bindValue(':date_retour_prevue', $dateRetourPrevue, PDO::PARAM_STR);
            $stmt->bindValue(':status', self::STATUS_DRAFT, PDO::PARAM_STR);
            $stmt->execute();
            $idEmprunt = (int) $this->db->lastInsertId();

            $this->recordStatusChange($idEmprunt, null, self::STATUS_DRAFT, $idCreateur);
            foreach ($idExemplaires as $idExemplaire) {
                $this->insertDetail($idEmprunt, $idExemplaire);
            }
            $this->refreshTotalPrice($idEmprunt);

            $this->db->commit();
            return $idEmprunt;
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    /**
     * @param array<int, int> $idExemplaires
     */
    public function update(int $id, array $idExemplaires, int $idUtilisateur, string $dateEmprunt, string $dateRetourPrevue): bool
    {
        $this->db->beginTransaction();
        try {
            $emprunt = $this->getById($id);
            if ($emprunt === null) {
                throw new RuntimeException('Emprunt introuvable pendant la modification.');
            }
            if ($emprunt['status'] !== self::STATUS_DRAFT) {
                throw new RuntimeException('Seul un emprunt en brouillon peut être modifié.');
            }

            foreach ($idExemplaires as $idExemplaire) {
                if (!$this->isExemplaireAvailable($idExemplaire, $id)) {
                    throw new RuntimeException('Un des exemplaires sélectionnés n’est plus disponible.');
                }
            }

            $stmt = $this->db->prepare(
                'UPDATE emprunt
                 SET id_utilisateur = :id_utilisateur,
                     date_emprunt = :date_emprunt,
                     date_retour_prevue = :date_retour_prevue
                 WHERE id = :id'
            );
            $stmt->bindValue(':id_utilisateur', $idUtilisateur, PDO::PARAM_INT);
            $stmt->bindValue(':date_emprunt', $dateEmprunt, PDO::PARAM_STR);
            $stmt->bindValue(':date_retour_prevue', $dateRetourPrevue, PDO::PARAM_STR);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();

            $existingStmt = $this->db->prepare('SELECT id_exemplaire FROM detail_emprunt WHERE id_emprunt = :id');
            $existingStmt->execute([':id' => $id]);
            $existingIds = array_map('intval', $existingStmt->fetchAll(PDO::FETCH_COLUMN));
            $requestedIds = array_fill_keys($idExemplaires, true);

            $deleteDetail = $this->db->prepare(
                'DELETE FROM detail_emprunt WHERE id_emprunt = :id_emprunt AND id_exemplaire = :id_exemplaire'
            );
            foreach ($existingIds as $existingId) {
                if (!isset($requestedIds[$existingId])) {
                    $deleteDetail->execute([
                        ':id_emprunt' => $id,
                        ':id_exemplaire' => $existingId,
                    ]);
                }
            }

            $existingSet = array_fill_keys($existingIds, true);
            foreach ($idExemplaires as $idExemplaire) {
                if (!isset($existingSet[$idExemplaire])) {
                    $this->insertDetail($id, $idExemplaire);
                }
            }
            $this->refreshTotalPrice($id);

            $this->db->commit();
            return true;
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    public function transitionStatus(int $id, string $nextStatus, int $idUtilisateur): bool
    {
        $allowedTransitions = [
            self::STATUS_DRAFT => [self::STATUS_VALIDATED, self::STATUS_CANCELLED],
            self::STATUS_VALIDATED => [self::STATUS_DELIVERED, self::STATUS_CANCELLED],
        ];
        if ($idUtilisateur <= 0) {
            return false;
        }

        $this->db->beginTransaction();
        try {
            $stmt = $this->db->prepare('SELECT status FROM emprunt WHERE id = :id');
            $stmt->execute([':id' => $id]);
            $currentStatus = $stmt->fetchColumn();
            if (
                !is_string($currentStatus)
                || !in_array($nextStatus, $allowedTransitions[$currentStatus] ?? [], true)
            ) {
                $this->db->rollBack();
                return false;
            }

            $update = $this->db->prepare(
                'UPDATE emprunt SET status = :next_status WHERE id = :id AND status = :current_status'
            );
            $update->execute([
                ':next_status' => $nextStatus,
                ':id' => $id,
                ':current_status' => $currentStatus,
            ]);
            if ($update->rowCount() !== 1) {
                $this->db->rollBack();
                return false;
            }

            $this->recordStatusChange($id, $currentStatus, $nextStatus, $idUtilisateur);
            $this->db->commit();
            return true;
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    public function returnLoan(int $id, string $dateRetourReelle): bool
    {
        if (!self::isValidDate($dateRetourReelle)) {
            return false;
        }

        $stmt = $this->db->prepare(
            'UPDATE emprunt
             SET date_retour_reelle = :date_retour_reelle
             WHERE id = :id AND status = :status AND date_retour_reelle IS NULL'
        );
        $stmt->bindValue(':date_retour_reelle', $dateRetourReelle, PDO::PARAM_STR);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->bindValue(':status', self::STATUS_DELIVERED, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->rowCount() === 1;
    }

    public function delete(int $id): bool
    {
        $this->db->beginTransaction();
        try {
            $statusStmt = $this->db->prepare('SELECT status FROM emprunt WHERE id = :id');
            $statusStmt->execute([':id' => $id]);
            if ($statusStmt->fetchColumn() !== self::STATUS_DRAFT) {
                $this->db->rollBack();
                return false;
            }

            $deleteDetails = $this->db->prepare('DELETE FROM detail_emprunt WHERE id_emprunt = :id');
            $deleteDetails->bindValue(':id', $id, PDO::PARAM_INT);
            $deleteDetails->execute();

            $deleteLoan = $this->db->prepare('DELETE FROM emprunt WHERE id = :id');
            $deleteLoan->bindValue(':id', $id, PDO::PARAM_INT);
            $deleteLoan->execute();
            $deleted = $deleteLoan->rowCount() === 1;

            $this->db->commit();
            return $deleted;
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    /**
     * @param array<string, mixed> $input
     * @return array{0: array{id_exemplaires: array<int, int>, id_utilisateur: int, date_emprunt: string, date_retour_prevue: string}, 1: array<string, string>}
     */
    public function validateInput(array $input, ?int $excludeEmpruntId = null): array
    {
        $idExemplairesRaw = $input['id_exemplaires'] ?? [];
        $idExemplaires = [];
        $errors = [];

        if (!is_array($idExemplairesRaw)) {
            $errors['id_exemplaires'] = 'Sélectionnez au moins un exemplaire.';
        } else {
            foreach ($idExemplairesRaw as $idRaw) {
                if (!is_scalar($idRaw)) {
                    $errors['id_exemplaires'] = 'La sélection des exemplaires est invalide.';
                    continue;
                }
                $id = filter_var((string) $idRaw, FILTER_VALIDATE_INT);
                if ($id === false || $id <= 0) {
                    $errors['id_exemplaires'] = 'La sélection des exemplaires est invalide.';
                    continue;
                }
                $idExemplaires[] = (int) $id;
            }
            if ($idExemplaires === []) {
                $errors['id_exemplaires'] = 'Sélectionnez au moins un exemplaire.';
            } elseif (count(array_unique($idExemplaires)) !== count($idExemplaires)) {
                $errors['id_exemplaires'] = 'Un exemplaire ne peut apparaître qu’une seule fois.';
            }
        }

        $idUtilisateurRaw = $input['id_utilisateur'] ?? '';
        $idUtilisateur = is_scalar($idUtilisateurRaw) ? (int) filter_var((string) $idUtilisateurRaw, FILTER_VALIDATE_INT) : 0;
        $dateEmpruntRaw = $input['date_emprunt'] ?? '';
        $dateRetourPrevueRaw = $input['date_retour_prevue'] ?? '';
        $dateEmprunt = is_scalar($dateEmpruntRaw) ? trim((string) $dateEmpruntRaw) : '';
        $dateRetourPrevue = is_scalar($dateRetourPrevueRaw) ? trim((string) $dateRetourPrevueRaw) : '';

        $utilisateurModel = new UtilisateurModel($this->db);
        if ($idUtilisateur <= 0 || $utilisateurModel->getById($idUtilisateur) === null) {
            $errors['id_utilisateur'] = 'Veuillez sélectionner un utilisateur valide.';
        }

        if (!self::isValidDate($dateEmprunt)) {
            $errors['date_emprunt'] = "La date d'emprunt est invalide.";
        }
        if (!self::isValidDate($dateRetourPrevue)) {
            $errors['date_retour_prevue'] = 'La date de retour prévue est invalide.';
        }
        foreach ($idExemplaires as $idExemplaire) {
            if (!$this->isExemplaireAvailable($idExemplaire, $excludeEmpruntId)) {
                $errors['id_exemplaires'] = 'Chaque exemplaire doit exister et être disponible.';
                break;
            }
        }

        return [
            [
                'id_exemplaires' => array_values(array_unique($idExemplaires)),
                'id_utilisateur' => $idUtilisateur,
                'date_emprunt' => $dateEmprunt,
                'date_retour_prevue' => $dateRetourPrevue,
            ],
            $errors,
        ];
    }

    private function isExemplaireAvailable(int $idExemplaire, ?int $excludeEmpruntId = null): bool
    {
        $sql = 'SELECT 1
                FROM exemplaire e
                WHERE e.id = :id
                  AND NOT EXISTS (
                      SELECT 1
                      FROM detail_emprunt d
                      INNER JOIN emprunt em ON em.id = d.id_emprunt
                      WHERE d.id_exemplaire = e.id
                        AND em.status IN (:draft_status, :validated_status, :delivered_status)
                        AND em.date_retour_reelle IS NULL';
        if ($excludeEmpruntId !== null) {
            $sql .= ' AND em.id != :exclude_emprunt_id';
        }
        $sql .= ') LIMIT 1';

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id', $idExemplaire, PDO::PARAM_INT);
        $stmt->bindValue(':draft_status', self::STATUS_DRAFT, PDO::PARAM_STR);
        $stmt->bindValue(':validated_status', self::STATUS_VALIDATED, PDO::PARAM_STR);
        $stmt->bindValue(':delivered_status', self::STATUS_DELIVERED, PDO::PARAM_STR);
        if ($excludeEmpruntId !== null) {
            $stmt->bindValue(':exclude_emprunt_id', $excludeEmpruntId, PDO::PARAM_INT);
        }
        $stmt->execute();

        return $stmt->fetchColumn() !== false;
    }

    private function insertDetail(int $idEmprunt, int $idExemplaire): void
    {
        $stmt = $this->db->prepare(
            'INSERT INTO detail_emprunt (id_emprunt, id_exemplaire, unit_price)
             SELECT :id_emprunt, e.id, l.prix
             FROM exemplaire e
             INNER JOIN livre l ON l.id = e.id_livre
             WHERE e.id = :id_exemplaire'
        );
        $stmt->bindValue(':id_emprunt', $idEmprunt, PDO::PARAM_INT);
        $stmt->bindValue(':id_exemplaire', $idExemplaire, PDO::PARAM_INT);
        $stmt->execute();

        if ($stmt->rowCount() !== 1) {
            throw new RuntimeException('Impossible d’ajouter le détail d’emprunt sélectionné.');
        }
    }

    private function refreshTotalPrice(int $idEmprunt): void
    {
        $stmt = $this->db->prepare(
            'UPDATE emprunt
             SET total_price = (
                 SELECT COALESCE(SUM(unit_price), 0)
                 FROM detail_emprunt
                 WHERE id_emprunt = :detail_emprunt_id
             )
             WHERE id = :emprunt_id'
        );
        $stmt->bindValue(':detail_emprunt_id', $idEmprunt, PDO::PARAM_INT);
        $stmt->bindValue(':emprunt_id', $idEmprunt, PDO::PARAM_INT);
        $stmt->execute();
    }

    private function recordStatusChange(int $idEmprunt, ?string $ancienStatut, string $nouveauStatut, int $idUtilisateur): void
    {
        $stmt = $this->db->prepare(
            'INSERT INTO historique_statut_emprunt
                (id_emprunt, ancien_statut, nouveau_statut, id_utilisateur)
             VALUES (:id_emprunt, :ancien_statut, :nouveau_statut, :id_utilisateur)'
        );
        $stmt->bindValue(':id_emprunt', $idEmprunt, PDO::PARAM_INT);
        $stmt->bindValue(':ancien_statut', $ancienStatut, $ancienStatut === null ? PDO::PARAM_NULL : PDO::PARAM_STR);
        $stmt->bindValue(':nouveau_statut', $nouveauStatut, PDO::PARAM_STR);
        $stmt->bindValue(':id_utilisateur', $idUtilisateur, PDO::PARAM_INT);
        $stmt->execute();
    }

    private static function isValidDate(string $date): bool
    {
        $parsed = DateTimeImmutable::createFromFormat('!Y-m-d', $date);
        $errors = DateTimeImmutable::getLastErrors();

        return $parsed !== false
            && $parsed->format('Y-m-d') === $date
            && ($errors === false || ($errors['warning_count'] === 0 && $errors['error_count'] === 0));
    }

    public static function valider(array $data, bool $partiel = false): array
    {
        $erreurs = [];

        if (!$partiel || array_key_exists('id_utilisateur', $data)) {
            $idUtilisateur = filter_var($data['id_utilisateur'] ?? null, FILTER_VALIDATE_INT);
            if ($idUtilisateur === false || $idUtilisateur === null || $idUtilisateur <= 0) {
                $erreurs['id_utilisateur'] = 'Utilisateur obligatoire ou invalide.';
            }
        }

        if (!$partiel || array_key_exists('id_exemplaires', $data) || array_key_exists('exemplaires', $data)) {
            $exemplaires = $data['id_exemplaires'] ?? $data['exemplaires'] ?? [];
            if (!is_array($exemplaires) || $exemplaires === []) {
                $erreurs['id_exemplaires'] = 'Au moins un exemplaire est obligatoire.';
            } else {
                foreach ($exemplaires as $idEx) {
                    $val = filter_var($idEx, FILTER_VALIDATE_INT);
                    if ($val === false || $val === null || $val <= 0) {
                        $erreurs['id_exemplaires'] = 'Identifiant d’exemplaire invalide.';
                        break;
                    }
                }
            }
        }

        $dateEmprunt = trim((string) ($data['date_emprunt'] ?? ''));
        if (!$partiel || array_key_exists('date_emprunt', $data)) {
            if ($dateEmprunt === '') {
                $erreurs['date_emprunt'] = 'Date d’emprunt obligatoire.';
            } elseif (!self::isValidDate($dateEmprunt)) {
                $erreurs['date_emprunt'] = 'Format attendu : AAAA-MM-JJ.';
            }
        }

        $dateRetourPrevue = trim((string) ($data['date_retour_prevue'] ?? ''));
        if (!$partiel || array_key_exists('date_retour_prevue', $data)) {
            if ($dateRetourPrevue === '') {
                $erreurs['date_retour_prevue'] = 'Date de retour prévue obligatoire.';
            } elseif (!self::isValidDate($dateRetourPrevue)) {
                $erreurs['date_retour_prevue'] = 'Format attendu : AAAA-MM-JJ.';
            } elseif (self::isValidDate($dateEmprunt) && $dateRetourPrevue < $dateEmprunt) {
                $erreurs['date_retour_prevue'] = 'La date de retour prévue doit être postérieure ou égale à la date d’emprunt.';
            }
        }

        if (isset($data['status']) && (string) $data['status'] !== '') {
            $statutsAutorises = [
                self::STATUS_DRAFT,
                // Ajoute ici les autres constantes de statut de EmpruntModel si nécessaire, ex. :
                // self::STATUS_CONFIRMED,
                // self::STATUS_DELIVERED,
            ];
            if (!in_array((string) $data['status'], $statutsAutorises, true)) {
                $erreurs['status'] = 'Statut non autorisé.';
            }
        }

        return $erreurs;
    }

    public static function validerV2(array $data, bool $partiel = false): array
    {
        $champs = [];

        if (!$partiel || array_key_exists('id_utilisateur', $data)) {
            $idUtilisateur = filter_var($data['id_utilisateur'] ?? null, FILTER_VALIDATE_INT);
            if ($idUtilisateur === false || $idUtilisateur === null || $idUtilisateur <= 0) {
                $champs['id_utilisateur'] = 'Utilisateur obligatoire ou invalide.';
            }
        }

        if (!$partiel || array_key_exists('id_exemplaires', $data) || array_key_exists('exemplaires', $data)) {
            $exemplaires = $data['id_exemplaires'] ?? $data['exemplaires'] ?? [];
            if (!is_array($exemplaires) || $exemplaires === []) {
                $champs['id_exemplaires'] = 'Au moins un exemplaire est obligatoire.';
            } else {
                foreach ($exemplaires as $idEx) {
                    $val = filter_var($idEx, FILTER_VALIDATE_INT);
                    if ($val === false || $val === null || $val <= 0) {
                        $champs['id_exemplaires'] = 'Identifiant d’exemplaire invalide.';
                        break;
                    }
                }
            }
        }

        // Changement #2 de la v2 : date_commande au lieu de date_emprunt / date_cmd
        $dateCommande = trim((string) ($data['date_commande'] ?? ''));
        if (!$partiel || array_key_exists('date_commande', $data)) {
            if ($dateCommande === '') {
                $champs['date_commande'] = 'Date de commande obligatoire.';
            } elseif (!self::isValidDate($dateCommande)) {
                $champs['date_commande'] = 'Format attendu : AAAA-MM-JJ.';
            }
        }

        $dateRetourPrevue = trim((string) ($data['date_retour_prevue'] ?? ''));
        if (!$partiel || array_key_exists('date_retour_prevue', $data)) {
            if ($dateRetourPrevue === '') {
                $champs['date_retour_prevue'] = 'Date de retour prévue obligatoire.';
            } elseif (!self::isValidDate($dateRetourPrevue)) {
                $champs['date_retour_prevue'] = 'Format attendu : AAAA-MM-JJ.';
            } elseif (self::isValidDate($dateCommande) && $dateRetourPrevue < $dateCommande) {
                $champs['date_retour_prevue'] = 'La date de retour prévue doit être postérieure ou égale à la date de commande.';
            }
        }

        if (isset($data['status']) && (string) $data['status'] !== '') {
            $statutsAutorises = [
                self::STATUS_DRAFT,
            ];
            if (!in_array((string) $data['status'], $statutsAutorises, true)) {
                $champs['status'] = 'Statut non autorisé.';
            }
        }

        return $champs;
    }
}
