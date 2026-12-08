<?php

namespace app\controllers;

use app\utils\Flash;
use app\utils\RoleView;
use flight\Engine;

/**
 * PAGES PROVISOIRES : elles servent à tester la protection des routes.
 * Remplacez chaque méthode par le vrai contrôleur au fur et à mesure
 * (garder la protection dans routes.php).
 */
class PageController
{
    protected Engine $app;

    public function __construct($app)
    {
        $this->app = $app;
    }

    public function tableauDeBord(): void { $this->page('Tableau de bord'); }
    public function utilisateurs(): void  { $this->page('Gestion des utilisateurs'); }
    public function emprunts(): void      { $this->page('Emprunts'); }
    public function profil(): void        { $this->page('Mon profil'); }
    public function corbeille(): void     { $this->page('Corbeille'); }

    private function page(string $titre): void
    {
        $this->app->render(RoleView::path('en_construction'), [
            'titre' => $titre,
            'flash' => Flash::consume(),
            'nonce' => $this->app->get('csp_nonce'),
        ]);
    }
}