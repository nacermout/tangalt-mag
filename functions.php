<?php
/**
 * Tangalt Magazine — functions.php
 * ----------------------------------------------------
 * Contient toutes les configurations initiales, hooks,
 * taxonomies personnalisées, types de publication,
 * moteurs d'icônes géométriques et helpers de calculs.
 *
 * Strictement préfixé tangalt_ et conforme aux standards WP.
 * Zéro emoji admis dans le code des templates PHP.
 */

if (!defined('ABSPATH')) {
    exit; // Sécurité
}

// ACF — Champs pour pages encyclopédiques (Tamazight, Québec, AFN)
require_once get_template_directory() . '/inc/acf-pages-encyclopediques.php';

// RÉPÉTEUR NATIF (Hors Plugin) — Bibliographies, Livres
require_once get_template_directory() . '/inc/admin/repeater-livres.php';

// ÉDITEUR CLASSIQUE — Personnalisation PAO, TinyMCE, Notes de Bas de Page
require_once get_template_directory() . '/inc/admin/editor-tweaks.php';

/**
 * ── SUPPORT DU THÈME ──
 */
function tangalt_setup() {
    // Balise de titre dynamique
    add_theme_support('title-tag');
    
    // Support des images à la une (vignettes)
    add_theme_support('post-thumbnails');
    
    // Support HTML5 sémantique
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'gallery',
        'caption',
        'style',
        'script'
    ));
    
    // Logo personnalisé
    add_theme_support('custom-logo');

    // Enregistrement des tailles d'images personnalisées
    add_image_size('tangalt-cover',    1280, 548,  true);  // Hero 21/9
    add_image_size('tangalt-card',     560,  373,  true);  // Carte 3/2
    add_image_size('tangalt-portrait', 400,  533,  true);  // Portrait 3/4
    add_image_size('tangalt-livre',    300,  450,  true);  // Couverture 2/3
    add_image_size('tangalt-thumb',    200,  200,  true);  // Miniature 1/1
    add_image_size('tangalt-report',   1280, 457,  true);  // Reportage 16/7
}
add_action('after_setup_theme', 'tangalt_setup');

/**
 * ── ENREGISTREMENT DES MENUS DE NAVIGATION ──
 */
function tangalt_menus() {
    register_nav_menus(array(
        'primary'  => esc_html__('Navigation principale', 'tangalt-mag'),
        'footer-1' => esc_html__('Footer — Revue', 'tangalt-mag'),
        'footer-2' => esc_html__('Footer — Création', 'tangalt-mag'),
        'footer-3' => esc_html__('Footer — À propos', 'tangalt-mag'),
    ));
}
add_action('init', 'tangalt_menus');

/**
 * ── ENREGISTREMENT DES SCRIPTS ET STYLES ──
 */
function tangalt_enqueue() {
    // Google Fonts : EB Garamond et Fira Sans
    wp_enqueue_style(
        'tangalt-fonts',
        'https://fonts.googleapis.com/css2?family=EB+Garamond:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400;1,500;1,600&family=Fira+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400&display=swap',
        array(),
        null
    );

    // Variables de Design System
    wp_enqueue_style(
        'tangalt-variables',
        get_template_directory_uri() . '/assets/css/variables.css',
        array(),
        '1.0.0'
    );

    // Style principal
    wp_enqueue_style(
        'tangalt-style',
        get_stylesheet_uri(),
        array('tangalt-variables', 'tangalt-fonts'),
        '1.0.0'
    );

    // CSS de mise en page globale
    wp_enqueue_style(
        'tangalt-base',
        get_template_directory_uri() . '/assets/css/base.css',
        array('tangalt-variables'),
        '1.0.1'
    );

    // CSS Header
    wp_enqueue_style(
        'tangalt-header',
        get_template_directory_uri() . '/assets/css/header.css',
        array('tangalt-base'),
        '1.0.0'
    );

    // CSS Footer
    wp_enqueue_style(
        'tangalt-footer',
        get_template_directory_uri() . '/assets/css/footer.css',
        array('tangalt-base'),
        '1.0.0'
    );

    // CSS Singles (articles)
    wp_enqueue_style(
        'tangalt-singles',
        get_template_directory_uri() . '/assets/css/singles.css',
        array('tangalt-base'),
        '1.0.0'
    );

    // CSS Front-page Hero Adaptatif
    if (is_front_page()) {
        wp_enqueue_style(
            'tangalt-hero-grid',
            get_template_directory_uri() . '/assets/css/hero-grid.css',
            array('tangalt-base'),
            '1.0.0'
        );
    }

    // CSS Pages Gabarits (Phase 3)
    wp_enqueue_style(
        'tangalt-templates',
        get_template_directory_uri() . '/assets/css/templates.css',
        array('tangalt-base'),
        '1.0.0'
    );

    // CSS Sections Québec & Afrique du Nord
    if (is_page_template('page-quebec.php') || is_page_template('page-afrique-du-nord.php') || is_page('quebec') || is_page('afrique-du-nord')) {
        wp_enqueue_style(
            'tangalt-qc-afn',
            get_template_directory_uri() . '/assets/css/quebec-afrique.css',
            array('tangalt-base'),
            '1.0.0'
        );
    }

    // CSS Répertoire Tamazight
    if (is_page_template('page-tamazight.php') || is_page('tamazight') || is_page('repertoire-tamazight')) {
        wp_enqueue_style(
            'tangalt-repertoire-tam',
            get_template_directory_uri() . '/assets/css/repertoire-tamazight.css',
            array('tangalt-base'),
            '1.0.0'
        );
    }

    // CSS Spécifique Grand Entretien
    if (is_page_template('single-grand-entretien.php') || (is_singular('post') && get_page_template_slug(get_queried_object_id()) === 'single-grand-entretien.php')) {
        wp_enqueue_style(
            'tangalt-grand-entretien',
            get_template_directory_uri() . '/assets/css/grand-entretien.css',
            array('tangalt-singles'),
            '1.0.0'
        );
    }

    // CSS Composants PDF
    wp_enqueue_style(
        'tangalt-pdf',
        get_template_directory_uri() . '/assets/css/pdf.css',
        array('tangalt-base'),
        '1.0.0'
    );

    // CSS Icônes
    wp_enqueue_style(
        'tangalt-icons',
        get_template_directory_uri() . '/assets/css/icons.css',
        array('tangalt-base'),
        '1.0.0'
    );

    // Scripts d'en-tête et de thème sombres (en footer, différés)
    wp_enqueue_script(
        'tangalt-theme',
        get_template_directory_uri() . '/assets/js/theme-mode.js',
        array(),
        '1.0.0',
        true
    );

    // Barre de progression de lecture
    wp_enqueue_script(
        'tangalt-progress',
        get_template_directory_uri() . '/assets/js/progress-bar.js',
        array(),
        '1.0.0',
        true
    );

    // Navigation mobile hamburger
    wp_enqueue_script(
        'tangalt-nav',
        get_template_directory_uri() . '/assets/js/nav-mobile.js',
        array(),
        '1.0.0',
        true
    );

    // Gestion des boutons PDF
    wp_enqueue_script(
        'tangalt-pdf',
        get_template_directory_uri() . '/assets/js/pdf-generate.js',
        array(),
        '1.0.0',
        true
    );
}
add_action('wp_enqueue_scripts', 'tangalt_enqueue');

/**
 * ── CHARGEMENT DES STYLES PERSONNALISÉS DE L'ADMIN ──
 */
function tangalt_admin_styles() {
    wp_enqueue_style(
        'tangalt-admin-theme',
        get_template_directory_uri() . '/assets/css/admin-theme.css',
        array(),
    );
    
    // Activer le moteur de médias de WordPress (pop-up images)
    wp_enqueue_media();
    
    // Charger le JS du Répéteur natif
    wp_enqueue_script(
        'tangalt-admin-repeater',
        get_template_directory_uri() . '/assets/js/admin-repeater.js',
        array('jquery'),
        '1.0.0',
        true
    );
}
add_action('admin_enqueue_scripts', 'tangalt_admin_styles');

/**
 * ── CALCUL DYNAMIQUE VOLUME ET NUMÉRO ──
 * Volume calculé par année depuis octobre 2022.
 * Numéro hebdomadaire calculé par semaine depuis octobre 2022.
 */
function tangalt_get_volume() {
    $debut = new DateTime('2022-10-01');
    $now   = new DateTime();
    $diff  = $debut->diff($now);
    return floor($diff->days / 365) + 1;
}

function tangalt_get_numero() {
    $debut = new DateTime('2022-10-01');
    $now   = new DateTime();
    $diff  = $debut->diff($now);
    return floor($diff->days / 7) + 1;
}

/**
 * ── Rôle : Récupérateur universel du Surtitre
 * Renvoie le surtitre explicite ou le fallback (ex: auteur d'œuvre pour une critique).
 */
function tangalt_get_surtitre($post_id = null) {
    if (!$post_id) {
        $post_id = get_the_ID();
    }
    if (!$post_id) {
        return '';
    }
    
    // 1. Tenter de récupérer le champ explicite universel
    $explicit = get_field('article_surtitre', $post_id);
    if (!empty($explicit)) {
        return $explicit;
    }
    
    // 2. Tenter le fallback logique (Auteur de l'œuvre pour les Critiques par exemple)
    $author_fallback = get_field('oeuvre_auteur', $post_id);
    if (!empty($author_fallback)) {
        return $author_fallback;
    }
    
    return ''; // Rien n'est trouvé
}

/**
 * ── TAILLE ET TEXTE DE L'EXTRAIT ──
 */
add_filter('excerpt_length', function() {
    return 30; // 30 mots maximum
});

add_filter('excerpt_more', function() {
    return '…';
});

/**
 * ── TAXONOMIES PERSONNALISÉES ──
 * Enregistrement de 'genre', 'variante' et 'pays'
 */
