<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>BokyHub - <?= $mode === 'edit' ? 'Modifier une entrée' : 'Créer une entrée' ?></title>
</head>
<body>
    <p><a href="/journaux">&laquo; Retour à la liste</a></p>
    <h1><?= $mode === 'edit' ? 'Modifier une entrée' : 'Créer une entrée' ?></h1>

    <?php if (!empty($errors)): ?>
        <ul style="color: red;">
            <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars((string) $error, ENT_QUOTES, 'UTF-8') ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="post" action="<?= htmlspecialchars((string) $actionUrl, ENT_QUOTES, 'UTF-8') ?>">
        <div>
            <label for="id_utilisateur">Utilisateur (optionnel) :</label>
            <select id="id_utilisateur" name="id_utilisateur">
                <option value="">-- Aucun --</option>
                <?php foreach ($utilisateurs as $u): ?>
                    <option value="<?= (int) $u['id'] ?>" <?= (string) ($formData['id_utilisateur'] ?? '') === (string) $u['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars((string) $u['nom'], ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div style="margin-top: 8px;">
            <label for="action">Action :</label>
            <input type="text" id="action" name="action" value="<?= htmlspecialchars((string) ($formData['action'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" required>
        </div>
        <div style="margin-top: 8px;">
            <label for="cible">Cible :</label>
            <input type="text" id="cible" name="cible" value="<?= htmlspecialchars((string) ($formData['cible'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" required>
        </div>
        <div style="margin-top: 10px;">
            <button type="submit"><?= $mode === 'edit' ? 'Enregistrer' : 'Créer' ?></button>
            <a href="/journaux">Annuler</a>
        </div>
    </form>
</body>
</html>
