<?php
/**
 * Template Name: Gabarit Page Numéro
 * ----------------------------------------------------
 * Affiche le sommaire d'un numéro hebdomadaire complet.
 * Récupère automatiquement les articles publiés dans la semaine du numéro.
 * No emoji.
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();

if (have_posts()) : while (have_posts()) : the_post();

$num_id = get_the_ID();
$numero_val = get_field('numero_label', $num_id) ?: get_the_title();
$mot_editorial = get_field('mot_editorial', $num_id);

// Calculer la plage de dates (la semaine de la date de publication de CETTE PAGE)
$pub_date = get_the_date('Y-m-d');
$timestamp = strtotime($pub_date);
// Lundi de cette semaine
$monday = date('Y-m-d', strtotime('monday this week', $timestamp));
// Dimanche de cette semaine
$sunday = date('Y-m-d', strtotime('sunday this week', $timestamp));

// Query des articles publiés durant cette semaine précise
$posts_in_week = new WP_Query(array(
    'post_type' => 'post',
    'posts_per_page' => -1,
    'date_query' => array(
        array(
            'after'     => $monday,
            'before'    => $sunday,
            'inclusive' => true,
        ),
    ),
    'orderby' => 'date',
    'order' => 'ASC'
));

$count_articles = $posts_in_week->found_posts;
$total_lecture = 0;
$auteurs_uniques = array();

// Pré-calcul stats
if ($posts_in_week->have_posts()) {
    foreach ($posts_in_week->posts as $p) {
        $total_lecture += intval(get_field('lecture_min', $p->ID) ?: 5);
        $auteurs_uniques[] = $p->post_author;
    }
}
$count_auteurs = count(array_unique($auteurs_uniques));
?>

<main class="numero-page-wrapper">
  
  <!-- Hero Numéro -->
  <section class="numero-hero">
    <div class="nh-watermark"><?php echo esc_html(preg_replace('/[^0-9]/', '', $numero_val) ?: 'N'); ?></div>
    <div class="nh-inner">
      <div class="nh-surtitre">Vol. <?php echo tangalt_get_volume(); ?> &middot; Édition hebdomadaire</div>
      <h1 class="nh-titre">N°<span><?php echo esc_html($numero_val); ?></span></h1>
      <div class="nh-date"><?php echo esc_html(get_the_date('l j F Y')); ?></div>
      
      <div class="nh-stats">
        <div class="nhs">
          <span class="nhs-n"><?php echo $count_articles; ?></span>
          <span class="nhs-l">Articles ce numéro</span>
        </div>
        <div class="nhs">
          <span class="nhs-n"><?php echo $count_auteurs; ?></span>
          <span class="nhs-l">Auteurs</span>
        </div>
        <div class="nhs">
          <span class="nhs-n"><?php echo $total_lecture; ?></span>
          <span class="nhs-l">Min de lecture</span>
        </div>
      </div>
    </div>
  </section>

  <div class="pb">

    <!-- Mot Éditorial -->
    <?php if (!empty($mot_editorial)) : ?>
      <div class="mot-editorial">
        <div class="me-label">Mot de la rédaction</div>
        <div class="me-text">
          <?php echo wpautop(esc_html($mot_editorial)); ?>
        </div>
        <div class="me-sig">Tangalt &middot; Direction éditoriale</div>
      </div>
    <?php endif; ?>

    <!-- Sommaire -->
    <div class="sh">
      <div><h2>Sommaire <em>— N° <?php echo esc_html($numero_val); ?> du <?php echo get_the_date('j M Y'); ?></em></h2></div>
    </div>

    <?php if ($posts_in_week->have_posts()) : ?>
      <div class="sommaire-grid">
        <?php 
        $idx = 1;
        while ($posts_in_week->have_posts()) : $posts_in_week->the_post(); 
          $genres = get_the_terms(get_the_ID(), 'genre');
          $genre_slug = ($genres && !is_wp_error($genres)) ? $genres[0]->slug : 'article';
          $genre_name = ($genres && !is_wp_error($genres)) ? $genres[0]->name : 'Article';
          list($shape, $color, $is_outline) = tangalt_genre_icon($genre_slug);
          $read = get_field('lecture_min') ?: '5';
        ?>
          <a href="<?php the_permalink(); ?>" class="so-card">
            <div class="so-num"><?php echo $idx++; ?></div>
            <div class="so-body">
              <div class="so-genre">
                <?php echo tangalt_icon_geo($shape, $color, 10, $is_outline); ?>
                <span style="color:<?php echo esc_attr($color); ?>;"><?php echo esc_html($genre_name); ?></span>
              </div>
              <h3 class="so-titre"><?php the_title(); ?></h3>
              <div class="so-auteur"><?php the_author(); ?> &middot; <?php echo esc_html($read); ?> min</div>
            </div>
          </a>
        <?php endwhile; wp_reset_postdata(); ?>
      </div>
    <?php else : ?>
      <p style="font-style: italic; color: var(--ink-faint); padding: 2rem 0;">Aucun article n'a été rattaché à cette semaine de publication.</p>
    <?php endif; ?>

    <!-- Navigation -->
    <div class="num-nav">
      <?php 
      $prev_post = get_adjacent_post(false, '', true);
      $next_post = get_adjacent_post(false, '', false);
      
      if (!empty($prev_post)) : ?>
        <a href="<?php echo get_permalink($prev_post); ?>" class="nn-btn">← <?php echo esc_html(get_the_title($prev_post)); ?></a>
      <?php else : ?>
        <span></span>
      <?php endif; ?>
      
      <div class="nn-center">Vol. <?php echo tangalt_get_volume(); ?> &middot; Éditions</div>
      
      <?php if (!empty($next_post)) : ?>
        <a href="<?php echo get_permalink($next_post); ?>" class="nn-btn"><?php echo esc_html(get_the_title($next_post)); ?> →</a>
      <?php else : ?>
        <span></span>
      <?php endif; ?>
    </div>

  </div>
</main>

<?php 
endwhile; endif; 
get_footer();
