<?php
/**
 * Tangalt Magazine — category.php
 * Archive par catégorie. No emoji.
 */
if (!defined('ABSPATH')) exit;
get_header();
$cat = get_queried_object();
$cat_slug = $cat ? $cat->slug : 'article';
$icon_data = tangalt_genre_icon($cat_slug);
?>
<div style="max-width:1200px;margin:0 auto;padding:3rem 2rem;">
  <header style="margin-bottom:3rem;">
    <div class="section-label">
      <?php echo tangalt_icon_geo($icon_data[0], $icon_data[1], 14, $icon_data[2]); ?>
      <?php echo esc_html($cat ? $cat->name : 'Catégorie'); ?>
    </div>
    <h1 class="section-title"><?php single_cat_title(); ?></h1>
    <?php if (category_description()) : ?>
      <p style="font-family:'EB Garamond',serif;font-size:1.05rem;color:var(--ink-dim);font-style:italic;margin-top:0.5rem;"><?php echo category_description(); ?></p>
    <?php endif; ?>
  </header>
  <?php if (have_posts()) : ?>
    <div class="grid-3">
      <?php while (have_posts()) : the_post(); get_template_part('template-parts/cards/card-article'); endwhile; ?>
    </div>
    <nav style="margin-top:4rem;display:flex;justify-content:center;">
      <?php the_posts_pagination(array('mid_size'=>2,'prev_text'=>'&larr;','next_text'=>'&rarr;')); ?>
    </nav>
  <?php else : ?>
    <p style="text-align:center;font-family:'EB Garamond',serif;color:var(--ink-dim);padding:4rem 0;">Aucun article dans cette catégorie.</p>
  <?php endif; ?>
</div>
<?php get_footer(); ?>
