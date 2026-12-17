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
| 3 | Codes HTTP et erreurs JSON | Fait | 30| dc6a82e|
| 4 | POST, PUT, DELETE | Fait | 40 | 6c0371b|
| 5 | Validation et format d'erreur v1 | Fait | 10| 9672bc1|
| 6 | Pourquoi versionner (exercice) | Fait | 5 | 54b4cfc|
| 7 | Version 2 | Fait | 30| 750b46a|
| 8 | Dépréciation de la v1 | Fait | 25| 8c8745e|
| 9 | Documentation | Fait | 20| b25541f|
| 10 | Facultatif | En cours | | |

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
# Création
❯ curl -i -X POST http://localhost:8000/api/v1/commandes \
  -H "Content-Type: application/json" \
  -d '{
    "id_utilisateur": 1,
    "id_exemplaires": [1],
    "date_emprunt": "2026-12-15",
    "date_retour_prevue": "2026-12-22",
    "id_createur": 1
  }'
HTTP/1.1 201 Created
Host: localhost:8000
Date: Tue, 15 Dec 2026 08:29:38 GMT
Connection: close
X-Powered-By: PHP/8.5.4
Set-Cookie: PHPSESSID=b262cf7f8395fe4bf64e0fbb248e8e38; path=/; HttpOnly; SameSite=Lax
Expires: Thu, 19 Nov 1981 08:52:00 GMT
Cache-Control: no-store, no-cache, must-revalidate
Pragma: no-cache
Set-Cookie: tracy-session=c080ddbb88; expires=Wed, 15 Dec 2027 14:29:38 GMT; Max-Age=31557600; path=/; HttpOnly; SameSite=Lax
Location: /api/v1/commandes/7
Content-Type: application/json

{"id":7}%    

# Modification (champs acceptés : id_utilisateur, date_emprunt,
# date_retour_prevue, date_retour_reelle et status)
❯ curl -i -X PUT http://localhost:8000/api/v1/commandes/7 \
  -H "Content-Type: application/json" \
  -d '{"date_retour_prevue":"2026-12-25"}'
HTTP/1.1 200 OK
Host: localhost:8000
Date: Tue, 15 Dec 2026 08:37:10 GMT
Connection: close
X-Powered-By: PHP/8.5.4
Set-Cookie: PHPSESSID=3b213d7454b2be8d1b144318061fca21; path=/; HttpOnly; SameSite=Lax
Expires: Thu, 19 Nov 1981 08:52:00 GMT
Cache-Control: no-store, no-cache, must-revalidate
Pragma: no-cache
Set-Cookie: tracy-session=f1b8a78287; expires=Wed, 15 Dec 2027 14:37:10 GMT; Max-Age=31557600; path=/; HttpOnly; SameSite=Lax
Content-Type: application/json

{"message":"Emprunt 7 modifi\u00e9 avec succ\u00e8s"}%  

# Suppression
❯ curl -i -X DELETE http://localhost:8000/api/v1/commandes/7
HTTP/1.1 200 OK
Host: localhost:8000
Date: Tue, 15 Dec 2026 08:38:12 GMT
Connection: close
X-Powered-By: PHP/8.5.4
Set-Cookie: PHPSESSID=1ab3759adaec5644eff49b99525e2e2c; path=/; HttpOnly; SameSite=Lax
Expires: Thu, 19 Nov 1981 08:52:00 GMT
Cache-Control: no-store, no-cache, must-revalidate
Pragma: no-cache
Set-Cookie: tracy-session=162e6ba4a3; expires=Wed, 15 Dec 2027 14:38:12 GMT; Max-Age=31557600; path=/; HttpOnly; SameSite=Lax
Content-Type: application/json

{"message":"Emprunt 7 supprim\u00e9 avec succ\u00e8s"}%    
```

### Partie 5 — Validation (400)

```
❯ curl -i -X POST http://localhost:8000/api/v1/commandes \
  -H "Content-Type: application/json" \
  -d '{"id_utilisateur":0,"id_exemplaires":[],"date_emprunt":"2026-12-15","date_retour_prevue":"2026-12-14","status":"inconnu"}'
HTTP/1.1 422 Unprocessable Entity
Host: localhost:8000
Date: Tue, 15 Dec 2026 08:47:21 GMT
Connection: close
X-Powered-By: PHP/8.5.4
Set-Cookie: PHPSESSID=0e1f88d2159c12f302f580d5d6347975; path=/; HttpOnly; SameSite=Lax
Expires: Thu, 19 Nov 1981 08:52:00 GMT
Cache-Control: no-store, no-cache, must-revalidate
Pragma: no-cache
Set-Cookie: tracy-session=e156261c2f; expires=Wed, 15 Dec 2027 14:47:21 GMT; Max-Age=31557600; path=/; HttpOnly; SameSite=Lax
Content-Type: application/json

