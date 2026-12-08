<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>BokyHub - Détail du rôle</title>
</head>
<body>
    <p><a href="/roles">&laquo; Retour à la liste</a></p>
    <h1>Rôle #<?= (int) $role['id'] ?></h1>
    <ul>
        <li><strong>ID :</strong> <?= (int) $role['id'] ?></li>
        <li><strong>Nom :</strong> <?= htmlspecialchars((string) $role['nom'], ENT_QUOTES, 'UTF-8') ?></li>
    </ul>
    <p>
        <a href="/roles/<?= (int) $role['id'] ?>/modifier">Modifier</a> |
        <a href="/roles/<?= (int) $role['id'] ?>/supprimer">Supprimer</a>
    </p>
</body>
</html>
