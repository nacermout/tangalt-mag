<?php
/**
 * Template Name: Single — Chronique
 * ----------------------------------------------------
 * Implémentation HAUTE FIDÉLITÉ du design Chronique (Design V2).
 * Layout double colonne avec barre latérale auteur, bandeau auteur
 * distinct, et lettrine intégrée.
 */

if (!defined('ABSPATH')) exit;
get_header();

if (have_posts()) : while (have_posts()) : the_post();
    // Numéro de la chronique (ACF ou fallback via tag/titre si nécessaire)
    $chrono_num = get_field('chronique_num') ?: '47'; 
    $jour = get_the_date('d');
    $mois_an = get_the_date('F Y');
    $chapo = get_field('chapo');

    $author_id = get_the_author_meta('ID');
    $fn = get_the_author_meta('first_name');
    $ln = get_the_author_meta('last_name');
    $initials = (!empty($fn) ? $fn[0] : '') . (!empty($ln) ? $ln[0] : '');
    if (empty($initials)) {
        $display_name = get_the_author();
        $initials = !empty($display_name) ? mb_substr($display_name, 0, 2) : 'TG';
    }
    $full_name = get_the_author();
?>

<style>
    /* ══════════ DESIGN SPEC CHRONIQUE V2 ══════════ */
    .chronique-page-layout {
      display: grid;
      grid-template-columns: 1fr 300px;
      max-width: 1280px;
      margin: 0 auto;
      gap: 0;
      min-height: 100vh;
      background-color: var(--surface);
    }

    .chronique-main {
      padding: 3.5rem 3rem 4rem;
      border-right: 1px solid var(--border);
      background: var(--bg);
    }
    
    .chrono-meta-top {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 2.2rem;
      padding: 1rem 0 1.4rem 0;
      border-bottom: 1px solid var(--border);
      position: relative;
      overflow: hidden;
    }

    .chrono-numero {
      font-family: 'EB Garamond', serif;
      font-size: 3.5rem;
      font-weight: 800;
      color: var(--flame);
      opacity: .15;
      line-height: 1;
    }
    .chrono-date-block { text-align: right; }
    .chrono-date-block .jour {
      font-family: 'EB Garamond', serif;
      font-size: 2.6rem;
      font-weight: 800;
      color: var(--ink);
      line-height: 1;
    }
    .chrono-date-block .mois-an {
      font-family: 'Fira Sans', sans-serif;
      font-size: .68rem;
      letter-spacing: .18em;
      text-transform: uppercase;
      color: var(--ink-dim);
    }


    .chrono-author-band {
      display: flex;
      align-items: center;
      gap: 1.2rem;
      background: var(--card);
      border: 1px solid var(--border);
      border-left: 4px solid var(--flame);
      padding: 1rem 1.4rem;
      margin-bottom: 2.5rem;
    }
    .chrono-av {
      width: 52px; height: 52px; border-radius: 50%; flex-shrink: 0;
      background: linear-gradient(135deg, var(--flame), var(--ember));
      display: flex; align-items: center; justify-content: center;
      color: #FFF; font-family: 'EB Garamond', serif; font-weight: 700; font-size: 1.2rem;
    }
    .chrono-author-name {
      font-family: 'EB Garamond', serif;
      font-size: 1.15rem;
      font-weight: 700;
      color: var(--cream);
      margin: 0;
      line-height: 1.2;
    }
    .chrono-author-role {
      font-family: 'Fira Sans', sans-serif;
      font-size: .62rem;
      letter-spacing: .1em;
      text-transform: uppercase;
      color: var(--ink-dim);
      margin-top: .2rem;
    }

    .c-badge {
      display: inline-block;
      font-family: 'Fira Sans', sans-serif;
      font-size: .56rem;
      letter-spacing: .18em;
      text-transform: uppercase;
      color: var(--flame);
      border: 1px solid rgba(255, 117, 24, 0.3);
      padding: .25rem .8rem;
      margin-bottom: 1.2rem;
    }

    .chrono-titre {
      font-family: 'EB Garamond', serif;
      font-size: clamp(1.9rem, 3.2vw, 3rem);
      font-weight: 800;
      line-height: 1.1;
      color: var(--cream);
      margin-bottom: 2rem;
    }


    .chrono-body {
      font-family: 'EB Garamond', serif;
      font-size: 1.0625rem;
      line-height: 1.82;
      color: var(--ink-dim);
    }
    .chrono-body p { margin-bottom: 1.2rem; }
    /* LA LETTRINE EXACTE DE LA SPEC V2 */
    .chrono-body p:first-of-type::first-letter {
      font-family: 'EB Garamond', serif;
      font-size: 4.2rem;
      font-weight: 800;
      line-height: .82;
      float: left;
      margin-right: .12em;
      margin-top: .08em;
      color: var(--flame);
    }

    .chrono-sig {
      margin-top: 3rem;
      padding-top: 1.5rem;
      border-top: 1px solid var(--border);
      display: flex;
      align-items: center;
      gap: .8rem;
    }
    .chrono-sig-name {
      font-family: 'EB Garamond', serif;
      font-size: 1.1rem;
      font-weight: 600;
      color: var(--flame);
    }
    .chrono-sig-date {
      font-family: 'Fira Sans', sans-serif;
      font-size: .65rem;
      color: var(--ink-faint);
      letter-spacing: .05em;
    }

    .c-byline {
      display: flex; align-items: center; gap: .8rem;
      margin-top: 3rem; font-family: 'Fira Sans', sans-serif; font-size: .7rem;
    }
    .c-byline .initials { color: var(--cream); font-weight: 700; letter-spacing: .1em; text-decoration: none; }
    .c-byline .dash { color: var(--border); }
    .c-byline .date { color: var(--ink-faint); }

    .c-sep {
      text-align: center; margin: 3.5rem 0; color: var(--border); opacity: .5; font-size: 1.2rem;
    }

    /* Global Sidebar Reuse */
    .chrono-sidebar {
      padding: 1.2rem 1.5rem;
      height: auto;
    }




    @media(max-width:900px) {
      .chronique-page-layout { grid-template-columns: 1fr; }
      .chronique-main { border-right: none; padding: 3rem 2rem; }
      .chrono-sidebar { position: static; border-top: 1px solid var(--border); }
    }
