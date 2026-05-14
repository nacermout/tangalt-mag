<?php
/* Template Name: Tangalt — Bibliothèque numérique */
if (!defined('ABSPATH'))
  exit;
get_header();
?>
<div style="max-width:1000px;margin:0 auto;padding:0 2rem;">
  <section style="padding:4rem 0;border-bottom:1px solid var(--border);">
    <div class="section-label"><?php echo tangalt_icon_geo('hexagone', 'var(--in-light)', 14); ?> Bibliothèque numérique
    </div>
    <h1 style="font-family:'EB Garamond',serif;font-size:clamp(2.2rem,4vw,3.8rem);font-weight:800;margin:0.5rem 0;">
      Bibliothèque</h1>
    <p
      style="font-family:'EB Garamond',serif;font-size:1.15rem;font-style:italic;color:var(--ink-dim);max-width:700px;margin-top:0.8rem;">
      Textes libres de droits, outils linguistiques et ressources documentaires.</p>
  </section>
  <section style="padding:3rem 0;">
    <div class="page-content" style="font-family:'EB Garamond',serif;font-size:1.0625rem;line-height:1.78;">
      <?php if (have_posts()):
        while (have_posts()):
          the_post();
          the_content(); endwhile; endif; ?>
    </div>
    <div
      style="background:var(--surface);border:1px solid var(--border);padding:2rem;margin-top:3rem;text-align:center;">
      <p style="font-family:'EB Garamond',serif;font-size:1.05rem;font-style:italic;color:var(--ink-dim);">Tangalt
        s'engage pour l'accès libre et gratuit aux textes fondateurs de la littérature amazighe.</p>
    </div>
  </section>
</div>
<?php get_footer(); ?>