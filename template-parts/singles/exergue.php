<?php
/**
 * Template Part — Exergue Flottant (Callout / Pull-quote)
 * ----------------------------------------------------
 * Permet d'insérer des citations marquantes flottant à gauche
 * ou à droite au milieu du corps d'un article.
 * No emoji.
 */

if (!defined('ABSPATH')) {
    exit;
}

$texte = isset($args['texte']) ? $args['texte'] : '';
$position = isset($args['position']) ? $args['position'] : 'droite'; // 'gauche' ou 'droite'

if (!empty($texte)) :
    $border_side = ($position === 'gauche') ? 'border-left' : 'border-right';
?>

<blockquote class="tangalt-exergue <?php echo esc_attr($position); ?>" style="float: <?php echo esc_attr($position); ?>; width: 220px; margin: 1.5rem <?php echo ($position === 'gauche') ? '1.5rem 1.5rem 0' : '0 0 1.5rem 1.5rem'; ?>; padding: 1rem; background-color: var(--surface); border-radius: 0 !important; <?php echo esc_attr($border_side); ?>: 3px solid var(--flame); border-top: none; border-bottom: none; border-<?php echo ($position === 'gauche') ? 'right' : 'left'; ?>: none; box-sizing: border-box;">
  <p style="font-family: 'EB Garamond', serif; font-size: 1.15rem; font-style: italic; line-height: 1.5; color: var(--ink); margin: 0;">
    &ldquo;<?php echo esc_html($texte); ?>&rdquo;
  </p>
</blockquote>

<?php endif; ?>

<style>
  @media (max-width: 600px) {
    .tangalt-exergue {
      float: none !important;
      width: 100% !important;
      margin: 1.5rem 0 !important;
      border-left: 3px solid var(--flame) !important;
      border-right: none !important;
    }
  }
</style>
