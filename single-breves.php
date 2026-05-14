<?php
/**
 * Template Name: Single — Brèves
 * ----------------------------------------------------
 * Gabarit de lecture pour le flux condensé des brèves.
 * Ligne de temps chronologique sans sidebar.
 * No emoji.
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();

if (have_posts()) : while (have_posts()) : the_post();
    // Brèves associées (ACF Repeater si multiples ou flux simple)
    $flux_breves = get_field('flux_breves'); // Repeater [date, titre, contenu]
?>

<article id="post-<?php the_ID(); ?>" <?php body_class('single-breves'); ?> style="max-width: 800px; margin: 0 auto; padding: 4rem 2rem;">
  
  <!-- En-tête Brèves -->
  <!-- En-tête consolidé unifié (Centré) -->
  <?php get_template_part('template-parts/components/article-header-master', null, array('alignment' => 'center')); ?>

  <!-- Ligne de temps des brèves (Chronologie) -->
  <div class="breves-timeline" style="max-width: 680px; margin: 0 auto; display: flex; flex-direction: column; gap: 2.5rem; position: relative; padding-left: 1.5rem; border-left: 1px solid var(--border);">
    
    <?php if ($flux_breves && is_array($flux_breves)) : ?>
        <?php foreach ($flux_breves as $item) : 
            $breve_date = isset($item['date']) ? $item['date'] : get_the_date('j F Y');
            $breve_titre = isset($item['titre']) ? $item['titre'] : '';
            $breve_contenu = isset($item['contenu']) ? $item['contenu'] : '';
        ?>
            <!-- Point Chrono -->
            <div class="breve-item" style="position: relative;">
              <!-- Marqueur géo -->
              <div style="position: absolute; left: -1.82rem; top: 0.2rem; background-color: var(--bg);">
                <?php echo tangalt_icon_geo('croix', 'var(--ember)', 10); ?>
              </div>
              
              <div class="breve-meta" style="font-family: 'Fira Sans', sans-serif; font-size: 0.55rem; color: var(--ember); font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 0.4rem;">
                <?php echo esc_html($breve_date); ?>
              </div>
              
              <?php if (!empty($breve_titre)) : ?>
                  <h3 class="breve-item-title" style="font-family: 'EB Garamond', serif; font-size: 1.25rem; font-weight: 700; color: var(--ink); margin: 0 0 0.5rem 0;">
                    <?php echo esc_html($breve_titre); ?>
                  </h3>
              <?php endif; ?>
              
              <div class="breve-item-content" style="font-family: 'EB Garamond', serif; font-size: 1.02rem; line-height: 1.65; color: var(--ink-dim);">
                <?php echo wp_kses_post($breve_contenu); ?>
              </div>
            </div>
        <?php endforeach; ?>
    <?php else : ?>
        <!-- Si flux simple, on affiche l'article standard -->
        <div class="breve-item" style="position: relative;">
          <div style="position: absolute; left: -1.82rem; top: 0.2rem; background-color: var(--bg);">
            <?php echo tangalt_icon_geo('croix', 'var(--ember)', 10); ?>
          </div>
          <div class="breve-meta" style="font-family: 'Fira Sans', sans-serif; font-size: 0.55rem; color: var(--ember); font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 0.4rem;">
            <?php echo esc_html(get_the_date('j F Y')); ?>
          </div>
          <div class="breve-item-content" style="font-family: 'EB Garamond', serif; font-size: 1.05rem; line-height: 1.7; color: var(--ink);">
            <?php the_content(); ?>
          </div>
        </div>
    <?php endif; ?>

  </div>

  <!-- Signature -->
  <div style="display: flex; flex-direction: column; align-items: center; justify-content: center; margin-top: 5rem;">
    <?php get_template_part('template-parts/components/article-byline'); ?>
  </div>

</article>

<style>
  .single-breves .article-byline {
    justify-content: center !important;
    border-top: none !important;
  }
</style>

<?php 
endwhile; endif; 
get_footer();
