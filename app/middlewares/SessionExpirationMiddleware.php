<?php
declare(strict_types=1);

namespace app\middlewares;

use app\utils\Flash;
use flight\Engine;

/**
 * Expire la session après une période d'inactivité.
 * S'exécute avant chaque route : tant que l'utilisateur est actif, le délai repart de zéro.
 */
class SessionExpirationMiddleware
{
    private const DUREE_INACTIVITE = 1800; // 30 minutes, en secondes

    protected Engine $app;

    public function __construct(Engine $app)
    {
        $this->app = $app;
    }

    public function before(array $params): void
    {
        if (empty($_SESSION['user'])) {
            return;
        }

        $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
        if ($path === '/email/verifier' || $path === '/email/renvoyer') {
            return;
        }

        $derniere = $_SESSION['derniere_activite'] ?? 0;

        if (time() - $derniere > self::DUREE_INACTIVITE) {
            $_SESSION = [];
            session_regenerate_id(true);
            Flash::set('info', "Votre session a expiré. Merci de vous reconnecter.");
            $this->app->redirect('/connexion');
            $this->app->stop();
            return;
        }

        $_SESSION['derniere_activite'] = time();
    }
}