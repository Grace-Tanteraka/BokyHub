<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>BokyHub - Rôles</title>
</head>
<body>
    <h1>Liste des rôles</h1>
    <p><a href="/roles/creer">+ Ajouter un rôle</a></p>

    <?php if (empty($roles)): ?>
        <p>Aucun rôle trouvé.</p>
    <?php else: ?>
        <table border="1" cellpadding="6" cellspacing="0">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($roles as $role): ?>
                    <tr>
                        <td><?= (int) $role['id'] ?></td>
                        <td><?= htmlspecialchars((string) $role['nom'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td>
                            <a href="/roles/<?= (int) $role['id'] ?>">Voir</a> |
                            <a href="/roles/<?= (int) $role['id'] ?>/modifier">Modifier</a> |
                            <a href="/roles/<?= (int) $role['id'] ?>/supprimer">Supprimer</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</body>
</html>
