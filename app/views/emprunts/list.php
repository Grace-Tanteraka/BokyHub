<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>BokyHub - Emprunts</title>
</head>
<body>
    <h1>Liste des emprunts</h1>
    <p><a href="/emprunts/creer">+ Ajouter un emprunt</a></p>

    <?php if (empty($emprunts)): ?>
        <p>Aucun emprunt trouvé.</p>
    <?php else: ?>
        <table border="1" cellpadding="6" cellspacing="0">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Exemplaire</th>
                    <th>Utilisateur</th>
                    <th>Date emprunt</th>
                    <th>Retour prévu</th>
                    <th>Retour réel</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($emprunts as $em): ?>
                    <tr>
                        <td><?= (int) $em['id'] ?></td>
                        <td><?= htmlspecialchars((string) $em['exemplaire_code'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string) $em['utilisateur_nom'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string) $em['date_emprunt'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string) $em['date_retour_prevue'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string) ($em['date_retour_reelle'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></td>
                        <td>
                            <a href="/emprunts/<?= (int) $em['id'] ?>">Voir</a> |
                            <a href="/emprunts/<?= (int) $em['id'] ?>/modifier">Modifier</a> |
                            <a href="/emprunts/<?= (int) $em['id'] ?>/supprimer">Supprimer</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</body>
</html>
