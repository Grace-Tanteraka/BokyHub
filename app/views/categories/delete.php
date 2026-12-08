<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>BokyHub - Confirmer la suppression</title>
</head>
<body>
    <p><a href="/categories">&laquo; Retour à la liste</a></p>
    <h1>Confirmer la suppression</h1>
    <p>Voulez-vous vraiment supprimer la catégorie suivante ?</p>
    <ul>
        <li><strong>Nom :</strong> <?= htmlspecialchars((string) $categorie['nom'], ENT_QUOTES, 'UTF-8') ?></li>
    </ul>
    <form method="post" action="/categories/<?= (int) $categorie['id'] ?>/supprimer">
        <button type="submit">Oui, supprimer</button>
        <a href="/categories/<?= (int) $categorie['id'] ?>">Non, annuler</a>
    </form>
</body>
</html>
