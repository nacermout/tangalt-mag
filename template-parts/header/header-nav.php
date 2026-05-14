<?php
/**
 * Template Part — Header Navigation (Niveau 2)
 * Menu principal centré + hamburger mobile.
 * No emoji.
 */
if (!defined('ABSPATH')) exit;
?>

<div class="header-nav" role="navigation" aria-label="Navigation principale">
  <!-- Hamburger mobile -->
  <button class="nav-burger" aria-label="Ouvrir le menu" aria-expanded="false">
    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
      <line x1="3" y1="6" x2="21" y2="6"/>
      <line x1="3" y1="12" x2="21" y2="12"/>
      <line x1="3" y1="18" x2="21" y2="18"/>
    </svg>
  </button>

  <div class="nav-inner" id="nav-main">
    <?php
    if (has_nav_menu('primary')) {
        wp_nav_menu(array(
            'theme_location' => 'primary',
            'container'      => false,
            'items_wrap'     => '%3$s',
            'walker'         => new Tangalt_Walker(),
        ));
    } else {
        // Menu de repli statique si aucun menu n'est assigné
        ?>
        <div class="nav-item"><a href="<?php echo esc_url(home_url('/')); ?>" class="nav-link active">Accueil</a></div>
        <div class="nav-item"><a href="#" class="nav-link">Revue</a></div>
        <div class="nav-item"><a href="#" class="nav-link">Création</a></div>
        <div class="nav-item"><a href="#" class="nav-link">Bibliothèque</a></div>
        <div class="nav-item"><a href="#" class="nav-link">Portraits</a></div>
        <div class="nav-item"><a href="#" class="nav-link" style="color:var(--tam);">Amawal</a></div>
        <div class="nav-item"><a href="#" class="nav-link">À propos</a></div>
        <?php
    }
    ?>
  </div>
</div>
