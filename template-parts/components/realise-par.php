<?php
/**
 * Template Part — Bloc "Réalisé par" (Co-auteurs)
 * ----------------------------------------------------
 * Affiché uniquement si un article possède plusieurs co-auteurs
 * (via le groupe ACF 'co_auteurs').
 * No emoji.
 */

if (!defined('ABSPATH')) {
    exit;
}

$co_auteurs = get_field('co_auteurs');

// Déduction du label selon le genre éditorial ou la catégorie
$genre_terms = get_the_terms(get_the_ID(), 'genre');
$genre_slug = 'reportage';
if (!empty($genre_terms) && !is_wp_error($genre_terms)) {
    $genre_slug = $genre_terms[0]->slug;
}

$label = esc_html__('Article co-réalisé par', 'tangalt-mag');
if ($genre_slug === 'dossier') {
    $label = esc_html__('Dossier réalisé par', 'tangalt-mag');
} elseif ($genre_slug === 'reportage') {
    $label = esc_html__('Reportage réalisé par', 'tangalt-mag');
}

if ($co_auteurs && is_array($co_auteurs) && count($co_auteurs) >= 1) :
?>
<div class="realise-par" style="display: flex; flex-wrap: wrap; align-items: center; gap: 0.8rem; margin: 1.5rem 0; font-family: 'Fira Sans', sans-serif; font-size: 0.65rem; text-transform: uppercase;">
  <span class="rp-label" style="color: var(--flame); font-weight: 500; letter-spacing: 0.1em;"><?php echo esc_html($label); ?></span>
  <span class="rp-sep" style="color: var(--border);">&middot;</span>
  
  <?php 
  foreach ($co_auteurs as $i => $co) :
      $user = isset($co['co_auteur_id']) ? $co['co_auteur_id'] : null;
      if (!$user) {
          continue;
      }
      
      // Si $user est un ID numérique, on récupère l'objet WP_User
      if (is_numeric($user)) {
          $user = get_userdata($user);
      }
      
      if (!($user instanceof WP_User)) {
          continue;
      }
      
      $role = isset($co['role']) ? $co['role'] : '';
      $initials = tangalt_get_initials($user->display_name);
      $permalink = get_author_posts_url($user->ID);
      
      if ($i > 0) {
          echo '<span class="rp-sep" style="color: var(--border); margin: 0 0.3rem;">&amp;</span>';
      }
  ?>
      <div class="rp-author" style="display: inline-flex; align-items: center; gap: 0.4rem;">
        <!-- Petit avatar d'initiales rond -->
        <div class="rp-av" style="display: flex; align-items: center; justify-content: center; width: 22px; height: 22px; background-color: var(--card); border: 1px solid var(--border); border-radius: 50% !important;">
          <span style="font-family: 'EB Garamond', serif; font-size: 0.6rem; font-weight: 700; color: var(--ink-dim); border-radius: 50% !important;"><?php echo esc_html($initials); ?></span>
        </div>
        
        <a href="<?php echo esc_url($permalink); ?>" class="rp-name" style="color: var(--ink); font-weight: 500; transition: color 0.12s;">
          <?php echo esc_html($user->display_name); ?>
        </a>
        
        <?php if (!empty($role)) : ?>
            <span class="rp-role" style="color: var(--ink-faint); lowercase; text-transform: none; font-style: italic;">
              (&middot; <?php echo esc_html($role); ?>)
            </span>
        <?php endif; ?>
      </div>
  <?php endforeach; ?>
</div>
<?php endif; ?>
