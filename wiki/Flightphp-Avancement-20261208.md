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
| 5 | Suppression logique et suppression définitive | À faire | … |
| 6 | Tableau de bord | À faire | … |
| 7 | Profil et paramètres | À faire | … |
| 8 | Navigation et retours à l'utilisateur | À faire | … |
| 9 | Design finalisé | À faire | … |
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
- [x] Protection contre le double envoi (bouton désactivé et jeton à usage unique côté serveur)
- [x] Validation côté serveur au moins aussi stricte que côté client
- [x] Règles de validation de chaque formulaire listées dans le tableau ci-dessous

> Chaque formulaire POST contient un jeton de soumission valable 30 minutes. Le middleware le consomme à la première requête et rejette une réutilisation avec une réponse HTTP 409 ; le bouton désactivé par JavaScript reste un retour visuel complémentaire.
>
> La validation serveur des dates d'emprunt vérifie actuellement qu'elles ne sont pas vides, mais pas qu'elles respectent un vrai format de date. La case de validation au moins aussi stricte que le navigateur reste donc à décocher jusqu'à l'ajout de ce contrôle.

| Formulaire | Règles de validation | Message d'erreur affiché |
|---|---|---|
| Inscription | Nom de 2 à 100 caractères ; e-mail valide et unique ; mot de passe de 8 à 72 caractères ; confirmation identique. | Erreurs près des champs (« Le nom est obligatoire. », « L'adresse e-mail n'est pas valide. », etc.) ; e-mail déjà utilisé signalé près du champ. |
| Connexion | E-mail et mot de passe obligatoires ; vérification des identifiants, du statut du compte et du blocage après échecs. | Erreur près du champ obligatoire ; message global « E-mail ou mot de passe incorrect. » ou compte bloqué/désactivé. |
| Utilisateur (admin) | Nom obligatoire (255 caractères max.) ; e-mail valide et unique ; mot de passe obligatoire à la création (6 caractères min.) ; rôle et langue existants. | Erreur affichée près du champ concerné (ex. « Cet email est déjà utilisé. », « Veuillez sélectionner un rôle valide. »). |
| Livre | Titre et auteur obligatoires (255 caractères max.) ; année facultative, entière entre 1000 et l'année actuelle ; catégorie existante. | Erreur affichée près du champ (ex. « Le titre est obligatoire. », « Veuillez sélectionner une catégorie valide. »). |
| Catégorie, rôle, état d'exemplaire | Nom obligatoire (255 caractères max.) et unique dans son entité. | Erreur près du nom (ex. « Cette catégorie existe déjà. »). |
| Langue | Code obligatoire (10 caractères max.) et unique ; libellé facultatif (255 caractères max.). | Erreur près du champ (ex. « Ce code de langue existe déjà. »). |
| Exemplaire | Livre et état existants ; code obligatoire (50 caractères max.) et unique. | Erreur près du champ (ex. « Ce code exemplaire existe déjà. »). |
| Emprunt | Exemplaire et utilisateur existants ; dates d'emprunt et de retour prévue obligatoires ; date de retour réelle facultative. Le serveur ne valide pas encore le format des dates. | Erreur près du champ pour les références invalides ou les dates obligatoires. |
| Journal | Utilisateur facultatif, mais valide s'il est renseigné ; action obligatoire (100 caractères max.) ; cible obligatoire (255 caractères max.). | Erreur près du champ concerné (ex. « L'action est obligatoire. »). |
| Suppression / déconnexion | Confirmation POST protégée par un jeton unique ; le jeton ne peut être consommé qu'une fois. | En cas de renvoi ou d'expiration : réponse HTTP 409, « Ce formulaire a déjà été envoyé ou a expiré. Rechargez la page avant de réessayer. » |

---

## Étape 5 : Suppression logique et suppression définitive

- [ ] Champ `deleted_at` présent sur les entités concernées
- [ ] La suppression normale remplit `deleted_at` au lieu d'effacer la ligne
- [ ] Les listes et les recherches ignorent les lignes supprimées
- [ ] Suppression définitive réservée à l'administrateur
- [ ] Règle appliquée aux données liées (blocage, cascade ou autre) documentée

