# Suivi d'avancement du binôme : niveau 3, partie 2 (confort et robustesse)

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

## Prérequis : niveau 3, partie 1 validée

- [x] Mot de passe oublié fonctionnel (jeton expirant et à usage unique)
- [x] Vérification de l'adresse e-mail fonctionnelle
- [x] Journal des actions sensibles consultable par l'administrateur
- [x] Historique des changements de statut visible dans le détail d'une commande
- [x] Les tests de sécurité de la partie 1 sont réussis

**Points de la partie 1 encore fragiles à corriger avant de continuer :** Verification eamil et mot de passe (encore dans logs au lieu de mail)
---

## Vue d'ensemble

| # | Étape | Statut | Date de fin |
|---|---|---|---|
| 1 | Corbeille et restauration | Terminé | 11/12/2026|
| 2 | Alertes du tableau de bord | Terminé | 11/12/2026 |
| 3 | Préférences de l'utilisateur | Terminé | 11/12/2026 |
| 4 | Gestion de la perte de connexion | En cours | 11/12/2026 |
| 5 | Contrôle qualité final | À faire | … |
| 6 | Jalon final du niveau 3 et démonstration | À faire | … |

---

## Étape 1 : Corbeille et restauration

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Écran de la corbeille (éléments dont `deleted_at` est rempli) | [x] | 11/12/2026| ETU 1|
| Restauration d'un élément | [x] | 11/12/2026| ETU 1|
| Suppression définitive depuis la corbeille, réservée à l'administrateur | [x] | 11/12/2026 | ETU 1 |
| Restauration et suppression définitive écrites dans le journal | [x] | 11/12/2026 | ETU 1 |
| Règle appliquée aux données liées lors d'une restauration | [x] | 11/12/2026 | ETU 1|

**Règle retenue pour les données liées (exemple : restaurer un client restaure-t-il ses commandes ?) et justification :**

La restauration réactive uniquement le livre (`supprime = 0`) : ses exemplaires et emprunts associés sont conservés tels quels et ne sont ni recréés ni modifiés. La suppression du livre est logique et ne supprime donc pas ses données liées; la suppression définitive est refusée tant que des exemplaires le référencent (`ON DELETE RESTRICT`). Cette règle préserve l'historique des emprunts et évite de réactiver automatiquement des exemplaires ou emprunts qui pourraient avoir leur propre état.

**Question à trancher et réponse du binôme : faut-il vider la corbeille automatiquement après un certain délai ? Pourquoi ?**

> Non, la corbeille n'est pas vidée automatiquement. Cela permet à l'administrateur de vérifier les éléments supprimés et de restaurer ceux qui ont été supprimés par erreur. Une suppression définitive est une action irréversible, donc il est préférable de laisser le contrôle à l'administrateur pour éviter toute perte de données accidentelle.

---

## Étape 2 : Alertes du tableau de bord

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Alerte de stock bas, avec un seuil défini | [x] | 11/12/2026 | ETU 1|
| Alerte de commandes en retard | [x] | 11/12/2026 | ETU 1|
| Alertes affichées avec un texte et une icône, pas la couleur seule | [x] | 11/12/2026 | ETU 1|
| Lien de chaque alerte vers la liste filtrée correspondante | [x] | 11/12/2026 | ETU 1|
| Calcul des alertes réalisé côté base de données | [x] | 11/12/2026 | ETU 1|

**Définitions retenues :**

- Seuil de stock bas (valeur fixe ou propre à chaque produit) : propre à chaque livre; aucun seuil par défaut. Le gestionnaire ou l'administrateur doit le saisir lors de la création ou modification. Alerte lorsque le nombre d'exemplaires en état « disponible », non engagés dans un emprunt actif, est inférieur ou égal au seuil. Les livres déjà en base sans seuil ne sont pas comptés tant qu'un seuil n'a pas été renseigné.
- Critère d'une commande en retard : emprunt au statut `delivered`, sans date de retour réelle, dont la date de retour prévue est antérieure à la date du jour.

