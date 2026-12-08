<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>BokyHub - Confirmer la suppression</title>
</head>
<body>
    <p><a href="/langues">&laquo; Retour à la liste</a></p>
    <h1>Confirmer la suppression</h1>
    <p>Voulez-vous vraiment supprimer la langue suivante ?</p>
    <ul>
        <li><strong>Code :</strong> <?= htmlspecialchars((string) $langue['code'], ENT_QUOTES, 'UTF-8') ?></li>
        <li><strong>Libellé :</strong> <?= htmlspecialchars((string) ($langue['libelle'] ?? ''), ENT_QUOTES, 'UTF-8') ?></li>
    </ul>
    <form method="post" action="/langues/<?= (int) $langue['id'] ?>/supprimer">
        <button type="submit">Oui, supprimer</button>
        <a href="/langues/<?= (int) $langue['id'] ?>">Non, annuler</a>
    </form>
</body>
</html>
