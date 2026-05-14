<?php
/* Template Name: Tangalt — Répertoire Tamazight */
if (!defined('ABSPATH')) exit;
get_header();

/* Helper: parse "Taqbaylit, Français" into array */
function tam_split_variantes($str) {
    if (empty($str)) return array();
    return array_map('trim', explode(',', $str));
}
/* Helper: parse "Taqbaylit, Roman, Tangalt" into tag array */
function tam_split_tags($str) {
    if (empty($str)) return array();
    return array_map('trim', explode(',', $str));
}
?>

<!-- HERO -->
<section class="tam-hero">
  <div class="tam-hero-inner">
    <?php if ($badge = get_field('tam_hero_badge')) : ?>
    <div class="tam-hero-badge"><?php echo esc_html($badge); ?></div>
    <?php endif; ?>
    <h1 class="tam-hero-titre">
      <?php the_field('tam_hero_titre_l1'); ?>
      <em><?php the_field('tam_hero_titre_l2'); ?></em>
    </h1>
    <?php if ($tif = get_field('tam_hero_tifinagh')) : ?>
    <span class="tam-hero-tifinagh"><?php echo esc_html($tif); ?></span>
    <?php endif; ?>
    <?php if ($desc = get_field('tam_hero_desc')) : ?>
    <p class="tam-hero-desc"><?php echo wp_kses_post($desc); ?></p>
    <?php endif; ?>
    <?php if (have_rows('tam_hero_stats')) : ?>
    <div class="tam-hero-stats">
      <?php while (have_rows('tam_hero_stats')) : the_row(); ?>
      <div class="hstat">
        <span class="hstat-num"><?php the_sub_field('num'); ?></span>
        <span class="hstat-label"><?php the_sub_field('label'); ?></span>
      </div>
      <?php endwhile; ?>
    </div>
    <?php endif; ?>
  </div>
</section>

<!-- VARIANTES -->
<?php if (have_rows('tam_variantes')) : ?>
<div class="variantes-strip"><div class="variantes-inner">
  <span class="variantes-label">Variantes :</span>
  <div class="variante-pill active">Toutes</div>
  <?php while (have_rows('tam_variantes')) : the_row(); ?>
  <div class="variante-pill"><?php the_sub_field('nom'); ?></div>
  <?php endwhile; ?>
</div></div>
<?php endif; ?>

<!-- SUBNAV -->
<nav class="tam-subnav"><div class="tam-subnav-inner">
  <button class="snav-btn active">Auteurs d'expression</button>
  <button class="snav-btn">Chercheurs &amp; Linguistes</button>
  <button class="snav-btn">Traducteurs</button>
  <button class="snav-btn">Collecteurs de l'oral</button>
  <button class="snav-btn">Répertoire des œuvres</button>
  <button class="snav-btn">Chronologie</button>
  <button class="snav-btn">Par géographie</button>
  <button class="snav-btn">Références essentielles</button>
</div></nav>

