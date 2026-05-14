<?php
/**
 * Template Name: Tangalt — Archives
 * ----------------------------------------------------
 * Implémentation HAUTE FIDÉLITÉ de la page archives générale.
 * Affiche la liste complète des numéros (éditions périodiques).
 */

if (!defined('ABSPATH')) exit;
get_header();

$vol_actuel = tangalt_get_volume();
$numeros = get_terms(array(
    'taxonomy' => 'numero',
    'hide_empty' => false,
    'orderby' => 'slug',
    'order' => 'DESC'
));
?>

<style>
    .archives-hero {
      background: var(--surface);
      border-bottom: 1px solid var(--border);
      padding: 5rem 2rem 4rem;
      position: relative;
    }
    .archives-i {
      max-width: 1280px;
      margin: 0 auto;
    }
    .arch-badge {
      display: inline-flex;
      align-items: center;
      gap: .6rem;
      font-family: 'Fira Sans', sans-serif;
      font-size: .58rem;
      letter-spacing: .24em;
      text-transform: uppercase;
      color: var(--flame);
      margin-bottom: 1.5rem;
      font-weight: 600;
    }
    .arch-badge::before { content:''; width:16px; height:1px; background:var(--flame); }
    .arch-titre {
      font-family: 'EB Garamond', serif;
      font-size: clamp(2.5rem, 5vw, 4.5rem);
      font-weight: 800;
      color: var(--cream);
      line-height: .95;
      letter-spacing: -0.02em;
      margin-bottom: .8rem;
    }
    .arch-desc {
      font-family: 'EB Garamond', serif;
      font-size: 1.2rem;
      font-style: italic;
      color: var(--ink-dim);
      max-width: 640px;
      line-height: 1.7;
      margin-bottom: 2.5rem;
    }

    /* Navigation volume simple */
    .vol-nav {
      display: flex;
      gap: .5rem;
      flex-wrap: wrap;
    }
    .vol-btn {
      font-family: 'Fira Sans', sans-serif;
      font-size: .6rem;
      font-weight: 600;
      letter-spacing: .08em;
      text-transform: uppercase;
      padding: .5rem 1.2rem;
      border: 1px solid var(--border);
      background: #FFF;
      color: var(--ink-faint);
      cursor: pointer;
      transition: all 0.15s;
    }
    .vol-btn.active {
      background: var(--flame);
      color: #FFF;
      border-color: var(--flame);
    }
    
    .archives-main {
      max-width: 1280px;
      margin: 0 auto;
      padding: 4rem 2rem 6rem;
    }

    .arch-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
      gap: 1.5rem;
      margin-top: 2rem;
    }
    
    .num-card {
      background: #FFFFFF;
      border: 1px solid var(--border);
      padding: 2rem;
      display: flex;
      gap: 1.5rem;
      align-items: center;
      text-decoration: none;
      transition: all 0.2s ease;
      position: relative;
      overflow: hidden;
    }
    .num-card:hover {
      transform: translateY(-3px);
      box-shadow: 0 10px 30px rgba(0,0,0,0.03);
      border-color: rgba(255,117,24, 0.3);
    }
    .num-icon {
      width: 60px;
      height: 60px;
      background: var(--surface);
      border-radius: 50%;
      flex-shrink: 0;
      display: flex;
      align-items: center;
      justify-content: center;
      position: relative;
    }
    .num-circle {
      position: absolute;
      inset: 0;
      border: 2px solid var(--border);
      border-radius: 50%;
      border-top-color: var(--flame);
      transition: transform 0.3s;
    }
    .num-card:hover .num-circle { transform: rotate(180deg); }
    .num-val {
      font-family: 'EB Garamond', serif;
      font-size: 1.4rem;
      font-weight: 800;
      color: var(--cream);
      z-index: 2;
    }
    .num-body { flex: 1; }
    .num-vol {
      font-family: 'Fira Sans', sans-serif;
      font-size: .52rem;
      letter-spacing: .12em;
      text-transform: uppercase;
      color: var(--ink-faint);
      margin-bottom: .2rem;
    }
    .num-nom {
      font-family: 'EB Garamond', serif;
      font-size: 1.2rem;
      font-weight: 700;
      color: var(--cream);
      margin-bottom: .2rem;
      line-height: 1.2;
    }
    .num-card:hover .num-nom { color: var(--flame); }
    .num-stat {
      font-family: 'Fira Sans', sans-serif;
      font-size: .58rem;
      color: var(--ink-dim);
      display: flex;
      gap: 0.5rem;
      align-items: center;
    }
    .num-stat::before { content:''; width:4px; height:4px; border-radius:50%; background:var(--flame); }

    .empty-arch {
      padding: 4rem;
      border: 1px dashed var(--border);
      text-align: center;
      font-family: 'EB Garamond', serif;
      font-style: italic;
      color: var(--ink-dim);
    }
</style>

<header class="archives-hero">
    <div class="archives-i">
        <div class="arch-badge">Chronologie</div>
        <h1 class="arch-titre">Archives de la revue</h1>
        <p class="arch-desc">Retrouvez l'intégralité de nos éditions périodiques depuis le lancement de Tangalt en automne 2022. Des volumes assemblés semestriellement.</p>
        
        <div class="vol-nav">
            <?php for ($v = 1; $v <= $vol_actuel; $v++) : ?>
                <button class="vol-btn <?php echo ($v == $vol_actuel) ? 'active' : ''; ?>">Volume <?php echo $v; ?></button>
            <?php endfor; ?>
        </div>
    </div>
</header>

<main class="archives-main">
    
    <div style="display:flex; align-items:baseline; justify-content:space-between; margin-bottom:1.5rem; padding-bottom:0.8rem; border-bottom:1px solid var(--border);">
        <h2 style="font-family:'EB Garamond', serif; font-size:1.5rem; font-weight:700; color:var(--cream);">Toutes les éditions <em>(<?php echo count($numeros); ?>)</em></h2>
    </div>

    <?php if (!empty($numeros) && !is_wp_error($numeros)) : ?>
        <div class="arch-grid">
            <?php foreach ($numeros as $numero) : 
                $num_digit = preg_replace('/[^0-9]/', '', $numero->slug);
            ?>
                <a href="<?php echo get_term_link($numero); ?>" class="num-card">
                    <div class="num-icon">
                        <div class="num-circle"></div>
                        <span class="num-val"><?php echo esc_html($num_digit ?: '#'); ?></span>
                    </div>
                    <div class="num-body">
                        <div class="num-vol">Vol. III · Édition</div>
                        <h3 class="num-nom"><?php echo esc_html($numero->name); ?></h3>
                        <div class="num-stat"><?php echo esc_html($numero->count); ?> publications</div>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    <?php else : ?>
        <div class="empty-arch">
            <p>La bibliothèque des archives est en cours d'indexation.</p>
        </div>
    <?php endif; ?>

</main>

<?php get_footer(); ?>
