<?php
/**
 * Tangalt Magazine — taxonomy-dossier_thematique.php
 * ----------------------------------------------------
 * Rendu de la vue détaillée d'UN DOSSIER thématique.
 */

if (!defined('ABSPATH')) exit;
get_header();

$term = get_queried_object();
$titre = $term ? $term->name : 'Dossier';
$count = $term ? $term->count : 0;
$desc = $term ? $term->description : 'Un grand travail de fond publié dans la revue Tangalt.';
?>

<style>
    .dossier-hero{
      background:linear-gradient(135deg,#1A1208, #2A1A08);
      padding:6rem 0 4rem;
      position:relative;
      overflow:hidden;
      color: #FFFFFF;
    }
    .dossier-hero::after{
      content:'▽';
      position:absolute;
      right:5%;
      top:50%;
      transform:translateY(-50%);
      font-size: clamp(10rem, 22vw, 20rem);
      color:rgba(255,117,24,.04);
      pointer-events:none;
      line-height: 1;
    }
    .dh-inner{
      max-width:1280px;
      margin:0 auto;
      padding:0 2rem;
      position:relative;
      z-index: 2;
    }
    
    .dh-surtitre {
      font-family:'Fira Sans',sans-serif;
      font-size:.58rem;
      letter-spacing:.22em;
      text-transform:uppercase;
      color:var(--flame);
      display:flex;
      align-items:center;
      gap:.8rem;
      margin-bottom:1.5rem;
      font-weight: 600;
    }
    .dh-surtitre::before {
      content: ''; width: 16px; height: 1px; background: var(--flame);
    }
    
    .dh-titre {
      font-family:'EB Garamond',serif;
      font-size:clamp(2.5rem,6vw,5rem);
      font-weight:800;
      color:#fff;
      line-height:.95;
      margin-bottom:1.5rem;
      max-width: 900px;
      letter-spacing: -0.02em;
    }
    .dh-titre span {
      color:var(--flame);
      display: block;
    }
    
    .dh-desc {
      font-family:'EB Garamond',serif;
      font-size:1.3rem;
      font-style:italic;
      color:rgba(255,255,255,.5);
      max-width:700px;
      line-height:1.7;
      margin-bottom:3rem;
    }
    
    .dh-stats {
      display:flex;
      gap:4rem;
      padding-top:2rem;
      border-top:1px solid rgba(255,255,255,.1);
    }
    .dstat-n {
      font-family:'EB Garamond',serif;
      font-size:2.5rem;
      font-weight:700;
      color:var(--flame);
      line-height:1;
    }
    .dstat-l {
      font-family:'Fira Sans',sans-serif;
      font-size:.52rem;
      letter-spacing:.12em;
      text-transform:uppercase;
      color:rgba(255,255,255,.3);
      margin-top: 0.2rem;
    }
    
    .collection-grid {
      max-width: 1280px;
      margin: 0 auto;
      padding: 5rem 2rem;
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
      gap: 3rem 2rem;
    }
</style>

<div class="dossier-hero">
    <div class="dh-inner">
        <div class="dh-surtitre">Travaux de fond & Dossier</div>
        <h1 class="dh-titre">
            <span>Collection</span>
            <?php echo esc_html($titre); ?>
        </h1>
        <div class="dh-desc"><?php echo esc_html($desc); ?></div>
        
        <div class="dh-stats">
            <div style="display:flex;flex-direction:column;">
                <span class="dstat-n"><?php echo esc_html($count); ?></span>
                <span class="dstat-l">Articles de fond</span>
            </div>
            <div style="display:flex;flex-direction:column;">
                <span class="dstat-n">2026</span>
                <span class="dstat-l">Dernière publication</span>
            </div>
        </div>
    </div>
</div>

<main style="background: #F7F3EF; min-height: 50vh;">
    <?php if (have_posts()) : ?>
        <div class="collection-grid">
            <?php while (have_posts()) : the_post(); ?>
                <?php get_template_part('template-parts/cards/card-article'); ?>
            <?php endwhile; ?>
        </div>
    <?php else : ?>
        <div style="max-width: 1280px; margin: 0 auto; padding: 8rem 2rem; text-align: center;">
            <p style="font-family: 'EB Garamond', serif; font-size: 1.5rem; font-style: italic; color: var(--ink-faint);">Ce dossier thématique est en cours de constitution.</p>
        </div>
    <?php endif; ?>
</main>

<?php get_footer(); ?>
