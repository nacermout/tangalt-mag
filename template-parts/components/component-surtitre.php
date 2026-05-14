<?php
/**
 * Tangalt — Composant Surtitre (Section 7.7)
 * Emplacement : template-parts/components/component-surtitre.php
 */
if (!defined('ABSPATH')) {
    exit;
}

$surtitre = '';
if (function_exists('get_field')) {
    // Priorité au slug officiel du PDF 'article_surtitre', fallback sur 'tg_surtitre'
    $surtitre = get_field('article_surtitre') ?: get_field('tg_surtitre');
}
if (empty($surtitre)) {
    $surtitre = get_post_meta(get_the_ID(), 'article_surtitre', true) ?: get_post_meta(get_the_ID(), 'tg_surtitre', true);
}

if (!empty($surtitre)) : ?>
<div class="tg-surtitre-wrapper">
    <div class="tg-surtitre"><?php echo esc_html($surtitre); ?></div>
    <hr class="rule-primary tg-surtitre-rule">
</div>
<?php endif; ?>
