<?php
/**
 * Template Name: Single — Critique
 * Template Post Type: post, page
 * Gabarit pour les critiques d'œuvres littéraires.
 * Fiche technique du livre analysé, verdict et notes de bas de page.
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();

if (have_posts()) : while (have_posts()) : the_post();
    // Données globales
    $explicit_surtitre = get_field('article_surtitre');
    
    // Données ACF du livre analysé
    // --- 1. RÉCUPÉRATION VIA NOUVEAU RÉPÉTEUR NATIF ---
    $list_oeuvres = array();
    $native_livres = get_post_meta(get_the_ID(), '_tangalt_repeater_livres', true);

    if ( !empty($native_livres) && is_array($native_livres) ) {
        foreach ($native_livres as $livre) {
            // Conversion au format normalisé attendu par le template
            $img_data = null;
            if (!empty($livre['img_id'])) {
                $img_data = array('url' => wp_get_attachment_image_url($livre['img_id'], 'medium'));
            }
            $list_oeuvres[] = array(
                'titre'      => $livre['titre'],
                'editeur'    => isset($livre['editeur']) ? $livre['editeur'] : '',
                'annee'      => isset($livre['annee']) ? $livre['annee'] : '',
                'pages'      => isset($livre['pages']) ? $livre['pages'] : '',
                'couverture' => $img_data // format tableau['url'] compatible avec le reste du template
            );
        }
    } else {
        // --- 2. FALLBACK DE SÉCURITÉ SUR L'ANCIEN SYSTÈME ACF (POUR NE PAS PERDRE LES ANCIENS ARTICLES) ---
        $oeuvre_titre = get_field('oeuvre_titre');
        if ($oeuvre_titre) {
            $list_oeuvres[] = array(
                'titre' => $oeuvre_titre,
                'editeur' => get_field('oeuvre_editeur'),
                'annee' => get_field('oeuvre_annee'),
                'pages' => get_field('oeuvre_pages'),
                'couverture' => get_field('oeuvre_couverture')
            );
        }
        for ($i = 2; $i <= 6; $i++) {
            $ot = get_field('oeuvre_titre_' . $i);
            if ($ot) {
                $list_oeuvres[] = array(
                    'titre' => $ot,
                    'editeur' => get_field('oeuvre_editeur_' . $i),
                    'annee' => get_field('oeuvre_annee_' . $i),
                    'pages' => get_field('oeuvre_pages_' . $i),
                    'couverture' => get_field('oeuvre_couverture_' . $i)
                );
            }
        }
    }

    $oeuvre_auteur = get_field('oeuvre_auteur'); // Auteur commun gardé dans ACF pour le moment
    $autres_oeuvres = get_field('autres_oeuvres');
    $verdict = get_field('verdict');
    $footnotes_text = get_field('footnotes_text'); // Textarea
    
    // Gestion de l'Auteur Invité (Taxonomy) ou de l'auteur par défaut
    $author_name = get_the_author_meta('display_name');
    $author_id = get_the_author_meta('ID');
    $author_image = '';
    $author_url = get_author_posts_url($author_id);
    
    $guest_terms = get_the_terms(get_the_ID(), 'auteur_invite');
    if (!empty($guest_terms) && !is_wp_error($guest_terms)) {
        $primary_guest = $guest_terms[0];
        $author_name = $primary_guest->name;
        $author_url = get_term_link($primary_guest);
        // Récupérer l'image depuis ACF sur le terme (si elle existe)
        $term_image = get_field('auteur_image', $primary_guest);
        if (!empty($term_image)) {
            $author_image = $term_image['url'];
        }
    } else {
        // Fallback sur le champ libre (si utilisé)
        $guest_text = get_field('guest_author');
        if (!empty($guest_text)) {
            $author_name = $guest_text;
            $author_url = '#';
        }
    }
    
    // Nouvelle vérification : si l'auteur WordPress natif a désormais une photo téléchargée
    if (empty($author_image)) {
        $native_avatar = get_field('custom_avatar', 'user_' . $author_id);
        if (!empty($native_avatar)) {
            $author_image = $native_avatar['url'];
        }
    }
    
    $words = explode(' ', trim($author_name));
    $initials = strtoupper(substr($words[0], 0, 1) . (isset($words[1]) ? substr($words[1], 0, 1) : ''));
    $initials_dotted = implode('. ', str_split($initials)) . '.';
?>

<style>
/* ── GRILLE DE LECTURE (Design System V2) ── */
.page-layout{max-width:1200px;margin:0 auto;display:grid;grid-template-columns:1fr 240px;gap:0;align-items:start;}
@media(max-width:900px){.page-layout{grid-template-columns:1fr;}}

