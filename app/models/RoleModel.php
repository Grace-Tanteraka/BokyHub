<?php

namespace app\models;

use PDO;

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

    public function __construct(private PDO $db)
    {
    }

    /** Tous les rôles (pour une liste déroulante côté administrateur, par exemple). */
    public function lister(): array
    {
        return $this->db->query('SELECT id, nom FROM role ORDER BY id')->fetchAll(PDO::FETCH_ASSOC);
    }

    /** @throws \RuntimeException si le rôle n'existe pas en base */
    public function idParNom(string $nom): int
    {
        $stmt = $this->db->prepare('SELECT id FROM role WHERE nom = ?');
        $stmt->execute([$nom]);
        $id = $stmt->fetchColumn();
        if (!$id) {
            throw new \RuntimeException("Rôle '$nom' introuvable dans la table role (seed.sql manquant ?)");
        }
        return (int) $id;
    }
}