<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>BokyHub - Liste des livres</title>
</head>
<body>

    <h1>Liste des livres</h1>

    <p>
        <a href="/admin/livre/nouveau">+ Ajouter un livre</a> |
        <a href="/admin">Gestion de toutes les tables</a>
    </p>

    <?php if (empty($livres)): ?>
        <p>Aucun livre enregistré pour le moment.</p>
    <?php else: ?>
        <table border="1" cellpadding="6" cellspacing="0">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Titre</th>
                    <th>Auteur</th>
                    <th>Année</th>
                    <th>Catégorie</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($livres as $livre): ?>
                    <tr>
                        <td><?= (int) $livre['id'] ?></td>
                        <td><?= htmlspecialchars((string) $livre['titre'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string) $livre['auteur'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= $livre['annee'] !== null ? (int) $livre['annee'] : '—' ?></td>
                        <td><?= htmlspecialchars((string) $livre['categorie_nom'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td>
                            <a href="/livres/<?= (int) $livre['id'] ?>">Détail</a> |
                            <a href="/admin/livre/<?= (int) $livre['id'] ?>/modifier">Modifier</a> |
                            <form method="post" action="/admin/livre/<?= (int) $livre['id'] ?>/supprimer" style="display:inline" onsubmit="return confirm('Mettre ce livre dans la corbeille ?')">
                                <button type="submit">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <?php if ($totalPages > 1): ?>
            <nav aria-label="Pagination">
                <p>
                    Page <?= (int) $currentPage ?> sur <?= (int) $totalPages ?>
                </p>

                <?php if ($currentPage > 1): ?>
                    <a href="/livres?page=<?= $currentPage - 1 ?>">&laquo; Précédent</a>
                <?php endif; ?>

                <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                    <?php if ($p === (int) $currentPage): ?>
                        <strong>[<?= $p ?>]</strong>
                    <?php else: ?>
                        <a href="/livres?page=<?= $p ?>"><?= $p ?></a>
                    <?php endif; ?>
                <?php endfor; ?>

                <?php if ($currentPage < $totalPages): ?>
                    <a href="/livres?page=<?= $currentPage + 1 ?>">Suivant &raquo;</a>
                <?php endif; ?>
            </nav>
        <?php endif; ?>
    <?php endif; ?>

</body>
</html>