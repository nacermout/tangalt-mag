<?php
/* Template Name: Tangalt — À propos */
if (!defined('ABSPATH')) exit;
get_header();
?>
<div style="max-width:1000px;margin:0 auto;padding:0 2rem;">
  <section style="padding:4rem 0;border-bottom:1px solid var(--border);">
    <div class="section-label"><?php echo tangalt_icon_geo('losange','var(--flame)',14); ?> À propos</div>
    <h1 style="font-family:'EB Garamond',serif;font-size:clamp(2.2rem,4vw,3.8rem);font-weight:800;margin:0.5rem 0;">La revue</h1>
    <p style="font-family:'EB Garamond',serif;font-size:1.15rem;font-style:italic;color:var(--ink-dim);max-width:700px;margin-top:0.8rem;">Tangalt est une revue hebdomadaire de littérature amazighe fondée en octobre 2022, publiée depuis Montréal.</p>
  </section>

  <!-- Mission -->
  <section style="padding:3rem 0;border-bottom:1px solid var(--border);">
    <h2 class="section-title">Notre mission</h2>
    <div style="font-family:'EB Garamond',serif;font-size:1.0625rem;line-height:1.78;color:var(--ink);margin-top:1rem;">
      <?php if (have_posts()) : while (have_posts()) : the_post(); the_content(); endwhile; endif; ?>
    </div>
  </section>

  <!-- Chronologie -->
  <section style="padding:3rem 0;border-bottom:1px solid var(--border);">
    <h2 style="font-family:'Fira Sans',sans-serif;font-size:0.65rem;letter-spacing:0.18em;text-transform:uppercase;color:var(--flame);margin-bottom:2rem;">Chronologie</h2>
    <div style="display:flex;flex-direction:column;gap:1.5rem;border-left:1px solid var(--border);padding-left:1.5rem;">
      <?php
      $chrono = array(
          array('Octobre 2022','Fondation de Tangalt Magazine à Montréal'),
          array('Janvier 2023','Lancement du site web et première édition en ligne'),
          array('2024','Enrichissement du répertoire des auteurs et des variantes'),
          array('2025','Vol. 3 — Ouverture des sections Québec et Afrique du Nord'),
      );
      foreach ($chrono as $c) :
      ?>
        <div>
          <div style="font-family:'Fira Sans',sans-serif;font-size:0.58rem;font-weight:600;color:var(--flame);text-transform:uppercase;"><?php echo esc_html($c[0]); ?></div>
          <div style="font-family:'EB Garamond',serif;font-size:1.05rem;color:var(--ink);margin-top:0.2rem;"><?php echo esc_html($c[1]); ?></div>
        </div>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- Stats rapides -->
  <section style="padding:3rem 0;">
    <div style="display:flex;gap:3rem;flex-wrap:wrap;justify-content:center;">
      <div style="text-align:center;"><div style="font-family:'EB Garamond',serif;font-size:2.5rem;font-weight:800;color:var(--flame);">Vol. <?php echo esc_html(tangalt_get_volume()); ?></div><div style="font-family:'Fira Sans',sans-serif;font-size:0.55rem;text-transform:uppercase;color:var(--ink-faint);">Volume actuel</div></div>
      <div style="text-align:center;"><div style="font-family:'EB Garamond',serif;font-size:2.5rem;font-weight:800;color:var(--flame);">N° <?php echo esc_html(tangalt_get_numero()); ?></div><div style="font-family:'Fira Sans',sans-serif;font-size:0.55rem;text-transform:uppercase;color:var(--ink-faint);">Numéro actuel</div></div>
      <div style="text-align:center;"><div style="font-family:'EB Garamond',serif;font-size:2.5rem;font-weight:800;color:var(--flame);"><?php $c = wp_count_posts(); echo esc_html($c->publish); ?></div><div style="font-family:'Fira Sans',sans-serif;font-size:0.55rem;text-transform:uppercase;color:var(--ink-faint);">Articles publiés</div></div>
    </div>
  </section>
</div>
<?php get_footer(); ?>
