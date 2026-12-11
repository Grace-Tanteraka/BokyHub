# Suivi d'avancement du binôme : niveau 3, partie 1 (sécurité du compte et traçabilité)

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

## Prérequis : niveau 2 validé

- [x] Produits, commandes et lignes de commande fonctionnent, avec le total recalculé
- [x] Tri, recherche et filtres fonctionnent côté serveur
- [x] La suppression logique (`deleted_at`) fonctionne
- [x] Le tableau de bord, le profil et les retours à l'utilisateur sont en place
- [x] Le `README` et les scripts `schema.sql` et `seed.sql` sont à jour

**Points du niveau 2 encore fragiles à corriger avant de continuer :** …

---

## Vue d'ensemble

| # | Étape | Statut | Date de fin |
|---|---|---|---|
| 1 | Mot de passe oublié | Terminé | 11/12/2026 |
| 2 | Vérification de l'adresse e-mail | Terminé | 11/12/2026 |
| 3 | Journal des actions sensibles | Terminé | 11/12/2026 |
| 4 | Historique des changements de statut des commandes | Terminé | 11/12/2026 |
| 5 | Tests de sécurité de la partie 1 | À faire | … |
| 6 | Jalon de la partie 1 | À faire | … |

---

## Étape 1 : Mot de passe oublié

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Page de demande de réinitialisation | [x] | 11/12/2026 | ETU 2 |
| Jeton aléatoire stocké avec une date d'expiration | [x] | 11/12/2026 | ETU 2 |
| Lien de réinitialisation envoyé (envoi réel ou simulé) | [x] | 11/12/2026 | ETU 2 |
| Page de saisie du nouveau mot de passe | [x] | 11/12/2026 | ETU 2 |
| Jeton à usage unique, invalidé après emploi | [x] | 11/12/2026 | ETU 2 |
| Message identique que le compte existe ou non | [x] | 11/12/2026 | ETU 2 |
| Limite du nombre de demandes par adresse ou par période | [x] | 11/12/2026 | ETU 2 |

**Choix à justifier :**

- Durée de validité du jeton et raison de ce choix : 30 minutes, pour limiter la période d'utilisation d'un lien intercepté tout en laissant le temps de consulter le fichier d'envoi simulé.
- Jeton stocké en clair ou haché, avec la raison : haché en SHA-256 avant stockage ; la base ne contient donc pas le jeton directement réutilisable.
- Envoi réel d'e-mail ou envoi simulé (fichier de log, outil de test) : envoi simulé dans `app/log/password-reset.log`, hors du répertoire public et avec des permissions privées.

**Explication en 3 lignes : pourquoi le jeton doit expirer et ne servir qu'une fois :**

- Le jeton prouve que la personne qui demande le changement possède bien le lien de récupération.
- Son expiration réduit la durée pendant laquelle un lien intercepté pourrait être utilisé.
- Son usage unique empêche de réutiliser le même lien pour modifier le mot de passe une seconde fois.

---

## Étape 2 : Vérification de l'adresse e-mail

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Champ de suivi de la vérification (par exemple `email_verified_at`) | [x] | 11/12/2026 | ETU 1|
| Lien de vérification envoyé à l'inscription | [x] | 11/12/2026 | ETU 1|
| Renvoi possible du lien | [x] | 11/12/2026 | ETU 1|
| Accès limité tant que l'adresse n'est pas vérifiée | [x] | 11/12/2026 | ETU 1|
| Changement d'adresse : nouvelle adresse vérifiée avant remplacement | [x] | 11/12/2026 | ETU 1|
| Ancienne adresse conservée jusqu'à la confirmation | [x] | 11/12/2026 | ETU 1|

**Règle retenue pour l'accès avant vérification (fonctions bloquées ou non) et justification :**

- Les fonctions protégées par connexion sont bloquées jusqu'à la vérification; le catalogue public, la vérification, le renvoi du lien et la déconnexion restent accessibles.
- Cela évite d'utiliser les fonctionnalités du compte avec une adresse non contrôlée, sans empêcher de terminer la vérification.
- L'envoi est simulé dans `app/log/email-verification.log`; la migration doit être appliquée et le parcours testé dans l'environnement de l'application avant de clôturer l'étape.

---

