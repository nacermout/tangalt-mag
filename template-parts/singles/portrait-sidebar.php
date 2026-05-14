<?php
/**
 * Template Part: Sidebar Auteur (Portrait)
 * Location: template-parts/singles/portrait-sidebar.php
 * ----------------------------------------------------
 * Rendu en colonne droite, conforme à la spécification Tangalt.
 */

if (!defined('ABSPATH')) {
    exit;
}

$author_id = get_the_author_meta('ID');
$author_name = get_the_author();
$author_role = get_field('author_role', 'user_' . $author_id) ?: 'Contributeur';
$author_bio  = get_the_author_meta('description');
$permalink   = get_author_posts_url($author_id);

// Photo de profil (ACF Profil natif)
$author_image = '';
$native_avatar = get_field('custom_avatar', 'user_' . $author_id);
if (!empty($native_avatar)) {
    $author_image = is_array($native_avatar) ? $native_avatar['url'] : $native_avatar;
}

// Fallback Invité
$guest_terms = get_the_terms(get_the_ID(), 'auteur_invite');
if (empty($author_image) && !empty($guest_terms) && !is_wp_error($guest_terms)) {
    $term_image = get_field('auteur_image', $guest_terms[0]);
    if (!empty($term_image)) {
        $author_image = is_array($term_image) ? $term_image['url'] : $term_image;
    }
}
?>

<div class="tg-auteur-card">
    <div class="tg-auteur-avatar-wrap" style="margin-bottom: 1.2rem;">
        <?php if (!empty($author_image)) : ?>
            <img src="<?php echo esc_url($author_image); ?>" alt="<?php echo esc_attr($author_name); ?>" class="tg-auteur-avatar">
        <?php else : ?>
            <div class="tg-auteur-avatar-initials">
                <?php 
                if (function_exists('tangalt_get_initials')) {
                    echo esc_html(tangalt_get_initials($author_name));
                } else {
                    echo esc_html(substr($author_name, 0, 1));
                }
                ?>
            </div>
        <?php endif; ?>
    </div>

    <h3 class="tg-auteur-nom">
        <a href="<?php echo esc_url($permalink); ?>"><?php echo esc_html($author_name); ?></a>
    </h3>

    <?php if ($author_role) : ?>
        <div class="tg-label" style="color: var(--flame); margin-bottom: 1rem;"><?php echo esc_html($author_role); ?></div>
    <?php endif; ?>

    <?php if (!empty($author_bio)) : ?>
        <p class="tg-auteur-bio"><?php echo esc_html(wp_trim_words($author_bio, 20, '…')); ?></p>
    <?php endif; ?>

    <a href="<?php echo esc_url($permalink); ?>" class="tg-auteur-lien">Tous ses articles &rarr;</a>
</div>
