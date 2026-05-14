<?php
/**
 * Composant : Surtitre (Global)
 * ----------------------------------------------------
 * Paramètre : texte du surtitre (via $args['text']) ou auto-détection via tangalt_get_surtitre().
 * Rendu : Fira Sans xs tracking-widest uppercase orange, suivi d'un filet dégradé #FF7518 -> #BF5700.
 */

if (!defined('ABSPATH')) {
    exit;
}

$surtitre_text = isset($args['text']) ? $args['text'] : tangalt_get_surtitre();

if (empty($surtitre_text)) {
    return;
}
?>

<div class="component-surtitre-wrapper" style="margin-bottom: 0.4rem; display: block; width: 100%;">
    <div class="component-surtitre" style="font-family: 'EB Garamond', serif; font-size: 1.25rem; font-weight: 600; letter-spacing: 0.05em; text-transform: uppercase; color: #FF7518; line-height: 1.2;">
        <?php echo esc_html($surtitre_text); ?>
    </div>
</div>