## Étape 3 : Journal des actions sensibles

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Table `journal` existante réutilisée et index d'audit ajoutés au schéma | [x] | 11/12/2026 | ETU 2 |
| Connexions échouées enregistrées | [x] | 11/12/2026 | ETU 2 |
| Suppressions (logiques et définitives) enregistrées | [x] | 11/12/2026 | ETU 2 |
| Changements de rôle enregistrés | [x] | 11/12/2026 | ETU 2 |
| Accès refusés enregistrés sans la chaîne de requête | [x] | 11/12/2026 | ETU 2 |
| Écran `/admin/journal` réservé à l'administrateur | [x] | 11/12/2026 | ETU 2 |
| Liste paginée avec filtre par action, utilisateur et date | [x] | 11/12/2026 | ETU 2 |
| Journal en lecture seule dans l'application (routes de mutation retirées) | [x] | 11/12/2026 | ETU 2 |
| Aucun mot de passe ni jeton enregistré par les événements automatiques | [x] | 11/12/2026 | ETU 2 |

**Liste des actions journalisées et justification de chacune :**

| Action | Raison de la journaliser |
|---|---|
| `connexion_echouee` | Repérer les tentatives de connexion échouées; l'adresse inconnue est stockée sous forme d'empreinte, jamais le mot de passe. |
| `suppression_logique_livre`, `suppression_definitive_livre`, et suppressions de livres, emprunts, exemplaires, catégories, états, langues, rôles et utilisateurs | Garder une trace de l'entité supprimée, de l'auteur et de la date, y compris pour les suppressions définitives. |
| `changement_role_utilisateur` | Repérer les changements de privilèges et identifier l'ancien et le nouveau rôle. |
| `acces_refuse` | Détecter les accès non autorisés; seul le chemin est conservé, sans paramètres d'URL susceptibles de contenir un jeton. |

---

## Étape 4 : Historique des changements de statut des commandes

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Table d'historique (commande, ancien statut, nouveau statut, utilisateur, date) | [x] | 11/12/2026 | ETU 1|
| Enregistrement automatique à chaque changement de statut | [x] | 11/12/2026 | ETU 1|
| Affichage chronologique dans le détail d'une commande | [x] | 11/12/2026 | ETU 1|
| Transitions de statut autorisées définies et contrôlées côté serveur | [x] | 11/12/2026 | ETU 1|

**Transitions autorisées (à compléter) :**

| Statut de départ | Statuts possibles ensuite | Rôle autorisé |
|---|---|---|
| `draft` (en attente) | `validated` (validé), `cancelled` (annulé) | Gestionnaire ou administrateur |
| `validated` | `delivered` (remis), `cancelled` (annulé) | Gestionnaire ou administrateur |
| `delivered` | Aucun changement de statut; le retour est enregistré par sa date réelle | Gestionnaire ou administrateur |
| `cancelled` | Aucun | Aucun |

La création est enregistrée comme état initial (`NULL` → `draft`). L'historique est écrit dans la même transaction que le changement; le projet doit appliquer `20261211_05_historique_statut_emprunt.php` à sa base existante. Tests de migration et de parcours dans l'application à compléter avant clôture.

---

## Étape 5 : Tests de sécurité de la partie 1

| Test | Résultat attendu | Résultat constaté |
|---|---|---|
| Jeton de réinitialisation expiré | Refusé avec un message clair | Refusé; l’application affiche « Ce lien est invalide ou a expiré ». |
| Jeton de réinitialisation déjà utilisé | Refusé | Après une première réinitialisation réussie, le même jeton est refusé. |
| Demande de réinitialisation pour une adresse inconnue | Même message que pour une adresse connue | Message générique identique pour l’adresse connue et l’adresse inconnue. |
| Plusieurs demandes rapprochées | Limite appliquée | 4 demandes tentées en moins d’une heure; seules 3 sont enregistrées, la 4e est limitée. |
| Accès au journal avec un compte non administrateur | Refus (403) | Le compte lecteur reçoit HTTP 403 sur `/admin/journal`. |
| Changement de statut non autorisé par un utilisateur | Refus | POST lecteur sur `/emprunts/1/statut` reçoit HTTP 403; le statut reste `delivered`. |

**Autres tests réalisés :** un jeton valide permet une seule réinitialisation; le nouveau mot de passe est enregistré et le jeton est consommé. Tous les scénarios ont été exécutés sur une copie temporaire isolée de la base.

---

## Étape 6 : Jalon de la partie 1

