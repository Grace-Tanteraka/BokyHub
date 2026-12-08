# BokyHub

BokyHub est une application web de gestion de bibliothèque : consultation du catalogue, gestion des livres et des exemplaires, emprunts et administration des utilisateurs.

## Prérequis

- PHP 8.0 ou supérieur, avec les extensions PDO et SQLite (`pdo_sqlite`)
- Composer

## Installation

Depuis la racine du dépôt, installez les dépendances PHP :

```bash
composer install
```

L'application utilise SQLite. Vérifiez que `app/config/config.php` existe et que la clé `database.DB_PATH` désigne le fichier `app/database/bokyhub.db`. Si le fichier de configuration n'existe pas, créez-le à partir de l'exemple :

```bash
cp app/config/config_sample.php app/config/config.php
```

Puis configurez le tableau `database` dans `app/config/config.php` ainsi :

```php
'database' => [
    'DB_PATH' => __DIR__ . '/../database/bokyhub.db',
],
```

Initialisez la base de données et ses données de démonstration :

```bash
php app/database/init_db.php
```

> Cette commande recrée la base de données. Ne la relancez pas si vous souhaitez conserver les données existantes.

Pour ajouter les prix et convertir les emprunts existants vers le modèle avec lignes de détail sans recréer la base, exécutez la migration :

```bash
php app/database/migration.php
```

Le chemin de la base peut être fourni en argument si `DB_PATH` pointe vers un autre fichier. Chaque ancien emprunt est conservé comme emprunt parent avec une ligne dans `detail_emprunt`; ses identifiants, dates, utilisateur, exemplaire et prix unitaire sont préservés.

Les livres existants reçoivent `0` pour `prix` si aucun prix n'était enregistré; dans ce cas, leurs détails d'emprunt reçoivent aussi `0`. Un emprunt peut contenir plusieurs exemplaires dans `detail_emprunt`, avec une date de retour réelle commune à tout l'emprunt. Lorsqu'un détail est ajouté, son `unit_price` capture le prix courant du livre; modifier ensuite le prix du livre ne réécrit pas les anciens détails. Le total est calculé à partir des prix unitaires des détails puis stocké sur l'emprunt parent dans `total_price`; il est recalculé après toute modification des détails et affiché dans les listes et détails.

La migration ajoute aussi `total_price` aux emprunts existants et l'initialise à partir de la somme des `unit_price` de leurs détails. Chaque emprunt suit le cycle `draft` → `validated` → `delivered`, avec annulation possible avant la remise. Les demandes commencent en brouillon; un gestionnaire ou un administrateur les valide et enregistre ensuite la remise. Le retour est indiqué par `date_retour_reelle` sans ajouter de statut supplémentaire. Les anciennes lignes d'emprunt sont migrées en `delivered` afin de conserver leur sens et de ne pas réserver de nouveau les exemplaires déjà rendus.

## Lancement

Démarrez le serveur de développement depuis la racine du projet :

```bash
composer start
```

Ouvrez ensuite [http://localhost:8000](http://localhost:8000) dans votre navigateur. Arrêtez le serveur avec `Ctrl+C`.
