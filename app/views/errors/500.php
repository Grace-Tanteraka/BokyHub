<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($title ?? 'Erreur — BankPulse', ENT_QUOTES, 'UTF-8') ?></title>
</head>
<body>
    <h1>Oups, une erreur est survenue</h1>
    <p><?= htmlspecialchars($message ?? 'Erreur interne.', ENT_QUOTES, 'UTF-8') ?></p>
    <?php if (!empty($isDebug) && isset($ex)): ?>
        <pre><?= htmlspecialchars((string) $ex, ENT_QUOTES, 'UTF-8') ?></pre>
    <?php endif; ?>
    <p><a href="/dashboard">Retour au tableau de bord</a></p>
</body>
</html>