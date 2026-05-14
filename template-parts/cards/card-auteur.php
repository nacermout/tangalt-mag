<?php
/**
 * Template Part — Carte d'auteur (Grille Portait/Auteurs)
 * ----------------------------------------------------
 * Affiche un portrait synthétique d'auteur avec son avatar géométrique.
 * No emoji.
 */

if (!defined('ABSPATH')) {
    exit;
}

$user_id = isset($args['user_id']) ? intval($args['user_id']) : get_the_author_meta('ID');
$userdata = get_userdata($user_id);

if ($userdata) :
    $display_name = $userdata->display_name;
    $author_role  = get_user_meta($user_id, 'author_role', true) ?: 'Contributeur';
    $author_bio   = get_user_meta($user_id, 'description', true) ?: 'Plume régulière de Tangalt.';
    $permalink    = get_author_posts_url($user_id);
?>

<div class="tangalt-card-auteur" style="background-color: var(--bg); border: 1px solid var(--border-light); padding: 1.8rem; display: flex; flex-direction: column; align-items: center; text-align: center; gap: 1rem; transition: background-color 0.15s, border-color 0.15s; cursor: pointer;" onclick="window.location='<?php echo esc_url($permalink); ?>';">
  
  <!-- Avatar géométrique personnalisé -->
  <div class="author-avatar" style="border-radius: 50% !important;">
    <?php echo tangalt_author_avatar_geo($user_id, 64); ?>
  </div>

  <!-- Identité -->
  <div class="author-identity">
    <h3 class="author-name" style="font-family: 'EB Garamond', serif; font-size: 1.3rem; font-weight: 700; color: var(--ink); margin: 0 0 0.2rem 0;">
      <a href="<?php echo esc_url($permalink); ?>" style="color: inherit; transition: color 0.12s;">
        <?php echo esc_html($display_name); ?>
      </a>
    </h3>
    
    <span class="author-role" style="font-family: 'Fira Sans', sans-serif; font-size: 0.58rem; letter-spacing: 0.15em; text-transform: uppercase; color: var(--flame); font-weight: 500;">
      <?php echo esc_html($author_role); ?>
    </span>
  </div>

  <!-- Biographie courte -->
  <p class="author-bio" style="font-family: 'EB Garamond', serif; font-size: 0.95rem; line-height: 1.4; color: var(--ink-dim); font-style: italic; margin: 0;">
    <?php echo esc_html(wp_trim_words($author_bio, 15, '…')); ?>
  </p>

  <!-- CTA Voir les articles -->
  <a href="<?php echo esc_url($permalink); ?>" class="author-cta" style="margin-top: auto; font-family: 'Fira Sans', sans-serif; font-size: 0.6rem; letter-spacing: 0.1em; text-transform: uppercase; color: var(--ember); border-bottom: 1px solid var(--border); padding-bottom: 0.1rem; font-weight: 500; transition: color 0.12s, border-color 0.12s;">
    Lire ses écrits &rarr;
  </a>

</div>

<style>
  .tangalt-card-auteur:hover {
    background-color: var(--surface) !important;
    border-color: var(--border) !important;
  }
  .tangalt-card-auteur:hover .author-name a {
    color: var(--flame) !important;
  }
  .tangalt-card-auteur:hover .author-cta {
    color: var(--flame) !important;
    border-color: var(--flame) !important;
  }
</style>

<?php endif; ?>
