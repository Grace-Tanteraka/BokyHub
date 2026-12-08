# Suivi d'avancement du binôme

> Fichier à remplir au fil du projet et à rendre au format Markdown.
> Garder la structure telle quelle : remplacer uniquement les champs `…` et cocher les cases `[x]`.

## Identité du binôme

| Champ | Valeur |
|---|---|
| Membre 1 (nom, prénom) | Ju4n-tamby|
| ETU 1 (numéro étudiant du membre 1) | 4094 |
| Membre 2 (nom, prénom) | Grace-Tanteraka |
| ETU 2 (numéro étudiant du membre 2) | 4178 |
| Contexte choisi (gargote, papeterie, autre) | bibliotheque|
| Nom du projet | BokyHub |
| Adresse du dépôt Git | https://github.com/Grace-Tanteraka/BokyHub.git |

**Légende des statuts :** `À faire` · `En cours` · `Terminé` · `Bloqué`

---

## Vue d'ensemble

| # | Étape | Statut | Date de fin |
|---|---|---|---|
| 1 | Organisation du binôme | Terminé | 07/12/2026 |
| 2 | Environnement installé | Terminé | 07/12/2026 |
| 3 | Premier « Hello » avec Flight | Terminé | 07/12/2026 |
| 4 | Cahier des charges lu et note de recherche commencée | Terminé | 07/12/2026 |
| 5 | Modèle de données et base SQLite | Terminé | 07/12/2026 |
| 6 | Première entité de bout en bout (clients) | Terminé | 08/12/2026 |
| 7 | Authentification et rôles | Terminé | 07/12/2026 |
| 8 | Maquettes et retours visuels | Terminé | 08/12/2026 |
| 9 | Jalon de fin de séance | En cours | … |

---

## Étape 1 : Organisation du binôme

- [x] Contexte et nom du projet choisis
- [x] Dépôt Git partagé créé, les deux membres y ont accès
- [x] `.gitignore` en place (au minimum `vendor/`)
- [x] Règles de travail écrites (branches, messages de commit)

**Répartition du travail pour cette étape :** Ensemble, les deux membres ont participé à la rédaction des règles de travail et à la création du dépôt Git.

**Difficultés rencontrées :** Accord sur le nom du projet et le contexte choisi, mais nous avons trouvé un accord commun après discussion.

---

## Étape 2 : Environnement

- [x] PHP installé (version : 8.3.6)
- [x] Composer installé (version : 2.9.5)
- [x] Extension `pdo_sqlite` présente (vérifiée avec `php -m`)
- [x] Environnement identique ou comparable chez les deux membres

**Difficultés rencontrées et solutions trouvées :** Aucune

---

## Étape 3 : Premier « Hello » avec Flight

- [x] FlightPHP installé
- [x] Une première route répond dans le navigateur
- [x] Choix de départ : ~~minimal~~ / squelette (barrer la mention inutile)
- [x] Le rôle de chaque dossier ou fichier principal est compris

**Explication, en 3 lignes, du chemin parcouru par une requête (navigateur, route, réponse) :**
1. Le navigateur envoie une requête HTTP à l'URL de la route.
2. FlightPHP intercepte la requête et appelle la fonction correspondante (si il y a une fonction appelée).
3. La fonction renvoie une réponse qui est affichée dans le navigateur.

---

## Étape 4 : Cahier des charges et note de recherche

- [x] Cahier des charges lu par les deux membres
- [x] Rôles et droits de chaque rôle définis (tableau ci-dessous)
- [x] Réponses aux pistes de recherche commencées

**Droits par rôle :**

