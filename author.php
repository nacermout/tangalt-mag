<?php
/**
 * Template Name: Profil Auteur
 * ----------------------------------------------------
 * Affiche la biographie de l'auteur, ses statistiques et ses articles.
 * No emoji.
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();

$author = get_queried_object();
$author_id = $author->ID;
$author_name = get_the_author_meta('display_name', $author_id);
$author_bio = get_the_author_meta('description', $author_id);
$author_initials = tangalt_get_initials($author_name);

// Statistiques
$post_count = count_user_posts($author_id);
$register_date = date_i18n('Y', strtotime($author->user_registered));

// ACF (Optionnel, selon votre config)
$author_role = get_the_author_meta('user_role', $author_id) ?: 'Contributeur Tangalt'; 
$author_avatar = get_field('avatar_portrait', 'user_' . $author_id); // S'il y a un champ ACF avatar
?>

<main class="author-page-wrapper">

  <!-- Hero Auteur -->
  <section class="profil-hero">
    <div class="ph-inner">
      <div class="ph-grid">
        <div class="ph-portrait">
          <?php if ($author_avatar) : ?>
            <img src="<?php echo esc_url($author_avatar['url']); ?>" alt="<?php echo esc_attr($author_name); ?>" />
          <?php else : ?>
            <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;background:var(--surface);">
              <?php echo tangalt_icon_geo('losange', 'var(--tam-light)', 60); ?>
              <span style="position:absolute; color:#fff; font-family:'EB Garamond',serif; font-weight:700; font-size:1.5rem;"><?php echo esc_html($author_initials); ?></span>
            </div>
          <?php endif; ?>
        </div>
        <div>
          <div class="ph-badge">Plume de Tangalt</div>
          <h1 class="ph-nom"><?php echo esc_html($author_name); ?></h1>
          <div class="ph-role"><?php echo esc_html($author_role); ?></div>
          
          <div class="ph-stats">
            <div class="ps">
              <span class="ps-n"><?php echo esc_html($post_count); ?></span>
              <span class="ps-l">Articles publiés</span>
            </div>
            <div class="ps">
              <span class="ps-n"><?php echo esc_html($register_date); ?></span>
              <span class="ps-l">Membre depuis</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Onglets Simples -->
  <div class="profil-tabs">
    <div class="profil-tabs-i">
      <button class="ptab active">Biographie &amp; Articles</button>
    </div>
  </div>

  <div class="pb">
    <div class="bio-layout">
      <!-- Colonne Principale : Biographie -->
      <div class="bio-text">
        <?php if (!empty($author_bio)) : ?>
          <?php echo wpautop(esc_html($author_bio)); ?>
        <?php else : ?>
          <p style="font-style: italic;">Aucune biographie n'est renseignée pour ce membre.</p>
        <?php endif; ?>
      </div>

      <!-- Sidebar Fiche technique rapide -->
      <aside class="bio-aside">
        <div class="bio-fiche">
          <div class="bf-label">Contact</div>
          <div class="bf-val"><?php echo esc_html($author_name); ?> est accessible via la rédaction de Tangalt.</div>
        </div>
        <?php 
        $url = get_the_author_meta('user_url', $author_id);
        if ($url) : ?>
          <div class="bio-fiche">
            <div class="bf-label">Site Web</div>
            <div class="bf-val"><a href="<?php echo esc_url($url); ?>" target="_blank" rel="noopener noreferrer" style="text-decoration:underline; color:var(--flame);">Consulter →</a></div>
          </div>
        <?php endif; ?>
      </aside>
    </div>

    <!-- Liste des Articles -->
    <div class="sd"><h3>Derniers articles publiés dans Tangalt</h3></div>
    
    <?php if (have_posts()) : ?>
      <div class="auteur-articles">
        <?php while (have_posts()) : the_post(); 
          // Genre icon metadata
          $genres = get_the_terms(get_the_ID(), 'genre');
          $genre_slug = ($genres && !is_wp_error($genres)) ? $genres[0]->slug : 'billet';
          $genre_name = ($genres && !is_wp_error($genres)) ? $genres[0]->name : 'Article';
          list($shape, $color, $is_outline) = tangalt_genre_icon($genre_slug);
          $read_time = get_field('lecture_min') ?: '5';
        ?>
          <a href="<?php the_permalink(); ?>" class="aa">
            <div class="aa-genre">
              <?php echo tangalt_icon_geo($shape, $color, 10, $is_outline); ?>
              <span style="color:<?php echo esc_attr($color); ?>;"><?php echo esc_html($genre_name); ?></span>
            </div>
            <h4 class="aa-titre"><?php the_title(); ?></h4>
            <div class="aa-date"><?php echo get_the_date('j F Y'); ?> &middot; <?php echo esc_html($read_time); ?> min</div>
          </a>
        <?php endwhile; ?>
      </div>
      
      <!-- Pagination si nécessaire -->
      <div class="pagination" style="margin-top: 2rem;">
        <?php the_posts_pagination(); ?>
      </div>

    <?php else : ?>
      <p style="font-family:'EB Garamond',serif;font-style:italic;color:var(--ink-faint);">Aucun article n'a encore été publié par cet auteur.</p>
    <?php endif; ?>

  </div>
</main>

<?php
get_footer();
