<?php
declare(strict_types=1);

namespace app\middlewares;

use app\utils\Csrf;
use flight\Engine;

class SubmissionTokenMiddleware
{
    protected Engine $app;

    public function __construct(Engine $app)
    {
        $this->app = $app;
    }

    public function before(array $params): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST'
            || strpos($_SERVER['REQUEST_URI'] ?? '', '/api/') === 0) {
            return;
        }

        $token = $this->app->request()->data->submission_token ?? null;
        if (Csrf::consumeSubmissionToken($token)) {
            return;
        }

        $this->app->halt(409, 'Ce formulaire a déjà été envoyé ou a expiré. Rechargez la page avant de réessayer.');
    }
}
