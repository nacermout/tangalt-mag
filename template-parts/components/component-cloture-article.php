<?php
/**
 * Tangalt — Composant Clôture d'Article (Section 7.4)
 * Emplacement : template-parts/components/component-cloture-article.php
 */
if (!defined('ABSPATH')) {
    exit;
}

// 1. Tenter de récupérer le nom de l'auteur invité
$auteurs = get_the_terms(get_the_ID(), 'auteur_invite');
if (!empty($auteurs) && !is_wp_error($auteurs)) {
    $auteur = reset($auteurs);
    $author_name = $auteur->name;
} else {
    $author_name = get_the_author();
}

// 2. Génération des initiales ponctuées (ex: N. M.)
$name_parts = explode(' ', trim($author_name));
$initials = '';
foreach ($name_parts as $part) {
    if (!empty($part)) {
        $initials .= mb_strtoupper(mb_substr($part, 0, 1)) . '. ';
    }
}
$initials = trim($initials);
?>
<div class="tg-cloture">
    <span class="tg-cloture-diam">◆</span>
    <?php if (!empty($initials)) : ?>
        <span class="tg-cloture-initials"><?php echo esc_html($initials); ?></span>
    <?php endif; ?>
</div>