/* CSS Spécifique au gabarit Critique (importé méticuleusement de tangalt-templates-v2.html) */
.critique-content{padding:4rem 3rem 3rem;}
.article-sidebar{padding-top:4rem;}
.critique-oeuvre{display:flex;align-items:baseline;gap:.8rem;flex-wrap:wrap;padding:.75rem 1rem;background:var(--card);border:1px solid var(--border);margin-bottom:1.8rem;}
.critique-oeuvre-titre{font-family:'EB Garamond',serif;font-size:1.05rem;font-style:italic;color:var(--cream);}
.critique-oeuvre-sep{color:var(--border);}
.critique-oeuvre-auteur{font-family:'Fira Sans',sans-serif;font-size:.7rem;color:var(--flame);}
.critique-oeuvre-ed{font-family:'Fira Sans',sans-serif;font-size:.62rem;color:var(--ink-dim);}

/* Encadré flottant : Liste bibliographique textuelle harmonieuse */
.critique-pullbox{float:right;width:190px;background:var(--card);border:1px solid var(--border);padding:.7rem .9rem;margin:.4rem 0 1.2rem 1.5rem;box-sizing:border-box;}
.critique-biblio-list{display:flex;flex-direction:column;gap:.7rem;}
.critique-biblio-item{border-bottom:1px solid var(--border-light);padding-bottom:.5rem;}
.critique-biblio-item:last-child{border-bottom:none;padding-bottom:0;}
.critique-pullbox-author{font-family:'Fira Sans',sans-serif;font-size:.55rem;text-transform:uppercase;letter-spacing:.1em;color:var(--flame);font-weight:600;margin-bottom:.15rem;}
.critique-pullbox-titre{font-family:'EB Garamond',serif;font-size:.9rem;font-style:italic;color:var(--cream);line-height:1.2;margin-bottom:.1rem;display:block;}
.critique-pullbox-meta{font-family:'Fira Sans',sans-serif;font-size:.55rem;color:var(--ink-dim);line-height:1.3;display:block;}
@media(max-width:600px){.critique-pullbox{float:none;width:100%;margin:1rem 0;}}

.critique-titre{font-family:'EB Garamond',serif;font-size:clamp(1.7rem,2.8vw,2.7rem);font-weight:800;line-height:1.1;color:var(--cream);margin-bottom:.9rem;}
.critique-meta{display:flex;align-items:center;justify-content:space-between;font-family:'Fira Sans',sans-serif;font-size:.68rem;color:var(--ink-dim);margin-bottom:2.5rem;}
.critique-body p{font-family:'EB Garamond',serif;font-size:1.05rem;line-height:1.78;color:var(--ink);margin-bottom:.95rem;}
.critique-body h3{font-family:'Fira Sans',sans-serif;font-size:.6rem;letter-spacing:.2em;text-transform:uppercase;color:var(--flame);display:flex;align-items:center;gap:.8rem;margin:2rem 0 .8rem;}
.critique-body h3::after{content:'';flex:1;height:1px;background:var(--border);}
.notes-zone{margin-top:2.5rem;padding-top:1.2rem;border-top:1px solid var(--border);}
.notes-zone-label{font-family:'Fira Sans',sans-serif;font-size:.53rem;letter-spacing:.2em;text-transform:uppercase;color:var(--ink-dim);margin-bottom:.7rem;}
.note-item{display:flex;gap:.5rem;font-family:'Fira Sans',sans-serif;font-size:.72rem;line-height:1.5;color:var(--ink-dim);margin-bottom:.35rem;}
.note-num{color:var(--flame);flex-shrink:0;font-size:.68rem;}
sup.ref{color:var(--flame);font-size:.63rem;vertical-align:super;cursor:default;font-family:'Fira Sans',sans-serif;}

