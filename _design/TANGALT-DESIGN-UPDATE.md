# Tangalt — Mises à jour du design
## Complément à TANGALT-SPEC.md — À remettre à Antigravity

> Ce document liste toutes les évolutions du design décidées **après** la livraison de `TANGALT-SPEC.md`.  
> Il est prioritaire sur le spec initial pour les éléments qu'il couvre.  
> Référence visuelle : tous les fichiers HTML du dossier `_design/`.

---

## 1. NOUVEAU GENRE ÉDITORIAL — Rencontre

Ajouter un 10e genre dans la taxonomie `genre` :

| Slug | Label | Template | Icône | Couleur |
|------|-------|----------|-------|---------|
| `rencontre` | Rencontre | `single-rencontre.php` | Demi-cercle | `--po-light: #3A9A5A` |

**Table des 10 genres finaux :**

| Slug | Label | Icône géo |
|------|-------|-----------|
| `grand-entretien` | Grand entretien | Losange · `--tam-light` |
| `rencontre` | Rencontre | Demi-cercle · `--po-light` |
| `poesie` | Poésie | Cercle plein · `--tam-light` |
| `critique` | Critique & Étude | Losange · `--ci-light` |
| `chronique` | Chronique | Carré 45° · `--flame` |
| `billet` | Billet | Cercle contour · `--ink-dim` |
| `dossier` | Dossier | Triangle contour · `--flame` |
| `reportage` | Reportage | Parallélogramme · `--afn-light` |
| `breves` | Brèves | Croix · `--ember` |
| `livre` | Présentation de livre | Hexagone · `--in-light` |

---

## 2. HERO ADAPTATIF — Grilles 1 à 9

**Fichier de référence :** `_design/tangalt-hero-v3.html`

Implémenter dans `front-page.php` un hero dynamique dont le layout change selon le nombre d'articles publiés cette semaine.

### 2.1 Logique PHP

```php
// Requête : articles depuis le lundi de la semaine en cours
$lundi = strtotime('monday this week');
$articles_semaine = new WP_Query([
    'posts_per_page' => 9,
    'date_query'     => [['after' => date('Y-m-d', $lundi), 'inclusive' => true]],
    'orderby'        => 'date',
    'order'          => 'DESC',
]);
$count = $articles_semaine->post_count;

// Classe CSS conditionnelle
$hero_class = 'hero-grid hg-' . min($count, 9);
```

### 2.2 Layouts par nombre d'articles

| Articles | Classe CSS | Colonnes | Image | Notes |
|----------|-----------|---------|-------|-------|
| 1 | `hg-1` | `1fr` | 21/9 | Titre XXL, chapô visible |
| 2 | `hg-2` | `1fr 1fr` | 16/9 | Colonnes égales |
| 3 | `hg-3` | `1fr 1fr 1fr` | 4/3 | **3 colonnes égales** |
| 4 | `hg-4` | `repeat(4,1fr)` | 3/2 | **1 seule ligne** |
| 5 | `hg-5` | `repeat(5,1fr)` | 4/3 | **1 seule ligne compacte** |
| 6 | `hg-6` | `repeat(3,1fr)` | 4/3 | 3 + 3 |
| 7 | `hg-7` | `repeat(12,1fr)` | 3/2 | **4+3 via grille 12col** |
| 8 | `hg-8` | `repeat(4,1fr)` | 3/2 | 4 + 4 |
| 9 | `hg-9` | `repeat(3,1fr)` | 1/1 | 3 + 3 + 3, image carrée |

### 2.3 CSS grille 7 (critique — à respecter exactement)

```css
/* Rangée 1 : 4 cards × 3 colonnes = 12 */
/* Rangée 2 : 3 cards × 4 colonnes = 12 */
.hg-7 { grid-template-columns: repeat(12, 1fr); }
.hg-7 .ac:nth-child(-n+4) { grid-column: span 3; }
.hg-7 .ac:nth-child(n+5)  { grid-column: span 4; }
```

### 2.4 Contenu de chaque card

Chaque card affiche :
- Image (`tangalt-card` — 560×360px)
- Icône géométrique `tangalt_icon_geo()` + label genre coloré
- Titre (`the_title()`)
- Auteur avec avatar géométrique `tangalt_author_avatar_geo()` (16px)
- Temps de lecture estimé (champ ACF `lecture_min`)
- Pied de card avec séparateur `--border-light`

