<?php
/**
 * Tangalt Magazine — front-page.php
 * Page d'accueil fidele a la maquette tangalt-homepage.html.
 * No emoji.
 */
if (!defined('ABSPATH')) exit;
get_header();

$dossier_query = new WP_Query(array('post_type'=>'post','posts_per_page'=>1,'tax_query'=>array(array('taxonomy'=>'genre','field'=>'slug','terms'=>'dossier'))));
$poeme_query = new WP_Query(array('post_type'=>'post','posts_per_page'=>1,'tax_query'=>array(array('taxonomy'=>'genre','field'=>'slug','terms'=>'poesie'))));
$poemes_list = new WP_Query(array('post_type'=>'post','posts_per_page'=>3,'tax_query'=>array(array('taxonomy'=>'genre','field'=>'slug','terms'=>'poesie'))));
$chronique_query = new WP_Query(array('post_type'=>'post','posts_per_page'=>3,'tax_query'=>array(array('taxonomy'=>'genre','field'=>'slug','terms'=>array('chronique','billet'),'operator'=>'IN'))));
$entretien_query = new WP_Query(array('post_type'=>'post','posts_per_page'=>1,'tax_query'=>array(array('taxonomy'=>'genre','field'=>'slug','terms'=>'grand-entretien'))));
?>

<!-- Bande edition du jour -->
<div class="edition-band">
  <div class="edition-inner">
    <span class="edition-date"><?php echo esc_html(date_i18n('l j F Y')); ?> &middot; Edition hebdomadaire</span>
    <form role="search" method="get" class="edition-search" action="<?php echo esc_url(home_url('/')); ?>">
      <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
      <input type="search" placeholder="Rechercher dans Tangalt…" value="<?php echo get_search_query(); ?>" name="s" aria-label="Rechercher" required />
    </form>
    <span class="edition-rubrique">A la une cette semaine</span>
  </div>
</div>

<main id="main" role="main">

<?php
// ── REQUÊTE HERO ADAPTATIF (Design Update Section 2.1) ──
$lundi = strtotime('monday this week');
$hero_query = new WP_Query(array(
    'posts_per_page' => 9,
    'date_query'     => array(
        array('after' => date('Y-m-d', $lundi), 'inclusive' => true),
    ),
    'orderby'        => 'date',
    'order'          => 'DESC',
));

// Sécurité : S'il n'y a aucun article cette semaine, on récupère les 9 derniers 
// pour ne pas laisser la homepage vide.
if (!$hero_query->have_posts()) {
    $hero_query = new WP_Query(array(
        'posts_per_page' => 9,
        'orderby'        => 'date',
        'order'          => 'DESC',
    ));
}

$count = $hero_query->post_count;
$hero_grid_class = 'hg-' . min(max($count, 1), 9);
?>

