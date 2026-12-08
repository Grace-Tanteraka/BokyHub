<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>BokyHub - Confirmer la suppression</title>
</head>
<body>
    <p><a href="/emprunts">&laquo; Retour à la liste</a></p>
    <h1>Confirmer la suppression</h1>
    <p>Voulez-vous vraiment supprimer l'emprunt suivant ?</p>
    <ul>
        <li><strong>Exemplaire :</strong> <?= htmlspecialchars((string) $emprunt['exemplaire_code'], ENT_QUOTES, 'UTF-8') ?></li>
        <li><strong>Utilisateur :</strong> <?= htmlspecialchars((string) $emprunt['utilisateur_nom'], ENT_QUOTES, 'UTF-8') ?></li>
    </ul>
    <form method="post" action="/emprunts/<?= (int) $emprunt['id'] ?>/supprimer">
        <button type="submit">Oui, supprimer</button>
        <a href="/emprunts/<?= (int) $emprunt['id'] ?>">Non, annuler</a>
    </form>
</body>
</html>
