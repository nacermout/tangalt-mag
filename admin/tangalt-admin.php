<?php
/**
 * Tangalt — Administration Customization Module
 * ----------------------------------------------------
 * Custom login screen, clean sidebar, custom menu ordering with icons,
 * post-list genre-colored badges, custom dashboard widgets, and custom text.
 * No plugins. Native WordPress code only. No emoji.
 */

if (!defined('ABSPATH')) {
    exit;
}

/* ==========================================================================
   1. ÉCRAN DE CONNEXION PERSONNALISÉ
   ========================================================================== */
add_action('login_enqueue_scripts', 'tangalt_custom_login');
function tangalt_custom_login() {
    ?>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=EB+Garamond:ital,wght@0,400..800;1,400..800&family=Fira+Sans:ital,wght@0,100..900;1,100..900&display=swap">
    <style type="text/css">
        body.login {
            background-color: #F7F3EF !important;
            color: #1A1410 !important;
        }
        #login h1 a, .login h1 a {
            background-image: none !important;
            text-indent: 0 !important;
            width: auto !important;
            height: auto !important;
            font-family: 'EB Garamond', serif !important;
            font-size: 3rem !important;
            font-weight: 800 !important;
            letter-spacing: 0.1em !important;
            color: #1A1410 !important;
            text-align: center !important;
            display: block !important;
            margin-bottom: 0.5rem !important;
            text-transform: uppercase !important;
            line-height: 1 !important;
        }
        #login h1::after {
            content: 'REVUE DE LITTÉRATURE AMAZIGHE';
            display: block;
            text-align: center;
            font-family: 'Fira Sans', sans-serif !important;
            font-size: 0.75rem !important;
            color: #A8917E !important;
            letter-spacing: 0.15em !important;
            font-weight: 600 !important;
            margin-bottom: 2rem !important;
            margin-top: 0.5rem !important;
        }
        .login form {
            background-color: #ffffff !important;
            border: 1px solid #D5C9BC !important;
            border-radius: 0 !important;
            box-shadow: none !important;
            padding: 2rem !important;
        }
        .login label {
            color: #1A1410 !important;
            font-family: 'Fira Sans', sans-serif !important;
            font-size: 0.75rem !important;
            text-transform: uppercase !important;
            letter-spacing: 0.05em !important;
            font-weight: 600 !important;
        }
        .login input[type="text"], .login input[type="password"] {
            background: #F7F3EF !important;
            border: 1px solid #D5C9BC !important;
            border-radius: 0 !important;
            color: #1A1410 !important;
            padding: 0.6rem !important;
            box-shadow: none !important;
        }
        .login input[type="text"]:focus, .login input[type="password"]:focus {
            border-color: #FF7518 !important;
            box-shadow: 0 0 0 1px #FF7518 !important;
        }
        .login .wp-submit input[type="submit"] {
            background-color: #FF7518 !important;
            border-color: #FF7518 !important;
            border-radius: 0 !important;
            font-family: 'Fira Sans', sans-serif !important;
            font-weight: 600 !important;
            text-transform: uppercase !important;
            color: #ffffff !important;
            text-shadow: none !important;
            box-shadow: none !important;
            width: 100% !important;
            float: none !important;
            margin-top: 1rem !important;
            letter-spacing: 0.05em !important;
        }
        .login .wp-submit input[type="submit"]:hover {
            background-color: #BF5700 !important;
            border-color: #BF5700 !important;
        }
        #backtoblog a, #nav a {
            color: #BF5700 !important;
            font-family: 'Fira Sans', sans-serif !important;
            font-size: 0.75rem !important;
            text-transform: uppercase !important;
            font-weight: 600 !important;
            letter-spacing: 0.05em !important;
        }
        #backtoblog a:hover, #nav a:hover {
            color: #FF7518 !important;
        }
    </style>
    <script type="text/javascript">
        document.addEventListener("DOMContentLoaded", function() {
            var loginTitle = document.querySelector('#login h1 a');
            if (loginTitle) {
                loginTitle.innerHTML = 'Tangalt';
            }
        });
    </script>
    <?php
}

