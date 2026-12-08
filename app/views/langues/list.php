<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>BokyHub - Langues</title>
</head>
<body>
    <h1>Liste des langues</h1>
    <p><a href="/langues/creer">+ Ajouter une langue</a></p>

    <?php if (empty($langues)): ?>
        <p>Aucune langue trouvée.</p>
    <?php else: ?>
        <table border="1" cellpadding="6" cellspacing="0">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Code</th>
                    <th>Libellé</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($langues as $langue): ?>
                    <tr>
                        <td><?= (int) $langue['id'] ?></td>
                        <td><?= htmlspecialchars((string) $langue['code'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string) ($langue['libelle'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                        <td>
                            <a href="/langues/<?= (int) $langue['id'] ?>">Voir</a> |
                            <a href="/langues/<?= (int) $langue['id'] ?>/modifier">Modifier</a> |
                            <a href="/langues/<?= (int) $langue['id'] ?>/supprimer">Supprimer</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</body>
</html>
