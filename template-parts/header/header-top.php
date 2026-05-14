<?php
/**
 * Template Part — Header Top (Niveau 1)
 * Vol/N°, Logo SVG, Outils (recherche, langue, mode).
 * No emoji.
 */
if (!defined('ABSPATH')) exit;

$vol = tangalt_get_volume();
$num = tangalt_get_numero();
?>

<div class="header-top">
  <!-- Gauche : Vol. / N° -->
  <div class="header-vol">
    <span class="vol-num">Vol. <?php echo esc_html($vol); ?></span>
    <span>/</span>
    <span class="vol-num">N° <?php echo esc_html($num); ?></span>
  </div>

  <!-- Centre : Logo -->
  <div class="header-logo">
    <a href="<?php echo esc_url(home_url('/')); ?>">
      <div class="logo-text">Tangal<span>t</span></div>
      <div class="logo-tagline">Revue de littérature amazighe</div>
    </a>
  </div>

  <!-- Droite : Outils -->
  <div class="header-tools">
    <!-- Recherche compacte -->
    <form role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>" class="tool-search">
      <input type="search" name="s" placeholder="Rechercher…" value="<?php echo esc_attr(get_search_query()); ?>" />
      <button type="submit" aria-label="Rechercher">
        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
      </button>
    </form>

    <!-- Sélecteur de langue -->
    <?php if (function_exists('pll_the_languages')) : ?>
        <div class="lang-switch">
          <?php pll_the_languages(array(
              'show_flags'    => 0,
              'show_names'    => 1,
              'hide_if_empty' => 0,
          )); ?>
        </div>
    <?php else : ?>
        <div class="lang-switch">
          <a href="#" class="active">FR</a>
          <a href="#">ZG</a>
          <a href="#">EN</a>
        </div>
    <?php endif; ?>

    <!-- Toggle mode sombre -->
    <button class="mode-toggle" aria-label="Basculer mode sombre">
      <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z"/></svg>
    </button>
  </div>
</div>
