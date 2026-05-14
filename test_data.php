<?php
require_once('/Applications/MAMP/htdocs/tangalt-mag/wp-load.php');

$authors = array(
    'Nacer' => get_users(array('search' => 'Nacer')),
    'Tahar' => get_users(array('search' => 'Tahar')),
    'Mohand' => get_users(array('search' => 'Mohand'))
);

foreach ($authors as $k => $list) {
    echo "--- $k ---\n";
    foreach ($list as $u) {
        echo "ID: {$u->ID} | Name: {$u->display_name} | URL: " . get_author_posts_url($u->ID) . "\n";
    }
}

// Languages list
if (function_exists('pll_languages_list')) {
    $langs = pll_languages_list();
    foreach($langs as $l) {
        // get_posts count by lang
        $q = new WP_Query(array(
            'post_type' => 'post',
            'post_status' => 'publish',
            'posts_per_page' => -1,
            'lang' => $l,
            'fields' => 'ids'
        ));
        echo "Lang: $l | Total: " . $q->found_posts . "\n";
    }
} else {
    echo "PLL functions not available.\n";
}
?>