---

## 3. TROIS DÉTAILS ÉDITORIAUX

**Fichier de référence :** `_design/tangalt-details-editoriaux.html`

### 3.1 Marque finale d'article ◆

Un **losange orange** s'insère automatiquement à la fin du dernier paragraphe de chaque article.

```php
// Dans functions.php
add_filter('the_content', function($content) {
    $mark = '<span class="art-fin-losange"></span>';
    return $content . $mark;
});
```

```css
/* Dans singles.css */
.art-fin-losange {
    display: inline-block;
    width: 8px;
    height: 8px;
    background: var(--flame);
    transform: rotate(45deg);
    margin-left: .5em;
    vertical-align: middle;
}
```

### 3.2 Encart livre — fin d'article critique

Affiché uniquement sur les genres `critique` et `livre`.  
Référence visuelle : **Version A** (grande, style magazine Lire) dans `tangalt-details-editoriaux.html`.

```php
// Dans single-critique.php et single-livre.php
if (have_rows('tangalt_livre')) {
    get_template_part('template-parts/components/encart-livre');
}
```

**Champs ACF utilisés :** `oeuvre_titre`, `oeuvre_auteur`, `oeuvre_editeur`, `oeuvre_annee`, `oeuvre_pages`, `langue_livre`, `couverture`

**CSS :** Grille `100px 1fr`, dos de livre simulé avec `box-shadow: 3px 3px 0 var(--border)`, infos en grille `repeat(3,1fr)`.

### 3.3 Lexique tamazight inline — **Version A**

Affiché sous le corps de chaque article **si le champ ACF lexique est rempli**.  
Séparateur entre les entrées : **petit carré** `▪` via `.lex-sep`.  
Chaque entrée : `mot (ocre italique)` + `‖` + `définition` + lien `Awalen Tangalt ↗`.

**Champ ACF à créer :**
```yaml
Groupe : tangalt_lexique (s'ajoute à tangalt_article_meta)
  - lex_entrees : Repeater
    ├ lex_mot        : Text   # Le mot en tamazight
    └ lex_definition : Text   # La définition courte
```

**Lien Awalen Tangalt :** `/amawal/?s={lex_mot}` — recherche directe dans le dictionnaire.

**Composant :** `template-parts/components/lexique-inline.php`

**Intégration :** Inclure dans **tous** les templates singles après `the_content()`.

---

## 4. NOUVELLES PAGES

**Fichier de référence :** `_design/tangalt-pages-manquantes.html`

### 4.1 Profil auteur — `author.php`

Remplace le template `author.php` WordPress par défaut.

**Layout :**
- Hero sombre avec avatar géométrique SVG 200px (forme + initiales, définis dans `tangalt_user`)
- Nom, rôle, tags (variante tamazight, pays, genres pratiqués)
- Statistiques : articles publiés, dossiers réalisés, membre depuis
- Onglets : Biographie / Articles / Dossiers
- Sidebar droite : fiche technique (langues, genres, affiliation)
- Grille des derniers articles en bas

**Champs ACF utilisés :** `author_icon_forme`, `author_icon_color`, `author_role`, `author_variante`, `author_pays`, `author_bio_long`

### 4.2 Page numéro — `page-numero.php`

Template pour afficher une édition hebdomadaire complète.

**URL pattern :** `/numero/vol-3-n-142/`

**Éléments :**
- Grand numéro en filigrane (CSS `opacity:.04`)
- Vol. + N° + date en français
- Statistiques : nb articles, nb auteurs, temps total de lecture
- Mot éditorial (champ ACF `mot_editorial` sur la page)
- Sommaire numéroté avec icône genre, titre, auteur, temps de lecture
- Navigation ← N° précédent / N° suivant →

### 4.3 Index dossiers — `page-dossiers.php`

**Éléments :**
- Hero avec compteur total
- Grille de cards dossiers : couverture colorée, numéro filigrane, titre, description, coordinateur, nb articles, date
- Tri : chronologique inverse

### 4.4 Page 404 poétique — `404.php`

**Éléments :**
- "404" en filigrane géant (`font-size: 28rem`, `color: var(--border)`)
- Titre : *« Cette page n'existe pas. Mais la littérature amazighe, elle, existe. »*
- Proverbe kabyle en tamazight + traduction française
- Trois boutons : Accueil · Archives · Recherche

