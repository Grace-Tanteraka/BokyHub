<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>BokyHub - Confirmer la suppression</title>
</head>
<body>
    <p><a href="/etats-exemplaires">&laquo; Retour à la liste</a></p>
    <h1>Confirmer la suppression</h1>
    <p>Voulez-vous vraiment supprimer l'état suivant ?</p>
    <ul>
        <li><strong>Nom :</strong> <?= htmlspecialchars((string) $etat['nom'], ENT_QUOTES, 'UTF-8') ?></li>
    </ul>
    <form method="post" action="/etats-exemplaires/<?= (int) $etat['id'] ?>/supprimer">
        <button type="submit">Oui, supprimer</button>
        <a href="/etats-exemplaires/<?= (int) $etat['id'] ?>">Non, annuler</a>
    </form>
</body>
</html>
