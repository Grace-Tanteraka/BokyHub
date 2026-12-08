<?php
$pageTitle = 'BokyHub - Catalogue des livres';
require __DIR__ . '/../../partials/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="mb-0">Catalogue des livres</h1>
</div>

<?php
$peutModifier = false;
require __DIR__ . '/../../partials/livres_liste.php';
?>
<?php require __DIR__ . '/../../partials/footer.php'; ?>
