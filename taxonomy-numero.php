<?php
/**
 * Tangalt Magazine — taxonomy-numero.php
 * ----------------------------------------------------
 * Rendu de la PAGE NUMÉRO (Edition hebdomadaire) spécifiée dans design HTML.
 */

if (!defined('ABSPATH')) exit;
get_header();

$term = get_queried_object();
$num_val = preg_replace('/[^0-9]/', '', $term->slug);
$num_titre = $term ? $term->name : 'Édition';
$count = $term ? $term->count : 0;
$desc = $term ? $term->description : 'Cette édition rassemble les dernières analyses et créations de la rédaction.';
?>

<style>
    .numero-hero{
      background:linear-gradient(135deg,#1A1208, #2A1A08, #110C08);
      position:relative;
      overflow:hidden;
      color: #FFFFFF;
    }
    .numero-hero::before{
      content:'';
      position:absolute;
      inset:0;
      background:repeating-linear-gradient(30deg,transparent,transparent 20px,rgba(255,117,24,.03) 20px,rgba(255,117,24,.03) 21px);
    }
    .nh-watermark{
      position:absolute;
      right:5%;
      top:50%;
      transform:translateY(-50%);
      font-family:'EB Garamond',serif;
      font-size:clamp(10rem, 25vw, 22rem);
      font-weight:800;
      color:rgba(255,117,24,.05);
      line-height:1;
      pointer-events:none;
      letter-spacing:-.05em;
    }
    .nh-inner{
      max-width:1280px;
      margin:0 auto;
      padding:6rem 2rem 5rem;
      position:relative;
      z-index: 5;
    }
    .nh-surtitre{
      font-family:'Fira Sans',sans-serif;
      font-size:.58rem;
      letter-spacing:.24em;
      text-transform:uppercase;
      color:var(--flame);
      display:flex;
      align-items:center;
      gap:.7rem;
      margin-bottom:1.5rem;
      font-weight: 600;
    }
    .nh-surtitre::before{content:'';width:20px;height:1px;background:var(--flame);}
    
    .nh-titre{
      font-family:'EB Garamond',serif;
      font-size:clamp(3rem,7vw,7rem);
      font-weight:800;
      color:#fff;
      line-height:.85;
      margin-bottom:.5rem;
      letter-spacing:-.02em;
    }
    .nh-titre span{color:var(--flame);}
    
    .nh-date{
      font-family:'Fira Sans',sans-serif;
      font-size:.75rem;
      letter-spacing:.15em;
      text-transform:uppercase;
      color:rgba(255,255,255,.35);
      margin-bottom:3rem;
    }
    
    .nh-stats{
      display:flex;
      gap:4rem;
      padding-top:2rem;
      border-top:1px solid rgba(255,255,255,.08);
      flex-wrap: wrap;
    }
    .nhs{display:flex;flex-direction:column;}
    .nhs-n{font-family:'EB Garamond',serif;font-size:2.5rem;font-weight:700;color:var(--flame);line-height:1;}
    .nhs-l{font-family:'Fira Sans',sans-serif;font-size:.52rem;letter-spacing:.1em;text-transform:uppercase;color:rgba(255,255,255,.3); margin-top: 0.2rem;}

    .main-wrap {
      max-width: 1280px;
      margin: 0 auto;
      padding: 4rem 2rem 6rem;
    }

    .mot-editorial{
      background:#FFFFFF;
      border:1px solid var(--border);
      border-left:4px solid var(--flame);
      padding:2.5rem 3rem;
      margin-bottom:4rem;
      box-shadow: 0 5px 20px rgba(0,0,0,0.02);
    }
    .me-label{
      font-family:'Fira Sans',sans-serif;
      font-size:.58rem;
      letter-spacing:.18em;
      text-transform:uppercase;
      color:var(--flame);
      margin-bottom:1rem;
      font-weight: 600;
    }
    .me-text{
      font-family:'EB Garamond',serif;
      font-size:1.25rem;
      font-style:italic;
      line-height:1.8;
      color:var(--ink-dim);
    }
    .me-sig{
      font-family:'Fira Sans',sans-serif;
      font-size:.65rem;
      letter-spacing:.1em;
      text-transform:uppercase;
      color:var(--ink-faint);
      margin-top:1.2rem;
      display:flex;
      align-items:center;
      gap:.5rem;
    }
    .me-sig::before{content:'—';}

    .sec-title {
      display: flex;
      align-items: baseline;
      justify-content: space-between;
      margin-bottom: 1.5rem;
      border-bottom: 1px solid var(--border);
      padding-bottom: 0.8rem;
    }
    .sec-title h2 {
      font-family: 'EB Garamond', serif;
      font-size: 1.6rem;
      font-weight: 700;
      color: var(--cream);
    }
    .sec-title em {
      font-style: italic;
      color: var(--ink-faint);
      font-size: 1rem;
      margin-left: 0.6rem;
    }

    .sommaire-grid{
      display:grid;
      grid-template-columns:repeat(auto-fill,minmax(300px,1fr));
      gap:1px;
      background:var(--border);
      border:1px solid var(--border);
      margin-bottom:3rem;
    }
    
    .so-card{
      background:#FFFFFF;
      padding:2rem;
      text-decoration: none;
      transition:all 0.2s ease;
      display:flex;
      gap:1.2rem;
      align-items:start;
      min-height: 150px;
    }
    .so-card:hover{
      background:#FAFAFA;
      box-shadow: 0 10px 30px rgba(0,0,0,0.04);
      transform: translateY(-2px);
      z-index: 2;
    }
    .so-num{
      font-family:'EB Garamond',serif;
      font-size:2.2rem;
      font-weight:800;
      color:var(--flame);
      opacity:.2;
      line-height:1;
      flex-shrink:0;
      width:2rem;
      text-align:right;
      transition: opacity 0.2s;
    }
    .so-card:hover .so-num {
      opacity: 0.5;
    }
    
    .so-genre{
      display:flex;
      align-items:center;
      gap:.5rem;
      font-family:'Fira Sans',sans-serif;
      font-size:.55rem;
      letter-spacing:.12em;
      text-transform:uppercase;
      margin-bottom:.6rem;
      color: var(--tam-light);
      font-weight: 600;
    }
    .so-titre{
      font-family:'EB Garamond',serif;
      font-size:1.15rem;
      font-weight:700;
      color:var(--cream);
      line-height:1.2;
      margin-bottom:.5rem;
      transition:color 0.2s;
    }
    .so-card:hover .so-titre{color:var(--flame);}
    .so-auteur{
      font-family:'Fira Sans',sans-serif;
      font-size:.65rem;
      color:var(--ink-faint);
      letter-spacing: 0.02em;
    }
    
    .num-nav{
      display:flex;
      align-items:center;
      justify-content:space-between;
      background:var(--surface);
      border:1px solid var(--border);
      padding:1.2rem 1.8rem;
      margin-top:3rem;
    }
    .nn-btn{
      font-family:'Fira Sans',sans-serif;
      font-size:.65rem;
      letter-spacing:.1em;
      text-transform:uppercase;
      color:var(--ink-faint);
      text-decoration:none;
      display:flex;
      align-items:center;
      gap:.6rem;
      transition:color .15s;
      font-weight: 600;
    }
    .nn-btn:hover{color:var(--flame);}
    .nn-center{
      font-family:'EB Garamond',serif;
      font-size:1rem;
      color:var(--ink-faint);
      font-style: italic;
    }
</style>

<header class="numero-hero">
    <div class="nh-watermark"><?php echo esc_html($num_val ?: 'N°'); ?></div>
    <div class="nh-inner">
      <div class="nh-surtitre">Vol. III · Édition périodique</div>
      <h1 class="nh-titre"><?php echo esc_html($num_titre); ?></h1>
      <div class="nh-date">Publication <?php echo date_i18n('l d F Y'); ?></div>
      
      <div class="nh-stats">
        <div class="nhs"><span class="nhs-n"><?php echo esc_html($count); ?></span><span class="nhs-l">Sommaire Articles</span></div>
        <div class="nhs"><span class="nhs-n">≈<?php echo $count * 8; ?></span><span class="nhs-l">Min de lecture</span></div>
      </div>
    </div>
</header>

<main class="main-wrap">

    <?php if ($desc && $desc !== 'Cette édition rassemble les dernières analyses et créations de la rédaction.') : ?>
    <div class="mot-editorial">
      <div class="me-label">Mot de la rédaction</div>
      <div class="me-text"><?php echo esc_html($desc); ?></div>
      <div class="me-sig">Directeur de la revue</div>
    </div>
    <?php endif; ?>

    <div class="sec-title">
        <h2>Sommaire <em>— Architecture du numéro</em></h2>
    </div>

    <?php if (have_posts()) : ?>
        <div class="sommaire-grid">
            <?php 
            $i = 1;
            while (have_posts()) : the_post(); 
                $genres = get_the_terms(get_the_ID(), 'genre');
                $gen_name = $genres && !is_wp_error($genres) ? $genres[0]->name : 'Publication';
                $auteurs = get_the_terms(get_the_ID(), 'auteur_invite');
                $aut_name = $auteurs && !is_wp_error($auteurs) ? $auteurs[0]->name : get_the_author();
            ?>
                <a href="<?php the_permalink(); ?>" class="so-card">
                    <div class="so-num"><?php echo $i++; ?></div>
                    <div class="so-body">
                        <div class="so-genre">
                            <svg width="10" height="10" viewBox="0 0 44 44"><polygon points="22,4 40,22 22,40 4,22" fill="var(--tam-light)"/></svg>
                            <?php echo esc_html($gen_name); ?>
                        </div>
                        <h3 class="so-titre"><?php the_title(); ?></h3>
                        <div class="so-auteur"><?php echo esc_html($aut_name); ?> · <?php echo round(str_word_count(strip_tags(get_the_content())) / 200); ?> min</div>
                    </div>
                </a>
            <?php endwhile; ?>
        </div>
    <?php else : ?>
        <div style="padding: 5rem; text-align: center; border: 1px dashed var(--border); background: var(--surface);">
            <p style="font-family:'EB Garamond',serif; font-style: italic; color: var(--ink-dim);">Sommaire en cours d'assemblage.</p>
        </div>
    <?php endif; ?>

    <div class="num-nav">
      <a href="<?php echo esc_url(home_url('/numero/')); ?>" class="nn-btn">← Tous les numéros</a>
      <div class="nn-center">Vol. III · Numéro Archive</div>
      <span class="nn-btn" style="opacity:0.5;">Édition Suivante →</span>
    </div>

</main>

<?php get_footer(); ?>
