<?php
/**
 * Template Name: Tangalt — Afrique du Nord
 * 100% dynamique ACF — zéro contenu en dur.
 */
if (!defined('ABSPATH')) exit;
get_header();

/* Helper: parse "Arabe|ar, Français|, Amazigh|tam" */
function afn_parse_langues($str) {
    if (empty($str)) return array();
    $out = array();
    foreach (explode(',', $str) as $l) {
        $parts = array_map('trim', explode('|', trim($l)));
        $out[] = array('nom' => $parts[0], 'class' => isset($parts[1]) ? $parts[1] : '');
    }
    return $out;
}
?>

<!-- Hero AFN -->
<section class="afn-hero">
  <div class="afn-hero-inner">
    <?php if ($badge = get_field('afn_hero_badge')) : ?>
    <div class="section-badge afn"><?php echo esc_html($badge); ?></div>
    <?php endif; ?>
    <?php if ($titre = get_field('afn_hero_titre')) : ?>
    <h1 class="afn-titre"><?php echo $titre; ?></h1>
    <?php endif; ?>
    <?php if ($st = get_field('afn_hero_sous_titre')) : ?>
    <p class="afn-sous-titre"><?php echo wp_kses_post($st); ?></p>
    <?php endif; ?>
    <?php if (have_rows('afn_langues')) : ?>
    <div class="afn-langues">
      <div class="langue-pill active">Toutes les langues</div>
      <?php while (have_rows('afn_langues')) : the_row();
          $cls = get_sub_field('class');
      ?>
      <div class="langue-pill<?php echo $cls ? ' '.$cls : ''; ?>"><?php the_sub_field('nom'); ?></div>
      <?php endwhile; ?>
    </div>
    <?php endif; ?>
    <?php if (have_rows('afn_hero_stats')) : ?>
    <div class="hero-stats">
      <?php while (have_rows('afn_hero_stats')) : the_row(); ?>
      <div class="hero-stat"><span class="hero-stat-num" style="color:var(--afn-light);"><?php the_sub_field('num'); ?></span><span class="hero-stat-label"><?php the_sub_field('label'); ?></span></div>
      <?php endwhile; ?>
    </div>
    <?php endif; ?>
  </div>
</section>

<!-- Navigation pays — dynamique depuis panorama ACF -->
<?php if (have_rows('afn_panorama')) :
    $panorama_data = get_field('afn_panorama');
?>
<nav class="pays-nav">
  <div class="pays-nav-inner">
    <button class="pays-tab active"><span class="pays-flag">🌍</span> Vue d'ensemble</button>
    <?php foreach ($panorama_data as $p) :
        $nom_parts = explode(' ', $p['nom'], 2);
        $flag = $nom_parts[0];
        $name = isset($nom_parts[1]) ? $nom_parts[1] : $p['nom'];
    ?>
    <button class="pays-tab"><span class="pays-flag"><?php echo $flag; ?></span> <?php echo esc_html($name); ?></button>
    <?php endforeach; ?>
    <button class="pays-tab"><span class="pays-flag">🌐</span> Diaspora</button>
  </div>
</nav>
<?php endif; ?>

