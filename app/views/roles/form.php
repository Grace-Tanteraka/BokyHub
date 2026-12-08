<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>BokyHub - <?= $mode === 'edit' ? 'Modifier un rôle' : 'Créer un rôle' ?></title>
</head>
<body>
    <p><a href="/roles">&laquo; Retour à la liste</a></p>
    <h1><?= $mode === 'edit' ? 'Modifier un rôle' : 'Créer un rôle' ?></h1>

    <?php if (!empty($errors)): ?>
        <ul style="color: red;">
            <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars((string) $error, ENT_QUOTES, 'UTF-8') ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="post" action="<?= htmlspecialchars((string) $actionUrl, ENT_QUOTES, 'UTF-8') ?>">
        <div>
            <label for="nom">Nom :</label>
            <input type="text" id="nom" name="nom" value="<?= htmlspecialchars((string) ($formData['nom'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" required>
        </div>
        <div style="margin-top: 10px;">
            <button type="submit"><?= $mode === 'edit' ? 'Enregistrer' : 'Créer' ?></button>
            <a href="/roles">Annuler</a>
        </div>
    </form>
</body>
</html>
