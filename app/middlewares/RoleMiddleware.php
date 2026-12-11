<?php
declare(strict_types=1);

namespace app\middlewares;

use app\models\JournalModel;
use app\models\UtilisateurModel;
use app\utils\Flash;
use flight\Engine;
use Tracy\Debugger;

/**
 * Exige d'être connecté ET d'avoir l'un des rôles autorisés.
 * Le rôle est lu uniquement dans la session (alimentée depuis la base à la connexion).
 *
 * Usage : new RoleMiddleware($app, RoleModel::PERSONNEL)
 */
class RoleMiddleware
{
    protected Engine $app;
    private array $rolesAutorises;

    public function __construct(Engine $app, array $rolesAutorises)
    {
        $this->app = $app;
        $this->rolesAutorises = $rolesAutorises;
    }

    public function before(array $params): void
    {
        $user = $_SESSION['user'] ?? null;

        // Pas connecté : retour à la connexion
        if (!$user) {
            Flash::set('info', "Veuillez vous connecter pour accéder à cette page.");
            $this->app->redirect('/connexion');
            $this->app->stop();
            return;
        }

        if (!(new UtilisateurModel($this->app->db()))->emailEstVerifie((int) ($user['id'] ?? 0))) {
            Flash::set('info', 'Vérifiez votre adresse e-mail avant d’accéder à cette fonction.');
            $this->app->redirect('/email/verifier');
            $this->app->stop();
            return;
        }

        // Connecté mais mauvais rôle : 403, et trace dans le journal
        if (!in_array($user['role'], $this->rolesAutorises, true)) {
            try {
                $url = (string) $this->app->request()->url;
                $chemin = parse_url($url, PHP_URL_PATH);
                (new JournalModel($this->app->db()))->enregistrer(
                    (int) $user['id'],
                    'acces_refuse',
                    $this->app->request()->method . ' ' . (is_string($chemin) ? $chemin : '/')
                );
            } catch (\Throwable $e) {
                Debugger::log($e, Debugger::ERROR);
            }

            // On capture la page dans une variable puis on l'envoie avec le code 403 :
            // halt() écrit la réponse et arrête tout, sans dépendre de la mise en tampon de Flight
            ob_start();
            $this->app->render('403', [
                'titre' => 'Accès refusé',
                'flash' => Flash::consume(),
                'nonce' => $this->app->get('csp_nonce'),
            ]);
            $html = ob_get_clean();

            $this->app->halt(403, $html);
        }
    }
}