<?php

namespace app\api\v1;

use app\models\EmpruntModel;
use app\api\Reponse;
use app\presenters\CommandePresenterV2;
use Flight;

class CommandeControllerV2
{
    public static function lister(): void
    {
        $statut = isset($_GET['statut']) && trim((string) $_GET['statut']) !== ''
            ? trim((string) $_GET['statut'])
            : null;

        $page = max(1, (int) filter_var($_GET['page'] ?? 1, FILTER_VALIDATE_INT) ?: 1);
        $limite = (int) filter_var($_GET['limite'] ?? 10, FILTER_VALIDATE_INT);
        if ($limite <= 0) {
            $limite = 10;
        }
        $limite = min($limite, 100);
        $decalage = ($page - 1) * $limite;

        $lignes = EmpruntModel::lister($statut, $limite, $decalage);
        $total = EmpruntModel::compter($statut);
        $data = array_map([CommandePresenterV2::class, 'presenter'], $lignes);

        Reponse::ok([
            'data' => $data,
            'meta' => [
                'page'   => $page,
                'limite' => $limite,
                'total'  => $total,
            ],
        ], 200);
    }

    public static function lire($id): void
    {
        $id = (int) $id;
        $emprunt = EmpruntModel::trouver($id);
        if ($emprunt === null) {
            Reponse::erreur("Emprunt $id introuvable", 404);
            return;
        }
        Reponse::ok($emprunt);
    }

    public static function creer(): void
    {
        $data = json_decode(Flight::request()->getBody(), true);
        if (!is_array($data)) {
            Reponse::erreur('Corps JSON invalide', 400);
            return;
        }

        $erreurs = EmpruntModel::valider($data);
        if ($erreurs !== []) {
            Flight::json(['erreurs' => $erreurs], 422);
            return;
        }

        $id = EmpruntModel::creer($data);
        if ($id > 0) {
            Flight::response()->header('Location', "/api/v1/commandes/$id");
            Reponse::ok(['id' => $id], 201);
        } else {
            Reponse::erreur('Impossible de créer l\'emprunt', 400);
        }
    }

    public static function modifier($id): void
    {
        $id = (int) $id;
        $data = json_decode(Flight::request()->getBody(), true);
        if (!is_array($data)) {
            Reponse::erreur('Corps JSON invalide', 400);
            return;
        }

        $erreurs = EmpruntModel::valider($data, true);
        if ($erreurs !== []) {
            Flight::json(['erreurs' => $erreurs], 422);
            return;
        }

        $resultat = EmpruntModel::modifier($id, $data);
        if ($resultat) {
            Reponse::ok(['message' => "Emprunt $id modifié avec succès"]);
        } else {
            Reponse::erreur("Impossible de modifier l'emprunt $id", 400);
        }
    }

    public static function supprimer($id): void
    {
        $id = (int) $id;
        $resultat = EmpruntModel::supprimer($id);
        if ($resultat) {
            Reponse::ok(['message' => "Emprunt $id supprimé avec succès"]);
        } else {
            Reponse::erreur("Impossible de supprimer l'emprunt $id", 400);
        }
    }
}
