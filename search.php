<?php
/**
 * Tangalt Magazine — search.php
 * Résultats de recherche. No emoji.
 */
if (!defined('ABSPATH')) exit;
get_header();
?>
<div style="max-width:1200px;margin:0 auto;padding:3rem 2rem;">
  <header style="margin-bottom:3rem;text-align:center;">
    <div class="section-label" style="justify-content:center;">
      <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
      Recherche
    </div>
    <h1 class="section-title">Résultats pour &laquo; <?php echo esc_html(get_search_query()); ?> &raquo;</h1>
    <p style="font-family:'Fira Sans',sans-serif;font-size:0.65rem;color:var(--ink-faint);text-transform:uppercase;letter-spacing:0.1em;margin-top:0.5rem;">
      <?php global $wp_query; echo esc_html($wp_query->found_posts); ?> résultat<?php echo ($wp_query->found_posts > 1) ? 's' : ''; ?> trouvé<?php echo ($wp_query->found_posts > 1) ? 's' : ''; ?>
    </p>
  </header>
  <?php if (have_posts()) : ?>
    <div class="grid-3">
      <?php while (have_posts()) : the_post(); get_template_part('template-parts/cards/card-article'); endwhile; ?>
    </div>
    <nav style="margin-top:4rem;display:flex;justify-content:center;">
      <?php the_posts_pagination(array('mid_size'=>2,'prev_text'=>'&larr;','next_text'=>'&rarr;')); ?>
    </nav>
  <?php else : ?>
    <div style="text-align:center;padding:6rem 2rem;">
      <?php echo tangalt_icon_geo('losange','var(--border)',44); ?>
      <h2 style="font-family:'EB Garamond',serif;font-size:1.8rem;color:var(--ink-dim);margin-top:1.5rem;">Aucun résultat</h2>
      <p style="font-family:'EB Garamond',serif;font-size:1rem;color:var(--ink-faint);margin-top:0.5rem;">Essayez avec d'autres mots-clés.</p>
    </div>
  <?php endif; ?>
</div>
<?php get_footer(); ?>