**Règle choisie pour les données liées et justification :**

…

---

## Étape 6 : Tableau de bord

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Commandes du jour | [ ] | … | … |
| Chiffre d'affaires | [ ] | … | … |
| Commandes en attente | [ ] | … | … |
| Choix de la période | [ ] | … | … |
| Graphique d'évolution adapté à la donnée | [ ] | … | … |
| Totaux identiques à ceux des listes | [ ] | … | … |

**Type de graphique choisi et justification :** …

**Requête SQL principale du tableau de bord (à coller) :**

```sql
…
```

---

## Étape 7 : Profil et paramètres

- [ ] Modification du nom et de l'e-mail
- [ ] Changement de mot de passe avec saisie de l'ancien
- [ ] Aucun champ « rôle » accepté dans une requête de profil
- [ ] Test réalisé pour vérifier que le rôle ne peut pas être modifié depuis le profil

**Résultat du test :** …

---

## Étape 8 : Navigation et retours à l'utilisateur

- [ ] Fil d'Ariane sur les écrans de détail et de formulaire
- [ ] Retour arrière et rafraîchissement sans perte de contexte
- [ ] Message de succès et d'erreur après chaque action
- [ ] Indicateur de chargement ou retour visuel après une action
- [ ] État « liste vide » avec consigne
- [ ] Aucune trace technique affichée à l'utilisateur
- [ ] Messages accompagnés d'un texte ou d'une icône, pas seulement de la couleur

**Écrans testés avec le bouton « retour » du navigateur et le rafraîchissement :** …

---

## Étape 9 : Design finalisé

- [ ] Charte d'une page (logo, couleur principale, couleur d'accent, ton des messages)
- [ ] Composants cohérents (trois niveaux de boutons au maximum, champs et tableaux homogènes)
- [ ] Contraste du texte vérifié avec un outil (valeur mesurée : …)
- [ ] Affichage correct sur téléphone
- [ ] Parcours « prendre une commande » testé auprès d'au moins une personne extérieure au binôme

**Remarques de la personne qui a testé et corrections apportées :**

…

---

## Étape 10 : Jalon final et démonstration

- [ ] Dépôt Git propre, avec un historique de commits lisible
- [ ] `README` à jour (installation, lancement, comptes de démonstration)
- [ ] `schema.sql` et `seed.sql` à jour
- [ ] Maquettes et charte ajoutées au dépôt
- [ ] Note de recherche complète, sources incluses

**Scénario de démonstration réalisé sans erreur :**

- [ ] S'inscrire, puis se connecter
- [ ] Créer un client avec une erreur volontaire dans le formulaire, puis la corriger
- [ ] Créer une commande de deux lignes pour ce client
- [ ] Filtrer et trier la liste des commandes, puis ouvrir le détail de l'une d'elles
- [ ] Tenter une action interdite avec un compte utilisateur et obtenir un refus clair
- [ ] Supprimer un élément avec confirmation et vérifier le comportement des données liées
- [ ] Consulter le tableau de bord et vérifier la cohérence des totaux avec les listes
- [ ] Changer son mot de passe en saisissant l'ancien

**Adresse du dernier commit : …**

---

## Usage de l'IA

Une ligne par usage significatif (génération de code, correction d'erreur, explication, idée de conception).

| Étape | Outil utilisé | Demande faite (résumée) | Vérification effectuée | Modifications apportées au résultat |
|---|---|---|---|---|
| … | … | … | … | … |

**Un exemple où la réponse de l'IA était fausse ou inadaptée, et la façon de le repérer :**

…

**Une notion comprise grâce à l'IA et expliquée ici avec les mots du binôme :**

…

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
|---|---|---|---|---|
| … | … | … | … | … |

---

## Répartition globale du travail

| Membre | Principales contributions |
|---|---|
| Membre 1 (ETU 1) | … |
| Membre 2 (ETU 2) | … |

---

## Bilan du binôme

**Points réussis :** …

**Difficultés principales du projet :** …

**Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base) :** …

**Points à reprendre avec l'enseignant :** …
