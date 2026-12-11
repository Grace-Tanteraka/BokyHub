<?php
declare(strict_types=1);

namespace app\middlewares;

use app\utils\Flash;
use app\models\UtilisateurModel;
use flight\Engine;

/** Exige d'être connecté, quel que soit le rôle. */
class AuthMiddleware
{
    protected Engine $app;
    private bool $allowUnverified;

    public function __construct(Engine $app, bool $allowUnverified = false)
    {
        $this->app = $app;
        $this->allowUnverified = $allowUnverified;
    }

    public function before(array $params): void
    {
        if (empty($_SESSION['user'])) {
            Flash::set('info', "Veuillez vous connecter pour accéder à cette page.");
            $this->app->redirect('/connexion');
            $this->app->stop();
            return;
        }

        if (!$this->allowUnverified
            && !(new UtilisateurModel($this->app->db()))->emailEstVerifie((int) ($_SESSION['user']['id'] ?? 0))) {
            Flash::set('info', 'Vérifiez votre adresse e-mail avant d’accéder à cette fonction.');
            $this->app->redirect('/email/verifier');
            $this->app->stop();
        }
    }
}