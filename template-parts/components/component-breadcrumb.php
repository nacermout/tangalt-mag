<?php
/**
 * Tangalt — Composant Fil d'Ariane (Section 7.1)
 * Emplacement : template-parts/components/component-breadcrumb.php
 */
if (!defined('ABSPATH')) {
    exit;
}

$genres = get_the_terms(get_the_ID(), 'genre');
$genre = (!empty($genres) && !is_wp_error($genres)) ? reset($genres) : null;
?>
<nav class="tg-breadcrumb" aria-label="Fil d'Ariane">
    <a href="<?php echo esc_url(home_url('/')); ?>">Accueil</a>
    <?php if ($genre) : ?>
        <span class="tg-breadcrumb-sep">/</span>
        <a href="<?php echo esc_url(get_term_link($genre)); ?>"><?php echo esc_html($genre->name); ?></a>
    <?php endif; ?>
    <span class="tg-breadcrumb-sep">/</span>
    <span class="tg-breadcrumb-current"><?php the_title(); ?></span>
</nav>
