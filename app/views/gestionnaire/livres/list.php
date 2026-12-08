<?php
$pageTitle = 'BokyHub - Catalogue des livres';
require __DIR__ . '/../../partials/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="mb-0">Catalogue des livres</h1>
    <a href="/livres/creer" class="btn btn-bh-primary">
        <svg class="me-1" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>Ajouter un livre
    </a>
</div>

<?php
$peutModifier = true;
require __DIR__ . '/../../partials/livres_liste.php';
?>
<?php require __DIR__ . '/../../partials/footer.php'; ?>
