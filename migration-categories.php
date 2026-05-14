<?php
/**
 * Script de migration des catégories vers la taxonomie personnalisée "genre".
 * À exécuter une seule fois après import SQL depuis WHC.
 *
 * Mappage:
 * Grand entretien => grand-entretien
 * Entretien · Culture · Portraits => rencontre
 * Étude · Critiques & Dossiers => critique
 * Bibliothèque · Livres · Librairie · Coin du livre => livre
 * Éditorial · Chronique => chronique
 * Dossier => dossier
 * Reportage => reportage
 * Actualité · Brèves => breves
 * Littérature d'ailleurs => chronique
 * Plumes => ignorer
 */

// Si appelé directement en dehors de WordPress, on essaie de charger l'environnement
if ( ! defined( 'ABSPATH' ) ) {
    $wp_load = dirname( __FILE__ ) . '/../../../wp-load.php';
    if ( file_exists( $wp_load ) ) {
        require_once( $wp_load );
    } else {
        die( "Veuillez exécuter ce script dans l'environnement WordPress." );
    }
}

// Vérifier les droits
if ( ! current_user_can( 'manage_options' ) ) {
    die( "Vous n'avez pas les droits pour exécuter ce script." );
}

echo "<h1>Migration des catégories vers genres</h1>";

$mapping = array(
    'Grand entretien' => 'grand-entretien',
    'Entretien · Culture · Portraits' => 'rencontre',
    'Étude · Critiques & Dossiers' => 'critique',
    'Bibliothèque · Livres · Librairie · Coin du livre' => 'livre',
    'Éditorial · Chronique' => 'chronique',
    'Dossier' => 'dossier',
    'Reportage' => 'reportage',
    'Actualité · Brèves' => 'breves',
    'Littérature d\'ailleurs' => 'chronique',
    'Plumes' => 'ignore'
);

$stats = array(
    'grand-entretien' => 0,
    'rencontre' => 0,
    'critique' => 0,
    'livre' => 0,
    'chronique' => 0,
    'dossier' => 0,
    'reportage' => 0,
    'breves' => 0,
);

$unrecognized = array();
$ignored = 0;

$args = array(
    'post_type' => 'post',
    'posts_per_page' => -1,
    'post_status' => 'any',
);
$posts = get_posts($args);

foreach ($posts as $p) {
    $cats = get_the_category($p->ID);
    if (!empty($cats)) {
        foreach ($cats as $cat) {
            $cat_name = $cat->name;
            
            // Chercher dans le mapping, en tenant compte d'éventuelles différences de codage
            $mapped_genre = null;
            foreach ($mapping as $old => $new) {
                if (strtolower(trim($cat_name)) === strtolower(trim($old))) {
                    $mapped_genre = $new;
                    break;
                }
            }

            if ($mapped_genre) {
                if ($mapped_genre === 'ignore') {
                    $ignored++;
                } else {
                    // Assigner le terme à la taxonomie 'genre'
                    wp_set_object_terms($p->ID, $mapped_genre, 'genre', false);
                    $stats[$mapped_genre]++;
                }
            } else {
                if (!isset($unrecognized[$cat_name])) {
                    $unrecognized[$cat_name] = 0;
                }
                $unrecognized[$cat_name]++;
            }
        }
    }
}

echo "<h2>Rapport de migration :</h2>";
echo "<ul>";
foreach ($stats as $genre => $count) {
    echo "<li><strong>$genre</strong> : $count articles migrés</li>";
}
echo "<li><strong>Ignorés (Plumes)</strong> : $ignored articles</li>";
echo "</ul>";

if (!empty($unrecognized)) {
    echo "<h3>Catégories non reconnues (nécessitent une correction manuelle) :</h3>";
    echo "<ul>";
    foreach ($unrecognized as $cat_name => $count) {
        echo "<li>$cat_name ($count occurrences)</li>";
    }
    echo "</ul>";
} else {
    echo "<p>Toutes les catégories ont été mappées avec succès !</p>";
}

echo "<p>Migration terminée.</p>";
