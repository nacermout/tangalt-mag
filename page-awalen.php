<?php
/**
 * Template Name: Tangalt — Amawal
 * ----------------------------------------------------
 * Implémentation HAUTE FIDÉLITÉ de la page d'accueil Amawal.
 * Utilise le design spécifique du projet lexicographique (Dark banner & typography).
 */

if (!defined('ABSPATH')) exit;
get_header();
?>

<style>
    /* SPEC SPECIFIC: AMAWAL PORTAL */
    .amawal-hero {
      background: linear-gradient(135deg, var(--header-bg), var(--surface));
      padding: 6rem 2rem 5rem;
      position: relative;
      overflow: hidden;
      color: var(--ink);
      border-bottom: 1px solid var(--border-light);
    }
    .amawal-hero::after {
      content: 'ⵣ';
      position: absolute;
      right: 5%;
      top: 50%;
      transform: translateY(-50%);
      font-family: 'EB Garamond', serif;
      font-size: clamp(12rem, 20vw, 22rem);
      color: var(--tam-pale);
      pointer-events: none;
    }
    .ah-inner {
      max-width: 1280px;
      margin: 0 auto;
      text-align: center;
      position: relative;
      z-index: 5;
    }
    .ah-label {
      font-family: 'Fira Sans', sans-serif;
      font-size: .62rem;
      letter-spacing: .25em;
      text-transform: uppercase;
      color: var(--tam-light);
      margin-bottom: 1.2rem;
      font-weight: 600;
    }
    .ah-titre {
      font-family: 'EB Garamond', serif;
      font-size: clamp(3rem, 6vw, 5rem);
      font-weight: 800;
      line-height: 1;
      margin-bottom: .8rem;
    }
    .ah-titre em { font-style: normal; color: var(--flame); }
    .ah-desc {
      font-family: 'EB Garamond', serif;
      font-size: 1.2rem;
      font-style: italic;
      color: var(--ink-dim);
      max-width: 640px;
      margin: 0 auto 3rem;
      line-height: 1.7;
    }

    /* Dynamic Search Widget Specific for Amawal */
    .amawal-lookup {
      max-width: 600px;
      margin: 0 auto;
      display: flex;
      background: var(--bg);
      border: 1px solid var(--tam-light);
      box-shadow: 0 10px 40px var(--shadow);
    }
    .al-input {
      flex: 1;
      padding: 1.2rem 1.5rem;
      border: none;
      background: transparent;
      font-family: 'EB Garamond', serif;
      font-size: 1.2rem;
      color: var(--ink);
      outline: none;
    }
    .al-input::placeholder { font-style: italic; opacity: .6; }
    .al-btn {
      background: var(--flame);
      color: #fff;
      border: none;
      padding: 0 1.8rem;
      font-family: 'Fira Sans', sans-serif;
      font-size: .65rem;
      letter-spacing: .15em;
      text-transform: uppercase;
      font-weight: 600;
      cursor: pointer;
      transition: background .15s;
    }
    .al-btn:hover { background: var(--ember); }

    /* Alphabetic Navigation Bar */
    .alpha-nav-wrap {
      background: var(--bg);
      border-bottom: 1px solid var(--border);
      position: sticky;
      top: 0;
      z-index: 100;
    }
    .alpha-nav {
      max-width: 1280px;
      margin: 0 auto;
      padding: 0.8rem 2rem;
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 0.5rem;
    }
    .a-let {
      width: 32px;
      height: 32px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: 'EB Garamond', serif;
      font-weight: 700;
      font-size: 1rem;
      color: var(--ink);
      text-decoration: none;
      border: 1px solid transparent;
      transition: all .12s;
    }
    .a-let:hover {
      color: var(--flame);
      border-color: var(--border);
      background: var(--surface);
    }
    .a-let.active {
      background: var(--tam-light);
      color: #FFF;
      border-color: var(--tam-light);
    }

    .amawal-main {
      max-width: 1280px;
      margin: 0 auto;
      padding: 4rem 2rem 6rem;
    }

    /* Custom definition list preview matrix */
    .def-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
      gap: 1.5rem;
      margin-top: 2rem;
    }
    .def-card {
      background: var(--bg);
      border: 1px solid var(--border);
      padding: 1.8rem;
      transition: all 0.2s;
      position: relative;
    }
    .def-card:hover {
      transform: translateY(-2px);
      box-shadow: 0 10px 30px var(--shadow);
      border-color: var(--tam-light);
    }
    .def-head {
      display: flex;
      justify-content: space-between;
      align-items: baseline;
      margin-bottom: 0.6rem;
      border-bottom: 1px solid var(--border-light);
      padding-bottom: 0.6rem;
    }
    .def-mot {
      font-family: 'EB Garamond', serif;
      font-size: 1.4rem;
      font-weight: 700;
      color: var(--tam-light);
      font-style: italic;
    }
    .def-cat {
      font-family: 'Fira Sans', sans-serif;
      font-size: .55rem;
      letter-spacing: .1em;
      text-transform: uppercase;
      color: var(--ink-faint);
    }
    .def-sense {
      font-family: 'EB Garamond', serif;
      font-size: 1.05rem;
      color: var(--ink);
      line-height: 1.5;
      margin-bottom: 0.8rem;
      font-weight: 600;
    }
    .def-expl {
      font-family: 'EB Garamond', serif;
      font-size: .95rem;
      color: var(--ink-dim);
      line-height: 1.6;
      font-style: italic;
    }
    .def-link {
      display: inline-flex;
      align-items: center;
      margin-top: 1.2rem;
      font-family: 'Fira Sans', sans-serif;
      font-size: .58rem;
      letter-spacing: .08em;
      text-transform: uppercase;
      color: var(--flame);
      font-weight: 600;
      text-decoration: none;
    }
    .def-link::after { content: ' →'; }

    /* CTA Footer Amawal */
    .ama-cta-band {
      margin-top: 4rem;
      background: var(--surface);
      border: 1px solid var(--border);
      border-left: 4px solid var(--tam-light);
      padding: 2.5rem 3rem;
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 2rem;
    }
    .ac-text h3 {
      font-family: 'EB Garamond', serif;
      font-size: 1.4rem;
      font-weight: 700;
      color: var(--ink);
      margin-bottom: 0.4rem;
    }
    .ac-text p {
      font-family: 'EB Garamond', serif;
      font-size: 1.05rem;
      font-style: italic;
      color: var(--ink-dim);
    }
    .ac-btn {
      background: var(--bg);
      border: 1px solid var(--border);
      padding: 0.8rem 1.6rem;
      font-family: 'Fira Sans', sans-serif;
      font-size: .62rem;
      letter-spacing: .1em;
      text-transform: uppercase;
      font-weight: 600;
      color: var(--ink);
      text-decoration: none;
      white-space: nowrap;
      transition: 0.15s;
    }
    .ac-btn:hover { border-color: var(--tam-light); color: var(--tam-light); }

    @media(max-width: 768px) {
      .ama-cta-band { flex-direction: column; text-align: center; padding: 2rem; }
    }
