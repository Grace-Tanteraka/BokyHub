<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>BokyHub - <?= $mode === 'edit' ? 'Modifier un utilisateur' : 'Créer un utilisateur' ?></title>
</head>
<body>
    <p><a href="/utilisateurs">&laquo; Retour à la liste</a></p>
    <h1><?= $mode === 'edit' ? 'Modifier un utilisateur' : 'Créer un utilisateur' ?></h1>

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
        <div style="margin-top: 8px;">
            <label for="email">Email :</label>
            <input type="email" id="email" name="email" value="<?= htmlspecialchars((string) ($formData['email'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" required>
        </div>
        <div style="margin-top: 8px;">
            <label for="mot_de_passe">Mot de passe<?= $mode === 'edit' ? ' (laisser vide pour ne pas changer)' : '' ?> :</label>
            <input type="password" id="mot_de_passe" name="mot_de_passe" <?= $mode === 'create' ? 'required' : '' ?>>
        </div>
        <div style="margin-top: 8px;">
            <label for="id_role">Rôle :</label>
            <select id="id_role" name="id_role" required>
                <option value="">-- Sélectionner --</option>
                <?php foreach ($roles as $role): ?>
                    <option value="<?= (int) $role['id'] ?>" <?= (string) ($formData['id_role'] ?? '') === (string) $role['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars((string) $role['nom'], ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div style="margin-top: 8px;">
            <label for="id_langue">Langue :</label>
            <select id="id_langue" name="id_langue" required>
                <option value="">-- Sélectionner --</option>
                <?php foreach ($langues as $langue): ?>
                    <option value="<?= (int) $langue['id'] ?>" <?= (string) ($formData['id_langue'] ?? '') === (string) $langue['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars((string) $langue['code'], ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div style="margin-top: 8px;">
            <label><input type="checkbox" name="notifications" value="1" <?= ($formData['notifications'] ?? '1') === '1' ? 'checked' : '' ?>> Notifications</label>
        </div>
        <div style="margin-top: 8px;">
            <label><input type="checkbox" name="actif" value="1" <?= ($formData['actif'] ?? '1') === '1' ? 'checked' : '' ?>> Actif</label>
        </div>
        <div style="margin-top: 10px;">
            <button type="submit"><?= $mode === 'edit' ? 'Enregistrer' : 'Créer' ?></button>
            <a href="/utilisateurs">Annuler</a>
        </div>
    </form>
</body>
</html>
