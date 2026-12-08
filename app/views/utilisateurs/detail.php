<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>BokyHub - Détail de l'utilisateur</title>
</head>
<body>
    <p><a href="/utilisateurs">&laquo; Retour à la liste</a></p>
    <h1>Utilisateur #<?= (int) $utilisateur['id'] ?></h1>
    <ul>
        <li><strong>ID :</strong> <?= (int) $utilisateur['id'] ?></li>
        <li><strong>Nom :</strong> <?= htmlspecialchars((string) $utilisateur['nom'], ENT_QUOTES, 'UTF-8') ?></li>
        <li><strong>Email :</strong> <?= htmlspecialchars((string) $utilisateur['email'], ENT_QUOTES, 'UTF-8') ?></li>
        <li><strong>Rôle :</strong> <?= htmlspecialchars((string) $utilisateur['role_nom'], ENT_QUOTES, 'UTF-8') ?></li>
        <li><strong>Langue :</strong> <?= htmlspecialchars((string) $utilisateur['langue_code'], ENT_QUOTES, 'UTF-8') ?></li>
        <li><strong>Notifications :</strong> <?= (int) $utilisateur['notifications'] === 1 ? 'Oui' : 'Non' ?></li>
        <li><strong>Actif :</strong> <?= (int) $utilisateur['actif'] === 1 ? 'Oui' : 'Non' ?></li>
        <li><strong>Date de création :</strong> <?= htmlspecialchars((string) $utilisateur['date_creation'], ENT_QUOTES, 'UTF-8') ?></li>
    </ul>
    <p>
        <a href="/utilisateurs/<?= (int) $utilisateur['id'] ?>/modifier">Modifier</a> |
        <a href="/utilisateurs/<?= (int) $utilisateur['id'] ?>/supprimer">Supprimer</a>
    </p>
</body>
</html>