</style>

<div class="chronique-page-layout">
    
    <main class="chronique-main">
        
        <!-- Block meta supérieur avec filigrane GÉANT edge-to-edge -->
        <div class="chrono-meta-top">
            <!-- Le Filigrane Impérial Traversant -->
            <span style="position: absolute; font-family: 'EB Garamond', serif; font-weight: 800; font-size: 10rem; font-style: italic; color: var(--flame); opacity: 0.04; white-space: nowrap; pointer-events: none; z-index: 0; top: 50%; left: 50%; transform: translate(-50%, -50%); letter-spacing: -0.02em;">Chronique</span>

            <!-- Numéro (z-index 1 pour être devant) -->
            <div class="chrono-numero" style="position: relative; z-index: 1;">N°<?php echo esc_html(sprintf('%02d', $chrono_num)); ?></div>
            
            <!-- Badge Centré (z-index 1) -->
            <div style="position: relative; z-index: 1; padding: 0 1rem;">
                <?php get_template_part('template-parts/components/component-badge-genre'); ?>
            </div>

            <!-- Date (z-index 1) -->
            <div class="chrono-date-block" style="position: relative; z-index: 1;">
                <div class="jour"><?php echo esc_html($jour); ?></div>
                <div class="mois-an"><?php echo esc_html(ucfirst($mois_an)); ?></div>
            </div>
        </div>


        <!-- Ligne Surtitre seule (Badge déplacé au-dessus) -->
        <div style="margin-bottom: 0.8rem;">
            <?php get_template_part('template-parts/components/component-surtitre'); ?>
        </div>


        <h1 class="chrono-titre" style="margin-bottom: 1rem;"><?php the_title(); ?></h1>

        <!-- Placement des Étiquettes SOUS LE TITRE -->
        <div style="margin-bottom: 2rem;">
            <?php get_template_part('template-parts/components/component-etiquettes'); ?>
        </div>

        <!-- Chapô optionnel -->
        <?php if ($chapo) : ?>
            <div class="article-chapo" style="font-family: 'EB Garamond', serif; font-size: 1.3rem; font-style: italic; line-height: 1.6; color: var(--ink-dim); margin: 0.5rem 0 2.5rem 0; max-width: 780px;">
                <?php echo wp_kses_post($chapo); ?>
            </div>
        <?php endif; ?>

        <!-- Corps article avec lettrine en CSS -->

        <article class="chrono-body">
            <?php the_content(); ?>
        </article>

        <!-- Utilisation du composant de clôture standard (comme Genre Critique) -->
        <?php get_template_part('template-parts/components/article-byline'); ?>


        <!-- Barre d'action Author Bar v2 simple -->
        <div style="margin-top: 2rem; display: flex; justify-content: flex-start;">
            <?php echo tangalt_pdf_button('primary', 'Télécharger en PDF', get_the_ID()); ?>
        </div>

    </main>

    <!-- Barre latérale Auteur standardisée compatible via template-part -->
    <aside class="chrono-sidebar">
        <?php get_template_part('template-parts/singles/portrait-sidebar'); ?>
    </aside>

</div>

<?php 
endwhile; endif; 
get_footer();