<section class="hero-section">
  <div class="hero-outer">
    <div class="hero-grid <?php echo esc_attr($hero_grid_class); ?>">
      <?php 
      $card_idx = 0;
      while ($hero_query->have_posts()) : $hero_query->the_post(); 
        $card_idx++;
        
        // Métadonnées Genre
        $genres = get_the_terms(get_the_ID(), 'genre');
        $genre_slug = ($genres && !is_wp_error($genres)) ? $genres[0]->slug : 'billet';
        $genre_name = ($genres && !is_wp_error($genres)) ? $genres[0]->name : 'Article';
        
        // Récupération Icône via tangalt_genre_icon existant
        list($shape, $color, $is_outline) = tangalt_genre_icon($genre_slug);
        
        $author_id = get_the_author_meta('ID');
        $initials = tangalt_get_initials(get_the_author());
        $read_time = get_field('lecture_min') ?: '5';
      ?>
        <a href="<?php the_permalink(); ?>" class="ac">
          <!-- Image -->
          <div class="ac-img">
            <?php if (has_post_thumbnail()) : ?>
              <?php the_post_thumbnail('tangalt-card', array('alt' => get_the_title())); ?>
            <?php else : ?>
              <div style="width:100%; height:100%; background:var(--card); display:flex; align-items:center; justify-content:center;">
                <?php echo tangalt_icon_geo($shape, 'var(--border)', 40, $is_outline); ?>
              </div>
            <?php endif; ?>
          </div>
          
          <!-- Corps -->
          <div class="ac-body">
            <div class="ac-genre">
              <?php echo tangalt_icon_geo($shape, $color, 10, $is_outline); ?>
              <span style="color:<?php echo esc_attr($color); ?>"><?php echo esc_html($genre_name); ?></span>
            </div>
            
            <?php 
            $surtitre_val = tangalt_get_surtitre(); 
            if (!empty($surtitre_val)) :
            ?>
              <div class="ac-surtitre" style="font-family:'Fira Sans',sans-serif; font-size:0.9rem; font-weight:600; letter-spacing:0.12em; text-transform:uppercase; color:var(--flame); margin-bottom:0.3rem;">
                <?php echo esc_html($surtitre_val); ?>
              </div>
            <?php endif; ?>

            <h3 class="ac-titre"><?php the_title(); ?></h3>
            
            <?php if ($count === 1) : ?>
              <p class="ac-chapo"><?php echo esc_html(get_field('chapo') ?: wp_trim_words(get_the_excerpt(), 35)); ?></p>
            <?php endif; ?>
            
            <div class="ac-foot">
              <div class="ac-author">
                <div class="ac-av" style="background:<?php echo esc_attr($color); ?>; opacity:0.85;">
                  <span><?php echo esc_html(substr($initials, 0, 2)); ?></span>
                </div>
                <?php the_author(); ?>
              </div>
              <span class="ac-read"><?php echo esc_html($read_time); ?> min</span>
            </div>
          </div>
        </a>
      <?php endwhile; wp_reset_postdata(); ?>
    </div>
  </div>
</section>


<!-- DOSSIER EN COURS -->
<?php if ($dossier_query->have_posts()) : while ($dossier_query->have_posts()) : $dossier_query->the_post(); ?>
<section class="dossier-section" aria-labelledby="dossier-heading">
  <div class="dossier-inner">
    <div>
      <div class="dossier-label" id="dossier-heading"><?php echo esc_html(get_field('dossier_numero') ?: 'Dossier thematique'); ?></div>
      <h2 class="dossier-titre"><?php the_title(); ?></h2>
      <p class="dossier-desc"><?php echo esc_html(get_field('chapo') ?: wp_trim_words(get_the_excerpt(), 30)); ?></p>
      <?php
      $co_auteurs = get_field('co_auteurs');
      if ($co_auteurs && is_array($co_auteurs)) : ?>
        <div class="dossier-contrib">
          <?php foreach ($co_auteurs as $co) :
            $user = isset($co['co_auteur_id']) ? $co['co_auteur_id'] : null;
            if ($user) : ?>
              <span class="contrib-chip"><?php echo esc_html($user->display_name); ?></span>
            <?php endif;
          endforeach; ?>
        </div>
      <?php endif; ?>
      <a href="<?php the_permalink(); ?>" class="dossier-cta">Lire le dossier</a>
    </div>
    <div class="dossier-articles-list">
      <?php
      $articles_lies = get_field('articles_associes');
      if ($articles_lies && is_array($articles_lies)) :
        foreach (array_slice($articles_lies, 0, 5) as $ap) :
          $ap_cats = get_the_category($ap->ID);
          $ap_cat = !empty($ap_cats) ? $ap_cats[0]->name : 'Article';
          $ap_author = get_the_author_meta('display_name', $ap->post_author);
          $initials = tangalt_get_initials($ap_author);
      ?>
          <div class="dossier-article-item" onclick="window.location='<?php echo get_permalink($ap); ?>'">
            <span class="dai-genre"><?php echo esc_html($ap_cat); ?></span>
            <span class="dai-titre"><?php echo esc_html(get_the_title($ap)); ?></span>
            <span class="dai-auteur"><?php echo esc_html($initials); ?></span>
          </div>
      <?php endforeach; endif; ?>
    </div>
  </div>
</section>
<?php endwhile; wp_reset_postdata(); endif; ?>


