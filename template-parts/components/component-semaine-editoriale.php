<?php
/**
 * Composant : Semaine Éditoriale (Taxonomie structurelle)
 * ----------------------------------------------------
 * Format : Semaine [N ISO] · du [lundi] au [dimanche] [année].
 * Cliquable en 3 : Semaine -> archive hebdo, mois -> archive mois, année -> archive année.
 * Typo : Fira Sans gris muted / orange hover.
 */

if (!defined('ABSPATH')) {
    exit;
}

$post_time = get_the_time('U');
$p_year = date('Y', $post_time);
$p_month = date('m', $post_time);
$p_week = date('W', $post_time);
$p_year_iso = date('o', $post_time);

$year_link = get_year_link($p_year);
$month_link = get_month_link($p_year, $p_month);
$week_link = home_url("/?year={$p_year_iso}&w={$p_week}");

$dto = new DateTime();
$dto->setISODate($p_year_iso, $p_week);
$start_stamp = $dto->getTimestamp();
$dto->modify('+6 days');
$end_stamp = $dto->getTimestamp();

$start_d = date_i18n('j', $start_stamp);
$start_m = date_i18n('F', $start_stamp);
$end_d = date_i18n('j', $end_stamp);
$end_m = date_i18n('F', $end_stamp);

$date_str = ($start_m === $end_m) ? "du $start_d au $end_d" : "du $start_d $start_m au $end_d";
?>

<div class="component-semaine-editoriale" style="font-family: 'Fira Sans', sans-serif; font-size: 0.68rem; color: var(--ink-dim); font-weight: 600; text-transform: uppercase; letter-spacing: 0.12em; line-height: 1.6; white-space: nowrap;">

    <a href="<?php echo esc_url($week_link); ?>" style="color: var(--ink); text-decoration: none; font-weight: 700; transition: color 0.15s;" onmouseover="this.style.color='#FF7518'" onmouseout="this.style.color='var(--ink)'">
        Semaine <?php echo esc_html($p_week); ?>
    </a> 
    <span style="margin: 0 0.3rem; opacity: 0.4;">&middot;</span> 
    <?php echo esc_html($date_str); ?> 
    <a href="<?php echo esc_url($month_link); ?>" style="color: inherit; text-decoration: none; font-weight: 600; transition: color 0.15s;" onmouseover="this.style.color='#FF7518'" onmouseout="this.style.color='inherit'">
        <?php echo esc_html($end_m); ?>
    </a> 
    <a href="<?php echo esc_url($year_link); ?>" style="color: inherit; text-decoration: none; font-weight: 600; transition: color 0.15s;" onmouseover="this.style.color='#FF7518'" onmouseout="this.style.color='inherit'">
        <?php echo esc_html($p_year); ?>
    </a>
</div>