add_filter('login_headerurl', 'tangalt_login_url');
function tangalt_login_url() { return home_url(); }

add_filter('login_headertext', 'tangalt_login_title');
function tangalt_login_title() { return 'Revue Tangalt'; }


/* ==========================================================================
   2. NETTOYAGE DE LA BARRE LATÉRALE ADMIN
   ========================================================================== */
add_action('admin_menu', 'tangalt_clean_admin_menu', 999);
function tangalt_clean_admin_menu() {
    remove_menu_page('edit-comments.php'); // Commentaires
    remove_menu_page('jetpack');           // Jetpack
    remove_menu_page('woocommerce');       // WooCommerce
    
    // Retirer les outils pour les éditeurs (conserver pour les admins)
    if (!current_user_can('manage_options')) {
        remove_menu_page('tools.php');
    }
    
    // Retirer Widgets et Personnaliser sous Apparence
    remove_submenu_page('themes.php', 'widgets.php');
    remove_submenu_page('themes.php', 'customize.php?return=' . urlencode(wp_unslash($_SERVER['REQUEST_URI'])));
}


/* ==========================================================================
   3. ORGANISATION DE LA BARRE LATÉRALE PAR SECTIONS TANGALT
   ========================================================================== */
add_action('admin_menu', 'tangalt_custom_sidebar_genres', 999);
function tangalt_custom_sidebar_genres() {
    global $menu;
    
    // Renommer les menus existants
    foreach ($menu as $key => $item) {
        if ($item[2] === 'index.php') {
            $menu[$key][0] = '◆ Tangalt — tableau de bord';
        } elseif ($item[2] === 'edit.php') {
            $menu[$key][0] = '○ Articles — tous les genres';
        } elseif ($item[2] === 'edit.php?post_type=evenement') {
            $menu[$key][0] = '◈ Agenda';
        } elseif ($item[2] === 'users.php') {
            $menu[$key][0] = '✦ Auteurs';
        } elseif ($item[2] === 'upload.php') {
            $menu[$key][0] = '⬟ Médias';
        } elseif ($item[2] === 'options-general.php') {
            $menu[$key][0] = '⚙ Réglages';
        }
    }
    
    // Récupérer les slugs réels depuis la base de données pour éviter les liens morts
    $term_poesie = get_term_by('name', 'Poésie', 'genre');
    $term_chronique = get_term_by('name', 'Chroniques & Billets', 'genre');
    $term_critique = get_term_by('name', 'Critiques & études', 'genre') ?: get_term_by('slug', 'critique-etude', 'genre') ?: get_term_by('slug', 'critique', 'genre');
    $term_dossier = get_term_by('name', 'Dossiers & Reportages', 'genre');
    $term_livre = get_term_by('name', 'Bibliothèque & Livres', 'genre');
    $term_grand = get_term_by('name', 'Grand entretien', 'genre');

    $slug_grand = $term_grand ? $term_grand->slug : 'grand-entretien';
    $slug_poesie = $term_poesie ? $term_poesie->slug : 'poesie';
    $slug_chronique = $term_chronique ? $term_chronique->slug : 'chronique';
    $slug_critique = $term_critique ? $term_critique->slug : 'critique';
    $slug_dossier = $term_dossier ? $term_dossier->slug : 'dossier';
    $slug_livre = $term_livre ? $term_livre->slug : 'livre';

    // Ajouter les genres de la revue comme raccourcis d'administration
    add_menu_page('△ Grand entretien', '△ Grand entretien', 'edit_posts', 'edit.php?genre=' . $slug_grand, '', 'dashicons-excerpt-view', 3);
    add_menu_page('● Poésie', '● Poésie', 'edit_posts', 'edit.php?genre=' . $slug_poesie, '', 'dashicons-editor-paragraph', 4);
    add_menu_page('◻ Chroniques & Billets', '◻ Chroniques & Billets', 'edit_posts', 'edit.php?genre=' . $slug_chronique, '', 'dashicons-editor-quote', 5);
    add_menu_page('◇ Critiques & Études', '◇ Critiques & Études', 'edit_posts', 'edit.php?genre=' . $slug_critique, '', 'dashicons-analytics', 6);
    add_menu_page('▽ Dossiers & Reportages', '▽ Dossiers & Reportages', 'edit_posts', 'edit.php?genre=' . $slug_dossier, '', 'dashicons-portfolio', 7);
    add_menu_page('⬡ Bibliothèque & Livres', '⬡ Bibliothèque & Livres', 'edit_posts', 'edit.php?genre=' . $slug_livre, '', 'dashicons-book-alt', 8);
}

