<?php
/**
 * Template Name: Single — Billet
 * ----------------------------------------------------
 * Implémentation HAUTE FIDÉLITÉ du design Billet (Design V2).
 * Structure minimaliste, centrée, sans sidebar, avec date géante.
 */

if (!defined('ABSPATH')) exit;
get_header();

if (have_posts()) : while (have_posts()) : the_post();
    $jour = get_the_date('d');
    $date_complete = get_the_date('l j F Y');
    $temps_lecture = tangalt_reading_time(get_the_content());
    $chapo = get_field('chapo');

    $author_id = get_the_author_meta('ID');
    $fn = get_the_author_meta('first_name');
    $ln = get_the_author_meta('last_name');
    $initials = (!empty($fn) ? $fn[0] : '') . (!empty($ln) ? $ln[0] : '');
    if (empty($initials)) {
        $display_name = get_the_author();
        $initials = !empty($display_name) ? mb_substr($display_name, 0, 2) : 'TG';
    }
?>

<style>
    /* ══════════ DESIGN SPEC BILLET V2 ══════════ */
    .billet-page {
      background: var(--bg);
      color: var(--ink);
    }
    .billet-wrap {
      max-width: 740px;
      margin: 0 auto;
      padding: 5rem 2rem 4rem;
    }
    .b-badge {
      display: inline-block;
      font-family: 'Fira Sans', sans-serif;
      font-size: .58rem;
      letter-spacing: .18em;
      text-transform: uppercase;
      color: var(--flame);
      border: 1px solid rgba(255, 117, 24, 0.3);
      padding: .25rem .9rem;
      margin-bottom: 1.2rem;
    }
    .billet-date-hero {
      font-family: 'EB Garamond', serif;
      font-size: clamp(5rem, 12vw, 8rem);
      font-weight: 800;
      color: var(--flame);
      opacity: .1;
      line-height: .9;
      letter-spacing: -.04em;
      margin-bottom: -1.5rem;
      display: block;
    }
    .billet-header-block {
      padding-bottom: 1.5rem;
      border-bottom: 1px solid var(--border);
      margin-bottom: 2rem;
      position: relative;
      z-index: 2;
    }
    .billet-titre {
      font-family: 'EB Garamond', serif;
      font-size: clamp(2rem, 3.5vw, 3rem);
      font-weight: 800;
      line-height: 1.1;
      color: var(--cream);
      margin-bottom: .7rem;
    }
    .billet-meta {
      display: flex;
      align-items: center;
      gap: .8rem;
      font-family: 'Fira Sans', sans-serif;
      font-size: .7rem;
      color: var(--ink-faint);
    }
    .billet-meta .dot {
      width: 4px;
      height: 4px;
      border-radius: 50%;
      background: var(--border);
    }
    .billet-body {
      font-family: 'EB Garamond', serif;
      font-size: 1.08rem;
      line-height: 1.82;
      color: var(--ink-dim);
      margin-bottom: 2.5rem;
    }
    .billet-body p {
      margin-bottom: 1.2rem;
    }
    .billet-body p:first-of-type {
      font-size: 1.22rem;
      color: var(--cream);
      font-weight: 500;
      line-height: 1.7;
    }
    .billet-tags {
      display: flex;
      flex-wrap: wrap;
      gap: .5rem;
      margin-top: 2.5rem;
      padding-top: 1.5rem;
      border-top: 1px solid var(--border-light);
    }
    .btag {
      font-family: 'Fira Sans', sans-serif;
      font-size: .58rem;
      letter-spacing: .1em;
      text-transform: uppercase;
      padding: .25rem .75rem;
      border: 1px solid var(--border);
      color: var(--ink-faint);
      transition: all .15s;
      background: transparent;
      text-decoration: none;
    }
    .btag:hover {
      border-color: var(--flame);
      color: var(--flame);
    }
    
    /* Byline explicit */
    .article-byline {
      margin-top: 3rem;
      display: flex;
      align-items: center;
      gap: .8rem;
      font-family: 'Fira Sans', sans-serif;
      font-size: .75rem;
    }
    .byline-initials {
      color: var(--flame);
      font-weight: 700;
      letter-spacing: .1em;
      text-decoration: none;
    }
    .byline-dash { color: var(--border); }
    .byline-date { color: var(--ink-faint); font-style: italic; }

    .sep-fin {
      text-align: center;
      margin: 3.5rem 0;
      color: var(--border);
      font-size: 1.2rem;
    }
    .sep-fin span { opacity: .5; }

    /* Footer Author bar conform v2 */
    .author-footer-bar {
      background: var(--surface);
      border: 1px solid var(--border);
      border-top: 2px solid var(--ember);
      padding: 1.3rem 1.6rem;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 1.5rem;
      margin-top: 2rem;
    }
    .af-left { display: flex; align-items: center; gap: .9rem; }
    .af-av {
      width: 42px; height: 42px; border-radius: 50%;
      background: linear-gradient(135deg, var(--flame), var(--ember));
      display: flex; align-items: center; justify-content: center; flex-shrink: 0;
      color: #fff; font-family: 'EB Garamond', serif; font-weight: 700; font-size: 1.1rem;
    }
    .af-name { font-family: 'Fira Sans', sans-serif; font-size: .85rem; font-weight: 600; color: var(--cream); margin: 0; }
    .af-role { font-family: 'Fira Sans', sans-serif; font-size: .62rem; color: var(--ink-faint); margin: 0; margin-top: 0.1rem; }
    
    .btn-row { display: flex; gap: .6rem; }
    .btn-s {
      font-family: 'Fira Sans', sans-serif; font-size: .58rem; letter-spacing: .14em;
      text-transform: uppercase; padding: .5rem 1rem; border: 1px solid var(--border);
      color: var(--ink-dim); background: transparent; cursor: pointer; transition: .15s;
    }
    .btn-s:hover { border-color: var(--flame); color: var(--flame); }
