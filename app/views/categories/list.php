<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>BokyHub - Catégories</title>
</head>
<body>
    <h1>Liste des catégories</h1>
    <p><a href="/categories/creer">+ Ajouter une catégorie</a></p>

    <?php if (empty($categories)): ?>
        <p>Aucune catégorie trouvée.</p>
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
                <?php foreach ($categories as $categorie): ?>
                    <tr>
                        <td><?= (int) $categorie['id'] ?></td>
                        <td><?= htmlspecialchars((string) $categorie['nom'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td>
                            <a href="/categories/<?= (int) $categorie['id'] ?>">Voir</a> |
                            <a href="/categories/<?= (int) $categorie['id'] ?>/modifier">Modifier</a> |
                            <a href="/categories/<?= (int) $categorie['id'] ?>/supprimer">Supprimer</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</body>
</html>