// Filtre d'ordre des menus
add_filter('custom_menu_order', '__return_true');
add_filter('menu_order', 'tangalt_menu_order', 999);
function tangalt_menu_order($menu_ord) {
    if (!$menu_ord) return true;
    
    $term_grand = get_term_by('name', 'Grand entretien', 'genre');
    $term_poesie = get_term_by('name', 'Poésie', 'genre');
    $term_chronique = get_term_by('name', 'Chroniques & Billets', 'genre');
    $term_critique = get_term_by('name', 'Critiques & études', 'genre') ?: get_term_by('slug', 'critique-etude', 'genre') ?: get_term_by('slug', 'critique', 'genre');
    $term_dossier = get_term_by('name', 'Dossiers & Reportages', 'genre');
    $term_livre = get_term_by('name', 'Bibliothèque & Livres', 'genre');

    $slug_grand = $term_grand ? $term_grand->slug : 'grand-entretien';
    $slug_poesie = $term_poesie ? $term_poesie->slug : 'poesie';
    $slug_chronique = $term_chronique ? $term_chronique->slug : 'chronique';
    $slug_critique = $term_critique ? $term_critique->slug : 'critique';
    $slug_dossier = $term_dossier ? $term_dossier->slug : 'dossier';
    $slug_livre = $term_livre ? $term_livre->slug : 'livre';

    return array(
        'index.php',                         // ◆ Tangalt — tableau de bord
        'separator1',                        // Séparateur natif WP
        'edit.php',                          // ○ Articles — tous les genres confondus
        'edit.php?genre=' . $slug_grand,     // △ Grand entretien
        'edit.php?genre=' . $slug_poesie,    // ● Poésie
        'edit.php?genre=' . $slug_chronique, // ◻ Chroniques & Billets
        'edit.php?genre=' . $slug_critique,  // ◇ Critiques & Études
        'edit.php?genre=' . $slug_dossier,   // ▽ Dossiers & Reportages
        'edit.php?genre=' . $slug_livre,     // ⬡ Bibliothèque & Livres
        'edit.php?post_type=evenement',      // ◈ Agenda (CPT evenement)
        'separator2',                        // Séparateur natif WP
        'users.php',                         // ✦ Auteurs
        'upload.php',                        // ⬟ Médias
        'edit.php?post_type=page',           // Pages
        'separator-last',                    // Séparateur avant réglages/système
        'themes.php',                        // Apparence
        'plugins.php',                       // Extensions
        'options-general.php',               // ⚙ Réglages
    );
}

// Mettre en surbrillance (highlight) le bon raccourci de la barre latérale
add_filter('parent_file', 'tangalt_highlight_current_genre_menu');
function tangalt_highlight_current_genre_menu($parent_file) {
    global $current_screen;
    if (isset($current_screen) && $current_screen->id === 'edit-post' && isset($_GET['genre'])) {
        $genre_slug = sanitize_text_field($_GET['genre']);
        return 'edit.php?genre=' . $genre_slug;
    }
    return $parent_file;
}

/* ==========================================================================
   4. COULEURS DISTINCTIVES PAR GENRE DANS LES LISTES D'ARTICLES
   ========================================================================== */
add_filter('manage_post_posts_columns', 'tangalt_add_genre_column');
function tangalt_add_genre_column($columns) {
    $columns['tangalt_genre'] = 'Genre';
    return $columns;
}