/* Le fameux Verdict */
.verdict{background:var(--card);border:1px solid var(--border);border-left:3px solid var(--flame);padding:1.1rem 1.3rem;margin:2rem 0;}
.verdict-label{font-family:'Fira Sans',sans-serif;font-size:.53rem;letter-spacing:.18em;text-transform:uppercase;color:var(--flame);margin-bottom:.5rem;}
.verdict p{font-family:'EB Garamond',serif;font-size:1rem;font-style:italic;line-height:1.62;color:var(--cream);margin:0;}

/* Composants du kit V2 (badge, signature, séparateur étoile, footer) */
.v2-badge{display:inline-flex;align-items:center;gap:.5rem;font-family:'Fira Sans',sans-serif;font-size:.63rem;letter-spacing:.22em;text-transform:uppercase;color:var(--flame);border:1px solid var(--ember);padding:.28rem .9rem;border-radius:2px;margin-bottom:1.8rem;}
.v2-badge::before{content:'';width:18px;height:1px;background:var(--flame);}
.v2-sep{display:flex;align-items:center;gap:1rem;margin:2rem 0;}
.v2-sep::before,.v2-sep::after{content:'';flex:1;height:1px;background:var(--border);}
.v2-sep span{font-family:'EB Garamond',serif;font-size:1.3rem;color:var(--flame);opacity:.4;}
.v2-ft{background:var(--surface);border:1px solid var(--border);border-top:2px solid var(--ember);padding:1.3rem 1.6rem;display:flex;align-items:center;justify-content:space-between;gap:1.5rem;margin-top:2rem;}
.v2-btn-s{font-family:'Fira Sans',sans-serif;font-size:.58rem;letter-spacing:.14em;text-transform:uppercase;padding:.42rem .9rem;border:1px solid var(--border);color:var(--ink-dim);background:transparent;cursor:pointer;border-radius:2px;transition:border-color .15s,color .15s;}
.v2-btn-s:hover{border-color:var(--flame);color:var(--flame);}
.v2-btn-p{font-family:'Fira Sans',sans-serif;font-size:.58rem;letter-spacing:.14em;text-transform:uppercase;padding:.42rem .9rem;background:var(--flame);color:#fff;border:1px solid var(--flame);cursor:pointer;border-radius:2px;transition:background .15s;}
.v2-btn-p:hover{background:var(--ember);}

.article-byline{display:flex;align-items:center;gap:.6rem;margin-top:2rem;padding-top:1.2rem;border-top:1px solid var(--border);}
.byline-initials{font-family:'EB Garamond',serif;font-size:1.5rem;font-weight:700;font-style:italic;color:var(--flame);text-decoration:none;letter-spacing:.04em;transition:color .15s;}
.byline-initials:hover{color:var(--ember);}
.byline-dash{color:var(--border);font-size:1rem;}
.byline-date{font-family:'Fira Sans',sans-serif;font-size:.65rem;color:var(--ink-dim);}

@media(max-width:900px){
  .critique-content{padding:2rem 1.5rem;}
  .v2-ft{flex-direction:column;align-items:flex-start;}
}
</style>

<div class="tpl active" style="display:block;">
  <div class="page-layout">
    <div>
      <div class="critique-content">
        
        <!-- Genre Badge en HAUT -->
        <div style="display: flex; align-items: center; margin-bottom: 1.5rem;">
            <?php get_template_part('template-parts/components/component-badge-genre'); ?>
        </div>
        
        <!-- Surtitre faisant partie du Titre -->
        <?php get_template_part('template-parts/components/component-surtitre'); ?>
        
        <h1 class="critique-titre" style="font-weight: 700; margin-bottom: 1rem;"><?php the_title(); ?></h1>

        
        <!-- Étiquettes déplacées sous le titre -->
        <?php get_template_part('template-parts/components/component-etiquettes'); ?>


        
        <div style="display:flex; flex-direction:column; gap:0.8rem; margin-bottom: 2.5rem;">



        </div>
        
        <?php 
        $chapo = get_field('chapo');
        $has_img = has_post_thumbnail();
        
        if ($has_img || $chapo) : 
        ?>
        <div class="critique-hero-split" style="display: flex; gap: 2.5rem; margin-bottom: 2.5rem; align-items: stretch;">
          
          <?php if ($has_img) : 
              $thumb_id = get_post_thumbnail_id();
              // Priorité aux nouveaux champs de l'article, sinon fallback Media Library
              $caption  = get_field('thumbnail_caption') ?: wp_get_attachment_caption($thumb_id);
              $credit   = get_field('thumbnail_credit') ?: get_field('credit_photo', $thumb_id);
          ?>
          <div class="hero-img-block" style="flex: 0 0 320px; max-width: 100%; display: flex; flex-direction: column;">
            <div style="position: relative; border: 1px solid var(--border); overflow: hidden; background: var(--card); flex: 1; min-height: 200px;">
              <?php the_post_thumbnail('medium_large', array('style' => 'width: 100%; height: 100%; object-fit: cover; display: block;')); ?>
              <!-- Filigrane Tangalt -->
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/logo-filigrane.png" 
                   alt="Watermark" 
                   style="position: absolute; bottom: 12px; right: 12px; width: 48px; opacity: 0.4; pointer-events: none;">
            </div>
            
            <?php if ($caption || $credit) : ?>
            <div style="display: flex; justify-content: space-between; gap: 1rem; margin-top: 0.5rem; font-family: 'Fira Sans', sans-serif; font-size: 0.62rem; line-height: 1.3; color: var(--ink-dim);">
              <div style="text-align: left; flex: 1;"><?php echo esc_html($caption); ?></div>
              <?php if ($credit) : ?>
                <div style="text-align: right; font-style: italic; opacity: 0.8; flex-shrink: 0;"><?php echo esc_html($credit); ?></div>
              <?php endif; ?>
            </div>
            <?php endif; ?>
          </div>
          <?php endif; ?>

          <?php if ($chapo) : ?>
          <div class="hero-chapo-block" style="flex: 1; display: flex; align-items: stretch; min-height: 100%;">
            <div class="article-chapo" style="font-family: 'EB Garamond', serif; font-size: 1.3rem; font-style: italic; line-height: 1.55; color: var(--ink-dim); border-left: 2px solid var(--flame); padding-left: 1.5rem; height: 100%; display: flex; align-items: center; margin: 0;">
              <?php echo wp_kses_post($chapo); ?>
            </div>
          </div>
          <?php endif; ?>
          
        </div>
        <style>
          @media (max-width: 768px) {
            .critique-hero-split { flex-direction: column; gap: 1.5rem; }
            .hero-img-block { flex: 1 1 auto !important; width: 100%; }
          }
        </style>
        <?php endif; ?>

        <div class="critique-body">
          
          <?php if (!empty($list_oeuvres) || $oeuvre_auteur) : ?>
          <div class="critique-pullbox">
            <?php if ($oeuvre_auteur) : ?>
              <div style="text-align:center; margin-bottom: 0.5rem; border-bottom: 1px solid var(--border-light); padding-bottom: 0.3rem;">
                <div style="font-family:'Fira Sans',sans-serif; font-size:.5rem; text-transform:uppercase; color:var(--ink-dim); letter-spacing:.1em; margin-bottom:1px;">
                  <?php echo (count($list_oeuvres) > 1) ? 'Ses œuvres' : 'Son œuvre'; ?>
                </div>
                <div class="critique-pullbox-author" style="font-size:.62rem; margin:0;"><?php echo esc_html($oeuvre_auteur); ?></div>
              </div>
            <?php endif; ?>

            <div class="critique-biblio-list">
              <?php foreach($list_oeuvres as $bk) : ?>
                <div class="critique-biblio-item">
                  <?php if (!empty($bk['titre'])) : ?>
                    <strong class="critique-pullbox-titre"><?php echo esc_html($bk['titre']); ?></strong>
                  <?php endif; ?>
                  
                  <div class="critique-pullbox-meta">
                    <?php if (!empty($bk['editeur'])) echo esc_html($bk['editeur']); ?>
                    <?php if (!empty($bk['annee'])) echo (!empty($bk['editeur']) ? ', ' : '') . esc_html($bk['annee']); ?>
                    <?php if (!empty($bk['pages'])) echo '<br>' . esc_html($bk['pages']) . ' p.'; ?>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
          <?php endif; ?>

          <?php the_content(); ?>
          
          <?php if (!empty($verdict)) : ?>
          <div class="verdict">
            <div class="verdict-label">En synthèse</div>
            <p><?php echo esc_html($verdict); ?></p>
          </div>
          <?php endif; ?>
          
          <?php 
          if (!empty($footnotes_text)) : 
            $notes = array_filter(array_map('trim', explode("\n", $footnotes_text)));
            if (!empty($notes)) :
          ?>
          <div class="notes-zone">
            <div class="notes-zone-label">Notes</div>
            <?php foreach ($notes as $idx => $fn) : ?>
            <div class="note-item">
              <span class="note-num"><?php echo $idx + 1; ?>.</span>
              <span><?php echo wp_kses_post($fn); ?></span>
            </div>
            <?php endforeach; ?>
          </div>
          <?php 
            endif;
          endif; 
          ?>


          <?php get_template_part('template-parts/components/article-byline'); ?>

          <div class="v2-ft">
            <div style="display:flex;align-items:center;gap:.7rem;">
              <?php if (!empty($author_image)) : ?>
                  <div style="width:34px;height:34px;border-radius:50%;overflow:hidden;flex-shrink:0;">
                      <img src="<?php echo esc_url($author_image); ?>" alt="<?php echo esc_attr($author_name); ?>" style="width:100%;height:100%;object-fit:cover;">
                  </div>
              <?php else : ?>
                  <div style="width:34px;height:34px;border-radius:50%;background:linear-gradient(135deg,var(--flame),var(--ember));display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    <span style="font-family:'EB Garamond',serif;font-size:.9rem;font-weight:700;color:#fff;"><?php echo esc_html($initials); ?></span>
                  </div>
              <?php endif; ?>
              <?php 
              // Récupérer le statut/profession du profil
              $final_role = get_field('author_role', 'user_' . $author_id) ?: 'Critique littéraire';
              ?>
              <div>
                <p style="font-family:'Fira Sans',sans-serif;font-size:.78rem;font-weight:500;color:var(--cream);margin:0;"><?php echo esc_html($author_name); ?></p>
                <p style="font-family:'Fira Sans',sans-serif;font-size:.6rem;color:var(--ink-dim);margin:0;"><?php echo esc_html($final_role); ?> · Tangalt</p>
              </div>
            </div>
            <div style="display:flex;gap:.5rem;">
              <button class="v2-btn-s">Partager</button>
              <button class="v2-btn-p">Sauvegarder</button>
            </div>
          </div>
          
        </div>
      </div>
    </div>
    
    <!-- Sidebar Auteur -->
    <div class="article-sidebar">
      <?php get_template_part('template-parts/singles/portrait-sidebar'); ?>
    </div>
  </div>
</div>

<?php 
endwhile; endif; 
get_footer();
