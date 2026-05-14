<?php
/**
 * Tangalt Magazine — Personnalisation Éditeur TinyMCE & Moteur de Notes
 * --------------------------------------------------------------------
 * Configure l'éditeur classique, injecte le plugin Tamazight, et
 * gère le traitement automatisé des notes de bas de page.
 */

/* ==========================================================================
   1. CONFIGURATION DES BARRES D'OUTILS (TOOLBARS)
   ========================================================================== */

// Fusion de tous les boutons sur UNE SEULE LONGUE LIGNE ERGONOMIQUE
add_filter('mce_buttons', function($buttons) {
    return array(
        // Bloc 0 : Styles Personnalisés Tangalt
        'styleselect', '|',
        // Bloc 1 : Structure & Texte
        'formatselect', '|',
        // Bloc 2 : Style de police
        'bold', 'italic', 'underline', 'strikethrough', 'superscript', 'subscript', '|',
        // Bloc 3 : Alignement
        'alignleft', 'aligncenter', 'alignright', 'alignjustify', '|',
        // Bloc 4 : Listes & Retrait
        'bullist', 'numlist', 'outdent', 'indent', '|',
        // Bloc 5 : Liens & Médias spéciaux
        'link', 'unlink', 'anchor', 'tangalt_footnote_btn', '|',
        'blockquote', 'table', 'hr', 'code', '|',
        // Bloc 6 : Utilitaires & Spéciaux
        'forecolor', 'backcolor', 'charmap', 'tangalt_tamazight_btn', '|',
        // Bloc 7 : Système
        'searchreplace', 'visualchars', 'undo', 'redo', 'fullscreen'
    );
});

// Rangée 2 : Désactivée car tout est fusionné ci-dessus
add_filter('mce_buttons_2', function($buttons) {
    return array();
});

// Rangée 3 : Désactivée
add_filter('mce_buttons_3', function($buttons) {
    return array();
});

// Chargement des Plugins Externes TinyMCE (Table & Notre module Tamazight)
add_filter('mce_external_plugins', function($plugins) {
    // Utilisation du plugin de tableau TinyMCE officiel via CDN (très fiable)
    $plugins['table'] = 'https://cdnjs.cloudflare.com/ajax/libs/tinymce/4.9.11/plugins/table/plugin.min.js';
    // Plugin local de caractères Tamazight
    $plugins['tangalt_tamazight'] = get_template_directory_uri() . '/assets/js/tinymce-tamazight.js';
    // Plugin local pour notes de bas de page
    $plugins['tangalt_footnote'] = get_template_directory_uri() . '/assets/js/tinymce-footnote.js';
    return $plugins;
});

// Configuration avancée de TinyMCE (Forçage affichage + Styles de Titres Tangalt)
add_filter('tiny_mce_before_init', function($initArray) {
    $initArray['wordpress_adv_hidden'] = false; // Toujours ouvert
    
    // Définition des Styles de Marque Tangalt réels
    $style_formats = array(
        array(
            'title' => 'Tangalt — Sous-titre (H2)',
            'block' => 'h2',
            'styles' => array(
                'fontFamily' => "'Fira Sans', sans-serif", // Aligné sur Singles.css
                'color'      => '#1A1410',
                'fontSize'   => '1.5rem',
                'fontWeight' => '600',
                'textTransform' => 'none'
            ),
        ),
        array(
            'title' => 'Tangalt — H3 Flexible',
            'block' => 'h3',
            'styles' => array(
                'fontFamily'    => "'Fira Sans', sans-serif",
                'color'         => '#FF7518',
                'fontSize'      => '1.1rem',
                'fontWeight'    => '600',
                'letterSpacing' => '0.02em',
                'textTransform' => 'none' // Supprimé forçage uppercase
            ),
        ),
        array(
            'title' => 'Tangalt — H4 Ocre',
            'block' => 'h4',
            'styles' => array(
                'fontFamily'    => "'Fira Sans', sans-serif",
                'color'         => '#BF5700',
                'fontSize'      => '.95rem',
                'fontWeight'    => '600',
                'letterSpacing' => '.05em',
                'textTransform' => 'none' // Harmonisé aussi
            ),
        ),
        array(
            'title' => 'Exergue — Flottant Gauche',
            'block' => 'aside',
            'classes' => 'exergue gauche',
            'wrapper' => false
        ),
        array(
            'title' => 'Exergue — Flottant Droite',
            'block' => 'aside',
            'classes' => 'exergue droite',
            'wrapper' => false
        ),
        array(
            'title' => 'Exergue — Centré',
            'block' => 'aside',
            'classes' => 'exergue centre',
            'wrapper' => false
        ),
        array(
            'title' => 'Chapô (Introduction)',
            'block' => 'p',
            'classes' => 'chapo',
            'wrapper' => false
        ),
        array(
            'title' => 'Langue — Paragraphe Kabyle',
            'block' => 'p',
            'attributes' => array('lang' => 'kab'),
            'classes' => 'kab-block',
            'wrapper' => false
        ),
        array(
            'title' => 'Langue — Mot Kabyle',
            'inline' => 'span',
            'attributes' => array('lang' => 'kab'),
            'classes' => 'tam-word',
            'wrapper' => false
        ),
    );
    
    $initArray['style_formats'] = json_encode($style_formats);
    
    // Style CSS injecté directement dans l'éditeur pour rendre les notes bien visibles pendant la rédaction
    $custom_css = ".tangalt-footnote { background-color: #fff3cd; border: 1px dashed #FF7518; padding: 2px 5px; font-size: 0.9em; font-family: monospace; } .tangalt-footnote::before { content: '¹ '; color: #FF7518; font-weight: bold; }";
    if (isset($initArray['content_style'])) {
        $initArray['content_style'] .= ' ' . $custom_css;
    } else {
        $initArray['content_style'] = $custom_css;
    }
    
    return $initArray;
});


