<?php
/**
 * Tangalt Magazine — footer.php
 * ----------------------------------------------------
 * Clôture la structure principale de la page, met en place
 * le pied de page à 4 colonnes et intègre le JavaScript natif.
 *
 * Strictement conforme aux directives de design (zéro emoji, pas de jQuery).
 */

if (!defined('ABSPATH')) {
    exit; // Sécurité
}
?>

<?php if (!is_front_page()) : ?>
</main><!-- /main.site-main -->
<?php endif; ?>

<footer class="site-footer" role="contentinfo">

  <div class="footer-inner">

    <!-- Colonne 1 : Identité et Volume -->
    <div class="footer-brand">
      <div class="footer-logo">
        <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/logo-tangalt_orange.png'); ?>" 
             alt="Tangalt" class="footer-logo-img">
      </div>
      <div class="footer-tagline" style="margin-bottom: 0.5rem;">Magazine littéraire amazigh</div>
      <div class="footer-issn" style="line-height: 1.5; margin-bottom: 0.8rem;">
        Fondée en octobre 2022 par<br>
        <a href="<?php echo esc_url(home_url('/auteurs')); ?>" style="color: inherit; text-decoration: underline; text-underline-offset: 2px;">Nacer (Uderghal) Mouterfi</a> - 
        <a href="<?php echo esc_url(home_url('/auteurs')); ?>" style="color: inherit; text-decoration: underline; text-underline-offset: 2px;">Tahar Ould Amar</a> - 
        <a href="<?php echo esc_url(home_url('/auteurs')); ?>" style="color: inherit; text-decoration: underline; text-underline-offset: 2px;">Mohand Akli Salhi</a>
      </div>
      <div class="footer-since" style="margin-top: 0.5rem; line-height: 1.5;">
        Vol. <?php echo esc_html(tangalt_get_volume()); ?> &middot; 
        <?php 
        $count_posts = wp_count_posts();
        $published_posts = isset($count_posts->publish) ? $count_posts->publish : 0;
        
        $count_kab = 0;
        $count_fr = 0;
        
        // Count posts by language using WP_Query targeting the Polylang 'language' taxonomy directly
        // to avoid pll_count_posts which might just return 0 if called improperly.
        $count_kab_query = new WP_Query(array('post_type' => 'post', 'post_status' => 'publish', 'fields' => 'ids', 'posts_per_page' => -1, 'tax_query' => array(array('taxonomy' => 'language', 'field' => 'slug', 'terms' => array('kab', 'taq', 'tamazight')))));
        $count_kab = $count_kab_query->found_posts;
        
        $count_fr_query = new WP_Query(array('post_type' => 'post', 'post_status' => 'publish', 'fields' => 'ids', 'posts_per_page' => -1, 'tax_query' => array(array('taxonomy' => 'language', 'field' => 'slug', 'terms' => array('fr', 'fr_FR', 'francais')))));
        $count_fr = $count_fr_query->found_posts;

        // If Polylang functions exist, try using pll_count_posts as a fallback if the query returned 0
        if ($count_kab == 0 && function_exists('pll_count_posts')) {
            $count_kab = pll_count_posts('kab');
            if (!$count_kab) $count_kab = pll_count_posts('taq');
        }
        if ($count_fr == 0 && function_exists('pll_count_posts')) {
            $count_fr = pll_count_posts('fr');
        }

        $today = date_i18n('j F Y');
        ?>
        À la date du <?php echo esc_html($today); ?>, notre magazine a publié <?php echo esc_html($published_posts); ?> articles : <br>
        <strong><?php echo esc_html($count_kab); ?> en tamazight - <?php echo esc_html($count_fr); ?> en français</strong>.
      </div>
    </div>

    <!-- Colonne 2 : Revue -->
    <div>
      <div class="footer-col-label">Revue</div>
      <?php 
      if (has_nav_menu('footer-1')) {
          wp_nav_menu(array(
              'theme_location' => 'footer-1',
              'container'      => false,
              'menu_class'     => 'footer-links',
              'depth'          => 1
          ));
      } else {
          ?>
          <ul class="footer-links">
            <li><a href="<?php echo esc_url(home_url('/revue/editorial')); ?>">Éditorial</a></li>
            <li><a href="<?php echo esc_url(home_url('/revue/actualite')); ?>">Actualité</a></li>
            <li><a href="<?php echo esc_url(home_url('/revue/reportage')); ?>">Reportage</a></li>
            <li><a href="<?php echo esc_url(home_url('/revue/dossier')); ?>">Dossiers</a></li>
            <li><a href="<?php echo esc_url(home_url('/revue/breves')); ?>">Brèves</a></li>
          </ul>
          <?php 
      }
      ?>
    </div>

    <!-- Colonne 3 : Création -->
    <div>
      <div class="footer-col-label">Création</div>
      <?php 
      if (has_nav_menu('footer-2')) {
          wp_nav_menu(array(
              'theme_location' => 'footer-2',
              'container'      => false,
              'menu_class'     => 'footer-links',
              'depth'          => 1
          ));
      } else {
          ?>
          <ul class="footer-links">
            <li><a href="<?php echo esc_url(home_url('/creation/grand-entretien')); ?>">Grands entretiens</a></li>
            <li><a href="<?php echo esc_url(home_url('/creation/poesie')); ?>">Poésie</a></li>
            <li><a href="<?php echo esc_url(home_url('/creation/chronique')); ?>">Chroniques</a></li>
            <li><a href="<?php echo esc_url(home_url('/creation/etude')); ?>">Études &amp; Critiques</a></li>
            <li><a href="<?php echo esc_url(home_url('/creation/nouvelles')); ?>">Nouvelles</a></li>
          </ul>
          <?php 
      }
      ?>
    </div>

    <!-- Colonne 4 : À propos -->
    <div>
      <div class="footer-col-label">À propos</div>
      <?php 
      if (has_nav_menu('footer-3')) {
          wp_nav_menu(array(
              'theme_location' => 'footer-3',
              'container'      => false,
              'menu_class'     => 'footer-links',
              'depth'          => 1
          ));
      } else {
          ?>
          <ul class="footer-links">
            <li><a href="<?php echo esc_url(home_url('/a-propos')); ?>">La revue</a></li>
            <li><a href="<?php echo esc_url(home_url('/comite-de-lecture')); ?>">Comité de lecture</a></li>
            <li><a href="<?php echo esc_url(home_url('/contribuer')); ?>">Contribuer</a></li>
            <li><a href="<?php echo esc_url(home_url('/amawal')); ?>">Awalen Tangalt</a></li>
            <li><a href="<?php echo esc_url(home_url('/contact')); ?>">Contact</a></li>
            <li><a href="<?php echo esc_url(home_url('/mentions-legales')); ?>">Mentions légales</a></li>
          </ul>
          <?php 
      }
      ?>
    </div>

  </div>

  <!-- Copyright et Crédits -->
  <div class="footer-bottom">
    <span class="footer-copy">&copy; <?php echo esc_html(date('Y')); ?> Tangalt &mdash; Revue de littérature amazighe. Tous droits réservés.</span>
    <span class="footer-credit">
      Design &amp; développement : <a href="https://scriptaweb.ca/" target="_blank">Nacer Mouterfi</a> &middot; Thème natif WordPress
    </span>
  </div>
