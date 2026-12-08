<?php
use app\utils\Menu;

include __DIR__ . '/partials/header.php';

// La photo est facultative : sans le fichier, l'accueil reste une page de texte (voir docs/images_a_ajouter.md)
$photo = is_file(dirname(__DIR__, 2) . '/public/img/accueil.jpg');
?>

<?php if (!empty($_SESSION['user'])): ?>
    <?php
    // Heure de Madagascar, indépendamment du fuseau réglé dans config.php
    $heure = (int) (new DateTime('now', new DateTimeZone('Indian/Antananarivo')))->format('G');
    $salutation = ($heure >= 18 || $heure < 4) ? 'Bonsoir' : 'Bonjour';
    $role = $_SESSION['user']['role'];
    ?>
    <section class="accueil-connecte">
        <h1><?= $salutation ?> <?= htmlspecialchars($_SESSION['user']['nom'], ENT_QUOTES) ?>.</h1>
        <p class="chapeau">Vous êtes connecté en tant que <?= htmlspecialchars(Menu::libelleRole($role), ENT_QUOTES) ?>.</p>

        <ul class="acces">
            <?php foreach (array_merge(Menu::items($role), [['Mon profil', '/profil', 'Votre nom, votre e-mail et vos préférences.']]) as [$libelle, $url, $description]): ?>
                <li>
                    <a href="<?= htmlspecialchars($url, ENT_QUOTES) ?>">
                        <strong><?= htmlspecialchars($libelle, ENT_QUOTES) ?></strong>
                        <span><?= htmlspecialchars($description, ENT_QUOTES) ?></span>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </section>
<?php else: ?>
    <section class="accueil <?= $photo ? 'accueil-photo' : '' ?>">
        <div class="accueil-texte">
            <h1>Tonga soa à la bibliothèque.</h1>
            <p class="chapeau">Parcourez le catalogue, suivez vos emprunts et rendez vos livres à temps.</p>
            <div class="actions">
                <a href="/inscription" class="bouton">Créer un compte</a>
                <a href="/connexion" class="lien-simple">J'ai déjà un compte</a>
            </div>
        </div>
        <?php if ($photo): ?>
            <div class="accueil-image">
                <!-- alt vide = image décorative. Si la photo montre quelque chose d'important, décrivez-le ici. -->
                <img src="/img/accueil.jpg" alt="" width="800" height="1000">
            </div>
        <?php endif; ?>
    </section>

    <section class="roles">
        <div>
            <h2>Lecteurs</h2>
            <p>Consultez le catalogue et retrouvez vos emprunts avec leur date de retour.</p>
        </div>
        <div>
            <h2>Bibliothécaires</h2>
            <p>Ajoutez des livres, suivez les exemplaires, enregistrez les emprunts et les retours.</p>
        </div>
        <div>
            <h2>Administrateurs</h2>
            <p>Gérez les comptes et les catégories, et gardez un œil sur les retards.</p>
        </div>
    </section>
<?php endif; ?>

<?php include __DIR__ . '/partials/footer.php'; ?>