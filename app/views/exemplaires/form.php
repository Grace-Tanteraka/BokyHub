<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>BokyHub - <?= $mode === 'edit' ? 'Modifier un exemplaire' : 'Créer un exemplaire' ?></title>
</head>
<body>
    <p><a href="/exemplaires">&laquo; Retour à la liste</a></p>
    <h1><?= $mode === 'edit' ? 'Modifier un exemplaire' : 'Créer un exemplaire' ?></h1>

    <?php if (!empty($errors)): ?>
        <ul style="color: red;">
            <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars((string) $error, ENT_QUOTES, 'UTF-8') ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="post" action="<?= htmlspecialchars((string) $actionUrl, ENT_QUOTES, 'UTF-8') ?>">
        <div>
            <label for="id_livre">Livre :</label>
            <select id="id_livre" name="id_livre" required>
                <option value="">-- Sélectionner --</option>
                <?php foreach ($livres as $livre): ?>
                    <option value="<?= (int) $livre['id'] ?>" <?= (string) ($formData['id_livre'] ?? '') === (string) $livre['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars((string) $livre['titre'], ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div style="margin-top: 8px;">
            <label for="code">Code :</label>
            <input type="text" id="code" name="code" value="<?= htmlspecialchars((string) ($formData['code'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" required>
        </div>
        <div style="margin-top: 8px;">
            <label for="id_etat">État :</label>
            <select id="id_etat" name="id_etat" required>
                <option value="">-- Sélectionner --</option>
                <?php foreach ($etats as $etat): ?>
                    <option value="<?= (int) $etat['id'] ?>" <?= (string) ($formData['id_etat'] ?? '') === (string) $etat['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars((string) $etat['nom'], ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div style="margin-top: 10px;">
            <button type="submit"><?= $mode === 'edit' ? 'Enregistrer' : 'Créer' ?></button>
            <a href="/exemplaires">Annuler</a>
        </div>
    </form>
</body>
</html>
