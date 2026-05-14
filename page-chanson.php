<?php
/**
 * Template Name: Tangalt — Chanson amazighe
 * ----------------------------------------------------
 * Implémentation HAUTE FIDÉLITÉ du design "Chanson"
 */

if (!defined('ABSPATH')) exit;
get_header();
?>

<style>
    /* ══════════ CONFIG CHANSON (CUIVRE / OR) ══════════ */
    :root {
      --mu:#7A2E1A;
      --mu-light:#D4622A;
      --mu-gold:#D4A017;
    }
    [data-theme="dark"] {
      --mu:#9A3E28;
      --mu-light:#E0723A;
    }

    .mu-hero {
      position: relative;
      overflow: hidden;
      background: linear-gradient(135deg,#2A0E06 0%,#1E0A04 60%,#110C08 100%);
      color: #FFFFFF;
    }
    .mu-hero::before {
      content:'';
      position:absolute;
      inset:0;
      background:repeating-linear-gradient(45deg,transparent,transparent 16px,rgba(212,160,23,.04) 16px,rgba(212,160,23,.04) 17px);
      pointer-events:none;
    }
    .mu-hero::after {
      content:'♪';
      position:absolute;
      right:5%;
      top:50%;
      transform:translateY(-50%);
      font-size:clamp(8rem, 14vw, 14rem);
      color:rgba(212,160,23,.04);
      line-height:1;
      pointer-events:none;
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
      gap: .6rem;
      font-family: 'Fira Sans', sans-serif;
      font-size: .58rem;
      letter-spacing: .24em;
      text-transform: uppercase;
      border: 1px solid rgba(212,160,23,.35);
      color: var(--mu-gold);
      padding: .3rem 1rem;
      margin-bottom: 1.8rem;
      font-weight: 600;
    }
    .h-badge::before { content: ''; width: 16px; height: 1px; background: var(--mu-gold); }

    .htit {
      font-family: 'EB Garamond', serif;
      font-size: clamp(2.5rem, 5vw, 5rem);
      font-weight: 800;
      line-height: .95;
      color: #fff;
      margin-bottom: .7rem;
      letter-spacing: -0.02em;
    }
    .htit em {
      display: block;
      font-style: normal;
      color: var(--mu-gold);
    }
    
    .hdesc {
      font-family: 'EB Garamond', serif;
      font-size: 1.15rem;
      font-style: italic;
      color: rgba(255, 255, 255, .45);
      max-width: 640px;
      line-height: 1.7;
      margin-bottom: 2.8rem;
    }
    .tam { font-style: italic; color: var(--tam-light); }

    .hstats {
      display: flex;
      gap: 2.5rem;
      flex-wrap: wrap;
      padding-top: 1.8rem;
      border-top: 1px solid rgba(255,255,255,.08);
    }
    .hst { display: flex; flex-direction: column; }
    .hst-num {
      font-family: 'EB Garamond', serif;
      font-size: 2.5rem;
      font-weight: 700;
      line-height: 1;
      color: var(--mu-gold);
    }
    .hst-label {
      font-family: 'Fira Sans', sans-serif;
      font-size: .55rem;
      letter-spacing: .14em;
      text-transform: uppercase;
      color: rgba(255, 255, 255, .3);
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
      margin-bottom: 1.6rem;
      padding-bottom: .8rem;
      border-bottom: 1px solid var(--border);
    }
    .sh h2 { font-family: 'EB Garamond', serif; font-size: 1.5rem; font-weight: 700; color: var(--cream); }
    .sh em { font-style: italic; color: var(--ink-faint); font-size: 1rem; margin-left: .5rem; }

    .vp {
      font-family: 'Fira Sans', sans-serif;
      font-size: .58rem;
      letter-spacing: .12em;
      text-transform: uppercase;
      border-bottom: 1px solid var(--mu);
      color: var(--mu);
      padding-bottom: .1rem;
      display: inline-flex;
      align-items: center;
      gap: .3rem;
      text-decoration: none;
      font-weight: 600;
    }
    .vp::after { content: '→'; }

    /* Artistes Vedettes Voix Fondatrices */
    .vedette {
      display: grid;
      grid-template-columns: 220px 1fr;
      gap: 2.5rem;
      border: 1px solid var(--border);
      border-left: 3px solid var(--mu-gold);
      background: #FFFFFF;
      padding: 2rem;
      margin-bottom: 2.5rem;
      transition: background 0.2s;
    }
    .vedette:hover { background: #FAFAFA; }
    .v-portrait {
      aspect-ratio: 3/4;
      background: linear-gradient(160deg, var(--card), var(--surface));
      border: 1px solid var(--border);
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .v-initials {
      font-family: 'EB Garamond', serif;
      font-size: 3.8rem;
      font-weight: 700;
      color: var(--mu-gold);
      opacity: .25;
    }
    .v-type {
      font-family: 'Fira Sans', sans-serif;
      font-size: .54rem;
      letter-spacing: .18em;
      text-transform: uppercase;
      color: var(--mu-gold);
      margin-bottom: .7rem;
      display: flex;
      align-items: center;
      gap: .5rem;
      font-weight: 600;
    }
    .v-type::before { content: ''; width: 14px; height: 1px; background: var(--mu-gold); }
    .v-nom {
      font-family: 'EB Garamond', serif;
      font-size: 2.6rem;
      font-weight: 800;
      color: var(--cream);
      margin-bottom: .3rem;
      line-height: 1;
    }
    .v-dates {
      font-family: 'Fira Sans', sans-serif;
      font-size: .65rem;
      letter-spacing: .12em;
      text-transform: uppercase;
      color: var(--mu-gold);
      margin-bottom: 1rem;
      font-weight: 500;
    }
    .v-desc {
      font-family: 'EB Garamond', serif;
      font-size: 1rem;
      line-height: 1.72;
      color: var(--ink-dim);
      margin-bottom: 1.2rem;
    }
    .v-citation {
      font-family: 'EB Garamond', serif;
      font-size: 1.15rem;
      font-style: italic;
      line-height: 1.6;
      color: var(--cream);
      border-left: 2px solid var(--mu-gold);
      padding-left: 1.2rem;
      margin: 1.5rem 0;
    }
    .v-citation .cite-tam { font-style: italic; display: block; }
    .v-citation .cite-trad { font-size: .88rem; color: var(--ink-faint); font-style: normal; margin-top: 0.3rem; display: block; }
    
    .v-oeuvres-label {
      font-family: 'Fira Sans', sans-serif;
      font-size: .54rem;
      letter-spacing: .14em;
      text-transform: uppercase;
      color: var(--ink-faint);
      margin-bottom: .5rem;
      border-top: 1px solid #F0EAE5;
      padding-top: 1rem;
      margin-top: 1.5rem;
    }
    .v-oeuvres {
      font-family: 'EB Garamond', serif;
      font-size: .92rem;
      font-style: italic;
      line-height: 1.65;
      color: var(--ink-dim);
    }
    .v-oeuvres strong { color: var(--cream); font-style: normal; font-weight: 600; }

    .v-tags { display: flex; flex-wrap: wrap; gap: .35rem; margin-bottom: .9rem; }
    .vtag {
      font-family: 'Fira Sans', sans-serif;
      font-size: .52rem;
      letter-spacing: .08em;
      text-transform: uppercase;
      padding: .18rem .55rem;
      border: 1px solid var(--border);
      color: var(--ink-faint);
      font-weight: 500;
    }

    /* Grille Autres Voix */
    .s-div {
      display: flex;
      align-items: center;
      gap: .8rem;
      margin: 2.5rem 0 1.4rem;
    }
    .s-div h3 {
      font-family: 'Fira Sans', sans-serif;
      font-size: .6rem;
      letter-spacing: .22em;
      text-transform: uppercase;
      color: var(--mu-gold);
      white-space: nowrap;
      font-weight: 600;
    }
    .s-div::after { content: ''; flex: 1; height: 1px; background: var(--border); }

    .artistes-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(230px, 1fr));
      gap: 1px;
      background: var(--border);
      border: 1px solid var(--border);
      margin-bottom: 3.5rem;
    }
    .ac-card {
      background: #FFFFFF;
      padding: 1.3rem;
      display: flex;
      flex-direction: column;
      transition: background 0.15s;
    }
    .ac-card:hover { background: #FAFAFA; }
    .ac-av {
      width: 54px; height: 54px; border-radius: 50%;
      background: linear-gradient(135deg, var(--mu), var(--mu-light));
      display: flex; align-items: center; justify-content: center;
      margin-bottom: .8rem; color: #fff;
      font-family: 'EB Garamond', serif; font-size: 1.1rem; font-weight: 700;
    }
    .ac-type-pill {
      font-family: 'Fira Sans', sans-serif;
      font-size: .5rem; letter-spacing: .12em; text-transform: uppercase;
      padding: .14rem .5rem; margin-bottom: .5rem;
      display: inline-block; align-self: flex-start;
      border: 1px solid rgba(212,160,23,.3); color: var(--mu-gold);
      font-weight: 600;
    }
    .ac-nom {
      font-family: 'EB Garamond', serif;
      font-size: 1.05rem; font-weight: 700; color: var(--cream);
      margin-bottom: .15rem; line-height: 1.2;
    }
    .ac-card:hover .ac-nom { color: var(--mu-light); }
    .ac-meta {
      font-family: 'Fira Sans', sans-serif;
      font-size: .56rem; color: var(--ink-faint);
      margin-bottom: .45rem;
    }
    .ac-desc {
      font-family: 'EB Garamond', serif;
      font-size: .87rem; font-style: italic; line-height: 1.5;
      color: var(--ink-dim); flex: 1;
    }

    /* Grille Albums */
    .oeuvres-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(270px, 1fr));
      gap: 1px; background: var(--border); border: 1px solid var(--border);
      margin-bottom: 3.5rem;
    }
    .oeuvre-card {
      background: #FFFFFF; padding: 1.2rem;
      display: flex; gap: 1rem; align-items: start;
      transition: background .15s;
    }
    .oeuvre-card:hover { background: #FAFAFA; }
    .album-cover {
      width: 64px; height: 64px; flex-shrink: 0;
      background: linear-gradient(135deg, #2A1A08, #4A3018);
      display: flex; align-items: center; justify-content: center;
      font-family: 'EB Garamond', serif; font-size: 1.8rem; font-weight: 700;
      color: var(--mu-gold);
    }
    .oc-type {
      font-family: 'Fira Sans', sans-serif;
      font-size: .51rem; letter-spacing: .14em; text-transform: uppercase;
      color: var(--mu-gold); margin-bottom: .25rem; font-weight: 600;
    }
    .oc-titre {
      font-family: 'EB Garamond', serif;
      font-size: 1.02rem; font-weight: 700; font-style: italic; color: var(--cream);
      margin-bottom: .18rem; line-height: 1.2;
    }
    .oeuvre-card:hover .oc-titre { color: var(--mu-light); }
    .oc-auteur {
      font-family: 'Fira Sans', sans-serif;
      font-size: .6rem; color: var(--ink-faint);
    }

    /* Frise Chronologique */
    .frise { position: relative; padding: 1rem 0 2rem; margin-bottom: 3.5rem; }
    .frise::before {
      content: ''; position: absolute; top: 0; bottom: 0; left: 90px;
      width: 2px; background: linear-gradient(var(--mu-gold), rgba(212,160,23,.1));
    }
    .fi { display: flex; margin-bottom: 1.5rem; align-items: start; }
    .fi-year {
      width: 80px; flex-shrink: 0; font-family: 'EB Garamond', serif;
      font-size: .95rem; font-weight: 700; text-align: right;
      padding-right: 1.2rem; padding-top: .2rem; color: var(--mu-gold);
    }
    .fi-dot {
      width: 10px; height: 10px; border-radius: 50%; background: var(--mu-gold);
      border: 2px solid #fff; margin-top: .35rem; flex-shrink: 0; position: relative; z-index: 1;
    }
    .fi-content {
      flex: 1; margin-left: 1.3rem; background: #FFFFFF;
      border: 1px solid var(--border); padding: 1.2rem 1.5rem;
    }
    .fi-titre {
      font-family: 'EB Garamond', serif; font-size: 1.05rem;
      font-weight: 700; color: var(--cream); margin-bottom: .3rem;
    }
    .fi-desc {
      font-family: 'Fira Sans', sans-serif; font-size: .65rem;
      line-height: 1.6; color: var(--ink-dim);
    }
    .fi-tag {
      display: inline-block; font-family: 'Fira Sans', sans-serif;
      font-size: .49rem; letter-spacing: .1em; text-transform: uppercase;
      padding: .11rem .42rem; margin-top: .6rem; border: 1px solid rgba(212,160,23,.3);
      color: var(--mu-gold); font-weight: 600;
    }

    /* Festivals Grille */
    .festivals-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
      gap: 1px; background: var(--border); border: 1px solid var(--border);
    }
    .fest-card {
      background: #FFFFFF; padding: 1.5rem; transition: background .15s;
    }
    .fest-card:hover { background: #FAFAFA; }
    .fest-pays {
      font-family: 'Fira Sans', sans-serif;
      font-size: .52rem; letter-spacing: .14em; text-transform: uppercase;
      color: var(--mu-gold); margin-bottom: .4rem; font-weight: 600;
    }
    .fest-nom {
      font-family: 'EB Garamond', serif;
      font-size: 1.08rem; font-weight: 700; color: var(--cream);
      margin-bottom: .2rem; line-height: 1.2;
    }
    .fest-card:hover .fest-nom { color: var(--mu-light); }
    .fest-lieu {
      font-family: 'Fira Sans', sans-serif;
      font-size: .6rem; color: var(--ink-faint); margin-bottom: .6rem;
    }
    .fest-desc {
      font-family: 'EB Garamond', serif;
      font-size: .88rem; font-style: italic; line-height: 1.55;
      color: var(--ink-dim);
    }

    @media(max-width:768px) {
      .vedette { grid-template-columns: 1fr; }
      .v-portrait { max-width: 160px; }
      .frise::before { left: 15px; }
      .fi-year { width: auto; padding-right: 0; margin-bottom: 0.5rem; display: block; text-align: left;}
      .fi { flex-direction: column; align-items: stretch; }
      .fi-dot { position: absolute; left: 11px; }
      .fi-content { margin-left: 2rem; margin-top: 0; }
    }
</style>

<!-- HERO SECTION -->
<div class="mu-hero">
    <div class="hero-i">
      <div class="h-badge">Patrimoine musical</div>
      <h1 class="htit">Chanson<em>kabyle & amazighe</em></h1>
      <p class="hdesc">Des <span class="tam">izlan</span> des villages aux scènes mondiales — une chanson qui chante l'exil, résiste à l'effacement et porte la langue comme un flambeau. Slimane Azem, Idir, Matoub, Tinariwen.</p>
      <div class="hstats">
        <div class="hst"><span class="hst-num">120+</span><span class="hst-label">Artistes répertoriés</span></div>
        <div class="hst"><span class="hst-num">500+</span><span class="hst-label">Albums de référence</span></div>
        <div class="hst"><span class="hst-num">8</span><span class="hst-label">Genres musicaux</span></div>
        <div class="hst"><span class="hst-num">1946</span><span class="hst-label">Premiers enregistrements</span></div>
      </div>
    </div>
</div>

<main class="main-wrap">

    <!-- VOIX FONDATRICES -->
    <div class="sh">
      <div><h2>Les voix fondatrices <em>— Ceux qui ont tout porté</em></h2></div>
    </div>

    <!-- SLIMANE AZEM -->
    <div class="vedette">
      <div class="v-portrait"><div class="v-initials">SA</div></div>
      <div class="v-body">
        <div class="v-type">Chanteur · Poète · Père de la diaspora</div>
        <div class="v-nom">Slimane Azem</div>
        <div class="v-dates">1918 – 1983 · Kabylie / Paris</div>
        <p class="v-desc">La voix de la diaspora kabyle en France. Immigré dans les années 1940, il chante l'exil, la nostalgie et la douleur de l'arrachement depuis Paris. Il est à la chanson kabyle ce que le Fado est au Portugal : la voix déchirante du peuple déraciné.</p>
        <div class="v-tags">
          <span class="vtag" style="color:var(--mu-gold); border-color:rgba(212,160,23,.3);">Taqbaylit</span>
          <span class="vtag">Exil</span>
          <span class="vtag">Diaspora France</span>
        </div>
        <div class="v-citation">
          <span class="cite-tam">Ur tettwidir ara tmmurt-iw, ɣer-s lliɣ d argaz n lebɛad…</span>
          <span class="cite-trad">« Ma patrie ne m'a pas oublié, j'y suis, moi, l'homme du lointain… »</span>
        </div>
        <div class="v-oeuvres-label">Chansons emblématiques</div>
        <div class="v-oeuvres"><strong>A ccix Muḥend</strong> · <strong>Yal ass i d-iteddun</strong> · <strong>Ccna n taddart</strong> · <strong>Mmi-s n yiɣil</strong></div>
      </div>
    </div>

    <!-- IDIR -->
    <div class="vedette">
      <div class="v-portrait"><div class="v-initials">ID</div></div>
      <div class="v-body">
        <div class="v-type">Chanteur · Compositeur · Ambassadeur mondial</div>
        <div class="v-nom">Idir</div>
        <div class="v-dates">Hamid Cheriet · 1949 – 2020</div>
        <p class="v-desc"><em>A Vava Inouva</em> (1973) — la chanson kabyle la plus connue au monde. Idir a fait entendre le tamazight sur tous les continents. Une vie entière consacrée à la dignité amazighe par des collaborations mondiales.</p>
        <div class="v-tags">
          <span class="vtag" style="color:var(--mu-gold); border-color:rgba(212,160,23,.3);">Taqbaylit</span>
          <span class="vtag">Mondial</span>
          <span class="vtag">Fusion</span>
        </div>
        <div class="v-citation">
          <span class="cite-tam">A vava inouva, a vava inouva, Gh'ari thafounast...</span>
          <span class="cite-trad">— La chanson kabyle la plus écoutée à travers le monde</span>
        </div>
        <div class="v-oeuvres-label">Albums majeurs</div>
        <div class="v-oeuvres"><strong>A Vava Inouva</strong> (1973) · <strong>Ay Arrac n'Ccabi</strong> (1979) · <strong>Identités</strong> (1999) · <strong>Aman Iman</strong></div>
      </div>
    </div>

    <!-- MATOUB LOUNÈS -->
    <div class="vedette" style="border-left-color:var(--mu-light);">
      <div class="v-portrait"><div class="v-initials" style="color:var(--mu-light);">ML</div></div>
      <div class="v-body">
        <div class="v-type" style="color:var(--mu-light);">Chanteur rebelle · Martyr · Taqbaylit</div>
        <div class="v-nom">Lounès Matoub</div>
        <div class="v-dates" style="color:var(--mu-light);">1956 – 1998 · Assassiné le 25 juin 1998</div>
        <p class="v-desc">Le rebelle. La voix la plus aimée de Kabylie. Il a chanté contre l'intégrisme et l'arabisation forcée. Son assassinat a embrasé la Kabylie. Il reste le symbole absolu de la résistance culturelle.</p>
        <div class="v-tags">
          <span class="vtag" style="color:var(--mu-light); border-color:rgba(224,114,58,.3);">Résistance</span>
          <span class="vtag">Martyr</span>
          <span class="vtag">Taqbaylit</span>
        </div>
        <div class="v-citation" style="border-color:var(--mu-light);">
          <span class="cite-tam">D aɣref-iw ay d-ɣeɣ, tamazɣa n baba...</span>
          <span class="cite-trad">« C'est mon pays que je pleure, la Tamazgha de mon père... »</span>
        </div>
        <div class="v-oeuvres-label">Discographie</div>
        <div class="v-oeuvres"><strong>Ay Ulawen</strong> · <strong>Tizzya</strong> · <strong>Kenza</strong> · <strong>Yiwen Wass</strong> · Plus de 20 albums</div>
      </div>
    </div>

    <!-- AUTRES VOIX -->
    <div class="sh" style="margin-top:3rem;">
      <div><h2>Autres grandes voix <em>— Répertoire moderne</em></h2></div>
      <a href="#" class="vp">Répertoire complet</a>
    </div>
    
    <div class="s-div"><h3>Chanson kabyle — voix majeures</h3></div>
    <div class="artistes-grid">
      <div class="ac-card">
        <div class="ac-av"><span>FM</span></div>
        <div class="ac-type-pill">Chanteur · Politique</div>
        <div class="ac-nom">Ferhat Mehenni</div>
        <div class="ac-meta">🇩🇿 🇫🇷 Kabylie · Né en 1954</div>
        <div class="ac-desc">Chanson engagée et fondation du mouvement pour l'autodétermination. Symbole d'une chanson politique totale.</div>
      </div>

      <div class="ac-card">
        <div class="ac-av"><span>DJ</span></div>
        <div class="ac-type-pill">Groupe · Chanteuse</div>
        <div class="ac-nom">Djura (Groupe DjurDjura)</div>
        <div class="ac-meta">🇩🇿 🇫🇷 Diaspora Paris</div>
        <div class="ac-desc">Pionnière de la chanson féminine kabyle moderne, mêlant rock, tradition et émancipation des femmes.</div>
      </div>

      <div class="ac-card">
        <div class="ac-av"><span>TF</span></div>
        <div class="ac-type-pill">Chanteur · Algérie</div>
        <div class="ac-nom">Takfarinas</div>
        <div class="ac-meta">🇩🇿 Algérie · Né en 1958</div>
        <div class="ac-desc">Le créateur du Yal — fusion kabyle-pop mondiale. Très populaire au-delà du public amazighophone.</div>
      </div>

      <div class="ac-card">
        <div class="ac-av"><span>MD</span></div>
        <div class="ac-type-pill">Chanteuse</div>
        <div class="ac-nom">Malika Domrane</div>
        <div class="ac-meta">🇩🇿 🇫🇷 Kabylie</div>
        <div class="ac-desc">Voix féminine puissante héritière des traditions orales et des luttes féministes kabyles.</div>
      </div>
    </div>

    <!-- TOUAREG SECTION -->
    <div class="s-div"><h3>Chanson touarègue — Tamahaq / Tamashek</h3></div>
    <div class="artistes-grid">
      <div class="ac-card">
        <div class="ac-av" style="background:linear-gradient(135deg,#2A6A5A,#4AAA8A);"><span>TW</span></div>
        <div class="ac-type-pill" style="color:#4AAA8A; border-color:rgba(74,170,138,.3);">Groupe · Blues touareg</div>
        <div class="ac-nom">Tinariwen</div>
        <div class="ac-meta">🇲🇱 Kidal, Mali · Grammy Award 2012</div>
        <div class="ac-desc">Pionniers mondiaux du Blues du Désert, nés dans les camps de réfugiés en Libye. Icones internationales.</div>
      </div>
      
      <div class="ac-card">
        <div class="ac-av" style="background:linear-gradient(135deg,#2A6A5A,#4AAA8A);"><span>TM</span></div>
        <div class="ac-type-pill" style="color:#4AAA8A; border-color:rgba(74,170,138,.3);">Groupe · Tamashek</div>
        <div class="ac-nom">Tamikrest</div>
        <div class="ac-meta">🇲🇱 Mali</div>
        <div class="ac-desc">La nouvelle génération du rock touareg. Poésie politique sur la résistance de l'Azawad.</div>
      </div>
      
      <div class="ac-card">
        <div class="ac-av" style="background:linear-gradient(135deg,#2A6A5A,#4AAA8A);"><span>AO</span></div>
        <div class="ac-type-pill" style="color:#4AAA8A; border-color:rgba(74,170,138,.3);">Guitare · Fondateur</div>
        <div class="ac-nom">Abdallah ag Oumbadougou</div>
        <div class="ac-meta">🇳🇪 Agadez, Niger</div>
        <div class="ac-desc">Le père du rock touareg nigérien dont les cassettes circulaient à dos de chameau avant le web.</div>
      </div>
    </div>

    <!-- ALBUMS DE RÉFÉRENCE -->
    <div class="sh">
      <div><h2>Albums de référence <em>— La discothèque essentielle</em></h2></div>
      <a href="#" class="vp">Discographie complète</a>
    </div>
    
    <div class="oeuvres-grid">
      <div class="oeuvre-card">
        <div class="album-cover">I</div>
        <div class="oc-body">
          <div class="oc-type">Single · Mondial</div>
          <div class="oc-titre">A Vava Inouva</div>
          <div class="oc-auteur">Idir · 1973 · Taqbaylit</div>
        </div>
      </div>

      <div class="oeuvre-card">
        <div class="album-cover" style="color:var(--mu-light); background:linear-gradient(135deg,#2A1008,#4A2010);">K</div>
        <div class="oc-body">
          <div class="oc-type" style="color:var(--mu-light);">Album · Résistance</div>
          <div class="oc-titre">Kenza</div>
          <div class="oc-auteur">Lounès Matoub · 1996</div>
        </div>
      </div>

      <div class="oeuvre-card">
        <div class="album-cover" style="color:#4AAA8A; background:linear-gradient(135deg,#1A2A2A,#2A4A4A);">T</div>
        <div class="oc-body">
          <div class="oc-type" style="color:#4AAA8A;">Album · Touareg</div>
          <div class="oc-titre">Tassili</div>
          <div class="oc-auteur">Tinariwen · 2011 · Grammy 2012</div>
        </div>
      </div>

      <div class="oeuvre-card">
        <div class="album-cover">C</div>
        <div class="oc-body">
          <div class="oc-type">Tradition · Fondateur</div>
          <div class="oc-titre">Chants berbères de Kabylie</div>
          <div class="oc-auteur">Taos Amrouche · 1966</div>
        </div>
      </div>
    </div>

    <!-- CHRONOLOGIE -->
    <div class="sh">
      <div><h2>Chronologie <em>— Un siècle de chanson amazighe</em></h2></div>
    </div>
    
    <div class="frise">
      <div class="fi"><div class="fi-year">1940s</div><div class="fi-dot"></div>
        <div class="fi-content">
          <div class="fi-titre">Premiers enregistrements en France</div>
          <div class="fi-desc">Les immigrés kabyles en France commencent à graver leurs chants sur 78 tours. Slimane Azem initie la chanson de diaspora.</div>
          <span class="fi-tag">Diaspora · Naissance</span>
        </div>
      </div>

      <div class="fi"><div class="fi-year">1973</div><div class="fi-dot"></div>
        <div class="fi-content">
          <div class="fi-titre">Idir conquiert le monde</div>
          <div class="fi-desc">Diffusion de A Vava Inouva. Traduit en 50 langues, c'est le premier succès mondial mainstream de la langue amazighe.</div>
          <span class="fi-tag">Événement mondial</span>
        </div>
      </div>

      <div class="fi"><div class="fi-year">1998</div><div class="fi-dot" style="background:var(--mu-light);"></div>
        <div class="fi-content">
          <div class="fi-titre">Assassinat de Matoub Lounès</div>
          <div class="fi-desc">Le 25 juin, Matoub est lâchement assassiné. La chanson kabyle devient un mémorial et un cri de révolte vivant.</div>
          <span class="fi-tag" style="color:#D44A2A; border-color:rgba(212,74,42,.3);">Martyr</span>
        </div>
      </div>

      <div class="fi"><div class="fi-year">2012</div><div class="fi-dot"></div>
        <div class="fi-content">
          <div class="fi-titre">Tinariwen reçoit le Grammy Award</div>
          <div class="fi-desc">Meilleur album World Music pour Tassili. Première distinction académique américaine pour la musique touarègue.</div>
          <span class="fi-tag" style="color:#4AAA8A; border-color:rgba(74,170,138,.3);">Reconnaissance</span>
        </div>
      </div>
    </div>

    <!-- FESTIVALS -->
    <div class="sh">
      <div><h2>Festivals <em>— Scènes amazighes dans le monde</em></h2></div>
    </div>
    
    <div class="festivals-grid">
      <div class="fest-card">
        <div class="fest-pays">🇲🇦 Agadir, Maroc</div>
        <div class="fest-nom">Timitar — Rencontres musicales</div>
        <div class="fest-lieu">Agadir · Annuel Juillet</div>
        <div class="fest-desc">Le plus grand festival de musiques amazighes au Maroc, brassant artistes internationaux et locaux.</div>
      </div>
      
      <div class="fest-card">
        <div class="fest-pays">🌍 Sahara, Mali</div>
        <div class="fest-nom">Festival au Désert</div>
        <div class="fest-lieu">Essakane (en pause depuis 2012)</div>
        <div class="fest-desc">Scène mythique sous les étoiles où Tinariwen a révélé le Blues touareg au monde entier.</div>
      </div>

      <div class="fest-card">
        <div class="fest-pays">🇫🇷 Paris, France</div>
        <div class="fest-nom">Nuits kabyles de Paris</div>
        <div class="fest-lieu">Bercy / Zénith · Divers</div>
        <div class="fest-desc">Grands rassemblements annuels mettant à l'honneur les idoles kabyles en France.</div>
      </div>
    </div>

    <!-- Loop dynamique Posts -->
    <?php
    $chanson_posts = new WP_Query(array('post_type'=>'post','posts_per_page'=>3, 'tag' => 'chanson'));
    if ($chanson_posts->have_posts()) : ?>
        <div class="sh" style="margin-top:4rem;"><div><h2>Derniers articles — Chanson</h2></div></div>
        <div class="artistes-grid">
            <?php while ($chanson_posts->have_posts()) : $chanson_posts->the_post(); ?>
                <a href="<?php the_permalink(); ?>" class="ac-card" style="text-decoration:none;">
                    <div class="ac-type-pill">Publication</div>
                    <div class="ac-nom"><?php the_title(); ?></div>
                    <div class="ac-meta"><?php the_author(); ?> · <?php echo get_the_date(); ?></div>
                    <div class="ac-desc"><?php echo wp_trim_words(get_the_excerpt(), 18); ?></div>
                </a>
            <?php endwhile; wp_reset_postdata(); ?>
        </div>
    <?php endif; ?>

</main>

<?php get_footer(); ?>
