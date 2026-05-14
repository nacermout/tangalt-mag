<?php
/**
 * Composant : Étiquettes (Taxonomie Secondaire)
 * ----------------------------------------------------
 * Rendu : Ligne en bas de l'article précédée de "Étiquettes :".
 * Typo : Fira Sans gris muted.
 */

if (!defined('ABSPATH')) {
    exit;
}

if (has_tag()) :
    $tags = get_the_tags();
?>
<div class="component-etiquettes" style="display: flex; align-items: center; flex-wrap: wrap; font-family: 'Fira Sans', sans-serif; font-size: 0.78rem; margin: 0.2rem 0 2rem 0; padding-bottom: 0.5rem; gap: 0.6rem; width: 100%;">
    <span class="etiquettes-label" style="text-transform: uppercase; letter-spacing: 0.15em; font-weight: 700; color: var(--flame); opacity: 0.9; margin-right: 0.4rem;">Étiquettes :</span>
    <div class="etiquettes-list" style="display: flex; flex-wrap: wrap; gap: 0.7rem; align-items: center;">
        <?php 
        if ($tags) {
            foreach ($tags as $index => $tag) {
                $sep = ($index < count($tags) - 1) ? '<span style="color: var(--border); margin: 0 0.2rem; opacity: 0.6;">&middot;</span>' : '';
                echo '<a href="' . esc_url(get_tag_link($tag->term_id)) . '" style="color: var(--ink); font-weight: 600; text-decoration: none; transition: all 0.15s; letter-spacing: 0.02em;" onmouseover="this.style.color=\'#FF7518\'" onmouseout="this.style.color=\'var(--ink)\'">' . esc_html($tag->name) . '</a>' . $sep;
            }
        }
        ?>

    </div>
</div>
<?php 
endif; 
?>
