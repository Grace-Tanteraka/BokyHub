<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>BokyHub - Exemplaires</title>
</head>
<body>
    <h1>Liste des exemplaires</h1>
    <p><a href="/exemplaires/creer">+ Ajouter un exemplaire</a></p>

    <?php if (empty($exemplaires)): ?>
        <p>Aucun exemplaire trouvé.</p>
    <?php else: ?>
        <table border="1" cellpadding="6" cellspacing="0">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Code</th>
                    <th>Livre</th>
                    <th>État</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($exemplaires as $ex): ?>
                    <tr>
                        <td><?= (int) $ex['id'] ?></td>
                        <td><?= htmlspecialchars((string) $ex['code'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string) $ex['livre_titre'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string) $ex['etat_nom'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td>
                            <a href="/exemplaires/<?= (int) $ex['id'] ?>">Voir</a> |
                            <a href="/exemplaires/<?= (int) $ex['id'] ?>/modifier">Modifier</a> |
                            <a href="/exemplaires/<?= (int) $ex['id'] ?>/supprimer">Supprimer</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</body>
</html>
