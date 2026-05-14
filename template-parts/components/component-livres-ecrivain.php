<?php
/**
 * Tangalt — Composant Livres de l'écrivain (Section 7)
 * Affiche une grille de livres issus du répéteur natif '_tangalt_repeater_livres'
 * avec un fallback intelligent vers les informations de l'œuvre principale de la critique.
 */
if (!defined('ABSPATH')) {
    exit;
}

// 1. Tenter de récupérer depuis le répéteur natif
$livres = get_post_meta(get_the_ID(), '_tangalt_repeater_livres', true);
if (!is_array($livres)) {
    $livres = array();
}

// 2. Si vide, tenter de charger l'œuvre principale de la critique (fallback ACF)
if (empty($livres)) {
    $titre_principal = get_field('tg_crit_livre_titre');
    if (!empty($titre_principal)) {
        $livres[] = array(
            'titre'   => $titre_principal,
            'editeur' => get_field('tg_crit_livre_editeur'),
            'annee'   => get_field('tg_crit_livre_annee'),
            'pages'   => get_field('tg_crit_livre_pages'),
            'img_id'  => get_field('tg_crit_livre_couverture', false, false) // Récupère l'ID
        );
    }
}

if (empty($livres)) {
    return;
}

// Récupérer le nom de l'auteur de l'œuvre (le critique/écrivain)
$auteur_oeuvre = get_field('tg_crit_livre_auteur') ?: '';

$label = (count($livres) > 1) ? "Les livres de l'écrivain" : "Le livre";
?>
<div class="tg-livres-section">
    <div class="tg-livres-section-label"><?php echo esc_html($label); ?></div>
    <div class="tg-livres-grid">
        <?php foreach ($livres as $livre) : 
            $img_id = isset($livre['img_id']) ? $livre['img_id'] : '';
            $img_url = '';
            if (!empty($img_id)) {
                if (is_array($img_id)) {
                    $img_url = isset($img_id['sizes']['tangalt-livre']) ? $img_id['sizes']['tangalt-livre'] : $img_id['url'];
                } elseif (is_numeric($img_id)) {
                    $img_url = wp_get_attachment_image_url($img_id, 'tangalt-livre') ?: wp_get_attachment_image_url($img_id, 'thumbnail');
                } else {
                    $img_url = esc_url($img_id);
                }
            }
        ?>
            <div class="tg-livre-fiche">
                <div class="tg-livre-timbre">
                    <?php if (!empty($img_url)) : ?>
                        <img src="<?php echo esc_url($img_url); ?>" alt="<?php echo esc_attr($livre['titre']); ?>" loading="lazy">
                    <?php else : ?>
                        <div class="tg-livre-timbre-placeholder"></div>
                    <?php endif; ?>
                </div>
                
                <div class="tg-livre-fiche-details">
                    <div class="tg-livre-fiche-titre"><?php echo esc_html($livre['titre']); ?></div>
                    <?php if (!empty($auteur_oeuvre)) : ?>
                        <div class="tg-livre-fiche-auteur"><?php echo esc_html($auteur_oeuvre); ?></div>
                    <?php endif; ?>
                    
                    <div class="tg-livre-fiche-meta">
                        <?php
                        $meta_parts = array();
                        if (!empty($livre['editeur'])) { $meta_parts[] = esc_html($livre['editeur']); }
                        if (!empty($livre['annee'])) { $meta_parts[] = esc_html($livre['annee']); }
                        if (!empty($livre['pages'])) { $meta_parts[] = esc_html($livre['pages']) . '&nbsp;p.'; }
                        echo implode(' &middot; ', $meta_parts);
                        ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
