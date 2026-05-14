<?php
/**
 * Composant autonome — Icône géométrique SVG
 * Appelle la fonction tangalt_icon_geo() définie dans functions.php.
 * No emoji.
 */
if (!defined('ABSPATH')) exit;

$forme   = isset($args['forme'])   ? $args['forme']   : 'cercle';
$couleur = isset($args['couleur']) ? $args['couleur'] : 'var(--tam-light)';
$taille  = isset($args['taille'])  ? intval($args['taille']) : 44;
$contour = isset($args['contour']) ? (bool)$args['contour'] : false;

echo tangalt_icon_geo($forme, $couleur, $taille, $contour);