</style>

<article class="billet-page">
    <div class="billet-wrap">
        
        <header class="billet-header-block" style="margin-bottom: 2.5rem;">
            <!-- Genre Badge en HAUT -->
            <div style="display: flex; align-items: center; margin-bottom: 1.2rem;">
                <?php get_template_part('template-parts/components/component-badge-genre'); ?>
            </div>
            
            <!-- Surtitre faisant partie du Titre -->
            <?php get_template_part('template-parts/components/component-surtitre'); ?>
            
            <h1 class="billet-titre" style="margin-bottom: 0.8rem;"><?php the_title(); ?></h1>

            
            <!-- Étiquettes SOUS le titre -->
            <?php get_template_part('template-parts/components/component-etiquettes'); ?>

            <!-- Chapô optionnel -->
            <?php if ($chapo) : ?>
                <div class="article-chapo" style="font-family: 'EB Garamond', serif; font-size: 1.3rem; font-style: italic; line-height: 1.6; color: var(--ink-dim); margin: 1rem 0 2rem 0; width: 100%; text-align: left;">
                    <?php echo wp_kses_post($chapo); ?>
                </div>
            <?php endif; ?>



            <div class="billet-meta">
                <span><?php the_author(); ?></span>
                <span class="dot"></span>
                <span><?php echo esc_html(ucfirst($date_complete)); ?></span>
                <?php if ($temps_lecture) : ?>
                    <span class="dot"></span>
                    <span><?php echo esc_html($temps_lecture); ?> min</span>
                <?php endif; ?>
            </div>
        </header>

        <div class="billet-body">
            <?php the_content(); ?>
        </div>

        <!-- Utilisation du composant de clôture standard (comme Genre Critique) -->
        <div style="max-width: 740px; margin: 0 auto; width: 100%;">
            <?php get_template_part('template-parts/components/article-byline'); ?>
        </div>


        <!-- Footer Author Bar matching template v2 -->
        <footer class="author-footer-bar">
            <div class="af-left">
                <div class="af-av"><span><?php echo esc_html($initials); ?></span></div>
                <div>
                    <p class="af-name"><?php the_author(); ?></p>
                    <p class="af-role">Billet · Revue Tangalt</p>
                </div>
            </div>
            <div class="btn-row">
                <?php echo tangalt_pdf_button('btn-s', 'PDF', get_the_ID()); ?>
            </div>
        </footer>

    </div>
</article>

<?php 
endwhile; endif; 
get_footer();
