<?php
/**
 * Template Name: Index Dossiers
 * Tangalt Magazine — page-dossiers.php
 * ----------------------------------------------------
 * Affiche la grille globale de tous les dossiers thématiques avec leurs couvertures stylisées.
 */

if (!defined('ABSPATH')) exit;
get_header();

// Récupérer tous les dossiers enregistrés
$dossiers = get_terms(array(
    'taxonomy'   => 'dossier_thematique',
    'hide_empty' => false,
    'orderby'    => 'count',
    'order'      => 'DESC'
));

$count_total = 0;
if (!is_wp_error($dossiers)) {
    foreach ($dossiers as $d) $count_total += $d->count;
}
?>

<style>
    .dossier-hero {
      background: linear-gradient(135deg,#1A1208,#2A1A08);
      padding: 6rem 0 4rem;
      position: relative;
      overflow: hidden;
      color: #FFFFFF;
    }
    .dossier-hero::after {
      content: '▽';
      position: absolute;
      right: 5%;
      top: 50%;
      transform: translateY(-50%);
      font-size: 20rem;
      color: rgba(255,117,24,.04);
      pointer-events: none;
      line-height: 1;
    }
    .dh-inner {
      max-width: 1280px;
      margin: 0 auto;
      padding: 0 2rem;
      position: relative;
      z-index: 2;
    }
    
    .dh-stats-row {
      display: flex;
      gap: 4rem;
      padding-top: 2.5rem;
      border-top: 1px solid rgba(255,255,255,.08);
      margin-top: 3rem;
      flex-wrap: wrap;
    }
    .d-stat-block { display: flex; flex-direction: column; }
    .d-stat-val { font-family:'EB Garamond',serif; font-size:2.8rem; font-weight:800; color:var(--flame); line-height:1; }
    .d-stat-lbl { font-family:'Fira Sans',sans-serif; font-size:.55rem; letter-spacing:.12em; text-transform:uppercase; color:rgba(255,255,255,.3); margin-top: 0.2rem;}

    .dossier-listing {
      background: #F7F3EF;
      padding: 5rem 2rem;
      min-height: 50vh;
    }
    .dossiers-grid {
      max-width: 1280px;
      margin: 0 auto;
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(360px, 1fr));
      gap: 1px;
      background: var(--border);
      border: 1px solid var(--border);
    }
    
    .dos-card {
      background: #FFFFFF;
      cursor: pointer;
      text-decoration: none;
      transition: all 0.2s ease;
      overflow: hidden;
      display: flex;
      flex-direction: column;
    }
    .dos-card:hover {
      background: #FBFBFB;
      box-shadow: 0 15px 40px rgba(0,0,0,0.05);
      z-index: 5;
      transform: translateY(-3px);
    }
    
    .dos-cover {
      height: 180px;
      position: relative;
      /* Générateur de gradients aléatoires élégants issus du design */
      background: linear-gradient(135deg, #0A1E12, #1A3020);
      display: flex;
      align-items: center;
      justify-content: center;
      border-bottom: 1px solid var(--border);
    }
    .dos-cover-num {
      font-family: 'EB Garamond', serif;
      font-size: 5rem;
      font-weight: 900;
      color: var(--flame);
      opacity: .12;
      letter-spacing: -0.05em;
    }
    .dos-cover-label {
      position: absolute;
      bottom: 1rem;
      left: 1.5rem;
      font-family: 'Fira Sans', sans-serif;
      font-size: .55rem;
      letter-spacing: .18em;
      text-transform: uppercase;
      color: var(--flame);
      font-weight: 600;
    }
    
    .dos-body {
      padding: 2rem;
      flex: 1;
      display: flex;
      flex-direction: column;
    }
    .dos-titre {
      font-family: 'EB Garamond', serif;
      font-size: 1.35rem;
      font-weight: 700;
      color: var(--cream);
      line-height: 1.2;
      margin-bottom: 0.8rem;
      transition: color 0.2s;
    }
    .dos-card:hover .dos-titre { color: var(--flame); }
    
    .dos-desc {
      font-family: 'EB Garamond', serif;
      font-size: 1.05rem;
      font-style: italic;
      line-height: 1.65;
      color: var(--ink-dim);
      margin-bottom: 1.5rem;
      flex: 1;
    }
    
    .dos-foot {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding-top: 1rem;
      border-top: 1px solid #F0EAE5;
      font-family: 'Fira Sans', sans-serif;
      font-size: .6rem;
      letter-spacing: 0.02em;
    }
    .dos-meta { color: var(--ink-faint); }
    .dos-nb { color: var(--flame); font-weight: 600; text-transform: uppercase;}

    /* NATIVE DARK MODE OVERRIDES */
    [data-theme="dark"] .dossier-listing {
      background: var(--bg);
    }
    [data-theme="dark"] .dossiers-grid {
      background: var(--border);
      border-color: var(--border);
    }
    [data-theme="dark"] .dos-card {
      background: var(--card);
    }
    [data-theme="dark"] .dos-card:hover {
      background: var(--surface);
    }
    [data-theme="dark"] .dos-titre {
      color: var(--ink);
    }
    [data-theme="dark"] .dos-desc {
      color: var(--ink-dim);
    }
    [data-theme="dark"] .dos-foot {
      border-top-color: var(--border-light);
    }
</style>

<header class="dossier-hero">
    <div class="dh-inner">
      <div style="font-family:'Fira Sans',sans-serif;font-size:.6rem;letter-spacing:.24em;text-transform:uppercase;color:var(--flame);display:flex;align-items:center;gap:.8rem;margin-bottom:1.5rem; font-weight: 600;">
          <span style="width:16px;height:1px;background:var(--flame);display:block;"></span>Travaux de fond
      </div>
      
      <h1 style="font-family:'EB Garamond',serif;font-size:clamp(3rem,7vw,6rem);font-weight:900;color:#fff;line-height:.9;margin-bottom:1rem; letter-spacing: -0.02em;">
          Dossiers<br><span style="color:var(--flame);">Thématiques</span>
      </h1>
      
      <div style="font-family:'EB Garamond',serif;font-size:1.3rem;font-style:italic;color:rgba(255,255,255,.5);max-width:640px;line-height:1.7;">
          Les grands travaux de recherche et d'analyse de la rédaction — enquêtes transversales, séries critiques et collections documentées.
      </div>
      
      <div class="dh-stats-row">
        <div class="d-stat-block"><span class="d-stat-val"><?php echo is_wp_error($dossiers) ? 0 : count($dossiers); ?></span><span class="d-stat-lbl">Collections</span></div>
        <div class="d-stat-block"><span class="d-stat-val"><?php echo esc_html($count_total); ?></span><span class="d-stat-lbl">Articles de Fond</span></div>
        <div class="d-stat-block"><span class="d-stat-val">2026</span><span class="d-stat-lbl">Mise à Jour</span></div>
      </div>
    </div>
</header>

<main class="dossier-listing">
    <?php if (!empty($dossiers) && !is_wp_error($dossiers)) : ?>
        <div class="dossiers-grid">
            <?php 
            $gradients = [
                'linear-gradient(135deg,#0A1E12,#1A3020)',
                'linear-gradient(135deg,#1A0A04,#2A1208)',
                'linear-gradient(135deg,#0A0418,#160830)',
                'linear-gradient(135deg,#1A1208,#2A2010)',
                'linear-gradient(135deg,#1A0808,#2A1010)'
            ];
            $i = 0;
            foreach ($dossiers as $d) : 
                $grad = $gradients[$i % count($gradients)];
                $i++;
            ?>
                <a href="<?php echo esc_url(get_term_link($d)); ?>" class="dos-card">
                    <div class="dos-cover" style="background: <?php echo $grad; ?>;">
                        <div class="dos-cover-num"><?php echo str_pad($i, 2, '0', STR_PAD_LEFT); ?></div>
                        <div class="dos-cover-label">Collection n°<?php echo $i; ?></div>
                    </div>
                    <div class="dos-body">
                        <h2 class="dos-titre"><?php echo esc_html($d->name); ?></h2>
                        <div class="dos-desc">
                            <?php echo esc_html($d->description ?: 'Enquête et articles constitutifs de ce grand travail de fond.'); ?>
                        </div>
                        <div class="dos-foot">
                            <span class="dos-meta">Direction Éditoriale</span>
                            <span class="dos-nb"><?php echo $d->count; ?> articles</span>
                        </div>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    <?php else : ?>
        <div style="text-align: center; max-width: 600px; margin: 0 auto; border: 1px dashed var(--border); padding: 4rem 2rem; background: #FFFFFF;">
            <p style="font-family:'EB Garamond',serif; font-style: italic; font-size: 1.1rem; color: var(--ink-dim);">Aucun dossier thématique n'est encore répertorié dans la base de données.</p>
            <p style="font-family:'Fira Sans',sans-serif; font-size: 0.7rem; color: var(--ink-faint); margin-top: 1rem; text-transform: uppercase;">AJOUTEZ DES TERMES DANS LA TAXONOMIE "DOSSIERS" POUR ALIMENTER CETTE GRILLE.</p>
        </div>
    <?php endif; ?>
</main>

<?php get_footer(); ?>