| Action | Visiteur | Utilisateur | Gestionnaire | Administrateur |
|---|---|---|---|---|
| S'inscrire, se connecter |Oui|Non(déjà connecté) |Non|Non|
| Mot de passe oublié |Oui|Oui|Oui|Oui|
| Se déconnecter |Non|Oui|Oui|Oui|
| Voir la liste des livres (recherche, tri, filtres) |Oui|Oui|Oui|Oui|
| Voir le détail d'un livre et l'état des exemplaires |Oui|Oui|Oui|Oui|
| Voir l'historique des emprunts d'un livre |Non|Non|Oui|Oui|
| Ajouter ou modifier un livre |Non|Non|Oui|Oui|
| Supprimer un livre (suppression logique) |Non|Non|Oui|Oui|
| Restaurer un livre depuis la corbeille |Non|Non|Oui|Oui|
| Suppression définitive d'un livre |Non|Non|Non|Oui|
| Gérer les catégories |Non|Non|Non|Oui|
| Créer un emprunt |Non|Non|Oui|Oui|
| Enregistrer un retour |Non|Non|Oui|Oui|
| Voir ses propres emprunts |Non|Oui|Oui|Oui|
| Voir tous les emprunts |Non|Non|Oui|Oui|
| Tableau de bord |Non|Non|Oui|Oui|
| Gérer les utilisateurs (liste, changement de rôle, blocage) |Non|Non|Non|Oui|
| Modifier son profil et ses préférences |Non|Oui|Oui|Oui|
| Changer son mot de passe (ancien mot de passe exigé) |Non|Oui|Oui|Oui|
| Voir le journal des suppressions |Non|Non|Non|Oui|


**Pistes de recherche traitées :**

| Piste | Réponse en 3 à 5 lignes | Source consultée |
|---|---|---|
| 1. Pourquoi ne jamais stocker un mot de passe en clair ? | Si la base de données est volée ou consultée par une personne malveillante, tous les mots de passe sont directement lisibles. Comme beaucoup de gens utilisent le même mot de passe ailleurs, le problème dépasse l'application. On stocke donc seulement un hachage avec `password_hash`, qu'on ne peut pas inverser. À la connexion, on compare avec `password_verify`. | Connaissance générale |
| 2. Masquer un bouton suffit-il à protéger une action ? | Non, masquer un bouton ne change que l'affichage. Un utilisateur peut taper l'adresse à la main ou envoyer la requête directement, sans passer par l'interface. La vraie protection est la vérification du rôle côté serveur sur chaque route. Ce rôle doit venir de la session, jamais du client. | Cours |
| 3. Que voit un visiteur qui tape une adresse inexistante ? | Sans gestion, il voit une erreur technique ou une page blanche, ce qui le perd. Il faut une page 404 personnalisée avec un message clair. Cette page garde le menu et propose un lien vers l'accueil. Ainsi l'utilisateur sait où il est et peut repartir. | Cours |
| 4. Que se passe-t-il avec 100 000 lignes à afficher ? | Charger toutes les lignes rend la page très lente et peut faire planter le navigateur ou le serveur. On utilise la pagination avec `LIMIT` et `OFFSET` pour n'afficher que 10 lignes par page. Le tri, la recherche et les filtres sont faits dans la requête SQL (`ORDER BY`, `WHERE`), pas seulement sur la page courante. | Documentation SQLite |
| 5. Quelles données liées afficher sans ralentir la page ? | On affiche l'essentiel : les informations du livre, ses exemplaires et leur état, et les derniers emprunts seulement. On récupère ces données liées avec une jointure (`JOIN`) en une seule requête. Cela évite le problème N+1, où l'on fait une requête par exemplaire. L'historique complet peut être chargé à part, par page. | Documentation SQLite |
| 6. Qui valide en dernier : le client ou le serveur ? | C'est le serveur qui valide en dernier. La validation côté client (navigateur) sert au confort, mais on peut la contourner facilement. Le serveur revérifie chaque champ (obligatoire, type, format, règles métier) avant d'enregistrer. Il renvoie ensuite des messages d'erreur précis pour chaque champ. | Cours |
| 7. Faut-il vraiment effacer la ligne en base ? | Pas toujours. Une suppression logique (colonne « supprimé » et date) garde la ligne, permet de restaurer et conserve l'historique des emprunts. La suppression définitive est réservée à l'administrateur, et seulement s'il n'y a pas de données liées. Les clés étrangères de SQLite (`PRAGMA foreign_keys = ON`) évitent les données orphelines. | Documentation SQLite |
| 8. Quels trois chiffres le directeur veut-il voir en premier ? | Pour une bibliothèque : le nombre de livres disponibles, le nombre d'emprunts en cours et le nombre d'emprunts en retard. Ces trois chiffres répondent aux questions principales du métier. Ils se calculent avec de simples requêtes `COUNT`. Ils doivent suivre les mêmes règles de calcul que les listes, pour que les totaux soient identiques. | Connaissance générale |
| 9. Quelles modifications exigent de retaper le mot de passe ? | Les modifications qui touchent la sécurité du compte : le changement de mot de passe et le changement d'e-mail. Cela empêche une personne qui profite d'une session ouverte de prendre le contrôle du compte. Les préférences comme la langue ou les notifications n'ont pas besoin de cette vérification. Le rôle ne doit jamais être modifiable depuis le profil. | Connaissance générale |
| 10. Comment l'utilisateur sait-il qu'une action a réussi ? | Grâce à un message de succès clair, par exemple « Livre ajouté », affiché après l'action. En cas de problème, un message d'erreur compréhensible explique ce qui ne va pas. Pour les actions longues, un indicateur de chargement montre que l'application travaille. On utilise un message flash en session, et on ajoute une icône et un texte pour ne pas dépendre de la couleur seule. | Cours |


