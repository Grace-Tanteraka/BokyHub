<?php

use app\controllers\ApiExampleController;
use app\controllers\AuthController;
use app\controllers\HomeController;
use app\middlewares\SecurityHeadersMiddleware;
use app\middlewares\SessionExpirationMiddleware;
use flight\Engine;
use flight\net\Router;

/**
 * @var Router $router
 * @var Engine $app
 */

$router->group('', function (Router $router) use ($app) {

    $router->get('/', [HomeController::class, 'accueil']);

    // --- Authentification (besoin 1) ---
    $router->get('/inscription',  [AuthController::class, 'afficherInscription']);
    $router->post('/inscription', [AuthController::class, 'inscrire']);
    $router->get('/connexion',    [AuthController::class, 'afficherConnexion']);
    $router->post('/connexion',   [AuthController::class, 'connecter']);
    $router->post('/deconnexion', [AuthController::class, 'deconnecter']);

    $router->get('/test-db', function () {
        $nb = Flight::db()
            ->query('SELECT COUNT(*) FROM livre')
            ->fetchColumn();

        echo "Connexion OK : $nb livres en base";
    });

    $router->group('/api', function () use ($router) {

        $router->get('/users', [
            ApiExampleController::class,
            'getUsers'
        ]);

        $router->get('/users/@id:[0-9]+', [
            ApiExampleController::class,
            'getUser'
        ]);

        $router->post('/users/@id:[0-9]+', [
            ApiExampleController::class,
            'updateUser'
        ]);

    });

}, [SecurityHeadersMiddleware::class, SessionExpirationMiddleware::class]);