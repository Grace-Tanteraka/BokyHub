<?php

declare(strict_types=1);

namespace app\utils;

use app\models\RoleModel;
use RuntimeException;

class RoleView
{
    public static function path(string $view): string
    {
        $role = $_SESSION['user']['role'] ?? null;
        $directory = match ($role) {
            RoleModel::LECTEUR => 'lecteur',
            RoleModel::GESTIONNAIRE => 'gestionnaire',
            RoleModel::ADMIN => 'administrateur',
            null => 'public',
            default => throw new RuntimeException('Rôle invalide pour le rendu de la vue.'),
        };

        return $directory . '/' . $view;
    }
}
