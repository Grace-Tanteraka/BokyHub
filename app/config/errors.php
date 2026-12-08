<?php

declare(strict_types=1);

use flight\Engine;

/**
 * @var array  $config From config.php
 * @var Engine $app    FlightPHP app instance
 */

$isDebug = (bool) ($config['app']['debug'] ?? false);

$isApiRequest = static function () use ($app): bool {
    $request = $app->request();
    $accept  = (string) ($request->headers['Accept'] ?? '');
    $path    = (string) $request->url;

    return str_starts_with($path, '/api')
        || str_contains($accept, 'application/json')
        || $request->ajax;
};

// Gestionnaire 404 : route introuvable
$app->map('notFound', static function () use ($app, $isApiRequest): void {
    $app->response()->status(404);

    if ($isApiRequest()) {
        $app->json([
            'success' => false,
            'error'   => 'Ressource ou route introuvable.',
            'code'    => 404,
        ], 404);
        return;
    }

    // Vue HTML 404 personnalisée (avec lien vers le tableau de bord / accueil)
    $app->render('errors/404', [
        'title' => 'Page introuvable (404) — BankPulse',
        'url'   => $app->request()->url,
    ]);
});

// Gestionnaire d'erreurs global (exceptions & erreurs fatales interceptées par Flight)
$app->map('error', static function (Throwable $ex) use ($app, $isApiRequest, $isDebug): void {
    // Toujours journaliser le détail technique côté serveur
    error_log(sprintf(
        "[BankPulse Error] %s in %s:%d\nStack trace:\n%s",
        $ex->getMessage(),
        $ex->getFile(),
        $ex->getLine(),
        $ex->getTraceAsString()
    ));

    $status = ($ex->getCode() >= 400 && $ex->getCode() < 600) ? (int) $ex->getCode() : 500;
    $app->response()->status($status);

    $publicMessage = $isDebug
        ? $ex->getMessage()
        : 'Une erreur interne est survenue. Veuillez réessayer plus tard.';

    if ($isApiRequest()) {
        $payload = [
            'success' => false,
            'error'   => $publicMessage,
            'code'    => $status,
        ];

        if ($isDebug) {
            $payload['debug'] = [
                'exception' => $ex::class,
                'file'      => $ex->getFile(),
                'line'      => $ex->getLine(),
            ];
        }

        $app->json($payload, $status);
        return;
    }

    $app->render('errors/500', [
        'title'   => 'Erreur serveur — BankPulse',
        'message' => $publicMessage,
        'isDebug' => $isDebug,
        'ex'      => $ex,
    ]);
});