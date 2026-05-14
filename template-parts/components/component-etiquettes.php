<?php
/**
 * Tangalt — Composant Liste des Étiquettes (Section 7.5)
 * Emplacement : template-parts/components/component-etiquettes.php
 */
if (!defined('ABSPATH')) {
    exit;
}

$etiquettes = get_the_terms(get_the_ID(), 'etiquette');
if (!empty($etiquettes) && !is_wp_error($etiquettes)) :
?>
<div class="tg-etiquettes">
    <?php foreach ($etiquettes as $et) : ?>
        <a href="<?php echo esc_url(get_term_link($et)); ?>" class="tg-etiquette-tag">
            #<?php echo esc_html($et->name); ?>
        </a>
    <?php endforeach; ?>
</div>
<?php endif; ?>
