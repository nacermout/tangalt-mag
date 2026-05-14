<?php
/**
 0
 * Template Post Type: post, page
 * ----------------------------------------------------
 * Gabarit de présentation d'œuvres dans le "Coin du livre".
 * Simulation 3D de la couverture, fiche bibliographique et appréciation.
 * No emoji.
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();

if (have_posts()) : while (have_posts()) : the_post();
    // Données bibliographiques ACF
    $oeuvre_auteur = get_field('oeuvre_auteur') ?: 'Auteur inconnu';
    $editeur = get_field('editeur') ?: 'Édition non spécifiée';
    $annee_parution = get_field('annee_parution') ?: date('Y');
    $nombre_pages = get_field('nombre_pages') ?: '';
    $appreciation = intval(get_field('appreciation') ?: 4); // 1 à 5
    $appreciation_mot = get_field('appreciation_mot') ?: 'Recommandé';
    $isbn = get_field('oeuvre_isbn') ?: '';
    $oeuvre_couverture = get_field('oeuvre_couverture');
    $citation_marquante = get_field('citation_marquante') ?: '';
?>

<article id="post-<?php the_ID(); ?>" <?php body_class('single-livre-type'); ?> style="max-width: 1280px; margin: 0 auto; padding: 2rem;">
  
  <!-- Grille d'en-tête : Couverture gauche, Fiche technique droite -->
  <div class="livre-header-grid" style="display: grid; grid-template-columns: 200px 1fr; gap: 3.5rem; align-items: center; margin-bottom: 4rem; padding-bottom: 2.5rem; border-bottom: 1px solid var(--border);">
    
    <!-- Simulation de dos de livre 3D premium -->
    <div class="livre-3d-cover" style="aspect-ratio: 2/3; background-color: var(--card); border: 1px solid var(--border); box-shadow: -6px 0 12px rgba(0,0,0,0.12); position: relative; border-left: 8px solid var(--in-light); height: 280px; width: 190px; overflow: hidden; margin: 0 auto;">
      <?php if ($oeuvre_couverture) : ?>
          <img src="<?php echo esc_url($oeuvre_couverture['url']); ?>" alt="<?php echo esc_attr(get_the_title()); ?>" style="width: 100%; height: 100%; object-fit: cover;" />
      <?php elseif (has_post_thumbnail()) : ?>
          <?php the_post_thumbnail('tangalt-livre', array('style' => 'width: 100%; height: 100%; object-fit: cover;')); ?>
      <?php else : ?>
          <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, var(--card), var(--surface));">
            <?php echo tangalt_icon_geo('hexagone', 'var(--in-light)', 44); ?>
          </div>
      <?php endif; ?>
    </div>

    <!-- Détails Bibliographiques -->
    <div class="livre-header-info" style="display: flex; flex-direction: column; gap: 0.6rem;">
      <?php get_template_part('template-parts/components/component-badge-genre'); ?>
      
      <?php get_template_part('template-parts/components/component-surtitre'); ?>
      
      <h1 class="livre-page-title" style="font-family: 'EB Garamond', serif; font-size: clamp(2.2rem, 4.5vw, 3.8rem); font-weight: 800; line-height: 1.1; margin: 0;">
        <?php the_title(); ?>
      </h1>
      
      <span class="livre-page-author" style="font-family: 'EB Garamond', serif; font-size: 1.5rem; font-style: italic; color: var(--ink-dim);">
        de <?php echo esc_html($oeuvre_auteur); ?>
      </span>

      <div class="livre-page-technical" style="font-family: 'Fira Sans', sans-serif; font-size: 0.62rem; color: var(--ink-faint); text-transform: uppercase; letter-spacing: 0.05em; display: flex; flex-direction: column; gap: 0.3rem; margin-top: 1rem; border-top: 1px solid var(--border-light); padding-top: 1rem;">
        <span>Éditeur : <?php echo esc_html($editeur); ?></span>
        <span>Année de parution : <?php echo esc_html($annee_parution); ?></span>
        <?php if (!empty($nombre_pages)) : ?>
            <span>Nombre de pages : <?php echo esc_html($nombre_pages); ?> pages</span>
        <?php endif; ?>
        <?php if (!empty($isbn)) : ?>
            <span>ISBN : <?php echo esc_html($isbn); ?></span>
        <?php endif; ?>
      </div>

      <!-- Évaluation géo -->
      <div class="livre-page-rating" style="display: flex; align-items: center; gap: 0.8rem; font-family: 'Fira Sans', sans-serif; font-size: 0.62rem; letter-spacing: 0.1em; text-transform: uppercase; color: var(--ink-dim); margin-top: 1rem;">
        <span>Appréciation :</span>
        <div style="display: flex; gap: 0.3rem;">
          <?php for ($i = 1; $i <= 5; $i++) : ?>
              <?php 
              $fill_color = ($i <= $appreciation) ? 'var(--flame)' : 'var(--border)';
              $is_outline = ($i > $appreciation);
              echo tangalt_icon_geo('cercle', $fill_color, 10, $is_outline); 
              ?>
          <?php endfor; ?>
        </div>
        <span style="font-weight: 600; color: var(--flame);"><?php echo esc_html($appreciation_mot); ?></span>
      </div>

    </div>

  </div>

  <!-- Zone de lecture à double colonne (Analyse + Sidebar auteur) -->
  <div style="display: grid; grid-template-columns: 1fr 240px; gap: 4rem; align-items: start;">
    
    <div class="livre-read-zone" style="max-width: 780px;">
      
      <!-- Présentation / Analyse littéraire -->
      <h2 style="font-family: 'Fira Sans', sans-serif; font-size: 0.65rem; letter-spacing: 0.18em; text-transform: uppercase; color: var(--ink-faint); margin-bottom: 1.5rem; border-bottom: 1px solid var(--border-light); padding-bottom: 0.5rem;">
        Présentation &amp; Analyse
      </h2>
      <div class="livre-content" style="font-family: 'EB Garamond', serif; font-size: 1.0625rem; line-height: 1.78; color: var(--ink); display: flex; flex-direction: column; gap: 1.6rem;">
        <?php the_content(); ?>
      </div>

      <!-- Citation marquante tirée du livre -->
      <?php if (!empty($citation_marquante)) : ?>
          <div class="livre-citation-box" style="background-color: var(--surface); border: 1px solid var(--border); padding: 2rem; margin: 3rem 0; text-align: center; border-radius: 0 !important; position: relative;">
            <span style="font-family: 'EB Garamond', serif; font-size: 4rem; font-weight: 800; color: var(--flame); opacity: 0.15; position: absolute; top: -1rem; left: 1rem; line-height: 1;">&ldquo;</span>
            <p style="font-family: 'EB Garamond', serif; font-size: 1.15rem; line-height: 1.6; color: var(--ink-dim); font-style: italic; margin: 0;">
              <?php echo esc_html($citation_marquante); ?>
            </p>
            <span style="font-family: 'Fira Sans', sans-serif; font-size: 0.52rem; letter-spacing: 0.1em; text-transform: uppercase; color: var(--ink-faint); display: block; margin-top: 1rem;">
              &mdash; Extrait de &laquo; <?php the_title(); ?> &raquo;
            </span>
          </div>
      <?php endif; ?>

      <!-- Encart Livre de fin d'article (Design Update) -->
      <?php get_template_part('template-parts/components/encart-livre'); ?>

      <!-- Signature et Byline -->
      <?php get_template_part('template-parts/components/article-byline'); ?>
      
      <!-- Bouton PDF -->
      <div style="margin-top: 2rem;">
        <?php echo tangalt_pdf_button('block', 'Télécharger la présentation en PDF', get_the_ID()); ?>
      </div>

    </div>

    <!-- Sidebar Auteur -->
    <div class="article-sidebar">
      <?php get_template_part('template-parts/singles/portrait-sidebar'); ?>
    </div>

  </div>

</article>

<?php 
endwhile; endif; 
get_footer();
