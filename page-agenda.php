<?php
/* Template Name: Tangalt — Agenda */
if (!defined('ABSPATH')) exit;
get_header();
$events = new WP_Query(array('post_type'=>'evenement','posts_per_page'=>12,'meta_key'=>'ev_date_debut','orderby'=>'meta_value','order'=>'ASC'));
?>
<div style="max-width:1200px;margin:0 auto;padding:0 2rem;">
  <section style="padding:4rem 0;border-bottom:1px solid var(--border);">
    <div class="section-label"><?php echo tangalt_icon_geo('losange','var(--flame)',14); ?> Agenda culturel</div>
    <h1 style="font-family:'EB Garamond',serif;font-size:clamp(2.2rem,4vw,3.8rem);font-weight:800;margin:0.5rem 0;">Agenda</h1>
    <p style="font-family:'EB Garamond',serif;font-size:1.1rem;font-style:italic;color:var(--ink-dim);">Colloques, festivals, salons du livre et événements liés à la culture amazighe.</p>
  </section>
  <section style="padding:3rem 0;">
    <?php if ($events->have_posts()) : ?>
      <div style="display:flex;flex-direction:column;gap:2rem;">
        <?php while ($events->have_posts()) : $events->the_post();
            $ev_date = get_field('ev_date_debut') ?: get_the_date('Y-m-d');
            $ev_type = get_field('ev_type') ?: 'événement';
            $ev_lieu = get_field('ev_lieu') ?: '';
            $ev_ville = get_field('ev_ville') ?: '';
            $jour = date('d', strtotime($ev_date));
            $mois = date_i18n('M', strtotime($ev_date));
        ?>
          <div style="display:grid;grid-template-columns:70px 1fr;gap:1.5rem;border-bottom:1px solid var(--border-light);padding-bottom:2rem;align-items:start;">
            <div style="text-align:center;background:var(--surface);padding:0.8rem;">
              <div style="font-family:'EB Garamond',serif;font-size:2rem;font-weight:800;color:var(--flame);line-height:1;"><?php echo esc_html($jour); ?></div>
              <div style="font-family:'Fira Sans',sans-serif;font-size:0.55rem;text-transform:uppercase;color:var(--ink-faint);"><?php echo esc_html($mois); ?></div>
            </div>
            <div>
              <span style="font-family:'Fira Sans',sans-serif;font-size:0.52rem;letter-spacing:0.12em;text-transform:uppercase;color:var(--flame);"><?php echo esc_html($ev_type); ?></span>
              <h3 style="font-family:'EB Garamond',serif;font-size:1.3rem;font-weight:700;margin:0.3rem 0;"><a href="<?php the_permalink(); ?>" style="color:var(--ink);"><?php the_title(); ?></a></h3>
              <?php if ($ev_lieu || $ev_ville) : ?>
                <span style="font-family:'Fira Sans',sans-serif;font-size:0.58rem;color:var(--ink-faint);"><?php echo esc_html(trim("$ev_lieu, $ev_ville", ', ')); ?></span>
              <?php endif; ?>
              <p style="font-family:'EB Garamond',serif;font-size:0.95rem;color:var(--ink-dim);margin-top:0.5rem;"><?php echo esc_html(wp_trim_words(get_the_excerpt(), 20)); ?></p>
            </div>
          </div>
        <?php endwhile; wp_reset_postdata(); ?>
      </div>
    <?php else : ?>
      <p style="font-family:'EB Garamond',serif;color:var(--ink-dim);font-style:italic;text-align:center;padding:4rem 0;">Aucun événement à venir pour le moment.</p>
    <?php endif; ?>
  </section>
</div>
<?php get_footer(); ?>
