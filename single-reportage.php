<?php
/**
 0
 * Template Post Type: post, page
 * ----------------------------------------------------
 * Gabarit immersif pour les reportages de terrain.
 * En-tête géolocalisé, bannière 16/7 et encadré "Repères terrain".
 * No emoji.
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();

if (have_posts()) : while (have_posts()) : the_post();
    // Données de géolocalisation et repères de terrain
    $rep_ville = get_field('rep_ville') ?: 'Montréal';
    $rep_pays  = get_field('rep_pays') ?: 'Québec';
    $reperes_terrain = get_field('reperes_terrain'); // Repeater [titre, valeur]
?>

<article id="post-<?php the_ID(); ?>" <?php body_class('single-reportage'); ?> style="max-width: 1280px; margin: 0 auto; padding: 2rem;">
  
  <!-- En-tête Reportage -->
    <!-- En-tête consolidé unifié (Méta désactivées ici car gérées par la dateline locale) -->
    <?php get_template_part('template-parts/components/article-header-master', null, array('hide_meta' => true, 'hide_chapo' => true)); ?>

    <!-- Dateline géolocalisée premium -->
    <div class="reportage-dateline" style="display: flex; align-items: center; gap: 0.5rem; font-family: 'Fira Sans', sans-serif; font-size: 0.62rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.1em; color: var(--ember); background-color: var(--tam-pale); padding: 0.4rem 1rem; width: fit-content;">
      <!-- Épingle géométrique de repérage -->
      <svg width="10" height="10" fill="currentColor" viewBox="0 0 24 24" style="vertical-align: middle;">
        <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/>
      </svg>
      <span><?php echo esc_html($rep_ville); ?>, <?php echo esc_html($rep_pays); ?></span>
      <span style="opacity: 0.4;">&middot;</span>
      <span style="color: var(--ink-dim); font-weight: 400;"><?php echo esc_html(get_the_date('j F Y')); ?></span>
    </div>

    <!-- Crédits co-auteurs -->
    <?php get_template_part('template-parts/components/realise-par'); ?>
    
    <div style="margin-bottom: 3rem;"></div>

  <!-- Bannière large 16/7 avec légende -->
  <?php if (has_post_thumbnail()) : ?>
      <div class="reportage-banner" style="margin-bottom: 4rem;">
        <div style="aspect-ratio: 16/7; width: 100%; overflow: hidden; background-color: var(--surface); border: 1px solid var(--border-light);">
          <?php the_post_thumbnail('tangalt-cover', array('style' => 'width: 100%; height: 100%; object-fit: cover;', 'loading' => 'eager')); ?>
        </div>
        <!-- Légende de la vignette -->
        <?php 
        $caption = get_the_post_thumbnail_caption();
        if ($caption) : 
        ?>
            <figcaption style="font-family: 'EB Garamond', serif; font-size: 0.88rem; font-style: italic; color: var(--ink-dim); margin-top: 0.6rem; padding-left: 1rem; border-left: 2px solid var(--border);">
              <?php echo esc_html($caption); ?>
            </figcaption>
        <?php endif; ?>
      </div>
  <?php endif; ?>

  <!-- Grille de lecture à double colonne (Texte principal + Repères terrain collants) -->
  <div style="display: grid; grid-template-columns: 1fr 260px; gap: 4rem; align-items: start;">
    
    <!-- Zone de lecture de reportage -->
    <div class="reportage-read-zone" style="max-width: 780px;">
      
      <!-- Chapô ACF -->
      <?php if (get_field('chapo')) : ?>
          <div class="reportage-chapo" style="font-family: 'EB Garamond', serif; font-size: 1.25rem; font-style: italic; line-height: 1.6; color: var(--ink-dim); margin-bottom: 2.5rem; border-left: 2px solid var(--flame); padding-left: 1.2rem;">
            <?php echo esc_html(get_field('chapo')); ?>
          </div>
      <?php endif; ?>

      <!-- Corps du texte -->
      <div class="reportage-content" style="font-family: 'EB Garamond', serif; font-size: 1.0625rem; line-height: 1.78; color: var(--ink); display: flex; flex-direction: column; gap: 1.6rem;">
        <?php the_content(); ?>
      </div>

      <!-- Signature de reportage -->
      <?php get_template_part('template-parts/components/article-byline'); ?>
      
      <!-- Bouton PDF -->
      <div style="margin-top: 2rem;">
        <?php echo tangalt_pdf_button('block', 'Télécharger le reportage complet en PDF', get_the_ID()); ?>
      </div>

    </div>

    <!-- Encadré "Repères terrain" collant droit -->
    <aside class="reportage-reperes-sidebar" style="position: sticky; top: 100px; display: flex; flex-direction: column; gap: 1.5rem;">
      <div style="background-color: var(--surface); border: 1px solid var(--border); padding: 1.5rem;">
        <h3 style="font-family: 'Fira Sans', sans-serif; font-size: 0.58rem; letter-spacing: 0.18em; text-transform: uppercase; color: var(--flame); font-weight: 600; margin: 0 0 1rem 0; padding-bottom: 0.4rem; border-bottom: 1px solid var(--border-light);">
          Repères terrain
        </h3>
        
        <?php if ($reperes_terrain && is_array($reperes_terrain)) : ?>
            <div style="display: flex; flex-direction: column; gap: 0.8rem;">
              <?php foreach ($reperes_terrain as $rep) : ?>
                  <div style="display: flex; flex-direction: column; gap: 0.1rem; border-bottom: 1px solid var(--border-light); padding-bottom: 0.5rem;">
                    <span style="font-family: 'Fira Sans', sans-serif; font-size: 0.52rem; color: var(--ink-faint); text-transform: uppercase;"><?php echo esc_html($rep['titre']); ?></span>
                    <span style="font-family: 'EB Garamond', serif; font-size: 1.1rem; font-weight: 700; color: var(--ink);"><?php echo esc_html($rep['valeur']); ?></span>
                  </div>
              <?php endforeach; ?>
            </div>
        <?php else : ?>
            <!-- Fallback repères géographiques standards -->
            <div style="display: flex; flex-direction: column; gap: 0.8rem;">
              <div style="display: flex; flex-direction: column; gap: 0.1rem; border-bottom: 1px solid var(--border-light); padding-bottom: 0.5rem;">
                <span style="font-family: 'Fira Sans', sans-serif; font-size: 0.52rem; color: var(--ink-faint); text-transform: uppercase;">Ville d'ancrage</span>
                <span style="font-family: 'EB Garamond', serif; font-size: 1.1rem; font-weight: 700; color: var(--ink);"><?php echo esc_html($rep_ville); ?></span>
              </div>
              <div style="display: flex; flex-direction: column; gap: 0.1rem;">
                <span style="font-family: 'Fira Sans', sans-serif; font-size: 0.52rem; color: var(--ink-faint); text-transform: uppercase;">Pays / Région</span>
                <span style="font-family: 'EB Garamond', serif; font-size: 1.1rem; font-weight: 700; color: var(--ink);"><?php echo esc_html($rep_pays); ?></span>
              </div>
            </div>
        <?php endif; ?>
      </div>
      
      <!-- Également Sidebar d'auteur classique en dessous de l'encadré -->
      <div style="margin-top: 1.5rem; border-top: 1px solid var(--border-light); padding-top: 1.5rem;">
        <?php get_template_part('template-parts/singles/portrait-sidebar'); ?>
      </div>
    </aside>

  </div>

</article>

<style>
  /* Citations de reportages immersives */
  .reportage-content blockquote {
    font-family: 'EB Garamond', serif;
    font-size: 1.25rem;
    font-style: italic;
    color: var(--tam);
    border-left: 3px solid var(--tam-light) !important;
    padding-left: 1.5rem;
    margin: 2.5rem 0;
    border-radius: 0 !important;
  }
</style>

<?php 
endwhile; endif; 
get_footer();
