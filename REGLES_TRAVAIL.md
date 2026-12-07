# REGLES DE TRAVAIL (branches, messages de commit)

## Branches

- La branche principale est `main`.
- Les branches de développement sont créées à partir de `main` sous la branche `dev`. Chaque membre crée sa propre branche de travail à partir de `dev` pour chaque fonctionnalité ou tâche.
- Le nom de la branche de travail doit être explicite et refléter la fonctionnalité ou la tâche en cours (exemple : `feature/ajout-utilisateur`, `bugfix/correction-erreur-404`).
- On merge les branches de travail dans `dev` une fois la fonctionnalité ou la tâche terminée et testée.
- On merge `dev` dans `main` uniquement lorsque toutes les fonctionnalités prévues pour chaque besoin sont terminées et testées.

## Messages de commit

| Type de commit | Format du message | Exemple |
|---|---|---|
| `feat` | `feat: description de la nouvelle fonctionnalité` | `feat: ajout de la fonctionnalité de recherche d'utilisateurs` |
| `fix` | `fix: description de la correction de bug` | `fix: correction du bug de chargement des images` |
| `docs` | `docs: description de la mise à jour de la documentation` | `docs: mise à jour du README` |
| `style` | `style: description du changement de style` | `style: formatage du code` |
| `refactor` | `refactor: description de la refactorisation` | `refactor: refactoring de la classe User` |
| `test` | `test: description de l'ajout ou modification de tests` | `test: ajout de tests unitaires pour la classe User` |