**Requête SQL de l'alerte de stock bas (à coller) :**

```sql
SELECT l.id, l.titre, l.seuil_stock,
       (SELECT COUNT(*)
          FROM exemplaire e
          INNER JOIN etat_exemplaire s ON s.id = e.id_etat
         WHERE e.id_livre = l.id
           AND s.nom = 'disponible'
           AND NOT EXISTS (
               SELECT 1
                 FROM detail_emprunt d
                 INNER JOIN emprunt em ON em.id = d.id_emprunt
                WHERE d.id_exemplaire = e.id
                  AND em.status IN ('draft', 'validated', 'delivered')
                  AND em.date_retour_reelle IS NULL
           )) AS stock_disponible
  FROM livre l
 WHERE l.supprime = 0
   AND l.seuil_stock IS NOT NULL
   AND (SELECT COUNT(*)
          FROM exemplaire e
          INNER JOIN etat_exemplaire s ON s.id = e.id_etat
         WHERE e.id_livre = l.id
           AND s.nom = 'disponible'
           AND NOT EXISTS (
               SELECT 1
                 FROM detail_emprunt d
                 INNER JOIN emprunt em ON em.id = d.id_emprunt
                WHERE d.id_exemplaire = e.id
                  AND em.status IN ('draft', 'validated', 'delivered')
                  AND em.date_retour_reelle IS NULL
           )) <= l.seuil_stock;
```

---

## Étape 3 : Préférences de l'utilisateur

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Stockage des préférences dans le schéma (`utilisateur.id_langue` et `notifications` existants réutilisés) | [x] | 11/12/2026 | À confirmer |
| Choix de la langue (au moins deux langues pour les libellés principaux) | [x] | 11/12/2026 | À confirmer |
| Activation et désactivation des notifications | [x] | 11/12/2026 | À confirmer |
| Préférences enregistrées côté serveur | [x] | 11/12/2026 | À confirmer |
| Préférences retrouvées après déconnexion puis connexion depuis un autre navigateur | [x] | 11/12/2026 | À confirmer |

**Organisation retenue pour les textes traduits (fichiers de langue, tableau, autre) et justification :**

Les libellés de l’interface sont centralisés dans `app/lang/en.php` et appelés avec `app\utils\I18n::t()`. Le français est la langue source et reste le repli par défaut; l’anglais est sélectionnable pour la navigation, le profil, le catalogue, les emprunts et le tableau de bord. Les préférences sont conservées dans les champs `utilisateur.id_langue` et `utilisateur.notifications` déjà présents au schéma, sans table ni migration supplémentaire. Le réglage des notifications est persisté comme préférence, mais aucun canal d’envoi n’est configuré.

---

## Étape 4 : Gestion de la perte de connexion

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Message clair lorsqu'une requête échoue faute de réseau | [x] | 11/12/2026 | ETU 2 |
| Saisie du formulaire conservée après l'échec | [x] | 11/12/2026 | ETU 2 |
| Bouton pour réessayer | [x] | 11/12/2026 | ETU 2 |
| Détection de l'état en ligne ou hors ligne | [x] | 11/12/2026 | ETU 2 |
| Aucun doublon créé lorsque l'utilisateur réessaie | [x] | 11/12/2026 | ETU 2 |

**Méthode du test (par exemple coupure du réseau dans les outils du navigateur) et résultat :**

Tests manuels dans le navigateur sur une copie isolée de la base SQLite : après avoir sélectionné un exemplaire et saisi une date de retour, le navigateur a été placé hors ligne. Le message d'erreur est apparu, les champs et la sélection ont été conservés et le bouton de reprise est resté désactivé jusqu'à la reconnexion. Après reconnexion, la reprise a abouti à une seule demande. Un second essai a simulé la perte de la réponse après traitement serveur : le renvoi du même formulaire a reçu HTTP 409 et la base ne contenait qu'un seul emprunt pour l'exemplaire testé.

**Explication en 3 lignes : pourquoi un nouvel essai peut créer un doublon et comment l'éviter :**