add_action('manage_post_posts_custom_column', 'tangalt_fill_genre_column', 10, 2);
function tangalt_fill_genre_column($column, $post_id) {
    if ($column === 'tangalt_genre') {
        $genres = get_the_terms($post_id, 'genre');
        if (!empty($genres) && !is_wp_error($genres)) {
            $genre = $genres[0];
            $slug = $genre->slug;
            $name = $genre->name;
            
            // Couleurs de pastilles selon le genre
            $color = '#A8917E';
            if ($slug === 'poesie') {
                $color = '#C8A052'; // Ocre
            } elseif (in_array($slug, array('grand-entretien', 'chronique', 'dossier'))) {
                $color = '#FF7518'; // Flame / Orange
            } elseif ($slug === 'critique') {
                $color = '#7A50C8'; // Violet
            } elseif ($slug === 'reportage') {
                $color = '#B05A35'; // Terre
            } elseif ($slug === 'livre') {
                $color = '#3A6AB5'; // Bleu
            } elseif ($slug === 'breves') {
                $color = '#BF5700'; // Ember
            }
            
            echo '<span class="tangalt-genre-badge" style="background-color:' . esc_attr($color) . '; color:#fff; padding:0.25rem 0.6rem; font-family:\'Fira Sans\', sans-serif; font-size:0.68rem; font-weight:600; text-transform:uppercase; letter-spacing:0.04em; border-radius:0 !important; display:inline-block; line-height: 1;">' . esc_html($name) . '</span>';
        } else {
            echo '<span style="color:#8A6A4A; font-style:italic; font-family:\'EB Garamond\', serif; font-size:0.95rem;">Aucun genre</span>';
        }
    }
}


/* ==========================================================================
   5. TABLEAU DE BORD PERSONNALISÉ
   ========================================================================== */
add_action('wp_dashboard_setup', 'tangalt_custom_dashboard_widgets');
function tangalt_custom_dashboard_widgets() {
    global $wp_meta_boxes;
    
    // Retirer les widgets WordPress par défaut
    $wp_meta_boxes['dashboard']['normal']['core'] = array();
    $wp_meta_boxes['dashboard']['side']['core'] = array();
    
    // Enregistrer nos 4 widgets Tangalt
    wp_add_dashboard_widget('tangalt_widget_edition', '◆ Tangalt — Édition en cours', 'tangalt_widget_edition_cb');
    wp_add_dashboard_widget('tangalt_widget_derniers', '○ Tangalt — Dernières publications', 'tangalt_widget_derniers_cb');
    wp_add_dashboard_widget('tangalt_widget_stats', '⬡ Tangalt — Statistiques de la revue', 'tangalt_widget_stats_cb');
    wp_add_dashboard_widget('tangalt_widget_rappel', '✦ Tangalt — Rappel Éditorial', 'tangalt_widget_rappel_cb');
}

function tangalt_widget_edition_cb() {
    $next_monday_ts = strtotime('next monday');
    $next_monday = tangalt_get_french_date($next_monday_ts);
    ?>
    <div style="padding: 1.2rem; background-color: #fbf9f6; border-left: 3px solid #FF7518; color: #1A1410; border-radius: 0 !important;">
        <h4 style="margin: 0 0 0.5rem; font-family: 'Fira Sans', sans-serif; font-size: 0.58rem; letter-spacing: 0.18em; text-transform: uppercase; color: #FF7518; font-weight:700; line-height: 1;">Statut de la parution</h4>
        <p style="font-family: 'EB Garamond', serif; font-size: 1.8rem; font-weight: 800; color: #1A1410; margin: 0; line-height: 1.1;">Volume <?php echo esc_html(tangalt_get_volume()); ?> &middot; Numéro <?php echo esc_html(tangalt_get_numero()); ?></p>
        <p style="font-family: 'EB Garamond', serif; font-size: 1.05rem; font-style: italic; color: #6B5744; margin: 0.4rem 0 0;">Prochaine parution programmée le <strong><?php echo esc_html($next_monday); ?></strong>.</p>
    </div>
    <?php
}

/**
 * Traduit une date/timestamp en français de manière robuste (indépendant de la locale WP)
 */
