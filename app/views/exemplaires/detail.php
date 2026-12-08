<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>BokyHub - Détail de l'exemplaire</title>
</head>
<body>
    <p><a href="/exemplaires">&laquo; Retour à la liste</a></p>
    <h1>Exemplaire #<?= (int) $exemplaire['id'] ?></h1>
    <ul>
        <li><strong>ID :</strong> <?= (int) $exemplaire['id'] ?></li>
        <li><strong>Code :</strong> <?= htmlspecialchars((string) $exemplaire['code'], ENT_QUOTES, 'UTF-8') ?></li>
        <li><strong>Livre :</strong> <?= htmlspecialchars((string) $exemplaire['livre_titre'], ENT_QUOTES, 'UTF-8') ?></li>
        <li><strong>État :</strong> <?= htmlspecialchars((string) $exemplaire['etat_nom'], ENT_QUOTES, 'UTF-8') ?></li>
    </ul>
    <p>
        <a href="/exemplaires/<?= (int) $exemplaire['id'] ?>/modifier">Modifier</a> |
        <a href="/exemplaires/<?= (int) $exemplaire['id'] ?>/supprimer">Supprimer</a>
    </p>
</body>
</html>
