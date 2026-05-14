<?php
/**
 0
 * Template Post Type: post, page
 * ----------------------------------------------------
 * Gabarit pour les dossiers thématiques regroupant plusieurs articles.
 * En-tête large et boucle d'articles associés.
 * No emoji.
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();

if (have_posts()) : while (have_posts()) : the_post();
    $dossier_num = get_field('dossier_num') ?: '1';
    $articles_associes = get_field('articles_associes'); // Champ relationnel ACF
?>

<article id="post-<?php the_ID(); ?>" <?php body_class('single-dossier'); ?> style="max-width: 1280px; margin: 0 auto; padding: 2rem;">
  
  <!-- En-tête large Dossier -->
  <header class="dossier-hero" style="background-color: var(--surface); border: 1px solid var(--border); padding: 3.5rem 3rem; margin-bottom: 4rem; display: flex; flex-direction: column; gap: 1rem;">
    <?php get_template_part('template-parts/components/component-badge-genre'); ?>
    
    <?php get_template_part('template-parts/components/component-surtitre'); ?>
    
    <h1 class="dossier-title" style="font-family: 'EB Garamond', serif; font-size: clamp(2.2rem, 5vw, 4.2rem); font-weight: 800; line-height: 1.05; color: var(--ink); margin: 0.5rem 0 0 0;">
      <?php the_title(); ?>
    </h1>

    <!-- Chapô descriptif -->
    <?php if (get_field('chapo')) : ?>
        <p class="dossier-desc" style="font-family: 'EB Garamond', serif; font-size: 1.25rem; font-style: italic; line-height: 1.55; color: var(--ink-dim); max-width: 900px; margin: 0.8rem 0 0 0;">
          <?php echo esc_html(get_field('chapo')); ?>
        </p>
    <?php endif; ?>

    <!-- Crédits co-auteurs "Réalisé par" -->
    <div style="margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid var(--border-light);">
      <?php get_template_part('template-parts/components/realise-par'); ?>
    </div>
  </header>

  <!-- Grille principale : Présentation (gauche) & Liste d'articles liés (droite) -->
  <div style="display: grid; grid-template-columns: 1fr; gap: 4rem;">
    
    <!-- Introduction / Éditorial du dossier -->
    <div class="dossier-intro-section" style="max-width: 900px; margin: 0 auto 3rem auto;">
      <h2 style="font-family: 'Fira Sans', sans-serif; font-size: 0.65rem; letter-spacing: 0.18em; text-transform: uppercase; color: var(--ink-faint); margin-bottom: 1.5rem; border-bottom: 1px solid var(--border-light); padding-bottom: 0.5rem;">
        Présentation du dossier
      </h2>
      <div class="dossier-content" style="font-family: 'EB Garamond', serif; font-size: 1.08rem; line-height: 1.78; color: var(--ink); display: flex; flex-direction: column; gap: 1.6rem;">
        <?php the_content(); ?>
        <?php get_template_part('template-parts/components/lexique-inline'); ?>
      </div>
    </div>

    <!-- Grille des articles liés -->
    <?php if ($articles_associes && is_array($articles_associes)) : ?>
        <div class="dossier-articles-section" style="border-top: 1px solid var(--border); padding-top: 4rem;">
          <h2 style="font-family: 'Fira Sans', sans-serif; font-size: 0.65rem; letter-spacing: 0.18em; text-transform: uppercase; color: var(--flame); margin-bottom: 2rem; text-align: center;">
            Sommaire &amp; Articles du dossier
          </h2>
          
          <div class="dossier-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 2rem;">
            <?php 
            global $post;
            foreach ($articles_associes as $post) : setup_postdata($post);
                get_template_part('template-parts/cards/card-article');
            endforeach; 
            wp_reset_postdata(); 
            ?>
          </div>
        </div>
    <?php endif; ?>

  </div>

</article>

<?php 
endwhile; endif; 
get_footer();
