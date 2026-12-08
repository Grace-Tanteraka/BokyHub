<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>BokyHub - <?= ($mode ?? 'create') === 'edit' ? 'Modifier un livre' : 'Créer un livre' ?></title>
</head>
<body>

    <p><a href="/livres">&laquo; Retour à la liste</a></p>

    <h1><?= ($mode ?? 'create') === 'edit' ? 'Modifier le livre' : 'Ajouter un livre' ?></h1>

    <?php if (!empty($errors)): ?>
        <div>
            <p><strong>Veuillez corriger les erreurs suivantes :</strong></p>
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars((string) $error, ENT_QUOTES, 'UTF-8') ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post" action="<?= htmlspecialchars((string) $actionUrl, ENT_QUOTES, 'UTF-8') ?>">
        <p>
            <label for="titre">Titre *</label><br>
            <input
                type="text"
                id="titre"
                name="titre"
                value="<?= htmlspecialchars((string) ($formData['titre'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                required
            >
            <?php if (!empty($errors['titre'])): ?>
                <br><small><?= htmlspecialchars((string) $errors['titre'], ENT_QUOTES, 'UTF-8') ?></small>
            <?php endif; ?>
        </p>

        <p>
            <label for="auteur">Auteur *</label><br>
            <input
                type="text"
                id="auteur"
                name="auteur"
                value="<?= htmlspecialchars((string) ($formData['auteur'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                required
            >
            <?php if (!empty($errors['auteur'])): ?>
                <br><small><?= htmlspecialchars((string) $errors['auteur'], ENT_QUOTES, 'UTF-8') ?></small>
            <?php endif; ?>
        </p>

        <p>
            <label for="annee">Année de publication</label><br>
            <input
                type="number"
                id="annee"
                name="annee"
                value="<?= htmlspecialchars((string) ($formData['annee'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
            >
            <?php if (!empty($errors['annee'])): ?>
                <br><small><?= htmlspecialchars((string) $errors['annee'], ENT_QUOTES, 'UTF-8') ?></small>
            <?php endif; ?>
        </p>

        <p>
            <label for="id_categorie">Catégorie *</label><br>
            <select id="id_categorie" name="id_categorie" required>
                <option value="">-- Choisir une catégorie --</option>
                <?php foreach ($categories as $cat): ?>
                    <?php $selected = (string) ($formData['id_categorie'] ?? '') === (string) $cat['id']; ?>
                    <option value="<?= (int) $cat['id'] ?>" <?= $selected ? 'selected' : '' ?>>
                        <?= htmlspecialchars((string) $cat['nom'], ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <?php if (!empty($errors['id_categorie'])): ?>
                <br><small><?= htmlspecialchars((string) $errors['id_categorie'], ENT_QUOTES, 'UTF-8') ?></small>
            <?php endif; ?>
        </p>

        <p>
            <button type="submit">
                <?= ($mode ?? 'create') === 'edit' ? 'Enregistrer les modifications' : 'Créer le livre' ?>
            </button>
            <a href="/livres">Annuler</a>
        </p>
    </form>

</body>
</html>