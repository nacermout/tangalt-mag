<?php
require_once( dirname(__FILE__) . '/../../../wp-load.php' );
header('Content-Type: text/plain; charset=utf-8');

$term_exists = term_exists('billet', 'genre');
if (!$term_exists) {
    $inserted = wp_insert_term(
        'Billet', 
        'genre', 
        array(
            'slug' => 'billet',
            'description' => 'Billets d\'humeur courts et percutants.'
        )
    );
    if (is_wp_error($inserted)) {
        echo "Error inserting Billet term: " . $inserted->get_error_message();
    } else {
        echo "Successfully registered the Billet genre term in DB!\n";
    }
} else {
    echo "Billet term already existed in DB.\n";
}

// Also run flush to be 100% sure
flush_rewrite_rules(false);
echo "Permalinks successfully reflushed.\n";
?>