function tangalt_register_taxonomies() {
    // Genre éditorial
    register_taxonomy('genre', 'post', array(
        'hierarchical'      => true,
        'labels'            => array(
            'name'              => _x('Genres éditoriaux', 'taxonomy general name', 'tangalt-mag'),
            'singular_name'     => _x('Genre éditorial', 'taxonomy singular name', 'tangalt-mag'),
            'search_items'      => __('Rechercher des genres', 'tangalt-mag'),
            'all_items'         => __('Tous les genres', 'tangalt-mag'),
            'parent_item'       => __('Genre parent', 'tangalt-mag'),
            'parent_item_colon' => __('Genre parent :', 'tangalt-mag'),
            'edit_item'         => __('Modifier le genre', 'tangalt-mag'),
            'update_item'       => __('Mettre à jour le genre', 'tangalt-mag'),
            'add_new_item'      => __('Ajouter un nouveau genre', 'tangalt-mag'),
            'new_item_name'     => __('Nom du nouveau genre', 'tangalt-mag'),
            'menu_name'         => __('Genres éditoriaux', 'tangalt-mag'),
        ),
        'show_ui'           => true,
        'show_admin_column' => true,
        'query_var'         => true,
        'rewrite'           => array('slug' => 'genre'),
        'show_in_rest'      => true,
    ));

    // Variante tamazight
    register_taxonomy('variante', 'post', array(
        'hierarchical'      => false,
        'labels'            => array(
            'name'              => _x('Variantes tamazight', 'taxonomy general name', 'tangalt-mag'),
            'singular_name'     => _x('Variante tamazight', 'taxonomy singular name', 'tangalt-mag'),
            'search_items'      => __('Rechercher des variantes', 'tangalt-mag'),
            'all_items'         => __('Toutes les variantes', 'tangalt-mag'),
            'edit_item'         => __('Modifier la variante', 'tangalt-mag'),
            'update_item'       => __('Mettre à jour la variante', 'tangalt-mag'),
            'add_new_item'      => __('Ajouter une nouvelle variante', 'tangalt-mag'),
            'menu_name'         => __('Variantes tamazight', 'tangalt-mag'),
        ),
        'show_ui'           => true,
        'show_admin_column' => true,
        'query_var'         => true,
        'rewrite'           => array('slug' => 'variante'),
        'show_in_rest'      => true,
    ));

    // Auteurs et Contributeurs (Remplace les comptes utilisateurs WordPress)
    register_taxonomy('auteur_invite', 'post', array(
        'hierarchical'      => false,
        'labels'            => array(
            'name'              => _x('Auteurs & Contributeurs', 'taxonomy general name', 'tangalt-mag'),
            'singular_name'     => _x('Auteur', 'taxonomy singular name', 'tangalt-mag'),
            'search_items'      => __('Rechercher des auteurs', 'tangalt-mag'),
            'all_items'         => __('Tous les auteurs', 'tangalt-mag'),
            'edit_item'         => __('Modifier l\'auteur', 'tangalt-mag'),
            'update_item'       => __('Mettre à jour l\'auteur', 'tangalt-mag'),
            'add_new_item'      => __('Ajouter un auteur', 'tangalt-mag'),
            'new_item_name'     => __('Nom de l\'auteur', 'tangalt-mag'),
            'menu_name'         => __('Auteurs', 'tangalt-mag'),
        ),
        'show_ui'           => true,
        'show_admin_column' => true,
        'query_var'         => true,
        'rewrite'           => array('slug' => 'auteur'),
        'show_in_rest'      => true,
    ));

    // Pays / Région d'origine ou de d'étude
    register_taxonomy('pays', 'post', array(
        'hierarchical'      => false,
        'labels'            => array(
            'name'              => _x('Pays / Régions', 'taxonomy general name', 'tangalt-mag'),
            'singular_name'     => _x('Pays / Région', 'taxonomy singular name', 'tangalt-mag'),
            'search_items'      => __('Rechercher des pays', 'tangalt-mag'),
            'all_items'         => __('Tous les pays', 'tangalt-mag'),
            'edit_item'         => __('Modifier le pays', 'tangalt-mag'),
            'update_item'       => __('Mettre à jour le pays', 'tangalt-mag'),
            'add_new_item'      => __('Ajouter un nouveau pays', 'tangalt-mag'),
            'menu_name'         => __('Pays / Régions', 'tangalt-mag'),
        ),
        'show_ui'           => true,
        'show_admin_column' => true,
        'query_var'         => true,
        'rewrite'           => array('slug' => 'pays'),
        'show_in_rest'      => true,
    ));

    // 5. TAXONOMIE STRUCTURELLE : Numéro Éditorial
    register_taxonomy('numero', 'post', array(
        'labels' => array(
            'name'              => _x('Numéros', 'taxonomy general name', 'tangalt-mag'),
            'singular_name'     => _x('Numéro', 'taxonomy singular name', 'tangalt-mag'),
            'search_items'      => __('Rechercher des numéros', 'tangalt-mag'),
            'all_items'         => __('Tous les numéros', 'tangalt-mag'),
            'edit_item'         => __('Modifier le numéro', 'tangalt-mag'),
            'update_item'       => __('Mettre à jour le numéro', 'tangalt-mag'),
            'add_new_item'      => __('Ajouter un nouveau numéro', 'tangalt-mag'),
            'menu_name'         => __('Numéros / Éditions', 'tangalt-mag'),
        ),
        'hierarchical'      => false,
        'show_ui'           => true,
        'show_admin_column' => true,
        'query_var'         => true,
        'rewrite'           => array('slug' => 'numero'),
        'show_in_rest'      => true,
    ));

    // 6. TAXONOMIE STRUCTURELLE : Dossiers Thématiques
    register_taxonomy('dossier_thematique', 'post', array(
        'labels' => array(
            'name'              => _x('Dossiers', 'taxonomy general name', 'tangalt-mag'),
            'singular_name'     => _x('Dossier', 'taxonomy singular name', 'tangalt-mag'),
            'search_items'      => __('Rechercher des dossiers', 'tangalt-mag'),
            'all_items'         => __('Tous les dossiers', 'tangalt-mag'),
            'edit_item'         => __('Modifier le dossier', 'tangalt-mag'),
            'update_item'       => __('Mettre à jour le dossier', 'tangalt-mag'),
            'add_new_item'      => __('Ajouter un nouveau dossier', 'tangalt-mag'),
            'menu_name'         => __('Dossiers Collections', 'tangalt-mag'),
        ),
        'hierarchical'      => false,
        'show_ui'           => true,
        'show_admin_column' => true,
        'query_var'         => true,
        'rewrite'           => array('slug' => 'dossier-collection'),
        'show_in_rest'      => true,
    ));
    
    // 1. Ajouter des règles de réécriture explicites pour les 9+ genres au root (Toujours enregistrées)
    $genres_directs = array('grand-entretien','rencontre','critique','livre','chronique','dossier','reportage','breves','plumes','billet');
    foreach ($genres_directs as $g) {
        add_rewrite_rule('^' . $g . '/?$', 'index.php?genre=' . $g, 'top');
    }
    // Alias spécifiques menus utilisateur
    add_rewrite_rule('^presentation-de-livre/?$', 'index.php?genre=livre', 'top');

    // 2. NOUVEAU : Règles de réécriture pour les archives de BASE de taxonomie (ex: /genre/, /pays/)
    add_rewrite_rule('^genre/?$', 'index.php?tangalt_tax_base=genre', 'top');
    add_rewrite_rule('^pays/?$', 'index.php?tangalt_tax_base=pays', 'top');
    add_rewrite_rule('^variante/?$', 'index.php?tangalt_tax_base=variante', 'top');
    add_rewrite_rule('^auteur/?$', 'index.php?tangalt_tax_base=auteur_invite', 'top');
    add_rewrite_rule('^dossier/?$', 'index.php?tangalt_tax_base=dossier_thematique', 'top');
    add_rewrite_rule('^numero/?$', 'index.php?tangalt_tax_base=numero', 'top');

    // Unification Finale Architecture : Flush des permaliens une fois après modif
    if (get_option('tangalt_permalinks_flushed_v11') !== 'yes') {
        flush_rewrite_rules(false);
        update_option('tangalt_permalinks_flushed_v11', 'yes');
    }
}
add_action('init', 'tangalt_register_taxonomies');

/**
 * Gestionnaire des Archives de BASE des taxonomies
 */
function tangalt_query_vars($vars) {
    $vars[] = 'tangalt_tax_base';
    return $vars;
}
add_filter('query_vars', 'tangalt_query_vars');

function tangalt_taxonomy_base_template($template) {
    if (get_query_var('tangalt_tax_base')) {
        $new_template = locate_template(array('taxonomy-archive-base.php'));
        if (!empty($new_template)) {
            return $new_template;
        }
    }
    return $template;
}
add_filter('template_include', 'tangalt_taxonomy_base_template');

/**
 * ── CUSTOM POST TYPE ÉVÉNEMENT (AGENDA) ──
 */
function tangalt_register_cpts() {
    register_post_type('evenement', array(
        'labels'             => array(
            'name'               => _x('Événements', 'post type general name', 'tangalt-mag'),
            'singular_name'      => _x('Événement', 'post type singular name', 'tangalt-mag'),
            'menu_name'          => _x('Agenda', 'admin menu', 'tangalt-mag'),
            'name_admin_bar'     => _x('Événement', 'add new on admin bar', 'tangalt-mag'),
            'add_new'            => _x('Ajouter un événement', 'evenement', 'tangalt-mag'),
            'add_new_item'       => __('Ajouter un nouvel événement', 'tangalt-mag'),
            'new_item'           => __('Nouvel événement', 'tangalt-mag'),
            'edit_item'          => __('Modifier l\'événement', 'tangalt-mag'),
            'view_item'          => __('Voir l\'événement', 'tangalt-mag'),
            'all_items'          => __('Tous les événements', 'tangalt-mag'),
            'search_items'       => __('Rechercher des événements', 'tangalt-mag'),
            'not_found'          => __('Aucun événement trouvé', 'tangalt-mag'),
            'not_found_in_trash' => __('Aucun événement trouvé dans la corbeille', 'tangalt-mag'),
        ),
        'public'             => true,
        'publicly_queryable' => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'query_var'          => true,
        'rewrite'            => array('slug' => 'agenda'),
        'capability_type'    => 'post',
        'has_archive'        => true,
        'hierarchical'       => false,
        'menu_position'      => 5,
        'menu_icon'          => 'dashicons-calendar-alt',
        'supports'           => array('title', 'editor', 'thumbnail', 'custom-fields'),
        'show_in_rest'       => true,
    ));
}
add_action('init', 'tangalt_register_cpts');