function tangalt_get_french_date($timestamp) {
    $days = array(
        'Monday'    => 'Lundi',
        'Tuesday'   => 'Mardi',
        'Wednesday' => 'Mercredi',
        'Thursday'  => 'Jeudi',
        'Friday'    => 'Vendredi',
        'Saturday'  => 'Samedi',
        'Sunday'    => 'Dimanche'
    );
    $months = array(
        'January'   => 'janvier',
        'February'  => 'février',
        'March'     => 'mars',
        'April'     => 'avril',
        'May'       => 'mai',
        'June'      => 'juin',
        'July'      => 'juillet',
        'August'    => 'août',
        'September' => 'septembre',
        'October'   => 'octobre',
        'November'  => 'novembre',
        'December'  => 'décembre'
    );
    
    $day_en = date('l', $timestamp);
    $month_en = date('F', $timestamp);
    
    $day_fr = isset($days[$day_en]) ? $days[$day_en] : $day_en;
    $month_fr = isset($months[$month_en]) ? $months[$month_en] : $month_en;
    
    return $day_fr . ' ' . date('j', $timestamp) . ' ' . $month_fr . ' ' . date('Y', $timestamp);
}

function tangalt_widget_derniers_cb() {
    $args = array(
        'post_type' => 'post',
        'posts_per_page' => 5,
        'post_status' => 'publish',
    );
    $query = new WP_Query($args);
    if ($query->have_posts()) :
        echo '<ul style="margin:0; padding:0; list-style:none;">';
        while ($query->have_posts()) : $query->the_post();
            $genres = get_the_terms(get_the_ID(), 'genre');
            $genre_name = 'Article';
            $color = '#A8917E';
            if (!empty($genres) && !is_wp_error($genres)) {
                $genre = $genres[0];
                $genre_name = $genre->name;
                $slug = $genre->slug;
                if ($slug === 'poesie') { $color = '#C8A052'; }
                elseif (in_array($slug, array('grand-entretien', 'chronique', 'dossier'))) { $color = '#FF7518'; }
                elseif ($slug === 'critique') { $color = '#7A50C8'; }
                elseif ($slug === 'reportage') { $color = '#B05A35'; }
                elseif ($slug === 'livre') { $color = '#3A6AB5'; }
                elseif ($slug === 'breves') { $color = '#BF5700'; }
            }
            ?>
            <li style="border-bottom: 1px solid #ececec; padding: 0.8rem 0; display: flex; justify-content: space-between; align-items: center; gap: 1rem;">
                <a href="<?php echo esc_url(get_edit_post_link()); ?>" style="font-family: 'EB Garamond', serif; font-size: 1.05rem; font-weight:600; color: #1A1410; text-decoration: none; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; transition: color 0.12s;" onmouseover="this.style.color='#FF7518'" onmouseout="this.style.color='#1A1410'">
                    <?php the_title(); ?>
                </a>
                <span style="background-color:<?php echo esc_attr($color); ?>; color:#fff; font-family:'Fira Sans', sans-serif; font-size:0.6rem; font-weight:600; text-transform:uppercase; padding:0.22rem 0.5rem; letter-spacing:0.04em; flex-shrink:0; line-height: 1; border-radius: 0 !important;"><?php echo esc_html($genre_name); ?></span>
            </li>
            <?php
        endwhile;
        echo '</ul>';
        wp_reset_postdata();
    else:
        echo '<p style="font-style:italic; color:#6B5744; font-family:\'EB Garamond\', serif;">Aucun article publié pour le moment.</p>';
    endif;
}