---

## Étape 5 : Modèle de données et base SQLite

- [x] Attributs, types, clés et contraintes définis pour chaque entité
- [x] Schéma du modèle dessiné (image ou fichier ajouté au dépôt)
- [x] Fichier `schema.sql` écrit
- [x] Fichier `seed.sql` avec des données de démonstration
- [x] Base SQLite créée à partir des scripts
- [x] Connexion PDO fonctionnelle

**Entités retenues et choix importants (clés, contraintes, suppression logique ou non) :**

| Entité | Attributs | Clés et contraintes |
|---|---|---|
| role | id, nom | PK id ; nom UNIQUE, NOT NULL |
| langue | id, code, libelle | PK id ; code UNIQUE, NOT NULL |
| etat_exemplaire | id, nom | PK id ; nom UNIQUE, NOT NULL |
| utilisateur | id, nom, email, mot_de_passe, id_role, id_langue, notifications, actif, tentatives_echec, bloque_jusqua, token_reset, token_expire, date_creation | PK id ; email UNIQUE ; FK id_role vers role ; FK id_langue vers langue ; NOT NULL sur les champs obligatoires ; valeurs par défaut sur notifications (1), actif (1), tentatives_echec (0) |
| categorie | id, nom | PK id ; nom UNIQUE, NOT NULL |
| livre | id, titre, auteur, annee, id_categorie, supprime, date_suppression | PK id ; FK id_categorie vers categorie ; supprime INTEGER par défaut 0 |
| exemplaire | id, id_livre, code, id_etat | PK id ; code UNIQUE ; FK id_livre vers livre ; FK id_etat vers etat_exemplaire |
| emprunt | id, id_exemplaire, id_utilisateur, date_emprunt, date_retour_prevue, date_retour_reelle | PK id ; FK id_exemplaire vers exemplaire ; FK id_utilisateur vers utilisateur ; date_retour_reelle NULL tant que le livre n'est pas rendu |
| journal | id, id_utilisateur, action, cible, date_action | PK id ; FK id_utilisateur vers utilisateur (NULL autorisé) |

**Relations**
- role 1 — N utilisateur ; langue 1 — N utilisateur
- categorie 1 — N livre ; livre 1 — N exemplaire
- etat_exemplaire 1 — N exemplaire
- exemplaire 1 — N emprunt ; utilisateur 1 — N emprunt
- utilisateur 1 — N journal

