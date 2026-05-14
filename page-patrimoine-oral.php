<?php
/**
 * Template Name: Tangalt — Patrimoine oral
 * ----------------------------------------------------
 * Implémentation HAUTE FIDÉLITÉ du design "Patrimoine oral"
 */

if (!defined('ABSPATH')) exit;
get_header();
?>

<style>
    /* ══════════ CONFIG PATRIMOINE ORAL (VERT PROFOND) ══════════ */
    :root {
      --po:#1A4A2A;
      --po-light:#3A9A5A;
      --po-pale:#EEF8F2;
    }
    [data-theme="dark"] {
      --po:#1E5A32;
      --po-light:#4AB56A;
      --po-pale:rgba(26,74,42,.12);
    }
    
    .po-hero {
      position: relative;
      overflow: hidden;
      background: linear-gradient(135deg, #081A0E 0%, #0E2A18 60%, #110C08 100%);
      color: #FFFFFF;
    }
    .po-hero::after {
      content: '📜';
      position: absolute;
      right: 6%;
      top: 50%;
      transform: translateY(-50%);
      font-size: clamp(8rem, 15vw, 14rem);
      opacity: .03;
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
      border: 1px solid rgba(58, 154, 90, .35);
      color: var(--po-light);
      padding: .3rem .9rem;
      margin-bottom: 1.6rem;
      font-weight: 600;
    }
    .h-badge::before { content: ''; width: 14px; height: 1px; background: var(--po-light); }
    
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
      color: var(--po-light);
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
    .hdesc .tam { color: var(--tam-light); }
    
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
      color: var(--po-light);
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
      border-bottom: 1px solid var(--po);
      color: var(--po);
      padding-bottom: .1rem;
      display: inline-flex;
      align-items: center;
      gap: .4rem;
      text-decoration: none;
      font-weight: 600;
    }
    .vp::after { content: '→'; }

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
      color: var(--po-light);
      white-space: nowrap;
      font-weight: 600;
    }
    .sd::after { content: ''; flex: 1; height: 1px; background: var(--border); }

    /* Proverbes System */
    .proverbe-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(380px, 1fr));
      gap: 1rem;
    }
    .proverbe-card {
      background: #FFFFFF;
      border: 1px solid var(--border);
      border-left: 3px solid var(--po-light);
      padding: 1.6rem;
      transition: background .15s;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }
    .proverbe-card:hover { background: #FAFAFA; }
    
    .pv-tam {
      font-family: 'EB Garamond', serif;
      font-size: 1.3rem;
      font-style: italic;
      color: var(--tam-light);
      margin-bottom: .6rem;
      line-height: 1.5;
      font-weight: 500;
    }
    .pv-fr {
      font-family: 'EB Garamond', serif;
      font-size: 1.05rem;
      color: var(--ink-dim);
      margin-bottom: .8rem;
      font-style: italic;
    }
    .pv-theme {
      font-family: 'Fira Sans', sans-serif;
      font-size: .55rem;
      letter-spacing: .12em;
      text-transform: uppercase;
      color: var(--ink-faint);
      border-top: 1px solid #F0EAE5;
      padding-top: 0.6rem;
    }

    /* Contes Grid */
    .contes-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
      gap: 1px;
      background: var(--border);
      border: 1px solid var(--border);
      margin-bottom: 3rem;
    }
    .conte-card {
      background: #FFFFFF;
      padding: 1.8rem;
      cursor: pointer;
      transition: background .15s;
      display: flex;
      flex-direction: column;
    }
    .conte-card:hover { background: #FAFAFA; }
    
    .co-titre {
      font-family: 'EB Garamond', serif;
      font-size: 1.25rem;
      font-weight: 700;
      color: var(--cream);
      margin-bottom: .3rem;
      line-height: 1.2;
    }
    .conte-card:hover .co-titre { color: var(--po-light); }
    
    .co-tam {
      font-family: 'EB Garamond', serif;
      font-size: .95rem;
      font-style: italic;
      color: var(--tam-light);
      margin-bottom: .6rem;
    }
    .gc-meta {
      font-family: 'Fira Sans', sans-serif;
      font-size: .58rem;
      color: var(--ink-faint);
      margin-bottom: .8rem;
    }
    .co-desc {
      font-family: 'EB Garamond', serif;
      font-size: .98rem;
      font-style: italic;
      line-height: 1.6;
      color: var(--ink-dim);
      flex: 1;
      margin-bottom: 1.2rem;
    }
    .gc-tags { display: flex; gap: .4rem; flex-wrap: wrap; }
    .gtag {
      font-family: 'Fira Sans', sans-serif;
      font-size: .5rem;
      letter-spacing: .06em;
      text-transform: uppercase;
      padding: .15rem .45rem;
      border: 1px solid var(--border);
      color: var(--ink-faint);
      font-weight: 600;
    }
    .gtag.ref { color: var(--po-light); border-color: rgba(58, 154, 90, .3); }

    /* Info Box & Tullist */
    .info-box {
      background: #FFFFFF;
      border: 1px solid var(--border);
      border-left: 3px solid var(--po-light);
      padding: 2rem 2.5rem;
      margin: 2rem 0 3rem;
      box-shadow: 0 5px 15px rgba(0,0,0,0.02);
    }
    .ib-label {
      font-family: 'Fira Sans', sans-serif;
      font-size: .58rem;
      letter-spacing: .16em;
      text-transform: uppercase;
      color: var(--po-light);
      margin-bottom: .8rem;
      font-weight: 600;
    }
    .ib-val {
      font-family: 'EB Garamond', serif;
      font-size: 1.2rem;
      color: var(--cream);
      line-height: 1.7;
    }
    .ib-sub {
      font-family: 'Fira Sans', sans-serif;
      font-size: .65rem;
      color: var(--ink-faint);
      margin-top: 1rem;
      padding-top: 1rem;
      border-top: 1px solid #F0EAE5;
    }

    .g3 {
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
    }
    .gc:hover { background: #FAFAFA; }
    
    .gc-type {
      font-family: 'Fira Sans', sans-serif;
      font-size: .55rem;
      letter-spacing: .14em;
      text-transform: uppercase;
      color: var(--po-light);
      margin-bottom: .5rem;
      font-weight: 600;
    }
    .gc-titre-v {
      font-family: 'EB Garamond', serif;
      font-size: 1.2rem;
      font-weight: 700;
      color: var(--cream);
      margin-bottom: .3rem;
    }
    .gc:hover .gc-titre-v { color: var(--po-light); }

    @media(max-width:600px) {
      .proverbe-grid { grid-template-columns: 1fr; }
    }
</style>

<!-- HERO SECTION -->
<div class="po-hero">
    <div class="hero-i">
      <div class="h-badge">Proverbes · Contes · Tradition orale</div>
      <h1 class="htit">Patrimoine<em>oral amazigh</em></h1>
      <p class="hdesc">Avant l'écriture, il y avait la voix. Les <span class="tam">timuɣar</span> (proverbes), les contes, les devinettes et les légendes — la bibliothèque vivante d'un peuple qui a survécu en parlant.</p>
      <div class="hstats">
        <div class="hs"><span class="hs-n">2000+</span><span class="hs-l">Proverbes collectés</span></div>
        <div class="hs"><span class="hs-n">400+</span><span class="hs-l">Contes répertoriés</span></div>
        <div class="hs"><span class="hs-n">∞</span><span class="hs-l">Siècles de transmission</span></div>
      </div>
    </div>
</div>

<main class="main-wrap">

    <!-- PROVERBES -->
    <div class="sh">
        <h2>Proverbes <span class="tam" style="color:var(--tam-light); font-style:italic;">timuɣar</span> <em>— La sagesse en une phrase</em></h2>
        <a href="#" class="vp">Répertoire complet</a>
    </div>

    <div class="sd"><h3>Sagesse & Vie sociale</h3></div>
    <div class="proverbe-grid">
        <div class="proverbe-card">
          <div class="pv-tam">« Awɣen-t wid is-nnan : ul-ik yesɛa sser. »</div>
          <div class="pv-fr">« Ils l'ont vaincu ceux qui lui ont dit : ton cœur a de la valeur. »</div>
          <div class="pv-theme">Thème : Flatterie · Ruse · Relations humaines</div>
        </div>
        
        <div class="proverbe-card">
          <div class="pv-tam">« Tutlayt d igenni, ma teɣli ur tkerrez. »</div>
          <div class="pv-fr">« La langue est comme le ciel — si elle tombe, elle ne laboure pas. »</div>
          <div class="pv-theme">Thème : Langue · Parole · Responsabilité</div>
        </div>

        <div class="proverbe-card">
          <div class="pv-tam">« Leqbayel d imi n uẓar — ma yebḍa yettuɣal. »</div>
          <div class="pv-fr">« Les Kabyles sont comme la bouche du ravin — s'il se divise, il revient. »</div>
          <div class="pv-theme">Thème : Unité · Cohésion · Identité</div>
        </div>
        
        <div class="proverbe-card">
          <div class="pv-tam">« Tafukt ur tettili ɣef yiwet n taddart. »</div>
          <div class="pv-fr">« Le soleil n'est pas uniquement pour un seul village. »</div>
          <div class="pv-theme">Thème : Justice · Universalité · Partage</div>
        </div>
    </div>

    <!-- CONTES -->
    <div class="sh" style="margin-top:4rem;">
        <h2>Contes <span class="tam" style="color:var(--tam-light); font-style:italic;">tullas</span> <em>— Récits fondateurs</em></h2>
        <a href="#" class="vp">Répertoire complet</a>
    </div>

    <div class="contes-grid">
      <div class="conte-card">
        <div class="co-titre">Tafunast igujilen</div>
        <div class="co-tam">La génisse des orphelins</div>
        <div class="gc-meta">Collecté par Boulifa · Kabylie</div>
        <div class="co-desc">Une génisse magique nourrit des orphelins. Conte de générosité et de justice immanente. Le plus célèbre des contes kabyles.</div>
        <div class="gc-tags"><span class="gtag ref">Taqbaylit</span><span class="gtag">Publié</span></div>
      </div>

      <div class="conte-card">
        <div class="co-titre">La fille de l'agellid</div>
        <div class="co-tam">Yelli-s n uqellid</div>
        <div class="gc-meta">Tradition orale kabyle</div>
        <div class="co-desc">Conte fondateur de l'éthique kabyle. La fille du roi qui choisit la vérité contre le pouvoir. Base morale de la culture amazighe.</div>
        <div class="gc-tags"><span class="gtag ref">Taqbaylit</span><span class="gtag">Éthique</span></div>
      </div>

      <div class="conte-card">
        <div class="co-titre">L'oiseau de la tempête</div>
        <div class="co-tam">Ajgu n lḥa</div>
        <div class="gc-meta">Variant du conte d'Amour et Psyché</div>
        <div class="co-desc">La fille emportée par un mystérieux époux-oiseau. Lien direct fascinant entre la tradition amazighe et l'antiquité latine.</div>
        <div class="gc-tags"><span class="gtag ref">Taqbaylit</span><span class="gtag">Mythe</span></div>
      </div>

      <div class="conte-card">
        <div class="co-titre">Tin Hinan</div>
        <div class="co-tam">La reine des Touareg</div>
        <div class="gc-meta">Tradition touarègue · Ahaggar</div>
        <div class="co-desc">La reine légendaire des Touareg de l'Ahaggar. Mythe fondateur de l'identité touarègue et de la matrilinéarité millénaire.</div>
        <div class="gc-tags"><span class="gtag ref" style="color:var(--tam-light); border-color:rgba(200,160,82,.3);">Tamahaq</span><span class="gtag">Légende</span></div>
      </div>
    </div>

    <!-- TULLIST / NOUVELLE -->
    <div class="sh">
        <h2>Genre <span class="tam" style="color:var(--tam-light); font-style:italic;">tullist</span> <em>— La nouvelle écrite</em></h2>
        <a href="#" class="vp">Toutes les nouvelles</a>
    </div>

    <div class="info-box">
      <div class="ib-label">Qu'est-ce que la tullist ?</div>
      <div class="ib-val">La <span class="tam" style="color:var(--tam-light);">tullist</span> est le genre de la nouvelle en tamazight — texte court, fiction narrative, situation dramatique. Distincte du conte oral traditionnel (<span class="tam" style="color:var(--tam-light);">tamacahuṭ</span>), elle constitue une forme écrite moderne en plein essor depuis 1990.</div>
      <div class="ib-sub">Principales maisons d'édition : Achab · Imedyazen · Axxam n tmusni</div>
    </div>

    <div class="g3">
      <div class="gc">
          <div class="gc-type">Tullist · Taqbaylit</div>
          <div class="gc-titre-v">Tiɣri n tnaṭ</div>
          <div class="gc-meta">Recueil collectif · Achab</div>
          <div class="co-desc">Anthologie de nouvelles kabyles d'auteurs contemporains. Témoignage de la vitalité du genre court.</div>
      </div>
      <div class="gc">
          <div class="gc-type">Tullist · Tachelhit</div>
          <div class="gc-titre-v">Nouvelles du Souss</div>
          <div class="gc-meta">Anthologie · Maroc</div>
          <div class="co-desc">Recueil de nouvelles en tachelhit. Vie rurale, exil, modernité et tradition au Maroc amazigh.</div>
      </div>
      <div class="gc">
          <div class="gc-type">Tullist · Taqbaylit</div>
          <div class="gc-titre-v">Tanmirant n Yidir</div>
          <div class="gc-meta">Auteur kabyle · 2020</div>
          <div class="co-desc">Nouvelles sur la vie en Kabylie contemporaine — humour, nostalgie, critique sociale saisie sur le vif.</div>
      </div>
    </div>

</main>

<?php get_footer(); ?>
