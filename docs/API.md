# API des commandes

Les exemples utilisent `http://localhost:8000` comme adresse de base. Les réponses sont des exemples : les données et les identifiants dépendent de la base utilisée. Les corps des requêtes sont au format JSON.

## Routes v1

| Verbe | Adresse | Description | Codes de retour |
|---|---|---|---|
| `GET` | `/api/v1/commandes` | Liste toutes les commandes, sans filtre ni pagination. | `200` |
| `GET` | `/api/v1/commandes/{id}` | Renvoie une commande. | `200`, `404` |
| `POST` | `/api/v1/commandes` | Crée une commande. | `201`, `400`, `422` |
| `PUT` | `/api/v1/commandes/{id}` | Modifie les champs fournis d'une commande. | `200`, `400`, `422` |
| `DELETE` | `/api/v1/commandes/{id}` | Supprime une commande. | `200`, `400` |

Toutes les réponses v1 incluent les en-têtes de dépréciation décrits plus bas. Les erreurs utilisent la forme `{"erreur":"..."}`; les erreurs de validation renvoient les détails dans `erreurs`.

### Lister les commandes

```bash
curl -i http://localhost:8000/api/v1/commandes
```

```http
HTTP/1.1 200 OK
Content-Type: application/json

[{"id":1,"id_utilisateur":3,"date_emprunt":"2026-11-27","date_retour_prevue":"2026-12-11","date_retour_reelle":null,"status":"delivered","total_price":55000}]
```

### Lire une commande

```bash
curl -i http://localhost:8000/api/v1/commandes/1
```

```http
HTTP/1.1 200 OK
Content-Type: application/json

{"id":1,"id_utilisateur":3,"date_emprunt":"2026-11-27","date_retour_prevue":"2026-12-11","date_retour_reelle":null,"status":"delivered","total_price":55000}
```

Un identifiant inexistant renvoie `404` avec `{"erreur":"Emprunt 99999 introuvable"}`.

### Créer une commande

```bash
curl -i -X POST http://localhost:8000/api/v1/commandes \
  -H "Content-Type: application/json" \
  -d '{"id_utilisateur":1,"id_exemplaires":[1],"date_emprunt":"2026-12-15","date_retour_prevue":"2026-12-22","id_createur":1}'
```

```http
HTTP/1.1 201 Created
Location: /api/v1/commandes/10
Content-Type: application/json

{"id":10}
```

### Modifier une commande

```bash
curl -i -X PUT http://localhost:8000/api/v1/commandes/10 \
  -H "Content-Type: application/json" \
  -d '{"date_retour_prevue":"2026-12-25"}'
```

```http
HTTP/1.1 200 OK
Content-Type: application/json

{"message":"Emprunt 10 modifié avec succès"}
```

### Supprimer une commande

```bash
curl -i -X DELETE http://localhost:8000/api/v1/commandes/10
```

```http
HTTP/1.1 200 OK
Content-Type: application/json

{"message":"Emprunt 10 supprimé avec succès"}
```

## Routes v2

| Verbe | Adresse | Description | Codes de retour |
|---|---|---|---|
| `GET` | `/api/v2/commandes` | Liste les commandes; accepte `page`, `limite` et `statut`. | `200` |
| `GET` | `/api/v2/commandes/{id}` | Renvoie une commande. | `200`, `404` |
| `POST` | `/api/v2/commandes` | Crée une commande avec le champ `date_commande`. | `201`, `400`, `422` |
| `PUT` | `/api/v2/commandes/{id}` | Modifie les champs fournis d'une commande. | `200`, `400`, `422` |
| `DELETE` | `/api/v2/commandes/{id}` | Supprime une commande. | `200`, `400` |

Les erreurs v2 utilisent la forme `{"erreur":{"code":"...","message":"...","champs":{...}}}`. Les paramètres de liste par défaut sont `page=1` et `limite=10`; `limite` est plafonnée à 100. Le filtre `statut` est facultatif.

### Lister les commandes

```bash
curl -i "http://localhost:8000/api/v2/commandes?page=1&limite=2&statut=delivered"
```

