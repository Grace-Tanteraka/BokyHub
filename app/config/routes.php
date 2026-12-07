<?php

use app\controllers\AuthController;
use app\controllers\HomeController;
use app\controllers\PageController;
use app\middlewares\AuthMiddleware;
use app\middlewares\RoleMiddleware;
use app\middlewares\SecurityHeadersMiddleware;
use app\middlewares\SessionExpirationMiddleware;
use app\models\RoleModel;
use flight\Engine;
use flight\net\Router;

/**
 * @var Router $router
 * @var Engine $app
 *
 * Chaque route est dans l'un des 4 blocs ci-dessous. Voir docs/tableau_controle_routes.md.
 * Règle : une nouvelle route se range TOUJOURS dans un bloc, jamais "en dehors".
 */

// Middlewares communs à toutes les routes (ordre : en-têtes, puis expiration de session)
$commun = [SecurityHeadersMiddleware::class, SessionExpirationMiddleware::class];

$router->group('', function (Router $router) use ($app) {

    // ───────── 1. Routes publiques ─────────
    $router->get('/', [HomeController::class, 'accueil']);

    $router->get('/inscription',  [AuthController::class, 'afficherInscription']);
    $router->post('/inscription', [AuthController::class, 'inscrire']);
    $router->get('/connexion',    [AuthController::class, 'afficherConnexion']);
    $router->post('/connexion',   [AuthController::class, 'connecter']);

    // ───────── 2. Routes pour tout utilisateur connecté ─────────
    $router->group('', function (Router $router) {
        $router->post('/deconnexion', [AuthController::class, 'deconnecter']);
        $router->get('/profil',       [PageController::class, 'profil']);
    }, [new AuthMiddleware($app)]);

    // ───────── 3. Routes réservées par rôle ─────────
    // Lecteur (ses emprunts) et bibliothécaire, selon le cahier des charges
    $router->group('', function (Router $router) {
        $router->get('/emprunts', [PageController::class, 'emprunts']);
    }, [new RoleMiddleware($app, [RoleModel::LECTEUR, RoleModel::GESTIONNAIRE])]);

    // Personnel : bibliothécaire + admin
    $router->group('', function (Router $router) {
        $router->get('/tableau-de-bord', [PageController::class, 'tableauDeBord']);
        $router->get('/corbeille',       [PageController::class, 'corbeille']);
    }, [new RoleMiddleware($app, RoleModel::PERSONNEL)]);

    // Admin seulement
    $router->group('', function (Router $router) {
        $router->get('/utilisateurs', [PageController::class, 'utilisateurs']);

        $router->get('/test-db', function () {
            $nb = Flight::db()->query('SELECT COUNT(*) FROM livre')->fetchColumn();
            echo "Connexion OK : $nb livres en base";
        });
    }, [new RoleMiddleware($app, [RoleModel::ADMIN])]);

}, $commun);