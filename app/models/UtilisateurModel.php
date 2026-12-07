<?php

namespace app\models;

use PDO;

/**
 * Accès à la table `utilisateur`. Aucune logique d'affichage ni de requête HTTP ici.
 */
class UtilisateurModel
{
    private const LANGUE_PAR_DEFAUT = 'fr';
    private const MAX_ECHECS         = 5;   // échecs consécutifs avant blocage
    private const DUREE_BLOCAGE_MIN  = 15;  // durée du blocage temporaire

    public function __construct(private PDO $db)
    {
    }

    public function emailExiste(string $email): bool
    {
        $stmt = $this->db->prepare('SELECT 1 FROM utilisateur WHERE email = ?');
        $stmt->execute([$email]);
        return (bool) $stmt->fetchColumn();
    }

    /** Renvoie l'utilisateur avec le nom de son rôle (colonne `role`), ou null. */
    public function trouverParEmail(string $email): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT u.*, r.nom AS role
             FROM utilisateur u
             JOIN role r ON r.id = u.id_role
             WHERE u.email = ?'
        );
        $stmt->execute([$email]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function trouverParId(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM utilisateur WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    /**
     * Crée un lecteur (rôle et langue fixés ici, jamais par le formulaire).
     *
     * @return int identifiant du nouvel utilisateur
     * @throws \DomainException si l'e-mail existe déjà
     * @throws \RuntimeException si les tables de référence sont vides
     */
    public function creerLecteur(string $nom, string $email, string $motDePasse): int
    {
        $idRole   = (new RoleModel($this->db))->idParNom(RoleModel::LECTEUR);
        $idLangue = $this->idParValeur('langue', 'code', self::LANGUE_PAR_DEFAUT);

        try {
            $stmt = $this->db->prepare(
                'INSERT INTO utilisateur (nom, email, mot_de_passe, id_role, id_langue)
                 VALUES (?, ?, ?, ?, ?)'
            );
            $stmt->execute([$nom, $email, password_hash($motDePasse, PASSWORD_DEFAULT), $idRole, $idLangue]);
        } catch (\PDOException $e) {
            if ($e->getCode() === '23000') { // contrainte UNIQUE sur email
                throw new \DomainException('Email déjà utilisé', 0, $e);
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
        return max(1, (int) ceil((strtotime($utilisateur['bloque_jusqua']) - time()) / 60));
    }

    /** Compte un échec ; au 5e échec consécutif, bloque le compte pour quelques minutes. */
    public function enregistrerEchec(int $id): void
    {
        $this->db->prepare('UPDATE utilisateur SET tentatives_echec = tentatives_echec + 1 WHERE id = ?')
            ->execute([$id]);

        $stmt = $this->db->prepare('SELECT tentatives_echec FROM utilisateur WHERE id = ?');
        $stmt->execute([$id]);

        if ((int) $stmt->fetchColumn() >= self::MAX_ECHECS) {
            $jusqua = date('Y-m-d H:i:s', time() + self::DUREE_BLOCAGE_MIN * 60);
            $this->db->prepare('UPDATE utilisateur SET tentatives_echec = 0, bloque_jusqua = ? WHERE id = ?')
                ->execute([$jusqua, $id]);
        }
    }

    public function reinitialiserEchecs(int $id): void
    {
        $this->db->prepare('UPDATE utilisateur SET tentatives_echec = 0, bloque_jusqua = NULL WHERE id = ?')
            ->execute([$id]);
    }

    /** Remet à jour le hachage si l'algorithme par défaut de PHP a évolué. */
    public function rehacherSiNecessaire(int $id, string $motDePasse, string $hashActuel): void
    {
        if (password_needs_rehash($hashActuel, PASSWORD_DEFAULT)) {
            $this->db->prepare('UPDATE utilisateur SET mot_de_passe = ? WHERE id = ?')
                ->execute([password_hash($motDePasse, PASSWORD_DEFAULT), $id]);
        }
    }

    private function idParValeur(string $table, string $colonne, string $valeur): int
    {
        // $table et $colonne viennent uniquement du code ci-dessus, jamais de l'utilisateur
        $stmt = $this->db->prepare("SELECT id FROM $table WHERE $colonne = ?");
        $stmt->execute([$valeur]);
        $id = $stmt->fetchColumn();
        if (!$id) {
            throw new \RuntimeException("Valeur '$valeur' introuvable dans $table (seed.sql manquant ?)");
        }
        return (int) $id;
    }
}