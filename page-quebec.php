<?php
/**
 * Template Name: Tangalt — Littérature québécoise
 * 100% dynamique ACF — zéro contenu en dur.
 */
if (!defined('ABSPATH')) exit;
get_header();
?>

<!-- Hero Québec -->
<section class="qc-hero">
  <div class="qc-hero-inner">
    <?php if ($badge = get_field('qc_hero_badge')) : ?>
    <div class="section-badge qc"><?php echo esc_html($badge); ?></div>
    <?php endif; ?>
    <?php if ($titre = get_field('qc_hero_titre')) : ?>
    <h1 class="qc-titre"><?php echo $titre; ?></h1>
    <?php endif; ?>
    <?php if ($st = get_field('qc_hero_sous_titre')) : ?>
    <p class="qc-sous-titre"><?php echo wp_kses_post($st); ?></p>
    <?php endif; ?>
    <?php if (have_rows('qc_hero_stats')) : ?>
    <div class="hero-stats">
      <?php while (have_rows('qc_hero_stats')) : the_row(); ?>
      <div class="hero-stat"><span class="hero-stat-num"><?php the_sub_field('num'); ?></span><span class="hero-stat-label"><?php the_sub_field('label'); ?></span></div>
      <?php endwhile; ?>
    </div>
    <?php endif; ?>
    <?php if ($sub = get_field('qc_hero_subvention')) : ?>
    <div class="subvention-band">
      <svg width="20" height="20" fill="none" stroke="rgba(74,125,181,.7)" stroke-width="1.5" viewBox="0 0 24 24" style="flex-shrink:0"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
      <div><?php echo $sub; ?></div>
    </div>
    <?php endif; ?>
  </div>
</section>

<!-- Sous-navigation -->
<nav class="qc-subnav">
  <div class="qc-subnav-inner">
    <button class="qc-tab active">Histoire littéraire</button>
    <button class="qc-tab">Auteurs</button>
    <button class="qc-tab">Livres &amp; Recensions</button>
    <button class="qc-tab">Revues &amp; Magazines</button>
    <button class="qc-tab">Prix littéraires</button>
    <button class="qc-tab">Éditeurs</button>
    <button class="qc-tab" style="color:var(--qc-light)">Pont QC ↔ Amazigh</button>
  </div>
</nav>

