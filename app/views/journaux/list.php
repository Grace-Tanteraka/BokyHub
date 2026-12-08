<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>BokyHub - Journaux</title>
</head>
<body>
    <h1>Liste des journaux</h1>
    <p><a href="/journaux/creer">+ Ajouter une entrée</a></p>

    <?php if (empty($journaux)): ?>
        <p>Aucune entrée trouvée.</p>
    <?php else: ?>
        <table border="1" cellpadding="6" cellspacing="0">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Utilisateur</th>
                    <th>Action</th>
                    <th>Cible</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($journaux as $j): ?>
                    <tr>
                        <td><?= (int) $j['id'] ?></td>
                        <td><?= htmlspecialchars((string) ($j['utilisateur_nom'] ?? 'Système'), ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string) $j['action'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string) $j['cible'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string) $j['date_action'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td>
                            <a href="/journaux/<?= (int) $j['id'] ?>">Voir</a> |
                            <a href="/journaux/<?= (int) $j['id'] ?>/modifier">Modifier</a> |
                            <a href="/journaux/<?= (int) $j['id'] ?>/supprimer">Supprimer</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</body>
</html>
