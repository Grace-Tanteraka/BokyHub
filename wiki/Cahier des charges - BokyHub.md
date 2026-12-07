# Cahier des charges : BokyHub

Projet de gestion de bibliothèque, réalisé en binôme avec FlightPHP et SQLite.

## 1. Présentation du projet

**BokyHub** est une application web de gestion de bibliothèque. Elle permet de gérer un catalogue de livres, leurs exemplaires, les lecteurs et les emprunts.

L'objectif du projet n'est pas de construire une application riche en fonctionnalités, mais d'**appliquer correctement les 10 besoins fondamentaux d'une application** vus en cours : authentification, autorisation, navigation, liste, détail, formulaire, suppression, tableau de bord, profil et paramètres, retour utilisateur.

## 2. Périmètre

**Inclus :**

- Gestion des comptes et des rôles
- Catalogue de livres avec leurs catégories
- Gestion des emprunts (création et retour)
- Tableau de bord avec quelques indicateurs

**Exclus volontairement (pour rester simple) :**

- Paiement des amendes
- Envoi réel d'e-mails ou de SMS
- Réservations de livres
- Import ou export de données
- Application mobile

## 3. Technologies

| Élément | Choix |
| --- | --- |
| Framework backend | FlightPHP |
| Base de données | SQLite (fichier `boky.db`) |
| Interface | HTML, CSS, JavaScript simple |
| Mots de passe | `password_hash` et `password_verify` |
| Session | Session PHP avec expiration |

**Point d'attention SQLite :** activer `PRAGMA foreign_keys = ON;` à chaque connexion, sinon les clés étrangères ne sont pas appliquées.

## 4. Rôles et droits

| Rôle | Droits principaux |
| --- | --- |
| Admin | Gère les utilisateurs, les catégories et voit tout le tableau de bord |
| Bibliothécaire | Gère les livres, les exemplaires et les emprunts |
| Lecteur | Consulte le catalogue, voit ses propres emprunts, gère son profil |

## 5. Modèle de données

| Entité | Attributs | Clés et contraintes |
|---|---|---|
| `role` | `id`, `nom` | `id` PK ; `nom` UNIQUE et NOT NULL |
| `langue` | `id`, `code`, `libelle` | `id` PK ; `code` UNIQUE et NOT NULL |
| `etat_exemplaire` | `id`, `nom` | `id` PK ; `nom` UNIQUE et NOT NULL |
| `utilisateur` | `id`, `nom`, `email`, `mot_de_passe`, `id_role`, `id_langue`, `notifications`, `actif`, `tentatives_echec`, `bloque_jusqua`, `token_reset`, `token_expire`, `date_creation` | `id` PK ; `email` UNIQUE ; clés étrangères vers `role` et `langue` ; NOT NULL sur les champs obligatoires ; valeurs par défaut : `notifications` = 1, `actif` = 1, `tentatives_echec` = 0 |
| `categorie` | `id`, `nom` | `id` PK ; `nom` UNIQUE et NOT NULL |
| `livre` | `id`, `titre`, `auteur`, `annee`, `id_categorie`, `supprime`, `date_suppression` | `id` PK ; clé étrangère vers `categorie` ; `supprime` vaut 0 par défaut |
| `exemplaire` | `id`, `id_livre`, `code`, `id_etat` | `id` PK ; `code` UNIQUE ; clés étrangères vers `livre` et `etat_exemplaire` |
| `emprunt` | `id`, `id_exemplaire`, `id_utilisateur`, `date_emprunt`, `date_retour_prevue`, `date_retour_reelle` | `id` PK ; clés étrangères vers `exemplaire` et `utilisateur` ; `date_retour_reelle` reste NULL tant que le livre n'est pas rendu |
| `journal` | `id`, `id_utilisateur`, `action`, `cible`, `date_action` | `id` PK ; clé étrangère vers `utilisateur`, NULL autorisé pour conserver les traces après suppression du compte |

**Relations :** un rôle et une langue peuvent être associés à plusieurs utilisateurs ; une catégorie contient plusieurs livres ; un livre possède plusieurs exemplaires ; un état peut concerner plusieurs exemplaires ; un exemplaire et un utilisateur peuvent apparaître dans plusieurs emprunts ; un utilisateur peut avoir plusieurs entrées dans le journal.

**Choix de conception :**

- Les rôles, langues et états d'exemplaire sont stockés dans des tables de référence. Les règles métier simples (année valide, ordre des dates, valeurs binaires) sont vérifiées côté serveur ; aucune contrainte `CHECK` n'est utilisée.
- Le mot de passe est stocké uniquement sous forme de hachage produit par `password_hash`.
- Les livres sont supprimés logiquement avec `supprime` et `date_suppression`, afin de permettre leur restauration. La suppression définitive est réservée à l'administrateur et refusée si le livre a des emprunts.
- Les clés étrangères utilisent `ON DELETE RESTRICT` pour empêcher la suppression de données encore utilisées, sauf `journal.id_utilisateur`, qui utilise `ON DELETE SET NULL` afin de conserver l'historique.
- Un emprunt est en cours lorsque `date_retour_reelle` est NULL ; il est en retard si sa date de retour prévue est dépassée. Aucun champ de statut distinct n'est nécessaire.
- Les dates sont enregistrées en `TEXT` au format `AAAA-MM-JJ`. Des index sont prévus sur `livre(titre)`, `livre(id_categorie)`, `emprunt(id_utilisateur)` et `emprunt(date_retour_prevue)`.
- `PRAGMA foreign_keys = ON` est activé pour chaque connexion PDO, car SQLite ne vérifie pas les clés étrangères par défaut.

