<?php

use app\controllers\ApiExampleController;
use app\controllers\AuthController;
use app\controllers\CategorieController;
use app\controllers\EmpruntController;
use app\controllers\EtatExemplaireController;
use app\controllers\ExemplaireController;
use app\controllers\HomeController;
use app\controllers\JournalController;
use app\controllers\LangueController;
use app\controllers\LivreController;
use app\controllers\PageController;
use app\controllers\ProfilController;
use app\controllers\RoleController;
use app\controllers\UtilisateurController;
use app\middlewares\AuthMiddleware;
use app\middlewares\RoleMiddleware;
use app\middlewares\SecurityHeadersMiddleware;
use app\middlewares\SessionExpirationMiddleware;
use app\middlewares\SubmissionTokenMiddleware;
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

// Middlewares communs (ordre : en-têtes, puis expiration de session)
$commun = [SecurityHeadersMiddleware::class, SessionExpirationMiddleware::class];

$router->group('', function (Router $router) use ($app, $commun) {

    // ───────── 1. Routes publiques ─────────
    $router->get('/', [HomeController::class, 'accueil']);

    $router->get('/inscription',  [AuthController::class, 'afficherInscription']);
    $router->post('/inscription', [AuthController::class, 'inscrire']);
    $router->get('/connexion',    [AuthController::class, 'afficherConnexion']);
    $router->post('/connexion',   [AuthController::class, 'connecter']);
    $router->get('/mot-de-passe-oublie', [AuthController::class, 'afficherDemandeReinitialisation']);
    $router->post('/mot-de-passe-oublie', [AuthController::class, 'demanderReinitialisation']);
    $router->get('/mot-de-passe/reinitialiser', [AuthController::class, 'afficherReinitialisation']);
    $router->post('/mot-de-passe/reinitialiser', [AuthController::class, 'reinitialiserMotDePasse']);
    $router->get('/email/verifier', [AuthController::class, 'afficherVerificationEmail']);
    $router->post('/email/verifier', [AuthController::class, 'confirmerVerificationEmail']);
    $router->post('/email/renvoyer', [AuthController::class, 'renvoyerVerificationEmail']);

    // Catalogue public : consultation uniquement
    $router->get('/livres',     [LivreController::class, 'listLivres']);

    // ───────── 2. Routes pour tout utilisateur connecté ─────────
    $router->group('', function (Router $router) {
        $router->post('/deconnexion', [AuthController::class, 'deconnecter']);
    }, [new AuthMiddleware($app, true)]);

    $router->group('', function (Router $router) {
        $router->get('/profil', [ProfilController::class, 'afficher']);
        $router->get('/profil/modifier', [ProfilController::class, 'modifier']);
        $router->post('/profil/modifier', [ProfilController::class, 'enregistrer']);
        $router->get('/profil/mot-de-passe', [ProfilController::class, 'modifierMotDePasse']);
        $router->post('/profil/mot-de-passe', [ProfilController::class, 'enregistrerMotDePasse']);
    }, [new AuthMiddleware($app)]);

    // ───────── 3. Routes réservées par rôle ─────────
    // Lecture des emprunts et dépôt d'une demande par le lecteur
    $router->group('', function (Router $router) {
        $router->get('/emprunts', [EmpruntController::class, 'listEmprunts']);
        $router->get('/emprunts/creer', [EmpruntController::class, 'creerEmprunt']);
        $router->post('/emprunts/creer', [EmpruntController::class, 'storeEmprunt']);
        $router->get('/emprunts/@id', [EmpruntController::class, 'showEmprunt']);
    }, [new RoleMiddleware($app, array_merge([RoleModel::LECTEUR], RoleModel::PERSONNEL))]);

    // Écriture réservée au personnel
    $router->group('', function (Router $router) {
        $router->get('/livres/creer',         [LivreController::class, 'creerLivre']);
        $router->post('/livres/creer',        [LivreController::class, 'storeLivre']);
        $router->get('/livres/@id/modifier',  [LivreController::class, 'editLivre']);
        $router->post('/livres/@id/modifier', [LivreController::class, 'updateLivre']);
        $router->get('/livres/@id/supprimer', [LivreController::class, 'deleteLivre']);
        $router->post('/livres/@id/supprimer',[LivreController::class, 'confirmDeleteLivre']);

        $router->get('/emprunts/@id/modifier',  [EmpruntController::class, 'editEmprunt']);
        $router->post('/emprunts/@id/modifier', [EmpruntController::class, 'updateEmprunt']);
        $router->post('/emprunts/@id/statut', [EmpruntController::class, 'changeStatus']);
        $router->post('/emprunts/@id/retour', [EmpruntController::class, 'recordReturn']);
    }, [new RoleMiddleware($app, RoleModel::PERSONNEL)]);

    // Les routes statiques précèdent les identifiants dynamiques.
    $router->get('/livres/@id', [LivreController::class, 'showLivre']);
    // Gestion des ressources de la bibliothèque
    $router->group('', function (Router $router) {
        $router->get('/tableau-de-bord', [PageController::class, 'tableauDeBord']);
        $router->get('/corbeille',       [LivreController::class, 'listCorbeille']);
        $router->post('/corbeille/livres/@id/restaurer', [LivreController::class, 'restoreLivre']);

        // Catégories
        $router->get('/categories',               [CategorieController::class, 'listCategories']);
        $router->get('/categories/creer',         [CategorieController::class, 'creerCategorie']);
        $router->post('/categories/creer',        [CategorieController::class, 'storeCategorie']);
        $router->get('/categories/@id',           [CategorieController::class, 'showCategorie']);
        $router->get('/categories/@id/modifier',  [CategorieController::class, 'editCategorie']);
        $router->post('/categories/@id/modifier', [CategorieController::class, 'updateCategorie']);

        // États d'exemplaire
        $router->get('/etats-exemplaires',               [EtatExemplaireController::class, 'listEtats']);
        $router->get('/etats-exemplaires/creer',         [EtatExemplaireController::class, 'creerEtat']);
        $router->post('/etats-exemplaires/creer',        [EtatExemplaireController::class, 'storeEtat']);
        $router->get('/etats-exemplaires/@id',           [EtatExemplaireController::class, 'showEtat']);
        $router->get('/etats-exemplaires/@id/modifier',  [EtatExemplaireController::class, 'editEtat']);
        $router->post('/etats-exemplaires/@id/modifier', [EtatExemplaireController::class, 'updateEtat']);

        // Exemplaires
        $router->get('/exemplaires',               [ExemplaireController::class, 'listExemplaires']);
        $router->get('/exemplaires/creer',         [ExemplaireController::class, 'creerExemplaire']);
        $router->post('/exemplaires/creer',        [ExemplaireController::class, 'storeExemplaire']);
        $router->get('/exemplaires/@id',           [ExemplaireController::class, 'showExemplaire']);
        $router->get('/exemplaires/@id/modifier',  [ExemplaireController::class, 'editExemplaire']);
        $router->post('/exemplaires/@id/modifier', [ExemplaireController::class, 'updateExemplaire']);

        // Langues
        $router->get('/langues',               [LangueController::class, 'listLangues']);
        $router->get('/langues/creer',         [LangueController::class, 'creerLangue']);
        $router->post('/langues/creer',        [LangueController::class, 'storeLangue']);
        $router->get('/langues/@id',           [LangueController::class, 'showLangue']);
        $router->get('/langues/@id/modifier',  [LangueController::class, 'editLangue']);
        $router->post('/langues/@id/modifier', [LangueController::class, 'updateLangue']);
    }, [new RoleMiddleware($app, RoleModel::PERSONNEL)]);

    // Admin seulement
    $router->group('', function (Router $router) {
        // Toute suppression physique est réservée à l'administrateur.
        $router->get('/corbeille/livres/@id/supprimer-definitivement', [LivreController::class, 'deleteLivrePermanently']);
        $router->post('/corbeille/livres/@id/supprimer-definitivement', [LivreController::class, 'confirmDeleteLivrePermanently']);

        $router->get('/emprunts/@id/supprimer', [EmpruntController::class, 'deleteEmprunt']);
        $router->post('/emprunts/@id/supprimer', [EmpruntController::class, 'confirmDeleteEmprunt']);

        $router->get('/categories/@id/supprimer', [CategorieController::class, 'deleteCategorie']);
        $router->post('/categories/@id/supprimer', [CategorieController::class, 'confirmDeleteCategorie']);

        $router->get('/etats-exemplaires/@id/supprimer', [EtatExemplaireController::class, 'deleteEtat']);
        $router->post('/etats-exemplaires/@id/supprimer', [EtatExemplaireController::class, 'confirmDeleteEtat']);

        $router->get('/exemplaires/@id/supprimer', [ExemplaireController::class, 'deleteExemplaire']);
        $router->post('/exemplaires/@id/supprimer', [ExemplaireController::class, 'confirmDeleteExemplaire']);

        $router->get('/langues/@id/supprimer', [LangueController::class, 'deleteLangue']);
        $router->post('/langues/@id/supprimer', [LangueController::class, 'confirmDeleteLangue']);

        $router->get('/utilisateurs',               [UtilisateurController::class, 'listUtilisateurs']);
        $router->get('/utilisateurs/creer',         [UtilisateurController::class, 'creerUtilisateur']);
        $router->post('/utilisateurs/creer',        [UtilisateurController::class, 'storeUtilisateur']);
        $router->get('/utilisateurs/@id',           [UtilisateurController::class, 'showUtilisateur']);
        $router->get('/utilisateurs/@id/modifier',  [UtilisateurController::class, 'editUtilisateur']);
        $router->post('/utilisateurs/@id/modifier', [UtilisateurController::class, 'updateUtilisateur']);
        $router->get('/utilisateurs/@id/supprimer', [UtilisateurController::class, 'deleteUtilisateur']);
        $router->post('/utilisateurs/@id/supprimer',[UtilisateurController::class, 'confirmDeleteUtilisateur']);

        $router->get('/roles',               [RoleController::class, 'listRoles']);
        $router->get('/roles/creer',         [RoleController::class, 'creerRole']);
        $router->post('/roles/creer',        [RoleController::class, 'storeRole']);
        $router->get('/roles/@id',           [RoleController::class, 'showRole']);
        $router->get('/roles/@id/modifier',  [RoleController::class, 'editRole']);
        $router->post('/roles/@id/modifier', [RoleController::class, 'updateRole']);
        $router->get('/roles/@id/supprimer', [RoleController::class, 'deleteRole']);
        $router->post('/roles/@id/supprimer',[RoleController::class, 'confirmDeleteRole']);

        $router->get('/journaux',               [JournalController::class, 'listJournaux']);
        $router->get('/journaux/creer',         [JournalController::class, 'creerJournal']);
        $router->post('/journaux/creer',        [JournalController::class, 'storeJournal']);
        $router->get('/journaux/@id',           [JournalController::class, 'showJournal']);
        $router->get('/journaux/@id/modifier',  [JournalController::class, 'editJournal']);
        $router->post('/journaux/@id/modifier', [JournalController::class, 'updateJournal']);
        $router->get('/journaux/@id/supprimer', [JournalController::class, 'deleteJournal']);
        $router->post('/journaux/@id/supprimer',[JournalController::class, 'confirmDeleteJournal']);

        $router->get('/test-db', function () {
            $nb = Flight::db()->query('SELECT COUNT(*) FROM livre')->fetchColumn();
            echo "Connexion OK : $nb livres en base";
        });
    }, [new RoleMiddleware($app, [RoleModel::ADMIN])]);

    // ───────── 4. Routes API ─────────
    $router->group('/api', function () use ($router) {
        $router->post('/users/@id:[0-9]+', [ApiExampleController::class, 'updateUser']);
    }, $commun);

}, [SecurityHeadersMiddleware::class, SubmissionTokenMiddleware::class]);