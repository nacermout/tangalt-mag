<?php
/**
 * Composant : Sidebar Auteur (Global)
 * ----------------------------------------------------
 * Rendu unique en colonne droite.
 * Intègre : La semaine éditoriale, l'avatar cerclé orange, le nom, le titre, et le lien archive.
 */

if (!defined('ABSPATH')) {
    exit;
}

$author_id = get_the_author_meta('ID');
$author_name = get_the_author();
$author_role = get_field('author_role', 'user_' . $author_id) ?: 'Contributeur';
$permalink   = get_author_posts_url($author_id);

// Récupération Photo de profil (ACF Profil natif)
$author_image = '';
$native_avatar = get_field('custom_avatar', 'user_' . $author_id);
if (!empty($native_avatar)) {
    $author_image = $native_avatar['url'];
}

// Fallback Invité
$guest_terms = get_the_terms(get_the_ID(), 'auteur_invite');
if (empty($author_image) && !empty($guest_terms) && !is_wp_error($guest_terms)) {
    $term_image = get_field('auteur_image', $guest_terms[0]);
    if (!empty($term_image)) {
        $author_image = $term_image['url'];
    }
}
?>

<aside class="component-sidebar-auteur" style="width: 240px; position: sticky; top: 155px; display: flex; flex-direction: column; gap: 1rem; align-self: flex-start; margin: 0 auto;">




    <!-- 1. Numéro Éditorial -->
    <div class="sidebar-week-block" style="border-bottom: 1px solid var(--border-light); padding-bottom: 1.2rem; width: 100%; text-align: center;">
        <?php get_template_part('template-parts/components/component-semaine-editoriale'); ?>
    </div>

    <!-- 2. Carte Profil Auteur RE-CENTRÉE -->
    <div class="sidebar-profile-block" style="display: flex; flex-direction: column; align-items: center; text-align: center; gap: 1.2rem; width: 100%;">
        
        <!-- Le Cercle Ultime, 110px, Sans aucunes autres bordures mystérieuses -->
        <div class="author-circle-frame" style="width: 110px; height: 110px; min-width: 110px; min-height: 110px; border-radius: 50% !important; border: 0.5px solid rgba(0,0,0,0.12) !important; overflow: hidden !important; display: flex; align-items: center; justify-content: center; padding: 0; margin: 0 auto; background: transparent; box-shadow: none;">
            <div style="width: 100%; height: 100%; border-radius: 50% !important; border: none !important; overflow: hidden !important; display: flex; align-items: center; justify-content: center;">
                <?php if (!empty($author_image)) : ?>
                    <img src="<?php echo esc_url($author_image); ?>" alt="<?php echo esc_attr($author_name); ?>" style="width: 100%; height: 100%; object-fit: cover; border-radius: 50% !important; border: none !important;">
                <?php else : ?>
                    <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; border-radius: 50% !important; overflow: hidden !important; border: none !important; transform: scale(1.1);">
                        <?php echo tangalt_author_avatar_geo($author_id, 110); ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>



        <!-- Identité -->
        <div style="display: flex; flex-direction: column; gap: 0.2rem;">
            <h3 style="font-family: 'EB Garamond', serif; font-size: 1.25rem; font-weight: 700; color: var(--ink); margin: 0;">
                <?php echo esc_html($author_name); ?>
            </h3>
            <span style="font-family: 'Fira Sans', sans-serif; font-size: 0.6rem; text-transform: uppercase; letter-spacing: 0.15em; color: #FF7518; font-weight: 600;">
                <?php echo esc_html($author_role); ?>
            </span>
        </div>

        <!-- Lien direct cliquable -->
        <a href="<?php echo esc_url($permalink); ?>" style="font-family: 'Fira Sans', sans-serif; font-size: 0.6rem; letter-spacing: 0.1em; text-transform: uppercase; color: var(--ink-dim); font-weight: 600; text-decoration: none; border-bottom: 1px solid #FF7518; padding-bottom: 0.2rem; transition: color 0.15s;" onmouseover="this.style.color='#FF7518'" onmouseout="this.style.color='var(--ink-dim)'">
            Tous ses articles &rarr;
        </a>
    </div>

</aside>