</style>

<div class="amawal-hero">
    <div class="ah-inner">
        <div class="ah-label">Projet Lexicographique</div>
        <h1 class="ah-titre"><em>Awalen</em> Tangalt</h1>
        <p class="ah-desc">Le dictionnaire collaboratif du magazine — glossaire des concepts et mots-clés de la littérature amazighe contemporaine, enrichi par la communauté.</p>
        
        <form class="amawal-lookup" action="#" method="GET">
            <input type="text" placeholder="Rechercher un mot (taqbaylit ou français)..." class="al-input" required />
            <button type="submit" class="al-btn">Chercher</button>
        </form>
    </div>
</div>

<!-- Lettres Navigation Stick -->
<div class="alpha-nav-wrap">
    <div class="alpha-nav">
        <?php 
        $lettres = range('A', 'Z');
        foreach ($lettres as $l) {
            echo '<a href="#' . $l . '" class="a-let">' . $l . '</a>';
        }
        ?>
    </div>
</div>

<main class="amawal-main">
    
    <div style="display:flex; align-items:baseline; justify-content:space-between; margin-bottom:1.5rem; padding-bottom:0.8rem; border-bottom:1px solid var(--border);">
        <h2 style="font-family:'EB Garamond', serif; font-size:1.5rem; font-weight:700; color:var(--cream);">Mots récents <em>— Dernière mise à jour</em></h2>
    </div>

    <div class="def-grid">
        <!-- Static examples matching high-fidelity styling of lexicon entries -->
        <div class="def-card">
            <div class="def-head">
                <span class="def-mot">tullist</span>
                <span class="def-cat">Nom fém.</span>
            </div>
            <div class="def-sense">Nouvelle, récit court.</div>
            <p class="def-expl">Genre littéraire écrit distinct du conte oral traditionnel. En plein essor dans la littérature kabyle contemporaine depuis les années 1990.</p>
            <a href="#" class="def-link">Voir la fiche complète</a>
        </div>

        <div class="def-card">
            <div class="def-head">
                <span class="def-mot">asefru</span>
                <span class="def-cat">Nom masc.</span>
            </div>
            <div class="def-sense">Poème, chant lyrique.</div>
            <p class="def-expl">Au pluriel isefra. Genre poétique fondateur de la tradition orale taqbaylit, structuré généralement en neuf vers et trois strophes.</p>
            <a href="#" class="def-link">Voir la fiche complète</a>
        </div>

        <div class="def-card">
            <div class="def-head">
                <span class="def-mot">amawal</span>
                <span class="def-cat">Nom masc.</span>
            </div>
            <div class="def-sense">Dictionnaire, lexique.</div>
            <p class="def-expl">Dérivé de 'awal' (mot). Désigne par extension le travail de néologie moderne pour adapter la langue aux concepts contemporains.</p>
            <a href="#" class="def-link">Voir la fiche complète</a>
        </div>
    </div>

    <div class="ama-cta-band">
        <div class="ac-text">
            <h3>Contribuer au dictionnaire</h3>
            <p>Vous connaissez un mot absent du lexique ? Proposez son sens, son étymologie et un exemple.</p>
        </div>
        <a href="<?php echo site_url('/contribuer/'); ?>" class="ac-btn">Proposer un mot</a>
    </div>

</main>

<?php get_footer(); ?>
