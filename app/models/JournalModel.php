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

    public function executerEtEnregistrer(
        ?int $idUtilisateur,
        string $action,
        string $cible,
        callable $operation
    ): bool {
        $transactionLocale = !$this->db->inTransaction();
        if ($transactionLocale) {
            $this->db->beginTransaction();
        }

        try {
            if (!$operation()) {
                if ($transactionLocale) {
                    $this->db->rollBack();
                }
                return false;
            }

            $this->enregistrer($idUtilisateur, $action, $cible);
            if ($transactionLocale) {
                $this->db->commit();
            }

            return true;
        } catch (\Throwable $e) {
            if ($transactionLocale && $this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    public function countAll(array $filtres = []): int
    {
        [$where, $parametres] = $this->filtresSql($filtres);
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM journal j' . $where);
        $this->lierFiltres($stmt, $parametres);
        $stmt->execute();

        return (int) $stmt->fetchColumn();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function getPaginated(
        int $limit,
        int $offset,
        array $filtres = [],
        string $tri = 'date',
        string $ordre = 'desc'
    ): array
    {
        $limit = max(1, $limit);
        $offset = max(0, $offset);

        [$where, $parametres] = $this->filtresSql($filtres);
        $colonnesTriables = [
            'date' => 'j.date_action',
            'utilisateur' => 'u.nom',
            'action' => 'j.action',
            'cible' => 'j.cible',
        ];
        $colonneTri = $colonnesTriables[$tri] ?? $colonnesTriables['date'];
        $ordreSql = $ordre === 'asc' ? 'ASC' : 'DESC';
        $sql = 'SELECT j.id, j.id_utilisateur, j.action, j.cible, j.date_action,
                       u.nom AS utilisateur_nom
                FROM journal j
                LEFT JOIN utilisateur u ON j.id_utilisateur = u.id
                ' . $where . '
                ORDER BY ' . $colonneTri . ' ' . $ordreSql . ', j.id ' . $ordreSql . '
                LIMIT :limit OFFSET :offset';

        $stmt = $this->db->prepare($sql);
        $this->lierFiltres($stmt, $parametres);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * @return array<int, string>
     */
    public function getActions(): array
    {
        $stmt = $this->db->query("SELECT DISTINCT action FROM journal WHERE action <> '' ORDER BY action ASC");
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    /**
     * @return array<int, array{id: int, nom: string}>
     */
    public function getUtilisateursFiltres(): array
    {
        $stmt = $this->db->query(
            'SELECT DISTINCT u.id, u.nom
             FROM journal j
             INNER JOIN utilisateur u ON u.id = j.id_utilisateur
             ORDER BY u.nom ASC, u.id ASC'
        );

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

    private function create(?int $idUtilisateur, string $action, string $cible): int
    {
        $stmt = $this->db->prepare('INSERT INTO journal (id_utilisateur, action, cible) VALUES (:id_utilisateur, :action, :cible)');
        $stmt->bindValue(':id_utilisateur', $idUtilisateur, $idUtilisateur === null ? PDO::PARAM_NULL : PDO::PARAM_INT);
        $stmt->bindValue(':action', $action, PDO::PARAM_STR);
        $stmt->bindValue(':cible', $cible, PDO::PARAM_STR);
        $stmt->execute();

        return (int) $this->db->lastInsertId();
    }

    /**
     * @return array{0: string, 1: array<string, mixed>}
     */
    private function filtresSql(array $filtres): array
    {
        $conditions = [];
        $parametres = [];

        if (is_string($filtres['action'] ?? null) && $filtres['action'] !== '') {
            $conditions[] = 'j.action = :action';
            $parametres[':action'] = $filtres['action'];
        }

        if (is_string($filtres['cible'] ?? null) && $filtres['cible'] !== '') {
            $conditions[] = "j.cible LIKE :cible ESCAPE '!'";
            $cible = strtr($filtres['cible'], ['!' => '!!', '%' => '!%', '_' => '!_']);
            $parametres[':cible'] = '%' . $cible . '%';
        }

        $idUtilisateur = $filtres['id_utilisateur'] ?? null;
        if (is_scalar($idUtilisateur)
            && filter_var($idUtilisateur, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) !== false) {
            $conditions[] = 'j.id_utilisateur = :id_utilisateur';
            $parametres[':id_utilisateur'] = (int) $idUtilisateur;
        }

        if (is_string($filtres['date_debut'] ?? null) && $filtres['date_debut'] !== '') {
            $conditions[] = 'j.date_action >= :date_debut';
            $parametres[':date_debut'] = $filtres['date_debut'] . ' 00:00:00';
        }

        if (is_string($filtres['date_fin'] ?? null) && $filtres['date_fin'] !== '') {
            $conditions[] = 'j.date_action <= :date_fin';
            $parametres[':date_fin'] = $filtres['date_fin'] . ' 23:59:59';
        }

        return [
            $conditions !== [] ? ' WHERE ' . implode(' AND ', $conditions) : '',
            $parametres,
        ];
    }

    /**
     * @param array<string, mixed> $parametres
     */
    private function lierFiltres(\PDOStatement $stmt, array $parametres): void
    {
        foreach ($parametres as $nom => $valeur) {
            $stmt->bindValue($nom, $valeur, is_int($valeur) ? PDO::PARAM_INT : PDO::PARAM_STR);
        }
    }
}