{"erreurs":{"id_utilisateur":"Utilisateur obligatoire ou invalide.","id_exemplaires":"Au moins un exemplaire est obligatoire.","date_retour_prevue":"La date de retour pr\u00e9vue doit \u00eatre post\u00e9rieure ou \u00e9gale \u00e0 la date d\u2019emprunt.","status":"Statut non autoris\u00e9."}}%                                                                                              
```

### Partie 7 — Liste v2 avec pagination et filtre

```
curl -s "http://localhost:8000/api/v2/commandes?page=1&limite=5&statut=delivered"
{"data":[{"id":1,"client":"","montant":{"valeur":55000,"devise":"MGA"},"statut":"delivered","date_commande":"2026-11-21"},{"id":2,"client":"","montant":{"valeur":25000,"devise":"MGA"},"statut":"delivered","date_commande":"2026-12-08"},{"id":3,"client":"","montant":{"valeur":45000,"devise":"MGA"},"statut":"delivered","date_commande":"2026-12-06"},{"id":4,"client":"","montant":{"valeur":15000,"devise":"MGA"},"statut":"delivered","date_commande":"2026-12-10"},{"id":5,"client":"","montant":{"valeur":18000,"devise":"MGA"},"statut":"delivered","date_commande":"2026-11-11"}],"meta":{"page":1,"limite":5,"total":6}}
```

### Partie 8 — En-têtes de dépréciation sur la v1

```
❯ curl -i http://localhost:8000/api/v1/commandes | head -n 15
  % Total    % Received % Xferd  Average Speed  Time    Time    Time   Current
                                 Dload  Upload  Total   Spent   Left   Speed
100    959   0    959   0      0 293.2k      0                              0
HTTP/1.1 200 OK
Host: localhost:8000
Date: Thu, 17 Dec 2026 20:18:42 GMT
Connection: close
X-Powered-By: PHP/8.5.4
Set-Cookie: PHPSESSID=8c8f82cfa4246d82799366f06155732f; path=/; HttpOnly; SameSite=Lax
Expires: Thu, 19 Nov 1981 08:52:00 GMT
Cache-Control: no-store, no-cache, must-revalidate
Pragma: no-cache
Set-Cookie: tracy-session=e80cda77fd; expires=Sat, 18 Dec 2027 02:18:42 GMT; Max-Age=31557600; path=/; HttpOnly; SameSite=Lax
Deprecation: true
Sunset: Wed, 30 Jun 2027 23:59:59 GMT
Link: </api/v2>; rel="successor-version"
Content-Type: application/json

```

---

## 3. Exercice de la partie 6 : classement des changements

| # | Changement | Compatible ou cassant | Justification (1 phrase) |
|---|------------|-----------------------|--------------------------|
| 1 | Ajouter le champ `email` | Compatible | Les clients qui n'utilisent pas ce nouveau champ continuent de lire les champs existants. |
| 2 | Renommer `date_cmd` en `date_commande` | Cassant | Les clients qui attendent `date_cmd` ne trouvent plus ce champ dans la réponse. |
| 3 | Passer `montant` à un objet `{valeur, devise}` | Cassant | Le type et la structure de `montant` changent, ce qui casse les clients qui le traitent comme un nombre. |
| 4 | Ajouter le paramètre facultatif `?statut=` | Compatible | Les requêtes existantes sans ce paramètre gardent le même comportement. |
| 5 | Entourer la liste d'un objet `{ "data": [...] }` | Cassant | Les clients qui attendent directement un tableau reçoivent désormais un objet. |
| 6 | Renvoyer 404 au lieu d'une liste vide | Cassant | Les clients qui attendent un 200 et un tableau vide en l'absence de résultats doivent changer leur traitement. |

---

## 4. Questions de réflexion

**Partie 2 — Que renvoie l'API quand la table est vide ? Est-ce du JSON valide ?**
> Quand la table est vide, l'API renvoie un tableau vide `[]`, ce qui est du JSON valide.
…

**Partie 7 — Pourquoi n'est-il pas nécessaire de dupliquer le SQL entre la v1 et la v2 ?**
On accede au meme base et au meme table, donc on peut reutiliser le meme code SQL pour les deux versions.
…

**Partie 7 — Où modifier le code si une nouvelle règle de validation apparaît ? Combien de fichiers sont concernés ?**
On modifie le code dans le fichier `CommandeModel.php` pour ajouter la nouvelle règle de validation. Un seul fichier est concerné.
…

**Partie 7 — Quel changement du cahier aurait pu être ajouté à la v1 sans la casser ? Pourquoi ne l'a-t-on pas fait ?**
Le filtre optionnel (#5) aurait pu être ajouté à la v1 sans la casser : les anciennes requêtes, sans ?statut=..., auraient gardé le même résultat. Il a été réservé à la v2 pour garder la v1 inchangée et illustrer comment versionner l’API ; techniquement, ce changement seul n’imposait pas une nouvelle version.
…

---

## 5. Test de non-régression de la v1

| Appel testé | Réponse identique avant/après la v2 ? (oui/non) | Si non, correction apportée |
|-------------|-----------------------------------------------|-----------------------------|
| Liste | oui | |
| Un élément | oui | |
| Élément inexistant (404) | oui | |
| Création | oui | |
| Validation (400) | oui | |
| Suppression | oui | |

---

## 6. Difficultés rencontrées

| Partie | Difficulté | Solution trouvée (ou question restée ouverte) |
|--------|------------|-----------------------------------------------|
| 4| ($id) must be of type int | On a retirer le type int sur $id |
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

