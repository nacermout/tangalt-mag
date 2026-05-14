<?php
/**
 * Template Part — Sidebar Auteur Collante
 * ----------------------------------------------------
 * Affichée à droite de l'article sur grand écran.
 * Comporte l'avatar géo, la bio, et les 3 derniers articles.
 * No emoji.
 */

if (!defined('ABSPATH')) {
    exit;
}

$author_id = get_the_author_meta('ID');
$author_name = get_the_author();
// 1. Rôle : Priorité absolue au champ Personnalisé du profil, sinon fallback Contributeur
$author_role = get_field('author_role', 'user_' . $author_id) ?: 'Contributeur';
// 2. Bio : Si vide, on ne met plus de fallback forcé "Plume régulière"
$author_bio  = get_the_author_meta('description');
$permalink   = get_author_posts_url($author_id);

// 3. Photo de profil (Priorité au profil natif ACF)
$author_image = '';
$native_avatar = get_field('custom_avatar', 'user_' . $author_id);
if (!empty($native_avatar)) {
    $author_image = $native_avatar['url'];
}

// Fallback sécuritaire pour compatibilité héritée (Taxonomie)
$guest_terms = get_the_terms(get_the_ID(), 'auteur_invite');
$is_guest = false;

if (empty($author_image) && !empty($guest_terms) && !is_wp_error($guest_terms)) {
    $primary_guest = $guest_terms[0];
    $term_image = get_field('auteur_image', $primary_guest);
    if (!empty($term_image)) {
        $author_image = $term_image['url'];
    }
}
if (!empty($guest_terms) && !is_wp_error($guest_terms)) {
    $is_guest = true;
    $primary_guest = $guest_terms[0];
}

$initials = tangalt_get_initials($author_name);

// Requête pour les 3 derniers articles (si auteur WP, requête classique, si Guest, requête par taxonomie)
$query_args = array(
    'posts_per_page' => 3,
    'post__not_in'   => array(get_the_ID()),
    'orderby'        => 'date',
    'order'          => 'DESC',
);

if ($is_guest) {
    $query_args['tax_query'] = array(
        array(
            'taxonomy' => 'auteur_invite',
            'field'    => 'slug',
            'terms'    => $primary_guest->slug,
        ),
    );
} else {
    $query_args['author'] = $author_id;
}

$sidebar_query = new WP_Query($query_args);
?>

