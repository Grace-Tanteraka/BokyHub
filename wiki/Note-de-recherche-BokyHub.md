# Note de recherche — BokyHub

Cette note rassemble les principes techniques étudiés pour concevoir et vérifier BokyHub. Les références renvoient à la documentation officielle ou à des organismes de référence; elles ont été consultées le 11 décembre 2026.

## 1. Pourquoi ne pas stocker les mots de passe en clair ?

Un mot de passe en clair serait immédiatement lisible si la base était divulguée. PHP fournit `password_hash()` pour produire un hachage avec un sel généré automatiquement, puis `password_verify()` pour comparer le mot de passe saisi au hachage sans stocker le mot de passe d'origine. Le projet utilise ces fonctions à l'inscription et à la connexion. [1][2]

## 2. Cacher un bouton protège-t-il une action ?

Non. L'interface peut cacher une action, mais un utilisateur peut appeler directement son URL ou envoyer une requête forgée. L'autorisation doit donc être vérifiée côté serveur pour chaque route protégée, en fonction de l'utilisateur authentifié et de son rôle. BokyHub applique les contrôles d'accès par middleware et distingue l'authentification de l'autorisation. [3]

## 3. À quoi servent les routes et contrôleurs FlightPHP ?

Une route associe une URL et une méthode HTTP à une fonction ou à une méthode de contrôleur. Ce routage permet de séparer la réception d'une requête (route), le traitement métier (contrôleur/modèle) et la réponse affichée (vue). BokyHub utilise des routes FlightPHP qui délèguent les opérations aux contrôleurs. [4]

## 4. Pourquoi valider les formulaires côté serveur ?

La validation du navigateur améliore le confort, mais elle peut être contournée en modifiant la requête. Le serveur doit revérifier les champs, leurs types, leurs formats et les règles métier avant d'écrire en base. Les erreurs peuvent ensuite être retournées près des champs concernés. [5]

## 5. Comment limiter les risques d'injection SQL ?

Les valeurs saisies ne doivent pas être concaténées directement dans une requête. Avec PDO, une requête préparée sépare le texte SQL des valeurs passées aux paramètres, que le pilote traite comme des données. Si une colonne ou un sens de tri doit être choisi dynamiquement, le choix doit venir d'une liste blanche, car un paramètre SQL ne remplace pas un identifiant de colonne. [6]

## 6. Comment garder une liste réactive avec beaucoup de lignes ?

La pagination doit être faite côté serveur : la requête ne renvoie que la page demandée avec `LIMIT` et `OFFSET`. La recherche et les filtres sont appliqués dans `WHERE`, et le tri dans `ORDER BY`, avant de limiter les résultats. Ainsi, trier une page ne revient pas à trier uniquement les quelques lignes déjà affichées. SQLite documente ces clauses dans la syntaxe de `SELECT`; les mesures de performance consignées dans le suivi sont des observations du projet et dépendent de la machine. [7]

## 7. Comment lire les informations liées sans multiplier les requêtes ?

Une jointure (`JOIN`) permet de récupérer dans une requête les colonnes d'entités reliées, par exemple un livre et sa catégorie ou un emprunt et son utilisateur. Cela évite de lancer une requête distincte pour chaque ligne affichée (problème N+1). Les listes BokyHub utilisent des jointures pour leurs données associées; un historique volumineux peut toutefois nécessiter sa propre pagination. [7]

## 8. Que garantit une clé étrangère lors d'une suppression ?

Une clé étrangère vérifie l'intégrité de la relation entre les lignes. Avec `ON DELETE RESTRICT`, SQLite refuse de supprimer un parent qui est encore référencé; cela évite de laisser des lignes orphelines. Les clés étrangères SQLite doivent être activées sur chaque connexion. Dans BokyHub, un livre actif est d'abord mis en corbeille; sa suppression définitive est réservée à l'administrateur et refusée tant que des exemplaires y sont liés. [8]

## 9. Pourquoi effectuer certaines suppressions dans une transaction ?

Une transaction regroupe plusieurs opérations pour qu'elles soient validées ensemble ou annulées en cas d'échec. C'est utile quand une suppression modifie plusieurs tables : par exemple, le modèle d'emprunt ne supprime que les brouillons et traite ses détails et l'emprunt dans une transaction afin d'éviter un état partiel. [9]

## 10. Comment calculer des indicateurs de tableau de bord cohérents ?

Les agrégats SQL comme `COUNT`, `SUM` et `AVG` calculent des indicateurs directement à partir des lignes concernées. Les conditions doivent être identiques à celles des listes métier : par exemple, seuls les livres actifs entrent dans le catalogue et les emprunts en cours sont déterminés par le statut et les dates applicables. Il faut confronter les résultats aux listes correspondantes pour vérifier que les chiffres affichés sont cohérents. [10]

## Sources

1. PHP, [`password_hash()`](https://www.php.net/manual/en/function.password-hash.php).
2. PHP, [`password_verify()`](https://www.php.net/manual/en/function.password-verify.php).
4. FlightPHP v3, [Routing](https://docs.flightphp.com/en/v3/learn/routing).
5. MDN, [Form validation](https://developer.mozilla.org/en-US/docs/Learn_web_development/Extensions/Forms/Form_validation).
6. PHP, [PDO prepared statements](https://www.php.net/manual/en/pdo.prepared-statements.php).
7. SQLite, [`SELECT`](https://www.sqlite.org/lang_select.html).
8. SQLite, [Foreign Key Support](https://www.sqlite.org/foreignkeys.html).
9. SQLite, [Transactions](https://www.sqlite.org/lang_transaction.html).
10. SQLite, [Built-in Aggregate Functions](https://www.sqlite.org/lang_aggfunc.html).
