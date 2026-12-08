<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>BokyHub - Confirmer la suppression</title>
</head>
<body>
    <p><a href="/journaux">&laquo; Retour à la liste</a></p>
    <h1>Confirmer la suppression</h1>
    <p>Voulez-vous vraiment supprimer l'entrée de journal suivante ?</p>
    <ul>
        <li><strong>Action :</strong> <?= htmlspecialchars((string) $journal['action'], ENT_QUOTES, 'UTF-8') ?></li>
        <li><strong>Cible :</strong> <?= htmlspecialchars((string) $journal['cible'], ENT_QUOTES, 'UTF-8') ?></li>
    </ul>
    <form method="post" action="/journaux/<?= (int) $journal['id'] ?>/supprimer">
        <button type="submit">Oui, supprimer</button>
        <a href="/journaux/<?= (int) $journal['id'] ?>">Non, annuler</a>
    </form>
</body>
</html>
