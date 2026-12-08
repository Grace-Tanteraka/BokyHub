<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>BokyHub - États d'exemplaire</title>
</head>
<body>
    <h1>Liste des états d'exemplaire</h1>
    <p><a href="/etats-exemplaires/creer">+ Ajouter un état</a></p>

    <?php if (empty($etats)): ?>
        <p>Aucun état trouvé.</p>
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
                <?php foreach ($etats as $etat): ?>
                    <tr>
                        <td><?= (int) $etat['id'] ?></td>
                        <td><?= htmlspecialchars((string) $etat['nom'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td>
                            <a href="/etats-exemplaires/<?= (int) $etat['id'] ?>">Voir</a> |
                            <a href="/etats-exemplaires/<?= (int) $etat['id'] ?>/modifier">Modifier</a> |
                            <a href="/etats-exemplaires/<?= (int) $etat['id'] ?>/supprimer">Supprimer</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</body>
</html>
