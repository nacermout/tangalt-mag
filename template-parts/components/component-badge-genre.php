<?php
/**
 * Composant : Badge Genre (Global)
 * ----------------------------------------------------
 * Rendu fixe : pill #FF7518, Fira Sans 600, petites capitales.
 * Paramètre : slug du genre (via $args['genre_slug']) ou auto-détection.
 */

if (!defined('ABSPATH')) {
    exit;
}

$genre_slug = isset($args['genre_slug']) ? $args['genre_slug'] : '';
$genre_name = '';

if (empty($genre_slug)) {
    // Auto-détection si non spécifié
    $genre_terms = get_the_terms(get_the_ID(), 'genre');
    if (!empty($genre_terms) && !is_wp_error($genre_terms)) {
        $genre_slug = $genre_terms[0]->slug;
        $genre_name = $genre_terms[0]->name;
    } else {
        // Fallback aux catégories si pas de genre
        $categories = get_the_category();
        if (!empty($categories)) {
            $genre_name = $categories[0]->name;
        }
    }
} else {
    // Si slug passé, récupérer le nom
    $term = get_term_by('slug', $genre_slug, 'genre');
    if ($term) {
        $genre_name = $term->name;
    } else {
        $genre_name = ucfirst(str_replace('-', ' ', $genre_slug));
    }
}

if (empty($genre_name)) {
    return;
}
?>

<span class="component-badge-genre" style="display: inline-flex; align-items: center; border: 1px solid rgba(255, 117, 24, 0.4); background-color: rgba(255, 117, 24, 0.06); color: #FF7518; padding: 0.45rem 1.4rem; border-radius: 2px; font-family: 'Fira Sans', sans-serif; font-weight: 700; font-size: 0.9rem; letter-spacing: 0.16em; text-transform: uppercase; line-height: 1; transition: all 0.2s;">

    <?php echo esc_html($genre_name); ?>
</span>

