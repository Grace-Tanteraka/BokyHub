<?php use app\utils\I18n; ?>
<?php
$pageTitle = 'BokyHub - ' . I18n::t('Emprunts');
$selectedExemplaires = array_map('intval', $formData['id_exemplaires'] ?? []);
require __DIR__ . "/../../partials/header.php";
?>
<p><a href="/emprunts">&laquo; <?= I18n::t('Retour à la liste') ?></a></p>
<div class="bh-card bh-crud-form p-4">
    <h1><?= I18n::t($mode === 'edit' ? 'Modifier un emprunt' : 'Créer un emprunt') ?></h1>

    <?php if (!empty($errors)): ?>
        <ul class="alert alert-danger">
            <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars(I18n::t((string) $error), ENT_QUOTES, 'UTF-8') ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="post" action="<?= htmlspecialchars((string) $actionUrl, ENT_QUOTES, 'UTF-8') ?>">
        <input type="hidden" name="submission_token" value="<?= htmlspecialchars(\app\utils\Csrf::submissionToken(), ENT_QUOTES, 'UTF-8') ?>">
        <?php require __DIR__ . '/../../partials/emprunt-exemplaires-picker.php'; ?>
        <p><?= I18n::t("Le prix courant de chaque livre est enregistré dans son détail au moment de la création. La date de retour réelle s'applique à tout l'emprunt.") ?></p>
        <?php if (!empty($lecteur)): ?>
            <p><?= I18n::t('Demande pour') ?> <?= htmlspecialchars((string) $lecteur['nom'], ENT_QUOTES, 'UTF-8') ?>. <?= I18n::t('Elle sera enregistrée en brouillon et devra être validée par le personnel.') ?></p>
        <?php else: ?>
        <div>
            <label for="id_utilisateur"><?= I18n::t('Utilisateur :') ?></label>
            <select id="id_utilisateur" name="id_utilisateur" required>
                <option value="">-- <?= I18n::t('Sélectionner') ?> --</option>
                <?php foreach ($utilisateurs as $u): ?>
                    <option value="<?= (int) $u['id'] ?>" <?= (string) ($formData['id_utilisateur'] ?? '') === (string) $u['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars((string) $u['nom'], ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <?php endif; ?>
        <div>
            <label for="date_emprunt"><?= I18n::t("Date d'emprunt :") ?></label>
            <input type="date" id="date_emprunt" name="date_emprunt" value="<?= htmlspecialchars((string) ($formData['date_emprunt'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" required>
        </div>
        <div>
            <label for="date_retour_prevue"><?= I18n::t('Date de retour prévue :') ?></label>
            <input type="date" id="date_retour_prevue" name="date_retour_prevue" value="<?= htmlspecialchars((string) ($formData['date_retour_prevue'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" required>
        </div>
        <p><?= I18n::t("La demande reste en brouillon jusqu'à sa validation par un bibliothécaire ou un administrateur.") ?></p>
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-bh-primary"><?= I18n::t($mode === 'edit' ? 'Enregistrer' : 'Créer') ?></button>
            <a href="/emprunts"><?= I18n::t('Annuler') ?></a>
        </div>
    </form>
</div>
<?php require __DIR__ . "/../../partials/footer.php"; ?>