**Choix importants**
- **Pas de `CHECK`** : les valeurs fixes (rôle, langue, état d'un exemplaire) sont dans des tables de référence, reliées par clé étrangère. Les règles simples (année du livre, date de retour après la date d'emprunt, valeurs 0 ou 1) sont vérifiées par la validation côté serveur.
- **Mot de passe** : stocké uniquement sous forme de hachage (`password_hash`).
- **Suppression logique des livres** : colonne `supprime` et `date_suppression`, ce qui permet la corbeille et la restauration. La suppression définitive est réservée à l'administrateur et refusée si le livre a des emprunts.
- **Clés étrangères en `ON DELETE RESTRICT`** : on ne peut pas supprimer une donnée qui est encore utilisée, ce qui évite les orphelins et les cascades mal maîtrisées. Seule la clé `journal.id_utilisateur` utilise `ON DELETE SET NULL`, pour conserver la trace des actions.
- **Pas de colonne « statut » pour l'emprunt** : un emprunt est en cours si `date_retour_reelle` est NULL, et en retard si en plus `date_retour_prevue` est dépassée.
- **Dates** en `TEXT` au format `AAAA-MM-JJ` (SQLite n'a pas de type date).
- **Index prévus** : `livre(titre)`, `livre(id_categorie)`, `emprunt(id_utilisateur)`, `emprunt(date_retour_prevue)`, pour la recherche, les filtres et le tableau de bord.
- **`PRAGMA foreign_keys = ON`** à chaque connexion PDO, car SQLite ignore les clés étrangères par défaut.


**Difficultés rencontrées :** On ne se rappelait pas bien comment demarrer une connexion pdo en flight.

---

## Étape 6 : Première entité de bout en bout (clients)

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Liste | [x] | 12/07/2026 | ETU2 |
| Pagination | [x] | 12/07/2026 | ETU2 |
| Détail | [x] | 12/08/2026 | ETU2 |
| Page 404 pour un identifiant inexistant | [x] | 12/08/2026 | ETU2 |
| Formulaire de création avec validation côté serveur | [x] | 12/08/2026 | ETU2 |
| Modification | [x] | 12/08/2026 | ETU2 |
| Suppression avec confirmation | [x] | 12/08/2026 | ETU2 |

**Choix techniques justifiés (organisation du code, gestion des erreurs, validation) :**

- Organisation du code (architecture MVC) :

    - Modèles (app/models/) : encapsulent l'accès à la base de données via PDO avec des requêtes préparées (bindValue) pour prévenir les injections SQL, ainsi que la logique métier et la validation des données.
    - Contrôleurs (app/controllers/) : restent légers ; ils récupèrent les paramètres de la requête, appellent le modèle correspondant et choisissent la vue à rendre ou la redirection à effectuer (PRG / Post-Redirect-Get après création, modification ou suppression).
    - Vues (app/views/) : organisées par entité (list.php, detail.php, form.php, delete.php), avec échappement systématique des sorties (htmlspecialchars(..., ENT_QUOTES, 'UTF-8')) contre les failles XSS.
    - Routage (app/config/routes.php) : les routes statiques (/creer) sont déclarées avant les routes paramétrées (/@id) afin d'éviter que le mot-clé creer ne soit interprété comme un identifiant. Les actions de mutation (création, modification, suppression) utilisent exclusivement la méthode POST.

- Gestion des erreurs :

    - Ressource introuvable (HTTP 404) : chaque contrôleur s'appuie sur une méthode findOr404() qui valide d'abord que l'ID est un entier positif (FILTER_VALIDATE_INT avec min_range => 1), puis vérifie l'existence en base avant de rendre la vue errors/404.
    - Erreurs de saisie (HTTP 422) : en cas d'échec de validation lors d'un POST, le contrôleur renvoie un statut 422 et réaffiche le formulaire avec les messages d'erreur et les valeurs saisies conservées.

- Validation :

    - Centralisation dans les modèles (validateInput()) : les règles de validation sont placées dans les modèles plutôt que dans les contrôleurs afin de respecter la séparation des responsabilités et de rendre la validation réutilisable.
    - Contrôles effectués : vérification des champs obligatoires après trim(), contrôle des longueurs maximales (ex. 255 caractères, 50 pour le code exemplaire, 10 pour le code langue), format d'email (FILTER_VALIDATE_EMAIL), unicité en base (en excluant l'enregistrement courant lors d'une modification) et existence des clés étrangères (id_role, id_langue, id_livre, id_etat, id_exemplaire, id_utilisateur).

---

## Étape 7 : Authentification et rôles

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Inscription | [x] | 07/12/2026 | ETU 1 |
| Connexion avec mot de passe haché | [x] | 07/12/2026 | ETU 1 |
| Déconnexion | [x] | 07/12/2026 | ETU 1 |
| Protection des pages selon le rôle | [x] | 07/12/2026 | ETU 1|
| Contrôle des droits sur chaque route | [x] | 07/12/2026| ETU 1 |

**Test de sécurité réalisé (exemple : changer l'identifiant dans l'adresse) et résultat :**

| Test | Compte | Action | Résultat |
|---|---|---|---|
| Accès sans connexion | Non connecté | Taper `/profil`, `/tableau-de-bord`, `/utilisateurs` | Redirection vers `/connexion` avec message |
| Lecteur sur page du personnel | `rakoto@bokyhub.mg` | Taper `/tableau-de-bord`, `/utilisateurs` | Page 403 « Accès refusé » |
| Lecteur sur ses pages | `rakoto@bokyhub.mg` | Ouvrir `/profil`, `/emprunts` | Accès autorisé |
| Bibliothécaire sur page admin | `rasoa@bokyhub.mg` | Taper `/utilisateurs` | Page 403 |
| Bibliothécaire sur ses pages | `rasoa@bokyhub.mg` | Ouvrir `/tableau-de-bord`, `/corbeille` | Accès autorisé |
| Admin sur ses pages | `admin@bokyhub.mg` | Ouvrir `/utilisateurs`, `/tableau-de-bord` | Accès autorisé |
| Rôle envoyé par le client | Visiteur | Ajouter un champ `id_role=3` au formulaire d'inscription (outils du navigateur) | Champ ignoré, compte créé avec le rôle lecteur (vérifié dans `bokyhub.db`) |
| Déconnexion par lien | Connecté | Taper `/deconnexion` dans la barre d'adresse (GET) | Erreur 405. Seul le bouton, en POST avec jeton CSRF, déconnecte |
| Message de connexion unique | Visiteur | Tester un e-mail inconnu, puis un mauvais mot de passe | Même message dans les deux cas |
| Blocage après échecs | `rakoto@bokyhub.mg` | 5 échecs consécutifs, puis le bon mot de passe | Connexion refusée pendant 15 minutes |
| Traçabilité | Admin | Consulter la table `journal` après les accès refusés | Une ligne `acces_refuse` avec la route demandée pour chaque 403 |


---

## Étape 8 : Maquettes et retours visuels

- [x] Croquis ou maquettes des écrans principaux ajoutés au dépôt (wiki/bokyhub.fig && bokyhub.pdf)
- [x] Messages de succès et d'erreur présents
- [x] État « liste vide » présent
- [x] Indicateur de chargement ou retour après une action

**Décisions de design prises (couleurs, polices, composants) :** palette claire avec vert bibliothèque (`#1E4D3B`), fond ivoire (`#FAF8F5`) et accent ambre (`#C87D28`); titres en Fraunces, texte en Plus Jakarta Sans; cartes sobres, formulaires lisibles, boutons contrastés, messages flash et états vides avec action claire.

---

## Étape 9 : Jalon de fin de séance

- [x] Dépôt Git propre, avec un historique de commits lisible
- [x] `README` expliquant comment installer et lancer le projet
- [x] Base SQLite créée par script
- [x] Liste des clients affichée depuis la base

**Adresse du dernier commit : …**
[https://github.com/Grace-Tanteraka/BokyHub/commit/16794dc1547107a045a1bf1f058202b4776b88cf](https://github.com/Grace-Tanteraka/BokyHub/commit/16794dc1547107a045a1bf1f058202b4776b88cf)
---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
|---|---:|---|---|---|
| 07/12/2026 | Environ 8 min | Rédaction des instructions d’installation et de lancement dans le [README.md](README.md) : prérequis, dépendances Composer, configuration et initialisation SQLite, démarrage du serveur. | Rien pour cette séance. Pour le projet : compléter les pages provisoires et prévoir des tests automatisés. | Aucun |

## Répartition globale du travail
| Membre | Principales contributions |
|---|---|
| Ju4n-tamby | Mise en place initiale de FlightPHP; schéma et données SQLite, script d’initialisation et connexion PDO; premières fonctionnalités d’authentification, de session et de gestion des rôles; page d’accueil, ajustements de styles et documentation. |
| Grace-Tanteraka | Modèles métier et singleton PDO; contrôleurs et vues CRUD pour les livres, utilisateurs, rôles, langues, journaux, exemplaires, états et emprunts; intégration des routes; styles, design system, maquettes et README de lancement. |


---

## Bilan du binôme

**Points réussis :** Style cohérent, validation côté serveur, sécurité des routes et des données, suppression logique, journalisation des actions, paginations.

**Difficultés principales du projet :** Gestion de temps, connexions internet.

**Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base) :** Middlewares, validation côté serveur, sécurité des routes et des données, suppression logique, journalisation des actions, pagination.

**Points à reprendre avec l'enseignant :** Middlewares.
