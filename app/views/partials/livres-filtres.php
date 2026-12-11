<?php
use app\utils\I18n;

$filtresActifs = $q !== '' || $categorieSelectionnee !== '' || $triSelectionne !== 'id_desc'
    || $prixMin !== '' || $prixMax !== '' || !empty($filtres['stock_bas']);
?>
<form method="get" action="/livres" class="bh-card bh-filtres" role="search" aria-label="<?= I18n::t('Rechercher et filtrer les livres') ?>">
    <div class="bh-filtres-grille bh-filtres-grille-livres">
        <div class="bh-champ-filtre">
            <label for="filtre-q"><?= I18n::t('Recherche (titre ou auteur)') ?></label>
            <input type="search" id="filtre-q" name="q" class="form-control" maxlength="100"
                   placeholder="<?= I18n::t('Ex. Clean Code, Hugo...') ?>" value="<?= htmlspecialchars($q, ENT_QUOTES, 'UTF-8') ?>">
        </div>

        <div class="bh-champ-filtre">
            <label for="filtre-categorie"><?= I18n::t('Catégorie') ?></label>
            <select id="filtre-categorie" name="categorie" class="form-select">
                <option value=""><?= I18n::t('Toutes les catégories') ?></option>
                <?php foreach ($categories as $categorie): ?>
                    <?php $categorieId = (string) ($categorie['id'] ?? ''); ?>
                    <option value="<?= htmlspecialchars($categorieId, ENT_QUOTES, 'UTF-8') ?>"
                        <?= $categorieSelectionnee === $categorieId ? 'selected' : '' ?>>
                        <?= htmlspecialchars((string) ($categorie['nom'] ?? ''), ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="bh-champ-filtre">
            <label for="filtre-prix-min"><?= I18n::t('Prix minimum (MGA)') ?></label>
            <input type="number" id="filtre-prix-min" name="prix_min" class="form-control"
                   min="0" max="99999999.99" step="0.01" value="<?= htmlspecialchars($prixMin, ENT_QUOTES, 'UTF-8') ?>">
        </div>

        <div class="bh-champ-filtre">
            <label for="filtre-prix-max"><?= I18n::t('Prix maximum (MGA)') ?></label>
            <input type="number" id="filtre-prix-max" name="prix_max" class="form-control"
                   min="0" max="99999999.99" step="0.01" value="<?= htmlspecialchars($prixMax, ENT_QUOTES, 'UTF-8') ?>">
        </div>
    </div>

    <?php if ($triSelectionne !== 'id_desc'): ?>
        <input type="hidden" name="tri" value="<?= htmlspecialchars($triSelectionne, ENT_QUOTES, 'UTF-8') ?>">
    <?php endif; ?>
    <?php if (!empty($filtres['stock_bas'])): ?>
        <input type="hidden" name="stock_bas" value="1">
        <p class="mb-0 mt-2"><i class="fa-solid fa-filter me-1" aria-hidden="true"></i><?= I18n::t('Filtre actif : stock inférieur ou égal au seuil défini.') ?></p>
    <?php endif; ?>

    <div class="bh-filtres-actions">
        <button type="submit" class="btn btn-bh-primary">
            <i class="fa-solid fa-filter me-1" aria-hidden="true"></i><?= I18n::t('Filtrer') ?>
        </button>
        <?php if ($filtresActifs): ?>
            <a href="/livres" class="btn btn-outline-secondary">
                <i class="fa-solid fa-rotate-left me-1" aria-hidden="true"></i><?= I18n::t('Réinitialiser') ?>
            </a>
        <?php endif; ?>
    </div>
</form>
