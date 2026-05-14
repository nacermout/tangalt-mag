<?php
/**
 * Template Part — Bridge vers Sidebar Auteur Définitive
 * ----------------------------------------------------
 * Redirige l'ancien appel vers le nouveau composant unifié.
 */

if (!defined('ABSPATH')) {
    exit;
}

// Charge la sidebar unique architecture Tangalt definitive
get_template_part('template-parts/components/component-sidebar-auteur');
