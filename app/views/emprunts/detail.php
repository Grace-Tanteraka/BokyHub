<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>BokyHub - Détail de l'emprunt</title>
</head>
<body>
    <p><a href="/emprunts">&laquo; Retour à la liste</a></p>
    <h1>Emprunt #<?= (int) $emprunt['id'] ?></h1>
    <ul>
        <li><strong>ID :</strong> <?= (int) $emprunt['id'] ?></li>
        <li><strong>Exemplaire :</strong> <?= htmlspecialchars((string) $emprunt['exemplaire_code'], ENT_QUOTES, 'UTF-8') ?></li>
        <li><strong>Utilisateur :</strong> <?= htmlspecialchars((string) $emprunt['utilisateur_nom'], ENT_QUOTES, 'UTF-8') ?></li>
        <li><strong>Date emprunt :</strong> <?= htmlspecialchars((string) $emprunt['date_emprunt'], ENT_QUOTES, 'UTF-8') ?></li>
        <li><strong>Date retour prévue :</strong> <?= htmlspecialchars((string) $emprunt['date_retour_prevue'], ENT_QUOTES, 'UTF-8') ?></li>
        <li><strong>Date retour réelle :</strong> <?= htmlspecialchars((string) ($emprunt['date_retour_reelle'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></li>
    </ul>
    <p>
        <a href="/emprunts/<?= (int) $emprunt['id'] ?>/modifier">Modifier</a> |
        <a href="/emprunts/<?= (int) $emprunt['id'] ?>/supprimer">Supprimer</a>
    </p>
</body>
</html>
