<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>BokyHub - <?= htmlspecialchars((string) $livre['titre'], ENT_QUOTES, 'UTF-8') ?></title>
</head>
<body>

    <p>
        <a href="/livres">&laquo; Retour à la liste</a>
    </p>

    <h1><?= htmlspecialchars((string) $livre['titre'], ENT_QUOTES, 'UTF-8') ?></h1>

    <ul>
        <li><strong>ID :</strong> <?= (int) $livre['id'] ?></li>
        <li><strong>Auteur :</strong> <?= htmlspecialchars((string) $livre['auteur'], ENT_QUOTES, 'UTF-8') ?></li>
        <li><strong>Année :</strong> <?= $livre['annee'] !== null ? (int) $livre['annee'] : 'Non renseignée' ?></li>
        <li><strong>Catégorie :</strong> <?= htmlspecialchars((string) $livre['categorie_nom'], ENT_QUOTES, 'UTF-8') ?></li>
    </ul>

    <p>
        <a href="/admin/livre/<?= (int) $livre['id'] ?>/modifier">Modifier</a> |
        <form method="post" action="/admin/livre/<?= (int) $livre['id'] ?>/supprimer" style="display:inline" onsubmit="return confirm('Mettre ce livre dans la corbeille ?')">
            <button type="submit">Supprimer</button>
        </form>
    </p>

</body>
</html>