**Proverbe par défaut :**
```
Tutlayt d igenni, ma teɣli ur tkerrez.
« La langue est comme le ciel — si elle tombe, elle ne laboure pas. »
```

### 4.5 Mentions légales — `page-mentions-legales.php`

**Sections :** Éditeur responsable · Informations de publication (ISSN en cours) · Hébergement WHC · Propriété intellectuelle · Politique de confidentialité (Loi 25 Québec + RGPD) · Cookies · Contact

**Tableau cookies :**
| Cookie | Finalité | Type |
|--------|----------|------|
| `tangalt-theme` | Mode clair/sombre | Fonctionnel |
| `wordpress_logged_in` | Session | Fonctionnel |
| `_ga`, `_gid` | Statistiques anonymes | Analytique |

### 4.6 Plan du site — `page-plan-du-site.php`

Grille de 8 sections thématiques avec icônes géométriques colorées, liste des pages avec liens, badges "Nouveau" sur les ajouts récents. Statistiques globales en bas.

---

## 5. MIGRATION DES CATÉGORIES

**À faire après import SQL depuis WHC.**  
Script : `migration-categories.php` à la racine du thème, exécuté une seule fois.

### Table de correspondance finale

| Catégories actuelles (tasghunt-taseklant.com) | → Nouveau genre |
|-----------------------------------------------|-----------------|
| Grand entretien | `grand-entretien` |
| Entretien · Culture · Portraits | `rencontre` |
| Étude · Critiques & Dossiers | `critique` |
| Bibliothèque · Livres · Librairie · Coin du livre | `livre` |
| Éditorial · Chronique | `chronique` |
| Dossier | `dossier` |
| Reportage | `reportage` |
| Actualité · Brèves | `breves` |
| Littérature d'ailleurs | `chronique` |
| Plumes | **ignorer** — section auteur, pas un genre |

### Rapport attendu du script

Après exécution, le script doit afficher :
- Nombre d'articles migrés par genre
- Liste des articles dont la catégorie n'a pas été reconnue (pour correction manuelle)

---

## 6. IMPORTS SQL — Procédure WHC

1. `clients.whc.ca` → Hébergement → cPanel → phpMyAdmin
2. Cliquer sur la base de données Tangalt dans le panneau gauche
3. Onglet **Exporter** → Méthode : **Rapide** → Format : **SQL** → Exécuter
4. Importer en local : `localhost:8888/phpMyAdmin` → `tangalt_prod` → Onglet **Importer**
5. Charset obligatoire : `utf8mb4_unicode_ci` (support des caractères tamazight ɣ, ẓ, ḍ...)

---

## 7. FICHIERS _DESIGN — INDEX

| Fichier | Contenu | Priorité |
|---------|---------|----------|
| `TANGALT-SPEC.md` | Spécification principale complète | 🔴 Lire en premier |
| `TANGALT-DESIGN-UPDATE.md` | **Ce fichier** — mises à jour prioritaires | 🔴 Lire en second |
| `tangalt-homepage.html` | Page d'accueil annotée PHP | Référence |
| `tangalt-templates-v2.html` | 9 templates singles + sidebar auteur | Référence |
| `tangalt-grand-entretien-v2.html` | Template Grand entretien complet | Référence |
| `tangalt-quebec-afrique.html` | Sections Québec + Afrique du Nord | Référence |
| `tangalt-repertoire-tamazight.html` | Répertoire universel Tamazight | Référence |
| `tangalt-theatre-chanson.html` | Sections Théâtre + Chanson | Référence |
| `tangalt-complet.html` | 11 sections : cinéma, arts, infolettre... | Référence |
| `tangalt-icons-pdf.html` | Icônes SVG géométriques + composants PDF | Référence |
| `tangalt-hero-v3.html` | **Hero adaptatif grilles 1–9** | ✅ Version finale |
| `tangalt-pages-manquantes.html` | 6 nouvelles pages | Référence |
| `tangalt-details-editoriaux.html` | Lexique inline + encart livre + marque finale | Référence |

---

*Complément à TANGALT-SPEC.md · Nacer Mouterfi / Scriptaweb · Mai 2026*