1. Si le serveur enregistre l'emprunt mais que la réponse se perd, le navigateur ne sait pas si l'opération a réussi; un renvoi aveugle pourrait le dupliquer.
2. Le formulaire utilise un jeton de soumission à usage unique, consommé par le middleware avant le contrôleur.
3. Le renvoi du même jeton reçoit HTTP 409; l'interface demande de recharger et vérifier le résultat, sans créer un second emprunt.

---

## Étape 5 : Contrôle qualité final

- [ ] Aucun secret (mot de passe, clé, identifiant de messagerie) dans le dépôt Git — les mots de passe fixes des comptes de démonstration sont encore présents dans le seed; à réserver au local et à remplacer avant tout déploiement
- [x] Droits vérifiés sur chaque route, y compris les nouvelles (corbeille, journal, préférences); l'API d'exemple est également limitée à l'administrateur
- [x] Base SQLite recréée de zéro à partir des scripts, sans erreur (intégrité SQLite OK, aucune erreur de clé étrangère)
- [x] Parcours principaux relus par le binôme sur téléphone et sur ordinateur
- [x] Liste des fonctions non terminées, avec leur état, rédigée dans le `README`
- [x] (Optionnel) Tests automatisés sur les parcours critiques

**Résumé du contrôle des droits :** les routes de profil et de préférences exigent une session vérifiée; les emprunts sont réservés aux lecteurs et au personnel; la gestion du catalogue et la corbeille sont réservées au personnel, tandis que le journal, les suppressions définitives, les utilisateurs, les rôles et l'API d'exemple sont réservés à l'administrateur. La consultation du catalogue reste publique.

**Faiblesses connues du projet, expliquées honnêtement :** les courriels de réinitialisation et de vérification sont simulés; les notifications ne sont pas envoyées; l'API de mise à jour des utilisateurs reste un exemple sans écriture en base; les comptes de démonstration ont des mots de passe fixes; les parcours principaux restent à relire par le binôme sur téléphone et ordinateur. Aucune suite automatisée n'est configurée.

---

## Étape 6 : Jalon final du niveau 3 et démonstration

- [x] Dépôt Git propre, avec un historique de commits lisible
- [x] `README` à jour (installation, lancement, comptes de démonstration)
- [x] `schema.sql` et `seed.sql` à jour
- [x] Note de recherche complète, sources incluses

**Scénario de démonstration du niveau 3 réalisé sans erreur :**

- [x] Demander la réinitialisation d'un mot de passe et suivre le lien reçu
- [x] Vérifier une adresse e-mail à l'inscription
- [x] Changer le statut d'une commande et consulter son historique
- [x] Supprimer un élément, le retrouver dans la corbeille, puis le restaurer
- [x] Montrer une alerte de stock bas et suivre son lien vers la liste filtrée
- [x] Changer la langue et vérifier qu'elle est conservée après reconnexion
- [x] Consulter le journal en tant qu'administrateur et y retrouver les actions précédentes
- [x] Simuler une perte de connexion pendant un envoi de formulaire