/**
 * ── SHORTCODE MOTS TAMAZIGHT INLINE ──
 * Usage : [tam]mots[/tam] -> <span class="tam">mots</span>
 */
function tangalt_tam_shortcode($atts, $content = null) {
    if (null === $content) {
        return '';
    }
    return '<span class="tam">' . esc_html($content) . '</span>';
}
add_shortcode('tam', 'tangalt_tam_shortcode');

/**
 * ── ICÔNES GÉOMÉTRIQUES SVG PARAMÉTRABLES (Section 9.3) ──
 * Génère des formes vectorielles nettes et fluides conformes aux standards
 */
function tangalt_icon_geo($forme = 'cercle', $couleur = 'var(--tam-light)', $taille = 44, $contour = false) {
    $s = intval($taille);
    $c = esc_attr($couleur);
    $vb = "0 0 44 44";
    $fill  = $contour ? 'none' : $c;
    $stroke = $contour ? $c : 'none';
    $sw = '2.5';

    $shapes = array(
        'cercle'          => "<circle cx='22' cy='22' r='18' fill='$fill' stroke='$stroke' stroke-width='$sw'/>",
        'carre'           => "<rect x='8' y='8' width='28' height='28' fill='$fill' stroke='$stroke' stroke-width='$sw'/>",
        'losange'         => "<polygon points='22,4 40,22 22,40 4,22' fill='$fill' stroke='$stroke' stroke-width='$sw'/>",
        'etoile'          => "<path d='M22 4 L25 19 L40 22 L25 25 L22 40 L19 25 L4 22 L19 19 Z' fill='$fill' stroke='$stroke' stroke-width='$sw'/>",
        'triangle'        => "<polygon points='22,6 40,38 4,38' fill='$fill' stroke='$stroke' stroke-width='$sw' stroke-linejoin='round'/>",
        'hexagone'        => "<polygon points='22,4 38,13 38,31 22,40 6,31 6,13' fill='$fill' stroke='$stroke' stroke-width='$sw'/>",
        'demi-cercle'     => "<path d='M6 22 A16 16 0 0 1 38 22 Z' fill='$fill' stroke='$stroke' stroke-width='$sw'/>",
        'cercle-centre'   => "<circle cx='22' cy='22' r='15' fill='none' stroke='$c' stroke-width='2'/><circle cx='22' cy='22' r='5' fill='$c'/>",
        'octogone'        => "<polygon points='15,4 29,4 40,15 40,29 29,40 15,40 4,29 4,15' fill='$fill' stroke='$stroke' stroke-width='$sw'/>",
        'parallelogramme' => "<polygon points='10,34 18,10 34,10 26,34' fill='$fill' stroke='$stroke' stroke-width='$sw'/>",
        'croix'           => "<rect x='18' y='4' width='8' height='36' fill='$c' rx='1'/><rect x='4' y='18' width='36' height='8' fill='$c' rx='1'/>",
    );

    $path = isset($shapes[$forme]) ? $shapes[$forme] : $shapes['cercle'];
    return "<svg width='$s' height='$s' viewBox='$vb'>$path</svg>";
}

/**
 * ── CORRESPONDANCES GENRE → ICÔNE (Section 9.3) ──
 */
function tangalt_genre_icon($genre) {
    $map = array(
        'poesie'          => array('cercle', 'var(--tam-light)', false),
        'roman'           => array('carre', 'var(--flame)', false),
        'critique'        => array('losange', 'var(--ci-light)', false),
        'grand-entretien' => array('losange', 'var(--flame)', false),
        'theatre'         => array('triangle', 'var(--th-light)', false),
        'chanson'         => array('cercle-centre', 'var(--mu-gold)', false),
        'dictionnaire'    => array('hexagone', 'var(--in-light)', false),
        'conte'           => array('demi-cercle', 'var(--po-light)', false),
        'rencontre'       => array('demi-cercle', 'var(--po-light)', false),
        'chronique'       => array('carre', 'var(--flame)', true),
        'billet'          => array('cercle', 'var(--ink-dim)', true),
        'dossier'         => array('triangle', 'var(--flame)', true),
        'reportage'       => array('parallelogramme', 'var(--afn-light)', false),
        'breves'          => array('croix', 'var(--ember)', false),
        'livre'           => array('hexagone', 'var(--in-light)', false),
        'vedette'         => array('etoile', 'var(--mu-gold)', false),
        'quebec'          => array('octogone', 'var(--qc-light)', true),
    );
    return isset($map[$genre]) ? $map[$genre] : array('cercle', 'var(--flame)', false);
}

/**
 * ── AVATAR AUTEUR GÉOMÉTRIQUE AVEC INITIALES (Section 9.3) ──
 */
function tangalt_author_avatar_geo($user_id, $size = 52) {
    $forme  = get_user_meta($user_id, 'author_icon_forme', true) ?: 'cercle';
    $color  = get_user_meta($user_id, 'author_icon_color', true) ?: 'var(--tam-light)';
    
    $userdata = get_userdata($user_id);
    $name   = $userdata ? $userdata->display_name : '';
    $initials = tangalt_get_initials($name);
    
    $vb = "0 0 52 52";
    $shapes = array(
        'cercle'   => "<circle cx='26' cy='26' r='22' fill='$color'/>",
        'carre'    => "<rect x='4' y='4' width='44' height='44' fill='$color'/>",
        'losange'  => "<polygon points='26,3 49,26 26,49 3,26' fill='$color'/>",
        'triangle' => "<polygon points='26,4 49,48 3,48' fill='$color'/>",
        'hexagone' => "<polygon points='26,4 46,15 46,37 26,48 6,37 6,15' fill='$color'/>",
        'etoile'   => "<path d='M26 4 L30 20 L47 26 L30 32 L26 48 L22 32 L5 26 L22 20 Z' fill='$color'/>",
    );
    
    $shape = isset($shapes[$forme]) ? $shapes[$forme] : $shapes['cercle'];
    return "<svg width='$size' height='$size' viewBox='$vb'>$shape<text x='26' y='33' text-anchor='middle' font-family='EB Garamond,serif' font-size='14' font-weight='700' fill='white'>$initials</text></svg>";
}


/**
 * ── HELPER EXTRACTION INITIALES (Section 9.1) ──
 */
function tangalt_get_initials($name) {
    if (empty($name)) {
        return '';
    }
    $parts = explode(' ', $name);
    $initials = '';
    foreach ($parts as $p) {
        $initials .= strtoupper(substr($p, 0, 1)) . '.';
    }
    return trim($initials);
}

/**
 * ── BOUTONS ET COMPOSANTS PDF (Section 9.4) ──
 */
function tangalt_pdf_button($type = 'simple', $label = 'Télécharger PDF', $post_id = null) {
    $pdf_file = $post_id ? get_field('pdf_file', $post_id) : null;
    $pdf_url  = ($pdf_file && isset($pdf_file['url'])) ? esc_url($pdf_file['url']) : '#';
    $icon = '<svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>';
    
    switch ($type) {
        case 'primary':
            return "<a href='$pdf_url' class='pdf-btn-primary' download>$icon " . esc_html($label) . "</a>";
            
        case 'block':
            $title = get_the_title($post_id);
            $date  = get_the_date('j F Y', $post_id);
            $categories = get_the_category($post_id);
            $cat_name = !empty($categories) ? $categories[0]->name : 'Article';
            
            $geo_icon = tangalt_icon_geo('losange', 'var(--tam-light)', 32);
            
            return "<div class='pdf-block'>
                <div class='pdf-block-icon'>$geo_icon</div>
                <div class='pdf-block-info'>
                    <div class='pdf-block-type'>" . esc_html($cat_name) . "</div>
                    <div class='pdf-block-titre'>" . esc_html($title) . "</div>
                    <div class='pdf-block-meta'>Tangalt &middot; " . esc_html($date) . "</div>
                </div>
                <div class='pdf-block-actions'>
                    <a href='$pdf_url' class='pdf-btn-primary' download>$icon Télécharger</a>
                </div>
            </div>";
            
        default: // simple
            return "<a href='$pdf_url' class='pdf-btn' download>$icon " . esc_html($label) . "</a>";
    }
}

/**
 * ── WALKER MEGA-MENU À 3 NIVEAUX ──
 * Niveau 0 : nav-item (lien principal)
 * Niveau 1 : submenu (dropdown, affiché au hover CSS)
 * Niveau 2 : submenu-nested (sous-sous-menu, ex: AFN → Algérie)
 * Zéro JavaScript, zéro plugin. CSS-only hover.
 */
class Tangalt_Walker extends Walker_Nav_Menu {

    function start_lvl(&$output, $depth = 0, $args = null) {
        if ($depth === 0) {
            $output .= '<div class="submenu">';
        } elseif ($depth === 1) {
            $output .= '<div class="submenu-nested">';
        }
    }

    function end_lvl(&$output, $depth = 0, $args = null) {
        if ($depth <= 1) {
            $output .= '</div>';
        }
    }

    function start_el(&$output, $item, $depth = 0, $args = null, $id = 0) {
        $classes    = empty($item->classes) ? array() : (array) $item->classes;
        $has_children = in_array('menu-item-has-children', $classes);
        $is_current = in_array('current-menu-item', $classes)
                   || in_array('current-menu-ancestor', $classes);
        $active     = $is_current ? 'active' : '';

        if ($depth === 0) {
            // ── Niveau 0 : lien principal ──
            $output .= '<div class="nav-item">';

            $style = '';
            if (strtolower($item->title) === 'amawal') {
                $style = ' style="color:var(--tam);"';
            }

            $output .= '<a href="' . esc_url($item->url) . '" class="nav-link ' . esc_attr($active) . '"' . $style . '>';
            $output .= esc_html($item->title);
            if ($has_children) {
                $output .= ' <svg width="10" height="10" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="6 9 12 15 18 9"/></svg>';
            }
            $output .= '</a>';

        } elseif ($depth === 1) {
            // ── Niveau 1 : entrée dropdown ──
            if ($has_children) {
                // Parent de sous-sous-menu (ex: "Afrique du Nord")
                $output .= '<div class="submenu-group">';
                $output .= '<span class="submenu-group-label">' . esc_html($item->title) . '</span>';
            } else {
                $output .= '<a href="' . esc_url($item->url) . '" class="submenu-link ' . esc_attr($active) . '">';
                $output .= esc_html($item->title);
                $output .= '</a>';
            }

        } elseif ($depth === 2) {
            // ── Niveau 2 : sous-sous-entrée ──
            $output .= '<a href="' . esc_url($item->url) . '" class="submenu-nested-link ' . esc_attr($active) . '">';
            $output .= esc_html($item->title);
            $output .= '</a>';
        }
    }

