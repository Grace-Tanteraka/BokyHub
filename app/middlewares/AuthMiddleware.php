<?php
declare(strict_types=1);

namespace app\middlewares;

use app\utils\Flash;
use flight\Engine;

/** Exige d'être connecté, quel que soit le rôle. */
class AuthMiddleware
{
    protected Engine $app;

    public function __construct(Engine $app)
    {
        $this->app = $app;
    }

    public function before(array $params): void
    {
        if (empty($_SESSION['user'])) {
            Flash::set('info', "Veuillez vous connecter pour accéder à cette page.");
            $this->app->redirect('/connexion');
            $this->app->stop();
        }
    }
}