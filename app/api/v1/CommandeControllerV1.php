<?php

namespace app\api\v1;
use app\models\EmpruntModel;
use app\api\Reponse;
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
            Reponse::erreur("Emprunt $id introuvable", 404);
            return;
        }
        Reponse::ok($emprunt);
    }

    public static function creer(): void
    {
        $data = Flight::request()->data->getData();

        $id = EmpruntModel::creer($data);
        if ($id > 0){
            Reponse::ok(['id' => $id], 201);
        } else {
            Reponse::erreur('Impossible de créer l\'emprunt', 400);
        }
    }
}
