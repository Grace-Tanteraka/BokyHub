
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

    $router->get('/livres/creer', [
        app\controllers\LivreController::class,
        'creerLivre'
    ]);

    $router->post('/livres/creer', [
        app\controllers\LivreController::class,
        'storeLivre'
    ]);

    $router->get('/livres/@id', [
        app\controllers\LivreController::class,
        'showLivre'
    ]);

    $router->get('/livres/@id/modifier', [
        app\controllers\LivreController::class,
        'editLivre'
    ]);

    $router->post('/livres/@id/modifier', [
        app\controllers\LivreController::class,
        'updateLivre'
    ]);

    $router->get('/livres/@id/supprimer', [
        app\controllers\LivreController::class,
        'deleteLivre'
    ]);

    $router->post('/livres/@id/supprimer', [
        app\controllers\LivreController::class,
        'confirmDeleteLivre'
    ]);

    // Rôles
    $router->get('/roles', [app\controllers\RoleController::class, 'listRoles']);
    $router->get('/roles/creer', [app\controllers\RoleController::class, 'creerRole']);
    $router->post('/roles/creer', [app\controllers\RoleController::class, 'storeRole']);
    $router->get('/roles/@id', [app\controllers\RoleController::class, 'showRole']);
    $router->get('/roles/@id/modifier', [app\controllers\RoleController::class, 'editRole']);
    $router->post('/roles/@id/modifier', [app\controllers\RoleController::class, 'updateRole']);
    $router->get('/roles/@id/supprimer', [app\controllers\RoleController::class, 'deleteRole']);
    $router->post('/roles/@id/supprimer', [app\controllers\RoleController::class, 'confirmDeleteRole']);

    // Langues
    $router->get('/langues', [app\controllers\LangueController::class, 'listLangues']);
    $router->get('/langues/creer', [app\controllers\LangueController::class, 'creerLangue']);
    $router->post('/langues/creer', [app\controllers\LangueController::class, 'storeLangue']);
    $router->get('/langues/@id', [app\controllers\LangueController::class, 'showLangue']);
    $router->get('/langues/@id/modifier', [app\controllers\LangueController::class, 'editLangue']);
    $router->post('/langues/@id/modifier', [app\controllers\LangueController::class, 'updateLangue']);
    $router->get('/langues/@id/supprimer', [app\controllers\LangueController::class, 'deleteLangue']);
    $router->post('/langues/@id/supprimer', [app\controllers\LangueController::class, 'confirmDeleteLangue']);

    // États d'exemplaire
    $router->get('/etats-exemplaires', [app\controllers\EtatExemplaireController::class, 'listEtats']);
    $router->get('/etats-exemplaires/creer', [app\controllers\EtatExemplaireController::class, 'creerEtat']);
    $router->post('/etats-exemplaires/creer', [app\controllers\EtatExemplaireController::class, 'storeEtat']);
    $router->get('/etats-exemplaires/@id', [app\controllers\EtatExemplaireController::class, 'showEtat']);
    $router->get('/etats-exemplaires/@id/modifier', [app\controllers\EtatExemplaireController::class, 'editEtat']);
    $router->post('/etats-exemplaires/@id/modifier', [app\controllers\EtatExemplaireController::class, 'updateEtat']);
    $router->get('/etats-exemplaires/@id/supprimer', [app\controllers\EtatExemplaireController::class, 'deleteEtat']);
    $router->post('/etats-exemplaires/@id/supprimer', [app\controllers\EtatExemplaireController::class, 'confirmDeleteEtat']);

    // Catégories
    $router->get('/categories', [app\controllers\CategorieController::class, 'listCategories']);
    $router->get('/categories/creer', [app\controllers\CategorieController::class, 'creerCategorie']);
    $router->post('/categories/creer', [app\controllers\CategorieController::class, 'storeCategorie']);
    $router->get('/categories/@id', [app\controllers\CategorieController::class, 'showCategorie']);
    $router->get('/categories/@id/modifier', [app\controllers\CategorieController::class, 'editCategorie']);
    $router->post('/categories/@id/modifier', [app\controllers\CategorieController::class, 'updateCategorie']);
    $router->get('/categories/@id/supprimer', [app\controllers\CategorieController::class, 'deleteCategorie']);
    $router->post('/categories/@id/supprimer', [app\controllers\CategorieController::class, 'confirmDeleteCategorie']);

    // Utilisateurs
    $router->get('/utilisateurs', [app\controllers\UtilisateurController::class, 'listUtilisateurs']);
    $router->get('/utilisateurs/creer', [app\controllers\UtilisateurController::class, 'creerUtilisateur']);
    $router->post('/utilisateurs/creer', [app\controllers\UtilisateurController::class, 'storeUtilisateur']);
    $router->get('/utilisateurs/@id', [app\controllers\UtilisateurController::class, 'showUtilisateur']);
    $router->get('/utilisateurs/@id/modifier', [app\controllers\UtilisateurController::class, 'editUtilisateur']);
    $router->post('/utilisateurs/@id/modifier', [app\controllers\UtilisateurController::class, 'updateUtilisateur']);
    $router->get('/utilisateurs/@id/supprimer', [app\controllers\UtilisateurController::class, 'deleteUtilisateur']);
    $router->post('/utilisateurs/@id/supprimer', [app\controllers\UtilisateurController::class, 'confirmDeleteUtilisateur']);

    // Exemplaires
    $router->get('/exemplaires', [app\controllers\ExemplaireController::class, 'listExemplaires']);
    $router->get('/exemplaires/creer', [app\controllers\ExemplaireController::class, 'creerExemplaire']);
    $router->post('/exemplaires/creer', [app\controllers\ExemplaireController::class, 'storeExemplaire']);
    $router->get('/exemplaires/@id', [app\controllers\ExemplaireController::class, 'showExemplaire']);
    $router->get('/exemplaires/@id/modifier', [app\controllers\ExemplaireController::class, 'editExemplaire']);
    $router->post('/exemplaires/@id/modifier', [app\controllers\ExemplaireController::class, 'updateExemplaire']);
    $router->get('/exemplaires/@id/supprimer', [app\controllers\ExemplaireController::class, 'deleteExemplaire']);
    $router->post('/exemplaires/@id/supprimer', [app\controllers\ExemplaireController::class, 'confirmDeleteExemplaire']);

    // Emprunts
    $router->get('/emprunts', [app\controllers\EmpruntController::class, 'listEmprunts']);
    $router->get('/emprunts/creer', [app\controllers\EmpruntController::class, 'creerEmprunt']);
    $router->post('/emprunts/creer', [app\controllers\EmpruntController::class, 'storeEmprunt']);
    $router->get('/emprunts/@id', [app\controllers\EmpruntController::class, 'showEmprunt']);
    $router->get('/emprunts/@id/modifier', [app\controllers\EmpruntController::class, 'editEmprunt']);
    $router->post('/emprunts/@id/modifier', [app\controllers\EmpruntController::class, 'updateEmprunt']);
    $router->get('/emprunts/@id/supprimer', [app\controllers\EmpruntController::class, 'deleteEmprunt']);
    $router->post('/emprunts/@id/supprimer', [app\controllers\EmpruntController::class, 'confirmDeleteEmprunt']);

    // Journaux
    $router->get('/journaux', [app\controllers\JournalController::class, 'listJournaux']);
    $router->get('/journaux/creer', [app\controllers\JournalController::class, 'creerJournal']);
    $router->post('/journaux/creer', [app\controllers\JournalController::class, 'storeJournal']);
    $router->get('/journaux/@id', [app\controllers\JournalController::class, 'showJournal']);
    $router->get('/journaux/@id/modifier', [app\controllers\JournalController::class, 'editJournal']);
    $router->post('/journaux/@id/modifier', [app\controllers\JournalController::class, 'updateJournal']);
    $router->get('/journaux/@id/supprimer', [app\controllers\JournalController::class, 'deleteJournal']);
    $router->post('/journaux/@id/supprimer', [app\controllers\JournalController::class, 'confirmDeleteJournal']);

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
