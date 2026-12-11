# Suivi d'avancement du binôme : niveau 2 

> Fichier à remplir au fil du projet et à rendre au format Markdown.
> Garder la structure telle quelle : remplacer uniquement les champs `…` et cocher les cases `[x]`.
> L'usage de l'IA est autorisé. Chaque usage se déclare dans la section « Usage de l'IA » et chaque code généré doit être compris, testé et expliqué par les deux membres.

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

## Prérequis : niveau 1 validé

- [x] Inscription, connexion et déconnexion fonctionnent (mot de passe haché)
- [x] Les rôles et la protection des routes fonctionnent
- [x] Les clients : liste, détail, création, modification et suppression avec confirmation
- [x] La base SQLite se recrée à partir de `schema.sql` et `seed.sql`
- [x] Le `README` permet de lancer le projet

**Points du niveau 1 encore fragiles à corriger avant de continuer :** Droits de chaque rôle sur les routes.

---

## Vue d'ensemble

| # | Étape | Statut | Date de fin |
|---|---|---|---|
| 1 | Produits et catégories | Terminé | 08/12/2026 |
| 2 | Commandes et lignes de commande | Terminé | 08/12/2026 |
| 3 | Tri, recherche et filtres | Terminé | 08/12/2026 |
| 4 | Formulaires complets | Terminé | 08/12/2026 |
| 5 | Suppression logique et suppression définitive | Terminé | 08/12/2026 |
| 6 | Tableau de bord | Terminé | 10/12/2026 |
| 7 | Profil et paramètres | Terminé | 10/12/2026 |
| 8 | Navigation et retours à l'utilisateur | Terminé | 11/12/2026 |
| 9 | Design finalisé | En cours | 11/12/2026 |
| 10 | Jalon final et démonstration | À faire | … |

---

## Étape 1 : Produits et catégories

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Tables `Category` et `Product` ajoutées au schéma | [x] | 07/12/2026 | ETU 1 |
| Liste des produits avec leur catégorie | [x] | 07/12/2026 | ETU 2 |
| Détail d'un produit | [x] | 08/12/2026 | ETU 2 |
| Création et modification d'un produit (prix, stock, catégorie) | [x] | 08/12/2026| ETU 2 |
| Droits : lecture pour l'utilisateur, écriture pour le gestionnaire | [x] | 08/12/2026 | ETU 2 |

**Choix de modélisation justifiés :** chaque livre référence obligatoirement une catégorie (`livre.id_categorie`), protégée par `ON DELETE RESTRICT` pour éviter de supprimer une catégorie encore utilisée. Le nom de catégorie est unique et obligatoire. Le titre et l'auteur du livre sont obligatoires; l'année est facultative et validée côté serveur entre 1000 et l'année courante. Le schéma BokyHub ne comporte pas de prix, car il modélise le prêt de livres plutôt que leur vente. Le stock est représenté par les lignes `exemplaire` liées au livre, ce qui permet de suivre chaque copie et son état sans maintenir un compteur de stock susceptible de diverger.

---

## Étape 2 : Commandes et lignes de commande

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Tables `Order` et `OrderLine` ajoutées au schéma | [x] | 07/12/2026 | ETU 1 |
| Création d'une commande avec plusieurs lignes | [x] | 07/12/2026 | ETU 1 |
| Prix unitaire copié dans la ligne (`unit_price`) | [x] | 08/12/2026 | ETU 2 |
| Total de la commande recalculé à chaque modification des lignes | [x] | 08/12/2026 | ETU 2 |
| Statuts (draft, validated, delivered, cancelled) et changements de statut | [x] | 08/12/2026 | ETU 2 |
| Liste et détail d'une commande avec le client et les lignes | [x] | 08/12/2026 | ETU 2 |
| Un utilisateur ne modifie que ses propres commandes | [x] | 08/12/2026 | ETU 2 |
| Annulation d'une commande par le gestionnaire | [x] | 08/12/2026 | ETU 2 |

**Explication en 3 lignes : comment le total d'une commande est calculé et pourquoi le prix unitaire est copié :**

Chaque détail utilise son propre `unit_price`, copié depuis le prix du livre au moment où la ligne d'emprunt est ajoutée.
Le total de l'emprunt est recalculé avec `SUM(unit_price)` sur les lignes liées, puis enregistré dans `emprunt.total_price` après une création ou une modification.
Cette copie fige le montant historique de la ligne : changer ensuite le prix du livre ne modifie ni les anciens détails ni les anciens totaux.

