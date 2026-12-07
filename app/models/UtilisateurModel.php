<?php

namespace app\models;

use PDO;

/**
 * Accès à la table `utilisateur`. Aucune logique d'affichage ni de requête HTTP ici.
 */
class UtilisateurModel
{
    private const ROLE_PAR_DEFAUT   = 'utilisateur'; // lecteur
    private const LANGUE_PAR_DEFAUT = 'fr';

    public function __construct(private PDO $db)
    {
    }

    public function emailExiste(string $email): bool
    {
        $stmt = $this->db->prepare('SELECT 1 FROM utilisateur WHERE email = ?');
        $stmt->execute([$email]);
        return (bool) $stmt->fetchColumn();
    }

    public function trouverParEmail(string $email): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM utilisateur WHERE email = ?');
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
        $idRole   = $this->idParValeur('role', 'nom', self::ROLE_PAR_DEFAUT);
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