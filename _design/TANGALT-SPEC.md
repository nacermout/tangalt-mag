# Tangalt Magazine — Spécification technique complète
## Document de référence pour Claude Code / Antigravity

> **Auteur :** Nacer Mouterfi — Scriptaweb / Tangalt  
> **Version :** 1.0 — Mai 2026  
> **Objectif :** Construire un thème WordPress natif pour Tangalt Magazine, revue hebdomadaire de littérature amazighe, publiée depuis Montréal.

---

## TABLE DES MATIÈRES

1. [Vue d'ensemble du projet](#1-vue-densemble)
2. [Design System](#2-design-system)
3. [Structure du thème WordPress](#3-structure-wordpress)
4. [Custom Post Types & Taxonomies](#4-custom-post-types)
5. [Champs ACF par template](#5-champs-acf)
6. [Templates singles (9 genres)](#6-templates-singles)
7. [Pages spéciales (16 pages)](#7-pages-speciales)
8. [Navigation & Menus](#8-navigation)
9. [Composants réutilisables](#9-composants)
10. [Système multilingue](#10-multilingue)
11. [Téléchargements PDF](#11-pdf)
12. [Sidebar auteur](#12-sidebar-auteur)
13. [Icônes géométriques SVG](#13-icones)
14. [Performance & Standards](#14-performance)
15. [Checklist de livraison](#15-checklist)

---

## 1. VUE D'ENSEMBLE DU PROJET

### 1.1 Identité du magazine

| Champ | Valeur |
|-------|--------|
| Nom | Tangalt |
| Sous-titre | Revue de littérature amazighe |
| Fondation | Octobre 2022 |
| Fréquence | Hebdomadaire (chaque lundi) |
| Langues | Français · Tamazight (latin) · Anglais (à venir) |
| Siège | Montréal, Québec, Canada |
| Accès | Gratuit et libre |
| URL actuelle | tangalt.com |

### 1.2 Système éditorial

Le magazine publie chaque lundi un **numéro** (Vol. X / N° YY).  
Le volume est calculé depuis octobre 2022.  
Le numéro de semaine est calculé automatiquement en PHP.

```php
// Calcul du volume et du numéro
function tangalt_get_volume() {
    $fondation = new DateTime('2022-10-01');
    $maintenant = new DateTime();
    $diff = $fondation->diff($maintenant);
    return floor($diff->days / 365) + 1;
}
function tangalt_get_numero() {
    $fondation = new DateTime('2022-10-01');
    $maintenant = new DateTime();
    $diff = $fondation->diff($maintenant);
    return floor($diff->days / 7) + 1;
}
```

### 1.3 Genres éditoriaux (9 types de contenu)

| Genre | Slug | Template PHP | Icône géo |
|-------|------|-------------|-----------|
| Grand entretien | `grand-entretien` | `single-grand-entretien.php` | Losange plein - flame |
| Poème / Tamedyazt | `poesie` | `single-poesie.php` | Cercle plein - tam-light |
| Chronique | `chronique` | `single-chronique.php` | Carré 45° - flame |
| Critique / Étude | `critique` | `single-critique.php` | Losange plein - ci-light |
| Billet | `billet` | `single-billet.php` | Cercle contour - ink-dim |
| Dossier | `dossier` | `single-dossier.php` | Triangle contour - flame |
| Reportage | `reportage` | `single-reportage.php` | Parallélogramme - afn-light |
| Brèves | `breves` | `single-breves.php` | Croix - ember |
| Présentation livre | `livre` | `single-livre.php` | Hexagone - in-light |

---

## 2. DESIGN SYSTEM

### 2.1 Variables CSS — Mode clair (défaut)

```css
:root {
  /* Fonds */
  --bg:           #F7F3EF;   /* Papier d'art — fond principal */
  --surface:      #EFE7DC;   /* Surface légère */
  --card:         #E8DDD4;   /* Carte, bloc */

  /* Bordures */
  --border:       #D5C9BC;
  --border-light: #E8DDD4;

  /* Texte */
  --ink:          #1A1410;   /* Noir noble et chaleureux */
  --ink-dim:      #6B5744;   /* Texte atténué */
  --ink-faint:    #A8917E;   /* Métadonnées */

  /* Couleurs principales */
  --flame:        #FF7518;   /* Orange flamme — accents primaires */
  --ember:        #BF5700;   /* Ocre braise — survol, secondaire */

  /* Tamazight */
  --tam:          #8B6914;   /* Ocre tamazight (mode clair) */
  --tam-light:    #C8A052;   /* Ocre tamazight lumineux */
  --tam-pale:     #FBF5E6;   /* Fond pâle tamazight */

  /* Sections spéciales */
  --ci:           #2A1060;   --ci-light: #7A50C8;   --ci-pale: #F2EEFF;   /* Cinéma */
  --ar:           #6A2A1A;   --ar-light: #C4623A;   --ar-pale: #FBF0EA;   /* Arts */
  --po:           #1A4A2A;   --po-light: #3A9A5A;   --po-pale: #EEF8F2;   /* Patrimoine oral */
  --in:           #1A2A4A;   --in-light: #3A6AB5;   --in-pale: #EEF3FB;   /* Institutionnel */
  --th:           #1E4A2E;   --th-light: #3A8A56;   --th-pale: #EEF6F1;   /* Théâtre */
  --mu:           #7A2E1A;   --mu-light: #D4622A;   --mu-gold:  #D4A017;  /* Musique/Chanson */
  --qc:           #2E5B8C;   --qc-light: #4A7DB5;   --qc-pale: #EEF3F9;   /* Québec */
  --afn:          #7A3B1E;   --afn-light:#B05A35;   --afn-pale: #FBF0EA;  /* Afrique du Nord */

  /* Ombres */
  --shadow:       rgba(26,20,16,.08);
  --shadow-md:    rgba(26,20,16,.14);
}
```

### 2.2 Variables CSS — Mode sombre

```css
[data-theme="dark"] {
  --bg:           #110C08;
  --surface:      #1C1208;
  --card:         #231608;
  --border:       #3A2510;
  --border-light: #2E1C0E;
  --ink:          #E2C9A8;
  --ink-dim:      #8A6A4A;
  --ink-faint:    #5A4030;
  --flame:        #f58027;
  --ember:        #C4601A;
  --tam:          #8B6914;
  --tam-light:    #C8A052;
  --tam-pale:     rgba(139,105,20,.12);
  /* Sections : ajuster opacité des pale vers rgba */
  --ci-pale:      rgba(42,16,96,.15);
  --ar-pale:      rgba(106,42,26,.12);
  --po-pale:      rgba(26,74,42,.12);
  --in-pale:      rgba(26,42,74,.12);
  --qc-pale:      rgba(46,91,140,.12);
  --afn-pale:     rgba(122,59,30,.12);
}

/* Détection automatique préférences système */
@media (prefers-color-scheme: dark) {
  :root:not([data-theme="light"]) {
    /* Appliquer les mêmes valeurs que [data-theme="dark"] */
  }
}
```

**Transition douce obligatoire sur body :**
```css
body {
  transition: background-color .3s ease, color .3s ease;
}
```

**Persistance via localStorage :**
```javascript
const saved = localStorage.getItem('tangalt-theme');
if (saved) document.documentElement.setAttribute('data-theme', saved);
```

### 2.3 Typographie

**Deux polices uniquement — Google Fonts :**

```html
<link href="https://fonts.googleapis.com/css2?family=EB+Garamond:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400;1,500;1,600&family=Fira+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400&display=swap" rel="stylesheet"/>
```

| Usage | Police | Taille | Graisse | Style |
|-------|--------|--------|---------|-------|
| Corps d'article | EB Garamond | 1.0625rem | 400 | — |
| Titres H1 (hero) | EB Garamond | clamp(2.5rem,5vw,5rem) | 800 | — |
| Titres H2 | EB Garamond | clamp(1.8rem,3vw,2.8rem) | 700 | — |
| Chapô | EB Garamond | 1.2–1.3rem | 400 | italic |
| Citations | EB Garamond | 1.1–1.4rem | 400 | italic |
| Navigation | Fira Sans | 0.68rem | 400 | letter-spacing .1em |
| Métadonnées | Fira Sans | 0.6–0.7rem | 300–400 | uppercase |
| Labels | Fira Sans | 0.55–0.62rem | 400 | uppercase, letter-spacing .18em |
| Mots tamazight inline | EB Garamond | inherit | 400 | italic, color: --tam-light |

**Line-height corps :** `1.75–1.78`  
**Line-height titres :** `1.0–1.1`

### 2.4 Principes de design

- **Zéro arrondi (border-radius: 0)** — sauf avatars ronds (border-radius: 50%)
- **Pas de box-shadow décoratif** — uniquement fonctionnel
- **Espacement généreux** — padding interne minimum 1.2rem
- **Séparateurs par bordures** — jamais de hr, toujours border-bottom/top
- **Hover sur cartes** — uniquement background change (surface/card)
- **Hover sur liens** — uniquement color change vers --flame

---

## 3. STRUCTURE DU THÈME WORDPRESS

### 3.1 Arborescence complète

```
tangalt-mag/
├── style.css                    # Header du thème
├── functions.php                # Enregistrements, hooks, fonctions
├── index.php                    # Fallback
├── front-page.php               # Page d'accueil
├── header.php                   # Header HTML (2 niveaux)
├── footer.php                   # Footer HTML (4 colonnes)
├── sidebar-author.php           # Sidebar auteur réutilisable
│
├── single.php                   # Fallback article
├── single-grand-entretien.php
├── single-poesie.php
├── single-chronique.php
├── single-critique.php
├── single-billet.php
├── single-dossier.php
├── single-reportage.php
├── single-breves.php
├── single-livre.php
│
├── page.php                     # Fallback page
├── page-tamazight.php           # Répertoire auteurs Tamazight
├── page-quebec.php              # Littérature québécoise
├── page-afrique-du-nord.php     # Littérature Afrique du Nord
├── page-theatre.php             # Théâtre amazigh
├── page-chanson.php             # Chanson kabyle & amazighe
├── page-cinema.php              # Cinéma amazigh
├── page-arts.php                # Arts visuels
├── page-patrimoine-oral.php     # Proverbes, contes, tullist
├── page-amawal.php              # Dictionnaire Awalen Tangalt
├── page-archives.php            # Archives par numéro
├── page-agenda.php              # Agenda culturel
├── page-contribuer.php          # Soumettre un texte
├── page-apropos.php             # À propos + institutionnel
├── page-prix.php                # Prix littéraire Tangalt
├── page-bibliotheque.php        # Bibliothèque numérique
├── page-recherche.php           # Recherche avancée
│
├── archive.php                  # Archive générique
├── category.php                 # Archive par catégorie
├── search.php                   # Résultats de recherche
├── 404.php                      # Page erreur personnalisée
│
├── template-parts/
│   ├── header/
│   │   ├── header-top.php       # Niveau 1 : Vol/N°, logo, outils
│   │   └── header-nav.php       # Niveau 2 : navigation principale
│   ├── footer/
│   │   └── footer-columns.php
│   ├── components/
│   │   ├── icon-geo.php         # Icône géométrique SVG (paramétrable)
│   │   ├── pdf-download.php     # Bouton/bloc téléchargement PDF
│   │   ├── article-meta.php     # Métadonnées article
│   │   ├── article-byline.php   # Initiales auteur cliquables
│   │   ├── realise-par.php      # Bloc "Réalisé par" (dossier/reportage)
│   │   └── newsletter-band.php  # Bandeau infolettre
│   ├── singles/
│   │   ├── portrait-sidebar.php # Sidebar auteur (sticky)
│   │   └── exergue.php          # Exergue flottant gauche/droite
│   └── cards/
│       ├── card-article.php     # Carte article générique
│       ├── card-livre.php       # Carte livre avec icône géo
│       └── card-auteur.php      # Carte auteur avec avatar géo
│
├── assets/
│   ├── css/
│   │   ├── variables.css        # Variables CSS (design system)
│   │   ├── base.css             # Reset + base
│   │   ├── header.css
│   │   ├── footer.css
│   │   ├── singles.css          # Styles communs singles
│   │   ├── icons.css            # Système d'icônes géo
│   │   └── pdf.css              # Composants PDF
│   ├── js/
│   │   ├── theme-mode.js        # Toggle mode sombre/clair
│   │   ├── nav-mobile.js        # Menu hamburger
│   │   ├── progress-bar.js      # Barre de progression lecture
│   │   └── pdf-generate.js      # Génération PDF (jsPDF ou lien)
│   └── icons/
│       └── geo-icons.php        # Bibliothèque d'icônes SVG
│
└── languages/
    ├── fr_FR.po
    └── fr_FR.mo
```

### 3.2 functions.php — Enregistrements essentiels

```php
<?php
// Thème Tangalt Magazine
// Auteur : Nacer Mouterfi — Scriptaweb

// ── Support du thème ──
function tangalt_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', ['search-form','comment-form','gallery','caption']);
    add_theme_support('custom-logo');
    add_image_size('tangalt-portrait', 400, 600, true);   // 3/4 portrait
    add_image_size('tangalt-cover', 800, 560, true);      // 16/7 reportage
    add_image_size('tangalt-card', 560, 360, true);       // Carte article
    add_image_size('tangalt-livre', 300, 450, true);      // Couverture livre
}
add_action('after_setup_theme', 'tangalt_setup');

// ── Enregistrement des menus ──
function tangalt_menus() {
    register_nav_menus([
        'primary'  => 'Navigation principale',
        'footer-1' => 'Footer — Revue',
        'footer-2' => 'Footer — Création',
        'footer-3' => 'Footer — À propos',
    ]);
}
add_action('init', 'tangalt_menus');

// ── Enregistrement des polices ──
function tangalt_enqueue() {
    wp_enqueue_style('tangalt-fonts',
        'https://fonts.googleapis.com/css2?family=EB+Garamond:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400;1,500&family=Fira+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700&display=swap');
    wp_enqueue_style('tangalt-variables', get_template_directory_uri().'/assets/css/variables.css');
    wp_enqueue_style('tangalt-style', get_stylesheet_uri(), ['tangalt-variables']);
    wp_enqueue_script('tangalt-theme', get_template_directory_uri().'/assets/js/theme-mode.js', [], null, true);
}
add_action('wp_enqueue_scripts', 'tangalt_enqueue');

// ── Calcul Vol. / N° ──
function tangalt_get_volume() {
    $debut = new DateTime('2022-10-01');
    $now   = new DateTime();
    return floor($debut->diff($now)->days / 365) + 1;
}
function tangalt_get_numero() {
    $debut = new DateTime('2022-10-01');
    $now   = new DateTime();
    return floor($debut->diff($now)->days / 7) + 1;
}

// ── Excerpt personnalisé ──
add_filter('excerpt_length', fn() => 30);
add_filter('excerpt_more', fn() => '…');
```

---

## 4. CUSTOM POST TYPES & TAXONOMIES

### 4.1 Taxonomie genre (catégorie éditoriale)

```php
function tangalt_register_taxonomies() {
    register_taxonomy('genre', 'post', [
        'label'        => 'Genre éditorial',
        'hierarchical' => true,
        'rewrite'      => ['slug' => 'genre'],
        'show_in_rest' => true,
    ]);
}
add_action('init', 'tangalt_register_taxonomies');

// Termes à créer dans l'admin :
// grand-entretien | poesie | chronique | critique | billet
// dossier | reportage | breves | livre
```

### 4.2 Taxonomie variante-tamazight

```php
register_taxonomy('variante', 'post', [
    'label'   => 'Variante tamazight',
    'rewrite' => ['slug' => 'variante'],
    'hierarchical' => false,
]);
// Termes : taqbaylit | tachelhit | tarifit | tamahaq | tachawit | tamazight-maroc
```

### 4.3 Taxonomie pays

```php
register_taxonomy('pays', 'post', [
    'label'   => 'Pays / Région',
    'rewrite' => ['slug' => 'pays'],
]);
// Termes : algerie | maroc | tunisie | mali | niger | diaspora-france | diaspora-canada | ...
```

### 4.4 CPT Auteur (profil étendu)

```php
// Les auteurs WordPress standard + champs ACF étendus.
// Pas de CPT séparé — utiliser User Meta + ACF User Fields.
// Champs : author_role, author_variante, author_pays, author_photo (en plus de WP avatar)
```

### 4.5 CPT Événement (agenda)

```php
register_post_type('evenement', [
    'label'    => 'Agenda',
    'public'   => true,
    'rewrite'  => ['slug' => 'agenda'],
    'supports' => ['title','editor','thumbnail','custom-fields'],
    'menu_icon'=> 'dashicons-calendar-alt',
    'show_in_rest' => true,
]);
```

---

## 5. CHAMPS ACF PAR TEMPLATE

### 5.1 Champs communs à tous les articles

```yaml
Groupe : tangalt_article_meta
  - chapo           : Textarea    # Chapô/introduction
  - langue_article  : Select      # [fr, tam, tam-fr, en]
  - variante_tam    : Select      # [taqbaylit, tachelhit, tarifit, tamahaq, autre]
  - lecture_min     : Number      # Temps de lecture estimé
  - article_weekly  : True/False  # Article "À la une" de la semaine
  - pdf_file        : File        # PDF de l'article (optionnel)
  - co_auteurs      : Repeater    # Co-auteurs (pour dossiers/reportages)
    └ co_auteur_id  : User
```

### 5.2 Grand entretien

```yaml
Groupe : tangalt_grand_entretien
  - interviewe_nom   : Text
  - interviewe_role  : Text
  - interviewe_photo : Image
  - lieu_date        : Text        # "Montréal, novembre 2025"
  - qr               : Repeater   # Questions/Réponses
    ├ question       : Textarea
    └ reponse        : Wysiwyg
  - exergues         : Repeater   # Exergues flottants
    ├ texte          : Textarea
    └ position       : Select     # [gauche, droite]
```

### 5.3 Poème

```yaml
Groupe : tangalt_poeme
  - titre_tam        : Text        # Titre en tamazight
  - langue_poeme     : Select      # [tam-fr, tam-seul, fr-seul]
  - note_traduction  : Textarea    # Note sur la traduction
  - vers             : Repeater
    ├ vers_tam       : Text
    ├ vers_fr        : Text
    └ retrait        : Select      # [0, i1, i2] — indentation
  - separateur_tifi  : True/False  # Afficher ⵣ ⵣ ⵣ entre strophes
```

### 5.4 Critique / Étude

```yaml
Groupe : tangalt_critique
  - oeuvre_titre     : Text
  - oeuvre_auteur    : Text
  - oeuvre_editeur   : Text
  - oeuvre_annee     : Number
  - oeuvre_pages     : Number
  - oeuvre_langue    : Text
  - verdict          : Textarea    # Bloc synthèse en bas
  - notes            : Repeater   # Notes de bas de page
    ├ note_num       : Number
    └ note_texte     : Text
  - ref_auteur_bio   : Textarea    # Bio courte du critique
```

### 5.5 Dossier / Reportage

```yaml
Groupe : tangalt_dossier
  - numero_dossier   : Text        # "Nº 12 · Printemps 2025"
  - articles_lies    : Relationship # Articles liés au dossier
  - realise_par      : Repeater   # Co-réalisateurs avec rôle
    ├ auteur_id      : User
    └ role           : Text        # "texte & photos", "coordination"

Groupe : tangalt_reportage
  - dateline_lieu    : Text        # "Béjaïa, Algérie"
  - dateline_date    : Text        # "Avril 2025"
  - photo_legende    : Text
  - reperes_terrain  : Repeater
    ├ label          : Text
    └ valeur         : Text
  - temoignages      : Repeater
    ├ citation       : Textarea
    └ source         : Text
```

### 5.6 Livre

```yaml
Groupe : tangalt_livre
  - isbn             : Text
  - editeur          : Text
  - annee_parution   : Number
  - nb_pages         : Number
  - langue_livre     : Text
  - traducteur       : Text
  - couverture       : Image
  - extrait          : Textarea
  - extrait_tam      : Textarea
  - appreciation     : Number      # 1 à 5
  - appreciation_mot : Text        # "Essentiel", "Recommandé"...
```

### 5.7 Événement (Agenda)

```yaml
Groupe : tangalt_evenement
  - ev_type          : Select      # [colloque, concert, salon, festival, commemoration, appel]
  - ev_date_debut    : Date Picker
  - ev_date_fin      : Date Picker # Optionnel
  - ev_lieu          : Text
  - ev_ville         : Text
  - ev_pays          : Text
  - ev_gratuit       : True/False
  - ev_billetterie   : URL
  - ev_tangalt       : True/False  # Tangalt présent ?
```

### 5.8 Profil Auteur (User Meta via ACF)

```yaml
Groupe : tangalt_user (location: User Form)
  - author_role      : Text        # "Poète · Taqbaylit · Montréal"
  - author_variante  : Select      # Variante tamazight principale
  - author_pays      : Text
  - author_photo     : Image       # En plus du WP avatar
  - author_icon_forme: Select      # [cercle, carre, losange, triangle, hexagone, etoile]
  - author_icon_color: Color Picker
  - author_bio_long  : Wysiwyg
  - author_pdf_bio   : File        # Fiche biographique PDF
```

---

## 6. TEMPLATES SINGLES (9 genres)

### Règle générale pour tous les singles

Chaque `single-{genre}.php` :
1. Charge `get_header()`
2. Récupère les champs ACF du genre
3. Affiche le contenu avec le layout propre au genre
4. Inclut `template-parts/singles/portrait-sidebar.php` (sidebar auteur sticky)
5. Affiche `template-parts/components/pdf-download.php` en footer d'article
6. Charge `get_footer()`

### 6.1 single-grand-entretien.php — Layout

```
[Header 2 niveaux]
[Barre édition du jour]
[Hero : Badge genre | Nom interviewé | Sous-titre]
[Grille portrait/intro : portrait vertical 3/4 gauche | chapo + biographie droite]
[Sous-navigation thématique sticky]
[Corps Q/R avec exergues flottants]
[Footer article + PDF]
[Sidebar auteur sticky droite]
[Footer]
```

**Règles Q/R :**
- `T.` en `var(--flame)` EB Garamond bold pour les questions (T = Tangalt)
- Initiales de l'interviewé en `var(--cream)` opacity .45 pour les réponses
- Questions en italique, réponses en corps normal
- Exergues : `float: left/right; width: 210px` selon la position ACF

### 6.2 single-poesie.php — Layout

```
[Header]
[Wrapper centré max-width 680px]
  [Badge | Titre tam | Titre fr | Indicateur de langue]
  [Séparateur langue avec motif tifinagh]
  [Corps poème : vers bilingues, strophes, indentation]
  [Note de traduction]
  [Auteur centré avec initiales géométriques]
  [PDF download]
[Footer]
```

**Règle vers tamazight :** `color: var(--tam-light); font-style: italic`  
**Vers traduction :** `font-size: .88em; opacity: .65; padding-left: 1.5rem`  
**Séparateur entre strophes :** `ⵣ ⵣ ⵣ` si le champ ACF `separateur_tifi` est activé

### 6.3 single-chronique.php — Layout

```
[Header]
[Contenu max-width 780px]
  [N° chronique géant en filigrane + Date à droite]
  [Bande auteur avec avatar rond]
  [Badge | Titre | Ligne séparatrice --ember]
  [Corps avec drop-cap orange]
  [Signature : — N.M. · Date]
  [Byline initiales cliquables]
  [PDF download]
[Sidebar auteur droite]
[Footer]
```

**Drop-cap :** `p:first-of-type::first-letter { font-size: 4.2rem; color: var(--flame); }`

### 6.4 single-critique.php — Layout

```
[Header]
[Barre œuvre analysée : titre · auteur · éditeur · année]
[Titre de la critique | Auteur critique + date]
[Corps avec H3 thématiques]
[Bloc verdict (border-left: 3px solid --flame)]
[Notes de bas de page numérotées]
[Byline + PDF]
[Sidebar auteur]
[Footer]
```

### 6.5 single-billet.php — Layout

```
[Header]
[Wrapper centré max-width 680px]
  [Badge | Jour en chiffre géant filigrane]
  [Titre | Métadonnées]
  [Corps court (3-5 paragraphes max)]
  [Tags]
  [Byline + PDF]
[Sidebar auteur]
[Footer]
```

### 6.6 single-dossier.php — Layout

```
[Header]
[Hero pleine largeur : N° dossier | Titre | Description | Bloc "Réalisé par"]
[Grille d'articles liés avec card vedette + cartes normales]
[Footer]
```

**Bloc "Réalisé par" :** Affiché uniquement si `co_auteurs` a 2+ entrées.  
Format : `[mini-avatar] Prénom Nom · [mini-avatar] Prénom Nom`

### 6.7 single-reportage.php — Layout

```
[Header]
[Contenu : Badge | Bloc "Réalisé par" | Dateline géolocalisée | Titre]
[Photo principale pleine largeur 16/7 + légende]
[Corps 2 colonnes : texte + encadré "Repères terrain" sticky]
[Témoignages encadrés (border-left: 2px solid --tam)]
[Byline + PDF]
[Sidebar auteur]
[Footer]
```

**Dateline :** badge orange plein avec icône pin + `Ville, Pays · Date`

### 6.8 single-breves.php — Layout

```
[Header]
[Page digest : liste de brèves avec date en gros chiffre à gauche]
[Chaque brève : date · type · titre · texte · lien "Lire"]
[Footer]
```

### 6.9 single-livre.php — Layout

```
[Header]
[Grille : couverture (dos de livre simulé) gauche | fiche bibliographique droite]
[Biblio : titre, auteur, éditeur, année, ISBN, langue, traducteur, pages]
[Corps éditorial : analyse, extrait encadré]
[Appréciation Tangalt : dots 1-5 + mot]
[Byline + PDF]
[Sidebar auteur]
[Footer]
```

---

## 7. PAGES SPÉCIALES (16 pages)

### Règle de nommage des templates de pages

Dans WordPress, le nom du fichier template de page se définit via :
```php
<?php /* Template Name: Tangalt — Répertoire Tamazight */ ?>
```

Ou via le champ "Template de page" dans l'éditeur.

### 7.1 front-page.php — Page d'accueil

**Sections dans l'ordre :**

1. **Bande édition** : date du jour + `Vol. X / N° YY`
2. **À la une** : `WP_Query [meta_key => article_weekly, meta_value => 1, posts_per_page => 3]`
   - 1 article principal (grille 1fr / col gauche)
   - 2 articles secondaires (col droite)
3. **Cette semaine** : 6 derniers articles en grille 3 colonnes
4. **Dossier en cours** : fond sombre, grille gauche (titre+description) / droite (liste)
5. **Création** : 2 colonnes — Poème vedette + Chroniques
6. **Grand entretien** : portrait gauche + extrait droite
7. **Bibliothèque amazighe** : 3 cartes (Coin du livre, Librairie, Auteurs) avec stats
8. **Bannière Amawal** : fond sombre, CTA vers /amawal

### 7.2 page-tamazight.php

**Sections :**
- Hero avec stats (340+ auteurs, 8 variantes, 12 pays, 600+ œuvres)
- Bande filtres variantes tamazight (pills cliquables)
- Sous-navigation : Auteurs expression | Chercheurs | Traducteurs | Collecteurs | Œuvres | Chronologie | Géographie | Références
- Sections correspondantes avec grilles et vedettes

### 7.3 page-quebec.php

**Identité visuelle :** Couleur dominante `--qc-light: #4A7DB5`  
**Sections :**
- Hero avec note CALQ/SODEC (bandeau informatif discret)
- Frise chronologique 6 périodes (1534 → aujourd'hui)
- Répertoire auteurs avec filtre "Origines amazighes"
- Revues littéraires québécoises
- Prix littéraires
- **Section Pont QC ↔ Amazigh** — unique à Tangalt

### 7.4 page-afrique-du-nord.php

**Identité visuelle :** Couleur dominante `--afn-light: #B05A35`  
**Sections :**
- Hero + sélecteur de langue (pills : Toutes / Arabe / Français / Tamazight / Darija)
- Navigation pays : Vue d'ensemble | Algérie | Maroc | Tunisie | Libye | Mauritanie | Diaspora
- Panorama pays (cartes avec stats et auteurs vedettes)
- Histoire littéraire (4 périodes)
- Auteurs vedettes avec indicateurs de langue
- Revues littéraires par pays
- Section Diaspora

### 7.5 page-theatre.php

**Identité visuelle :** `--th-light: #3A8A56`  
**Sections :**
- Hero
- Fiche vedette Mohia (grand format obligatoire, position centrale)
- Grille dramaturges
- Répertoire pièces
- Compagnies & festivals
- Chronologie

### 7.6 page-chanson.php

**Identité visuelle :** `--mu-gold: #D4A017`  
**Sections :**
- Hero
- 4 fiches vedettes grand format : Slimane Azem | Idir | Aït Menguellet | Lounès Matoub
- Grille artistes contemporains (kabyle + touareg)
- Genres musicaux
- Albums de référence
- Chronologie
- Festivals

### 7.7 page-cinema.php / page-arts.php / page-patrimoine-oral.php

Mêmes principes — Hero + sections organisées + fiches vedettes.

### 7.8 page-archives.php

- Recherche dans les archives
- Navigation par Volume (Vol.1 / Vol.2 / Vol.3+)
- Grille de numéros (date, nb articles)
- Clic sur un numéro → page d'édition listant les articles de ce numéro

**WP_Query pour archives par numéro :**
```php
$args = [
    'post_type'  => 'post',
    'date_query' => [['after' => '2025-05-05', 'before' => '2025-05-12', 'inclusive' => true]]
];
```

### 7.9 page-agenda.php

- Formulaire "Proposer un événement" (Contact Form 7 ou ACF Form)
- Liste événements filtrée par mois (CPT `evenement`)
- Chaque événement avec : date en gros chiffre | type | titre | lieu | description | badges

### 7.10 page-contribuer.php

- Processus en 4 étapes (visuel)
- Genres acceptés avec critères (8 cartes)
- Formulaire de soumission complet (Contact Form 7 ou WPForms)
- Délai de réponse : 3 semaines

### 7.11 page-apropos.php

- Hero institutionnel
- Mission + informations légales
- Chronologie fondatrice
- Équipe + comité de lecture
- Fiche CALQ/SODEC

### 7.12 page-prix.php

- Édition courante avec catégories
- Composition du jury
- Formulaire de candidature
- Archives des éditions précédentes

### 7.13 page-bibliotheque.php

- Textes libres de droits (6 entrées initiales, extensible)
- Outils linguistiques
- Chaque entrée avec bouton téléchargement PDF
- Engagement d'accès libre en bas de page

### 7.14 page-recherche.php

- Barre de recherche principale
- 6 filtres : type de contenu, genre éditorial, langue, pays, période, tri
- Résultats via SearchWP ou WP natif étendu

---

## 8. NAVIGATION & MENUS

### 8.1 Structure du menu principal

```
Accueil
Revue ▾
  └ Éditorial
  └ Actualité
  └ Reportage
  └ Dossier
  └ Brèves
Création ▾
  └ Grand entretien
  └ Poésie
  └ Chronique
  └ Billet
  └ Nouvelles & Récits
  └ Étude & Critique
Bibliothèque ▾
  └ Coin du livre
  └ Librairie
  └ Auteurs
  └ Littérature d'ailleurs
Portraits
Amawal                    [couleur : --tam-light]
À propos
```

### 8.2 Header à 2 niveaux

**Niveau 1 (fond `--ink` = #1A1410) :**
- Gauche : `Vol. X / N° YY` (PHP dynamique)
- Centre : Logo Tangalt SVG (blanc monochrome) + tagline
- Droite : Recherche compacte | Sélecteur FR/ZG/EN | Toggle mode sombre

**Niveau 2 (fond `--ink` légèrement plus clair) :**
- Navigation principale centrée
- Sous-menus au survol (dropdown, border-top: 2px solid --flame)
- Hamburger mobile (menu slide-out panel)

### 8.3 Walker de menu personnalisé

```php
class Tangalt_Walker extends Walker_Nav_Menu {
    function start_lvl(&$output, $depth = 0, $args = null) {
        $output .= '<div class="submenu">';
    }
    function end_lvl(&$output, $depth = 0, $args = null) {
        $output .= '</div>';
    }
    function start_el(&$output, $item, $depth = 0, $args = null, $id = 0) {
        $classes = implode(' ', $item->classes);
        $has_children = in_array('menu-item-has-children', $item->classes);
        if ($depth === 0) {
            $output .= '<div class="nav-item">';
            $output .= '<a href="'.esc_url($item->url).'" class="nav-link '.(in_array('current-menu-item',$item->classes)?'active':'').'">';
            $output .= esc_html($item->title);
            if ($has_children) $output .= '<svg ...>▾</svg>'; // chevron SVG
            $output .= '</a>';
        } else {
            $output .= '<a href="'.esc_url($item->url).'">'.esc_html($item->title).'</a>';
        }
    }
    function end_el(&$output, $item, $depth = 0, $args = null) {
        if ($depth === 0) $output .= '</div>';
    }
}
```

---

## 9. COMPOSANTS RÉUTILISABLES

### 9.1 template-parts/components/article-byline.php

Affiché en bas de chaque article, juste avant le footer.

```php
<?php
$author_id = get_the_author_meta('ID');
$initials  = tangalt_get_initials(get_the_author());
$permalink = get_author_posts_url($author_id);
?>
<div class="article-byline">
    <a href="<?php echo $permalink; ?>" class="byline-initials">
        <?php echo $initials; ?>
    </a>
    <span class="byline-dash">—</span>
    <span class="byline-date">
        Tangalt · <?php echo get_the_date('j F Y'); ?>
    </span>
</div>
```

**Fonction helper :**
```php
function tangalt_get_initials($name) {
    $parts = explode(' ', $name);
    $initials = '';
    foreach ($parts as $p) $initials .= strtoupper(substr($p,0,1)).'. ';
    return trim($initials);
}
```

### 9.2 template-parts/components/realise-par.php

Utilisé dans les dossiers et reportages avec co-auteurs.

```php
<?php
$co_auteurs = get_field('co_auteurs');
$label      = (get_field('_tangalt_genre') === 'dossier') ? 'Dossier réalisé par' : 'Reportage réalisé par';
if ($co_auteurs && count($co_auteurs) >= 2) :
?>
<div class="realise-par">
    <span class="rp-label"><?php echo $label; ?></span>
    <span class="rp-sep">·</span>
    <?php foreach ($co_auteurs as $i => $co) :
        $user = $co['co_auteur_id'];
        $role = $co['role'];
    ?>
        <?php if ($i > 0) echo '<span class="rp-sep">&amp;</span>'; ?>
        <div class="rp-author">
            <div class="rp-av"><span><?php echo tangalt_get_initials($user->display_name); ?></span></div>
            <span class="rp-name"><?php echo esc_html($user->display_name); ?></span>
            <?php if ($role) : ?>
                <span class="rp-role">· <?php echo esc_html($role); ?></span>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>
```

### 9.3 template-parts/components/icon-geo.php

```php
<?php
/**
 * Icône géométrique SVG paramétrable
 * @param string $forme    : cercle|carre|losange|etoile|triangle|hexagone|demi-cercle|cercle-centre|octogone
 * @param string $couleur  : variable CSS ou hex
 * @param int    $taille   : 20|32|44|64
 * @param bool   $contour  : true = outline, false = filled
 */
function tangalt_icon_geo($forme = 'cercle', $couleur = 'var(--tam-light)', $taille = 44, $contour = false) {
    $s = $taille;
    $c = htmlspecialchars($couleur);
    $vb = "0 0 44 44";
    $fill  = $contour ? 'none' : $c;
    $stroke = $contour ? $c : 'none';
    $sw = '2.5';

    $shapes = [
        'cercle'        => "<circle cx='22' cy='22' r='18' fill='$fill' stroke='$stroke' stroke-width='$sw'/>",
        'carre'         => "<rect x='8' y='8' width='28' height='28' fill='$fill' stroke='$stroke' stroke-width='$sw'/>",
        'losange'       => "<polygon points='22,4 40,22 22,40 4,22' fill='$fill' stroke='$stroke' stroke-width='$sw'/>",
        'etoile'        => "<path d='M22 4 L25 19 L40 22 L25 25 L22 40 L19 25 L4 22 L19 19 Z' fill='$fill' stroke='$stroke' stroke-width='$sw'/>",
        'triangle'      => "<polygon points='22,6 40,38 4,38' fill='$fill' stroke='$stroke' stroke-width='$sw' stroke-linejoin='round'/>",
        'hexagone'      => "<polygon points='22,4 38,13 38,31 22,40 6,31 6,13' fill='$fill' stroke='$stroke' stroke-width='$sw'/>",
        'demi-cercle'   => "<path d='M6 22 A16 16 0 0 1 38 22 Z' fill='$fill' stroke='$stroke' stroke-width='$sw'/>",
        'cercle-centre' => "<circle cx='22' cy='22' r='15' fill='none' stroke='$c' stroke-width='2'/><circle cx='22' cy='22' r='5' fill='$c'/>",
        'octogone'      => "<polygon points='15,4 29,4 40,15 40,29 29,40 15,40 4,29 4,15' fill='$fill' stroke='$stroke' stroke-width='$sw'/>",
        'parallelogramme' => "<polygon points='10,34 18,10 34,10 26,34' fill='$fill' stroke='$stroke' stroke-width='$sw'/>",
        'croix'         => "<rect x='18' y='4' width='8' height='36' fill='$c' rx='1'/><rect x='4' y='18' width='36' height='8' fill='$c' rx='1'/>",
    ];

    $path = $shapes[$forme] ?? $shapes['cercle'];
    echo "<svg width='$s' height='$s' viewBox='$vb'>$path</svg>";
}
?>
```

**Correspondances genre → icône :**
```php
function tangalt_genre_icon($genre) {
    $map = [
        'poesie'          => ['cercle', 'var(--tam-light)', false],
        'roman'           => ['carre', 'var(--flame)', false],
        'critique'        => ['losange', 'var(--ci-light)', false],
        'grand-entretien' => ['losange', 'var(--flame)', false],
        'theatre'         => ['triangle', 'var(--th-light)', false],
        'chanson'         => ['cercle-centre', 'var(--mu-gold)', false],
        'dictionnaire'    => ['hexagone', 'var(--in-light)', false],
        'conte'           => ['demi-cercle', 'var(--po-light)', false],
        'chronique'       => ['carre', 'var(--flame)', true],
        'billet'          => ['cercle', 'var(--ink-dim)', true],
        'dossier'         => ['triangle', 'var(--flame)', true],
        'reportage'       => ['parallelogramme', 'var(--afn-light)', false],
        'breves'          => ['croix', 'var(--ember)', false],
        'livre'           => ['hexagone', 'var(--in-light)', false],
        'vedette'         => ['etoile', 'var(--mu-gold)', false],
        'quebec'          => ['octogone', 'var(--qc-light)', true],
    ];
    return $map[$genre] ?? ['cercle', 'var(--flame)', false];
}
```

**Avatar auteur géométrique (avec initiales) :**
```php
function tangalt_author_avatar_geo($user_id, $size = 52) {
    $forme  = get_user_meta($user_id, 'author_icon_forme', true) ?: 'cercle';
    $color  = get_user_meta($user_id, 'author_icon_color', true) ?: 'var(--tam-light)';
    $name   = get_userdata($user_id)->display_name;
    $parts  = explode(' ', $name);
    $initials = strtoupper(substr($parts[0],0,1)) . (isset($parts[1]) ? strtoupper(substr($parts[1],0,1)) : '');
    $vb = "0 0 52 52";
    $shapes = [
        'cercle'   => "<circle cx='26' cy='26' r='22' fill='$color'/>",
        'carre'    => "<rect x='4' y='4' width='44' height='44' fill='$color'/>",
        'losange'  => "<polygon points='26,3 49,26 26,49 3,26' fill='$color'/>",
        'triangle' => "<polygon points='26,4 49,48 3,48' fill='$color'/>",
        'hexagone' => "<polygon points='26,4 46,15 46,37 26,48 6,37 6,15' fill='$color'/>",
        'etoile'   => "<path d='M26 4 L30 20 L47 26 L30 32 L26 48 L22 32 L5 26 L22 20 Z' fill='$color'/>",
    ];
    $shape = $shapes[$forme] ?? $shapes['cercle'];
    echo "<svg width='$size' height='$size' viewBox='$vb'>$shape<text x='26' y='32' text-anchor='middle' font-family='EB Garamond,serif' font-size='16' font-weight='700' fill='white'>$initials</text></svg>";
}
```

### 9.4 template-parts/components/pdf-download.php

```php
<?php
/**
 * Composant téléchargement PDF
 * @param string $type : 'simple'|'primary'|'block'|'footer'|'bar'
 * @param string $label
 * @param int    $post_id (optionnel, récupère le PDF ACF de l'article)
 */
function tangalt_pdf_button($type = 'simple', $label = 'Télécharger PDF', $post_id = null) {
    $pdf_url = $post_id ? get_field('pdf_file', $post_id)['url'] ?? '#' : '#';
    $icon = '<svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>';
    switch ($type) {
        case 'primary':
            echo "<a href='$pdf_url' class='pdf-btn-primary' download>$icon $label</a>";
            break;
        case 'block':
            // Bloc complet avec titre, métadonnées, actions
            $title = get_the_title($post_id);
            $date  = get_the_date('j F Y', $post_id);
            echo "<div class='pdf-block'>
                <div class='pdf-block-icon'>".tangalt_icon_geo('losange','var(--tam-light)',32)."</div>
                <div class='pdf-block-info'>
                    <div class='pdf-block-type'>".get_the_category()[0]->name."</div>
                    <div class='pdf-block-titre'>$title</div>
                    <div class='pdf-block-meta'>Tangalt · $date</div>
                </div>
                <div class='pdf-block-actions'>
                    <a href='$pdf_url' class='pdf-btn-primary' download>$icon Télécharger</a>
                </div>
            </div>";
            break;
        default: // simple
            echo "<a href='$pdf_url' class='pdf-btn' download>$icon $label</a>";
    }
}
?>
```

---

## 10. SYSTÈME MULTILINGUE

### 10.1 Plugin recommandé : Polylang (gratuit) ou WPML (payant)

**Configuration Polylang :**
```
Langues actives :
  - fr     Français      (défaut)
  - zgh    Tamazight (latin)
  - en     English       (désactivé jusqu'à publication en anglais)
```

### 10.2 Sélecteur de langue dans le header

```php
<?php if (function_exists('pll_the_languages')) : ?>
<div class="lang-switch">
    <?php pll_the_languages([
        'show_flags'  => false,
        'show_names'  => true,
        'dropdown'    => false,
        'display_as'  => ['fr'=>'FR', 'zgh'=>'ZG', 'en'=>'EN'],
    ]); ?>
</div>
<?php endif; ?>
```

### 10.3 Traitement des mots tamazight inline

```php
// Shortcode [tam]mot_kabyle[/tam]
function tangalt_tam_shortcode($atts, $content) {
    return '<span class="tam">' . esc_html($content) . '</span>';
}
add_shortcode('tam', 'tangalt_tam_shortcode');
```

**CSS classe .tam :**
```css
.tam {
    color: var(--tam-light);
    font-style: italic;
}
```

---

## 11. TÉLÉCHARGEMENTS PDF

### 11.1 Stratégie

**Option A (recommandée) :** PDF pré-générés uploadés dans la médiathèque.  
Un PDF est attaché à chaque article via le champ ACF `pdf_file`.

**Option B :** Génération dynamique via [Dompdf](https://dompdf.github.io) ou [mPDF](https://mpdf.github.io).  
Template PDF séparé : `pdf-template.php`.

**Option C :** Plugin [WP PDF Generator](https://wordpress.org/plugins/pdf-generator-for-wp/).

### 11.2 Template PDF pour articles

```php
// pdf-template.php — Appelé via ?action=tangalt_pdf&post_id=XX
function tangalt_generate_pdf() {
    if (!isset($_GET['action']) || $_GET['action'] !== 'tangalt_pdf') return;
    $post_id = intval($_GET['post_id']);
    // Utiliser Dompdf ou redirigement vers PDF ACF
    $pdf_url = get_field('pdf_file', $post_id)['url'] ?? '';
    if ($pdf_url) wp_redirect($pdf_url);
    exit;
}
add_action('init', 'tangalt_generate_pdf');
```

### 11.3 Composants PDF CSS

Voir section 9.4 ci-dessus.  
Classes CSS à inclure dans `assets/css/pdf.css` :
- `.pdf-btn` — Bouton outline
- `.pdf-btn-primary` — Bouton filled orange
- `.pdf-btn-section` — Bouton coloré par section
- `.pdf-block` — Bloc complet avec icône géo
- `.article-pdf-footer` — Footer d'article avec PDF
- `.pdf-badge` — Badge inline dans le texte
- `.download-bar` — Barre de téléchargements multiples

---

## 12. SIDEBAR AUTEUR

### 12.1 Comportement

- Affichée sur tous les singles SAUF `single-dossier.php`
- Position : **droite**, width 240px
- Comportement : `position: sticky; top: 100px;`
- Sur mobile (< 900px) : passe sous l'article

### 12.2 Contenu

```
[Avatar géométrique 64px avec initiales]
[Nom complet — cliquable → page auteur]
[Rôle/titre (champ ACF author_role)]
[Initiales cliquables (A. M.)]
[Séparateur]
[Label "Derniers articles"]
[3 derniers articles de cet auteur]
  ├ Date
  ├ Titre (tronqué 2 lignes)
  └ Genre avec icône géo 16px
```

### 12.3 Query pour les 3 derniers articles

```php
$sidebar_query = new WP_Query([
    'author'         => get_the_author_meta('ID'),
    'posts_per_page' => 3,
    'post__not_in'   => [get_the_ID()],
    'orderby'        => 'date',
    'order'          => 'DESC',
]);
```

---

## 13. ICÔNES GÉOMÉTRIQUES SVG

Voir section 9.3 pour la fonction `tangalt_icon_geo()` complète.

### 13.1 Table de correspondance finale

| Forme | Usage éditorial | Couleur par défaut |
|-------|-----------------|-------------------|
| Cercle plein | Poésie, voix, lyrique | `--tam-light` |
| Cercle contour | Billet, note courte | `--ink-dim` |
| Carré plein | Roman, prose longue | `--flame` |
| Carré contour | Nouvelle, tullist | `--flame` |
| Losange plein | Critique, étude | `--ci-light` |
| Losange contour | Analyse, recherche | `--ci-light` |
| Étoile 4 pts | Vedette, prix | `--mu-gold` |
| Étoile 6 pts | Référence fondatrice | `--mu-gold` |
| Triangle plein | Théâtre, performance | `--th-light` |
| Triangle contour | Dossier, thème | `--flame` |
| Hexagone plein | Dictionnaire, référence | `--in-light` |
| Hexagone contour | Linguistique, outil | `--in-light` |
| Demi-cercle | Tradition orale, conte | `--po-light` |
| Cercle + centre | Chanson, musique | `--mu-gold` |
| Octogone | Québec, Canada | `--qc-light` |
| Parallélogramme | Afrique du Nord | `--afn-light` |
| Croix / Plus | Arts visuels, création | `--ar-light` |
| Carré 45° | Chronique, opinion | `--flame` |

### 13.2 Règle NO EMOJI

**Aucun emoji dans le code PHP ou les templates.**  
Tous les pictos visuels = SVG géométrique via `tangalt_icon_geo()`.  
Les emojis ne sont autorisés que dans les contenus éditoriaux (corps d'article).

---

## 14. PERFORMANCE & STANDARDS

### 14.1 CSS

- **Pas de Tailwind en production** — CSS natif uniquement
- Variables CSS dans un fichier séparé chargé en premier
- Un fichier CSS par section (lazy load possible)
- Pas de `!important` sauf si absolument nécessaire

### 14.2 JavaScript

- Vanilla JS uniquement — pas de jQuery dépendances inutiles
- Scripts en footer (`wp_enqueue_script(..., true)`)
- `localStorage` pour le thème sombre uniquement

### 14.3 Images

```php
// Tailles d'images enregistrées
add_image_size('tangalt-portrait', 400, 600, true);    // Portrait 3/4
add_image_size('tangalt-cover',    800, 350, true);    // Bannière 16/7
add_image_size('tangalt-card',     560, 360, true);    // Carte article
add_image_size('tangalt-livre',    300, 450, true);    // Couverture livre
add_image_size('tangalt-thumb',    200, 200, true);    // Miniature
```

Attributs `loading="lazy"` sur toutes les images non-hero.

### 14.4 Sécurité

```php
// Toujours utiliser :
esc_html()     // Pour les textes
esc_url()      // Pour les URLs
esc_attr()     // Pour les attributs HTML
wp_kses_post() // Pour le contenu avec HTML autorisé
```

### 14.5 Accessibilité

- `role="main"` sur `<main>`
- `role="navigation"` + `aria-label` sur chaque `<nav>`
- `alt` obligatoire sur toutes les `<img>`
- Contraste suffisant : ratio minimum 4.5:1 (WCAG AA)
- Focus visible sur tous les éléments interactifs

---

## 15. CHECKLIST DE LIVRAISON

### 15.1 Avant déploiement

- [ ] Plugin ACF Pro activé et configuré
- [ ] Tous les groupes de champs ACF importés
- [ ] Plugin Polylang ou WPML configuré (fr + zgh)
- [ ] Plugin Contact Form 7 ou WPForms pour formulaires
- [ ] Menus créés et assignés aux emplacements
- [ ] Pages créées avec le bon template assigné
- [ ] Taxonomies : termes créés pour `genre`, `variante`, `pays`
- [ ] Vol. et N° calculés correctement en PHP
- [ ] Mode sombre/clair fonctionnel
- [ ] Responsive testé (mobile 375px, tablette 768px, desktop 1280px)
- [ ] Barre de progression de lecture fonctionnelle
- [ ] Toggle hamburger mobile fonctionnel
- [ ] PDF downloads testés
- [ ] Icônes géométriques SVG rendues correctement sur tous les navigateurs

### 15.2 SEO & Méta

- [ ] Plugin Yoast SEO ou RankMath installé
- [ ] Open Graph configuré (image de partage par article)
- [ ] Schema markup `Article` sur les singles
- [ ] Sitemap XML généré
- [ ] `lang` et `dir` corrects dans `<html>` selon la langue

### 15.3 Tests d'intégration

- [ ] Article de chaque genre publié et affiché correctement
- [ ] Sidebar auteur affichée sur tous les singles sauf dossier
- [ ] Bloc "Réalisé par" affiché uniquement sur dossiers/reportages multi-auteurs
- [ ] Icônes géométriques affichées correctement partout
- [ ] Boutons PDF actifs et lien vers fichier correct
- [ ] Archives navigables par volume
- [ ] Agenda : événements affichés par mois

---

## ANNEXES

### A. Plugins WordPress recommandés

| Plugin | Usage | Gratuit/Payant |
|--------|-------|----------------|
| Advanced Custom Fields Pro | Tous les champs personnalisés | Payant |
| Polylang | Multilingue FR/ZG/EN | Gratuit (Pro pour plus) |
| Contact Form 7 | Formulaires contribuer & agenda | Gratuit |
| Yoast SEO | SEO + Open Graph | Gratuit |
| WP Super Cache | Performance | Gratuit |
| Co-Authors Plus | Co-auteurs sur articles | Gratuit |
| SearchWP | Recherche avancée | Payant (option) |
| WP PDF Generator | PDF dynamiques | Gratuit/Payant |

### B. Ressources de référence (fichiers HTML livrés)

| Fichier | Contenu |
|---------|---------|
| `tangalt-homepage.html` | Page d'accueil complète annotée PHP |
| `tangalt-grand-entretien-v2.html` | Template Grand entretien avec exergues |
| `tangalt-templates-v2.html` | 8 templates singles navigables |
| `tangalt-quebec-afrique.html` | Sections Québec + Afrique du Nord |
| `tangalt-repertoire-tamazight.html` | Répertoire universel auteurs Tamazight |
| `tangalt-theatre-chanson.html` | Sections Théâtre + Chanson |
| `tangalt-complet.html` | 11 sections supplémentaires |
| `tangalt-icons-pdf.html` | Système d'icônes géo + composants PDF |

### C. Conventions de nommage

```
Classes CSS     : kebab-case          → .article-byline, .pdf-btn-primary
Fonctions PHP   : snake_case prefixé  → tangalt_get_volume(), tangalt_icon_geo()
Hooks WP        : snake_case prefixé  → tangalt_setup, tangalt_enqueue
Variables CSS   : kebab-case, --      → --tam-light, --border-light
IDs HTML        : kebab-case          → #site-header, #nav-main
Fichiers        : kebab-case          → single-grand-entretien.php
Groupes ACF     : snake_case prefixé  → tangalt_article_meta
```

### D. Contacts

**Nacer Mouterfi** — Fondateur Scriptaweb, éditeur Tangalt  
Développement WordPress natif — Migration depuis Divi  
Contact : via Scriptaweb.ca

---

*Document généré par Claude · Anthropic · Mai 2026*  
*Version 1.0 — Prêt pour Claude Code / Antigravity*
