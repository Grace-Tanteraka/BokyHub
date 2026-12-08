<?php

namespace app\utils;

use app\models\RoleModel;

/**
 * Entrées du menu selon le rôle. Le menu n'est qu'une aide à la navigation :
 * la vraie protection reste dans routes.php (RoleMiddleware). Les deux doivent rester cohérents.
 */
class Menu
{
    /** @return array<int, array{0:string,1:string,2:string}> [libellé, adresse, description] */
    public static function items(?string $role): array
    {
        $items = [];
        if ($role === null) {
            return $items;
        }

        if (in_array($role, [RoleModel::LECTEUR, RoleModel::GESTIONNAIRE], true)) {
            $items[] = ['Emprunts', '/emprunts', 'Les emprunts en cours et leurs dates de retour.'];
        }
        if (in_array($role, RoleModel::PERSONNEL, true)) {
            $items[] = ['Tableau de bord', '/tableau-de-bord', 'Les retards et l\'activité de la bibliothèque.'];
            $items[] = ['Corbeille', '/corbeille', 'Les livres supprimés, que l\'on peut restaurer.'];
        }
        if ($role === RoleModel::ADMIN) {
            $items[] = ['Utilisateurs', '/utilisateurs', 'Les comptes et leurs rôles.'];
        }
        return $items;
    }

    public static function libelleRole(?string $role): string
    {
        return [
            RoleModel::LECTEUR      => 'lecteur',
            RoleModel::GESTIONNAIRE => 'bibliothécaire',
            RoleModel::ADMIN        => 'administrateur',
        ][$role] ?? '';
    }
}