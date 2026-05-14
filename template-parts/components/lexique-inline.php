<?php
/**
 * Template Part — Lexique Inline
 * ----------------------------------------------------
 * Affiche une barre compacte de définitions de mots tamazight.
 * Version A : séparateurs carrés (▪)
 */

if (!defined('ABSPATH')) {
    exit;
}

$lex_text = get_field('lex_entrees_text');

// Ne rien afficher s'il n'y a pas d'entrées
if (empty($lex_text)) {
    return;
}

$lignes = explode("\n", trim($lex_text));
$entrees = array();
foreach ($lignes as $ligne) {
    if (strpos($ligne, '=') !== false) {
        $parts = explode('=', $ligne, 2);
        $entrees[] = array(
            'mot' => trim($parts[0]),
            'def' => trim($parts[1])
        );
    }
}

if (empty($entrees)) {
    return;
}
?>

<div class="lexique-inline" style="line-height:2;">
    <span class="lex-head">Lexique</span>
    
    <?php foreach ($entrees as $idx => $entree) : 
        $mot = $entree['mot'];
        $def = $entree['def'];
        
        // Générer le lien vers la recherche Amawal
        $search_url = home_url('/amawal/?s=' . urlencode($mot));
    ?>
        <?php if ($idx > 0) : ?>
            <span class="lex-sep-double">‖</span>
        <?php endif; ?>
        
        <span class="lex-entry">
            <span class="lex-mot"><?php echo esc_html($mot); ?></span>
            <span class="lex-bar">‖</span>
            <span class="lex-def"><?php echo esc_html($def); ?></span>
            <a href="<?php echo esc_url($search_url); ?>" class="lex-link" title="Rechercher <?php echo esc_attr($mot); ?> dans le dictionnaire Amawal">↗</a>
        </span>
    <?php endforeach; ?>
</div>
