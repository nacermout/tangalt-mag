<?php
require_once('../../../wp-load.php');
if (function_exists('pll_languages_list')) {
    print_r(pll_languages_list());
    echo "\n\n";
    foreach (pll_languages_list() as $lang) {
        $q = new WP_Query(array('post_type' => 'post', 'lang' => $lang, 'fields' => 'ids', 'posts_per_page' => -1));
        echo $lang . ": " . $q->found_posts . "\n";
    }
} else {
    echo "Polylang not found";
}
