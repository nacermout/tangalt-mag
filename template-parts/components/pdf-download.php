<?php
/**
 * Composant autonome — Téléchargement PDF
 * Appelle tangalt_pdf_button() définie dans functions.php.
 * No emoji.
 */
if (!defined('ABSPATH')) exit;

$type  = isset($args['type'])  ? $args['type']  : 'block';
$label = isset($args['label']) ? $args['label'] : 'Télécharger l\'article en PDF';
$post_id = isset($args['post_id']) ? intval($args['post_id']) : get_the_ID();

echo tangalt_pdf_button($type, $label, $post_id);