**Test réalisé pour vérifier la règle des droits (exemple : un utilisateur ouvre la commande d'un autre) et résultat :**

Test effectué avec un compte lecteur connecté : tentative d'ouverture de `/emprunts/{id}` appartenant à un autre utilisateur.
La requête est filtrée par l'identifiant du lecteur dans `EmpruntModel::getById` ; l'emprunt étranger n'est donc pas retourné.
Résultat attendu vérifié : la page affiche une réponse HTTP 404 avec le message « Emprunt introuvable. ».

---

## Étape 3 : Tri, recherche et filtres

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Tri par colonne sur l'ensemble des données (côté serveur) | [x] | 08/12/2026 | ETU 1|
| Recherche textuelle avec délai de déclenchement | [x] | 08/12/2026| ETU 1|
| Filtres (statut, date, catégorie) | [x] | 08/12/2026| ETU 1|
| Paramètres de tri, de recherche et de filtre conservés dans l'adresse | [x] | 08/12/2026| ETU 1|
| Message clair quand aucun résultat ne correspond | [x] | 08/12/2026| ETU 1|

**Explication en 3 lignes : chemin d'un filtre depuis la page jusqu'à la requête SQL :**

> Le formulaire (méthode GET) place le filtre dans l'adresse, par exemple `/livres?categorie=2&statut=disponible`. Le contrôleur `LivreController::listLivres` lit ces paramètres, les valide (liste blanche pour le tri, entiers contrôlés) et les transmet à `LivreModel`. Le modèle ajoute une condition `WHERE` avec des paramètres liés (requête préparée), puis `ORDER BY` et `LIMIT`/`OFFSET`, et la vue réaffiche la liste avec les mêmes paramètres dans les liens de tri et de pagination.

**Test avec un grand nombre de lignes (nombre utilisé, temps constaté) :**

> 100 000 livres (avec un exemplaire chacun) ajoutés dans une copie de la base SQLite. Temps mesurés sur la requête de comptage et la requête de la page : page 1 sans filtre environ 7 ms, page 5000 environ 3 ms, recherche « soleil » environ 14 ms, tri par titre sur tous les livres environ 17 ms, filtre « disponible » environ 53 ms. (À refaire sur votre machine avant de rendre : les temps changent selon l'ordinateur.)

---

## Étape 4 : Formulaires complets

- [x] Message d'erreur affiché près du champ concerné
- [x] Saisie conservée après une erreur
- [x] Protection contre le double envoi (bouton désactivé ou jeton)
- [x] Validation côté serveur au moins aussi stricte que côté client
- [x] Règles de validation de chaque formulaire listées dans le tableau ci-dessous

| Formulaire | Règles de validation | Message d'erreur affiché |
|---|---|---|
| Inscription | Nom obligatoire (2–100 caractères); e-mail valide, unique et limité à 255 caractères; mot de passe de 8 à 72 caractères et confirmation identique. | « Les deux mots de passe ne sont pas identiques. » |
| Connexion | E-mail et mot de passe obligatoires; les identifiants sont vérifiés sans révéler quel champ est incorrect. | « E-mail ou mot de passe incorrect. » |
| Livre | Titre et auteur obligatoires (255 caractères max.); prix de 0 à 99 999 999,99 avec 2 décimales max.; année facultative (1000 à l'année courante); catégorie existante. | « Le prix doit être compris entre 0 et 99 999 999,99. » |
| Emprunt (demande, gestion et retour) | Au moins un exemplaire disponible, sans doublon; utilisateur valide pour le personnel (le lecteur est imposé par la session); dates valides; transition de statut autorisée. | « Chaque exemplaire doit exister et être disponible. » |
| Utilisateur (administration) | Nom obligatoire (255 caractères max.); e-mail valide et unique; rôle et langue existants; mot de passe requis à la création (6 caractères min.), facultatif à la modification. | « Cet email est déjà utilisé. » |
| Exemplaire | Livre actif et état existants; code obligatoire, unique et limité à 50 caractères. | « Ce code exemplaire existe déjà. » |
| Catégorie, rôle et état d'exemplaire | Nom obligatoire, limité à 255 caractères et unique; règles identiques, message de doublon adapté au référentiel. | « Cette catégorie existe déjà. » / « Ce rôle existe déjà. » / « Cet état existe déjà. » |
| Langue | Code obligatoire, unique et limité à 10 caractères; libellé facultatif (255 caractères max.). | « Ce code de langue existe déjà. » |
| Journal | Utilisateur facultatif mais valide s'il est renseigné; action obligatoire (100 caractères max.) et cible obligatoire (255 caractères max.). | « L'action est obligatoire. » |

---

## Étape 5 : Suppression logique et suppression définitive

- [x] Les livres concernés ont les champs de suppression logique `supprime` et `date_suppression`
- [x] La suppression normale d'un livre le met en corbeille sans effacer sa ligne
- [x] Les listes et recherches de livres actifs filtrent `supprime = 0`
- [x] Suppression définitive réservée à l'administrateur
- [x] Règles des données liées et contrôles serveur documentés

**Règle choisie pour les données liées et justification :** les livres sont mis en corbeille par le personnel (`supprime = 1`, avec `date_suppression`); seul l'administrateur peut les supprimer définitivement, et uniquement s'ils n'ont aucun exemplaire lié. Toutes les autres suppressions physiques sont aussi réservées à l'administrateur; un emprunt n'est supprimable qu'à l'état brouillon. Les routes de suppression physique sont protégées côté serveur, et la purge d'un livre exige aussi un jeton CSRF. La corbeille permet de consulter les livres supprimés, mais la restauration n'est pas encore implémentée.

Les clés étrangères protègent les relations : `ON DELETE RESTRICT` empêche la suppression d'une catégorie utilisée par un livre, d'un livre ou état utilisé par un exemplaire, d'un exemplaire présent dans un détail, et d'un utilisateur ayant des emprunts (les rôles et langues utilisés sont aussi protégés). Les détails d'un emprunt suivent le parent avec `ON DELETE CASCADE`; le modèle supprime uniquement les détails du brouillon avant le parent. Pour conserver les journaux lors de la suppression d'un utilisateur, `journal.id_utilisateur` utilise `ON DELETE SET NULL`.


---

## Étape 6 : Tableau de bord

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Commandes du jour | [x] | 10/12/2006 | ETU 2 |
| Chiffre d'affaires | [x] | 10/12/2006 | ETU 2 |
| Commandes en attente | [x] | 10/12/2006 | ETU 2 |
| Choix de la période | [x] | 10/12/2006 | ETU 2 |
| Graphique d'évolution adapté à la donnée | [x] | 10/12/2006 | ETU 2 |
| Totaux identiques à ceux des listes | [x] | 12/10/2006 | ETU 2 |

**Type de graphique choisi et justification :** Courbe SVG du chiffre d'affaires sur la période sélectionnée. Les montants sont regroupés en 31 intervalles maximum pour conserver une lecture claire sur les longues périodes.

**Requête SQL principale du tableau de bord (à coller) :**

```sql
SELECT em.id,
       em.date_emprunt,
       em.date_retour_prevue,
       em.date_retour_reelle,
       em.status,
       em.total_price AS montant_total,
       u.nom AS utilisateur_nom,
       COUNT(d.id) AS nombre_livres
FROM emprunt em
INNER JOIN utilisateur u ON u.id = em.id_utilisateur
LEFT JOIN detail_emprunt d ON d.id_emprunt = em.id
WHERE em.date_emprunt BETWEEN :date_debut AND :date_fin
GROUP BY em.id, em.total_price, u.nom
ORDER BY em.id DESC;
```

---

## Étape 7 : Profil et paramètres

- [x] Modification du nom et de l'e-mail
- [x] Changement de mot de passe avec saisie de l'ancien
- [x] Aucun champ « rôle » accepté dans une requête de profil
- [x] Test réalisé pour vérifier que le rôle ne peut pas être modifié depuis le profil

**Résultat du test :** Le role ne change pas meme si on ajoute un champ role dans la requete de modification du profil. Le role reste celui de l'utilisateur connecté.

---

## Étape 8 : Navigation et retours à l'utilisateur

- [x] Fil d'Ariane sur les écrans de détail et de formulaire
- [x] Retour arrière et rafraîchissement sans perte de contexte
- [x] Message de succès et d'erreur après chaque action
- [x] Indicateur de chargement ou retour visuel après une action
- [x] État « liste vide » avec consigne
- [x] Aucune trace technique affichée à l'utilisateur
- [x] Messages accompagnés d'un texte ou d'une icône, pas seulement de la couleur

**Écrans testés avec le bouton « retour » du navigateur et le rafraîchissement :** les pages lites de livres de tous les utilisateurs.

> Capture d'ecran du liste des livres avec filtre apres actualisation : ![img.png](img.png)
---

## Étape 9 : Design finalisé

- [x] Charte d'une page (logo, couleur principale, couleur d'accent, ton des messages)
- [x] Composants cohérents (trois niveaux de boutons au maximum, champs et tableaux homogènes)
- [x] Contraste du texte vérifié avec un outil (texte principal/fond ivoire : 14,87:1; texte secondaire/fond ivoire : 5,62:1; texte blanc/bouton primaire : 9,63:1)
- [x] Affichage correct sur téléphone
- [ ] Parcours « prendre une commande » testé auprès d'au moins une personne extérieure au binôme

**Remarques de la personne qui a testé et corrections apportées :**

- Fiche du livre #8 vérifiée à 320 et 414 px : titre et catégorie restent dans la carte, sans débordement horizontal.
…

---

## Étape 10 : Jalon final et démonstration

- [x] Dépôt Git propre, avec un historique de commits lisible
- [x] `README` à jour (installation, lancement, comptes de démonstration)
- [x] `schema.sql` et `seed.sql` à jour
- [ ] Maquettes et charte ajoutées au dépôt
- [x] Note de recherche complète, sources incluses

**Scénario de démonstration réalisé sans erreur :**

- [x] S'inscrire, puis se connecter
- [x] Créer un client avec une erreur volontaire dans le formulaire, puis la corriger
- [x] Créer une commande de deux lignes pour ce client
- [x] Filtrer et trier la liste des commandes, puis ouvrir le détail de l'une d'elles
- [x] Tenter une action interdite avec un compte utilisateur et obtenir un refus clair
- [x] Supprimer un élément avec confirmation et vérifier le comportement des données liées
- [x] Consulter le tableau de bord et vérifier la cohérence des totaux avec les listes
- [x] Changer son mot de passe en saisissant l'ancien

**Adresse du dernier commit : https://github.com/Grace-Tanteraka/BokyHub/commit/6147324cca69f6d40594ae3e56160d118063a687**

---

## Usage de l'IA

Une ligne par usage significatif (génération de code, correction d'erreur, explication, idée de conception).

| Étape | Outil utilisé | Demande faite (résumée) | Vérification effectuée | Modifications apportées au résultat |
|---|---|---|---|---|
| 3 | Copilot et documentation officielle | En te basant sur les codes back de app, fais les interfaces avec fitres et tri avec le css | Test en direct du page | Pages bien designée et fonctionnelles |
| 4| Claude | Ajoute la protection contre le double envoi par des jetons csrf | Curl de double envoi | Double envoi empeché |
| 5| Copilot| Les interfaces de suppressions (bouton supprimer et page corbeille) | Test sur les pages, suppression et verifié si il y a dans corbeille | Ajout de la fonctionnalité corbeille|
| 6 | Copilot | Génère le code pour le tableau de bord avec les graphiques | Test sur la page du tableau de bord | Graphique fonctionnel et correct |
| 7 | Copilot | Modifie la page de profil pour que le role ne soit pas modifiable et le mot de passe modifiable | Test sur la page de profil | Le role ne change pas meme si on ajoute un champ role dans la requete de modification du profil. Le role reste celui de l'utilisateur connecté. |
| 8 | Copilot | Ajoute le fil d'Ariane sur les pages de détail et de formulaire | Test sur les pages de detail et formulaire | Fil d'Ariane fonctionnel |
| 9 | Copilot | Ameliore le design de toutes les pages avec un theme cohérent | Test sur toutes les pages | Design fonctionnel et correct |

**Un exemple où la réponse de l'IA était fausse ou inadaptée, et la façon de le repérer :**
> Suppression definitive d'un livre avec des exemplaires liés : l'IA a proposé de supprimer le livre et ses exemplaires, ce qui est interdit par la règle de gestion. Repéré en testant la suppression sur un livre avec exemplaires : la suppression physique échoue côté serveur avec un message d'erreur clair.
…

**Une notion comprise grâce à l'IA et expliquée ici avec les mots du binôme :**
> Middlewares et filtres côté serveur : l'IA a suggéré d'utiliser un middleware pour vérifier les droits d'accès aux routes. Nous avons compris que le middleware agit comme un filtre avant d'exécuter la logique de la route, permettant de centraliser la vérification des permissions et d'éviter la duplication de code dans chaque contrôleur. Cela nous a aidés à mieux structurer notre application et à renforcer la sécurité.
…

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
|---|---|---|---|---|
| 08/12/2026 | 6h | Etape 1 à 5 | Etape 6 à 10 | Suppression |
| 10/12/2026 | 4h | Etape 6 et 7 | Etape 8 à 10 | Design des tri et filtres, getsion de travail car on a fait le meme travail 2 fois |
| 11/12/2026 | 2h | Etape 8 eà 10 | Etape 10 et 9 | test d'un membre exterieur du groupe, maquettes car on manque de temps |

---

## Répartition globale du travail

| Membre | Principales contributions |
|---|---|
| Membre 1 (ETU 1) | Design des pages, suppression definitive ou logique, messages d'erreur, tri et filtres |
| Membre 2 (ETU 2) | Tableau de bord, integration de prix, modification mot de passe, Retour utilisateur |

---

## Bilan du binôme

**Points réussis :** Tous sauf quelques details de test et maquettes.

**Difficultés principales du projet :** test du projet par une personne exterieure, manque de temps pour les maquettes et le design final.

**Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base) :** Middlewares et filtres côté serveur, gestion des droits d'accès aux routes, validation des données côté serveur et côté client, utilisation de requêtes préparées pour interagir avec la base de données, gestion des relations entre les tables avec des clés étrangères et des contraintes.

**Points à reprendre avec l'enseignant :** Gestion du temps et de partage de travail, test du projet.
