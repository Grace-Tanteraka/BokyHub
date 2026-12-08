<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>BokyHub - Utilisateurs</title>
</head>
<body>
    <h1>Liste des utilisateurs</h1>
    <p><a href="/utilisateurs/creer">+ Ajouter un utilisateur</a></p>

    <?php if (empty($utilisateurs)): ?>
        <p>Aucun utilisateur trouvé.</p>
    <?php else: ?>
        <table border="1" cellpadding="6" cellspacing="0">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Email</th>
                    <th>Rôle</th>
                    <th>Langue</th>
                    <th>Actif</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($utilisateurs as $u): ?>
                    <tr>
                        <td><?= (int) $u['id'] ?></td>
                        <td><?= htmlspecialchars((string) $u['nom'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string) $u['email'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string) $u['role_nom'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string) $u['langue_code'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= (int) $u['actif'] === 1 ? 'Oui' : 'Non' ?></td>
                        <td>
                            <a href="/utilisateurs/<?= (int) $u['id'] ?>">Voir</a> |
                            <a href="/utilisateurs/<?= (int) $u['id'] ?>/modifier">Modifier</a> |
                            <a href="/utilisateurs/<?= (int) $u['id'] ?>/supprimer">Supprimer</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</body>
</html>
