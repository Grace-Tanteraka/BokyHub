<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($titre, ENT_QUOTES) ?> · BokyHub</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
<header class="entete">
    <a href="/" class="logo">BokyHub</a>
    <?php if (!empty($_SESSION['user'])): ?>
        <div class="entete-utilisateur">
            <span><?= htmlspecialchars($_SESSION['user']['nom'], ENT_QUOTES) ?>
                <small>(<?= htmlspecialchars($_SESSION['user']['role'], ENT_QUOTES) ?>)</small></span>
            <form method="post" action="/deconnexion">
                <input type="hidden" name="csrf" value="<?= htmlspecialchars(\app\utils\Csrf::token(), ENT_QUOTES) ?>">
                <button type="submit" class="bouton bouton-secondaire">Se déconnecter</button>
            </form>
        </div>
    <?php else: ?>
        <nav class="entete-utilisateur">
            <a href="/connexion" class="lien-entete">Connexion</a>
            <a href="/inscription" class="lien-entete">Inscription</a>
        </nav>
    <?php endif; ?>
</header>

<main class="conteneur">
    <?php foreach ($flash as $f):
    $icone   = ['succes' => '✔', 'erreur' => '✖', 'info' => 'ℹ'][$f['type']] ?? 'ℹ';
    $libelle = ['succes' => 'Succès', 'erreur' => 'Erreur', 'info' => 'Information'][$f['type']] ?? 'Information';
    ?>
    <div class="flash flash-<?= htmlspecialchars($f['type'], ENT_QUOTES) ?>" role="alert">
        <span class="flash-icone" aria-hidden="true"><?= $icone ?></span>
        <span><strong><?= $libelle ?> :</strong> <?= htmlspecialchars($f['message'], ENT_QUOTES) ?></span>
        <button type="button" class="flash-fermer" aria-label="Fermer le message">×</button>
    </div>
<?php endforeach; ?>