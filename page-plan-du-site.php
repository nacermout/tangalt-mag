<?php
/**
 * Template Name: Plan du site
 * Tangalt Magazine — page-plan-du-site.php
 */

if (!defined('ABSPATH')) exit;
get_header();
?>

<style>
    .sitemap-wrap {
      max-width: 1280px;
      margin: 0 auto;
      padding: 4rem 2rem 6rem;
    }
    .sitemap-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
      gap: 1px;
      background: var(--border);
      border: 1px solid var(--border);
      margin-top: 3rem;
    }
    .sm-section {
      background: var(--bg);
      padding: 1.8rem 2rem;
    }
    .sm-titre {
      font-family: 'Fira Sans', sans-serif;
      font-size: .65rem;
      letter-spacing: .18em;
      text-transform: uppercase;
      margin-bottom: 1.2rem;
      display: flex;
      align-items: center;
      gap: .8rem;
      font-weight: 600;
    }
    .sm-titre svg, .sm-titre span.icon-dot {
      flex-shrink: 0;
    }
    .sm-list {
      list-style: none;
      padding: 0;
      margin: 0;
    }
    .sm-item {
      padding: .45rem 0;
      border-bottom: 1px solid var(--border-light);
    }
    .sm-item:last-child {
      border-bottom: none;
    }
    .sm-link {
      font-family: 'EB Garamond', serif;
      font-size: 1.05rem;
      color: var(--ink-dim);
      display: flex;
      align-items: center;
      gap: .6rem;
      text-decoration: none;
      transition: all 0.15s ease;
    }
    .sm-link:hover {
      color: var(--flame);
      transform: translateX(3px);
    }
    .sm-link::before {
      content: '';
      width: 5px;
      height: 5px;
      background: var(--border);
      flex-shrink: 0;
      border-radius: 50%;
      transition: background 0.15s;
    }
    .sm-link:hover::before {
      background: var(--flame);
    }
    .sm-sub {
      margin-left: 1.4rem;
      margin-top: .4rem;
      list-style: none;
      padding: 0;
    }
    .sm-sub .sm-item {
      padding: .25rem 0;
      border-bottom: none;
    }
    .sm-sub .sm-link {
      font-size: .92rem;
      color: var(--ink-faint);
    }
    .sm-sub .sm-link::before {
      width: 3px;
      height: 3px;
    }
    .sm-new {
      font-family: 'Fira Sans', sans-serif;
      font-size: .5rem;
      letter-spacing: .1em;
      text-transform: uppercase;
      padding: .15rem .45rem;
      background: rgba(255, 117, 24, 0.1);
      color: var(--flame);
      border: 1px solid rgba(255, 117, 24, 0.15);
      margin-left: .5rem;
      font-weight: 600;
      border-radius: 2px;
    }

    .stats-foot {
      background: var(--surface);
      border: 1px solid var(--border);
      padding: 2rem 2.5rem;
      display: flex;
      gap: 3rem;
      flex-wrap: wrap;
      margin-top: 3rem;
    }
    .stat-f-item {
      display: flex;
      flex-direction: column;
    }
    .stat-f-num {
      font-family: 'EB Garamond', serif;
      font-size: 2.2rem;
      font-weight: 800;
      color: var(--flame);
      line-height: 1;
    }
    .stat-f-lbl {
      font-family: 'Fira Sans', sans-serif;
      font-size: .55rem;
      letter-spacing: .12em;
      text-transform: uppercase;
      color: var(--ink-faint);
      margin-top: .2rem;
    }

    @media(max-width:600px){
      .sitemap-grid{grid-template-columns:1fr;}
    }
</style>