<!-- CREATION : Poesie + Chroniques -->
<div class="creation-section">
  <!-- Poesie -->
  <div>
    <div class="creation-col-label">Poesie</div>
    <?php if ($poeme_query->have_posts()) : while ($poeme_query->have_posts()) : $poeme_query->the_post(); ?>
      <div class="poeme-vedette">
        <div class="poeme-titre-vedette"><?php the_title(); ?></div>
        <div class="poeme-auteur"><?php the_author(); ?> &middot; <?php echo get_the_date('j F Y'); ?></div>
        <div class="poeme-extrait">
          <?php echo wp_kses_post(wp_trim_words(get_the_content(), 40)); ?>
        </div>
        <a href="<?php the_permalink(); ?>" class="lire-btn">Lire le poeme</a>
      </div>
    <?php endwhile; wp_reset_postdata(); endif; ?>

    <?php if ($poemes_list->have_posts()) : ?>
    <div style="margin-top:1.5rem;">
      <div style="font-family:'Fira Sans',sans-serif;font-size:.55rem;letter-spacing:.18em;text-transform:uppercase;color:var(--ink-faint);margin-bottom:.8rem;padding-bottom:.5rem;border-bottom:1px solid var(--border);">Derniers poemes</div>
      <div style="display:flex;flex-direction:column;gap:.5rem;">
        <?php while ($poemes_list->have_posts()) : $poemes_list->the_post(); ?>
          <div style="display:flex;justify-content:space-between;align-items:baseline;padding:.4rem 0;border-bottom:1px solid var(--border-light);">
            <a href="<?php the_permalink(); ?>" style="font-family:'EB Garamond',serif;font-size:.95rem;color:var(--ink);"><?php the_title(); ?></a>
            <span style="font-family:'Fira Sans',sans-serif;font-size:.58rem;color:var(--ink-faint);"><?php the_author(); ?></span>
          </div>
        <?php endwhile; wp_reset_postdata(); ?>
      </div>
      <a href="<?php echo esc_url(get_term_link('poesie', 'genre')); ?>" class="lire-btn" style="margin-top:1rem;display:inline-flex;">Toute la poesie</a>
    </div>
    <?php endif; ?>
  </div>

  <!-- Chroniques -->
  <div>
    <div class="creation-col-label">Chroniques &amp; Billets</div>
    <?php if ($chronique_query->have_posts()) :
      $chron_num = 47;
      while ($chronique_query->have_posts()) : $chronique_query->the_post();
        $genres = get_the_terms(get_the_ID(), 'genre');
        $genre_name = ($genres && !is_wp_error($genres)) ? $genres[0]->name : 'Chronique';
    ?>
      <div class="chronique-item">
        <div class="chron-num"><?php echo esc_html($chron_num); ?></div>
        <div>
          <div class="chron-genre"><?php echo esc_html($genre_name); ?></div>
          <div class="chron-titre"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></div>
          <div class="chron-auteur"><?php the_author(); ?> &middot; <?php echo get_the_date('j F Y'); ?></div>
        </div>
      </div>
    <?php $chron_num--; endwhile; wp_reset_postdata(); ?>
    <a href="<?php echo esc_url(get_term_link('chronique', 'genre')); ?>" class="lire-btn" style="margin-top:1.2rem;display:inline-flex;">Toutes les chroniques</a>
    <?php endif; ?>
  </div>
</div>


