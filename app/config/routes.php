
<?php

use app\controllers\ApiExampleController;
use app\controllers\LivreController;
use app\middlewares\SecurityHeadersMiddleware;
use flight\Engine;
use flight\net\Router;

/**
 * @var Router $router
 * @var Engine $app
 */

$router->group('', function (Router $router) use ($app) {

    $router->get('/', function () use ($app) {
        $app->render('welcome', [
            'message' => 'You are gonna do great things!'
        ]);
    });

    $router->get('/test-db', function () {
        $nb = Flight::db()
            ->query('SELECT COUNT(*) FROM livre')
            ->fetchColumn();

        echo "Connexion OK : $nb livres en base";
    });

    $router->get('/livres', [
        app\controllers\LivreController::class,
        'listLivres'
    ]);

    $router->get('/livres/@id', [
        app\controllers\LivreController::class,
        'showLivre'
    ]);

    $router->get('/livres/@id/modifier', [
        app\controllers\LivreController::class,
        'editLivre'
    ]);

    $router->get('/livres/@id/supprimer', [
        app\controllers\LivreController::class,
        'deleteLivre'
    ]);

    $router->get('/livres/creer', [
        app\controllers\LivreController::class,
        'creerLivre'
    ]);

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
}, [SecurityHeadersMiddleware::class]);