<div class="qc-body">

  <!-- ── Histoire littéraire ── -->
  <?php if (have_rows('qc_frise')) : ?>
  <div class="section-header">
    <div class="section-sep" style="flex:1;margin:0 1rem 0 0;"><h2>Histoire littéraire du Québec</h2></div>
    <a href="<?php echo esc_url(home_url('/quebec/histoire')); ?>" class="voir-tout-link">Histoire complète</a>
  </div>
  <?php if ($intro = get_field('qc_frise_intro')) : ?>
  <p style="font-family:'EB Garamond',serif;font-size:1rem;font-style:italic;color:var(--ink-dim);margin-bottom:2rem;"><?php echo esc_html($intro); ?></p>
  <?php endif; ?>
  <div class="histoire-frise">
    <?php while (have_rows('qc_frise')) : the_row(); ?>
      <div class="frise-periode">
        <div class="frise-annees"><?php the_sub_field('annees'); ?></div>
        <div class="frise-titre"><?php the_sub_field('titre'); ?></div>
        <div class="frise-desc"><?php the_sub_field('desc'); ?></div>
        <div class="frise-auteurs-cles">Auteurs clés : <span><?php the_sub_field('auteurs'); ?></span></div>
      </div>
    <?php endwhile; ?>
  </div>
  <?php endif; ?>

  <!-- ── Répertoire auteurs ── -->
  <?php if (have_rows('qc_auteurs')) : ?>
  <div class="section-header">
    <div class="section-sep" style="flex:1;margin:0 1rem 0 0;"><h2>Répertoire des auteurs</h2></div>
    <a href="<?php echo esc_url(home_url('/quebec/auteurs')); ?>" class="voir-tout-link">Tous les auteurs</a>
  </div>
  <div class="repertoire-filtres" style="margin-bottom:1.2rem;">
    <button class="filtre-btn active">Tous</button>
    <button class="filtre-btn">Roman</button>
    <button class="filtre-btn">Poésie</button>
    <button class="filtre-btn">Théâtre</button>
    <button class="filtre-btn">Essai</button>
    <button class="filtre-btn">Nouvelle</button>
    <button class="filtre-btn" style="border-color:rgba(46,91,140,.3);color:var(--qc);">Écriture migrante</button>
    <button class="filtre-btn" style="border-color:rgba(139,105,20,.3);color:var(--tam);">Origines amazighes</button>
  </div>
  <div class="auteurs-grid">
    <?php while (have_rows('qc_auteurs')) : the_row();
        $color = get_sub_field('color') ?: 'var(--qc)';
        $genres = array_map('trim', explode(',', get_sub_field('genres')));
    ?>
      <div class="auteur-card">
        <div class="auteur-avatar"><span class="auteur-initials" style="color:<?php echo esc_attr($color); ?>"><?php the_sub_field('initials'); ?></span></div>
        <div class="auteur-nom"><?php the_sub_field('nom'); ?></div>
        <div class="auteur-dates"><?php the_sub_field('dates'); ?></div>
        <div class="auteur-genres">
          <?php foreach ($genres as $g) :
            $extra = ($g === 'Orig. amazighe') ? ' style="color:var(--tam);border-color:rgba(139,105,20,.3);"' : '';
          ?>
            <span class="genre-chip"<?php echo $extra; ?>><?php echo esc_html($g); ?></span>
          <?php endforeach; ?>
        </div>
        <div class="auteur-desc"><?php the_sub_field('desc'); ?></div>
        <div class="auteur-nb-livres"><?php the_sub_field('count'); ?></div>
      </div>
    <?php endwhile; ?>
  </div>
  <?php endif; ?>

  <!-- ── Revues littéraires ── -->
  <?php if (have_rows('qc_revues')) : ?>
  <div class="section-header">
    <div class="section-sep" style="flex:1;margin:0 1rem 0 0;"><h2>Revues &amp; Magazines littéraires</h2></div>
    <a href="<?php echo esc_url(home_url('/quebec/revues')); ?>" class="voir-tout-link">Répertoire complet</a>
  </div>
  <div class="revues-grid">
    <?php while (have_rows('qc_revues')) : the_row();
        $tags = array_map('trim', explode(',', get_sub_field('tags')));
        $spine = get_sub_field('spine_color');
    ?>
      <div class="revue-card">
        <div class="revue-spine"<?php if ($spine) echo ' style="background:'.esc_attr($spine).';"'; ?>></div>
        <div class="revue-info">
          <div class="revue-nom"<?php if ($spine) echo ' style="color:'.esc_attr($spine).';"'; ?>><?php the_sub_field('nom'); ?></div>
          <div class="revue-fondee"<?php if ($spine) echo ' style="color:'.esc_attr($spine).';"'; ?>><?php the_sub_field('fondee'); ?></div>
          <div class="revue-desc"><?php the_sub_field('desc'); ?></div>
          <div class="revue-tags"><?php foreach ($tags as $t) : ?><span class="rtag"<?php if ($spine) echo ' style="color:'.esc_attr($spine).';border-color:'.esc_attr($spine).'33;"'; ?>><?php echo esc_html($t); ?></span><?php endforeach; ?></div>
        </div>
      </div>
    <?php endwhile; ?>
  </div>
  <?php endif; ?>

  <!-- ── Prix littéraires ── -->
  <?php if (have_rows('qc_prix')) : ?>
  <div class="section-header">
    <div class="section-sep" style="flex:1;margin:0 1rem 0 0;"><h2>Prix littéraires québécois &amp; canadiens</h2></div>
    <a href="<?php echo esc_url(home_url('/quebec/prix')); ?>" class="voir-tout-link">Tous les prix</a>
  </div>
  <div class="prix-grid">
    <?php while (have_rows('qc_prix')) : the_row(); ?>
      <div class="prix-card">
        <div class="prix-annee"><?php the_sub_field('annee'); ?></div>
        <div class="prix-nom"><?php the_sub_field('nom'); ?></div>
        <div class="prix-desc"><?php the_sub_field('desc'); ?></div>
        <div class="prix-laureat">Dernier lauréat : <strong><?php the_sub_field('laureat'); ?></strong></div>
      </div>
    <?php endwhile; ?>
  </div>
  <?php endif; ?>

  <!-- ── Pont Québec ↔ Amazigh ── -->
  <?php if ($pont_titre = get_field('qc_pont_titre')) : ?>
  <div class="section-sep"><h2>Pont Québec ↔ Amazigh</h2></div>
  <div class="pont-section">
    <h3 class="pont-titre"><?php echo esc_html($pont_titre); ?></h3>
    <?php if ($pd = get_field('qc_pont_desc')) : ?>
    <p class="pont-desc"><?php echo wp_kses_post($pd); ?></p>
    <?php endif; ?>
    <?php if (have_rows('qc_pont_articles')) : ?>
    <div class="pont-articles">
      <?php while (have_rows('qc_pont_articles')) : the_row(); ?>
        <div class="pont-article">
          <div class="pont-article-genre"><?php the_sub_field('genre'); ?></div>
          <div class="pont-article-titre"><?php the_sub_field('titre'); ?></div>
          <div class="pont-article-auteur"><?php the_sub_field('auteur'); ?></div>
        </div>
      <?php endwhile; ?>
    </div>
    <?php endif; ?>
  </div>
  <?php endif; ?>

  <!-- Articles dynamiques WP_Query -->
  <?php
  $qc_query = new WP_Query(array('post_type'=>'post','posts_per_page'=>6,'tax_query'=>array(array('taxonomy'=>'pays','field'=>'slug','terms'=>'quebec'))));
  if ($qc_query->have_posts()) : ?>
    <div class="section-sep"><h2>Publications récentes — Québec</h2></div>
    <div class="auteurs-grid">
      <?php while ($qc_query->have_posts()) : $qc_query->the_post();
        $genres = get_the_terms(get_the_ID(), 'genre');
        $genre_name = ($genres && !is_wp_error($genres)) ? $genres[0]->name : 'Article';
      ?>
        <a href="<?php the_permalink(); ?>" class="auteur-card" style="text-decoration:none;">
          <div style="font-family:'Fira Sans',sans-serif;font-size:.52rem;letter-spacing:.12em;text-transform:uppercase;color:var(--qc);margin-bottom:.4rem;"><?php echo esc_html($genre_name); ?></div>
          <div class="auteur-nom"><?php the_title(); ?></div>
          <div class="auteur-dates"><?php the_author(); ?> · <?php echo get_the_date('j M Y'); ?></div>
        </a>
      <?php endwhile; wp_reset_postdata(); ?>
    </div>
  <?php endif; ?>

</div>

<?php get_footer(); ?>