function tangalt_widget_stats_cb() {
    $count_posts = wp_count_posts('post')->publish;
    $count_users = count_users();
    $total_users = $count_users['total_users'];
    
    $args = array(
        'post_type' => 'post',
        'tax_query' => array(
            array(
                'taxonomy' => 'genre',
                'field' => 'slug',
                'terms' => 'livre',
            ),
        ),
        'fields' => 'ids',
        'posts_per_page' => -1,
    );
    $book_query = new WP_Query($args);
    $count_books = $book_query->found_posts;
    wp_reset_postdata();
    ?>
    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 0.8rem; text-align: center;">
        <div style="background-color: #fbf9f6; border: 1px solid #ccd0d4; padding: 1.2rem 0.5rem; border-radius: 0 !important;">
            <span style="font-family:'Fira Sans', sans-serif; font-size:0.55rem; color:#6B5744; text-transform:uppercase; display:block; margin-bottom:0.3rem; letter-spacing:0.05em; font-weight:600;">Articles</span>
            <strong style="font-family:'EB Garamond', serif; font-size:2.0rem; color:#FF7518; font-weight:800; line-height: 1;"><?php echo intval($count_posts); ?></strong>
        </div>
        <div style="background-color: #fbf9f6; border: 1px solid #ccd0d4; padding: 1.2rem 0.5rem; border-radius: 0 !important;">
            <span style="font-family:'Fira Sans', sans-serif; font-size:0.55rem; color:#6B5744; text-transform:uppercase; display:block; margin-bottom:0.3rem; letter-spacing:0.05em; font-weight:600;">Plumes</span>
            <strong style="font-family:'EB Garamond', serif; font-size:2.0rem; color:#C8A052; font-weight:800; line-height: 1;"><?php echo intval($total_users); ?></strong>
        </div>
        <div style="background-color: #fbf9f6; border: 1px solid #ccd0d4; padding: 1.2rem 0.5rem; border-radius: 0 !important;">
            <span style="font-family:'Fira Sans', sans-serif; font-size:0.55rem; color:#6B5744; text-transform:uppercase; display:block; margin-bottom:0.3rem; letter-spacing:0.05em; font-weight:600;">Livres</span>
            <strong style="font-family:'EB Garamond', serif; font-size:2.0rem; color:#3A6AB5; font-weight:800; line-height: 1;"><?php echo intval($count_books); ?></strong>
        </div>
    </div>
    <?php
}

function tangalt_widget_rappel_cb() {
    $today = current_time('timestamp');
    $next_monday_ts = strtotime('next monday', $today);
    $diff = $next_monday_ts - $today;
    $days_left = max(0, ceil($diff / 86400));
    ?>
    <div style="padding: 1.2rem; background-color: #fbf9f6; border-top: 2px solid #C8A052; text-align: center; border-radius: 0 !important;">
        <h4 style="margin:0 0 0.5rem; font-family:'Fira Sans', sans-serif; font-size:0.58rem; letter-spacing:0.18em; text-transform:uppercase; color:#C8A052; font-weight:700;">Bouclage éditorial</h4>
        <p style="font-family:'EB Garamond', serif; font-size:2.2rem; font-weight:800; color:#1A1410; margin:0.4rem 0; line-height: 1.1;">Prochain lundi : J-<?php echo intval($days_left); ?></p>
        <p style="font-family:'EB Garamond', serif; font-size:0.98rem; font-style:italic; color:#6B5744; margin:0; line-height: 1.4;">Les relectures et validations de traductions tamazight doivent être finalisées.</p>
    </div>
    <?php
}


/* ==========================================================================
   6. MESSAGES D'ADMINISTRATION EN FRANÇAIS (REBRANDING TANGALT)
   ========================================================================== */
add_filter('gettext', 'tangalt_custom_translations', 20, 3);
function tangalt_custom_translations($translated_text, $text, $domain) {
    if (is_admin()) {
        if ($text === 'Howdy, %1$s' || $text === 'Howdy, %s') {
            $translated_text = 'Bienvenue dans la revue, %1$s';
        } elseif ($text === 'Bonjour, %s') {
            $translated_text = 'Bienvenue dans la revue, %s';
        } elseif ($text === 'New Post' || $text === 'Add New Post') {
            $translated_text = 'Nouvel article Tangalt';
        }
    }
    return $translated_text;
}

add_action('admin_bar_menu', 'tangalt_custom_howdy', 999);
function tangalt_custom_howdy($wp_admin_bar) {
    $my_account = $wp_admin_bar->get_node('my-account');
    if ($my_account) {
        $new_title = str_replace('Bonjour,', 'Bienvenue dans la revue,', $my_account->title);
        $new_title = str_replace('Howdy,', 'Bienvenue dans la revue,', $new_title);
        $wp_admin_bar->add_node(array(
            'id' => 'my-account',
            'title' => $new_title,
        ));
    }
}

