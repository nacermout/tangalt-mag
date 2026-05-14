<?php
/**
 * Template Name: Tangalt — Arts Visuels
 * ----------------------------------------------------
 * Implémentation HAUTE FIDÉLITÉ du design "Arts visuels"
 */

if (!defined('ABSPATH')) exit;
get_header();
?>

<style>
    /* ══════════ CONFIG ARTS VISUELS (TERRE CUITE) ══════════ */
    :root {
      --ar:#6A2A1A;
      --ar-light:#C4623A;
      --ar-pale:#FBF0EA;
    }
    [data-theme="dark"] {
      --ar:#8A3A28;
      --ar-light:#D4724A;
      --ar-pale:rgba(106,42,26,.12);
    }
    
    .ar-hero {
      position: relative;
      overflow: hidden;
      background: linear-gradient(135deg, #200A04 0%, #2A1008 60%, #110C08 100%);
      color: #FFFFFF;
    }
    .ar-hero::after {
      content: '✦';
      position: absolute;
      right: 6%;
      top: 50%;
      transform: translateY(-50%);
      font-size: clamp(8rem, 16vw, 16rem);
      color: rgba(196, 98, 58, 0.04);
      pointer-events: none;
    }
    
    .hero-i {
      max-width: 1280px;
      margin: 0 auto;
      padding: 5rem 2rem 4rem;
      position: relative;
      z-index: 5;
    }
    
    .h-badge {
      display: inline-flex;
      align-items: center;
      gap: .5rem;
      font-family: 'Fira Sans', sans-serif;
      font-size: .58rem;
      letter-spacing: .22em;
      text-transform: uppercase;
      border: 1px solid rgba(196, 98, 58, .35);
      color: var(--ar-light);
      padding: .3rem .9rem;
      margin-bottom: 1.6rem;
      font-weight: 600;
    }
    .h-badge::before { content: ''; width: 14px; height: 1px; background: var(--ar-light); }
    
    .htit {
      font-family: 'EB Garamond', serif;
      font-size: clamp(2.8rem, 5.5vw, 4.8rem);
      font-weight: 800;
      line-height: .95;
      color: #fff;
      margin-bottom: .8rem;
      letter-spacing: -0.02em;
    }
    .htit em {
      display: block;
      font-style: normal;
      color: var(--ar-light);
    }
    
    .hdesc {
      font-family: 'EB Garamond', serif;
      font-size: 1.25rem;
      font-style: italic;
      color: rgba(255, 255, 255, .4);
      max-width: 620px;
      line-height: 1.75;
      margin-bottom: 3rem;
    }
    
    .hstats {
      display: flex;
      gap: 3.5rem;
      flex-wrap: wrap;
      padding-top: 2rem;
      border-top: 1px solid rgba(255, 255, 255, .08);
    }
    .hs { display: flex; flex-direction: column; }
    .hs-n {
      font-family: 'EB Garamond', serif;
      font-size: 2.5rem;
      font-weight: 700;
      line-height: 1;
      color: var(--ar-light);
    }
    .hs-l {
      font-family: 'Fira Sans', sans-serif;
      font-size: .55rem;
      letter-spacing: .12em;
      text-transform: uppercase;
      color: rgba(255, 255, 255, .28);
      margin-top: .2rem;
    }

    .main-wrap {
      max-width: 1280px;
      margin: 0 auto;
      padding: 4rem 2rem 6rem;
    }
    
    .sh {
      display: flex;
      align-items: baseline;
      justify-content: space-between;
      margin-bottom: 1.8rem;
      padding-bottom: .8rem;
      border-bottom: 1px solid var(--border);
    }
    .sh h2 { font-family: 'EB Garamond', serif; font-size: 1.6rem; font-weight: 700; color: var(--cream); }
    
    /* Vedette Artiste */
    .ved {
      display: grid;
      grid-template-columns: 200px 1fr;
      gap: 2.5rem;
      border: 1px solid var(--border);
      border-left: 3px solid var(--ar-light);
      background: #FFFFFF;
      padding: 2.2rem;
      margin-bottom: 2rem;
      transition: all 0.2s ease;
    }
    .ved:hover {
      background: #FAFAFA;
      box-shadow: 0 10px 25px rgba(0,0,0,0.03);
    }
    .ved-p {
      aspect-ratio: 3/4;
      background: linear-gradient(160deg, var(--surface), var(--bg));
      border: 1px solid var(--border);
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .ved-ini {
      font-family: 'EB Garamond', serif;
      font-size: 3.5rem;
      font-weight: 700;
      color: var(--ar-light);
      opacity: .25;
    }
    .vt {
      font-family: 'Fira Sans', sans-serif;
      font-size: .55rem;
      letter-spacing: .16em;
      text-transform: uppercase;
      margin-bottom: .8rem;
      display: flex;
      align-items: center;
      gap: .5rem;
      color: var(--ar-light);
      font-weight: 600;
    }
    .vt span { width: 15px; height: 1px; background: var(--ar-light); display: block; }
    
    .ved-nom {
      font-family: 'EB Garamond', serif;
      font-size: 2.2rem;
      font-weight: 800;
      color: var(--cream);
      margin-bottom: .4rem;
      letter-spacing: -0.02em;
    }
    .ved-dates {
      font-family: 'Fira Sans', sans-serif;
      font-size: .65rem;
      letter-spacing: .1em;
      text-transform: uppercase;
      color: var(--ar-light);
      margin-bottom: 1.2rem;
    }
    .ved-desc {
      font-family: 'EB Garamond', serif;
      font-size: 1.15rem;
      line-height: 1.75;
      color: var(--ink-dim);
      margin-bottom: 1.2rem;
    }
    .ved-works {
      font-family: 'EB Garamond', serif;
      font-size: 1rem;
      font-style: italic;
      color: var(--ink-dim);
      padding-top: 1rem;
      border-top: 1px solid #F0EAE5;
    }

    .sd {
      display: flex;
      align-items: center;
      gap: .8rem;
      margin: 3.5rem 0 1.5rem;
    }
    .sd h3 {
      font-family: 'Fira Sans', sans-serif;
      font-size: .65rem;
      letter-spacing: .2em;
      text-transform: uppercase;
      color: var(--ar-light);
      white-space: nowrap;
      font-weight: 600;
    }
    .sd::after { content: ''; flex: 1; height: 1px; background: var(--border); }

    /* Grille Art */
    .art-grid-large {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
      gap: 1px;
      background: var(--border);
      border: 1px solid var(--border);
    }
    .art-grid-small {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(380px, 1fr));
      gap: 1px;
      background: var(--border);
      border: 1px solid var(--border);
    }
    .gc {
      background: #FFFFFF;
      padding: 1.8rem;
      text-decoration: none;
      transition: all .15s;
      display: flex;
      flex-direction: column;
    }
    .gc:hover { background: #FAFAFA; transform: translateY(-2px); z-index: 2; box-shadow: 0 5px 15px rgba(0,0,0,0.02);}
    
    .gc-type {
      font-family: 'Fira Sans', sans-serif;
      font-size: .55rem;
      letter-spacing: .14em;
      text-transform: uppercase;
      color: var(--ar-light);
      margin-bottom: .6rem;
      font-weight: 600;
    }
    .gc-titre {
      font-family: 'EB Garamond', serif;
      font-size: 1.25rem;
      font-weight: 700;
      color: var(--cream);
      margin-bottom: .6rem;
      line-height: 1.2;
      transition: color .15s;
    }
    .gc:hover .gc-titre { color: var(--ar-light); }
    
    .gc-desc {
      font-family: 'EB Garamond', serif;
      font-size: 0.98rem;
      font-style: italic;
      line-height: 1.65;
      color: var(--ink-dim);
    }
    .gc-meta {
        font-family:'Fira Sans', sans-serif;
        font-size:0.6rem;
        color: var(--ink-faint);
        margin-bottom:0.6rem;
    }

    @media(max-width:768px) {
      .ved { grid-template-columns: 1fr; }
      .art-grid-small { grid-template-columns: 1fr; }
    }
</style>

<!-- HERO SECTION -->
<div class="ar-hero">
    <div class="hero-i">
      <div class="h-badge">Peinture · Sculpture · Calligraphie · Design</div>
      <h1 class="htit">Arts visuels<em>amazighs</em></h1>
      <p class="hdesc">Du tatouage traditionnel kabyle aux installations contemporaines — un art millénaire qui réinvente ses formes sans jamais perdre ses racines géométriques et symboliques.</p>
      <div class="hstats">
        <div class="hs"><span class="hs-n">60+</span><span class="hs-l">Artistes répertoriés</span></div>
        <div class="hs"><span class="hs-n">5</span><span class="hs-l">Disciplines majeures</span></div>
        <div class="hs"><span class="hs-n">∞</span><span class="hs-l">Siècles de tradition</span></div>
      </div>
    </div>
</div>

<main class="main-wrap">

    <!-- SECTION VEDETTES -->
    <div class="sh">
        <h2>Artistes <em>— Peintres, sculpteurs, graphistes</em></h2>
    </div>

    <div class="ved">
      <div class="ved-p"><div class="ved-ini">RT</div></div>
      <div class="ved-b">
        <div class="vt"><span></span>Peintre · Kabylie</div>
        <div class="ved-nom">Rachid Tighilt</div>
        <div class="ved-dates">Algérie · Contemporain</div>
        <p class="ved-desc">Peintre kabyle reconnu, d'abord connu pour ses toiles aux couleurs du terroir kabyle. Ses œuvres mêlent symbolisme amazigh et expressionnisme contemporain. Contributeur à Tangalt, il explore également l'écriture — les beaux-arts ne constituent qu'une partie de son œuvre créatrice totale.</p>
        <div class="ved-works"><strong>Tableaux de Kabylie</strong> · Expositions en Algérie et en diaspora · Tangalt a consacré un portrait à son œuvre complète.</div>
      </div>
    </div>

    <!-- ARTS TRADITIONNELS -->
    <div class="sd"><h3>Arts traditionnels amazighs</h3></div>
    <div class="art-grid-large">
      <div class="gc"><div class="gc-type">Tradition · Kabylie</div><div class="gc-titre">Poterie kabyle</div><div class="gc-desc">La poterie féminine kabyle — formes géométriques, motifs symboliques en rouge et noir sur fond naturel. Patrimoine de l'UNESCO.</div></div>
      <div class="gc"><div class="gc-type">Tradition · Touareg</div><div class="gc-titre">Art du cuir & métal</div><div class="gc-desc">Selles, sacoches, bijoux et amulettes touarègues. Géométrie subtile, symboles de protection, travail de l'argent et du cuivre.</div></div>
      <div class="gc"><div class="gc-type">Textile · Maroc</div><div class="gc-titre">Tapis amazighs</div><div class="gc-desc">Tapis berbères du Moyen Atlas, du Haut Atlas et du Souss. Géométries abstraites qui constituent un langage visuel codé transmis de mère en fille.</div></div>
      <div class="gc"><div class="gc-type">Graphisme · Tifinagh</div><div class="gc-titre">Tifinagh comme art graphique</div><div class="gc-desc">L'alphabet amazigh tifinagh détourné par les artistes contemporains — typographie, street art, design identitaire. Une esthétique en pleine renaissance.</div></div>
      <div class="gc"><div class="gc-type">Corps · Tradition</div><div class="gc-titre">Tatouages & henné berbères</div><div class="gc-desc">Les tatouages traditionnels kabyles et berbères — motifs géométriques porteurs de sens, protection, fertilité, identité tribale. Art du corps en voie de redécouverte.</div></div>
      <div class="gc"><div class="gc-type">Architecture · Tradition</div><div class="gc-titre">Architecture villageoise</div><div class="gc-desc">Le village kabyle comme œuvre d'art collective — organisation spatiale, décorations des façades, intégration dans le paysage montagnard.</div></div>
    </div>

    <!-- ART CONTEMPORAIN -->
    <div class="sd"><h3>Art contemporain amazigh</h3></div>
    <div class="art-grid-small">
      <div class="gc">
          <div class="gc-type">Peinture · Diaspora</div>
          <div class="gc-titre">Zineb Sedira</div>
          <div class="gc-meta">🇩🇿 🇫🇷 🇬🇧 · Née en 1963</div>
          <div class="gc-desc">Artiste algéro-française et britannique. Représente la France à la Biennale de Venise 2022. Œuvre sur la mémoire coloniale et l'identité diasporique algérienne.</div>
      </div>
      <div class="gc">
          <div class="gc-type">Installation · Algérie</div>
          <div class="gc-titre">Ammar Bouras</div>
          <div class="gc-meta">🇩🇿 Algérie · Contemporain</div>
          <div class="gc-desc">Artiste et commissaire d'exposition. Travail sur la mémoire collective algérienne, les archives et le patrimoine visuel amazigh.</div>
      </div>
      <div class="gc">
          <div class="gc-type">Street art · Tifinagh</div>
          <div class="gc-titre">Mouvement Tifinagh urbain</div>
          <div class="gc-meta">Kabylie · Maroc · Diaspora</div>
          <div class="gc-desc">Artistes urbains qui utilisent les caractères tifinagh comme matière graphique dans le street art. Visibilité de la langue dans l'espace public.</div>
      </div>
    </div>

    <!-- WP_Query dynamic loop -->
    <?php
    $arts_posts = new WP_Query(array('post_type'=>'post','posts_per_page'=>4, 'tag' => 'arts-visuels'));
    if ($arts_posts->have_posts()) : ?>
        <div class="sd"><h3>Derniers articles et analyses</h3></div>
        <div class="art-grid-small">
            <?php while ($arts_posts->have_posts()) : $arts_posts->the_post(); ?>
                <a href="<?php the_permalink(); ?>" class="gc">
                    <div class="gc-type">Critique d'art</div>
                    <div class="gc-titre"><?php the_title(); ?></div>
                    <div class="gc-meta"><?php the_author(); ?> · <?php echo get_the_date(); ?></div>
                    <div class="gc-desc"><?php echo wp_trim_words(get_the_excerpt(), 20); ?></div>
                </a>
            <?php endwhile; wp_reset_postdata(); ?>
        </div>
    <?php endif; ?>

</main>

<?php get_footer(); ?>