    function end_el(&$output, $item, $depth = 0, $args = null) {
        $classes = empty($item->classes) ? array() : (array) $item->classes;
        $has_children = in_array('menu-item-has-children', $classes);

        if ($depth === 0) {
            $output .= '</div>'; // close .nav-item
        } elseif ($depth === 1 && $has_children) {
            $output .= '</div>'; // close .submenu-group
        }
    }
}

/**
 * ── REDIRECTION PDF (Section 11.2) ──
 * Redirige vers le fichier PDF ACF attaché à l'article.
 */
function tangalt_generate_pdf() {
    if (!isset($_GET['action']) || $_GET['action'] !== 'tangalt_pdf') {
        return;
    }
    $post_id = isset($_GET['post_id']) ? intval($_GET['post_id']) : 0;
    if (!$post_id) {
        return;
    }
    $pdf_file = get_field('pdf_file', $post_id);
    $pdf_url  = ($pdf_file && isset($pdf_file['url'])) ? $pdf_file['url'] : '';
    if ($pdf_url) {
        wp_redirect(esc_url($pdf_url));
        exit;
    }
}
add_action('init', 'tangalt_generate_pdf');

/**
 * ── ENREGISTREMENT PROGRAMMATIQUE DES CHAMPS ACF (Section 5) ──
 * Enregistre tous les groupes de champs personnalisés requis en PHP.
 * S'exécute uniquement si l'extension ACF est activée.
 * No emoji.
 */
