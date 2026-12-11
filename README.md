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

Initialisez la base de données et ses données de démonstration (la commande applique aussi les migrations de réinitialisation du mot de passe, de vérification d’adresse, d’historique des statuts et de seuils de stock) :

```bash
php app/database/init_db.php
```

> Cette commande recrée la base de données. Ne la relancez pas si vous souhaitez conserver les données existantes.

### Réinitialisation du mot de passe

Pour une base existante, ajoutez les tables et index nécessaires sans recréer la base :

```bash
php app/database/migrations/20261211_03_mot_de_passe_oublie.php
```

Le chemin de la base peut être fourni en argument si `DB_PATH` pointe vers un autre fichier. Lors de sa première exécution, la migration invalide les éventuels anciens jetons de réinitialisation stockés en clair ; les exécutions suivantes préservent les nouveaux jetons.

Le jeton de réinitialisation est aléatoire, stocké sous forme de hachage et expire après 30 minutes. Une adresse peut demander au maximum trois liens par heure. L'envoi est simulé : les liens sont ajoutés dans `app/log/password-reset.log`, hors du répertoire public et avec des permissions privées. Ce fichier contient des liens utilisables : ne le partagez pas et supprimez-le après les essais.

Pour une base existante, après avoir mis à jour le code, appliquez les migrations de réinitialisation du mot de passe, de vérification d’adresse et d’historique des statuts sur la base configurée :

```bash
php app/database/migrations/20261211_03_mot_de_passe_oublie.php
php app/database/migrations/20261211_04_verification_email.php
php app/database/migrations/20261211_05_historique_statut_emprunt.php
php app/database/migrations/20261211_06_seuil_stock_livre.php
```

Les nouveaux comptes doivent confirmer leur adresse avant de se connecter. Les liens de vérification expirent après 30 minutes; les renvois sont limités à trois par adresse et par heure. L’envoi est simulé dans `app/log/email-verification.log` (fichier privé et ignoré par Git). Lors d’un changement d’adresse dans le profil, l’adresse actuelle reste active jusqu’à la confirmation de la nouvelle. La migration marque les comptes déjà existants comme vérifiés pour préserver leur accès.

Le tableau de bord signale les livres dont le nombre d’exemplaires disponibles (non engagés dans un emprunt actif) est inférieur ou égal au seuil propre au livre. Le seuil est obligatoire à la création ou modification, sans valeur par défaut; les livres existants doivent être configurés pour participer à l’alerte. Un emprunt est en retard s’il est remis, sans date de retour réelle, et que sa date de retour prévue est passée.

### Journal des actions sensibles

La table `journal` existante sert de journal d'audit. Pour une base existante, créez les index utilisés par les filtres :

```bash
php app/database/migrations/20261211_04_journal_audit.php
```

Le journal enregistre les échecs de connexion, les suppressions d'entités (logiques et définitives), les changements de rôle et les accès refusés. Les événements générés automatiquement n'enregistrent ni mot de passe ni jeton; les refus d'accès ne conservent pas les paramètres d'URL. Dans l'application, les entrées sont consultables mais ne peuvent pas être créées, modifiées ou supprimées manuellement. L'écran réservé à l'administrateur est disponible à `/admin/journal`, avec filtres par action, utilisateur et date.

La migration d’historique ajoute la table `historique_statut_emprunt`. Les changements de statut sont réservés au personnel : `draft` peut devenir `validated` ou `cancelled`, et `validated` peut devenir `delivered` ou `cancelled`. La création d’un emprunt est aussi inscrite comme événement initial (`NULL` vers `draft`); les changements sont affichés par ordre chronologique dans le détail.

Pour ajouter les prix et convertir les emprunts existants vers le modèle avec lignes de détail sans recréer la base, exécutez la migration :

```bash
php app/database/migration.php
```

Le chemin de la base peut être fourni en argument si `DB_PATH` pointe vers un autre fichier. Chaque ancien emprunt est conservé comme emprunt parent avec une ligne dans `detail_emprunt`; ses identifiants, dates, utilisateur, exemplaire et prix unitaire sont préservés.

Les livres existants reçoivent `0` pour `prix` si aucun prix n'était enregistré; dans ce cas, leurs détails d'emprunt reçoivent aussi `0`. Un emprunt peut contenir plusieurs exemplaires dans `detail_emprunt`, avec une date de retour réelle commune à tout l'emprunt. Lorsqu'un détail est ajouté, son `unit_price` capture le prix courant du livre; modifier ensuite le prix du livre ne réécrit pas les anciens détails. Le total est calculé à partir des prix unitaires des détails puis stocké sur l'emprunt parent dans `total_price`; il est recalculé après toute modification des détails et affiché dans les listes et détails.

La migration ajoute aussi `total_price` aux emprunts existants et l'initialise à partir de la somme des `unit_price` de leurs détails. Chaque emprunt suit le cycle `draft` → `validated` → `delivered`, avec annulation possible avant la remise. Les demandes commencent en brouillon; un gestionnaire ou un administrateur les valide et enregistre ensuite la remise. Le retour est indiqué par `date_retour_reelle` sans ajouter de statut supplémentaire. Les anciennes lignes d'emprunt sont migrées en `delivered` afin de conserver leur sens et de ne pas réserver de nouveau les exemplaires déjà rendus.

### Tester l'état vide des emprunts

Ces scripts s'appliquent uniquement à une copie de test de la base. Ils refusent le fichier `app/database/bokyhub.db` du projet et demandent une confirmation explicite. Le premier sauvegarde les emprunts et leurs détails dans des tables de sauvegarde de la copie, puis vide `emprunt` (les détails sont supprimés par la clé étrangère `ON DELETE CASCADE`). Le second supprime les emprunts créés pendant le test, restaure les données sauvegardées et supprime les tables de sauvegarde.

Arrêtez d'abord le serveur, puis créez la copie de test :

```bash
cp app/database/bokyhub.db /tmp/bokyhub-emprunts-test.db
php app/database/migrations/20261211_01_vider_emprunts_test.php /tmp/bokyhub-emprunts-test.db
php app/database/migrations/20261211_02_restaurer_emprunts_test.php /tmp/bokyhub-emprunts-test.db
```

Confirmez respectivement avec `VIDER LES EMPRUNTS` et `RESTAURER LES EMPRUNTS`. N'exécutez pas ces scripts sur une base de production.

## Lancement

Démarrez le serveur de développement depuis la racine du projet :

```bash
composer start
```

Ouvrez ensuite [http://localhost:8000](http://localhost:8000) dans votre navigateur. Arrêtez le serveur avec `Ctrl+C`.

Les comptes de test sont déjà présents dans la page de connexion.

## Fonctions non terminées et limites connues

| Fonction | État | Détail |
|---|---|---|
| Envoi réel des courriels de réinitialisation et de vérification | Simulé | Les liens sont écrits dans des journaux privés; aucun fournisseur de courriel n'est configuré. |
| Envoi des notifications utilisateur | Non implémenté | La préférence est enregistrée, mais aucun canal de notification ne l'utilise. |
| Mise à jour d'un utilisateur par l'API (`POST /api/users/{id}`) | Exemple incomplet | La route est réservée à l'administrateur, mais son contrôleur ne met pas à jour la base. |
| Comptes de démonstration | Local uniquement | Le seed contient des mots de passe fixes pour les comptes de test; ne pas les réutiliser en production. |
| Tests automatisés des parcours | Non configurés | Les vérifications manuelles effectuées sont consignées dans la wiki d'avancement. |