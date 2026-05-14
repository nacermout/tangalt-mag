<?php
/**
 * Tangalt Magazine — page.php
 * ----------------------------------------------------
 * Gabarit de page standard WordPress.
 * No emoji.
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>

<?php if (have_posts()) : while (have_posts()) : the_post(); ?>

<article id="page-<?php the_ID(); ?>" style="max-width: 900px; margin: 0 auto; padding: 3rem 2rem;">
  
  <header style="margin-bottom: 3rem;">
    <h1 style="font-family: 'EB Garamond', serif; font-size: clamp(2.2rem, 4vw, 3.8rem); font-weight: 800; line-height: 1.1; color: var(--ink);">
      <?php the_title(); ?>
    </h1>
  </header>

  <?php if (has_post_thumbnail()) : ?>
      <div style="margin-bottom: 2.5rem;">
        <?php the_post_thumbnail('large', array('style' => 'width: 100%; height: auto; display: block;')); ?>
      </div>
  <?php endif; ?>

  <div class="page-content" style="font-family: 'EB Garamond', serif; font-size: 1.0625rem; line-height: 1.78; color: var(--ink);">
    <?php the_content(); ?>
  </div>

</article>

<?php endwhile; endif; ?>

<?php get_footer(); ?>