function tangalt_register_acf_fields() {
    if ( ! function_exists( 'acf_add_local_field_group' ) ) {
        return;
    }

    // 0. Groupe : Surtitre d'article (Dédié à la position haute)
    acf_add_local_field_group( array(
        'key' => 'group_tangalt_kicker',
        'title' => 'Surtitre',
        'fields' => array(
            array(
                'key' => 'field_tangalt_article_surtitre',
                'label' => 'Surtitre de l\'article',
                'name' => 'article_surtitre',
                'type' => 'text',
                'placeholder' => 'Ex: Mohammed Dib',
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'post_type',
                    'operator' => '==',
                    'value' => 'post',
                ),
            ),
        ),
        'position' => 'acf_after_title',
        'style' => 'seamless',
        'label_placement' => 'top',
    ) );

    // 1. Groupe : tangalt_article_meta
    acf_add_local_field_group( array(
        'key' => 'group_tangalt_article_meta',
        'title' => 'Tangalt — Métadonnées d\'article',
        'fields' => array(
            array(
                'key' => 'field_tangalt_chapo',
                'label' => 'Chapô',
                'name' => 'chapo',
                'type' => 'textarea',
                'rows' => 3,
            ),
            array(
                'key' => 'field_tangalt_thumb_caption',
                'label' => 'Légende de l\'image mise en avant',
                'name' => 'thumbnail_caption',
                'type' => 'text',
                'placeholder' => 'Apparaîtra en bas à gauche de l\'image',
            ),
            array(
                'key' => 'field_tangalt_thumb_credit',
                'label' => 'Crédit photo (Image mise en avant)',
                'name' => 'thumbnail_credit',
                'type' => 'text',
                'placeholder' => 'Ex: © John Doe',
            ),
            array(
                'key' => 'field_tangalt_guest_author',
                'label' => 'Auteur(s) (Texte libre)',
                'name' => 'guest_author',
                'type' => 'text',
                'instructions' => 'Séparez par des virgules s\'il y en a plusieurs. Remplace l\'auteur de l\'article.',
            ),
            array(
                'key' => 'field_tangalt_article_weekly',
                'label' => 'Article « À la une » de la semaine',
                'name' => 'article_weekly',
                'type' => 'true_false',
                'ui' => 1,
            ),
            array(
                'key' => 'field_tangalt_lecture_min',
                'label' => 'Temps de lecture (minutes)',
                'name' => 'lecture_min',
                'type' => 'number',
                'default_value' => '',
            ),
            array(
                'key' => 'field_tangalt_pdf_file',
                'label' => 'Fichier PDF de l\'article',
                'name' => 'pdf_file',
                'type' => 'file',
                'return_format' => 'array',
            ),
            array(
                'key' => 'field_tangalt_lexique_text',
                'label' => 'Lexique Tamazight Inline',
                'name' => 'lex_entrees_text',
                'type' => 'textarea',
                'rows' => 4,
                'instructions' => 'Écrivez une définition par ligne sous le format exact : Mot = Définition (Exemple: Taqbaylit = La langue kabyle)',
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'post_type',
                    'operator' => '==',
                    'value' => 'post',
                ),
            ),
        ),
    ) );

    // 2. Groupe : tangalt_grand_entretien
    acf_add_local_field_group( array(
        'key' => 'group_tangalt_grand_entretien',
        'title' => 'Tangalt — Grand Entretien',
        'fields' => array(
            array(
                'key' => 'field_tangalt_interviewe_nom',
                'label' => 'Nom de l\'interviewé',
                'name' => 'interviewe_nom',
                'type' => 'text',
            ),
            array(
                'key' => 'field_tangalt_interviewe_role',
                'label' => 'Rôle / Titre de l\'interviewé',
                'name' => 'interviewe_role',
                'type' => 'text',
            ),
            array(
                'key' => 'field_tangalt_interviewe_photo',
                'label' => 'Photo de l\'interviewé',
                'name' => 'interviewe_photo',
                'type' => 'image',
                'return_format' => 'array',
            ),
            array(
                'key' => 'field_tangalt_lieu_date',
                'label' => 'Lieu et date',
                'name' => 'lieu_date',
                'type' => 'text',
                'placeholder' => 'ex: Montréal, novembre 2025',
            ),
            array(
                'key' => 'field_tangalt_interviewe_caption',
                'label' => 'Légende de la photo',
                'name' => 'interviewe_caption',
                'type' => 'text',
                'placeholder' => 'ex: Mariana Bendou, Montréal, 2025.',
            ),
            array(
                'key' => 'field_tangalt_interviewe_bio',
                'label' => 'Repères / Biographie courte',
                'name' => 'interviewe_bio',
                'type' => 'textarea',
                'rows' => 3,
                'instructions' => 'Affiché dans le bloc "Repères" du hero.',
            ),
            array(
                'key' => 'field_tangalt_qr',
                'label' => 'Questions / Réponses',
                'name' => 'qr',
                'type' => 'repeater',
                'layout' => 'row',
                'button_label' => 'Ajouter un échange',
                'sub_fields' => array(
                    array(
                        'key' => 'field_tangalt_qr_intertitre',
                        'label' => 'Intertitre (Optionnel)',
                        'name' => 'intertitre',
                        'type' => 'text',
                        'instructions' => 'Si rempli, crée une nouvelle section thématique.',
                    ),
                    array(
                        'key' => 'field_tangalt_qr_question',
                        'label' => 'Question',
                        'name' => 'question',
                        'type' => 'textarea',
                        'rows' => 2,
                    ),
                    array(
                        'key' => 'field_tangalt_qr_reponse',
                        'label' => 'Réponse',
                        'name' => 'reponse',
                        'type' => 'wysiwyg',
                    ),
                ),
            ),
            array(
                'key' => 'field_tangalt_exergues',
                'label' => 'Exergues flottants',
                'name' => 'exergues',
                'type' => 'repeater',
                'layout' => 'table',
                'button_label' => 'Ajouter un exergue',
                'sub_fields' => array(
                    array(
                        'key' => 'field_tangalt_exergue_texte',
                        'label' => 'Texte de l\'exergue',
                        'name' => 'texte',
                        'type' => 'textarea',
                        'rows' => 2,
                    ),
                    array(
                        'key' => 'field_tangalt_exergue_position',
                        'label' => 'Position',
                        'name' => 'position',
                        'type' => 'select',
                        'choices' => array(
                            'gauche' => 'Gauche',
                            'droite' => 'Droite',
                        ),
                    ),
                ),
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'post_template',
                    'operator' => '==',
                    'value' => 'single-grand-entretien.php',
                ),
            ),
        ),
    ) );

    // 3. Groupe : tangalt_poeme
    acf_add_local_field_group( array(
        'key' => 'group_tangalt_poeme',
        'title' => 'Tangalt — Poésie',
        'fields' => array(
            array(
                'key' => 'field_tangalt_poeme_titre_tam',
                'label' => 'Titre en Tamazight',
                'name' => 'titre_tam',
                'type' => 'text',
            ),
            array(
                'key' => 'field_tangalt_poeme_langue_source',
                'label' => 'Langue Source',
                'name' => 'langue_source',
                'type' => 'select',
                'choices' => array(
                    'tamazight' => 'Tamazight',
                    'francais' => 'Français',
                ),
                'default_value' => 'tamazight',
            ),
            array(
                'key' => 'field_tangalt_poeme_note_traduction',
                'label' => 'Note sur la traduction',
                'name' => 'note_traduction',
                'type' => 'textarea',
                'rows' => 3,
            ),
            array(
                'key' => 'field_tangalt_poeme_strophes',
                'label' => 'Strophes (Vers)',
                'name' => 'strophes',
                'type' => 'repeater',
                'layout' => 'row',
                'button_label' => 'Ajouter une strophe / un vers',
                'sub_fields' => array(
                    array(
                        'key' => 'field_tangalt_poeme_vers_tam',
                        'label' => 'Vers en Tamazight',
                        'name' => 'vers_tam',
                        'type' => 'textarea',
                        'rows' => 2,
                    ),
                    array(
                        'key' => 'field_tangalt_poeme_vers_fr',
                        'label' => 'Vers en Français',
                        'name' => 'vers_fr',
                        'type' => 'textarea',
                        'rows' => 2,
                    ),
                ),
            ),
            array(
                'key' => 'field_tangalt_poeme_separateur_tifi',
                'label' => 'Afficher le séparateur Tifinagh (ⵣ ⵣ ⵣ)',
                'name' => 'separateur_tifi',
                'type' => 'true_false',
                'ui' => 1,
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'post_template',
                    'operator' => '==',
                    'value' => 'single-poesie.php',
                ),
            ),
        ),
    ) );

    // 4. Groupe : tangalt_critique
    acf_add_local_field_group( array(
        'key' => 'group_tangalt_critique',
        'title' => 'Tangalt — Critique Littéraire',
        'fields' => array(
            array(
                'key' => 'field_tangalt_critique_tab_general',
                'label' => 'Infos Générales',
                'type' => 'tab',
            ),
            array(
                'key' => 'field_tangalt_critique_auteur',
                'label' => 'Auteur de l\'œuvre (Commun à tous)',
                'name' => 'oeuvre_auteur',
                'type' => 'text',
                'wrapper' => array('width' => '100'),
                'instructions' => 'Le nom de l\'auteur qui sera affiché tout en haut.',
            ),
            array(
                'key' => 'field_tangalt_critique_tab_biblio',
                'label' => 'Bibliographie & Livres',
                'type' => 'tab',
            ),
            array(
                'key' => 'field_tangalt_repeater_bridge',
                'label' => 'Ses Œuvres (Répéteur Illimité)',
                'name' => 'bibliographie_repeater', // Doit correspondre au nom de l'action add_action !
                'type' => 'message',
                'message' => 'Chargement du module répéteur...', // Sera écrasé par le hook render_field
                'new_lines' => '',
                'esc_html' => 0,
            ),

            array(
                'key' => 'field_tangalt_critique_tab_verdict',
                'label' => 'Le Verdict',
                'type' => 'tab',
            ),
            array(
                'key' => 'field_tangalt_critique_verdict',
                'label' => 'Le Verdict de la rédaction',
                'name' => 'verdict',
                'type' => 'textarea',
                'rows' => 3,
            ),
            array(
                'key' => 'field_tangalt_critique_footnotes_text',
                'label' => 'Notes de bas de page',
                'name' => 'footnotes_text',
                'type' => 'textarea',
                'rows' => 4,
                'instructions' => 'Une note par ligne.',
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'post_template',
                    'operator' => '==',
                    'value' => 'single-critique.php',
                ),
            ),
        ),
    ) );

    // 5. Groupe : tangalt_dossier
    acf_add_local_field_group( array(
        'key' => 'group_tangalt_dossier',
        'title' => 'Tangalt — Dossier',
        'fields' => array(
            array(
                'key' => 'field_tangalt_dossier_num',
                'label' => 'Numéro du dossier',
                'name' => 'dossier_num',
                'type' => 'text',
                'placeholder' => 'ex: Nº 12 · Printemps 2025',
            ),
            array(
                'key' => 'field_tangalt_articles_associes',
                'label' => 'Articles liés au dossier',
                'name' => 'articles_associes',
                'type' => 'relationship',
                'post_type' => array( 'post' ),
                'filters' => array( 'search', 'category', 'taxonomy' ),
                'return_format' => 'object',
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'post_template',
                    'operator' => '==',
                    'value' => 'single-dossier.php',
                ),
            ),
        ),
    ) );

    // 6. Groupe : tangalt_reportage
    acf_add_local_field_group( array(
        'key' => 'group_tangalt_reportage',
        'title' => 'Tangalt — Reportage',
        'fields' => array(
            array(
                'key' => 'field_tangalt_rep_ville',
                'label' => 'Ville d\'ancrage',
                'name' => 'rep_ville',
                'type' => 'text',
                'placeholder' => 'ex: Béjaïa',
            ),
            array(
                'key' => 'field_tangalt_rep_pays',
                'label' => 'Pays / Région',
                'name' => 'rep_pays',
                'type' => 'text',
                'placeholder' => 'ex: Kabylie, Algérie',
            ),
            array(
                'key' => 'field_tangalt_reperes_terrain',
                'label' => 'Repères terrain',
                'name' => 'reperes_terrain',
                'type' => 'repeater',
                'layout' => 'table',
                'button_label' => 'Ajouter un repère',
                'sub_fields' => array(
                    array(
                        'key' => 'field_tangalt_rep_titre',
                        'label' => 'Titre',
                        'name' => 'titre',
                        'type' => 'text',
                    ),
                    array(
                        'key' => 'field_tangalt_rep_valeur',
                        'label' => 'Valeur',
                        'name' => 'valeur',
                        'type' => 'text',
                    ),
                ),
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'post_template',
                    'operator' => '==',
                    'value' => 'single-reportage.php',
                ),
            ),
        ),
    ) );

    // 7. Groupe : tangalt_livre
    acf_add_local_field_group( array(
        'key' => 'group_tangalt_livre',
        'title' => 'Tangalt — Bibliothèque (Fiche de Livre)',
        'fields' => array(
            array(
                'key' => 'field_tangalt_livre_isbn',
                'label' => 'ISBN',
                'name' => 'isbn',
                'type' => 'text',
            ),
            array(
                'key' => 'field_tangalt_livre_editeur',
                'label' => 'Éditeur',
                'name' => 'editeur',
                'type' => 'text',
            ),
            array(
                'key' => 'field_tangalt_livre_annee',
                'label' => 'Année de parution',
                'name' => 'annee_parution',
                'type' => 'number',
            ),
            array(
                'key' => 'field_tangalt_livre_pages',
                'label' => 'Nombre de pages',
                'name' => 'nb_pages',
                'type' => 'number',
            ),
            array(
                'key' => 'field_tangalt_livre_langue',
                'label' => 'Langue',
                'name' => 'langue_livre',
                'type' => 'text',
            ),
            array(
                'key' => 'field_tangalt_livre_traducteur',
                'label' => 'Traducteur',
                'name' => 'traducteur',
                'type' => 'text',
            ),
            array(
                'key' => 'field_tangalt_livre_couverture',
                'label' => 'Couverture',
                'name' => 'couverture',
                'type' => 'image',
                'return_format' => 'array',
            ),
            array(
                'key' => 'field_tangalt_livre_extrait',
                'label' => 'Extrait',
                'name' => 'extrait',
                'type' => 'textarea',
                'rows' => 4,
            ),
            array(
                'key' => 'field_tangalt_livre_extrait_tam',
                'label' => 'Extrait en Tamazight',
                'name' => 'extrait_tam',
                'type' => 'textarea',
                'rows' => 4,
            ),
            array(
                'key' => 'field_tangalt_livre_appreciation',
                'label' => 'Appréciation (étoiles 1 à 5)',
                'name' => 'appreciation',
                'type' => 'number',
                'min' => 1,
                'max' => 5,
            ),
            array(
                'key' => 'field_tangalt_livre_appreciation_mot',
                'label' => 'Mot d\'appréciation',
                'name' => 'appreciation_mot',
                'type' => 'text',
                'placeholder' => 'ex: Essentiel, Recommandé...',
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'post_template',
                    'operator' => '==',
                    'value' => 'single-livre.php',
                ),
            ),
        ),
    ) );

    // 8. Groupe : tangalt_evenement
    acf_add_local_field_group( array(
        'key' => 'group_tangalt_evenement',
        'title' => 'Tangalt — Détails de l\'Événement',
        'fields' => array(
            array(
                'key' => 'field_tangalt_ev_type',
                'label' => 'Type d\'événement',
                'name' => 'ev_type',
                'type' => 'select',
                'choices' => array(
                    'colloque' => 'Colloque',
                    'concert' => 'Concert',
                    'salon' => 'Salon',
                    'festival' => 'Festival',
                    'commemoration' => 'Commémoration',
                    'appel' => 'Appel à contributions',
                ),
            ),
            array(
                'key' => 'field_tangalt_ev_date_debut',
                'label' => 'Date de début',
                'name' => 'ev_date_debut',
                'type' => 'date_picker',
                'display_format' => 'd/m/Y',
                'return_format' => 'd/m/Y',
            ),
            array(
                'key' => 'field_tangalt_ev_date_fin',
                'label' => 'Date de fin (optionnelle)',
                'name' => 'ev_date_fin',
                'type' => 'date_picker',
                'display_format' => 'd/m/Y',
                'return_format' => 'd/m/Y',
            ),
            array(
                'key' => 'field_tangalt_ev_lieu',
                'label' => 'Lieu de l\'événement',
                'name' => 'ev_lieu',
                'type' => 'text',
                'placeholder' => 'ex: Centre culturel de Béjaïa',
            ),
            array(
                'key' => 'field_tangalt_ev_ville',
                'label' => 'Ville',
                'name' => 'ev_ville',
                'type' => 'text',
            ),
            array(
                'key' => 'field_tangalt_ev_pays',
                'label' => 'Pays',
                'name' => 'ev_pays',
                'type' => 'text',
            ),
            array(
                'key' => 'field_tangalt_ev_gratuit',
                'label' => 'Événement gratuit',
                'name' => 'ev_gratuit',
                'type' => 'true_false',
                'ui' => 1,
            ),
            array(
                'key' => 'field_tangalt_ev_billetterie',
                'label' => 'Lien billetterie / information',
                'name' => 'ev_billetterie',
                'type' => 'url',
            ),
            array(
                'key' => 'field_tangalt_ev_tangalt',
                'label' => 'Tangalt présent / partenaire',
                'name' => 'ev_tangalt',
                'type' => 'true_false',
                'ui' => 1,
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'post_type',
                    'operator' => '==',
                    'value' => 'evenement',
                ),
            ),
        ),
    ) );

    // 9. Groupe : tangalt_user
    acf_add_local_field_group( array(
        'key' => 'group_tangalt_user',
        'title' => 'Tangalt — Profil de la plume',
        'fields' => array(
            array(
                'key' => 'field_tangalt_user_role',
                'label' => 'Rôle / Titre',
                'name' => 'author_role',
                'type' => 'text',
                'placeholder' => 'ex: Poète · Taqbaylit · Montréal',
            ),
            array(
                'key' => 'field_tangalt_user_variante',
                'label' => 'Variante Tamazight principale',
                'name' => 'author_variante',
                'type' => 'select',
                'choices' => array(
                    'taqbaylit' => 'Taqbaylit',
                    'tachelhit' => 'Tachelhit',
                    'tarifit' => 'Tarifit',
                    'tamahaq' => 'Tamahaq',
                    'autre' => 'Autre',
                ),
            ),
            array(
                'key' => 'field_tangalt_user_pays',
                'label' => 'Pays / Ville d\'attache',
                'name' => 'author_pays',
                'type' => 'text',
            ),
            array(
                'key' => 'field_tangalt_user_photo',
                'label' => 'Photo de profil personnalisée',
                'name' => 'author_photo',
                'type' => 'image',
                'return_format' => 'array',
            ),
            array(
                'key' => 'field_tangalt_user_icon_forme',
                'label' => 'Forme de l\'icône géométrique d\'auteur',
                'name' => 'author_icon_forme',
                'type' => 'select',
                'choices' => array(
                    'cercle' => 'Cercle',
                    'carre' => 'Carré',
                    'losange' => 'Losange',
                    'triangle' => 'Triangle',
                    'hexagone' => 'Hexagone',
                    'etoile' => 'Étoile',
                ),
                'default_value' => 'cercle',
            ),
            array(
                'key' => 'field_tangalt_user_icon_color',
                'label' => 'Couleur de l\'icône d\'auteur',
                'name' => 'author_icon_color',
                'type' => 'color_picker',
                'default_value' => '#C8A052',
            ),
            array(
                'key' => 'field_tangalt_user_bio_long',
                'label' => 'Biographie longue',
                'name' => 'author_bio_long',
                'type' => 'wysiwyg',
            ),
            array(
                'key' => 'field_tangalt_user_pdf_bio',
                'label' => 'Fiche biographique PDF',
                'name' => 'author_pdf_bio',
                'type' => 'file',
                'return_format' => 'array',
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'user_form',
                    'operator' => '==',
                    'value' => 'all',
                ),
            ),
        ),
    ) );

    // 10. Groupe : tangalt_page_numero
    acf_add_local_field_group( array(
        'key' => 'group_tangalt_page_numero',
        'title' => 'Tangalt — Détails Numéro Hebdomadaire',
        'fields' => array(
            array(
                'key' => 'field_tangalt_mot_edito',
                'label' => 'Mot de la rédaction (Éditorial)',
                'name' => 'mot_editorial',
                'type' => 'textarea',
                'instructions' => 'Éditorial succinct présentant ce numéro.',
                'rows' => 3,
            ),
            array(
                'key' => 'field_tangalt_numero_val',
                'label' => 'Numéro (#)',
                'name' => 'numero_label',
                'type' => 'text',
                'placeholder' => 'ex: 142',
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'page_template',
                    'operator' => '==',
                    'value' => 'page-numero.php',
                ),
            ),
        ),
    ) );
}


