<?php

namespace app\models;

use PDO;

class JournalModel
{
    public function __construct(private PDO $db)
    {
    }

    public function enregistrer(?int $idUtilisateur, string $action, string $cible): void
    {
        $this->db->prepare('INSERT INTO journal (id_utilisateur, action, cible) VALUES (?, ?, ?)')
            ->execute([$idUtilisateur, $action, $cible]);
    }
}