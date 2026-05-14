<?php
/**
 * Composant : Clôture Article Typographique
 * ----------------------------------------------------
 * Rendu fixe : Losange ◆ centré orange, initiales auteur Garamond italique orange.
 * Strictement limité à ces deux éléments.
 */

if (!defined('ABSPATH')) {
    exit;
}

$author_name = get_the_author();
$initials = tangalt_get_initials($author_name);
// Format avec points: J.D.
$initials_dotted = '';
if (!empty($initials)) {
    $chars = str_split($initials);
    foreach ($chars as $c) {
        $initials_dotted .= $c . '.';
    }
}
?>

<div class="component-cloture-article" style="display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 0.5rem; margin: 3rem auto; padding: 0; width: 100%;">
    <!-- Losange Orange Centré -->
    <div class="cloture-symbol" style="color: #FF7518; font-size: 1.2rem; line-height: 1;">◆</div>
    
    <!-- Initiales Garamond Italique Orange -->
    <?php if (!empty($initials_dotted)) : ?>
        <div class="cloture-initials" style="font-family: 'EB Garamond', serif; font-style: italic; font-size: 1.1rem; color: #FF7518; letter-spacing: 0.05em; font-weight: 600;">
            <?php echo esc_html($initials_dotted); ?>
        </div>
    <?php endif; ?>
</div>
