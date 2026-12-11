<?php

declare(strict_types=1);

namespace app\models;

use DomainException;
use PDO;
use PDOException;
use RuntimeException;

/**
 * Accès à la table `utilisateur`. Aucune logique d'affichage ni de requête HTTP ici.
 */
class UtilisateurModel
{
    private const LANGUE_PAR_DEFAUT = 'fr';
    private const MAX_ECHECS         = 5;   // échecs consécutifs avant blocage
    private const DUREE_BLOCAGE_MIN  = 15;  // durée du blocage temporaire
    private const MAX_DEMANDES_REINITIALISATION = 3;
    private const MAX_DEMANDES_VERIFICATION = 3;

    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function emailExiste(string $email): bool
    {
        $stmt = $this->db->prepare(
            'SELECT 1
             FROM utilisateur
             WHERE email = :email OR pending_email = :pending_email
             LIMIT 1'
        );
        $stmt->bindValue(':email', $email, PDO::PARAM_STR);
        $stmt->bindValue(':pending_email', $email, PDO::PARAM_STR);
        $stmt->execute();

        return (bool) $stmt->fetchColumn();
    }

    /** Renvoie l'utilisateur avec le nom de son rôle (colonne `role`), ou null. */
    public function trouverParEmail(string $email): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT u.*, r.nom AS role, l.code AS langue_code
             FROM utilisateur u
             JOIN role r ON r.id = u.id_role
             JOIN langue l ON l.id = u.id_langue
             WHERE u.email = :email
             LIMIT 1'
        );
        $stmt->bindValue(':email', $email, PDO::PARAM_STR);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row !== false ? $row : null;
    }

    public function emailEstVerifie(int $id): bool
    {
        $stmt = $this->db->prepare('SELECT email_verified_at FROM utilisateur WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $verifiedAt = $stmt->fetchColumn();

        return $verifiedAt !== false && $verifiedAt !== null;
    }

    public function enregistrerJetonVerification(int $id, string $tokenHash, string $expiration): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE utilisateur
             SET email_verification_token = :token,
                 email_verification_expires = :expiration,
                 email_verification_sent_at = CURRENT_TIMESTAMP
             WHERE id = :id
               AND (email_verified_at IS NULL OR pending_email IS NOT NULL)'
        );
        $stmt->execute([
            ':token' => $tokenHash,
            ':expiration' => $expiration,
            ':id' => $id,
        ]);

        return $stmt->rowCount() === 1;
    }

    public function enregistrerDemandeVerification(string $emailHash): bool
    {
        $this->db->exec(
            "DELETE FROM email_verification_requests
             WHERE requested_at <= datetime('now', '-1 hour')"
        );
        $stmt = $this->db->prepare(
            "INSERT INTO email_verification_requests (email_hash, requested_at)
             SELECT :email_hash, CURRENT_TIMESTAMP
             WHERE (
                 SELECT COUNT(*)
                 FROM email_verification_requests
                 WHERE email_hash = :count_hash
                   AND requested_at > datetime('now', '-1 hour')
             ) < :maximum"
        );
        $stmt->bindValue(':email_hash', $emailHash, PDO::PARAM_STR);
        $stmt->bindValue(':count_hash', $emailHash, PDO::PARAM_STR);
        $stmt->bindValue(':maximum', self::MAX_DEMANDES_VERIFICATION, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->rowCount() === 1;
    }

    public function trouverPourVerification(string $email): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT id, email, pending_email
             FROM utilisateur
             WHERE (email = :email AND email_verified_at IS NULL)
                OR pending_email = :pending_email
             LIMIT 1'
        );
        $stmt->execute([':email' => $email, ':pending_email' => $email]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row !== false ? $row : null;
    }

    public function trouverIdParJetonVerification(string $tokenHash): ?int
    {
        $stmt = $this->db->prepare(
            'SELECT id
             FROM utilisateur
             WHERE email_verification_token = :token
               AND email_verification_expires > CURRENT_TIMESTAMP
               AND (email_verified_at IS NULL OR pending_email IS NOT NULL)
             LIMIT 1'
        );
        $stmt->execute([':token' => $tokenHash]);
        $id = $stmt->fetchColumn();

        return $id !== false ? (int) $id : null;
    }

    public function confirmerEmailAvecJeton(string $tokenHash): ?array
    {
        $id = $this->trouverIdParJetonVerification($tokenHash);
        if ($id === null) {
            return null;
        }

        $stmt = $this->db->prepare(
            'UPDATE utilisateur
             SET email = COALESCE(pending_email, email),
                 pending_email = NULL,
                 email_verified_at = CURRENT_TIMESTAMP,
                 email_verification_token = NULL,
                 email_verification_expires = NULL,
                 email_verification_sent_at = NULL
             WHERE id = :id
               AND email_verification_token = :token
               AND email_verification_expires > CURRENT_TIMESTAMP
               AND (email_verified_at IS NULL OR pending_email IS NOT NULL)'
        );
        $stmt->execute([':id' => $id, ':token' => $tokenHash]);

        if ($stmt->rowCount() !== 1) {
            return null;
        }

        $stmt = $this->db->prepare('SELECT id, nom, email, id_role FROM utilisateur WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row !== false ? $row : null;
    }

    public function trouverParId(int $id): ?array
    {
        if ($id <= 0) {
            return null;
        }

        $stmt = $this->db->prepare('SELECT * FROM utilisateur WHERE id = :id LIMIT 1');
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row !== false ? $row : null;
    }

    public function enregistrerDemandeReinitialisation(string $emailHash): bool
    {
        $this->db->exec("DELETE FROM password_reset_requests WHERE requested_at <= datetime('now', '-1 hour')");

        $stmt = $this->db->prepare(
            "INSERT INTO password_reset_requests (email_hash, requested_at)
             SELECT :email_hash, CURRENT_TIMESTAMP
             WHERE (
                 SELECT COUNT(*)
                 FROM password_reset_requests
                 WHERE email_hash = :count_hash
                   AND requested_at > datetime('now', '-1 hour')
             ) < :maximum"
        );
        $stmt->bindValue(':email_hash', $emailHash, PDO::PARAM_STR);
        $stmt->bindValue(':count_hash', $emailHash, PDO::PARAM_STR);
        $stmt->bindValue(':maximum', self::MAX_DEMANDES_REINITIALISATION, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->rowCount() === 1;
    }

    public function enregistrerJetonReinitialisation(int $id, string $tokenHash, string $expiration): void
    {
        $stmt = $this->db->prepare(
            'UPDATE utilisateur
             SET token_reset = :token, token_expire = :expiration
             WHERE id = :id'
        );
        $stmt->bindValue(':token', $tokenHash, PDO::PARAM_STR);
        $stmt->bindValue(':expiration', $expiration, PDO::PARAM_STR);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        if ($stmt->rowCount() !== 1) {
            throw new RuntimeException('Le compte ciblé par la demande de réinitialisation est introuvable.');
        }
    }

    public function trouverIdParJetonReinitialisation(string $tokenHash): ?int
    {
        $stmt = $this->db->prepare(
            'SELECT id
             FROM utilisateur
             WHERE token_reset = :token AND token_expire > CURRENT_TIMESTAMP
             LIMIT 1'
        );
        $stmt->bindValue(':token', $tokenHash, PDO::PARAM_STR);
        $stmt->execute();

        $id = $stmt->fetchColumn();
        return $id !== false ? (int) $id : null;
    }

    public function reinitialiserMotDePasseAvecJeton(string $tokenHash, string $nouveauMotDePasse): bool
    {
        $hachage = password_hash($nouveauMotDePasse, PASSWORD_DEFAULT);
        if (!is_string($hachage)) {
            throw new RuntimeException('Le nouveau mot de passe n’a pas pu être haché.');
        }

        $stmt = $this->db->prepare(
            'UPDATE utilisateur
             SET mot_de_passe = :mot_de_passe, token_reset = NULL, token_expire = NULL
             WHERE token_reset = :token AND token_expire > CURRENT_TIMESTAMP'
        );
        $stmt->bindValue(':mot_de_passe', $hachage, PDO::PARAM_STR);
        $stmt->bindValue(':token', $tokenHash, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->rowCount() === 1;
    }

    /**
     * Crée un lecteur (rôle et langue fixés ici, jamais par le formulaire).
     *
     * @return int identifiant du nouvel utilisateur
     * @throws DomainException si l'e-mail existe déjà
     * @throws RuntimeException si les tables de référence sont vides
     */
    public function creerLecteur(string $nom, string $email, string $motDePasse): int
    {
        $idRole   = (new RoleModel($this->db))->idParNom(RoleModel::LECTEUR);
        $idLangue = $this->idParValeur('langue', 'code', self::LANGUE_PAR_DEFAUT);

        try {
            $stmt = $this->db->prepare(
                'INSERT INTO utilisateur (nom, email, mot_de_passe, id_role, id_langue, email_verified_at)
                 VALUES (:nom, :email, :mot_de_passe, :id_role, :id_langue, NULL)'
            );
            $stmt->bindValue(':nom', $nom, PDO::PARAM_STR);
            $stmt->bindValue(':email', $email, PDO::PARAM_STR);
            $stmt->bindValue(':mot_de_passe', password_hash($motDePasse, PASSWORD_DEFAULT), PDO::PARAM_STR);
            $stmt->bindValue(':id_role', $idRole, PDO::PARAM_INT);
            $stmt->bindValue(':id_langue', $idLangue, PDO::PARAM_INT);
            $stmt->execute();
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') { // contrainte UNIQUE sur email
                throw new DomainException('Email déjà utilisé', 0, $e);
            }
            throw $e;
        }

        return (int) $this->db->lastInsertId();
    }

    // ---- Sécurité de la connexion -------------------------------------------

    public function estBloque(array $utilisateur): bool
    {
        return !empty($utilisateur['bloque_jusqua'])
            && $utilisateur['bloque_jusqua'] > date('Y-m-d H:i:s');
    }

    public function minutesRestantes(array $utilisateur): int
    {
        return max(1, (int) ceil((strtotime((string) $utilisateur['bloque_jusqua']) - time()) / 60));
    }

    /** Compte un échec ; au 5e échec consécutif, bloque le compte pour quelques minutes. */
    public function enregistrerEchec(int $id): void
    {
        $stmtInc = $this->db->prepare('UPDATE utilisateur SET tentatives_echec = tentatives_echec + 1 WHERE id = :id');
        $stmtInc->bindValue(':id', $id, PDO::PARAM_INT);
        $stmtInc->execute();

        $stmt = $this->db->prepare('SELECT tentatives_echec FROM utilisateur WHERE id = :id LIMIT 1');
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        if ((int) $stmt->fetchColumn() >= self::MAX_ECHECS) {
            $jusqua = date('Y-m-d H:i:s', time() + self::DUREE_BLOCAGE_MIN * 60);
            $stmtLock = $this->db->prepare('UPDATE utilisateur SET tentatives_echec = 0, bloque_jusqua = :jusqua WHERE id = :id');
            $stmtLock->bindValue(':jusqua', $jusqua, PDO::PARAM_STR);
            $stmtLock->bindValue(':id', $id, PDO::PARAM_INT);
            $stmtLock->execute();
        }
    }

    public function reinitialiserEchecs(int $id): void
    {
        $stmt = $this->db->prepare('UPDATE utilisateur SET tentatives_echec = 0, bloque_jusqua = NULL WHERE id = :id');
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
    }

    /** Remet à jour le hachage si l'algorithme par défaut de PHP a évolué. */
    public function rehacherSiNecessaire(int $id, string $motDePasse, string $hashActuel): void
    {
        if (password_needs_rehash($hashActuel, PASSWORD_DEFAULT)) {
            $stmt = $this->db->prepare('UPDATE utilisateur SET mot_de_passe = :hash WHERE id = :id');
            $stmt->bindValue(':hash', password_hash($motDePasse, PASSWORD_DEFAULT), PDO::PARAM_STR);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
        }
    }

    // ---- CRUD d'administration ----------------------------------------------

    public function countAll(): int
    {
        $stmt = $this->db->query('SELECT COUNT(*) FROM utilisateur');
        return (int) $stmt->fetchColumn();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function getAll(): array
    {
        $stmt = $this->db->query('SELECT id, nom, email FROM utilisateur ORDER BY nom ASC');
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function getPaginated(int $limit, int $offset): array
    {
        $limit = max(1, $limit);
        $offset = max(0, $offset);

        $sql = 'SELECT u.id, u.nom, u.email, u.id_role, u.id_langue, u.notifications, u.actif, u.date_creation,
                       r.nom AS role_nom, l.code AS langue_code
                FROM utilisateur u
                INNER JOIN role r ON u.id_role = r.id
                INNER JOIN langue l ON u.id_langue = l.id
                ORDER BY u.id DESC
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

        $sql = 'SELECT u.id, u.nom, u.email, u.email_verified_at, u.pending_email,
                       u.id_role, u.id_langue, u.notifications, u.actif, u.tentatives_echec, u.date_creation,
                       r.nom AS role_nom, l.code AS langue_code
                FROM utilisateur u
                INNER JOIN role r ON u.id_role = r.id
                INNER JOIN langue l ON u.id_langue = l.id
                WHERE u.id = :id
                LIMIT 1';

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row !== false ? $row : null;
    }

    /**
     * @return array<int, array{id: int, code: string, libelle: string|null}>
     */
    public function getPreferenceLanguages(): array
    {
        $stmt = $this->db->query(
            "SELECT id, code, libelle FROM langue
             WHERE code IN ('fr', 'en')
             ORDER BY CASE code WHEN 'fr' THEN 0 ELSE 1 END"
        );

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function updatePreferences(int $id, string $languageCode, int $notifications): bool
    {
        if (!in_array($languageCode, ['fr', 'en'], true) || !in_array($notifications, [0, 1], true)) {
            return false;
        }

        $stmt = $this->db->prepare(
            'UPDATE utilisateur
             SET id_langue = (SELECT id FROM langue WHERE code = :language_code),
                 notifications = :notifications
             WHERE id = :id
               AND EXISTS (SELECT 1 FROM langue WHERE code = :supported_language)'
        );
        $stmt->bindValue(':language_code', $languageCode, PDO::PARAM_STR);
        $stmt->bindValue(':notifications', $notifications, PDO::PARAM_INT);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->bindValue(':supported_language', $languageCode, PDO::PARAM_STR);

        return $stmt->execute();
    }

    public function create(string $nom, string $email, string $motDePasse, int $idRole, int $idLangue, int $notifications, int $actif): int
    {
        $sql = 'INSERT INTO utilisateur (nom, email, mot_de_passe, id_role, id_langue, notifications, actif, email_verified_at)
                VALUES (:nom, :email, :mot_de_passe, :id_role, :id_langue, :notifications, :actif, CURRENT_TIMESTAMP)';

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':nom', $nom, PDO::PARAM_STR);
        $stmt->bindValue(':email', $email, PDO::PARAM_STR);
        $stmt->bindValue(':mot_de_passe', password_hash($motDePasse, PASSWORD_DEFAULT), PDO::PARAM_STR);
        $stmt->bindValue(':id_role', $idRole, PDO::PARAM_INT);
        $stmt->bindValue(':id_langue', $idLangue, PDO::PARAM_INT);
        $stmt->bindValue(':notifications', $notifications, PDO::PARAM_INT);
        $stmt->bindValue(':actif', $actif, PDO::PARAM_INT);
        $stmt->execute();

        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, string $nom, string $email, ?string $motDePasse, int $idRole, int $idLangue, int $notifications, int $actif): bool
    {
        if ($motDePasse !== null && $motDePasse !== '') {
            $sql = 'UPDATE utilisateur
                    SET nom = :nom, email = :email, email_verified_at = CURRENT_TIMESTAMP,
                        pending_email = NULL, email_verification_token = NULL, email_verification_expires = NULL,
                        email_verification_sent_at = NULL, mot_de_passe = :mot_de_passe,
                        id_role = :id_role, id_langue = :id_langue, notifications = :notifications, actif = :actif
                    WHERE id = :id';
        } else {
            $sql = 'UPDATE utilisateur
                    SET nom = :nom, email = :email, email_verified_at = CURRENT_TIMESTAMP,
                        pending_email = NULL, email_verification_token = NULL, email_verification_expires = NULL,
                        email_verification_sent_at = NULL, id_role = :id_role,
                        id_langue = :id_langue, notifications = :notifications, actif = :actif
                    WHERE id = :id';
        }

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':nom', $nom, PDO::PARAM_STR);
        $stmt->bindValue(':email', $email, PDO::PARAM_STR);
        if ($motDePasse !== null && $motDePasse !== '') {
            $stmt->bindValue(':mot_de_passe', password_hash($motDePasse, PASSWORD_DEFAULT), PDO::PARAM_STR);
        }
        $stmt->bindValue(':id_role', $idRole, PDO::PARAM_INT);
        $stmt->bindValue(':id_langue', $idLangue, PDO::PARAM_INT);
        $stmt->bindValue(':notifications', $notifications, PDO::PARAM_INT);
        $stmt->bindValue(':actif', $actif, PDO::PARAM_INT);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);

        return $stmt->execute();
    }

    /**
     * @param array<string, mixed> $input
     * @return array{0: array{nom: string, email: string}, 1: array<string, string>}
     */
    public function validateProfileInput(array $input, int $excludeId): array
    {
        $nomRaw = $input['nom'] ?? '';
        $emailRaw = $input['email'] ?? '';
        $nom = is_scalar($nomRaw) ? trim((string) $nomRaw) : '';
        $email = is_scalar($emailRaw) ? mb_strtolower(trim((string) $emailRaw)) : '';
        $errors = [];

        if ($nom === '') {
            $errors['nom'] = 'Le nom est obligatoire.';
        } elseif (mb_strlen($nom) < 2) {
            $errors['nom'] = 'Le nom doit contenir au moins 2 caractères.';
        } elseif (mb_strlen($nom) > 255) {
            $errors['nom'] = 'Le nom ne doit pas dépasser 255 caractères.';
        }

        if ($email === '') {
            $errors['email'] = "L'adresse e-mail est obligatoire.";
        } elseif (mb_strlen($email) > 255 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = "L'adresse e-mail n'est pas valide.";
        } else {
            $stmt = $this->db->prepare(
                'SELECT 1
                 FROM utilisateur
                 WHERE (email = :email_current OR pending_email = :email_pending) AND id != :id
                 LIMIT 1'
            );
            $stmt->bindValue(':email_current', $email, PDO::PARAM_STR);
            $stmt->bindValue(':email_pending', $email, PDO::PARAM_STR);
            $stmt->bindValue(':id', $excludeId, PDO::PARAM_INT);
            $stmt->execute();
            if ($stmt->fetchColumn() !== false) {
                $errors['email'] = 'Cette adresse e-mail est déjà utilisée.';
            }
        }

        return [['nom' => $nom, 'email' => $email], $errors];
    }

    public function updateProfile(int $id, string $nom): void
    {
        try {
            $stmt = $this->db->prepare(
                'UPDATE utilisateur SET nom = :nom WHERE id = :id'
            );
            $stmt->bindValue(':nom', $nom, PDO::PARAM_STR);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
        } catch (PDOException $e) {
            if ($e->getCode() === '23000' || (int) ($e->errorInfo[1] ?? 0) === 19) {
                throw new DomainException('Cette adresse e-mail est déjà utilisée.', 0, $e);
            }
            throw $e;
        }
    }

    public function demanderChangementEmail(int $id, string $email): void
    {
        try {
            $stmt = $this->db->prepare(
                'UPDATE utilisateur
                 SET pending_email = :email,
                     email_verification_token = NULL,
                     email_verification_expires = NULL,
                     email_verification_sent_at = NULL
                 WHERE id = :id'
            );
            $stmt->execute([':email' => $email, ':id' => $id]);
        } catch (PDOException $e) {
            if ($e->getCode() === '23000' || (int) ($e->errorInfo[1] ?? 0) === 19) {
                throw new DomainException('Cette adresse e-mail est déjà utilisée.', 0, $e);
            }
            throw $e;
        }
    }

    public function annulerChangementEmail(int $id): void
    {
        $stmt = $this->db->prepare(
            'UPDATE utilisateur
             SET pending_email = NULL,
                 email_verification_token = NULL,
                 email_verification_expires = NULL,
                 email_verification_sent_at = NULL
             WHERE id = :id'
        );
        $stmt->execute([':id' => $id]);
    }

    public function changerMotDePasse(int $id, string $ancienMotDePasse, string $nouveauMotDePasse): bool
    {
        $stmt = $this->db->prepare('SELECT mot_de_passe FROM utilisateur WHERE id = :id LIMIT 1');
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $hashActuel = $stmt->fetchColumn();

        if (!is_string($hashActuel) || !password_verify($ancienMotDePasse, $hashActuel)) {
            return false;
        }

        $stmt = $this->db->prepare(
            'UPDATE utilisateur
             SET mot_de_passe = :nouveau_hash
             WHERE id = :id AND mot_de_passe = :hash_actuel'
        );
        $stmt->bindValue(':nouveau_hash', password_hash($nouveauMotDePasse, PASSWORD_DEFAULT), PDO::PARAM_STR);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->bindValue(':hash_actuel', $hashActuel, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->rowCount() === 1;
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM utilisateur WHERE id = :id');
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);

        return $stmt->execute();
    }

    /**
     * @param array<string, mixed> $input
     * @return array{0: array{nom: string, email: string, mot_de_passe: string, id_role: int, id_langue: int, notifications: int, actif: int}, 1: array<string, string>}
     */
    public function validateInput(array $input, bool $isCreate = true, ?int $excludeId = null): array
    {
        $nom = trim((string) ($input['nom'] ?? ''));
        $email = trim((string) ($input['email'] ?? ''));
        $motDePasse = (string) ($input['mot_de_passe'] ?? '');
        $idRole = (int) filter_var($input['id_role'] ?? '', FILTER_VALIDATE_INT);
        $idLangue = (int) filter_var($input['id_langue'] ?? '', FILTER_VALIDATE_INT);
        $notifications = isset($input['notifications']) && (string) $input['notifications'] === '1' ? 1 : 0;
        $actif = isset($input['actif']) && (string) $input['actif'] === '1' ? 1 : 0;

        $errors = [];

        if ($nom === '') {
            $errors['nom'] = 'Le nom est obligatoire.';
        } elseif (mb_strlen($nom) > 255) {
            $errors['nom'] = 'Le nom ne doit pas dépasser 255 caractères.';
        }

        if ($email === '') {
            $errors['email'] = "L'email est obligatoire.";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = "L'email n'est pas valide.";
        } elseif (mb_strlen($email) > 255) {
            $errors['email'] = "L'email ne doit pas dépasser 255 caractères.";
        } else {
            $sql = 'SELECT id FROM utilisateur WHERE (email = :email OR pending_email = :pending_email)';
            if ($excludeId !== null) {
                $sql .= ' AND id != :id';
            }
            $stmt = $this->db->prepare($sql . ' LIMIT 1');
            $stmt->bindValue(':email', $email, PDO::PARAM_STR);
            $stmt->bindValue(':pending_email', $email, PDO::PARAM_STR);
            if ($excludeId !== null) {
                $stmt->bindValue(':id', $excludeId, PDO::PARAM_INT);
            }
            $stmt->execute();
            if ($stmt->fetch() !== false) {
                $errors['email'] = 'Cet email est déjà utilisé.';
            }
        }

        if ($isCreate && $motDePasse === '') {
            $errors['mot_de_passe'] = 'Le mot de passe est obligatoire.';
        } elseif ($motDePasse !== '' && mb_strlen($motDePasse) < 6) {
            $errors['mot_de_passe'] = 'Le mot de passe doit contenir au moins 6 caractères.';
        }

        $roleModel = new RoleModel($this->db);
        if ($idRole <= 0 || $roleModel->getById($idRole) === null) {
            $errors['id_role'] = 'Veuillez sélectionner un rôle valide.';
        }

        $langueModel = new LangueModel($this->db);
        if ($idLangue <= 0 || $langueModel->getById($idLangue) === null) {
            $errors['id_langue'] = 'Veuillez sélectionner une langue valide.';
        }

        return [
            [
                'nom' => $nom,
                'email' => $email,
                'mot_de_passe' => $motDePasse,
                'id_role' => $idRole,
                'id_langue' => $idLangue,
                'notifications' => $notifications,
                'actif' => $actif,
            ],
            $errors,
        ];
    }

    private function idParValeur(string $table, string $colonne, string $valeur): int
    {
        // $table et $colonne viennent uniquement du code ci-dessus, jamais de l'utilisateur
        $stmt = $this->db->prepare("SELECT id FROM $table WHERE $colonne = :valeur LIMIT 1");
        $stmt->bindValue(':valeur', $valeur, PDO::PARAM_STR);
        $stmt->execute();
        $id = $stmt->fetchColumn();

        if ($id === false) {
            throw new RuntimeException("Valeur '$valeur' introuvable dans $table (seed.sql manquant ?)");
        }

        return (int) $id;
    }
}