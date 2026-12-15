# Suivi — TP Webservices REST avec versions

**Binôme** : Ju4n-tamby (4094) - Grace-Tanteraka (4178)
**Classe / promotion** : P18
**Dépôt Git** : [https://github.com/Grace-Tanteraka/BokyHub.git](https://github.com/Grace-Tanteraka/BokyHub.git)

> Remplissez ce fichier au fil du TP, après chaque partie. Il sera récupéré en fin de séance.
> Statuts possibles : `À faire` · `En cours` · `Fait` · `Bloqué`

---

## 1. Avancement

| Partie | Intitulé | Statut | Temps passé (min) | Commit (hash court) |
|--------|----------|--------|-------------------|---------------------|
| 0 | Préparation | Fait | 15 | 81a1463 |
| 1 | Isoler le modèle | Fait | 0 | |
| 2 | Première route API v1 | Fait | 20 | 803bfac|
| 3 | Codes HTTP et erreurs JSON | En cours | | dc6a82e|
| 4 | POST, PUT, DELETE | À faire | | |
| 5 | Validation et format d'erreur v1 | À faire | | |
| 6 | Pourquoi versionner (exercice) | À faire | | |
| 7 | Version 2 | À faire | | |
| 8 | Dépréciation de la v1 | À faire | | |
| 9 | Documentation | À faire | | |
| 10 | Facultatif | À faire | | |

---

## 2. Preuves de fonctionnement

Collez, pour chaque partie terminée, la commande `curl` utilisée et les premières lignes de la réponse (code de statut compris).

### Partie 2 — `GET /api/v1/commandes`

```
❯ curl -i http://localhost:8000/api/v1/commandes

HTTP/1.1 200 OK
Host: localhost:8000
Date: Tue, 15 Dec 2026 07:24:28 GMT
Connection: close
X-Powered-By: PHP/8.5.4
Set-Cookie: PHPSESSID=8733ecc6673d3a0157369f002ba2116a; path=/; HttpOnly; SameSite=Lax
Expires: Thu, 19 Nov 1981 08:52:00 GMT
Cache-Control: no-store, no-cache, must-revalidate
Pragma: no-cache
Set-Cookie: tracy-session=ab029f37ff; expires=Wed, 15 Dec 2027 13:24:28 GMT; Max-Age=31557600; path=/; HttpOnly; SameSite=Lax
Content-Type: application/json

[{"id":1,"id_utilisateur":3,"date_emprunt":"2026-11-21","date_retour_prevue":"2026-12-05","date_retour_reelle":null,"status":"delivered","total_price":55000},{"id":2,"id_utilisateur":4,"date_emprunt":"2026-12-08","date_retour_prevue":"2026-12-22","date_retour_reelle":null,"status":"delivered","total_price":25000},{"id":3,"id_utilisateur":3,"date_emprunt":"2026-12-06","date_retour_prevue":"2026-12-20","date_retour_reelle":null,"status":"delivered","total_price":45000},{"id":4,"id_utilisateur":4,"date_emprunt":"2026-12-10","date_retour_prevue":"2026-12-24","date_retour_reelle":null,"status":"delivered","total_price":15000},{"id":5,"id_utilisateur":3,"date_emprunt":"2026-11-11","date_retour_prevue":"2026-11-25","date_retour_reelle":"2026-11-23","status":"delivered","total_price":18000},{"id":6,"id_utilisateur":4,"date_emprunt":"2026-11-01","date_retour_prevue":"2026-11-15","date_retour_reelle":"2026-11-14","status":"delivered","total_price":32000}]%      

❯ curl -i http://localhost:8000/api/v1/inconnu
HTTP/1.1 404 Not Found
Host: localhost:8000
Date: Tue, 15 Dec 2026 07:55:49 GMT
Connection: close
X-Powered-By: PHP/8.5.4
Set-Cookie: PHPSESSID=ecad95c3dc4b8148b35321c618dd2654; path=/; HttpOnly; SameSite=Lax
Expires: Thu, 19 Nov 1981 08:52:00 GMT
Cache-Control: no-store, no-cache, must-revalidate
Pragma: no-cache
Set-Cookie: tracy-session=d6f2a06739; expires=Wed, 15 Dec 2027 13:55:49 GMT; Max-Age=31557600; path=/; HttpOnly; SameSite=Lax
Content-Type: application/json

{"erreur":"Route introuvable"}%
```

### Partie 3 — 404 JSON

```
> curl -i http://localhost:8000/api/v1/commandes/99999 
HTTP/1.1 404 Not Found
Host: localhost:8000
Date: Tue, 15 Dec 2026 07:32:53 GMT
Connection: close
X-Powered-By: PHP/8.3.6
Set-Cookie: PHPSESSID=a3ercpdras87b8endovkpo7v0t; path=/; HttpOnly; SameSite=Lax
Expires: Thu, 19 Nov 1981 08:52:00 GMT
Cache-Control: no-store, no-cache, must-revalidate
Pragma: no-cache
Set-Cookie: tracy-session=5b79987b36; expires=Wed, 15 Dec 2027 13:32:53 GMT; Max-Age=31557600; path=/; HttpOnly
Content-Type: application/json

{"erreur":"Emprunt 99999 introuvable"}

> 
```

### Partie 4 — POST / PUT / DELETE

```
(commandes + codes de statut obtenus)
```

### Partie 5 — Validation (400)

```
(commande + réponse)
```

### Partie 7 — Liste v2 avec pagination et filtre

```
(commande + réponse)
```

### Partie 8 — En-têtes de dépréciation sur la v1

```
(commande + en-têtes reçus)
```

---

## 3. Exercice de la partie 6 : classement des changements

| # | Changement | Compatible ou cassant | Justification (1 phrase) |
|---|------------|-----------------------|--------------------------|
| 1 | Ajouter le champ `email` | | |
| 2 | Renommer `date_cmd` en `date_commande` | | |
| 3 | Passer `montant` à un objet `{valeur, devise}` | | |
| 4 | Ajouter le paramètre facultatif `?statut=` | | |
| 5 | Entourer la liste d'un objet `{ "data": [...] }` | | |
| 6 | Renvoyer 404 au lieu d'une liste vide | | |

---

## 4. Questions de réflexion

**Partie 2 — Que renvoie l'API quand la table est vide ? Est-ce du JSON valide ?**

…

**Partie 7 — Pourquoi n'est-il pas nécessaire de dupliquer le SQL entre la v1 et la v2 ?**

…

**Partie 7 — Où modifier le code si une nouvelle règle de validation apparaît ? Combien de fichiers sont concernés ?**

…

**Partie 7 — Quel changement du cahier aurait pu être ajouté à la v1 sans la casser ? Pourquoi ne l'a-t-on pas fait ?**

…

---

## 5. Test de non-régression de la v1

| Appel testé | Réponse identique avant/après la v2 ? (oui/non) | Si non, correction apportée |
|-------------|-----------------------------------------------|-----------------------------|
| Liste | | |
| Un élément | | |
| Élément inexistant (404) | | |
| Création | | |
| Validation (400) | | |
| Suppression | | |

---

## 6. Difficultés rencontrées

| Partie | Difficulté | Solution trouvée (ou question restée ouverte) |
|--------|------------|-----------------------------------------------|
| | | |
| | | |
| | | |

---

## 7. Usage de l'IA

L'IA est autorisée. Notez chaque usage significatif.

| Partie | Outil utilisé | Demande formulée (résumé) | Réponse utilisée telle quelle, adaptée ou rejetée ? | Vérification faite (test, lecture, curl) |
|--------|---------------|---------------------------|------------------------------------------------------|-------------------------------------------|
| | | | | |
| | | | | |
| | | | | |

Question : citez une proposition de l'IA que vous avez dû corriger, et expliquez l'erreur.

…

---

## 8. Répartition du travail dans le binôme

| Membre | Parties principalement réalisées | Parties relues ou testées pour l'autre |
|--------|----------------------------------|----------------------------------------|
| | | |
| | | |

---

## 9. Bilan

**Trois notions retenues :**

1. …
2. …
3. …

**Une chose à améliorer dans votre API si vous aviez deux heures de plus :**

…


