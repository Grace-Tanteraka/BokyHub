<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>BokyHub - Détail de l'état</title>
</head>
<body>
    <p><a href="/etats-exemplaires">&laquo; Retour à la liste</a></p>
    <h1>État #<?= (int) $etat['id'] ?></h1>
    <ul>
        <li><strong>ID :</strong> <?= (int) $etat['id'] ?></li>
        <li><strong>Nom :</strong> <?= htmlspecialchars((string) $etat['nom'], ENT_QUOTES, 'UTF-8') ?></li>
    </ul>
    <p>
        <a href="/etats-exemplaires/<?= (int) $etat['id'] ?>/modifier">Modifier</a> |
        <a href="/etats-exemplaires/<?= (int) $etat['id'] ?>/supprimer">Supprimer</a>
    </p>
</body>
</html>
