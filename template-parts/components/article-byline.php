<?php
/**
 * Orchestrateur : Article Byline & Clôture
 * ----------------------------------------------------
 * Rassemble proprement la fin de corps d'article :
 * 1. Lexique (si présent)
 * 2. Étiquettes définitives (tags)
 * 3. Clôture definitive (Losange + Initiales)
 */

if (!defined('ABSPATH')) {
    exit;
}
?>

<!-- 1. Lexique Inline localisé -->
<?php get_template_part('template-parts/components/lexique-inline'); ?>

<!-- 2. Ligne d'étiquettes secondaire (Désactivée ici car déplacée sous le titre en haut de page) -->
<?php // get_template_part('template-parts/components/component-etiquettes'); ?>


<!-- 3. La clôture typographique ultime (désactivée pour éviter doublon avec the_content filter) -->
<?php // get_template_part('template-parts/components/component-cloture-article'); ?>

