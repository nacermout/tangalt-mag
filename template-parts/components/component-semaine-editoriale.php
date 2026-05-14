<?php
/**
 * Tangalt — Composant Encadré de Semaine Éditoriale (Section 7.6)
 * Emplacement : template-parts/components/component-semaine-editoriale.php
 */
if (!defined('ABSPATH')) {
    exit;
}

if (function_exists('tangalt_semaine_editoriale')) {
    $sem = tangalt_semaine_editoriale(get_the_ID());
?>
<div class="tg-semaine-wrap">
    <div class="tg-semaine-label">Semaine <?php echo esc_html($sem['semaine']); ?></div>
    <div class="tg-semaine-dates"><?php echo esc_html($sem['lundi']); ?> &mdash; <?php echo esc_html($sem['dimanche']); ?></div>
    <a href="<?php echo esc_url($sem['url_sem']); ?>" class="tg-semaine-link">Voir les archives &rarr;</a>
</div>
<?php } ?>