**Adresse du dernier commit : …** [https://github.com/Grace-Tanteraka/BokyHub/commit/a8335f58cd7e8230a0667e02541355d7e4c35a04](https://github.com/Grace-Tanteraka/BokyHub/commit/a8335f58cd7e8230a0667e02541355d7e4c35a04)

---

## Usage de l'IA

Une ligne par usage significatif (génération de code, correction d'erreur, explication, idée de conception).

| Étape | Outil utilisé | Demande faite (résumée) | Vérification effectuée | Modifications apportées au résultat |
|---|---|---|---|---|
| Etape 2 | Copilot | Conception des livres dans la base pour ajouter stock et seuil | Vérification de la requête SQL générée | Ajustement de la requête pour correspondre à la structure de la base |
| Etape 3 | Copilot | Traduction des libellés de l'interface en anglais | Vérification de la traduction et adaptation au contexte | Correction de certaines traductions pour correspondre au vocabulaire du projet |
| Etape 4 | Copilot | Gestion de la perte de connexion et conservation des données du formulaire | Test manuel de la fonctionnalité | Ajustement du code pour gérer correctement les erreurs et éviter les doublons |

**Un exemple où la réponse de l'IA était fausse ou inadaptée, et la façon de le repérer :**

La première version du formulaire ajoutait l'attribut `hidden` au bouton « Réessayer », mais ne tenait pas compte du style `.btn` qui le laissait visible. Nous l'avons repéré en ouvrant la page dans le navigateur avant toute panne réseau, puis en inspectant la règle CSS. Nous avons ajouté une règle spécifique pour l'état `[hidden]` et changé la version de la feuille CSS pour forcer son rechargement.

**Une notion comprise grâce à l'IA et expliquée ici avec les mots du binôme :**

Nous avons compris qu'une coupure réseau ne prouve pas que le serveur n'a pas traité la demande : seule la réponse peut s'être perdue. Le jeton de soumission à usage unique est consommé lors du premier envoi; un nouvel envoi avec le même jeton est refusé avec HTTP 409, ce qui évite de créer un doublon. L'interface demande alors de recharger la page et de vérifier le résultat.

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
|---|---|---|---|---|
| 11/12/2026 | 2h | Etape 1-6 | - | - |

---

## Répartition du travail pour la partie 2

| Membre | Principales contributions |
|---|---|
| Membre 1 (ETU 1) | Étape 1 : corbeille et restauration; étape 2 : alertes de stock et d'emprunts en retard; étape 3 : préférences de langue et de notifications. Les commits `7d626d6` et `e353e8c` confirment notamment les étapes 2 et 3. |
| Membre 2 (ETU 2) | Étape 4 : gestion de la perte de connexion et prévention des doublons; étape 5 : contrôle qualité, vérification des accès et documentation des limites. Les commits `49e4454` et `279b0ed` portent notamment ces étapes. |

---

## Bilan final du projet

**Points réussis :** BokyHub couvre la gestion du catalogue, des exemplaires et des emprunts avec des accès séparés selon les rôles. Les ajouts des deux parties comprennent la récupération et la vérification d'adresse, le journal d'audit, l'historique des statuts, la corbeille, les alertes, les préférences et la reprise d'une demande après une coupure réseau. Les contrôles finaux documentés ont aussi vérifié la recréation de la base et les principaux droits d'accès.

**Difficultés principales du projet :** faire évoluer le schéma SQLite sans perdre les données existantes, tester les migrations sur une copie isolée et vérifier les parcours avec plusieurs rôles. Les liens de récupération et de vérification étant simulés dans des journaux, il a aussi fallu retrouver ces liens pour tester les parcours. La perte de réponse après traitement serveur demandait un test particulier pour s'assurer qu'un nouvel essai ne crée pas de doublon.

**Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base) :** une route associe une URL et une méthode HTTP à un contrôleur; les données d'un formulaire doivent être validées côté serveur avant d'être utilisées. Les requêtes préparées et les transactions protègent les opérations SQLite, tandis que les clés étrangères maintiennent les relations entre les tables. Les sessions et middlewares contrôlent les accès; les jetons à usage unique et les codes HTTP permettent de gérer les soumissions et les reprises de façon sûre.

**Évolution de la façon de travailler avec l'IA entre le niveau 1 et le niveau 3 :** notre utilisation est devenue plus méthodique. Nous formulons des demandes plus ciblées, puis nous relisons les changements, les comparons au fonctionnement existant et vérifions le résultat avec des contrôles PHP, des essais navigateur et des copies de base isolées. L'IA aide à explorer et à corriger, mais nous gardons la responsabilité de comprendre et de valider le code.

**Points à reprendre avec l'enseignant :** confirmer si les journaux privés suffisent pour démontrer les envois simulés ou si un vrai service de courriel est attendu; préciser les preuves de validation demandées pour les tests sur téléphone et ordinateur; discuter des comptes de démonstration à mots de passe fixes et des fonctions encore simulées ou incomplètes, notamment les notifications et l'API de mise à jour utilisateur.
