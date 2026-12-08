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

## Lancement

Démarrez le serveur de développement depuis la racine du projet :

```bash
composer start
```

Ouvrez ensuite [http://localhost:8000](http://localhost:8000) dans votre navigateur. Arrêtez le serveur avec `Ctrl+C`.
