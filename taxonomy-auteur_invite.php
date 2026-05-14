<?php
/**
 * Tangalt Magazine — taxonomy-auteur_invite.php
 * ----------------------------------------------------
 * Rendu du PROFIL AUTEUR / CONTRIBUTEUR conformément aux spécifications design.
 */

if (!defined('ABSPATH')) exit;

get_header();

$term = get_queried_object();
$nom_auteur = $term ? $term->name : 'Auteur';
$description = $term ? $term->description : 'Contributeur régulier de la revue Tangalt.';
$count = $term ? $term->count : 0;

// Récupérer les initiales pour l'avatar par défaut
$words = explode(" ", $nom_auteur);
$initials = "";
foreach ($words as $w) {
    $initials .= mb_strtoupper(mb_substr($w, 0, 1));
    if (strlen($initials) >= 2) break;
}
?>

<style>
    /* -- SPEC PROFIL AUTEUR -- */
    .profil-hero{
      background:linear-gradient(135deg,#1A1208 0%,#2A1A08 70%,#110C08 100%);
      padding:5rem 0 0;
      position:relative;
      overflow:hidden;
      color: #FFFFFF;
    }
    .profil-hero::before{
      content:'';position:absolute;inset:0;
      background:repeating-linear-gradient(45deg,transparent,transparent 24px,rgba(200,160,82,.03) 24px,rgba(200,160,82,.03) 25px);
    }
    .ph-inner{max-width:1280px;margin:0 auto;padding:0 2rem;position:relative;}
    .ph-grid{display:grid;grid-template-columns:200px 1fr;gap:4rem;align-items:end;padding-bottom:4rem;}
    
    .ph-portrait{
      width:200px;
      height:260px;
      background: linear-gradient(160deg, #231608, #1C1208);
      border: 1px solid rgba(200, 160, 82, 0.2);
      display:flex;
      align-items:center;
      justify-content:center;
      position:relative;
      box-shadow: 0 20px 50px rgba(0,0,0,0.4);
    }
    .ph-portrait::after{
      content:'';position:absolute;bottom:0;right:0;width:60px;height:60px;
      background:repeating-linear-gradient(45deg,transparent,transparent 4px,rgba(200,160,82,.08) 4px,rgba(200,160,82,.08) 5px);
    }
    
    .ph-badge{
      font-family:'Fira Sans',sans-serif;
      font-size:.58rem;
      letter-spacing:.22em;
      text-transform:uppercase;
      color:var(--tam-light);
      margin-bottom:1rem;
      display:flex;
      align-items:center;
      gap:.6rem;
    }
    .ph-badge::before{content:'';width:15px;height:1px;background:var(--tam-light);}
    
    .ph-nom{
      font-family:'EB Garamond',serif;
      font-size:clamp(2.5rem,5vw,4.5rem);
      font-weight:800;
      line-height:.9;
      color:#FFFFFF;
      margin-bottom:.5rem;
      letter-spacing: -0.02em;
    }
    .ph-role{
      font-family:'Fira Sans',sans-serif;
      font-size:.7rem;
      letter-spacing:.12em;
      text-transform:uppercase;
      color:rgba(255,255,255,.4);
      margin-bottom:1.8rem;
    }
    
    .ph-stats{
      display:flex;
      gap:3.5rem;
      padding-top:1.8rem;
      border-top:1px solid rgba(255,255,255,.08);
    }
    .ps{display:flex;flex-direction:column;}
    .ps-n{font-family:'EB Garamond',serif;font-size:2.2rem;font-weight:700;color:var(--tam-light);line-height:1;}
    .ps-l{font-family:'Fira Sans',sans-serif;font-size:.55rem;letter-spacing:.12em;text-transform:uppercase;color:rgba(255,255,255,.3);margin-top:.2rem;}

    .profil-tabs{
      background:var(--surface);
      border-bottom:2px solid var(--border);
    }
    .profil-tabs-i{max-width:1280px;margin:0 auto;padding:0 2rem;display:flex;}
    .ptab{
      font-family:'Fira Sans',sans-serif;
      font-size:.65rem;
      letter-spacing:.12em;
      text-transform:uppercase;
      color:var(--ink-faint);
      background:none;
      border:none;
      padding:1.2rem 1.8rem;
      font-weight: 600;
      border-bottom:2px solid transparent;
      margin-bottom:-2px;
      cursor: default;
    }
    .ptab.active{
      color:var(--tam);
      border-bottom-color:var(--tam-light);
    }

    .bio-layout{
      display:grid;
      grid-template-columns:1fr 320px;
      gap:4rem;
      margin-top:3.5rem;
      margin-bottom: 4rem;
    }
    .bio-text p{
      font-family:'EB Garamond',serif;
      font-size:1.25rem;
      line-height:1.75;
      color:var(--ink-dim);
      margin-bottom:1.2rem;
    }
    .bio-fiche{
      background:var(--bg);
      border:1px solid var(--border);
      padding:1.8rem;
      margin-bottom:1.5rem;
      box-shadow: 0 2px 10px rgba(0,0,0,0.02);
    }
    .bf-label{
      font-family:'Fira Sans',sans-serif;
      font-size:.55rem;
      letter-spacing:.16em;
      text-transform:uppercase;
      color:var(--ink-faint);
      margin-bottom:.5rem;
    }
    .bf-val{
      font-family:'EB Garamond',serif;
      font-size:1.1rem;
      color:var(--cream);
      font-weight: 500;
    }
    
    .sec-div {
      display:flex;
      align-items:center;
      gap:1rem;
      margin:3rem 0 1.5rem;
    }
    .sec-div h3 {
      font-family:'Fira Sans',sans-serif;
      font-size:.65rem;
      letter-spacing:.2em;
      text-transform:uppercase;
      color:var(--ink-faint);
      white-space:nowrap;
    }
    .sec-div::after{content:'';flex:1;height:1px;background:var(--border);}

    /* Grille d'articles simplifiée conforme spec design */
    .auteur-articles{
      display:grid;
      grid-template-columns:repeat(auto-fill,minmax(280px,1fr));
      gap:1px;
      background:var(--border);
      border:1px solid var(--border);
      margin-bottom: 5rem;
    }
    .aa{
      background:#FFFFFF;
      padding:1.8rem;
      text-decoration: none;
      transition:all 0.2s ease;
      display:flex;
      flex-direction:column;
      min-height: 180px;
    }
    .aa:hover{
      background:#FBFBFB;
      transform: translateY(-2px);
      box-shadow: 0 10px 30px rgba(0,0,0,0.04);
      z-index: 2;
    }
    .aa-genre{
      display:flex;
      align-items:center;
      gap:.5rem;
      font-family:'Fira Sans',sans-serif;
      font-size:.55rem;
      letter-spacing:.12em;
      text-transform:uppercase;
      margin-bottom:.8rem;
      color: var(--tam-light);
      font-weight: 600;
    }
    .aa-titre{
      font-family:'EB Garamond',serif;
      font-size:1.25rem;
      font-weight:700;
      color:var(--cream);
      line-height:1.2;
      margin-bottom:.5rem;
      flex:1;
      transition:color 0.2s;
    }
    .aa:hover .aa-titre{color:var(--tam-light);}
    .aa-date{
      font-family:'Fira Sans',sans-serif;
      font-size:.55rem;
      color:var(--ink-faint);
      margin-top:auto;
      padding-top:.8rem;
      border-top:1px solid #F0EAE5;
    }

    @media(max-width:900px){
      .ph-grid, .bio-layout{grid-template-columns:1fr; gap: 2rem;}
      .ph-portrait{margin: 0 auto;}
      .ph-nom, .ph-role, .ph-badge, .ph-stats{text-align: center; justify-content: center;}
    }
</style>

<div class="profil-hero">
  <div class="ph-inner">
    <div class="ph-grid">
      <!-- Portrait placeholder SVG stylized -->
      <div class="ph-portrait">
        <svg width="90" height="90" viewBox="0 0 52 52">
          <polygon points="26,4 48,26 26,48 4,26" fill="rgba(200,160,82,0.15)" stroke="var(--tam-light)" stroke-width="1"/>
          <text x="26" y="31" text-anchor="middle" font-family="EB Garamond,serif" font-size="18" font-weight="700" fill="var(--tam-light)"><?php echo esc_html($initials); ?></text>
        </svg>
      </div>
      
      <div>
        <div class="ph-badge">Plume de Tangalt</div>
        <h1 class="ph-nom"><?php echo esc_html($nom_auteur); ?></h1>
        <div class="ph-role">Contributeur littéraire & Auteur</div>
        
        <div class="ph-stats">
          <div class="ps">
              <span class="ps-n"><?php echo esc_html($count); ?></span>
              <span class="ps-l">Articles publiés</span>
          </div>
          <div class="ps">
              <span class="ps-n">2026</span>
              <span class="ps-l">Dernière contribution</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="profil-tabs">
  <div class="profil-tabs-i">
    <div class="ptab active">Biographie & Profil</div>
  </div>
</div>

<main style="max-width: 1280px; margin: 0 auto; padding: 0 2rem;">
    
    <div class="bio-layout">
        <div class="bio-text">
            <?php if ($description) : ?>
                <p><?php echo nl2br(esc_html($description)); ?></p>
            <?php else : ?>
                <p style="font-style: italic; opacity: 0.6;">Biographie de l'auteur en cours de mise à jour.</p>
            <?php endif; ?>
        </div>
        
        <div class="bio-aside">
            <div class="bio-fiche">
                <div class="bf-label">Type de collaboration</div>
                <div class="bf-val">Rédaction & Analyses</div>
            </div>
            <div class="bio-fiche">
                <div class="bf-label">Institution</div>
                <div class="bf-val">Revue Littéraire Tangalt</div>
            </div>
        </div>
    </div>

    <div class="sec-div">
        <h3>Dernières contributions dans Tangalt</h3>
    </div>

    <?php if (have_posts()) : ?>
        <div class="auteur-articles">
            <?php while (have_posts()) : the_post(); ?>
                <a href="<?php the_permalink(); ?>" class="aa">
                    <div class="aa-genre">
                        <svg width="10" height="10" viewBox="0 0 44 44"><polygon points="22,4 40,22 22,40 4,22" fill="var(--tam-light)"/></svg>
                        <?php 
                          $genres = get_the_terms(get_the_ID(), 'genre'); 
                          echo $genres && !is_wp_error($genres) ? esc_html($genres[0]->name) : 'Article';
                        ?>
                    </div>
                    <h3 class="aa-titre"><?php the_title(); ?></h3>
                    <div class="aa-date"><?php echo get_the_date(); ?> · <?php echo round(str_word_count(strip_tags(get_the_content())) / 200); ?> min</div>
                </a>
            <?php endwhile; ?>
        </div>
        <nav style="padding: 2rem 0 5rem; text-align: center;">
            <?php the_posts_pagination(); ?>
        </nav>
    <?php else : ?>
        <div style="text-align: center; padding: 4rem 2rem; border: 1px dashed var(--border); margin-bottom: 5rem;">
            <p style="font-family: 'EB Garamond', serif; font-style: italic; color: var(--ink-faint);">Cet auteur n'a pas encore d'articles publiés.</p>
        </div>
    <?php endif; ?>

</main>

<?php get_footer(); ?>