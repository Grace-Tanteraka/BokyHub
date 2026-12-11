<?php
$filtresActifs = $q !== '' || $categorieSelectionnee !== '' || $triSelectionne !== 'id_desc'
    || $prixMin !== '' || $prixMax !== '';
?>
<form method="get" action="/livres" class="bh-card bh-filtres" role="search" aria-label="Rechercher et filtrer les livres">
    <div class="bh-filtres-grille bh-filtres-grille-livres">
        <div class="bh-champ-filtre">
            <label for="filtre-q">Recherche (titre ou auteur)</label>
            <input type="search" id="filtre-q" name="q" class="form-control" maxlength="100"
                   placeholder="Ex. Clean Code, Hugo..." value="<?= htmlspecialchars($q, ENT_QUOTES, 'UTF-8') ?>">
        </div>

        <div class="bh-champ-filtre">
            <label for="filtre-categorie">Catégorie</label>
            <select id="filtre-categorie" name="categorie" class="form-select">
                <option value="">Toutes les catégories</option>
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
            <label for="filtre-tri">Trier par</label>
            <select id="filtre-tri" name="tri" class="form-select">
                <option value="id_desc" <?= $triSelectionne === 'id_desc' ? 'selected' : '' ?>>Plus récents</option>
                <option value="titre_asc" <?= $triSelectionne === 'titre_asc' ? 'selected' : '' ?>>Titre (A → Z)</option>
                <option value="titre_desc" <?= $triSelectionne === 'titre_desc' ? 'selected' : '' ?>>Titre (Z → A)</option>
                <option value="auteur_asc" <?= $triSelectionne === 'auteur_asc' ? 'selected' : '' ?>>Auteur (A → Z)</option>
                <option value="annee_desc" <?= $triSelectionne === 'annee_desc' ? 'selected' : '' ?>>Année (récent)</option>
                <option value="annee_asc" <?= $triSelectionne === 'annee_asc' ? 'selected' : '' ?>>Année (ancien)</option>
                <option value="prix_asc" <?= $triSelectionne === 'prix_asc' ? 'selected' : '' ?>>Prix (croissant)</option>
                <option value="prix_desc" <?= $triSelectionne === 'prix_desc' ? 'selected' : '' ?>>Prix (décroissant)</option>
            </select>
        </div>

        <div class="bh-champ-filtre">
            <label for="filtre-prix-min">Prix minimum (MGA)</label>
            <input type="number" id="filtre-prix-min" name="prix_min" class="form-control"
                   min="0" max="99999999.99" step="0.01" value="<?= htmlspecialchars($prixMin, ENT_QUOTES, 'UTF-8') ?>">
        </div>

        <div class="bh-champ-filtre">
            <label for="filtre-prix-max">Prix maximum (MGA)</label>
            <input type="number" id="filtre-prix-max" name="prix_max" class="form-control"
                   min="0" max="99999999.99" step="0.01" value="<?= htmlspecialchars($prixMax, ENT_QUOTES, 'UTF-8') ?>">
        </div>
    </div>

    <div class="bh-filtres-actions">
        <button type="submit" class="btn btn-bh-primary">
            <i class="fa-solid fa-filter me-1" aria-hidden="true"></i>Filtrer
        </button>
        <?php if ($filtresActifs): ?>
            <a href="/livres" class="btn btn-outline-secondary">
                <i class="fa-solid fa-rotate-left me-1" aria-hidden="true"></i>Réinitialiser
            </a>
        <?php endif; ?>
    </div>
</form>
