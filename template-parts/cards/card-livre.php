<?php
/**
 * Template Part — Carte de livre (Grille Bibliothèque)
 * ----------------------------------------------------
 * Affiche un livre avec simulation de couverture et appréciation.
 * No emoji.
 */

if (!defined('ABSPATH')) {
    exit;
}

$oeuvre_auteur = get_field('oeuvre_auteur') ?: 'Auteur inconnu';
$editeur = get_field('editeur') ?: 'Éditeur non spécifié';
$annee_parution = get_field('annee_parution') ?: date('Y');
$appreciation = intval(get_field('appreciation') ?: 4); // 1 à 5
$appreciation_mot = get_field('appreciation_mot') ?: 'Recommandé';

// Couleur de section Institutionnel / Livre
$color = 'var(--in-light)';
$shape = 'hexagone';
?>

<div class="tangalt-card-livre" style="background-color: var(--bg); border: 1px solid var(--border-light); padding: 1.5rem; display: grid; grid-template-columns: 100px 1fr; gap: 1.5rem; align-items: start; transition: background-color 0.15s, border-color 0.15s; cursor: pointer;" onclick="window.location='<?php the_permalink(); ?>';">
  
  <!-- Simulateur de dos de livre premium -->
  <div class="spine-simulation" style="aspect-ratio: 2/3; background-color: var(--card); border: 1px solid var(--border); box-shadow: -4px 0 8px rgba(0,0,0,0.1); position: relative; border-left: 5px solid var(--in-light); height: 140px; width: 90px; overflow: hidden;">
    <?php if (has_post_thumbnail()) : ?>
        <?php the_post_thumbnail('tangalt-livre', array('style' => 'width: 100%; height: 100%; object-fit: cover;', 'loading' => 'lazy')); ?>
    <?php else : ?>
        <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, var(--card), var(--surface));">
          <?php echo tangalt_icon_geo($shape, $color, 24); ?>
        </div>
    <?php endif; ?>
  </div>

  <!-- Bibliographie courte -->
  <div class="livre-details" style="display: flex; flex-direction: column; gap: 0.4rem; height: 100%;">
    <div style="font-family: 'Fira Sans', sans-serif; font-size: 0.52rem; letter-spacing: 0.15em; text-transform: uppercase; color: var(--in-light); display: flex; align-items: center; gap: 0.4rem;">
      <?php echo tangalt_icon_geo($shape, $color, 10); ?>
      Bibliothèque
    </div>
    
    <h3 class="livre-title" style="font-family: 'EB Garamond', serif; font-size: 1.15rem; font-weight: 700; line-height: 1.2; margin: 0.2rem 0 0 0;">
      <a href="<?php the_permalink(); ?>" style="color: var(--ink); transition: color 0.12s;">
        <?php the_title(); ?>
      </a>
    </h3>
    
    <span class="livre-author" style="font-family: 'EB Garamond', serif; font-size: 0.95rem; font-style: italic; color: var(--ink-dim);">
      de <?php echo esc_html($oeuvre_auteur); ?>
    </span>
    
    <div class="livre-meta" style="font-family: 'Fira Sans', sans-serif; font-size: 0.58rem; color: var(--ink-faint); text-transform: uppercase; margin-bottom: 0.5rem;">
      <?php echo esc_html($editeur); ?> &middot; <?php echo esc_html($annee_parution); ?>
    </div>
    
    <!-- Appréciation par points géométriques en bas -->
    <div class="livre-rating" style="margin-top: auto; display: flex; align-items: center; gap: 0.6rem; font-family: 'Fira Sans', sans-serif; font-size: 0.55rem; letter-spacing: 0.05em; text-transform: uppercase; color: var(--ink-dim);">
      <div style="display: flex; gap: 0.2rem;">
        <?php for ($i = 1; $i <= 5; $i++) : ?>
            <?php 
            $fill_color = ($i <= $appreciation) ? 'var(--flame)' : 'var(--border)';
            $is_outline = ($i > $appreciation);
            echo tangalt_icon_geo('cercle', $fill_color, 8, $is_outline); 
            ?>
        <?php endfor; ?>
      </div>
      <span style="font-weight: 500; color: var(--flame);"><?php echo esc_html($appreciation_mot); ?></span>
    </div>
  </div>

</div>

<style>
  .tangalt-card-livre:hover {
    background-color: var(--surface) !important;
    border-color: var(--border) !important;
  }
  .tangalt-card-livre:hover .livre-title a {
    color: var(--flame) !important;
  }
</style>
