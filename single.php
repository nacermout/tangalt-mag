<?php
/**
 * Template Name: Gabarit Article Fallback
 * ----------------------------------------------------
 * Template par défaut pour l'affichage d'un article standard.
 * No emoji.
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>

<?php if (have_posts()) : while (have_posts()) : the_post(); ?>

<article id="post-<?php the_ID(); ?>" <?php body_class('tangalt-article-container'); ?> style="max-width: 1280px; margin: 0 auto; padding: 2rem;">
  
  <!-- Grille principale de lecture (Texte gauche, Sidebar collante droite) -->
  <div style="display: grid; grid-template-columns: 1fr 240px; gap: 4rem; align-items: start;">
    
    <!-- Zone de lecture de l'article -->
    <div class="article-read-zone" style="max-width: 780px;">
      
      <!-- En-tête de l'article -->
      <!-- En-tête consolidé unifié -->
      <?php get_template_part('template-parts/components/article-header-master'); ?>

      <!-- Image à la une principale -->
      <?php if (has_post_thumbnail()) : ?>
          <div class="article-featured-image" style="margin-bottom: 2.5rem;">
            <?php the_post_thumbnail('large', array('style' => 'width: 100%; height: auto; display: block;', 'loading' => 'eager')); ?>
          </div>
      <?php endif; ?>

      <!-- Corps de l'article -->
      <div class="article-content" style="font-family: 'EB Garamond', serif; font-size: 1.0625rem; line-height: 1.78; color: var(--ink); display: flex; flex-direction: column; gap: 1.6rem;">
        <?php the_content(); ?>
      </div>

      <!-- Signature et Byline de fin d'article -->
      <?php get_template_part('template-parts/components/article-byline'); ?>
      
      <!-- Bloc Téléchargement PDF -->
      <div style="margin-top: 2rem;">
        <?php echo tangalt_pdf_button('block', 'Télécharger l\'article en PDF', get_the_ID()); ?>
      </div>

    </div>

    <!-- Sidebar Auteur collante droite -->
    <div class="article-sidebar-zone">
      <?php get_template_part('template-parts/singles/portrait-sidebar'); ?>
    </div>

  </div>

</article>

<?php 
endwhile; endif; 
get_footer();
