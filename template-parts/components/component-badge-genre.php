<?php
/**
 * Tangalt — Composant Badge de Genre (Section 7.3)
 * Emplacement : template-parts/components/component-badge-genre.php
 */
if (!defined('ABSPATH')) {
    exit;
}

$genres = get_the_terms(get_the_ID(), 'genre');
if (!empty($genres) && !is_wp_error($genres)) :
    $genre = reset($genres);
?>
<a href="<?php echo esc_url(get_term_link($genre)); ?>" class="tg-badge">
    <?php echo esc_html($genre->name); ?>
</a>
<?php endif; ?>
