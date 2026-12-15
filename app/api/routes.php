<?php

use app\api\v1\CommandeControllerV1;
use app\api\Reponse;
use Flight;

Flight::group('/api/v1', function () {
    Flight::route('GET /commandes', [CommandeControllerV1::class, 'lister']);
    Flight::route('GET /commandes/@id', [CommandeControllerV1::class, 'lire']);

    Flight::route('POST /commandes', function () {
        Flight::json(['message' => 'POST /api/v1/commandes']);
    });
});

Flight::map('notFound', function () {
    if (str_starts_with(Flight::request()->url, '/api')) {
        Reponse::erreur('Route introuvable', 404);
    } else {
        Flight::response()->status(404);
        Flight::render('errors/404', [
            'title' => 'Page introuvable (404) — BokyHub',
            'url' => Flight::request()->url,
        ]);
    }
});