<?php
use app\utils\I18n;

$colonnesTriables = [
    'titre' => I18n::t('Titre'),
    'auteur' => I18n::t('Auteur'),
    'annee' => I18n::t('Année'),
    'categorie' => I18n::t('Catégorie'),
    'prix' => I18n::t('Prix (MGA)'),
];
?>
<?php foreach ($colonnesTriables as $cle => $libelle): ?>
    <?php
    $actif = str_starts_with($triSelectionne, $cle . '_');
    $ordreActuel = $actif ? substr($triSelectionne, strlen($cle) + 1) : '';
    $ordreSuivant = $actif && $ordreActuel === 'asc' ? 'desc' : 'asc';
    $ariaSort = $actif ? ($ordreActuel === 'asc' ? 'ascending' : 'descending') : 'none';
    ?>
    <th scope="col" aria-sort="<?= $ariaSort ?>">
        <a class="bh-tri" href="/livres<?= htmlspecialchars($buildQuery([
            'tri' => $cle . '_' . $ordreSuivant,
            'page' => 1,
        ]), ENT_QUOTES, 'UTF-8') ?>"
           title="<?= I18n::t('Trier par ') ?><?= htmlspecialchars(mb_strtolower($libelle), ENT_QUOTES, 'UTF-8') ?>">
            <span><?= htmlspecialchars($libelle, ENT_QUOTES, 'UTF-8') ?></span>
            <svg class="bh-tri-icone" viewBox="0 0 10 14" aria-hidden="true">
                <path class="haut" d="M5 1 9 6H1z"/>
                <path class="bas" d="M5 13 1 8h8z"/>
            </svg>
        </a>
    </th>
<?php endforeach; ?>