/* ==========================================================================
   2. MOTEUR DE NOTES DE BAS DE PAGE (SANS SHORTCODE)
   ========================================================================== */

// Variable globale de stockage temporaire
$GLOBALS['tangalt_footnotes'] = array();

function tangalt_process_inline_footnotes($content) {
    if (!is_singular() || (strpos($content, 'tangalt-footnote') === false && strpos($content, '[note]') === false)) {
        return $content;
    }
    
    // Rétrocompatibilité : on transforme d'abord les anciens shortcodes [note] en span (pour ne pas perdre les vieilles notes)
    $content = preg_replace('/\[note\](.*?)\[\/note\]/is', '<span class="tangalt-footnote">$1</span>', $content);

    // On extrait tous les spans de note, on les remplace par un appel de note (exposant) et on les stocke
    $content = preg_replace_callback(
        '/<span[^>]*class="[^"]*tangalt-footnote[^"]*"[^>]*>(.*?)<\/span>/is',
        function ($matches) {
            $note_content = $matches[1];
            $GLOBALS['tangalt_footnotes'][] = do_shortcode($note_content);
            $number = count($GLOBALS['tangalt_footnotes']);
            return '<sup class="fn-ref"><a href="#fn-' . $number . '" id="fnref-' . $number . '" title="Voir la note">' . $number . '</a></sup>';
        },
        $content
    );
    
    return $content;
}
// Prio 15 : s'exécute après la typo française et wpautop
add_filter('the_content', 'tangalt_process_inline_footnotes', 15);

// Construction et Injection du bloc récapitulatif en bas de page
function tangalt_inject_footnotes_block($content) {
    // Sécurité : Ne s'affiche que sur la page de l'article et s'il y a des notes
    if (!is_singular() || empty($GLOBALS['tangalt_footnotes'])) {
        return $content;
    }
    
    // Construction du nouveau cadre ergonomique HORIZONTAL
    $html = '<div class="tangalt-footnotes-frame" id="article-footnotes" style="margin-top: 3rem; padding: 1rem 1.5rem; background-color: rgba(0,0,0,0.015); border-top: 1px solid var(--border-light); border-bottom: 1px solid var(--border-light);">';
    
    $html .= '<div style="display:flex; flex-wrap:wrap; align-items:baseline; gap:1.5rem;">';
    $html .= '<span style="font-family:\'Fira Sans\',sans-serif; font-size:0.55rem; letter-spacing:0.18em; text-transform:uppercase; color:var(--ink-dim); opacity:0.7; margin-right:0.5rem;">Notes</span>';
    
    foreach ($GLOBALS['tangalt_footnotes'] as $index => $note_body) {
        $num = $index + 1;
        
        $html .= '<div id="fn-' . $num . '" style="display:flex; align-items:baseline; gap:4px; font-family:\'EB Garamond\', serif; font-size:0.95rem; font-style:italic; color:var(--ink-dim);">';
        $html .= '<sup style="font-family:\'Fira Sans\',sans-serif; font-size:0.6rem; color:var(--flame); font-weight:bold; font-style:normal;">' . $num . '</sup>';
        $html .= '<span>' . $note_body . '</span>';
        $html .= ' <a href="#fnref-' . $num . '" style="color:var(--flame); text-decoration:none; font-size:0.65rem; font-style:normal;" aria-label="Retour au texte">↗</a>';
        $html .= '</div>';
        
        // Petit séparateur entre les items si ce n'est pas le dernier
        if ($index < count($GLOBALS['tangalt_footnotes']) - 1) {
            $html .= '<span style="color:var(--border); font-size:0.8rem; opacity:0.6;">‖</span>';
        }
    }
    $html .= '</div>';
    $html .= '</div>';

    
    // Remise à zéro pour éviter les répétitions
    $GLOBALS['tangalt_footnotes'] = array();
    
    return $content . $html;
}
// Priorité 1000 pour être STRICTEMENT LE DERNIER ÉLÉMENT injecté, garantissant que les initiales restent AU-DESSUS
add_filter('the_content', 'tangalt_inject_footnotes_block', 1000);



