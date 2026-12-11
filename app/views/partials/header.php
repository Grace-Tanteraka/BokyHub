<?php

declare(strict_types=1);

use app\utils\Csrf;
use app\utils\Breadcrumb;
use app\utils\I18n;
use app\utils\Menu;

$utilisateurConnecte = $_SESSION['user'] ?? null;
$chemin = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$estActif = fn(string $url): bool => $chemin === $url || str_starts_with($chemin, $url . '/');
$titrePage = htmlspecialchars(I18n::t((string) ($titre ?? ($pageTitle ?? 'BokyHub'))), ENT_QUOTES, 'UTF-8');
$requestQuery = $_GET;
$urlRetourListe = Breadcrumb::validatedBookListUrl($requestQuery['retour'] ?? null);
$filAriane = Breadcrumb::forPath($chemin, $urlRetourListe);

$successMsg = $flashSuccess ?? ($_GET['success'] ?? null);
$errorMsg = $flashError ?? ($_GET['error'] ?? null);
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars(I18n::locale(), ENT_QUOTES, 'UTF-8') ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $titrePage ?> · BokyHub</title>
    <link rel="icon" href="/img/favicon.svg" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700&family=JetBrains+Mono:wght@500&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/bokyhub.css?v=book-actions-alignment-1">
</head>
<body>
<a class="lien-evitement visually-hidden-focusable" href="#contenu"><?= I18n::t('Aller au contenu') ?></a>

<nav class="navbar navbar-expand-lg bh-navbar mb-4" aria-label="<?= I18n::t('Navigation principale') ?>">
    <div class="container">
        <a class="navbar-brand bh-brand d-flex align-items-center" href="/" aria-label="BokyHub, accueil">
            <i class="fa-solid fa-bookmark me-2" aria-hidden="true"></i>
            <span>Boky<b>Hub</b></span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#bhNav" aria-controls="bhNav" aria-expanded="false" aria-label="<?= I18n::t('Menu') ?>">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="bhNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <?php if ($utilisateurConnecte): ?>
                    <?php foreach (Menu::items($utilisateurConnecte['role']) as [$libelle, $url]): ?>
                        <?php $actif = $estActif($url); ?>
                        <li class="nav-item">
                            <a class="nav-link<?= $actif ? ' active fw-semibold' : '' ?>"
                               href="<?= htmlspecialchars((string) $url, ENT_QUOTES, 'UTF-8') ?>"
                               <?= $actif ? 'aria-current="page"' : '' ?>>
                                <?= htmlspecialchars(I18n::t((string) $libelle), ENT_QUOTES, 'UTF-8') ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link<?= $estActif('/livres') ? ' active fw-semibold' : '' ?>"
                           href="/livres"
                           <?= $estActif('/livres') ? 'aria-current="page"' : '' ?>>
                            <i class="fa-solid fa-book me-1" aria-hidden="true"></i><?= I18n::t('Livres') ?>
                        </a>
                    </li>
                <?php endif; ?>
            </ul>

            <div class="d-flex align-items-center gap-2 compte">
                <?php if ($utilisateurConnecte): ?>
                    <a href="/profil"
                       class="btn btn-outline-secondary btn-sm"
                       aria-label="<?= I18n::t('Voir mon profil') ?>"
                       title="<?= I18n::t('Voir mon profil') ?>"
                       <?= $estActif('/profil') ? 'aria-current="page"' : '' ?>>
                        <i class="fa-regular fa-user" aria-hidden="true"></i>
                    </a>
                    <form method="post" action="/deconnexion" class="d-inline">
                        <input type="hidden" name="submission_token" value="<?= htmlspecialchars(\app\utils\Csrf::submissionToken(), ENT_QUOTES, 'UTF-8') ?>">
                        <input type="hidden" name="csrf" value="<?= htmlspecialchars(Csrf::token(), ENT_QUOTES, 'UTF-8') ?>">
                        <button type="submit" class="btn btn-outline-secondary btn-sm"
                                aria-label="<?= I18n::t('Se déconnecter') ?>" title="<?= I18n::t('Se déconnecter') ?>">
                            <i class="fa-solid fa-right-from-bracket" aria-hidden="true"></i>
                        </button>
                    </form>
                <?php else: ?>
                    <a href="/connexion" class="btn btn-outline-secondary btn-sm compte-nom"><?= I18n::t('Se connecter') ?></a>
                    <a href="/inscription" class="btn btn-bh-primary btn-sm bouton bouton-petit"><?= I18n::t('Créer un compte') ?></a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<main class="container conteneur pb-5" id="contenu">
    <?php if ($filAriane !== []): ?>
        <nav class="bh-breadcrumb-wrap" aria-label="<?= I18n::t('Fil d’Ariane') ?>">
            <ol class="bh-breadcrumb">
                <?php foreach ($filAriane as $element): ?>
                    <li<?= $element['url'] === null ? ' aria-current="page"' : '' ?>>
                        <?php if ($element['url'] !== null): ?>
                            <a href="<?= htmlspecialchars($element['url'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($element['label'], ENT_QUOTES, 'UTF-8') ?></a>
                        <?php else: ?>
                            <span><?= htmlspecialchars($element['label'], ENT_QUOTES, 'UTF-8') ?></span>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ol>
        </nav>
    <?php endif; ?>

    <?php foreach (($flash ?? []) as $f): ?>
        <?php
        $type = (string) ($f['type'] ?? 'info');
        $bsAlert = match ($type) {
            'succes', 'success' => 'alert-success',
            'erreur', 'error', 'danger' => 'alert-danger',
            'warning' => 'alert-warning',
            default => 'alert-info',
        };
        $iconClass = match ($type) {
            'succes', 'success' => 'fa-circle-check',
            'erreur', 'error', 'danger' => 'fa-circle-xmark',
            'warning' => 'fa-triangle-exclamation',
            default => 'fa-circle-info',
        };
        $libelle = match ($type) {
            'succes', 'success' => I18n::t('Succès'),
            'erreur', 'error', 'danger' => I18n::t('Erreur'),
            'warning' => I18n::t('Attention'),
            default => I18n::t('Information'),
        };
        ?>
        <div class="alert <?= $bsAlert ?> alert-dismissible fade show flash flash-<?= htmlspecialchars($type, ENT_QUOTES, 'UTF-8') ?>" role="alert">
            <i class="fa-solid <?= $iconClass ?> me-2 flash-icone" aria-hidden="true"></i>
            <span><strong><?= $libelle ?> :</strong> <?= htmlspecialchars((string) ($f['message'] ?? ''), ENT_QUOTES, 'UTF-8') ?></span>
            <button type="button" class="btn-close flash-fermer" data-bs-dismiss="alert" aria-label="<?= I18n::t('Fermer le message') ?>"></button>
        </div>
    <?php endforeach; ?>

    <?php if (!empty($successMsg)): ?>
        <div class="alert alert-success d-flex align-items-center bh-auto-dismiss" role="alert">
            <i class="fa-solid fa-circle-check me-2" aria-hidden="true"></i>
            <span><?= htmlspecialchars((string) $successMsg, ENT_QUOTES, 'UTF-8') ?></span>
        </div>
    <?php endif; ?>

    <?php if (!empty($errorMsg)): ?>
        <div class="alert alert-danger d-flex align-items-center bh-auto-dismiss" role="alert">
            <i class="fa-solid fa-circle-xmark me-2" aria-hidden="true"></i>
            <span><?= htmlspecialchars((string) $errorMsg, ENT_QUOTES, 'UTF-8') ?></span>
        </div>
    <?php endif; ?>