/**
 * ── SHORTCODE [LIVRE] POUR INSERTION DANS LE TEXTE ──
 * Permet d'insérer un livre visual avec image, titre, auteur cliquable.
 * Syntaxe : [livre img="url_image" titre="Le Parfum" auteur="Patrick Süskind" lien="http://..."]
 */
function tangalt_livre_inline_shortcode($atts) {
    $a = shortcode_atts(array(
        'num'    => '',   // Numéro du livre dans les onglets ACF (1, 2, 3)
        'img'    => '',
        'titre'  => '',
        'auteur' => '',
        'lien'   => '#',
        'float'  => 'right'
    ), $atts);

    // --- MAGIE DYNAMIQUE : On puise d'abord dans le Répéteur Natif, puis fallback ACF ---
    if (!empty($a['num'])) {
        $num_req = intval($a['num']);
        $data_found = false;

        // 1. TENTATIVE RÉPÉTEUR NATIF
        $native_list = get_post_meta(get_the_ID(), '_tangalt_repeater_livres', true);
        if ( !empty($native_list) && is_array($native_list) ) {
            $target_index = $num_req - 1; // Le shortcode utilise 1 pour le premier élément (index 0)
            if ( isset($native_list[$target_index]) ) {
                $livre_data = $native_list[$target_index];
                
                $a['titre'] = $livre_data['titre'];
                
                // Collecter métadonnées
                $meta_arr = array();
                if(!empty($livre_data['editeur'])) $meta_arr[] = $livre_data['editeur'];
                if(!empty($livre_data['annee'])) $meta_arr[] = $livre_data['annee'];
                $a['meta_text'] = implode(', ', $meta_arr);
                if(!empty($livre_data['pages'])) $a['meta_text'] .= '<br>' . $livre_data['pages'] . ' p.';
                
                // Image du livre
                if(!empty($livre_data['img_id'])) {
                    $a['img'] = wp_get_attachment_image_url($livre_data['img_id'], 'medium');
                }
                $data_found = true;
            }
        }

        // 2. FALLBACK HISTORIQUE ACF (Si aucune donnée dans le répéteur natif)
        if (!$data_found) {
            $suffix = ($a['num'] == '1') ? '' : '_' . $a['num'];
            $acf_titre = get_field('oeuvre_titre' . $suffix);
            if ($acf_titre) {
                $a['titre'] = $acf_titre;
                $acf_editeur = get_field('oeuvre_editeur' . $suffix);
                $acf_annee = get_field('oeuvre_annee' . $suffix);
                $acf_pages = get_field('oeuvre_pages' . $suffix);
                $acf_cover = get_field('oeuvre_couverture' . $suffix);

                $meta_items = array();
                if($acf_editeur) $meta_items[] = $acf_editeur;
                if($acf_annee) $meta_items[] = $acf_annee;
                $a['meta_text'] = implode(', ', $meta_items);
                if($acf_pages) $a['meta_text'] .= '<br>' . $acf_pages . ' p.';

                if (!empty($acf_cover) && is_array($acf_cover)) {
                    $a['img'] = $acf_cover['url'];
                }
            }
        }
        
        // Récupérer l'auteur commun depuis ACF général
        $acf_auteur = get_field('oeuvre_auteur'); 
        if (!empty($acf_auteur)) {
            $a['auteur'] = $acf_auteur;
        }
    }
    // Fallback au cas où rien ne soit trouvé
    if (empty($a['titre'])) $a['titre'] = 'Titre';
    // ------------------------------------------------------------------------------------------------
    
    $is_left = ($a['float'] == 'left');
    $float_style = $is_left ? 'margin: 0 1.5rem 1.2rem 0; float:left;' : 'margin: 0 0 1.2rem 1.5rem; float:right;';
    
    // Détermination dynamique de la bordure selon la position
    $border_side = $is_left ? 'border-right' : 'border-left';
    $padding_side = $is_left ? 'padding-right' : 'padding-left';
    $design_style = $border_side . ': 3px solid var(--flame); ' . $padding_side . ': 0.7rem;';
    
    ob_start();
    ?>
    <div class="inline-livre-block" style="width:135px; <?php echo $float_style; ?> <?php echo $design_style; ?> box-sizing:border-box; line-height:0;">
        <a href="<?php echo esc_url($a['lien']); ?>" style="text-decoration:none; display:block; padding:0; margin:0; line-height:0;">
            <?php if(!empty($a['img'])) : ?>
                <img src="<?php echo esc_url($a['img']); ?>" alt="<?php echo esc_attr($a['titre']); ?>" style="width:100%; height:auto; display:block; margin:0; padding:0; box-shadow:0 2px 6px rgba(0,0,0,0.2);">
            <?php endif; ?>
            <div style="padding:0.3rem 0 0; line-height:1.1;">
                <h5 style="font-family:'EB Garamond', serif; font-size:0.95rem; font-weight:600; color:var(--ink); margin:0; line-height:1.1;"><?php echo esc_html($a['titre']); ?></h5>
                <?php if(!empty($a['auteur'])) : ?>
                    <p style="font-family:'Fira Sans', sans-serif; font-size:0.7rem; color:var(--ink-dim); margin:0 0 0.1rem 0; line-height:1.2;"><?php echo esc_html($a['auteur']); ?></p>
                <?php endif; ?>
                <?php if(!empty($a['meta_text'])) : ?>
                    <p style="font-family:'Fira Sans', sans-serif; font-size:0.55rem; color:var(--ink-faint); margin:0; line-height:1.3;"><?php echo $a['meta_text']; ?></p>
                <?php endif; ?>
            </div>
        </a>
    </div>
    <style>
    @media(max-width: 500px) {
        .inline-livre-block { float: none !important; margin: 1.5rem auto !important; width: 140px !important; text-align: center; }
    }
    </style>
    <?php
    return trim(ob_get_clean());
}
add_shortcode('livre', 'tangalt_livre_inline_shortcode');

/**
 * ── FALLBACK SHORTCODE EXERGUE ──
 * Conservé pour la rétrocompatibilité avec les anciens articles.
 */
function tangalt_legacy_exergue_shortcode($atts, $content = null) {
    $a = shortcode_atts(array('position' => 'droite'), $atts);
    $pos = in_array($a['position'], array('gauche', 'droite', 'centre')) ? $a['position'] : 'droite';
    return '<aside class="exergue ' . esc_attr($pos) . '">' . do_shortcode($content) . '</aside>';
}
add_shortcode('exergue', 'tangalt_legacy_exergue_shortcode');

add_action( 'acf/init', 'tangalt_register_acf_fields' );

/**
 * ── MODULE D'ADMINISTRATION PERSONNALISÉE TANGALT ──
 * Personnalise l'écran de connexion, nettoie/réorganise la barre d'administration,
 * colore les listes d'articles, intègre des widgets et renomme les messages système.
 * No emoji.
 */
require_once get_template_directory() . '/admin/tangalt-admin.php';

/**
 * ── PERSONNALISATION DES TEXTES DE BAS DE PAGE DE L'ADMIN (Section 6) ──
 * Remplace les mentions WordPress par les informations dynamiques de Tangalt.
 * No emoji.
 */
add_filter('admin_footer_text', fn() => 'Tangalt — Revue de littérature amazighe');
add_filter('update_footer', fn() => 'Vol. ' . tangalt_get_volume() . ' / N° ' . tangalt_get_numero(), 11);

/**
 * ── MARQUE FINALE D'ARTICLE (◆) ──
 * Ajoute un losange orange à la fin du dernier paragraphe de chaque article.
 */
