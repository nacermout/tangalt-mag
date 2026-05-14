<?php
/**
 * Tangalt Magazine — taxonomy.php (MODÈLE LUXURY V4)
 * ----------------------------------------------------
 * Rendu EXACT du design collection DARK HERO fourni par le client.
 * Conforme aux standards esthétiques premium de la revue.
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();

$term = get_queried_object();
$term_name = $term ? $term->name : 'Archive';
$term_desc = $term ? $term->description : 'Collection éditoriale.';
$taxonomy = $term ? get_taxonomy($term->taxonomy) : null;
$taxonomy_label = $taxonomy ? $taxonomy->labels->singular_name : 'Collection';

// Calcul des Stats dynamiques pour le design
$post_count = $term ? $term->count : 0;

// Déterminer l'icône de glyphe à afficher en fond selon le genre ou taxonomie
$glyph = 'ⵣ';
if ($term && isset($term->slug)) {
    if (in_array($term->slug, ['chanson', 'chanson-amazighe'])) $glyph = '♪';
    if (in_array($term->slug, ['theatre', 'theatre-amazigh'])) $glyph = '🎭';
}
?>

<style>
    /* DYNAMISER LE DESIGN PRESCIT PAR LE CLIENT */
    .luxury-hero {
      background: linear-gradient(135deg, #2A1E08 0%, #1A1208 50%, #0E0A04 100%);
      position: relative;
      overflow: hidden;
      color: #FFFFFF;
    }
    
    /* Motif zellige amazigh authentique spec client */
    .luxury-hero::before {
      content: '';
      position: absolute;
      inset: 0;
      background:
        repeating-linear-gradient(60deg, transparent, transparent 24px, rgba(200,160,82,.04) 24px, rgba(200,160,82,.04) 25px),
        repeating-linear-gradient(-60deg, transparent, transparent 24px, rgba(200,160,82,.04) 24px, rgba(200,160,82,.04) 25px),
        repeating-linear-gradient(0deg, transparent, transparent 24px, rgba(200,160,82,.03) 24px, rgba(200,160,82,.03) 25px);
    }
    
    /* Glyphe flottant identifié dans design */
    .luxury-hero::after {
      content: '<?php echo esc_attr($glyph); ?>';
      position: absolute;
      right: 5%;
      top: 50%;
      transform: translateY(-50%);
      font-size: clamp(12rem, 18vw, 22rem);
      color: rgba(200,160,82,.04);
      line-height: 1;
      font-family: sans-serif;
      pointer-events: none;
    }

    .hero-inner-lux {
      max-width: 1280px;
      margin: 0 auto;
      padding: 3.5rem 2rem 2.2rem;
      position: relative;
      z-index: 2;
    }

    .lux-badge {
      display: inline-flex;
      align-items: center;
      gap: .6rem;
      font-family: 'Fira Sans', sans-serif;
      font-size: 0.82rem;
      letter-spacing: 0.24em;
      text-transform: uppercase;
      color: #C8A052; /* var(--tam-light) */
      border: 1px solid rgba(200, 160, 82, 0.45);
      padding: 0.5rem 1.5rem;
      margin-bottom: 1rem;
      font-weight: 700;
      background: rgba(0,0,0,0.2);
    }
    .lux-badge::before {
      content: '';
      width: 18px;
      height: 1px;
      background: #C8A052;
    }

    .lux-titre {
      font-family: 'EB Garamond', serif;
      font-size: clamp(2.8rem, 6vw, 5rem);
      font-weight: 800;
      line-height: .95;
      color: #FFFFFF;
      margin-bottom: .6rem;
      letter-spacing: -.02em;
    }
    .lux-titre em {
      color: #C8A052;
      font-style: normal;
      display: block;
      font-weight: 400;
      font-size: 0.7em;
      margin-top: 0.5rem;
      letter-spacing: 0.02em;
    }

    .lux-desc {
      font-family: 'EB Garamond', serif;
      font-size: 1.2rem;
      font-style: italic;
      color: rgba(255, 255, 255, 0.5);
      max-width: 680px;
      line-height: 1.7;
      margin: 1rem 0 1.8rem;
    }


    .lux-stats {
      display: flex;
      gap: 3rem;
      flex-wrap: wrap;
      padding-top: 2.2rem;
      border-top: 1px solid rgba(200, 160, 82, .15);
    }
    
    .lux-stat-item {
      display: flex;
      flex-direction: column;
    }
    .lux-stat-num {
      font-family: 'EB Garamond', serif;
      font-size: 3rem;
      font-weight: 700;
      color: #C8A052;
      line-height: 1;
    }
    .lux-stat-label {
      font-family: 'Fira Sans', sans-serif;
      font-size: .58rem;
      letter-spacing: .14em;
      text-transform: uppercase;
      color: rgba(255, 255, 255, .3);
      margin-top: .3rem;
    }

    .collection-body {
      background-color: #F7F3EF; /* var(--bg) */
      min-height: 40vh;
      padding: 4rem 2rem;
    }

    .grid-lux {
      max-width: 1280px;
      margin: 0 auto;
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
      gap: 3rem 2rem;
    }
    
    .lux-empty {
      max-width: 1280px;
      margin: 0 auto;
      border: 1px solid #D5C9BC;
      background: #EFE7DC;
      padding: 6rem 2rem;
      text-align: center;
    }

    /* NATIVE DARK MODE OVERRIDES */
    [data-theme="dark"] .collection-body {
      background-color: var(--bg);
    }
    [data-theme="dark"] .lux-empty {
      background: var(--surface);
      border-color: var(--border);
    }
</style>

<!-- Section HERO Luxueux Spec design/_design -->
<section class="luxury-hero">
  <div class="hero-inner-lux">
    
    <div class="lux-badge"><?php echo esc_html($taxonomy_label); ?></div>
    
    <h1 class="lux-titre">
      <?php echo esc_html($term_name); ?>
    </h1>
    
    <p class="lux-desc">
        <?php echo esc_html($term_desc ?: 'Naviguez à travers les archives de notre collection dédiée à la vitalité littéraire et culturelle.'); ?>
    </p>
    
    <div class="lux-stats">
      <div class="lux-stat-item">
        <span class="lux-stat-num"><?php echo esc_html($post_count); ?></span>
        <span class="lux-stat-label">Articles publiés</span>
      </div>
      <div class="lux-stat-item">
        <span class="lux-stat-num">2026</span>
        <span class="lux-stat-label">Dernière mise à jour</span>
      </div>
    </div>
    
  </div>
</section>

<!-- Section Body Collection -->
<main class="collection-body">
    
    <?php if (have_posts()) : ?>
        <div class="grid-lux">
            <?php 
            while (have_posts()) : the_post(); 
                get_template_part('template-parts/cards/card-article'); 
            endwhile; 
            ?>
        </div>
        
        <nav style="margin-top: 5rem; display: flex; justify-content: center;">
            <?php the_posts_pagination(array('mid_size' => 2, 'prev_text' => '&larr;', 'next_text' => '&rarr;')); ?>
        </nav>
        
    <?php else : ?>
        <!-- Mode Valide Même si Vide comme prescrit -->
        <div class="lux-empty">
            <h3 style="font-family: 'EB Garamond', serif; font-size: 1.8rem; color: #6B5744; font-weight: 600;">
                Cette collection est structurellement active.
            </h3>
            <p style="font-family: 'Fira Sans', sans-serif; font-size: 0.7rem; text-transform: uppercase; letter-spacing: 0.1em; color: #A8917E; margin-top: 0.8rem;">
                Aucun article n'est actuellement relié à ce terme.
            </p>
        </div>
    <?php endif; ?>

</main>

<?php get_footer(); ?>
