<!DOCTYPE html>
<html lang="fr" <?php language_attributes(); ?> data-theme="light">
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="profile" href="https://gmpg.org/xfn/11">
  <?php wp_head(); ?>
  
  <script>
    // Évite le flash de style en appliquant le thème immédiatement avant le rendu
    const savedTheme = localStorage.getItem('tangalt-theme');
    if (savedTheme) {
      document.documentElement.setAttribute('data-theme', savedTheme);
    } else if (window.matchMedia('(prefers-color-scheme: dark)').matches) {
      document.documentElement.setAttribute('data-theme', 'dark');
    }
  </script>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>


<!-- Barre de progression de lecture -->
<div class="tg-reading-progress-bar" id="tg-reading-bar"></div>

<header class="site-header" id="site-header">
  
  <!-- Niveau 1 : Métadonnées, Logo, et Outils -->
  <div class="header-top">
    
    <!-- Gauche : Volume -->
    <div class="header-vol">
      <span>Vol.</span>
      <span class="vol-num"><?php echo esc_html(tangalt_get_volume()); ?></span>
      <span>/</span>
      <span class="vol-num">N° <?php echo esc_html(tangalt_get_numero()); ?></span>
    </div>

    <!-- Centre : Logo officiel Tangalt -->
    <div class="header-logo">
      <a href="<?php echo esc_url(home_url('/')); ?>">
        <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/logo-tangalt_orange.png'); ?>" 
             alt="<?php bloginfo('name'); ?>" 
             class="main-logo-img"
             style="height: 60px; width: auto; display: block; margin: 0 auto;">
      </a>
    </div>

    <!-- Droite : Langues + Mode sombre -->
    <div class="header-tools">

      <!-- Sélecteur de langue — toujours 3 langues en toutes lettres -->
      <div class="lang-switch">
        <?php
        // Construire les URLs Polylang si disponibles
        $lang_urls = array('fr' => '#', 'ber' => '#', 'en' => '#');
        $current_lang = 'fr';
        if (function_exists('pll_current_language')) {
            $current_lang = pll_current_language('slug');
        }
        if (function_exists('pll_the_languages')) {
            $raw = pll_the_languages(array('raw' => true));
            if (is_array($raw)) {
                foreach ($raw as $slug => $data) {
                    $lang_urls[$slug] = $data['url'];
                }
            }
        }
        ?>
        <a href="<?php echo esc_url($lang_urls['fr']); ?>" class="<?php echo ($current_lang === 'fr') ? 'active' : ''; ?>" title="Français">FRANÇAIS</a>
        <a href="<?php echo esc_url($lang_urls['ber'] ?? '#'); ?>" class="<?php echo ($current_lang === 'ber') ? 'active' : ''; ?>" title="Tamazight (latin)">TAMAZIGHT</a>
        <a href="<?php echo esc_url($lang_urls['en'] ?? '#'); ?>" class="<?php echo ($current_lang === 'en') ? 'active' : 'lang-future'; ?>" title="English">ANGLAIS</a>
      </div>

      <!-- Bouton de commutation Clair/Sombre -->
      <button class="mode-toggle" id="modeBtn" aria-label="Basculer le mode d'affichage" title="Mode sombre / clair">
        <svg id="modeIcon" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <!-- Icône Lune par défaut, remplacée par le JS si sombre -->
          <path d="M21 12.79A9 9 0 1111.21 3a7 7 0 009.79 9.79z"></path>
        </svg>
      </button>

    </div>
  </div>

  <!-- Niveau 2 : Navigation principale -->
  <nav class="header-nav" role="navigation" aria-label="Navigation principale">
    <?php
    if (has_nav_menu('primary')) {
        wp_nav_menu(array(
            'theme_location' => 'primary',
            'container'      => 'div',
            'container_class'=> 'nav-inner',
            'container_id'   => 'navMain',
            'menu_class'     => '',
            'items_wrap'     => '%3$s', // Retire le wrapper ul pour correspondre à notre structure de divs
            'walker'         => new Tangalt_Walker()
        ));
    } else {
        // Fallback si aucun menu n'est assigné dans l'admin WordPress
        ?>
        <div class="nav-inner" id="navMain">
          <div class="nav-item"><a href="<?php echo esc_url(home_url('/')); ?>" class="nav-link active">Accueil</a></div>
          <div class="nav-item">
            <a href="<?php echo esc_url(home_url('/revue')); ?>" class="nav-link">
              Revue <svg width="10" height="10" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="6 9 12 15 18 9"/></svg>
            </a>
            <div class="submenu">
              <a href="<?php echo esc_url(home_url('/revue/editorial')); ?>">Éditorial</a>
              <a href="<?php echo esc_url(home_url('/revue/actualite')); ?>">Actualité</a>
              <a href="<?php echo esc_url(home_url('/revue/reportage')); ?>">Reportage</a>
              <a href="<?php echo esc_url(home_url('/revue/dossier')); ?>">Dossier</a>
              <a href="<?php echo esc_url(home_url('/revue/breves')); ?>">Brèves</a>
            </div>
          </div>
          <div class="nav-item">
            <a href="<?php echo esc_url(home_url('/creation')); ?>" class="nav-link">
              Création <svg width="10" height="10" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="6 9 12 15 18 9"/></svg>
            </a>
            <div class="submenu">
              <a href="<?php echo esc_url(home_url('/creation/grand-entretien')); ?>">Grand entretien</a>
              <a href="<?php echo esc_url(home_url('/creation/poesie')); ?>">Poésie</a>
              <a href="<?php echo esc_url(home_url('/creation/chronique')); ?>">Chronique</a>
              <a href="<?php echo esc_url(home_url('/creation/billet')); ?>">Billet</a>
              <a href="<?php echo esc_url(home_url('/creation/nouvelles')); ?>">Nouvelles & Récits</a>
              <a href="<?php echo esc_url(home_url('/creation/etude')); ?>">Étude & Critique</a>
            </div>
          </div>
          <div class="nav-item">
            <a href="<?php echo esc_url(home_url('/bibliotheque')); ?>" class="nav-link">
              Bibliothèque <svg width="10" height="10" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="6 9 12 15 18 9"/></svg>
            </a>
            <div class="submenu">
              <a href="<?php echo esc_url(home_url('/bibliotheque/livres')); ?>">Coin du livre</a>
              <a href="<?php echo esc_url(home_url('/bibliotheque/librairie')); ?>">Librairie</a>
              <a href="<?php echo esc_url(home_url('/bibliotheque/auteurs')); ?>">Auteurs</a>
              <a href="<?php echo esc_url(home_url('/bibliotheque/litterature-dailleurs')); ?>">Littérature d'ailleurs</a>
            </div>
          </div>
          <div class="nav-item"><a href="<?php echo esc_url(home_url('/portraits')); ?>" class="nav-link">Portraits</a></div>
          <div class="nav-item"><a href="<?php echo esc_url(home_url('/amawal')); ?>" class="nav-link" style="color:var(--tam);">Amawal</a></div>
          <div class="nav-item"><a href="<?php echo esc_url(home_url('/a-propos')); ?>" class="nav-link">À propos</a></div>
        </div>
        <?php
    }
    ?>

    <!-- Hamburger mobile -->
    <button class="nav-burger" id="navBurger" aria-label="Menu de navigation">
      <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
        <line x1="3" y1="6" x2="21" y2="6"></line>
        <line x1="3" y1="12" x2="21" y2="12"></line>
        <line x1="3" y1="18" x2="21" y2="18"></line>
      </svg>
    </button>
  </nav>

</header>

<?php if (!is_front_page()) : ?>
<!-- Bandeau d'edition hebdomadaire -->
<div class="edition-band">
  <div class="edition-inner">
    <span class="edition-date"><?php echo esc_html(date_i18n('l j F Y')); ?> &middot; Edition hebdomadaire</span>
    <form role="search" method="get" class="edition-search" action="<?php echo esc_url(home_url('/')); ?>">
      <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
      <input type="search" placeholder="Rechercher dans Tangalt…" value="<?php echo get_search_query(); ?>" name="s" aria-label="Rechercher" required />
    </form>
    <span class="edition-rubrique"><?php the_title(); ?></span>
  </div>
</div>

<main id="main" class="site-main" role="main">
<?php endif; ?>