function tangalt_add_final_mark($content) {
    if (is_singular('post')) {
        // Retrieve global author initials
        $author_id = get_post_field('post_author', get_the_ID());
        $author_name = get_the_author_meta('display_name', $author_id);
        
        $name_parts = explode(' ', trim($author_name));
        $initials = '';
        foreach ($name_parts as $part) {
            if (!empty($part)) {
                $initials .= mb_strtoupper(mb_substr($part, 0, 1)) . '. ';
            }
        }
        $initials = trim($initials);
        
        $initials_html = '<span class="art-fin-initials" style="font-family:\'EB Garamond\',serif; font-size:1.1rem; font-weight:normal; font-style:normal; color:var(--flame); letter-spacing:0.05em; margin-left:0.5em; margin-right:0.2em;">' . esc_html($initials) . '</span>';
        $mark = $initials_html . '<span class="art-fin-losange" aria-hidden="true"></span>';
        
        // Remplace la dernière balise </p> par le losange suivi de </p>
        $content = preg_replace('/<\/p>\s*$/', $mark . '</p>', $content);
        // Si pas de balises p, l'ajoute simplement à la fin
        if (strpos($content, '<span class="art-fin-losange"') === false) {
            $content .= ' ' . $mark;
        }
    }
    return $content;
}
add_filter('the_content', 'tangalt_add_final_mark', 500);

/**
 * ── TYPOGRAPHIE FRANÇAISE AUTOMATIQUE ──
 * Ajoute automatiquement des espaces insécables avant ! ? : ; » et après «
 * ainsi qu'entre les chiffres et leurs unités, ou comme séparateur de milliers.
 */
function tangalt_french_typography($content) {
    if (empty($content)) return $content;

    // Découper le contenu pour ignorer l'intérieur des balises HTML
    $chunks = preg_split('/(<[^>]*>)/', $content, -1, PREG_SPLIT_DELIM_CAPTURE);
    $nbsp = '&nbsp;';
    $thin_nbsp = '&#8239;';

    foreach ($chunks as &$chunk) {
        // Ignorer les balises HTML
        if (empty($chunk) || $chunk[0] === '<') {
            continue;
        }

        // 1. Convertir les guillemets anglais/droits doubles en guillemets français
        $chunk = preg_replace('/"([^"]+)"/u', '«' . $thin_nbsp . '$1' . $thin_nbsp . '»', $chunk);
        $chunk = preg_replace('/(?:“|&#8220;)(.*?)(?:”|&#8221;)/u', '«' . $thin_nbsp . '$1' . $thin_nbsp . '»', $chunk);
        
        // Convertir les guillemets simples (utilisés comme citations) sans casser les apostrophes (l'arbre)
        $chunk = preg_replace('/(?<=\s|^|[\(\[-])\'(.*?)\'(?=\s|$|[\)\].,?!:;])/u', '«' . $thin_nbsp . '$1' . $thin_nbsp . '»', $chunk);
        $chunk = preg_replace('/(?:‘|&#8216;)(.*?)(?:’|&#8217;)/u', '«' . $thin_nbsp . '$1' . $thin_nbsp . '»', $chunk);

        // 2. Nettoyer et forcer l'espace fine insécable (&#8239;) à l'intérieur des guillemets français déjà existants
        $chunk = preg_replace('/(?:«|&laquo;)(?:\s|&nbsp;|&#160;|&#8239;)*/u', '«' . $thin_nbsp, $chunk);
        $chunk = preg_replace('/(?:\s|&nbsp;|&#160;|&#8239;)*(?:»|&raquo;)/u', $thin_nbsp . '»', $chunk);

        // 3. Ponctuation double (avant : ; ? !) avec espace insécable standard
        $chunk = preg_replace('/(?:&nbsp;|\s)+([:;?!])/u', $nbsp . '$1', $chunk);
        
        // 4. Séparateur de milliers (ex: 1 500)
        $chunk = preg_replace('/(?<=\d)(?:&nbsp;|\s)+(?=\d{3}(?!\d))/u', $nbsp, $chunk);
        
        // 5. Nombres suivis d'unités (ex: 10 km, 3 %)
        $chunk = preg_replace('/(\d)(?:&nbsp;|\s)+(%|€|\$|£|km|kg|m|cm|mm|g|mg|l|ml|h|min|s)(?!\w)/iu', '$1' . $nbsp . '$2', $chunk);
        
        // 6. Tirets cadratins (incises)
        // Convertit --, les tirets demi-cadratins (&#8211;) ou cadratins (&#8212;, —) générés par WP
        // et ajoute une espace insécable avant et après.
        $chunk = preg_replace('/(?:\s|&nbsp;)*(?:--|&#8211;|&#8212;|—)(?:\s|&nbsp;)*/u', $nbsp . '—' . $nbsp, $chunk);
    }

    return implode('', $chunks);
}
// Prio 12: s'exécute après wpautop, wptexturize et do_shortcode pour ne pas perturber les attributs.
add_filter('the_content', 'tangalt_french_typography', 12);

/**
 * ── FILIGRANE AUTOMATIQUE À CHAQUE UPLOAD ──
 * Superpose le logo Tangalt discret en bas à droite de chaque image.
 */
add_filter('wp_handle_upload', function($upload) {
    if (!isset($upload['type']) || !str_starts_with($upload['type'], 'image/')) {
        return $upload;
    }
    tangalt_appliquer_filigrane($upload['file']);
    return $upload;
});

function tangalt_appliquer_filigrane($chemin_image) {
    // Chemin du logo filigrane
    $chemin_logo = get_template_directory() . '/assets/images/logo-filigrane.png';
    if (!file_exists($chemin_logo) || !file_exists($chemin_image)) return;

    // Détecter le type d'image
    $info = getimagesize($chemin_image);
    if (!$info) return;
    $mime = $info['mime'];

    // Charger l'image source selon son type
    $image = match($mime) {
        'image/jpeg' => imagecreatefromjpeg($chemin_image),
        'image/png'  => imagecreatefrompng($chemin_image),
        'image/webp' => imagecreatefromwebp($chemin_image),
        default      => null,
    };
    if (!$image) return;

    // Conserver l'original sous nom-original_raw.ext
    $extension  = pathinfo($chemin_image, PATHINFO_EXTENSION);
    $sans_ext   = pathinfo($chemin_image, PATHINFO_DIRNAME) . '/' . pathinfo($chemin_image, PATHINFO_FILENAME);
    $original   = $sans_ext . '_raw.' . $extension;
    copy($chemin_image, $original);

    // Dimensions de l'image principale
    $larg_image  = imagesx($image);
    $haut_image  = imagesy($image);

    // Charger le logo PNG transparent
    $logo = imagecreatefrompng($chemin_logo);
    $larg_logo_orig = imagesx($logo);
    $haut_logo_orig = imagesy($logo);

    // Réduire le logo si l'image est petite (max 25% de la largeur)
    $larg_logo_cible = min($larg_logo_orig, intval($larg_image * 0.25));
    $haut_logo_cible = intval($haut_logo_orig * ($larg_logo_cible / $larg_logo_orig));

    // Redimensionner le logo
    $logo_redim = imagecreatetruecolor($larg_logo_cible, $haut_logo_cible);
    imagealphablending($logo_redim, false);
    imagesavealpha($logo_redim, true);
    imagecopyresampled($logo_redim, $logo, 0, 0, 0, 0,
        $larg_logo_cible, $haut_logo_cible,
        $larg_logo_orig, $haut_logo_orig);

    // Position : bas à droite, marge 20px
    $pos_x = $larg_image - $larg_logo_cible - 20;
    $pos_y = $haut_image - $haut_logo_cible - 20;

    // Superposer le logo avec transparence
    imagealphablending($image, true);
    imagecopy($image, $logo_redim, $pos_x, $pos_y, 0, 0,
        $larg_logo_cible, $haut_logo_cible);

    // Sauvegarder en remplaçant le fichier uploadé
    match($mime) {
        'image/jpeg' => imagejpeg($image, $chemin_image, 88),
        'image/png'  => imagepng($image, $chemin_image, 7),
        'image/webp' => imagewebp($image, $chemin_image, 88),
        default      => null,
    };

    // Libérer la mémoire
    imagedestroy($image);
    imagedestroy($logo);
    imagedestroy($logo_redim);
}

/**
 * Routage des modèles single-* selon la taxonomie genre.
 */
add_filter('single_template', 'tangalt_genre_single_template');
function tangalt_genre_single_template($single_template) {
    global $post;
    if ($post->post_type === 'post') {
        $genres = get_the_terms($post->ID, 'genre');
        if ($genres && !is_wp_error($genres)) {
            $genre_slug = $genres[0]->slug;
            
            // 1. Essayer le nom de fichier exact
            $genre_template = locate_template("single-{$genre_slug}.php");
            
            // 2. Si non trouvé, faire un mapping souple (ex: critique-etude -> single-critique.php)
            if (!$genre_template) {
                if (strpos($genre_slug, 'critique') !== false) { $genre_template = locate_template("single-critique.php"); }
                elseif (strpos($genre_slug, 'chronique') !== false) { $genre_template = locate_template("single-chronique.php"); }
                elseif (strpos($genre_slug, 'dossier') !== false) { $genre_template = locate_template("single-dossier.php"); }
                elseif (strpos($genre_slug, 'billet') !== false) { $genre_template = locate_template("single-billet.php"); }
                elseif (strpos($genre_slug, 'breve') !== false) { $genre_template = locate_template("single-breves.php"); }
                elseif (strpos($genre_slug, 'livre') !== false || strpos($genre_slug, 'bibliotheque') !== false) { $genre_template = locate_template("single-livre.php"); }
                elseif (strpos($genre_slug, 'poesi') !== false) { $genre_template = locate_template("single-poesie.php"); }
                elseif (strpos($genre_slug, 'rencontre') !== false) { $genre_template = locate_template("single-rencontre.php"); }
                elseif (strpos($genre_slug, 'reportage') !== false) { $genre_template = locate_template("single-reportage.php"); }
                elseif (strpos($genre_slug, 'grand-entretien') !== false) { $genre_template = locate_template("single-grand-entretien.php"); }
            }
            
            if ($genre_template) {
                return $genre_template;
            }
        }
    }
    return $single_template;
}

