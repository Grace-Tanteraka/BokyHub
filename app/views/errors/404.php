<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($title ?? '404 — BankPulse', ENT_QUOTES, 'UTF-8') ?></title>
</head>
<body>
    <h1>404 — Page introuvable</h1>
    <p>La page demandée n'existe pas ou a été déplacée.</p>
    <p><a href="/dashboard">Retour au tableau de bord</a></p>
</body>
</html>