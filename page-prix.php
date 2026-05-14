<?php
/* Template Name: Tangalt — Prix littéraire */
if (!defined('ABSPATH'))
  exit;
get_header();
?>
<div style="max-width:1000px;margin:0 auto;padding:0 2rem;">
  <section style="padding:4rem 0;border-bottom:1px solid var(--border);text-align:center;">
    <div class="section-label" style="justify-content:center;">
      <?php echo tangalt_icon_geo('etoile', 'var(--mu-gold)', 14); ?> Prix Tangalt</div>
    <h1 style="font-family:'EB Garamond',serif;font-size:clamp(2.2rem,4vw,3.8rem);font-weight:800;margin:0.5rem 0;">Prix
      littéraire Tangalt</h1>
    <p
      style="font-family:'EB Garamond',serif;font-size:1.15rem;font-style:italic;color:var(--ink-dim);max-width:600px;margin:0.8rem auto 0;">
      Récompenser l'excellence de la création littéraire en langues amazighes.</p>
  </section>
  <section style="padding:3rem 0;">
    <div class="page-content" style="font-family:'EB Garamond',serif;font-size:1.0625rem;line-height:1.78;">
      <?php if (have_posts()):
        while (have_posts()):
          the_post();
          the_content(); endwhile; endif; ?>
    </div>
  </section>
</div>
<?php get_footer(); ?>