/**
 * =========================================================================
 * AMÉLIORATION UX ADMIN : SÉPARATION DES GENRES DANS LE MENU
 * =========================================================================
 */

// Les sous-menus redondants ont été supprimés. Le code commence avec la modification du lien "Ajouter".

// 2. Modifier le lien "Ajouter" pour inclure le genre en cours de filtrage
add_action('admin_head-edit.php', 'tangalt_modify_add_new_link');
function tangalt_modify_add_new_link() {
    global $current_screen;
    if ($current_screen->id === 'edit-post' && isset($_GET['genre'])) {
        $genre = sanitize_text_field($_GET['genre']);
        ?>
        <script type="text/javascript">
            jQuery(document).ready(function($) {
                var addNewBtn = $('.page-title-action');
                if (addNewBtn.length) {
                    var href = addNewBtn.attr('href');
                    addNewBtn.attr('href', href + (href.indexOf('?') !== -1 ? '&' : '?') + 'genre_prefill=' + '<?php echo esc_js($genre); ?>');
                }
            });
        </script>
        <?php
    }
}

// 3. Pré-cocher la case du genre dans Gutenberg lors de l'ajout
add_action('admin_enqueue_scripts', 'tangalt_gutenberg_prefill_genre');
function tangalt_gutenberg_prefill_genre($hook) {
    if ($hook === 'post-new.php' && isset($_GET['genre_prefill'])) {
        $genre_slug = sanitize_text_field($_GET['genre_prefill']);
        $term = get_term_by('slug', $genre_slug, 'genre');
        if ($term) {
            $term_id = $term->term_id;
            wp_add_inline_script('wp-blocks', "
                window.onload = function() {
                    setTimeout(function() {
                        if (wp && wp.data && wp.data.dispatch) {
                            var taxonomy = 'genre'; // Si l'API REST utilise 'genre'
                            var currentTerms = wp.data.select('core/editor').getEditedPostAttribute(taxonomy);
                            if (typeof currentTerms === 'undefined' || currentTerms.length === 0) {
                                var payload = {};
                                payload[taxonomy] = [" . intval($term_id) . "];
                                wp.data.dispatch('core/editor').editPost(payload);
                            }
                        }
                    }, 1000); // Délai pour s'assurer que l'éditeur est chargé
                };
            ");
        }
    }
}

// 4. Fallback backend au moment de la sauvegarde (si l'éditeur classique est utilisé)
add_action('save_post', 'tangalt_set_default_genre_on_save', 10, 3);
function tangalt_set_default_genre_on_save($post_id, $post, $update) {
    if ($update || $post->post_type !== 'post') {
        return;
    }
    if (isset($_REQUEST['genre_prefill'])) {
        $genre_slug = sanitize_text_field($_REQUEST['genre_prefill']);
        wp_set_object_terms($post_id, $genre_slug, 'genre', false);
    }
}

    // 10. Groupe : Auteur Invité (Taxonomy)
    acf_add_local_field_group( array(
        'key' => 'group_tangalt_auteur_invite',
        'title' => 'Détails de l\'auteur invité',
        'fields' => array(
            array(
                'key' => 'field_tangalt_auteur_image',
                'label' => 'Photo de l\'auteur',
                'name' => 'auteur_image',
                'type' => 'image',
                'return_format' => 'array',
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'taxonomy',
                    'operator' => '==',
                    'value' => 'auteur_invite',
                ),
            ),
        ),
    ) );

/**
 * Masquer les Catégories natives WordPress
 * Puisque nous utilisons "Genres éditoriaux" (taxonomie 'genre')
 */
function tangalt_remove_default_category() {
    remove_meta_box('categorydiv', 'post', 'side');
}
add_action('admin_menu', 'tangalt_remove_default_category');

/**
 * CRÉATION AUTOMATIQUE DE COMPTE UTILISATEUR (Magie demandée par le client)
 * Lorsque l'utilisateur saisit un nom dans le champ ACF "guest_author", 
 * le système crée automatiquement le profil WordPress (si inexistant) 
 * et réattribue instantanément la paternité de l'article à ce nouveau profil.
 */
function tangalt_auto_create_wp_author($post_id) {
    // Empêcher les boucles infinies et révisions
    if (wp_is_post_revision($post_id)) return;
    if (!function_exists('get_field')) return;
    
    $guest_name = trim(get_field('guest_author', $post_id));
    if (empty($guest_name)) return;

    // Nettoyer le nom pour créer un identifiant système (username)
    $clean_slug = sanitize_title($guest_name);
    if (empty($clean_slug)) return;

    // Vérifier si cet utilisateur existe déjà
    $existing_user = get_user_by('login', $clean_slug);
    
    if (!$existing_user) {
        // Tenter par le nom affiché public au cas où
        $user_query = new WP_User_Query(array(
            'search'         => $guest_name,
            'search_columns' => array('display_name', 'nicename'),
        ));
        $results = $user_query->get_results();
        
        if (!empty($results)) {
            $target_user_id = $results[0]->ID;
        } else {
            // Création magique du vrai profil WordPress !
            $random_pass = wp_generate_password(12, false);
            $email_fictif = $clean_slug . '@tangalt.local'; // Nécessaire pour WP
            
            $target_user_id = wp_insert_user(array(
                'user_login'   => $clean_slug,
                'user_pass'    => $random_pass,
                'display_name' => $guest_name,
                'role'         => 'author',
                'nickname'     => $guest_name,
                'user_email'   => $email_fictif,
            ));
        }
    } else {
        $target_user_id = $existing_user->ID;
    }

    // Si on a bien un ID valide (existant ou créé)
    if ($target_user_id && !is_wp_error($target_user_id)) {
        // Récupérer le post actuel pour comparer les auteurs
        $post = get_post($post_id);
        if ($post->post_author != $target_user_id) {
            // On désactive cette fonction temporairement pour ne pas déclencher de boucle infinie
            remove_action('acf/save_post', 'tangalt_auto_create_wp_author', 20);
            
            // Mise à jour de l'auteur natif WordPress
            wp_update_post(array(
                'ID'          => $post_id,
                'post_author' => $target_user_id
            ));
            
            // Optionnel : on réenregistre pour la prochaine fois
            add_action('acf/save_post', 'tangalt_auto_create_wp_author', 20);
        }
    }
}
add_action('acf/save_post', 'tangalt_auto_create_wp_author', 20);

/**
 * ── CRÉATION DES TERMES DE TAXONOMIE MANQUANTS ──
 * Crée les termes de base pour éviter les 404 sur les URLs de taxonomie
 */
function tangalt_create_taxonomy_terms() {
    // Vérifier si les termes ont déjà été créés
    if (get_option('tangalt_taxonomy_terms_created') === 'yes') {
        return;
    }
    
    // Création des termes pour la taxonomie auteur_invite
    $auteurs = array(
        'Auteur Invité',
        'Contributeur',
        'Rédacteur',
    );
    
    foreach ($auteurs as $auteur) {
        if (!term_exists($auteur, 'auteur_invite')) {
            wp_insert_term($auteur, 'auteur_invite');
        }
    }
    
    // Création des termes pour la taxonomie variante
    $variantes = array(
        'Tifinagh',
        'Latin',
        'Arabe',
        'Kabyle',
        'Chaoui',
        'Mozabite',
    );
    
    foreach ($variantes as $variante) {
        if (!term_exists($variante, 'variante')) {
            wp_insert_term($variante, 'variante');
        }
    }
    
    // Création des termes pour la taxonomie pays
    $pays = array(
        'Algérie',
        'Maroc',
        'Tunisie',
        'Libye',
        'Mali',
        'Niger',
        'France',
        'Canada',
        'Québec',
        'Belgique',
        'Suisse',
    );
    
    foreach ($pays as $pay) {
        if (!term_exists($pay, 'pays')) {
            wp_insert_term($pay, 'pays');
        }
    }
    
    // Marquer que les termes ont été créés
    update_option('tangalt_taxonomy_terms_created', 'yes');
}
add_action('init', 'tangalt_create_taxonomy_terms');

    // 11. Groupe : Photo de Profil Utilisateur (WordPress Natif)
    acf_add_local_field_group( array(
        'key' => 'group_tangalt_user_photo',
        'title' => 'Photo de l\'auteur (Profil)',
        'fields' => array(
            array(
                'key' => 'field_tangalt_user_avatar',
                'label' => 'Photo personnalisée',
                'name' => 'custom_avatar',
                'type' => 'image',
                'return_format' => 'array',
                'instructions' => 'Remplacera l\'avatar par défaut ou le géométrique.',
            ),
            array(
                'key' => 'field_tangalt_user_role',
                'label' => 'Profession / Statut',
                'name' => 'author_role',
                'type' => 'text',
                'instructions' => 'Exemple: Critique littéraire, Écrivain, Universitaire...',
                'placeholder' => 'ex: Critique littéraire',
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'user_form',
                    'operator' => '==',
                    'value' => 'all',
                ),
            ),
        ),
    ) );

    // 12. Groupe : Métadonnées Médias (Crédit Photo)
    acf_add_local_field_group( array(
        'key' => 'group_tangalt_attachment_meta',
        'title' => 'Informations additionnelles de l\'image',
        'fields' => array(
            array(
                'key' => 'field_tangalt_attachment_credit',
                'label' => 'Crédit Photo',
                'name' => 'credit_photo',
                'type' => 'text',
                'placeholder' => 'ex: © John Doe / Magnum Photos',
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'attachment',
                    'operator' => '==',
                    'value' => 'all',
                ),
            ),
        ),
    ) );

/**
 * Routage et redirections canoniques des archives de genres & collections.
 * Intercepte les slugs de pages et les redirige vers les destinations natives premium (301).
 */
function tangalt_canonical_slug_router() {
    // 1. Redirection des pages vers les termes de la taxonomie 'genre'
    $genre_slugs = array('critique-etude', 'poesie');
    
    foreach ($genre_slugs as $slug) {
        if (is_page($slug)) {
            $term = get_term_by('slug', $slug, 'genre');
            if ($term && !is_wp_error($term)) {
                wp_redirect(get_term_link($term), 301);
                exit;
            }
        }
    }
}
add_action('template_redirect', 'tangalt_canonical_slug_router');


