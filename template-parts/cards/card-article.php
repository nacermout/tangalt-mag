<?php
/**
 * Template Part — Carte d'article générique (Grille)
 * ----------------------------------------------------
 * Affiche un article sous forme de carte dans les boucles de grilles.
 * No emoji.
 */

if (!defined('ABSPATH')) {
    exit;
}

// Extraction du genre éditorial principal
$genre_terms = get_the_terms(get_the_ID(), 'genre');
$genre_slug = 'article';
$genre_name = 'Article';

if (!empty($genre_terms) && !is_wp_error($genre_terms)) {
    $primary_genre = $genre_terms[0];
    $genre_slug = $primary_genre->slug;
    $genre_name = $primary_genre->name;
} else {
    $categories = get_the_category();
    if (!empty($categories)) {
        $genre_slug = $categories[0]->slug;
        $genre_name = $categories[0]->name;
    }
}

// Couleurs associées au genre
$icon_data = tangalt_genre_icon($genre_slug);
$shape = $icon_data[0];
$color = $icon_data[1];
$outline = $icon_data[2];

// Calcul du temps de lecture
$lecture_min = get_field('lecture_min');
if (!$lecture_min) {
    $content = get_post_field('post_content', get_the_ID());
    $lecture_min = ceil(str_word_count(strip_tags($content)) / 180);
    if ($lecture_min < 1) $lecture_min = 1;
}
?>

<article class="tangalt-card-article" style="background-color: var(--bg); border: 1px solid var(--border-light); display: flex; flex-direction: column; height: 100%; transition: background-color 0.15s, border-color 0.15s; cursor: pointer;" onclick="window.location='<?php the_permalink(); ?>';">
  
  <!-- Image de couverture / Placeholder -->
  <div class="card-image" style="aspect-ratio: 16/10; background-color: var(--surface); position: relative; overflow: hidden; border-bottom: 1px solid var(--border-light);">
    <?php if (has_post_thumbnail()) : ?>
        <?php the_post_thumbnail('tangalt-card', array('style' => 'width: 100%; height: 100%; object-fit: cover;', 'loading' => 'lazy')); ?>
    <?php else : ?>
        <div class="card-img-placeholder" style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, var(--card), var(--surface));">
          <span style="font-family: 'EB Garamond', serif; font-size: 2rem; font-weight: 700; color: var(--flame); opacity: 0.15;">
            <?php echo esc_html(tangalt_get_initials(get_the_author())); ?>
          </span>
        </div>
    <?php endif; ?>
    
    <!-- Badge Genre absolu -->
    <span class="genre-badge" style="position: absolute; top: 1rem; left: 1rem; background-color: var(--bg); border: 1px solid var(--border); padding: 0.3rem 0.8rem; font-family: 'Fira Sans', sans-serif; font-size: 0.52rem; font-weight: 500; letter-spacing: 0.15em; text-transform: uppercase; color: <?php echo esc_attr($color); ?>; display: inline-flex; align-items: center; gap: 0.4rem; box-shadow: 0 2px 4px var(--shadow);">
      <?php echo tangalt_icon_geo($shape, $color, 10, $outline); ?>
      <?php echo esc_html($genre_name); ?>
    </span>
  </div>

  <!-- Corps de la carte -->
  <div class="card-body" style="padding: 1.5rem; display: flex; flex-direction: column; flex-grow: 1; gap: 0.8rem;">
    
    <?php 
    $surtitre_data = tangalt_get_surtitre(); 
    if (!empty($surtitre_data)) :
    ?>
      <div class="card-surtitre" style="font-family: 'Fira Sans', sans-serif; font-size: 0.85rem; font-weight: 600; letter-spacing: 0.15em; text-transform: uppercase; color: var(--flame); margin-bottom: -0.5rem;">
        <?php echo esc_html($surtitre_data); ?>
      </div>
    <?php endif; ?>

    <h3 class="card-title" style="font-family: 'EB Garamond', serif; font-size: 1.25rem; font-weight: 700; line-height: 1.2; margin: 0;">
      <a href="<?php the_permalink(); ?>" style="color: var(--ink); transition: color 0.12s;">
        <?php the_title(); ?>
      </a>
    </h3>
    
    <p class="card-excerpt" style="font-family: 'EB Garamond', serif; font-size: 0.95rem; line-height: 1.5; color: var(--ink-dim); margin: 0;">
      <?php echo esc_html(get_field('chapo') ?: wp_trim_words(get_the_excerpt(), 20)); ?>
    </p>
    
    <!-- Métadonnées en bas de la carte -->
    <div class="card-meta" style="margin-top: auto; padding-top: 0.8rem; border-top: 1px solid var(--border-light); display: flex; align-items: center; justify-content: space-between; font-family: 'Fira Sans', sans-serif; font-size: 0.58rem; color: var(--ink-faint); text-transform: uppercase; letter-spacing: 0.05em;">
      <span><?php the_author(); ?></span>
      <div style="display: flex; align-items: center; gap: 0.4rem;">
        <span><?php echo esc_html(get_the_date('j M Y')); ?></span>
        <span style="color: var(--border);">&middot;</span>
        <span><?php echo esc_html($lecture_min); ?> MIN</span>
      </div>
    </div>
  </div>

</article>

<style>
  .tangalt-card-article:hover {
    background-color: var(--surface) !important;
    border-color: var(--border) !important;
  }
  .tangalt-card-article:hover .card-title a {
    color: var(--flame) !important;
  }
</style>
