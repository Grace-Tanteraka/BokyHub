<?php

namespace app\controllers;

use app\utils\Flash;
use flight\Engine;

class HomeController
{
    protected Engine $app;

    public function __construct($app)
    {
        $this->app = $app;
    }

    /** GET / */
    public function accueil(): void
    {
        $this->app->render('welcome', [
            'titre' => 'Accueil',
            'flash' => Flash::consume(),
            'nonce' => $this->app->get('csp_nonce'),
        ]);
    }
}