</footer>

<?php wp_footer(); ?>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    // ── Commutateur de Mode Sombre / Clair ──
    const root = document.documentElement;
    const btn = document.getElementById('modeBtn');
    const icon = document.getElementById('modeIcon');

    if (btn && icon) {
      function updateIcon() {
        const isDark = root.getAttribute('data-theme') === 'dark';
        icon.innerHTML = isDark
          ? '<circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/>'
          : '<path d="M21 12.79A9 9 0 1111.21 3a7 7 0 009.79 9.79z"/>';
      }

      // Applique l'icône correcte au démarrage
      updateIcon();

      btn.addEventListener('click', function() {
        const currentTheme = root.getAttribute('data-theme');
        const nextTheme = currentTheme === 'dark' ? 'light' : 'dark';
        root.setAttribute('data-theme', nextTheme);
        localStorage.setItem('tangalt-theme', nextTheme);
        updateIcon();
      });
    }

    // ── Menu Hamburger Mobile ──
    const burger = document.getElementById('navBurger');
    const nav = document.getElementById('navMain');
    if (burger && nav) {
      burger.addEventListener('click', function() {
        nav.classList.toggle('open');
      });
    }

    // ── Barre de progression de lecture au défilement ──
    const prog = document.getElementById('tg-reading-bar');
    if (prog) {
      window.addEventListener('scroll', function() {
        const scrollTop = document.documentElement.scrollTop || document.body.scrollTop;
        const scrollHeight = document.documentElement.scrollHeight - document.documentElement.clientHeight;
        const progressPercent = scrollHeight > 0 ? (scrollTop / scrollHeight) * 100 : 0;
        prog.style.width = progressPercent + '%';
      });
    }
    // ── Effet Noir & Blanc : Toggle couleur au clic ──
    document.querySelectorAll('.ac-img, .article-img').forEach(function(img) {
        img.addEventListener('click', function() {
            this.classList.toggle('colorise');
        });
    });
  });
</script>

</body>
</html>
