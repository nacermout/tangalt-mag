<?php
require_once( dirname(__FILE__) . '/../../../wp-load.php' );
echo "=== REGISTERED TAXONOMIES ===\n";
$taxonomies = get_taxonomies(array(), 'objects');
foreach ($taxonomies as $tax) {
    if (!$tax->public) continue;
    echo "- " . $tax->name . " (Label: " . $tax->label . ")\n";
    $terms = get_terms(array('taxonomy' => $tax->name, 'hide_empty' => false));
    foreach ($terms as $term) {
        echo "    > " . $term->slug . " (" . $term->count . " posts)\n";
    }
}
unlink(__FILE__);
?>