<main class="tam-body">
  <!-- RECHERCHE + FILTRES -->
  <div class="tam-search-bar">
    <input class="tam-search-input" type="text" placeholder="Rechercher un auteur, un titre, une variante…"/>
    <button class="tam-search-btn">Chercher</button>
  </div>
  <div class="filtres-band">
    <span class="filtre-label">Type :</span>
    <button class="fbtn active">Tous</button><button class="fbtn tam-style">Auteur d'expression</button><button class="fbtn">Chercheur / Linguiste</button><button class="fbtn">Traducteur</button><button class="fbtn">Collecteur oral</button>
    <div class="f-sep"></div>
    <span class="filtre-label">Époque :</span>
    <button class="fbtn">Classique</button><button class="fbtn">XX<sup>e</sup> s.</button><button class="fbtn">Contemporain</button>
    <div class="f-sep"></div>
    <span class="filtre-label">Géographie :</span>
    <button class="fbtn">Algérie</button><button class="fbtn">Maroc</button><button class="fbtn">Sahel</button><button class="fbtn">Diaspora</button><button class="fbtn">International</button>
  </div>

  <!-- ══ AUTEURS VEDETTES ══ -->
  <section id="auteurs-expression">
    <div class="section-head"><div><h2>Auteurs d'expression <span class="tam">tamazight</span><span class="section-head-sub">— Ils écrivent dans la langue</span></h2></div><a href="<?php echo esc_url(home_url('/tamazight/auteurs')); ?>" class="voir-plus">Répertoire complet</a></div>

    <?php if (have_rows('tam_vedettes')) : ?>
    <div class="s-div"><h3>Auteurs fondateurs</h3></div>
    <?php while (have_rows('tam_vedettes')) : the_row();
        $vars = tam_split_variantes(get_sub_field('variantes'));
    ?>
    <div class="auteur-vedette">
      <div class="av-portrait"><div class="av-p-initials"><?php the_sub_field('initials'); ?></div></div>
      <div class="av-content">
        <div class="av-type-badge"><?php the_sub_field('type_badge'); ?></div>
        <div class="av-nom"><?php the_sub_field('nom'); ?></div>
        <div class="av-dates"><?php the_sub_field('dates'); ?></div>
        <div class="av-desc"><?php the_sub_field('desc'); ?></div>
        <div class="av-variantes"><?php foreach ($vars as $v) : ?><span class="av-var"><?php echo esc_html($v); ?></span><?php endforeach; ?></div>
        <div class="av-oeuvres-label"><?php the_sub_field('oeuvres_label'); ?></div>
        <div class="av-oeuvres-list"><?php the_sub_field('oeuvres_list'); ?></div>
      </div>
    </div>
    <?php endwhile; endif; ?>

    <!-- AUTEURS CONTEMPORAINS -->
    <?php if (have_rows('tam_auteurs')) : ?>
    <div class="s-div"><h3><?php echo esc_html(get_field('tam_auteurs_titre')); ?></h3></div>
    <div class="ac-grid">
      <?php while (have_rows('tam_auteurs')) : the_row();
          $vars = tam_split_variantes(get_sub_field('variantes'));
          $tc = get_sub_field('type_class') ?: 'auteur';
      ?>
      <div class="ac-card">
        <div class="ac-avatar"><span class="ac-initials"><?php the_sub_field('initials'); ?></span></div>
        <div class="ac-type <?php echo esc_attr($tc); ?>"><?php the_sub_field('type_label'); ?></div>
        <div class="ac-nom"><?php the_sub_field('nom'); ?></div>
        <div class="ac-meta"><?php the_sub_field('meta'); ?></div>
        <div class="ac-variantes"><?php foreach ($vars as $v) : ?><span class="ac-var"><?php echo esc_html($v); ?></span><?php endforeach; ?></div>
        <div class="ac-desc"><?php the_sub_field('desc'); ?></div>
        <div class="ac-footer"><span class="ac-nb"><?php the_sub_field('count'); ?></span><span class="ac-link">Fiche</span></div>
      </div>
      <?php endwhile; ?>
    </div>
    <?php endif; ?>

    <!-- TOUAREG -->
    <?php if (have_rows('tam_touareg')) : ?>
    <div class="s-div"><h3>Auteurs d'expression Tamahaq / Tamashek — Touareg</h3></div>
    <div class="ac-grid">
      <?php while (have_rows('tam_touareg')) : the_row();
          $vars = tam_split_variantes(get_sub_field('variantes'));
      ?>
      <div class="ac-card">
        <div class="ac-avatar touareg"><span class="ac-initials"><?php the_sub_field('initials'); ?></span></div>
        <div class="ac-type auteur"><?php the_sub_field('type_label'); ?></div>
        <div class="ac-nom"><?php the_sub_field('nom'); ?></div>
        <div class="ac-meta"><?php the_sub_field('meta'); ?></div>
        <div class="ac-variantes"><?php foreach ($vars as $v) : ?><span class="ac-var"><?php echo esc_html($v); ?></span><?php endforeach; ?></div>
        <div class="ac-desc"><?php the_sub_field('desc'); ?></div>
        <div class="ac-footer"><span class="ac-nb"><?php the_sub_field('count'); ?></span><span class="ac-link">Fiche</span></div>
      </div>
      <?php endwhile; ?>
    </div>
    <?php endif; ?>
  </section>

  <!-- ══ CHERCHEURS ══ -->
  <section id="chercheurs" style="margin-top:3rem;">
    <div class="section-head"><div><h2>Chercheurs, linguistes &amp; académiciens<span class="section-head-sub">— Ils ont fondé la science tamazight</span></h2></div><a href="<?php echo esc_url(home_url('/tamazight/chercheurs')); ?>" class="voir-plus">Répertoire complet</a></div>
    <?php if ($note = get_field('tam_chercheurs_note')) : ?>
    <div class="chercheurs-note"><?php echo $note; ?></div>
    <?php endif; ?>
    <?php if (have_rows('tam_chercheurs')) : ?>
    <div class="s-div"><h3>Fondateurs de la berbérologie moderne</h3></div>
    <div class="ac-grid">
      <?php while (have_rows('tam_chercheurs')) : the_row();
          $vars = tam_split_variantes(get_sub_field('variantes'));
      ?>
      <div class="ac-card">
        <div class="ac-avatar rechercheur"><span class="ac-initials"><?php the_sub_field('initials'); ?></span></div>
        <div class="ac-type rechercheur"><?php the_sub_field('type_label'); ?></div>
        <div class="ac-nom"><?php the_sub_field('nom'); ?></div>
        <div class="ac-meta"><?php the_sub_field('meta'); ?></div>
        <div class="ac-variantes"><?php foreach ($vars as $v) : ?><span class="ac-var"><?php echo esc_html($v); ?></span><?php endforeach; ?></div>
        <div class="ac-desc"><?php the_sub_field('desc'); ?></div>
        <div class="ac-footer"><span class="ac-nb"><?php the_sub_field('count'); ?></span><span class="ac-link">Fiche</span></div>
      </div>
      <?php endwhile; ?>
    </div>
    <?php endif; ?>
  </section>

  <!-- ══ TRADUCTEURS ══ -->
  <?php if (have_rows('tam_traducteurs')) : ?>
  <section id="traducteurs" style="margin-top:3rem;">
    <div class="section-head"><div><h2>Traducteurs <span class="section-head-sub">— Passeurs entre les langues</span></h2></div><a href="<?php echo esc_url(home_url('/tamazight/traducteurs')); ?>" class="voir-plus">Répertoire complet</a></div>
    <div class="ac-grid">
      <?php while (have_rows('tam_traducteurs')) : the_row();
          $vars = tam_split_variantes(get_sub_field('variantes'));
      ?>
      <div class="ac-card">
        <div class="ac-avatar traducteur"><span class="ac-initials"><?php the_sub_field('initials'); ?></span></div>
        <div class="ac-type traducteur"><?php the_sub_field('type_label'); ?></div>
        <div class="ac-nom"><?php the_sub_field('nom'); ?></div>
        <div class="ac-meta"><?php the_sub_field('meta'); ?></div>
        <div class="ac-variantes"><?php foreach ($vars as $v) : ?><span class="ac-var"><?php echo esc_html($v); ?></span><?php endforeach; ?></div>
        <div class="ac-desc"><?php the_sub_field('desc'); ?></div>
        <div class="ac-footer"><span class="ac-nb"><?php the_sub_field('count'); ?></span><span class="ac-link">Fiche</span></div>
      </div>
      <?php endwhile; ?>
    </div>
  </section>
  <?php endif; ?>

  <!-- ══ COLLECTEURS ══ -->
  <?php if (have_rows('tam_collecteurs')) : ?>
  <section id="collecteurs" style="margin-top:3rem;">
    <div class="section-head"><div><h2>Collecteurs de la tradition orale <span class="section-head-sub">— Ils ont sauvé la mémoire</span></h2></div><a href="<?php echo esc_url(home_url('/tamazight/collecteurs')); ?>" class="voir-plus">Répertoire complet</a></div>
    <div class="ac-grid">
      <?php while (have_rows('tam_collecteurs')) : the_row();
          $vars = tam_split_variantes(get_sub_field('variantes'));
      ?>
      <div class="ac-card">
        <div class="ac-avatar collecteur"><span class="ac-initials"><?php the_sub_field('initials'); ?></span></div>
        <div class="ac-type collecteur"><?php the_sub_field('type_label'); ?></div>
        <div class="ac-nom"><?php the_sub_field('nom'); ?></div>
        <div class="ac-meta"><?php the_sub_field('meta'); ?></div>
        <div class="ac-variantes"><?php foreach ($vars as $v) : ?><span class="ac-var"><?php echo esc_html($v); ?></span><?php endforeach; ?></div>
        <div class="ac-desc"><?php the_sub_field('desc'); ?></div>
        <div class="ac-footer"><span class="ac-nb"><?php the_sub_field('count'); ?></span><span class="ac-link">Fiche</span></div>
      </div>
      <?php endwhile; ?>
    </div>
  </section>
  <?php endif; ?>

  <!-- ══ OEUVRES ══ -->
  <section id="oeuvres" style="margin-top:3rem;">
    <div class="section-head"><div><h2>Répertoire des œuvres <span class="section-head-sub">— Romans, poèmes, études, anthologies</span></h2></div><a href="<?php echo esc_url(home_url('/tamazight/oeuvres')); ?>" class="voir-plus">Catalogue complet</a></div>
    <?php
    $oeuvre_sections = array(
        array('Romans &amp; Prose — En tamazight', 'tam_oeuvres_roman', ''),
        array('Poésie &amp; Tradition orale — Éditions de référence', 'tam_oeuvres_poesie', ''),
        array('Grammaires, dictionnaires &amp; ouvrages de référence', 'tam_oeuvres_ref', 'fr'),
    );
    foreach ($oeuvre_sections as $os) :
        if (have_rows($os[1])) : ?>
    <div class="s-div"><h3><?php echo $os[0]; ?></h3></div>
    <div class="oeuvres-grid">
      <?php while (have_rows($os[1])) : the_row();
          $tags = tam_split_tags(get_sub_field('tags'));
          $spine_class = get_sub_field('spine_class') ?: $os[2];
          $spine_style = get_sub_field('spine_style');
      ?>
      <div class="oeuvre-card">
        <div class="oc-spine <?php echo esc_attr($spine_class); ?>"<?php if ($spine_style) echo ' style="'.esc_attr($spine_style).'"'; ?>></div>
        <div class="oc-body">
          <div class="oc-genre"><?php the_sub_field('genre'); ?></div>
          <div class="oc-titre"><?php the_sub_field('titre'); ?></div>
          <div class="oc-auteur"><?php the_sub_field('auteur'); ?></div>
          <div class="oc-meta"><?php foreach ($tags as $tg) : ?><span class="oc-tag"><?php echo esc_html($tg); ?></span><?php endforeach; ?></div>
        </div>
      </div>
      <?php endwhile; ?>
    </div>
    <?php endif; endforeach; ?>
  </section>

  <!-- ══ CHRONOLOGIE ══ -->
  <?php if (have_rows('tam_frise')) : ?>
  <section id="histoire" style="margin-top:3rem;">
    <div class="section-head"><div><h2>Chronologie de la littérature <span class="tam">tamazight</span> écrite</h2></div></div>
    <div class="frise-tam">
      <?php while (have_rows('tam_frise')) : the_row(); ?>
      <div class="frise-item">
        <div class="frise-year"><?php the_sub_field('year'); ?></div>
        <div class="frise-dot"></div>
        <div class="frise-content">
          <div class="frise-event-titre"><?php the_sub_field('titre'); ?></div>
          <div class="frise-event-desc"><?php the_sub_field('desc'); ?></div>
          <span class="frise-tag"><?php the_sub_field('tag'); ?></span>
        </div>
      </div>
      <?php endwhile; ?>
    </div>
  </section>
  <?php endif; ?>

  <!-- ══ GÉOGRAPHIE ══ -->
  <?php if (have_rows('tam_geo')) : ?>
  <section id="geographie" style="margin-top:1rem;">
    <div class="section-head"><div><h2>Par géographie <span class="section-head-sub">— Toutes les terres tamazight</span></h2></div></div>
    <div class="geo-grid">
      <?php while (have_rows('tam_geo')) : the_row(); ?>
      <div class="geo-card">
        <div class="geo-flag"><?php the_sub_field('flag'); ?></div>
        <div class="geo-pays"><?php the_sub_field('pays'); ?></div>
        <div class="geo-variantes"><?php the_sub_field('variantes'); ?></div>
        <div class="geo-stats"><strong><?php the_sub_field('nb_auteurs'); ?></strong> auteurs · <strong><?php the_sub_field('nb_oeuvres'); ?></strong> œuvres</div>
      </div>
      <?php endwhile; ?>
    </div>
  </section>
  <?php endif; ?>

  <!-- ══ RÉFÉRENCES ══ -->
  <?php if (have_rows('tam_references')) : ?>
  <section id="references" style="margin-top:3rem;">
    <div class="section-head"><div><h2>Références essentielles <span class="section-head-sub">— La bibliothèque de base</span></h2></div><a href="<?php echo esc_url(home_url('/tamazight/references')); ?>" class="voir-plus">Bibliographie complète</a></div>
    <div class="ref-grid">
      <?php while (have_rows('tam_references')) : the_row(); ?>
      <div class="ref-card">
        <div class="ref-type"><?php the_sub_field('type'); ?></div>
        <div class="ref-titre"><?php the_sub_field('titre'); ?></div>
        <div class="ref-auteur"><?php the_sub_field('auteur'); ?></div>
        <div class="ref-desc"><?php the_sub_field('desc'); ?></div>
      </div>
      <?php endwhile; ?>
    </div>
  </section>
  <?php endif; ?>

  <!-- ══ CTA ══ -->
  <?php $cta_label = get_field('tam_cta_label'); if ($cta_label) : ?>
  <div class="contribuer-band">
    <div class="cb-text">
      <div class="cb-label"><?php echo esc_html($cta_label); ?></div>
      <h3 class="cb-titre"><?php the_field('tam_cta_titre'); ?></h3>
      <p class="cb-desc"><?php the_field('tam_cta_desc'); ?></p>
    </div>
    <div class="cb-btns">
      <?php if ($b1 = get_field('tam_cta_btn1_url')) : ?>
      <a href="<?php echo esc_url($b1); ?>" class="cb-btn primary"><?php the_field('tam_cta_btn1_text'); ?></a>
      <?php endif; ?>
      <?php if ($b2 = get_field('tam_cta_btn2_url')) : ?>
      <a href="<?php echo esc_url($b2); ?>" class="cb-btn secondary"><?php the_field('tam_cta_btn2_text'); ?></a>
      <?php endif; ?>
    </div>
  </div>
  <?php endif; ?>

</main>
<?php get_footer(); ?>
