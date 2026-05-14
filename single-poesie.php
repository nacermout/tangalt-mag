<?php
/**
 0
 * Template Post Type: post, page
 * ----------------------------------------------------
 * Gabarit hautement immersif pour la poésie bilingue.
 * No emoji.
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();

if (have_posts()) : while (have_posts()) : the_post();
    // Données ACF
    $titre_tam = get_field('titre_tam') ?: '';
    $langue_source = get_field('langue_source') ?: 'tamazight';
    $separateur_tifi = get_field('separateur_tifi'); // Boolean
    $strophes = get_field('strophes'); // Repeater [vers_tam, vers_fr]
?>

<article id="post-<?php the_ID(); ?>" <?php body_class('single-poesie'); ?> style="max-width: 800px; margin: 0 auto; padding: 4rem 2rem; text-align: center;">
  
  <!-- En-tête Poésie -->
  <header class="poesie-header" style="margin-bottom: 4rem; display: flex; flex-direction: column; align-items: center; gap: 1rem;">
    <div style="display: flex; justify-content: center; width: 100%;">
      <?php get_template_part('template-parts/components/component-badge-genre'); ?>
    </div>
    
    <?php get_template_part('template-parts/components/component-surtitre'); ?>

    <!-- Titre Tamazight si disponible -->
    <?php if (!empty($titre_tam)) : ?>
        <h2 class="poesie-title-tam" style="font-family: 'EB Garamond', serif; font-size: clamp(1.8rem, 3.5vw, 2.8rem); font-style: italic; color: var(--tam-light); font-weight: 500; margin: 0.5rem 0 0 0; letter-spacing: 0.02em;">
          <?php echo esc_html($titre_tam); ?>
        </h2>
    <?php endif; ?>

    <h1 class="poesie-title-fr" style="font-family: 'EB Garamond', serif; font-size: clamp(1.6rem, 3vw, 2.4rem); font-weight: 700; color: var(--ink); margin: 0.2rem 0 0 0;">
      <?php the_title(); ?>
    </h1>
    
    <div class="poesie-author" style="font-family: 'Fira Sans', sans-serif; font-size: 0.65rem; text-transform: uppercase; letter-spacing: 0.15em; color: var(--ink-dim); margin-top: 1rem;">
      par <?php the_author(); ?>
    </div>
  </header>

  <!-- Zone de lecture immersive (sans Sidebar pour focalisation) -->
  <div class="poesie-read-zone" style="max-width: 580px; margin: 0 auto;">
    
    <?php if ($strophes && is_array($strophes)) : ?>
        <div class="poesie-verses" style="display: flex; flex-direction: column; gap: 2.5rem; text-align: left; padding-left: 20%; box-sizing: border-box;">
          <?php 
          foreach ($strophes as $index => $item) : 
              $vers_tam = isset($item['vers_tam']) ? $item['vers_tam'] : '';
              $vers_fr = isset($item['vers_fr']) ? $item['vers_fr'] : '';
          ?>
              <!-- Strophe -->
              <div class="poesie-strophe" style="display: flex; flex-direction: column; gap: 0.6rem;">
                
                <!-- Vers Tamazight (italique ocre) -->
                <?php if (!empty($vers_tam)) : ?>
                    <p class="vers-tam" style="font-family: 'EB Garamond', serif; font-size: 1.15rem; font-style: italic; color: var(--tam-light); line-height: 1.5; white-space: pre-line; margin: 0;">
                      <?php echo esc_html($vers_tam); ?>
                    </p>
                <?php endif; ?>

                <!-- Vers Français (estompé et indenté) -->
                <?php if (!empty($vers_fr)) : ?>
                    <p class="vers-fr" style="font-family: 'EB Garamond', serif; font-size: 1.05rem; color: var(--ink-dim); opacity: 0.85; line-height: 1.5; white-space: pre-line; margin: 0; padding-left: 1.5rem; border-left: 1px solid var(--border-light);">
                      <?php echo esc_html($vers_fr); ?>
                    </p>
                <?php endif; ?>

              </div>

              <!-- Séparateur Tifinagh optionnel -->
              <?php if ($separateur_tifi && $index < count($strophes) - 1) : ?>
                  <div class="poesie-tifi-sep" style="font-family: 'EB Garamond', serif; font-size: 0.78rem; color: var(--tam-light); letter-spacing: 1.5em; text-align: left; padding-left: 1.5rem; margin: 1rem 0; opacity: 0.4;">
                    ⵣ ⵣ ⵣ
                  </div>
              <?php endif; ?>
              
          <?php endforeach; ?>
        </div>
    <?php else : ?>
        <!-- Corps de texte fallback centré si ACF non rempli -->
        <div class="article-content" style="font-family: 'EB Garamond', serif; font-size: 1.125rem; line-height: 1.8; color: var(--ink); text-align: center; white-space: pre-line;">
          <?php the_content(); ?>
        </div>
    <?php endif; ?>

    <!-- Signature de l'auteur de poésie centré -->
    <div style="display: flex; flex-direction: column; align-items: center; justify-content: center; margin-top: 5rem;">
      <?php get_template_part('template-parts/components/article-byline'); ?>
    </div>
    
    <!-- Bouton PDF -->
    <div style="margin-top: 3rem;">
      <?php echo tangalt_pdf_button('primary', 'Télécharger le poème en PDF', get_the_ID()); ?>
    </div>

  </div>

</article>

<style>
  /* Centre les bylines de poésie spécifiquement */
  .single-poesie .article-byline {
    justify-content: center !important;
    border-top: none !important;
  }
</style>

<?php 
endwhile; endif; 
get_footer();