<!-- GRAND ENTRETIEN -->
<?php if ($entretien_query->have_posts()) : while ($entretien_query->have_posts()) : $entretien_query->the_post(); ?>
<section class="entretien-section" aria-labelledby="entretien-heading">
  <div class="entretien-inner">
    <div class="entretien-portrait">
      <?php if (has_post_thumbnail()) :
        the_post_thumbnail('tangalt-portrait', array('style'=>'width:100%;height:100%;object-fit:cover;'));
      else :
        $nom = get_field('interviewe_nom') ?: get_the_title();
        $initials = tangalt_get_initials($nom);
      ?>
        <div class="portrait-placeholder"><div class="portrait-initials"><?php echo esc_html($initials); ?></div></div>
      <?php endif; ?>
    </div>
    <div class="entretien-content">
      <div class="entretien-label" id="entretien-heading">Grand entretien</div>
      <h2 class="entretien-nom"><?php echo esc_html(get_field('interviewe_nom') ?: get_the_title()); ?></h2>
      <div class="entretien-role"><?php echo esc_html(get_field('interviewe_role') ?: ''); ?></div>
      <blockquote class="entretien-extrait"><?php echo esc_html(get_field('chapo') ?: wp_trim_words(get_the_excerpt(), 35)); ?></blockquote>
      <div class="article-meta" style="margin-bottom:1.4rem;">
        <span class="author">Entretien conduit par <?php the_author(); ?></span>
        <span class="meta-dot"></span>
        <span><?php echo get_the_date('F Y'); ?></span>
      </div>
      <a href="<?php the_permalink(); ?>" class="lire-btn">Lire l'entretien complet</a>
    </div>
  </div>
</section>
<?php endwhile; wp_reset_postdata(); endif; ?>


<!-- BIBLIOTHEQUE AMAZIGHE -->
<section class="biblio-section" aria-labelledby="biblio-heading">
  <div class="section-label" id="biblio-heading">Bibliotheque amazighe</div>
  <div class="biblio-grid">
    <div class="biblio-card" onclick="window.location='<?php echo esc_url(home_url('/bibliotheque')); ?>'">
      <div class="biblio-card-icon"><?php echo tangalt_icon_geo('hexagone','var(--flame)',40); ?></div>
      <div class="biblio-card-label">Coin du livre</div>
      <h3 class="biblio-card-titre"><a href="<?php echo esc_url(home_url('/bibliotheque')); ?>">Lectures &amp; Recensions</a></h3>
      <p class="biblio-card-desc">Analyses approfondies des parutions en litterature amazighe -- romans, recueils de poemes, essais et traductions.</p>
      <div class="biblio-stat"><strong><?php $c = wp_count_posts(); echo esc_html($c->publish); ?></strong> articles publies</div>
    </div>
    <div class="biblio-card" onclick="window.location='<?php echo esc_url(home_url('/bibliotheque')); ?>'">
      <div class="biblio-card-icon"><?php echo tangalt_icon_geo('carre','var(--flame)',40); ?></div>
      <div class="biblio-card-label">Librairie</div>
      <h3 class="biblio-card-titre"><a href="#">Catalogue &amp; References</a></h3>
      <p class="biblio-card-desc">Le catalogue de reference des oeuvres amazighes disponibles -- avec liens editeurs, ISBN et disponibilite en diaspora.</p>
      <div class="biblio-stat"><strong>312</strong> livres references</div>
    </div>
    <div class="biblio-card" onclick="window.location='<?php echo esc_url(home_url('/bibliotheque')); ?>'">
      <div class="biblio-card-icon"><?php echo tangalt_icon_geo('etoile','var(--flame)',40); ?></div>
      <div class="biblio-card-label">Auteurs</div>
      <h3 class="biblio-card-titre"><a href="#">Plumes &amp; Portraits</a></h3>
      <p class="biblio-card-desc">Fiches biographiques et bibliographies des ecrivains, poetes et chercheurs de la litterature amazighe contemporaine.</p>
      <?php $users_count = count_users(); ?>
      <div class="biblio-stat"><strong><?php echo esc_html($users_count['total_users']); ?></strong> auteurs references</div>
    </div>
  </div>
</section>


<!-- BANNIERE AMAWAL -->
<div class="amawal-banner">
  <div class="amawal-inner">
    <div class="amawal-text">
      <div class="amawal-label">Projet lexicographique</div>
      <h2 class="amawal-titre">
        <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/logo-awalen-tangalt.jpg'); ?>" 
             alt="Awalen Tangalt" class="amawal-logo-img">
      </h2>
      <p class="amawal-desc">Le dictionnaire collaboratif du magazine -- <span class="tam">taqbaylit</span> &amp; francais, construit par la communaute des lecteurs.</p>
    </div>
    <a href="<?php echo esc_url(home_url('/amawal')); ?>" class="amawal-cta">Explorer le dictionnaire</a>
  </div>
</div>

</main>

<?php get_footer(); ?>