<aside class="tangalt-sidebar-author" style="width: 240px; position: sticky; top: 140px; display: flex; flex-direction: column; gap: 1.5rem; align-self: start;">
  
  <!-- Bloc Profil -->
  <div class="sidebar-profile" style="display: flex; flex-direction: column; align-items: center; text-align: center; gap: 0.8rem; border-bottom: 1px solid var(--border-light); padding-bottom: 1.5rem;">
    <!-- Avatar Force Circle -->
    <div class="author-avatar" style="width: 72px; height: 72px; border-radius: 50% !important; overflow: hidden; display: flex; align-items: center; justify-content: center; background: var(--card); border: 1px solid var(--border);">
      <?php if (!empty($author_image)) : ?>
        <img src="<?php echo esc_url($author_image); ?>" alt="<?php echo esc_attr($author_name); ?>" style="width: 100%; height: 100%; object-fit: cover;">
      <?php else : ?>
        <!-- Force circular style over the default diamond from the avatar-geo output -->
        <div style="transform: scale(1.2); clip-path: circle(50%); border-radius: 50%;">
          <?php echo tangalt_author_avatar_geo($author_id, 72); ?>
        </div>
      <?php endif; ?>
    </div>
    
    <div>
      <h3 style="font-family: 'EB Garamond', serif; font-size: 1.2rem; font-weight: 700; margin: 0 0 0.1rem 0;">
        <a href="<?php echo esc_url($permalink); ?>" style="color: var(--ink); transition: color 0.12s;">
          <?php echo esc_html($author_name); ?>
        </a>
      </h3>
      <span style="font-family: 'Fira Sans', sans-serif; font-size: 0.58rem; letter-spacing: 0.15em; text-transform: uppercase; color: var(--flame); font-weight: 600;">
        <?php echo esc_html($author_role); ?>
      </span>
    </div>

    <?php if (!empty(trim($author_bio))) : ?>
    <p style="font-family: 'EB Garamond', serif; font-size: 0.9rem; line-height: 1.4; color: var(--ink-dim); font-style: italic; margin: 0;">
      <?php echo esc_html(wp_trim_words($author_bio, 20, '…')); ?>
    </p>
    <?php endif; ?>
    
    <a href="<?php echo esc_url($permalink); ?>" style="font-family: 'Fira Sans', sans-serif; font-size: 0.58rem; letter-spacing: 0.1em; text-transform: uppercase; color: var(--ember); font-weight: 600; width: fit-content; border-bottom: 1px solid var(--border); padding-bottom: 0.1rem; margin-top: 0.2rem;">
      Tous ses articles &rarr;
    </a>
  </div>

  <!-- Bloc Dernières publications -->
  <div class="sidebar-articles">
    <h4 style="font-family: 'Fira Sans', sans-serif; font-size: 0.55rem; letter-spacing: 0.18em; text-transform: uppercase; color: var(--ink-faint); margin: 0 0 1rem 0; padding-bottom: 0.4rem; border-bottom: 1px solid var(--border-light);">
      Derniers articles
    </h4>
    
    <?php if ($sidebar_query->have_posts()) : ?>
        <div style="display: flex; flex-direction: column; gap: 1rem;">
          <?php 
          while ($sidebar_query->have_posts()) : $sidebar_query->the_post(); 
              // Résolution d'icône pour l'article
              $categories = get_the_category();
              $cat_slug = !empty($categories) ? $categories[0]->slug : 'article';
              
              $genre_terms = get_the_terms(get_the_ID(), 'genre');
              if (!empty($genre_terms) && !is_wp_error($genre_terms)) {
                  $cat_slug = $genre_terms[0]->slug;
              }
              
              $icon_data = tangalt_genre_icon($cat_slug);
              $shape = $icon_data[0];
              $color = $icon_data[1];
              $outline = $icon_data[2];
          ?>
              <div class="sidebar-article-item" style="display: flex; flex-direction: column; gap: 0.2rem; border-bottom: 1px solid var(--border-light); padding-bottom: 0.8rem;" onclick="window.location='<?php the_permalink(); ?>';">
                <span class="sidebar-art-date" style="font-family: 'Fira Sans', sans-serif; font-size: 0.52rem; color: var(--ink-faint); text-transform: uppercase;"><?php echo esc_html(get_the_date('j F Y')); ?></span>
                
                <h5 class="sidebar-art-title" style="font-family: 'EB Garamond', serif; font-size: 0.95rem; font-weight: 600; line-height: 1.3; margin: 0; color: var(--ink); transition: color 0.12s; cursor: pointer;">
                  <a href="<?php the_permalink(); ?>" style="color: inherit;">
                    <?php echo esc_html(wp_trim_words(get_the_title(), 10, '…')); ?>
                  </a>
                </h5>
                
                <div class="sidebar-art-genre" style="display: flex; align-items: center; gap: 0.3rem; margin-top: 0.1rem;">
                  <?php echo tangalt_icon_geo($shape, $color, 12, $outline); ?>
                  <span style="font-family: 'Fira Sans', sans-serif; font-size: 0.5rem; letter-spacing: 0.05em; text-transform: uppercase; color: <?php echo esc_attr($color); ?>;"><?php echo esc_html(get_the_category()[0]->name ?? 'Article'); ?></span>
                </div>
              </div>
          <?php 
          endwhile; 
          wp_reset_postdata(); 
          ?>
        </div>
    <?php else : ?>
        <p style="font-family: 'EB Garamond', serif; font-size: 0.9rem; font-style: italic; color: var(--ink-faint); margin: 0;">
          Aucun autre article publié.
        </p>
    <?php endif; ?>
  </div>

</aside>

<style>
  .sidebar-article-item:last-child {
    border-bottom: none !important;
    padding-bottom: 0 !important;
  }
  .sidebar-article-item:hover .sidebar-art-title a {
    color: var(--flame) !important;
  }
</style>
