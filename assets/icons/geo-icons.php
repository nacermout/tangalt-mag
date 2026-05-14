<?php
/**
 * Référence autonome — Bibliothèque d'icônes géométriques
 * Liste les 11 formes SVG disponibles avec exemples.
 * Utilise tangalt_icon_geo() définie dans functions.php.
 * No emoji.
 */
if (!defined('ABSPATH')) exit;

$formes = array(
    'cercle'          => 'Cercle plein',
    'carre'           => 'Carré plein',
    'losange'         => 'Losange plein',
    'etoile'          => 'Étoile 4 branches',
    'triangle'        => 'Triangle plein',
    'hexagone'        => 'Hexagone plein',
    'demi-cercle'     => 'Demi-cercle',
    'cercle-centre'   => 'Cercle avec point central',
    'octogone'        => 'Octogone',
    'parallelogramme' => 'Parallélogramme',
    'croix'           => 'Croix / Plus',
);

foreach ($formes as $slug => $label) {
    echo '<div style="display:inline-flex;align-items:center;gap:0.5rem;margin:0.5rem 1rem;">';
    echo tangalt_icon_geo($slug, 'var(--flame)', 24);
    echo tangalt_icon_geo($slug, 'var(--tam-light)', 24, true);
    echo '<span style="font-family:\'Fira Sans\',sans-serif;font-size:0.6rem;color:var(--ink-dim);">' . esc_html($label) . '</span>';
    echo '</div>';
}
