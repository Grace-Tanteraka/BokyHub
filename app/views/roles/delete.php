<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>BokyHub - Confirmer la suppression</title>
</head>
<body>
    <p><a href="/roles">&laquo; Retour à la liste</a></p>
    <h1>Confirmer la suppression</h1>
    <p>Voulez-vous vraiment supprimer le rôle suivant ?</p>
    <ul>
        <li><strong>Nom :</strong> <?= htmlspecialchars((string) $role['nom'], ENT_QUOTES, 'UTF-8') ?></li>
    </ul>
    <form method="post" action="/roles/<?= (int) $role['id'] ?>/supprimer">
        <button type="submit">Oui, supprimer</button>
        <a href="/roles/<?= (int) $role['id'] ?>">Non, annuler</a>
    </form>
</body>
</html>