<main class="sitemap-wrap">
    <div style="margin-bottom:2rem;">
      <div style="font-family:'Fira Sans',sans-serif;font-size:.58rem;letter-spacing:.2em;text-transform:uppercase;color:var(--flame);margin-bottom:.5rem; font-weight: 600;">
          Navigation structurelle
      </div>
      <h1 style="font-family:'EB Garamond',serif;font-size:clamp(2.5rem,5vw,3.5rem);font-weight:800;color:var(--cream);margin-bottom:.5rem;">
          Plan du site
      </h1>
      <div style="font-family:'EB Garamond',serif;font-size:1.15rem;font-style:italic;color:var(--ink-dim);">
          Toutes les pages de Tangalt — portail de la littérature amazighe
      </div>
    </div>

    <div class="sitemap-grid">

      <!-- Revue Publications -->
      <div class="sm-section">
        <div class="sm-titre" style="color:var(--flame);">
            <span style="background:var(--flame);display:block;width:8px;height:8px;border-radius:1px;" class="icon-dot"></span>Revue — Publications
        </div>
        <ul class="sm-list">
          <li class="sm-item"><a href="<?php echo esc_url(home_url('/')); ?>" class="sm-link">Page d'accueil</a></li>
          <li class="sm-item"><a href="<?php echo esc_url(home_url('/archives/')); ?>" class="sm-link">Archives <span class="sm-new">Structure</span></a>
            <ul class="sm-sub">
              <li class="sm-item"><a href="<?php echo esc_url(home_url('/archives/')); ?>" class="sm-link">Consultation chronologique</a></li>
            </ul>
          </li>
          <li class="sm-item"><a href="<?php echo esc_url(home_url('/evenement/')); ?>" class="sm-link">Agenda culturel <span class="sm-new">Actif</span></a></li>
          <li class="sm-item"><a href="#" class="sm-link">Recherche d'articles</a></li>
        </ul>
      </div>

      <!-- Genres -->
      <div class="sm-section">
        <div class="sm-titre" style="color:var(--tam-light);">
            <svg width="10" height="10" viewBox="0 0 44 44"><circle cx="22" cy="22" r="18" fill="var(--tam-light)"/></svg>Genres éditoriaux
        </div>
        <ul class="sm-list">
          <li class="sm-item"><a href="<?php echo esc_url(home_url('/grand-entretien/')); ?>" class="sm-link">Grand entretien</a></li>
          <li class="sm-item"><a href="<?php echo esc_url(home_url('/rencontre/')); ?>" class="sm-link">Rencontre</a></li>
          <li class="sm-item"><a href="<?php echo esc_url(home_url('/critique/')); ?>" class="sm-link">Critique & Étude</a></li>
          <li class="sm-item"><a href="<?php echo esc_url(home_url('/chronique/')); ?>" class="sm-link">Chronique</a></li>
          <li class="sm-item"><a href="<?php echo esc_url(home_url('/dossier/')); ?>" class="sm-link">Dossier thématique</a></li>
          <li class="sm-item"><a href="<?php echo esc_url(home_url('/reportage/')); ?>" class="sm-link">Reportage</a></li>
          <li class="sm-item"><a href="<?php echo esc_url(home_url('/livre/')); ?>" class="sm-link">Présentation de livre</a></li>
          <li class="sm-item"><a href="<?php echo esc_url(home_url('/breves/')); ?>" class="sm-link">Brèves</a></li>
        </ul>
      </div>

      <!-- Culture Amazighe -->
      <div class="sm-section">
        <div class="sm-titre" style="color:var(--tam-light);">
            <svg width="10" height="10" viewBox="0 0 44 44"><polygon points="22,4 40,22 22,40 4,22" fill="var(--tam-light)"/></svg>Culture amazighe
        </div>
        <ul class="sm-list">
          <li class="sm-item"><a href="<?php echo esc_url(home_url('/tamazight/')); ?>" class="sm-link">Répertoire Tamazight</a></li>
          <li class="sm-item"><a href="<?php echo esc_url(home_url('/theatre-amazigh/')); ?>" class="sm-link">Théâtre amazigh</a></li>
          <li class="sm-item"><a href="<?php echo esc_url(home_url('/chanson-amazighe/')); ?>" class="sm-link">Chanson kabyle & amazighe</a></li>
          <li class="sm-item"><a href="<?php echo esc_url(home_url('/cinema-amazigh/')); ?>" class="sm-link">Cinéma amazigh</a></li>
          <li class="sm-item"><a href="<?php echo esc_url(home_url('/arts-visuels/')); ?>" class="sm-link">Arts visuels</a></li>
          <li class="sm-item"><a href="<?php echo esc_url(home_url('/patrimoine-oral/')); ?>" class="sm-link">Patrimoine oral</a></li>
        </ul>
      </div>

      <!-- Géographie -->
      <div class="sm-section">
        <div class="sm-titre" style="color:#4A7DB5;">
            <svg width="10" height="10" viewBox="0 0 44 44"><polygon points="15,4 29,4 40,15 40,29 29,40 15,40 4,29 4,15" fill="none" stroke="#4A7DB5" stroke-width="4"/></svg>Géographie
        </div>
        <ul class="sm-list">
          <li class="sm-item"><a href="<?php echo esc_url(home_url('/pays/algerie/')); ?>" class="sm-link">Algérie</a></li>
          <li class="sm-item"><a href="<?php echo esc_url(home_url('/pays/maroc/')); ?>" class="sm-link">Maroc</a></li>
          <li class="sm-item"><a href="<?php echo esc_url(home_url('/pays/tunisie/')); ?>" class="sm-link">Tunisie</a></li>
          <li class="sm-item"><a href="#" class="sm-link">Diaspora mondiale</a></li>
        </ul>
      </div>

      <!-- Bibliothèque -->
      <div class="sm-section">
        <div class="sm-titre" style="color:#3A6AB5;">
            <svg width="10" height="10" viewBox="0 0 44 44"><polygon points="22,4 38,13 38,31 22,40 6,31 6,13" fill="#3A6AB5"/></svg>Bibliothèque
        </div>
        <ul class="sm-list">
          <li class="sm-item"><a href="<?php echo esc_url(home_url('/bibliotheque/')); ?>" class="sm-link">Bibliothèque numérique</a></li>
          <li class="sm-item"><a href="<?php echo esc_url(home_url('/amawal/')); ?>" class="sm-link">Awalen Tangalt — Dictionnaire</a></li>
          <li class="sm-item"><a href="<?php echo esc_url(home_url('/auteur/')); ?>" class="sm-link">Profils auteurs / contributeurs</a></li>
        </ul>
      </div>

      <!-- À propos -->
      <div class="sm-section">
        <div class="sm-titre" style="color:var(--ink-faint);">
            <svg width="10" height="10" viewBox="0 0 44 44"><circle cx="22" cy="22" r="18" fill="none" stroke="var(--ink-faint)" stroke-width="4"/></svg>Informations
        </div>
        <ul class="sm-list">
          <li class="sm-item"><a href="<?php echo esc_url(home_url('/a-propos/')); ?>" class="sm-link">À propos de la revue</a></li>
          <li class="sm-item"><a href="<?php echo esc_url(home_url('/mentions-legales/')); ?>" class="sm-link">Mentions légales</a></li>
          <li class="sm-item"><a href="<?php echo esc_url(home_url('/plan-du-site/')); ?>" class="sm-link">Plan du site</a></li>
          <li class="sm-item"><a href="#" class="sm-link">Formulaire de Contact</a></li>
        </ul>
      </div>

    </div>

    <!-- Statistiques Footer Plan -->
    <div class="stats-foot">
      <div class="stat-f-item">
          <span class="stat-f-num"><?php echo wp_count_posts('post')->publish; ?></span>
          <span class="stat-f-lbl">Articles actifs</span>
      </div>
      <div class="stat-f-item">
          <span class="stat-f-num"><?php echo wp_count_terms('genre'); ?></span>
          <span class="stat-f-lbl">Genres archivés</span>
      </div>
      <div class="stat-f-item">
          <span class="stat-f-num"><?php echo wp_count_terms('auteur_invite'); ?></span>
          <span class="stat-f-lbl">Plumes répertoriées</span>
      </div>
    </div>

</main>

<?php get_footer(); ?>
