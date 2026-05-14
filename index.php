<?php
/**
 * Tangalt Magazine — index.php
 * ----------------------------------------------------
 * Gabarit de repli obligatoire de WordPress.
 * Affiche la boucle standard d'articles en grille de cartes.
 * No emoji.
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>

<div class="index-wrapper" style="max-width: 1200px; margin: 0 auto; padding: 3rem 2rem;">
  
  <header class="index-header" style="margin-bottom: 3rem;">
    <div class="section-label">
      <?php echo tangalt_icon_geo('losange', 'var(--flame)', 14); ?>
      Dernières publications
    </div>
    <h1 class="section-title">Tangalt Magazine</h1>
  </header>

  <?php if (have_posts()) : ?>
      <div class="grid-3">
        <?php while (have_posts()) : the_post(); ?>
            <?php get_template_part('template-parts/cards/card-article'); ?>
        <?php endwhile; ?>
      </div>

      <!-- Pagination -->
      <nav class="index-pagination" style="margin-top: 4rem; display: flex; justify-content: center; gap: 0.5rem; font-family: 'Fira Sans', sans-serif; font-size: 0.65rem; letter-spacing: 0.1em;">
        <?php 
        the_posts_pagination(array(
            'mid_size'  => 2,
            'prev_text' => '&larr; Précédent',
            'next_text' => 'Suivant &rarr;',
        ));
        ?>
      </nav>
  <?php else : ?>
      <div style="text-align: center; padding: 6rem 2rem;">
        <div style="margin-bottom: 1.5rem;">
          <?php echo tangalt_icon_geo('losange', 'var(--border)', 44); ?>
        </div>
        <h2 style="font-family: 'EB Garamond', serif; font-size: 1.8rem; color: var(--ink-dim);">Aucun article publié</h2>
        <p style="font-family: 'EB Garamond', serif; font-size: 1rem; color: var(--ink-faint); margin-top: 0.5rem;">Le contenu est en cours de préparation.</p>
      </div>
  <?php endif; ?>

</div>

<?php get_footer(); ?>
