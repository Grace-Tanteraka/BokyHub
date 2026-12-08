<?php
use app\utils\Menu;

$utilisateur = $_SESSION['user'] ?? null;
$chemin = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$estActif = fn(string $url): bool => $chemin === $url || str_starts_with($chemin, $url . '/');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($titre, ENT_QUOTES) ?> · BokyHub</title>
    <link rel="icon" href="/img/favicon.svg" type="image/svg+xml">
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
<a class="lien-evitement" href="#contenu">Aller au contenu</a>

<header class="entete">
    <div class="entete-interieur">
        <a href="/" class="logo" aria-label="BokyHub, accueil">
            <svg class="logo-signet" viewBox="0 0 14 20" width="14" height="20" aria-hidden="true" focusable="false">
                <path d="M1 1h12v18l-6-4.6L1 19z"/>
            </svg>
            <span>Boky<b>Hub</b></span>
        </a>

        <?php if ($utilisateur): ?>
            <nav class="menu" aria-label="Menu principal">
                <?php foreach (Menu::items($utilisateur['role']) as [$libelle, $url]): ?>
                    <a href="<?= htmlspecialchars($url, ENT_QUOTES) ?>"
                       <?= $estActif($url) ? 'aria-current="page"' : '' ?>><?= htmlspecialchars($libelle, ENT_QUOTES) ?></a>
                <?php endforeach; ?>
            </nav>

            <div class="compte">
                <a href="/profil" class="compte-nom" <?= $estActif('/profil') ? 'aria-current="page"' : '' ?>><?= htmlspecialchars($utilisateur['nom'], ENT_QUOTES) ?></a>
                <form method="post" action="/deconnexion">
                    <input type="hidden" name="csrf" value="<?= htmlspecialchars(\app\utils\Csrf::token(), ENT_QUOTES) ?>">
                    <button type="submit" class="lien-bouton">Se déconnecter</button>
                </form>
            </div>
        <?php else: ?>
            <nav class="compte" aria-label="Compte">
                <a href="/connexion" class="compte-nom">Se connecter</a>
                <a href="/inscription" class="bouton bouton-petit">Créer un compte</a>
            </nav>
        <?php endif; ?>
    </div>
</header>

<main class="conteneur" id="contenu">
    <?php foreach ($flash as $f):
        $icone   = ['succes' => '✓', 'erreur' => '!', 'info' => 'i'][$f['type']] ?? 'i';
        $libelle = ['succes' => 'Succès', 'erreur' => 'Erreur', 'info' => 'Information'][$f['type']] ?? 'Information';
    ?>
        <div class="flash flash-<?= htmlspecialchars($f['type'], ENT_QUOTES) ?>" role="alert">
            <span class="flash-icone" aria-hidden="true"><?= $icone ?></span>
            <p><strong><?= $libelle ?> :</strong> <?= htmlspecialchars($f['message'], ENT_QUOTES) ?></p>
            <button type="button" class="flash-fermer" aria-label="Fermer le message">×</button>
        </div>
    <?php endforeach; ?>