## 6. Les 10 besoins fondamentaux

### Besoin 1 : Authentification

**Fonctionnalités :**

- Inscription d'un lecteur (nom, e-mail, mot de passe)
- Connexion et déconnexion
- Mot de passe oublié (lien de réinitialisation affiché à l'écran, sans envoi d'e-mail réel)
- Session avec durée d'expiration

**Pièges à éviter et réponse du projet :**

- Mot de passe en clair : on stocke uniquement le hachage.
- Erreur trop précise : message unique « E-mail ou mot de passe incorrect ».
- Aucune limite de tentatives : blocage temporaire après 5 échecs consécutifs.
- Jeton ou session sans expiration : expiration après une durée fixée.

### Besoin 2 : Autorisation

**Fonctionnalités :**

- Trois rôles : admin, gestionnaire, utilisateur
- Pages protégées selon le rôle
- Contrôle du rôle sur chaque route côté serveur
- Propriété des données : un lecteur ne voit que ses emprunts

**Pièges à éviter et réponse du projet :**

- Contrôle uniquement côté interface : chaque route vérifie le rôle dans une fonction commune (middleware ou `Flight::before`).
- Rôle envoyé par le client : le rôle est lu uniquement depuis la session.
- Accès aux données d'autrui par l'id : on vérifie que l'emprunt appartient à l'utilisateur connecté.
- Route oubliée : on dresse la liste de toutes les routes et du rôle requis (tableau de contrôle).

### Besoin 3 : Navigation

**Fonctionnalités :**

- Menu principal adapté au rôle
- Une adresse (route) par écran
- Fil d'Ariane sur les pages de détail et de formulaire
- Page d'accueil
- Page 404 personnalisée

**Pièges à éviter et réponse du projet :**

- Même menu pour tous : le menu est construit selon le rôle.
- Aucun retour arrière : bouton « Retour à la liste » partout.
- Liens morts : test de tous les liens avant la livraison.
- État perdu au rafraîchissement : filtres et page courante conservés dans l'URL.

### Besoin 4 : Liste

**Fonctionnalités :** liste des livres sous forme de tableau, avec :

- tri par colonne (titre, auteur, année)
- recherche par titre ou auteur
- filtre par catégorie et par disponibilité
- pagination (10 éléments par page)

La même logique s'applique à la liste des emprunts et à la liste des utilisateurs.

**Pièges à éviter et réponse du projet :**

- Tout charger d'un coup : requêtes SQL avec `LIMIT` et `OFFSET`.
- Tri limité à la page courante : le tri est fait dans la requête SQL (`ORDER BY`).
- Liste vide sans message : texte « Aucun livre trouvé ».
- Filtres perdus au retour : paramètres conservés dans l'URL.

### Besoin 5 : Détail

**Fonctionnalités :** page de détail d'un livre avec :

- informations principales (titre, auteur, année, catégorie)
- données liées : liste des exemplaires et leur état
- historique des emprunts du livre (visible par le personnel)
- actions possibles selon le rôle (modifier, supprimer, emprunter)
- retour vers la liste

**Pièges à éviter et réponse du projet :**

- Identifiant inexistant : redirection vers la page 404.
- Requêtes multiples (N+1) : une jointure SQL au lieu d'une requête par exemplaire.
- Données sensibles exposées : un lecteur ne voit pas les noms des autres emprunteurs.
- Actions visibles sans droit : boutons affichés selon le rôle et vérifiés côté serveur.
- Lien non partageable : URL de la forme `/livres/12`.

### Besoin 6 : Formulaire

**Fonctionnalités :** formulaires d'ajout et de modification d'un livre, de création d'un emprunt, d'inscription et de connexion, avec :

- champs typés (texte, nombre, date, liste déroulante)
- validation côté serveur (et côté navigateur pour le confort)
- messages d'erreur précis, champ par champ
- valeurs par défaut (date d'emprunt = aujourd'hui, retour prévu = +14 jours)
- boutons Annuler et Enregistrer

**Pièges à éviter et réponse du projet :**

- Validation côté client seulement : le serveur valide toujours en dernier.
- Message vague : « Le titre est obligatoire » plutôt que « Erreur ».
- Double envoi : bouton désactivé après le premier clic.
- Saisie perdue après une erreur : le formulaire est réaffiché avec les valeurs saisies.

### Besoin 7 : Suppression

**Fonctionnalités :**