<div class="afn-body">

  <!-- ── Panorama par pays ── -->
  <?php if (!empty($panorama_data)) : ?>
  <div class="section-header">
    <div class="section-sep" style="flex:1;margin:0 1rem 0 0;"><h2>Panorama par pays</h2></div>
    <a href="<?php echo esc_url(home_url('/afrique-du-nord')); ?>" class="voir-tout-link" style="color:var(--afn-light);border-color:var(--afn-light);">Vue complète</a>
  </div>
  <div class="panorama-grid">
    <?php foreach ($panorama_data as $p) :
        $langues = afn_parse_langues($p['langues']);
    ?>
      <div class="pays-card">
        <div class="pays-card-header">
          <div class="pays-nom"><?php echo $p['nom']; ?></div>
          <div class="pays-langues">
            <?php foreach ($langues as $l) : ?>
              <span class="pl<?php echo $l['class'] ? ' '.$l['class'] : ''; ?>"><?php echo esc_html($l['nom']); ?></span>
            <?php endforeach; ?>
          </div>
        </div>
        <div class="pays-card-body">
          <div class="pays-stats">
            <div class="pays-stat"><span class="pays-stat-num"><?php echo esc_html($p['nb_auteurs']); ?></span><span class="pays-stat-label">Auteurs</span></div>
            <div class="pays-stat"><span class="pays-stat-num"><?php echo esc_html($p['nb_revues']); ?></span><span class="pays-stat-label">Revues</span></div>
            <div class="pays-stat"><span class="pays-stat-num"><?php echo esc_html($p['nb_oeuvres']); ?></span><span class="pays-stat-label">Œuvres</span></div>
          </div>
          <div class="pays-auteurs-vedettes">Auteurs phares : <?php
            $noms = array_map('trim', explode(',', $p['auteurs_phares']));
            echo implode(', ', array_map(function($n) { return '<strong>'.esc_html($n).'</strong>'; }, $noms));
          ?></div>
        </div>
        <div class="pays-card-footer">
          <?php if (!empty($p['note'])) : ?><div style="font-family:'Fira Sans',sans-serif;font-size:.55rem;letter-spacing:.1em;text-transform:uppercase;color:var(--ink-faint);"><?php echo esc_html($p['note']); ?></div><?php else : ?><div></div><?php endif; ?>
          <a href="<?php echo esc_url(home_url('/afrique-du-nord/'.$p['slug'])); ?>" class="voir-pays">Explorer</a>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>

  <!-- ── Histoire littéraire Maghreb ── -->
  <?php if (have_rows('afn_histoire')) : ?>
  <div class="section-header" style="margin-top:1rem;">
    <div class="section-sep" style="flex:1;margin:0 1rem 0 0;"><h2>Histoire littéraire — Panorama maghrébin</h2></div>
    <a href="<?php echo esc_url(home_url('/afrique-du-nord/histoire')); ?>" class="voir-tout-link" style="color:var(--afn-light);border-color:var(--afn-light);">Histoire complète</a>
  </div>
  <div class="histoire-afn">
    <?php while (have_rows('afn_histoire')) : the_row(); ?>
      <div class="afn-periode">
        <div class="periode-epoch"><?php the_sub_field('epoque'); ?></div>
        <div class="periode-titre"><?php the_sub_field('titre'); ?></div>
        <div class="periode-desc"><?php the_sub_field('desc'); ?></div>
        <div class="periode-noms"><?php the_sub_field('noms'); ?></div>
      </div>
    <?php endwhile; ?>
  </div>
  <?php endif; ?>

  <!-- ── Auteurs AFN vedettes ── -->
  <?php if (have_rows('afn_auteurs')) : ?>
  <div class="section-header">
    <div class="section-sep" style="flex:1;margin:0 1rem 0 0;"><h2>Auteurs en vedette</h2></div>
    <a href="<?php echo esc_url(home_url('/afrique-du-nord/auteurs')); ?>" class="voir-tout-link" style="color:var(--afn-light);border-color:var(--afn-light);">Répertoire complet</a>
  </div>
  <div class="afn-auteurs-grid">
    <?php while (have_rows('afn_auteurs')) : the_row();
        $langues = afn_parse_langues(get_sub_field('langues'));
        $av_style = get_sub_field('avatar_style');
    ?>
      <div class="afn-auteur-card">
        <div class="afn-av"<?php if ($av_style) echo ' style="'.esc_attr($av_style).'"'; ?>><span><?php the_sub_field('initials'); ?></span></div>
        <div class="afn-auteur-nom"><?php the_sub_field('nom'); ?></div>
        <div class="afn-auteur-meta"><?php the_sub_field('meta'); ?></div>
        <div class="afn-auteur-langues">
          <?php foreach ($langues as $l) : ?>
            <span class="al <?php echo esc_attr($l['class']); ?>"><?php echo esc_html($l['nom']); ?></span>
          <?php endforeach; ?>
        </div>
        <div class="afn-auteur-desc"><?php the_sub_field('desc'); ?></div>
      </div>
    <?php endwhile; ?>
  </div>
  <?php endif; ?>

  <!-- ── Revues AFN ── -->
  <?php if (have_rows('afn_revues')) : ?>
  <div class="section-header">
    <div class="section-sep" style="flex:1;margin:0 1rem 0 0;"><h2>Revues littéraires de la région</h2></div>
    <a href="<?php echo esc_url(home_url('/afrique-du-nord/revues')); ?>" class="voir-tout-link" style="color:var(--afn-light);border-color:var(--afn-light);">Répertoire complet</a>
  </div>
  <div class="revues-afn-grid">
    <?php while (have_rows('afn_revues')) : the_row();
        $cls = get_sub_field('class');
    ?>
      <div class="revue-afn-card">
        <div class="revue-afn-pays"><?php the_sub_field('pays'); ?></div>
        <div class="revue-afn-nom"><?php the_sub_field('nom'); ?></div>
        <div class="revue-afn-langue<?php echo $cls ? ' '.$cls : ''; ?>"><?php the_sub_field('langue'); ?></div>
        <div class="revue-afn-desc"><?php the_sub_field('desc'); ?></div>
      </div>
    <?php endwhile; ?>
  </div>
  <?php endif; ?>

  <!-- ── Diaspora ── -->
  <?php if ($dia_label = get_field('afn_diaspora_label')) : ?>
  <div class="section-sep" style="margin-bottom:1.6rem;"><h2>Littératures de la diaspora nord-africaine</h2></div>
  <div class="diaspora-banner">
    <div class="diaspora-content">
      <div class="diaspora-label"><?php echo esc_html($dia_label); ?></div>
      <?php if ($dt = get_field('afn_diaspora_titre')) : ?>
      <h3 class="diaspora-titre"><?php echo $dt; ?></h3>
      <?php endif; ?>
      <?php if ($dd = get_field('afn_diaspora_desc')) : ?>
      <p class="diaspora-desc"><?php echo wp_kses_post($dd); ?></p>
      <?php endif; ?>
    </div>
    <?php if (have_rows('afn_diaspora_items')) : ?>
    <div class="diaspora-pays-list">
      <?php while (have_rows('afn_diaspora_items')) : the_row(); ?>
        <div class="diaspora-item">
          <span class="di-pays"><?php the_sub_field('pays'); ?></span>
          <span class="di-titre"><?php the_sub_field('titre'); ?></span>
          <span class="di-auteur"><?php the_sub_field('auteur'); ?></span>
        </div>
      <?php endwhile; ?>
    </div>
    <?php endif; ?>
  </div>
  <?php endif; ?>

  <!-- Articles dynamiques WP_Query -->
  <?php
  $afn_query = new WP_Query(array('post_type'=>'post','posts_per_page'=>6,'tax_query'=>array(array('taxonomy'=>'pays','field'=>'slug','terms'=>array('algerie','maroc','tunisie','libye','mauritanie'),'operator'=>'IN'))));
  if ($afn_query->have_posts()) : ?>
    <div class="section-sep"><h2>Publications récentes — Afrique du Nord</h2></div>
    <div class="afn-auteurs-grid">
      <?php while ($afn_query->have_posts()) : $afn_query->the_post();
        $genres = get_the_terms(get_the_ID(), 'genre');
        $genre_name = ($genres && !is_wp_error($genres)) ? $genres[0]->name : 'Article';
      ?>
        <a href="<?php the_permalink(); ?>" class="afn-auteur-card">
          <div style="font-family:'Fira Sans',sans-serif;font-size:.52rem;letter-spacing:.12em;text-transform:uppercase;color:var(--afn-light);margin-bottom:.4rem;"><?php echo esc_html($genre_name); ?></div>
          <div class="afn-auteur-nom"><?php the_title(); ?></div>
          <div class="afn-auteur-meta"><?php the_author(); ?> · <?php echo get_the_date('j M Y'); ?></div>
        </a>
      <?php endwhile; wp_reset_postdata(); ?>
    </div>
  <?php endif; ?>

</div>

<?php get_footer(); ?>
