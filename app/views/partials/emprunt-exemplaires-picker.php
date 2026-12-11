<?php use app\utils\I18n; ?>
<div class="bh-exemplaires-picker" data-exemplaires-picker data-locale="<?= htmlspecialchars(I18n::locale(), ENT_QUOTES, 'UTF-8') ?>">
    <label for="recherche-exemplaires"><?= I18n::t('Rechercher et sélectionner des livres :') ?></label>
    <input type="search"
           id="recherche-exemplaires"
           data-exemplaires-search
           aria-describedby="aide-recherche-exemplaires"
           placeholder="<?= I18n::t('Titre, auteur, année ou code exemplaire') ?>">
    <small id="aide-recherche-exemplaires"><?= I18n::t('Vous pouvez sélectionner plusieurs exemplaires. La recherche filtre la liste sans effacer vos sélections.') ?></small>
    <p class="bh-exemplaires-count" data-exemplaires-count aria-live="polite"></p>

    <?php if ($exemplaires === []): ?>
        <p class="bh-exemplaires-empty"><?= I18n::t('Aucun exemplaire disponible pour le moment.') ?></p>
    <?php else: ?>
        <div class="bh-exemplaires-options" role="group" aria-label="<?= I18n::t('Exemplaires disponibles') ?>">
            <?php foreach ($exemplaires as $ex): ?>
                <?php
                $idExemplaire = (int) $ex['id'];
                $termesRecherche = implode(' ', [
                    (string) $ex['livre_titre'],
                    (string) $ex['livre_auteur'],
                    (string) ($ex['livre_annee'] ?? ''),
                    (string) $ex['code'],
                ]);
                ?>
                <div class="bh-exemplaire-option"
                     data-exemplaire-option
                     data-search="<?= htmlspecialchars($termesRecherche, ENT_QUOTES, 'UTF-8') ?>">
                    <input type="checkbox"
                           id="exemplaire-<?= $idExemplaire ?>"
                           name="id_exemplaires[]"
                           value="<?= $idExemplaire ?>"
                           <?= in_array($idExemplaire, $selectedExemplaires, true) ? 'checked' : '' ?>>
                    <label for="exemplaire-<?= $idExemplaire ?>">
                        <strong><?= htmlspecialchars((string) $ex['livre_titre'], ENT_QUOTES, 'UTF-8') ?></strong>
                        <span class="bh-exemplaire-meta">
                            <span><?= htmlspecialchars((string) $ex['livre_auteur'], ENT_QUOTES, 'UTF-8') ?></span>
                            <?php if ($ex['livre_annee'] !== null && $ex['livre_annee'] !== ''): ?>
                                <span><?= (int) $ex['livre_annee'] ?></span>
                            <?php endif; ?>
                            <span><?= I18n::t('Exemplaire') ?> <?= htmlspecialchars((string) $ex['code'], ENT_QUOTES, 'UTF-8') ?></span>
                            <span><?= number_format((float) $ex['livre_prix'], 2, ',', ' ') ?> MGA</span>
                        </span>
                    </label>
                </div>
            <?php endforeach; ?>
        </div>
        <p class="bh-exemplaires-empty" data-exemplaires-empty hidden><?= I18n::t('Aucun exemplaire ne correspond à cette recherche.') ?></p>
    <?php endif; ?>
</div>