/* ==========================================================================
   3. LARGEUR DE L'ÉDITEUR & STYLES D'ADMIN
   ========================================================================== */

add_action('admin_head', function() {
    echo '<style>
        /* Fond général de la page d\'édition pour le focus */
        #wp-content-editor-tools {
            background: #f0f0f1 !important;
            padding: 10px 0;
            width: 100%;
            margin: 0;
        }
        #wp-content-wrap {
            background: #f0f0f1 !important;
            border: none !important;
        }
        
        /* 1. UNIFICATION DU BLOC ÉCRITURE (Largeur 100%) */
        #wp-content-editor-container {
            width: 100% !important;
            max-width: 100% !important;
            margin: 0 !important;
            border: 1px solid #dcdcde !important;
            box-shadow: 0 2px 10px rgba(0,0,0,0.03) !important;
            border-radius: 4px;
            overflow: hidden;
            background: #fff;
        }

        /* 2. DESIGN PREMIUM DE LA BARRE D\'OUTILS */
        div.mce-toolbar-grp {
            max-width: 100% !important;
            margin: 0 !important;
            background: #fafafa !important;
            border: none !important;
            border-bottom: 1px solid #eaeaea !important;
            padding: 12px 15px !important;
        }
        
        /* Aération des icônes (Ergonomie) */
        div.mce-toolbar {
            margin-bottom: 8px !important;
        }
        div.mce-toolbar:last-child {
            margin-bottom: 0 !important;
        }
        .mce-btn button {
            padding: 4px 8px !important; /* Plus de zone de clic */
            font-size: 14px !important;
        }
        .mce-btn i {
            color: #444 !important;
        }
        .mce-btn:hover, .mce-btn.mce-active {
            background: #f0f0f1 !important;
            border-color: #ccc !important;
        }

        /* 3. ZONE DE RÉDACTION */
        #wp-content-editor-container .mce-edit-area iframe {
            max-width: 100% !important;
            margin: 0 !important;
            background: #fff !important;
            display: block !important;
            min-height: 600px;
        }
        
        /* On efface les bordures internes WP parasites */
        .wp-editor-container {
            border: none !important;
        }
        /* Alignement flex de la rangée unique pour qu\'elle s\'adapte à 100% */
        div.mce-toolbar {
            display: flex !important;
            flex-wrap: wrap !important;
        }
    </style>';
});

// 3.5 CHARGEMENT DU CSS DU THÈME DANS L'ÉDITEUR (POUR LE WYSIWYG RÉEL)
add_action('admin_init', function() {
    // Charge les styles front-end (dont les exergues, titres, polices) directement dans l'iframe
    add_editor_style('assets/css/singles.css');
    // Optionnel : Injecter les Google Fonts pour que l'éditeur les comprenne
    $font_url = 'https://fonts.googleapis.com/css2?family=EB+Garamond:ital,wght@0,400..800;1,400..800&family=Fira+Sans:wght@300;400;500;600;700&display=swap';
    add_editor_style(str_replace(',', '%2C', $font_url));
});

// Enregistrement des scripts d'interface pour l'admin WordPress (MCE Views)
add_action('admin_enqueue_scripts', function($hook) {
    // Uniquement sur les pages de création/édition d'articles
    if (!in_array($hook, array('post.php', 'post-new.php'))) {
        return;
    }
    wp_enqueue_script(
        'tangalt-tinymce-views',
        get_template_directory_uri() . '/assets/js/tinymce-views.js',
        array('jquery', 'wp-util', 'shortcode'),
        '1.0.0',
        true
    );
});

// Sécurité JavaScript additionnelle pour forcer l'ouverture en Admin
add_action('admin_footer', function() {
    ?>
    <script type="text/javascript">
    jQuery(document).ready(function($) {
        // Délai minime pour laisser TinyMCE charger, puis forçage de l'affichage
        setTimeout(function() {
            $('.mce-toolbar-grp .mce-container-body .mce-toolbar').show().css('display', 'flex');
            // Simuler l'appui sur le bouton Kitchen Sink si WP l'a caché
            if($('#content-tmce').length) {
                setUserSetting('hidetb', '1'); // 1 signifie "montrer" dans les internals WP
            }
        }, 800);
    });
    </script>
    <?php
});


