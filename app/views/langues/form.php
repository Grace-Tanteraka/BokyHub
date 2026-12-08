<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>BokyHub - <?= $mode === 'edit' ? 'Modifier une langue' : 'Créer une langue' ?></title>
</head>
<body>
    <p><a href="/langues">&laquo; Retour à la liste</a></p>
    <h1><?= $mode === 'edit' ? 'Modifier une langue' : 'Créer une langue' ?></h1>

    <?php if (!empty($errors)): ?>
        <ul style="color: red;">
            <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars((string) $error, ENT_QUOTES, 'UTF-8') ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="post" action="<?= htmlspecialchars((string) $actionUrl, ENT_QUOTES, 'UTF-8') ?>">
        <div>
            <label for="code">Code :</label>
            <input type="text" id="code" name="code" value="<?= htmlspecialchars((string) ($formData['code'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" required>
        </div>
        <div style="margin-top: 8px;">
            <label for="libelle">Libellé :</label>
            <input type="text" id="libelle" name="libelle" value="<?= htmlspecialchars((string) ($formData['libelle'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
        </div>
        <div style="margin-top: 10px;">
            <button type="submit"><?= $mode === 'edit' ? 'Enregistrer' : 'Créer' ?></button>
            <a href="/langues">Annuler</a>
        </div>
    </form>
</body>
</html>
