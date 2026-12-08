# Design System — BokyHub

Ce document définit les règles visuelles, typographiques et ergonomiques de l'application de gestion de bibliothèque **BokyHub** (architecture Bootstrap + Font Awesome + CSS personnalisé + JS).

## 1. Identité visuelle & Principes

* **Ambiance** : éditoriale, calme, chaleureuse et structurée (inspirée d'une salle de lecture moderne).
* **Lisibilité** : contraste élevé pour le texte, fonds légèrement teintés (`#FAF8F5`) pour éviter la fatigue visuelle liée au blanc pur.
* **Accessibilité** : les retours visuels (succès, avertissement, erreur) associent systématiquement une **icône Font Awesome**, un **texte explicite** et une **couleur** (jamais la couleur seule).

## 2. Palette de couleurs

| Rôle | Variable CSS | Code Hex | Usage principal |
|---|---|---|---|
| **Fond principal** | `--bh-bg` | `#FAF8F5` | Arrière-plan général des pages |
| **Surface / Cartes** | `--bh-surface` | `#FFFFFF` | Cartes, tableaux, formulaires, modales |
| **Surface secondaire** | `--bh-surface-alt` | `#F2EFE9` | En-têtes de tableaux, zones de filtres, états vides |
| **Couleur primaire** | `--bh-primary` | `#1E4D3B` | Boutons principaux, liens actifs, éléments d'identité |
| **Primaire (survol)** | `--bh-primary-dark` | `#15382B` | États `:hover` et `:active` des éléments primaires |
| **Accent secondaire** | `--bh-accent` | `#C87D28` | Mise en valeur éditoriale, badges spéciaux, repères |
| **Texte principal** | `--bh-text` | `#1F2421` | Titres et texte courant |
| **Texte secondaire** | `--bh-text-muted` | `#5C6660` | Métadonnées, légendes, années de publication |
| **Bordures** | `--bh-border` | `#E1DDD4` | Séparateurs, bordures de cartes et champs |
| **Succès** | `--bh-success` | `#2E7D32` | Exemplaires disponibles, confirmations d'actions |
| **Avertissement** | `--bh-warning` | `#B45309` | Emprunts en cours, alertes modérées |
| **Danger** | `--bh-danger` | `#B91C1C` | Emprunts en retard, suppressions, erreurs serveur |

## 3. Typographie

| Rôle | Variable CSS | Police | Graisses | Usage |
|---|---|---|---|---|
| **Titres & Marque** | `--font-serif` | `Fraunces` (fallback `Georgia, serif`) | `600`, `700` | Logo BokyHub, titres de pages (`h1`–`h3`), titres de livres en détail |
| **Interface & Corps** | `--font-sans` | `Plus Jakarta Sans` (fallback `system-ui, sans-serif`) | `400`, `500`, `600`, `700` | Navigation, tableaux, formulaires, boutons, paragraphes |
| **Codes & IDs** | `--font-mono` | `JetBrains Mono` (fallback `monospace`) | `500` | Codes d'exemplaires (`BK-0001`), identifiants techniques |

### Échelle typographique indicative

* **`h1` (Titre de page)** : `1.85rem` (`~30px`), graisse `700`, police serif.
* **`h2` (Titre de section)** : `1.4rem` (`~22px`), graisse `600`, police serif.
* **Texte courant & tableaux** : `0.95rem` (`~15px`), interlignage `1.6`, police sans-serif.
* **Métadonnées & aides de formulaire** : `0.85rem` (`~13.5px`), couleur `--bh-text-muted`.

## 4. Iconographie (Font Awesome Free 6)

Les icônes utilisent **Font Awesome** (`fa-solid`) avec `aria-hidden="true"` lorsqu'elles accompagnent un libellé textuel.

### Convention des icônes par usage

| Contexte | Icône | Classe Font Awesome |
|---|---|---|
| **Marque / Catalogue / Livre** | Livre ouvert / Livre | `fa-solid fa-book-open` / `fa-solid fa-book` |
| **Catégories / Étiquettes** | Étiquette | `fa-solid fa-tag` |
| **Utilisateurs / Lecteurs** | Utilisateur(s) | `fa-solid fa-user` / `fa-solid fa-users` |
| **Emprunts / Retours** | Échange / Calendrier | `fa-solid fa-right-left` / `fa-solid fa-calendar-check` |
| **Tableau de bord** | Graphique / Jauge | `fa-solid fa-chart-pie` |
| **Ajouter / Créer** | Plus | `fa-solid fa-plus` |
| **Voir le détail** | Œil | `fa-solid fa-eye` |
| **Modifier / Éditer** | Crayon | `fa-solid fa-pen-to-square` |
| **Supprimer / Corbeille** | Poubelle | `fa-solid fa-trash` |
| **Restaurer** | Flèche retour arrière | `fa-solid fa-rotate-left` |
| **Rechercher** | Loupe | `fa-solid fa-magnifying-glass` |
| **Retour / Navigation** | Flèche gauche | `fa-solid fa-arrow-left` |
| **Succès / Disponible** | Coche cercle | `fa-solid fa-circle-check` |
| **Avertissement / Retard** | Triangle attention | `fa-solid fa-triangle-exclamation` |
| **Erreur / Bloque** | Croix cercle | `fa-solid fa-circle-xmark` |
| **État vide (aucun résultat)** | Boîte ouverte | `fa-solid fa-box-open` |

### Exemple d'intégration dans les boutons et alertes

```html
<!-- Bouton principal -->
<a href="/livres/creer" class="btn btn-bh-primary">
    <i class="fa-solid fa-plus me-1" aria-hidden="true"></i> Ajouter un livre
</a>

<!-- Boutons d'actions de ligne -->
<a href="/livres/1" class="btn btn-sm btn-outline-secondary" title="Détail">
    <i class="fa-solid fa-eye" aria-hidden="true"></i>
</a>
<a href="/livres/1/modifier" class="btn btn-sm btn-outline-primary" title="Modifier">
    <i class="fa-solid fa-pen-to-square" aria-hidden="true"></i>
</a>
<button type="submit" class="btn btn-sm btn-outline-danger" title="Supprimer">
    <i class="fa-solid fa-trash" aria-hidden="true"></i>
</button>

<!-- Message flash de succès -->
<div class="alert alert-success d-flex align-items-center" role="alert">
    <i class="fa-solid fa-circle-check me-2" aria-hidden="true"></i>
    <span>Le livre a bien été enregistré.</span>
</div>
```

## 5. Composants principaux

1. **Barre de navigation (`Navbar`)**
   * Fond `--bh-surface` avec bordure inférieure `--bh-border`.
   * Nom du projet **BokyHub** à gauche en `--font-serif` (`--bh-primary`) accompagné de `fa-solid fa-book-open`, liens de navigation principaux, et menu compte/connexion à droite.
2. **En-tête de page (`Page Header`)**
   * Titre de la page à gauche + bouton d'action principal à droite (ex. `fa-plus` + *Ajouter un livre* en `.btn-bh-primary`).
3. **Cartes (`Cards`)**
   * Fond `#FFFFFF`, bordure `1px solid var(--bh-border)`, coins arrondis `10px`, ombre légère.
4. **Tableaux de données (`Tables`)**
   * En-tête sur fond `--bh-surface-alt`, lignes espacées, titre cliquable vers la fiche détail, catégorie sous forme de badge discret (`fa-tag`), actions groupées à droite (`fa-eye`, `fa-pen-to-square`, `fa-trash`).
5. **Formulaires & Validation**
   * Labels placés au-dessus des champs, indication claire des champs obligatoires (`*`).
   * En cas d'erreur de validation serveur : bordure rouge (`is-invalid`) et message précis avec `fa-circle-xmark` affiché sous le champ concerné, tout en conservant les saisies valides.
6. **Pagination**
   * Navigation claire avec icônes `fa-chevron-left` / `fa-chevron-right`, numéros de pages et mise en évidence de la page active (`--bh-primary`).
7. **Messages de retour (`Alerts` / Flash)**
   * Bannière en haut du contenu associant icône Font Awesome (`fa-circle-check`, `fa-triangle-exclamation`, `fa-circle-xmark`) et texte clair.
8. **État vide (`Empty State`)**
   * Encadré en pointillés (`1px dashed var(--bh-border)`), icône `fa-solid fa-box-open fa-2x`, message explicite (ex. *« Aucun livre enregistré pour le moment »*) et bouton d'action principal.
9. **Confirmation de suppression**
   * Demande de confirmation explicite via boîte de dialogue JS `confirm(...)` avant soumission du formulaire `POST` de suppression logique.

## 6. Feuille de base CSS (`public/assets/css/bokyhub.css`)

```css
:root {
  --bh-bg: #FAF8F5;
  --bh-surface: #FFFFFF;
  --bh-surface-alt: #F2EFE9;
  --bh-primary: #1E4D3B;
  --bh-primary-dark: #15382B;
  --bh-accent: #C87D28;
  --bh-text: #1F2421;
  --bh-text-muted: #5C6660;
  --bh-border: #E1DDD4;
  --bh-success: #2E7D32;
  --bh-warning: #B45309;
  --bh-danger: #B91C1C;

  --font-serif: 'Fraunces', Georgia, serif;
  --font-sans: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
  --font-mono: 'JetBrains Mono', monospace;

  --bh-radius: 10px;
  --bh-shadow: 0 2px 10px rgba(31, 36, 33, 0.05);
}

body {
  background-color: var(--bh-bg);
  color: var(--bh-text);
  font-family: var(--font-sans);
  line-height: 1.6;
}

h1, h2, h3, .bh-brand {
  font-family: var(--font-serif);
  color: var(--bh-text);
  letter-spacing: -0.015em;
}

.bh-code {
  font-family: var(--font-mono);
  font-size: 0.875em;
  background-color: var(--bh-surface-alt);
  padding: 0.15rem 0.4rem;
  border-radius: 5px;
}

.bh-card {
  background: var(--bh-surface);
  border: 1px solid var(--bh-border);
  border-radius: var(--bh-radius);
  box-shadow: var(--bh-shadow);
}

.btn-bh-primary {
  background-color: var(--bh-primary);
  border-color: var(--bh-primary);
  color: #FFFFFF;
  font-weight: 600;
}

.btn-bh-primary:hover,
.btn-bh-primary:focus {
  background-color: var(--bh-primary-dark);
  border-color: var(--bh-primary-dark);
  color: #FFFFFF;
}

.bh-badge-category {
  background-color: var(--bh-surface-alt);
  color: var(--bh-primary);
  border: 1px solid var(--bh-border);
  font-weight: 600;
}

.bh-empty-state {
  background: var(--bh-surface);
  border: 1px dashed var(--bh-border);
  border-radius: var(--bh-radius);
  padding: 3rem 1.5rem;
  text-align: center;
  color: var(--bh-text-muted);
}

.bh-empty-state .bh-empty-icon {
  font-size: 2rem;
  color: var(--bh-accent);
  margin-bottom: 0.75rem;
}
```