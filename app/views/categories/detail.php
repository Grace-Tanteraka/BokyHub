<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>BokyHub - Détail de la catégorie</title>
</head>
<body>
    <p><a href="/categories">&laquo; Retour à la liste</a></p>
    <h1>Catégorie #<?= (int) $categorie['id'] ?></h1>
    <ul>
        <li><strong>ID :</strong> <?= (int) $categorie['id'] ?></li>
        <li><strong>Nom :</strong> <?= htmlspecialchars((string) $categorie['nom'], ENT_QUOTES, 'UTF-8') ?></li>
    </ul>
    <p>
        <a href="/categories/<?= (int) $categorie['id'] ?>/modifier">Modifier</a> |
        <a href="/categories/<?= (int) $categorie['id'] ?>/supprimer">Supprimer</a>
    </p>
</body>
</html>
