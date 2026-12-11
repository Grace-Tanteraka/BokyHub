<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="/assets/css/bokyhub.css?v=network-retry-1">
    <title><?= htmlspecialchars($title ?? 'Erreur — BankPulse', ENT_QUOTES, 'UTF-8') ?></title>
</head>
<body>
    <main class="conteneur page-message">
        <h1>Oups, une erreur est survenue</h1>
        <p><?= htmlspecialchars($message ?? 'Erreur interne.', ENT_QUOTES, 'UTF-8') ?></p>
        <?php if (!empty($isDebug) && isset($ex)): ?>
            <pre><?= htmlspecialchars((string) $ex, ENT_QUOTES, 'UTF-8') ?></pre>
        <?php endif; ?>
        <p><a href="/">Retour à l'accueil</a></p>
    </main>
</body>
</html>