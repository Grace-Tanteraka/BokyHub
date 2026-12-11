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

        if (!in_array($role, [RoleModel::LECTEUR, RoleModel::GESTIONNAIRE, RoleModel::ADMIN], true)) {
            return $items;
        }

        $items[] = ['Livres', '/livres', 'Consulter le catalogue des livres.'];

        if (in_array($role, [RoleModel::LECTEUR, RoleModel::GESTIONNAIRE], true)) {
            $items[] = ['Emprunts', '/emprunts', 'Les emprunts en cours et leurs dates de retour.'];
        }
        if (in_array($role, RoleModel::PERSONNEL, true)) {
            $items[] = ['Tableau de bord', '/tableau-de-bord', 'Les retards et l\'activité de la bibliothèque.'];
            $items[] = ['Corbeille', '/corbeille', 'Livres mis à la corbeille; suppression définitive réservée à l\'administrateur.'];
            $items[] = ['Catégories', '/categories', 'Organiser les livres par catégorie.'];
            $items[] = ['États des exemplaires', '/etats-exemplaires', 'Gérer les états disponibles pour les exemplaires.'];
            $items[] = ['Exemplaires', '/exemplaires', 'Gérer les copies physiques des livres.'];
            $items[] = ['Langues', '/langues', 'Gérer les langues des livres.'];
        }
        if ($role === RoleModel::ADMIN) {
            $items[] = ['Utilisateurs', '/utilisateurs', 'Les comptes et leurs rôles.'];
            $items[] = ['Rôles', '/roles', 'Gérer les rôles et les permissions des comptes.'];
            $items[] = ['Journal des actions', '/admin/journal', 'Consulter le journal des actions sensibles.'];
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