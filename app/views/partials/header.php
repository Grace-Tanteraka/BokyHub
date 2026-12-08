<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars((string) ($pageTitle ?? 'BokyHub'), ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700&family=JetBrains+Mono:wght@500&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="/assets/css/bokyhub.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg bh-navbar mb-4">
    <div class="container">
        <a class="navbar-brand bh-brand" href="/livres">
            <i class="fa-solid fa-book-open me-2" aria-hidden="true"></i>BokyHub
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#bhNav" aria-controls="bhNav" aria-expanded="false" aria-label="Menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="bhNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link" href="/livres"><i class="fa-solid fa-book me-1" aria-hidden="true"></i>Livres</a></li>
                <li class="nav-item"><a class="nav-link" href="/categories"><i class="fa-solid fa-tag me-1" aria-hidden="true"></i>Catégories</a></li>
                <li class="nav-item"><a class="nav-link" href="/exemplaires"><i class="fa-solid fa-barcode me-1" aria-hidden="true"></i>Exemplaires</a></li>
                <li class="nav-item"><a class="nav-link" href="/emprunts"><i class="fa-solid fa-right-left me-1" aria-hidden="true"></i>Emprunts</a></li>
                <li class="nav-item"><a class="nav-link" href="/utilisateurs"><i class="fa-solid fa-users me-1" aria-hidden="true"></i>Utilisateurs</a></li>
                <li class="nav-item"><a class="nav-link" href="/roles">Rôles</a></li>
                <li class="nav-item"><a class="nav-link" href="/langues">Langues</a></li>
                <li class="nav-item"><a class="nav-link" href="/etats-exemplaires">États</a></li>
                <li class="nav-item"><a class="nav-link" href="/journaux">Journaux</a></li>
            </ul>
        </div>
    </div>
</nav>
<main class="container pb-5">
    <?php
    $successMsg = $flashSuccess ?? ($_GET['success'] ?? null);
    $errorMsg = $flashError ?? ($_GET['error'] ?? null);
    ?>
    <?php if (!empty($successMsg)): ?>
        <div class="alert alert-success d-flex align-items-center bh-auto-dismiss" role="alert">
            <svg class="me-2" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
            <span><?= htmlspecialchars((string) $successMsg, ENT_QUOTES, 'UTF-8') ?></span>
        </div>
    <?php endif; ?>
    <?php if (!empty($errorMsg)): ?>
        <div class="alert alert-danger d-flex align-items-center bh-auto-dismiss" role="alert">
            <svg class="me-2" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
            <span><?= htmlspecialchars((string) $errorMsg, ENT_QUOTES, 'UTF-8') ?></span>
        </div>
    <?php endif; ?>