```http
HTTP/1.1 200 OK
Content-Type: application/json

{"data":[{"id":1,"client":"","montant":{"valeur":55000,"devise":"MGA"},"statut":"delivered","date_commande":"2026-11-27"},{"id":2,"client":"","montant":{"valeur":25000,"devise":"MGA"},"statut":"delivered","date_commande":"2026-12-14"}],"meta":{"page":1,"limite":2,"total":8}}
```

### Lire une commande

```bash
curl -i http://localhost:8000/api/v2/commandes/1
```

```http
HTTP/1.1 200 OK
Content-Type: application/json

{"id":1,"id_utilisateur":3,"date_emprunt":"2026-11-27","date_retour_prevue":"2026-12-11","date_retour_reelle":null,"status":"delivered","total_price":55000}
```

À la différence de la liste v2, le détail renvoie actuellement la ligne brute de la base. Un identifiant inexistant renvoie `404` avec `{"erreur":{"code":"INTROUVABLE","message":"Emprunt 99999 introuvable.","champs":{}}}`.

### Créer une commande

```bash
curl -i -X POST http://localhost:8000/api/v2/commandes \
  -H "Content-Type: application/json" \
  -d '{"id_utilisateur":1,"id_exemplaires":[1],"date_commande":"2026-12-15","date_retour_prevue":"2026-12-22"}'
```

```http
HTTP/1.1 201 Created
Location: /api/v2/commandes/10
Content-Type: application/json

{"id":10}
```

### Modifier une commande

```bash
curl -i -X PUT http://localhost:8000/api/v2/commandes/10 \
  -H "Content-Type: application/json" \
  -d '{"date_commande":"2026-12-15","date_retour_prevue":"2026-12-25"}'
```

```http
HTTP/1.1 200 OK
Content-Type: application/json

{"message":"Emprunt 10 modifié avec succès"}
```

### Supprimer une commande

```bash
curl -i -X DELETE http://localhost:8000/api/v2/commandes/10
```

```http
HTTP/1.1 200 OK
Content-Type: application/json

{"message":"Emprunt 10 supprimé avec succès"}
```

Une route ou une version API inconnue renvoie `404` en JSON, par exemple `{"erreur":"Route introuvable"}` pour `/api/v9/commandes`.

## Différences entre v1 et v2

| Changement | v1 | v2 |
|---|---|---|
| Enveloppe de la liste | Tableau JSON direct : `[ {...}, {...} ]` | Objet avec données et métadonnées : `{"data":[...],"meta":{...}}` |
| Champ de date | `date_emprunt` dans les données brutes (nommé `date_cmd` dans le cahier) | `date_commande` dans la liste et à la création |
| Forme du montant dans la liste | Montant scalaire dans les données brutes (`total_price`) | Objet `montant` avec `valeur` et `devise` (MGA) |
| Pagination | Aucune | `?page=1&limite=10`, avec `meta` |
| Filtre | Aucun | Filtre facultatif `?statut=...` |
| Format d'erreur | `{"erreur":"..."}` et `{"erreurs":{...}}` pour la validation | `{"erreur":{"code":"...","message":"...","champs":{...}}}` |

## Dépréciation et retrait

- **Dépréciation de la v1 :** annoncée le 17 décembre 2026. Les réponses v1 portent `Deprecation: true`.
- **Retrait prévu (`Sunset`) :** le 30 juin 2027 à 23:59:59 GMT (`Wed, 30 Jun 2027 23:59:59 GMT`).
- **Version de remplacement :** l'en-tête `Link` indique `</api/v2>; rel="successor-version"`.

## Conseil de migration

Remplacer `/api/v1` par `/api/v2`, puis adapter le décodage de la liste à `data` et `meta`.
Renommer `date_emprunt` en `date_commande` et lire le montant dans `montant.valeur` avec sa devise.
Gérer la pagination et le filtre facultatifs, ainsi que la structure d'erreur v2.
Vérifier le format du détail v2 : il renvoie actuellement les champs bruts de la base, contrairement à la liste.
