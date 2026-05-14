<?php
/**
 * Template Name: Bridge — Critique & Étude
 * ----------------------------------------------------
 * Redirige de manière transparente et optimisée SEO (301) 
 * vers l'archive officielle de la taxonomie genre: critique-etude.
 * Évite le duplicate content et garantit l'affichage du design LUXURY V4.
 */

if (!defined('ABSPATH')) {
    exit;
}

// Récupérer l'objet du terme dans la taxonomie 'genre'
$term = get_term_by('slug', 'critique-etude', 'genre');

if ($term && !is_wp_error($term)) {
    $canonical_url = get_term_link($term);
    
    // Redirection 301 permanente et propre
    wp_redirect($canonical_url, 301);
    exit;
} else {
    // Fallback de sécurité en cas de suppression accidentelle du terme
    get_header();
    ?>
    <div class="container" style="padding: 100px 20px; text-align: center; font-family: 'EB Garamond', serif;">
        <h1 style="font-size: 2.5rem; margin-bottom: 1rem;">Critiques & Études</h1>
        <p style="font-style: italic; color: #888;">La collection est en cours d'actualisation.</p>
    </div>
    <?php
    get_footer();
}
?>
