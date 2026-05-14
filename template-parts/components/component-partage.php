<?php
/**
 * Tangalt — Composant Partage (Section 7)
 * Affiche la barre de partage et la référence de la semaine éditoriale.
 */
if (!defined('ABSPATH')) {
    exit;
}

$s = tangalt_semaine_editoriale();
?>
<div class="tg-actions-bar">
    <div class="tg-share-links">
        <span class="tg-share-label">Partager</span>
        <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?php echo urlencode(get_permalink()); ?>" 
           target="_blank" 
           rel="noopener" 
           class="tg-share-btn">LinkedIn</a>
        <a href="https://x.com/intent/tweet?url=<?php echo urlencode(get_permalink()); ?>&text=<?php echo urlencode(get_the_title()); ?>" 
           target="_blank" 
           rel="noopener" 
           class="tg-share-btn">X</a>
        <button class="tg-share-btn" 
                onclick="navigator.clipboard.writeText('<?php echo esc_js(get_permalink()); ?>');this.textContent='Copié\u00A0\u2713';">
            Copier
        </button>
    </div>
    <span class="tg-edition-ref">
        Semaine&nbsp;<?php echo esc_html($s['semaine']); ?> &middot; <?php echo esc_html($s['lundi']); ?> &ndash; <?php echo esc_html($s['dimanche']); ?>
    </span>
</div>