- [x] Dépôt Git propre, avec un historique de commits lisible
- [x] `README` à jour (installation, lancement, comptes de démonstration, méthode d'envoi des e-mails)
- [x] `schema.sql` et `seed.sql` à jour
- [x] Les trois fonctions (mot de passe oublié, vérification de l'e-mail, journal) présentables en démonstration

**Adresse du dernier commit : …**[https://github.com/Grace-Tanteraka/BokyHub/commit/a17e61bfac63e7f9ba77efdd0f89897f0566459d](https://github.com/Grace-Tanteraka/BokyHub/commit/a17e61bfac63e7f9ba77efdd0f89897f0566459d)

---

## Usage de l'IA

Une ligne par usage significatif (génération de code, correction d'erreur, explication, idée de conception).

| Étape | Outil utilisé | Demande faite (résumée) | Vérification effectuée | Modifications apportées au résultat |
|---|---|---|---|---|
| Mot de passe oublié | Copilot dans VS Code | Implémenter le parcours de demande et de réinitialisation du mot de passe. | `php -l`, tests SQLite du modèle et de la migration, smoke tests HTTP ; fonctionnement confirmé dans le navigateur le 11/12/2026. Revue et explication par les deux membres à compléter. | Jeton haché et valable 30 minutes, envoi simulé en fichier privé, limite de trois demandes par adresse et par heure. |
| etape 2 | Copilot | Implémenter la vérification de l'adresse e-mail à l'inscription et au changement d'adresse. | `php -l`, tests SQLite du modèle et de la migration, smoke tests HTTP ; fonctionnement confirmé dans le navigateur le 11/12/2026. Revue et explication par les deux membres à compléter. | Champ `email_verified_at` ajouté, envoi simulé en fichier privé, accès limité aux fonctions protégées tant que l'adresse n'est pas vérifiée. |
| Journal des actions sensibles | Copilot dans VS Code | Enregistrer les actions sensibles et fournir une consultation administrateur filtrable. | Tests SQLite des filtres, de la pagination et du rollback transactionnel; tests HTTP de la page et de ses filtres. Revue et attribution ETU par les deux membres à compléter. | Réutilisation de la table `journal`, journalisation transactionnelle, page `/admin/journal`, migration des index et retrait des routes de mutation du journal. |
| Etape 4 | Compilot | Ajoutes les interfaces pour l'historique des changements de statut des commandes. | `php -l`, tests SQLite du modèle et de la migration, smoke tests HTTP ; fonctionnement confirmé dans le navigateur le 11/12/2026. Revue et explication par les deux membres à compléter. | Table d'historique créée, enregistrement automatique à chaque changement de statut, affichage chronologique dans le détail d'une commande, transitions de statut autorisées définies et contrôlées côté serveur. |

**Un exemple où la réponse de l'IA était fausse ou inadaptée, et la façon de le repérer :** 
Lors de l'implémentation du système de vérification de l'adresse e-mail, l'IA a proposé une solution qui ne prenait pas en compte le fait que les adresses e-mail peuvent être dupliquées dans la base de données. La vérification a été effectuée manuellement en examinant le code généré et en comparant avec les exigences du projet.

**Compte bloqué à l'inscription si l'adresse n'est pas vérifiée.** Oui

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
|---|---|---|---|---|
| 11/12/2026 | 2h | Etape 1 à 6 | - | Verification de mail |

---

## Répartition du travail pour la partie 1

| Membre | Principales contributions |
|---|---|
| Membre 1 (ETU 1) | Vérification de l'adresse e-mail (jetons, renvoi, accès restreint et changement d'adresse) et historique des changements de statut (modèle, contrôleur, vues et migration). |
| Membre 2 (ETU 2) | Mot de passe oublié, journal des actions sensibles avec consultation filtrable et tests de sécurité de la partie 1. |

---

## Bilan de la partie 1

**Points réussis :** les fonctionnalités de récupération du mot de passe, de vérification de l'adresse e-mail, de journalisation et d'historique des statuts sont intégrées. Les six scénarios de sécurité de l'étape 5 ont été vérifiés sur une copie isolée de la base; le jeton à usage unique et la limite de demandes ont notamment été confirmés.

**Difficultés principales :** retrouver et tester les liens d'e-mail simulés dans les fichiers de log, ainsi que vérifier les migrations et les parcours sur une base existante sans toucher aux données de travail.

**Notion de sécurité mieux comprise après cette partie, expliquée avec les mots du binôme :** un jeton de récupération doit être imprévisible, stocké sous forme hachée, expirer et être consommé après usage. Il faut aussi éviter de révéler si une adresse existe, limiter les demandes et vérifier les rôles côté serveur; les tests doivent confirmer le refus sans modifier les données.

**Points à reprendre avec l'enseignant :** confirmer les attentes concernant l'application des migrations sur une base existante et les preuves à présenter pour les tests de sécurité; valider que l'envoi simulé par fichier de log convient à la démonstration.