add_action('admin_head-edit.php', 'tangalt_dynamic_admin_title');
function tangalt_dynamic_admin_title() {
    global $current_screen;
    if ($current_screen->id === 'edit-post') {
        $title_text = 'Articles — Tous les genres';
        if (isset($_GET['genre']) && !empty($_GET['genre'])) {
            $term = get_term_by('slug', sanitize_text_field($_GET['genre']), 'genre');
            if ($term) {
                $title_text = 'Articles — ' . $term->name;
            }
        }
        ?>
        <script type="text/javascript">
            document.addEventListener('DOMContentLoaded', function() {
                var heading = document.querySelector('.wp-heading-inline');
                if (heading) {
                    heading.innerHTML = '<?php echo esc_js($title_text); ?>';
                }
            });
        </script>
        <?php
    }
}


/* ==========================================================================
   7. STYLISATION SUBTILE & LUMINEUSE DE L'ADMIN WP (PREMIUM FLAT ACCENTS)
   ========================================================================== */
add_action('admin_head', 'tangalt_custom_admin_styles');
function tangalt_custom_admin_styles() {
    ?>
    <style type="text/css">
        /* Zéro Arrondi strict pour un rendu éditorial haut de gamme (Flat design) */
        .wp-core-ui .button, 
        .wp-core-ui .button-primary, 
        .wp-core-ui .button-secondary, 
        .postbox, 
        .wp-list-table, 
        input, 
        select, 
        textarea {
            border-radius: 0 !important;
        }
        
        /* Boutons Primaires Orange Flamme */
        .wp-core-ui .button-primary {
            background: #FF7518 !important;
            border-color: #FF7518 !important;
            box-shadow: none !important;
            text-shadow: none !important;
            font-family: 'Fira Sans', sans-serif !important;
            font-weight: 600 !important;
            text-transform: uppercase !important;
            letter-spacing: 0.05em !important;
            color: #ffffff !important;
        }
        .wp-core-ui .button-primary:hover {
            background: #BF5700 !important;
            border-color: #BF5700 !important;
            color: #ffffff !important;
        }
        
        /* En-têtes de tableaux et Typographie d'administration claire */
        .wrap h1 {
            font-family: 'EB Garamond', serif !important;
            font-weight: 800 !important;
            text-transform: uppercase;
            letter-spacing: 0.02em;
            color: #1A1410 !important;
        }
        
        /* Widgets du tableau de bord d'administration en mode clair de haute visibilité */
        .postbox {
            background: #ffffff !important;
            border: 1px solid #ccd0d4 !important;
            box-shadow: 0 1px 1px rgba(0,0,0,.04) !important;
        }
        .postbox-header {
            border-bottom: 1px solid #ececec !important;
            background: #fbfbfb !important;
        }
        .postbox-header h2 {
            font-family: 'Fira Sans', sans-serif !important;
            color: #1A1410 !important;
            text-transform: uppercase !important;
            font-size: 0.72rem !important;
            letter-spacing: 0.1em !important;
            font-weight: 700 !important;
        }
        
        /* WP Admin Bar Branding subtile */
        #wpadminbar #wp-admin-bar-wp-logo {
            display: none !important; /* Retrait logo WordPress */
        }
        
        /* Styles de listes et tables de haute lisibilité */
        .wp-list-table thead th, .wp-list-table tfoot th {
            font-family: 'Fira Sans', sans-serif !important;
            text-transform: uppercase !important;
            font-size: 0.68rem !important;
            letter-spacing: 0.05em !important;
            font-weight: 700 !important;
        }

        /* Correction de la grille du tableau de bord (Une seule colonne visible sans colonnes vides à droite) */
        #dashboard-widgets .postbox-container:not(:first-child) { display: none !important; }
        #dashboard-widgets-wrap { width: 100% !important; }
        .columns-prefs, #screen-options-wrap .columns-pref { display: none !important; }
    </style>
    <?php
}