- Confirmation avant toute suppression
- Suppression logique d'un livre (il disparaît des listes mais reste en base)
- Suppression définitive possible uniquement par l'admin, pour un livre sans emprunt
- Restauration d'un livre depuis une corbeille (page réservée au personnel)
- Journal de chaque suppression (qui, quoi, quand)

**Règles métier :**

- Impossible de supprimer un livre qui a un exemplaire actuellement emprunté.
- Supprimer un livre rend ses exemplaires indisponibles (pas d'orphelins).

**Pièges à éviter et réponse du projet :**

- Aucune confirmation : fenêtre de confirmation obligatoire.
- Données orphelines et cascade mal maîtrisée : clés étrangères actives et règles `ON DELETE` choisies volontairement.
- Suppression sans contrôle de droit : vérification du rôle côté serveur.
- Restauration impossible : corbeille grâce à la suppression logique.

### Besoin 8 : Tableau de bord

**Fonctionnalités :** trois indicateurs clés seulement, pour éviter la surcharge :

- nombre de livres disponibles
- nombre d'emprunts en cours
- nombre d'emprunts en retard

En plus : un graphique simple (emprunts par mois), le choix de la période, une alerte listant les retards, et des raccourcis vers « Nouvel emprunt » et « Ajouter un livre ».

**Pièges à éviter et réponse du projet :**

- Trop d'indicateurs : trois indicateurs principaux.
- Chiffres sans date : affichage de la période et de la date de mise à jour.
- Calculs lourds : requêtes `COUNT` simples avec les bons index.
- Totaux différents de ceux des listes : le dashboard et les listes utilisent les mêmes règles de calcul.

### Besoin 9 : Profil et paramètres

**Fonctionnalités :**

- Modification des informations personnelles (nom, e-mail)
- Changement de mot de passe
- Préférences : langue (français ou anglais) et notifications (oui ou non)

**Réponse à la question du cours :** le mot de passe doit être ressaisi pour changer le mot de passe et pour changer l'e-mail.

**Pièges à éviter et réponse du projet :**

- Mot de passe changé sans l'ancien : l'ancien mot de passe est exigé.
- Rôle modifiable depuis le profil : le formulaire n'accepte jamais le champ rôle.
- Préférences perdues à la déconnexion : stockées en base, pas en session.
- Paramètres éparpillés : une seule page « Mon profil ».

### Besoin 10 : Retour utilisateur

**Fonctionnalités :**

- Message de succès après chaque action (« Livre ajouté »)
- Message d'erreur compréhensible
- Indicateur de chargement sur les actions longues
- État « liste vide » avec un texte explicatif
- Notifications simples dans l'application (message flash affiché une fois)

**Pièges à éviter et réponse du projet :**

- Erreur technique affichée telle quelle : message clair pour l'utilisateur, détail enregistré dans un fichier de log.
- Chargement sans fin : délai maximum puis message d'erreur.
- Message qui disparaît trop vite : affichage d'au moins 5 secondes avec bouton de fermeture.
- Couleur seule pour signaler : couleur accompagnée d'une icône et d'un texte.

## 7. Récapitulatif des écrans

| Écran | Route | Rôles | Besoins couverts |
| --- | --- | --- | --- |
| Connexion | `/connexion` | Tous | 1, 6, 10 |
| Inscription | `/inscription` | Visiteur | 1, 6, 10 |
| Accueil | `/` | Tous | 3 |
| Liste des livres | `/livres` | Tous | 3, 4 |
| Détail d'un livre | `/livres/@id` | Tous | 5 |
| Ajout et modification d'un livre | `/livres/nouveau`, `/livres/@id/modifier` | Bibliothécaire, admin | 2, 6 |
| Suppression et corbeille | `/livres/@id/supprimer`, `/corbeille` | Bibliothécaire, admin | 7 |
| Liste et création des emprunts | `/emprunts` | Bibliothécaire, lecteur (les siens) | 2, 4, 6 |
| Tableau de bord | `/tableau-de-bord` | Bibliothécaire, admin | 8 |
| Gestion des utilisateurs | `/utilisateurs` | Admin | 2, 4 |
| Mon profil | `/profil` | Tous les connectés | 9 |
| Page 404 | (toute adresse inconnue) | Tous | 3 |

## 8. Répartition du travail en binôme

| Membre | Besoins |
| --- | --- |
| Membre A | 1 Authentification, 2 Autorisation, 3 Navigation, 9 Profil et paramètres |
| Membre B | 4 Liste, 5 Détail, 6 Formulaire, 7 Suppression, 8 Tableau de bord |
| Ensemble | 10 Retour utilisateur, tests et rédaction du rapport |

## 9. Critères de réussite

Le projet est considéré comme réussi si, pour chacun des 10 besoins :

- toutes les fonctionnalités de la section 6 sont présentes ;
- chaque piège listé est évité et peut être démontré pendant la présentation ;
- un lecteur ne peut en aucun cas accéder aux données ou actions réservées au personnel, même en tapant l'adresse à la main.
