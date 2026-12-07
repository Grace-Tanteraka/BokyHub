<?php include __DIR__ . '/partials/header.php'; ?>

    <h1>Bienvenue sur BokyHub</h1>

<?php if (!empty($_SESSION['user'])): ?>
    <p>Bonjour <?= htmlspecialchars($_SESSION['user']['nom'], ENT_QUOTES) ?>, vous êtes connecté.</p>
<?php else: ?>
    <p>Gérez le catalogue de la bibliothèque, les lecteurs et les emprunts.</p>
    <p>
        <a href="/connexion" class="bouton">Se connecter</a>
        <a href="/inscription" class="bouton bouton-secondaire">Créer un compte</a>
    </p>
<?php endif; ?>

<?php include __DIR__ . '/partials/footer.php'; ?>