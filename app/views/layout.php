<?php use app\utils\Html; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= Html::e($titre) ?> · BokyHub</title>
    <link rel="stylesheet" href="/assets/css/bokyhub.css?v=network-retry-1">
</head>
<body>
<header class="entete"><a href="/" class="logo">BokyHub</a></header>

<main class="conteneur">
    <?php foreach ($flash as $f):
        $icone = ['succes' => '✔', 'erreur' => '✖', 'info' => 'ℹ'][$f['type']] ?? 'ℹ';
        $libelle = ['succes' => 'Succès', 'erreur' => 'Erreur', 'info' => 'Information'][$f['type']] ?? 'Information';
        ?>
        <div class="flash flash-<?= Html::e($f['type']) ?>" role="alert">
            <span class="flash-icone" aria-hidden="true"><?= $icone ?></span>
            <span><strong><?= $libelle ?> :</strong> <?= Html::e($f['message']) ?></span>
            <button type="button" class="flash-fermer" aria-label="Fermer le message">×</button>
        </div>
    <?php endforeach; ?>

    <?= $contenu ?>
</main>

<script src="/js/app.js" nonce="<?= Html::e($nonce) ?>"></script>
</body>
</html>