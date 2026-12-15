<?php

namespace app\api\v1;
use app\models\EmpruntModel;
use Flight;

class CommandeControllerV1
{
    public static function lister(): void
    {
        $liste = EmpruntModel::lister();
        Flight::json($liste);
    }

    public static function lire(int $id): void
    {
        $emprunt = EmpruntModel::trouver($id);
        if ($emprunt === null) {
            Flight::notFound();
            return;
        }
        Flight::json($emprunt);
    }
}
