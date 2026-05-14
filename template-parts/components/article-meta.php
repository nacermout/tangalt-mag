<?php
/**
 * Template Part — Métadonnées d'article
 * ----------------------------------------------------
 * Affiche l'icône de genre, l'auteur cliquable, la date
 * et le temps de lecture calculé intelligemment.
 * No emoji.
 */

if (!defined('ABSPATH')) {
    exit;
}

// 1. Récupération du genre éditorial principal (Taxonomie 'genre' ou Catégorie WP)
$genre_terms = get_the_terms(get_the_ID(), 'genre');
$genre_slug = 'billet';
$genre_name = 'Billet';

if (!empty($genre_terms) && !is_wp_error($genre_terms)) {
    $primary_genre = $genre_terms[0];
    $genre_slug = $primary_genre->slug;
    $genre_name = $primary_genre->name;
} else {
    // Repli sur les catégories standards WP
    $categories = get_the_category();
    if (!empty($categories)) {
        $genre_slug = $categories[0]->slug;
        $genre_name = $categories[0]->name;
    }
}

// Résolution de l'icône géométrique correspondante
$icon_data = tangalt_genre_icon($genre_slug);
$shape = $icon_data[0];
$color = $icon_data[1];
$outline = $icon_data[2];

// 2. Temps de lecture estimé (ACF ou calcul automatique intelligent)
$lecture_min = get_field('lecture_min');
if (!$lecture_min) {
    $content = get_post_field('post_content', get_the_ID());
    $word_count = str_word_count(strip_tags($content));
    $lecture_min = ceil($word_count / 180); // Moyenne de 180 mots par minute
    if ($lecture_min < 1) {
        $lecture_min = 1;
    }
}
?>

<div class="article-meta" id="article-meta-<?php the_ID(); ?>">
  <!-- Icône géométrique et badge genre -->
  <div class="meta-genre">
    <span class="meta-geo-icon">
      <?php echo tangalt_icon_geo($shape, $color, 16, $outline); ?>
    </span>
    <span class="genre-label" style="color: <?php echo esc_attr($color); ?>; font-family: 'Fira Sans', sans-serif; font-size: 0.62rem; font-weight: 500; letter-spacing: 0.18em; text-transform: uppercase;">
      <?php echo esc_html($genre_name); ?>
    </span>
  </div>

  <span class="meta-dot" style="width: 3px; height: 3px; background-color: var(--border); display: inline-block; vertical-align: middle; margin: 0 0.8rem;"></span>

  <!-- Auteur de l'article -->
  <span class="author" style="font-family: 'Fira Sans', sans-serif; font-size: 0.65rem; text-transform: uppercase; letter-spacing: 0.1em; color: var(--ink-dim);">
    <?php the_author_posts_link(); ?>
  </span>

  <span class="meta-dot" style="width: 3px; height: 3px; background-color: var(--border); display: inline-block; vertical-align: middle; margin: 0 0.8rem;"></span>

  <!-- Date de publication -->
  <span class="date" style="font-family: 'Fira Sans', sans-serif; font-size: 0.65rem; color: var(--ink-faint);">
    <?php echo esc_html(get_the_date('j F Y')); ?>
  </span>

  <span class="meta-dot" style="width: 3px; height: 3px; background-color: var(--border); display: inline-block; vertical-align: middle; margin: 0 0.8rem;"></span>

  <!-- Temps de lecture -->
  <span class="reading-time" style="font-family: 'Fira Sans', sans-serif; font-size: 0.65rem; color: var(--ink-faint); letter-spacing: 0.05em;">
    <?php echo esc_html($lecture_min); ?> MIN
  </span>
</div>
