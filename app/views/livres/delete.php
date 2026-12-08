<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>BokyHub - Confirmer la suppression</title>
</head>
<body>

    <p><a href="/livres">&laquo; Retour à la liste</a></p>

    <h1>Confirmer la suppression</h1>

    <p>
        Voulez-vous vraiment supprimer le livre suivant (mise en corbeille) ?
    </p>

    <ul>
        <li><strong>Titre :</strong> <?= htmlspecialchars((string) $livre['titre'], ENT_QUOTES, 'UTF-8') ?></li>
        <li><strong>Auteur :</strong> <?= htmlspecialchars((string) $livre['auteur'], ENT_QUOTES, 'UTF-8') ?></li>
        <li><strong>Catégorie :</strong> <?= htmlspecialchars((string) $livre['categorie_nom'], ENT_QUOTES, 'UTF-8') ?></li>
    </ul>

    <form method="post" action="/livres/<?= (int) $livre['id'] ?>/supprimer">
        <button type="submit">Oui, supprimer</button>
        <a href="/livres/<?= (int) $livre['id'] ?>">Non, annuler</a>
    </form>

</body>
</html>