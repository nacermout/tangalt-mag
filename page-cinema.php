<?php
/**
 * Template Name: Tangalt — Cinéma amazigh
 * ----------------------------------------------------
 * Implémentation HAUTE FIDÉLITÉ du design "Cinéma"
 */

if (!defined('ABSPATH')) exit;
get_header();
?>

<style>
    /* ══════════ CONFIG CINÉMA (VIOLET NUIT) ══════════ */
    :root {
      --ci:#2A1060;
      --ci-light:#7A50C8;
      --ci-pale:#F2EEFF;
    }
    [data-theme="dark"] {
      --ci:#3A1A80;
      --ci-light:#9A70E8;
      --ci-pale:rgba(42,16,96,.15);
    }
    
    .ci-hero {
      position: relative;
      overflow: hidden;
      background: linear-gradient(135deg, #0A0418 0%, #160830 60%, #110C08 100%);
      color: #FFFFFF;
    }
    .ci-hero::before {
      content: '';
      position: absolute;
      inset: 0;
      background: repeating-linear-gradient(45deg, transparent, transparent 20px, rgba(122, 80, 200, .04) 20px, rgba(122, 80, 200, .04) 21px);
    }
    .ci-hero::after {
      content: '🎬';
      position: absolute;
      right: 6%;
      top: 50%;
      transform: translateY(-50%);
      font-size: clamp(8rem, 15vw, 14rem);
      opacity: .04;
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
      border: 1px solid rgba(122, 80, 200, .35);
      color: var(--ci-light);
      padding: .3rem .9rem;
      margin-bottom: 1.6rem;
      font-weight: 600;
    }
    .h-badge::before { content: ''; width: 14px; height: 1px; background: var(--ci-light); }
    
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
      color: var(--ci-light);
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
      color: var(--ci-light);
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
    .sh em { font-style: italic; color: var(--ink-faint); font-size: 1rem; margin-left: .5rem; }
    
    .vp {
      font-family: 'Fira Sans', sans-serif;
      font-size: .6rem;
      letter-spacing: .1em;
      text-transform: uppercase;
      border-bottom: 1px solid var(--ci);
      color: var(--ci);
      padding-bottom: .1rem;
      display: inline-flex;
      align-items: center;
      gap: .4rem;
      transition: color .15s;
      text-decoration: none;
      font-weight: 600;
    }
    .vp::after { content: '→'; }
    
    /* Vedette / Profile Artiste */
    .ved {
      display: grid;
      grid-template-columns: 200px 1fr;
      gap: 2.5rem;
      border: 1px solid var(--border);
      border-left: 3px solid var(--ci-light);
      background: #FFFFFF;
      padding: 2.2rem;
      margin-bottom: 1.5rem;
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
      position: relative;
    }
    .ved-ini {
      font-family: 'EB Garamond', serif;
      font-size: 3.5rem;
      font-weight: 700;
      color: var(--ci-light);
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
      color: var(--ci-light);
      font-weight: 600;
    }
    .vt span { width: 15px; height: 1px; background: var(--ci-light); display: block; }
    
    .ved-nom {
      font-family: 'EB Garamond', serif;
      font-size: 2.2rem;
      font-weight: 800;
      line-height: 1;
      color: var(--cream);
      margin-bottom: .4rem;
      letter-spacing: -0.02em;
    }
    .ved-dates {
      font-family: 'Fira Sans', sans-serif;
      font-size: .65rem;
      letter-spacing: .1em;
      text-transform: uppercase;
      color: var(--ci-light);
      margin-bottom: 1.2rem;
      font-weight: 500;
    }
    .ved-desc {
      font-family: 'EB Garamond', serif;
      font-size: 1.15rem;
      line-height: 1.75;
      color: var(--ink-dim);
      margin-bottom: 1.2rem;
    }
    .ved-films {
      font-family: 'EB Garamond', serif;
      font-size: 1rem;
      font-style: italic;
      line-height: 1.6;
      color: var(--ink-dim);
      padding-top: 1rem;
      border-top: 1px solid #F0EAE5;
    }
    .ved-films strong { color: var(--cream); font-style: normal; font-weight: 600; }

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
      color: var(--ci-light);
      white-space: nowrap;
      font-weight: 600;
    }
    .sd::after { content: ''; flex: 1; height: 1px; background: var(--border); }

    /* Grille de Cinémathèque */
    .cinema-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
      gap: 1px;
      background: var(--border);
      border: 1px solid var(--border);
    }
    .gc {
      background: #FFFFFF;
      padding: 1.8rem;
      text-decoration: none;
      transition: background .15s;
      display: flex;
      flex-direction: column;
      min-height: 180px;
    }
    .gc:hover { background: #FAFAFA; }
    .gc-type {
      font-family: 'Fira Sans', sans-serif;
      font-size: .55rem;
      letter-spacing: .14em;
      text-transform: uppercase;
      color: var(--ci-light);
      margin-bottom: .6rem;
      font-weight: 600;
    }
    .gc-titre {
      font-family: 'EB Garamond', serif;
      font-size: 1.3rem;
      font-weight: 700;
      color: var(--cream);
      margin-bottom: .3rem;
      line-height: 1.2;
      transition: color .15s;
    }
    .gc:hover .gc-titre { color: var(--ci-light); }
    .gc-meta {
      font-family: 'Fira Sans', sans-serif;
      font-size: .65rem;
      color: var(--ink-faint);
      margin-bottom: .8rem;
    }
    .gc-desc {
      font-family: 'EB Garamond', serif;
      font-size: 1rem;
      font-style: italic;
      line-height: 1.6;
      color: var(--ink-dim);
    }

    @media(max-width:768px) {
      .ved { grid-template-columns: 1fr; }
      .ved-p { max-width: 160px; aspect-ratio: 1; }
    }
</style>

<!-- HERO SECTION -->
<div class="ci-hero">
    <div class="hero-i">
      <div class="h-badge">Septième art amazigh</div>
      <h1 class="htit">Cinéma<em>amazigh & kabyle</em></h1>
      <p class="hdesc">Des premiers films algériens aux documentaires de la diaspora — un cinéma qui cherche son identité, sa langue et sa place dans le monde.</p>
      <div class="hstats">
        <div class="hs"><span class="hs-n">85+</span><span class="hs-l">Cinéastes répertoriés</span></div>
        <div class="hs"><span class="hs-n">200+</span><span class="hs-l">Films référencés</span></div>
        <div class="hs"><span class="hs-n">1954</span><span class="hs-l">Premier film kabyle</span></div>
        <div class="hs"><span class="hs-n">8</span><span class="hs-l">Festivals recensés</span></div>
      </div>
    </div>
</div>

<main class="main-wrap">

    <!-- SECTION VEDETTES -->
    <div class="sh">
        <div><h2>Cinéastes fondateurs <em>— Algérie</em></h2></div>
        <a href="#" class="vp">Répertoire complet</a>
    </div>

    <div class="ved">
      <div class="ved-p"><div class="ved-ini">MA</div></div>
      <div class="ved-b">
        <div class="vt"><span></span>Cinéaste · Algérie</div>
        <div class="ved-nom">Merzak Allouache</div>
        <div class="ved-dates">Né en 1944 · Alger, Algérie</div>
        <p class="ved-desc">Le cinéaste algérien le plus important de sa génération. <em>Omar Gatlato</em> (1976) révolutionne le cinéma algérien en filmant la vie quotidienne d'un jeune Algérois avec humour et lucidité. Ses films documentent la société algérienne avec une acuité sans égale, de l'indépendance à la décennie noire en passant par les années 2000. Une œuvre de 20 films qui traverse toutes les crises de l'Algérie moderne.</p>
        <div class="ved-films"><strong>Omar Gatlato</strong> (1976) · <strong>Bab El-Oued City</strong> (1994) · <strong>Harragas</strong> (2009) · <strong>Normal!</strong> (2011) · <strong>Enquête au paradis</strong> (2017)</div>
      </div>
    </div>

    <div class="ved">
      <div class="ved-p"><div class="ved-ini">AS</div></div>
      <div class="ved-b">
        <div class="vt"><span></span>Cinéaste · Mauritanie / Kabylie</div>
        <div class="ved-nom">Abderrahmane Sissako</div>
        <div class="ved-dates">Né en 1961 · Sahel / Paris</div>
        <p class="ved-desc">Cinéaste mauritanien d'expression berbère et française. <em>Bamako</em> (2006) met en scène le procès symbolique de la Banque mondiale et du FMI dans une cour d'un village malien. <em>Timbuktu</em> (2014) — Ours d'or à Berlin — dénonce l'occupation jihadiste du Nord Mali touareg avec une beauté formelle déchirante.</p>
        <div class="ved-films"><strong>Bamako</strong> (2006) · <strong>Timbuktu</strong> (2014) · <strong>En attendant le bonheur</strong> (2002) · <strong>Heremakono</strong></div>
      </div>
    </div>

    <!-- SECTION GRID -->
    <div class="sd"><h3>Cinéma documentaire amazigh</h3></div>
    <div class="cinema-grid">
      <div class="gc"><div class="gc-type">Documentaire · Taqbaylit</div><div class="gc-titre">La Colline oubliée</div><div class="gc-meta">Adapté du roman de Mammeri · 1996</div><div class="gc-desc">Adaptation cinématographique du roman fondateur de Mammeri. Premier long métrage en taqbaylit dans l'histoire du cinéma algérien.</div></div>
      <div class="gc"><div class="gc-type">Documentaire · Touareg</div><div class="gc-titre">Tinariwen — le blues du désert</div><div class="gc-meta">Documentaire · 2014</div><div class="gc-desc">Portrait du groupe Tinariwen et de la naissance du blues touareg dans les camps de réfugiés. La musique comme résistance identitaire.</div></div>
      <div class="gc"><div class="gc-type">Fiction · Kabylie</div><div class="gc-titre">Matoub Lounès, mon frère</div><div class="gc-meta">Malika Matoub · 1999</div><div class="gc-desc">Documentaire-portrait de Malika Matoub sur son frère assassiné. Témoignage et mémoire d'une figure de la résistance culturelle kabyle.</div></div>
      <div class="gc"><div class="gc-type">Court métrage · Diaspora</div><div class="gc-titre">Une journée au soleil</div><div class="gc-meta">Arezki Metref · Marie-Joëlle Rupp · 2017</div><div class="gc-desc">Les cafés berbères en France comme espaces culturels et politiques. Histoire de l'immigration kabyle à travers ses lieux de sociabilité.</div></div>
      <div class="gc"><div class="gc-type">Animation · Amazigh</div><div class="gc-titre">Jugurtha — le guerrier amazigh</div><div class="gc-meta">Production algérienne · 2020</div><div class="gc-desc">Film d'animation sur la vie du roi numide Jugurtha, symbole de la résistance amazighe à Rome. Premier long métrage d'animation sur ce sujet.</div></div>
      <div class="gc"><div class="gc-type">Festival · Algérie</div><div class="gc-titre">Festival du film amazigh — Tizi Ouzou</div><div class="gc-meta">Annuel · Tizi Ouzou</div><div class="gc-desc">Festival annuel dédié au cinéma amazigh. Films en taqbaylit, documentaires culturels et rencontres avec les cinéastes kabyles.</div></div>
    </div>

    <!-- Dynamic Articles Query -->
    <?php
    $cinema_posts = new WP_Query(array('post_type'=>'post','posts_per_page'=>4, 'tag' => 'cinema'));
    if ($cinema_posts->have_posts()) : ?>
        <div class="sd"><h3>Derniers articles de la revue</h3></div>
        <div class="cinema-grid">
            <?php while ($cinema_posts->have_posts()) : $cinema_posts->the_post(); ?>
                <a href="<?php the_permalink(); ?>" class="gc">
                    <div class="gc-type">Publication</div>
                    <div class="gc-titre"><?php the_title(); ?></div>
                    <div class="gc-meta"><?php the_author(); ?> · <?php echo get_the_date(); ?></div>
                    <div class="gc-desc"><?php echo wp_trim_words(get_the_excerpt(), 18); ?></div>
                </a>
            <?php endwhile; wp_reset_postdata(); ?>
        </div>
    <?php endif; ?>

</main>

<?php get_footer(); ?>
