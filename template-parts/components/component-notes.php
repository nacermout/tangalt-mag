<?php
/**
 * Tangalt — Composant Notes de bas de page (Section 7)
 * Récupère les notes du champ ACF 'footnotes_text' (une note par ligne) et les affiche numérotées.
 */
if (!defined('ABSPATH')) {
    exit;
}

$footnotes = get_field('footnotes_text');
if (empty($footnotes)) {
    return;
}

$notes = array_filter(array_map('trim', explode("\n", $footnotes)));
if (empty($notes)) {
    return;
}
?>
<div class="tg-notes">
    <div class="tg-notes-label">Notes</div>
    <?php foreach (array_values($notes) as $i => $fn) : ?>
        <div class="tg-note-item">
            <span class="tg-note-num"><?php echo ($i + 1); ?>.</span>
            <span class="tg-note-content"><?php echo wp_kses_post($fn); ?></span>
        </div>
    <?php endforeach; ?>
</div>
