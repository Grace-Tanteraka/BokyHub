#!/bin/bash
BASE=http://localhost:8000/api/v1

curl -sS -D - "$BASE/commandes" -o /tmp/v1_liste.json
curl -s "$BASE/commandes/1" > /tmp/v1_une.json
curl -s "$BASE/commandes/99999" > /tmp/v1_404.json
curl -s "$BASE/inconnu" > /tmp/v1_route_inconnue.json

curl -s -X POST "$BASE/commandes" \
  -H "Content-Type: application/json" \
  -d '{
    "id_utilisateur": 1,
    "id_exemplaires": [1],
    "date_emprunt": "2026-12-15",
    "date_retour_prevue": "2026-12-22",
    "id_createur": 1
  }' > /tmp/v1_creation.json

curl -s -X PUT "$BASE/commandes/7" \
  -H "Content-Type: application/json" \
  -d '{"date_retour_prevue":"2026-12-25"}' > /tmp/v1_modification.json

curl -s -X DELETE "$BASE/commandes/7" > /tmp/v1_suppression.json

curl -s -X POST "$BASE/commandes" \
  -H "Content-Type: application/json" \
  -d '{"id_utilisateur":0,"id_exemplaires":[],"date_emprunt":"2026-12-15","date_retour_prevue":"2026-12-14","status":"inconnu"}' \
  > /tmp/v1_validation.json
