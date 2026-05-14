<?php
/**
 * Template Part — Footer Columns
 * Grille à 4 colonnes du pied de page.
 * No emoji.
 */
if (!defined('ABSPATH')) exit;
?>

<div class="footer-inner">
  <!-- Colonne 1 : Identité -->
  <div class="footer-brand">
    <div class="footer-logo">Tangal<span>t</span></div>
    <div class="footer-tagline">Revue de littérature amazighe</div>
    <div class="footer-since">Depuis octobre 2022 &middot; Montréal</div>
  </div>

  <!-- Colonne 2 : Revue -->
  <div>
    <div class="footer-col-label">Revue</div>
    <?php if (has_nav_menu('footer-1')) : ?>
        <?php wp_nav_menu(array('theme_location' => 'footer-1', 'container' => false, 'menu_class' => 'footer-links', 'depth' => 1)); ?>
    <?php else : ?>
        <ul class="footer-links">
          <li><a href="#">Grand entretien</a></li>
          <li><a href="#">Poésie</a></li>
          <li><a href="#">Chronique</a></li>
          <li><a href="#">Reportage</a></li>
          <li><a href="#">Dossier</a></li>
        </ul>
    <?php endif; ?>
  </div>

  <!-- Colonne 3 : Création -->
  <div>
    <div class="footer-col-label">Création</div>
    <?php if (has_nav_menu('footer-2')) : ?>
        <?php wp_nav_menu(array('theme_location' => 'footer-2', 'container' => false, 'menu_class' => 'footer-links', 'depth' => 1)); ?>
    <?php else : ?>
        <ul class="footer-links">
          <li><a href="#">Coin du livre</a></li>
          <li><a href="#">Répertoire tamazight</a></li>
          <li><a href="#">Québec littéraire</a></li>
          <li><a href="#">Afrique du Nord</a></li>
          <li><a href="#">Agenda</a></li>
        </ul>
    <?php endif; ?>
  </div>

  <!-- Colonne 4 : À propos -->
  <div>
    <div class="footer-col-label">À propos</div>
    <?php if (has_nav_menu('footer-3')) : ?>
        <?php wp_nav_menu(array('theme_location' => 'footer-3', 'container' => false, 'menu_class' => 'footer-links', 'depth' => 1)); ?>
    <?php else : ?>
        <ul class="footer-links">
          <li><a href="#">La revue</a></li>
          <li><a href="#">Contribuer</a></li>
          <li><a href="#">Prix Tangalt</a></li>
          <li><a href="#">Bibliothèque</a></li>
          <li><a href="#">Contact</a></li>
        </ul>
    <?php endif; ?>
  </div>
</div>

<!-- Barre du bas -->
<div class="footer-bottom">
  <div>&copy; <?php echo date('Y'); ?> Tangalt Magazine &middot; Tous droits réservés</div>
  <div class="footer-credit">
    <a href="https://scriptaweb.ca" target="_blank" rel="noopener">Scriptaweb</a>
  </div>
</div>
