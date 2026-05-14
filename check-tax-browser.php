<?php
require_once( dirname(__FILE__) . '/../../../wp-load.php' );
header('Content-Type: text/plain; charset=utf-8');
echo "=== REGISTERED TAXONOMIES ===\n";
$taxonomies = get_taxonomies(array('public' => true), 'objects');
foreach ($taxonomies as $tax) {
    echo "- " . $tax->name . " (Label: " . $tax->label . ")\n";
    $terms = get_terms(array('taxonomy' => $tax->name, 'hide_empty' => false));
    if (!is_wp_error($terms)) {
        foreach ($terms as $term) {
            echo "    > " . $term->slug . " (" . $term->count . " posts)\n";
        }
    }
}

echo "\n=== REGISTERED POST TYPES ===\n";
$post_types = get_post_types(array('public' => true), 'objects');
foreach ($post_types as $pt) {
    echo "- " . $pt->name . " (Label: " . $pt->label . ")\n";
}
?>
