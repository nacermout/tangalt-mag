<?php
/**
 * Tangalt — Composant Portrait Sidebar Auteur FORCÉ (DEBUG)
 */
if (!defined('ABSPATH')) {
    exit;
}
?>
<div class="tg-auteur-card" style="border: 2px solid red !important; padding: 20px; background: white; color: black; z-index: 9999;">
    <h3 style="color: red;">DEBUG: CARTE AUTEUR</h3>
    <p>Ceci est un test forcé pour vérifier la présence du fichier.</p>
    <p>Auteur ID : <?php echo get_the_author_meta('ID'); ?></p>
    <p>Nom : <?php echo get_the_author(); ?></p>
</div>
