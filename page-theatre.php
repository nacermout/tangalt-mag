<?php
/**
 * Template Name: Tangalt — Théâtre amazigh
 * ----------------------------------------------------
 * Implémentation HAUTE FIDÉLITÉ du design "Théâtre"
 */

if (!defined('ABSPATH')) exit;
get_header();
?>

<style>
    /* ══════════ CONFIG THÉÂTRE (VERT FORÊT) ══════════ */
    :root {
      --th:#1E4A2E;
      --th-light:#3A8A56;
      --th-pale:#EEF6F1;
    }
    [data-theme="dark"] {
      --th:#2A6A40;
      --th-light:#4AAA6A;
      --th-pale:rgba(30,74,46,.12);
    }
    
    .th-hero {
      position: relative;
      overflow: hidden;
      background: linear-gradient(135deg,#0A1E12 0%,#0D2A18 60%,#110C08 100%);
      color: #FFFFFF;
    }
    .th-hero::before {
      content:'';
      position:absolute;
      inset:0;
      background:repeating-linear-gradient(30deg,transparent,transparent 20px,rgba(58,138,86,.04) 20px,rgba(58,138,86,.04) 21px);
      pointer-events:none;
    }
    .th-hero::after {
      content:'🎭';
      position:absolute;
      right:5%;
      top:50%;
      transform:translateY(-50%);
      font-size:clamp(8rem, 16vw, 16rem);
      color:rgba(58,138,86,.04);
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
      border: 1px solid rgba(58,138,86,.35);
      color: var(--th-light);
      padding: .3rem 1rem;
      margin-bottom: 1.8rem;
      font-weight: 600;
    }
    .h-badge::before { content: ''; width: 16px; height: 1px; background: var(--th-light); }
    
    .htit {
      font-family: 'EB Garamond', serif;
      font-size: clamp(2.5rem, 5.5vw, 5rem);
      font-weight: 800;
      line-height: .95;
      color: #fff;
      margin-bottom: .7rem;
      letter-spacing: -0.02em;
    }
    .htit em {
      display: block;
      font-style: normal;
      color: var(--th-light);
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
    
    .hstats {
      display: flex;
      gap: 2.5rem;
      flex-wrap: wrap;
      padding-top: 1.8rem;
      border-top: 1px solid rgba(255, 255, 255, .08);
    }
    .hst { display: flex; flex-direction: column; }
    .hst-num {
      font-family: 'EB Garamond', serif;
      font-size: 2.5rem;
      font-weight: 700;
      line-height: 1;
      color: var(--th-light);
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
      border-bottom: 1px solid var(--th);
      color: var(--th);
      padding-bottom: .1rem;
      display: inline-flex;
      align-items: center;
      gap: .3rem;
      text-decoration: none;
      font-weight: 600;
    }
    .vp::after { content: '→'; }
    
    /* Bandeau Citation Résistance */
    .resistance-band {
      background: linear-gradient(135deg, #0C150F, #08110A);
      border: 1px solid rgba(255,255,255,.05);
      border-left: 3px solid var(--th-light);
      padding: 2rem 2.5rem;
      margin-bottom: 2rem;
      display: flex;
      gap: 2rem;
      align-items: center;
    }
    .r-quote {
      font-family: 'EB Garamond', serif;
      font-size: 1.2rem;
      font-style: italic;
      line-height: 1.65;
      color: rgba(255, 255, 255, .75);
      flex: 1;
    }
    .r-quote strong { color: rgba(255, 255, 255, .95); font-style: normal; font-weight: 600; }
    .r-source {
      font-family: 'Fira Sans', sans-serif;
      font-size: .6rem;
      letter-spacing: .1em;
      text-transform: uppercase;
      color: rgba(255,255,255,.25);
      white-space: nowrap;
      flex-shrink: 0;
    }

    /* Vedette Spéciale MOHIA */
    .vedette {
      display: grid;
      grid-template-columns: 220px 1fr;
      gap: 2.5rem;
      border: 1px solid var(--border);
      border-left: 3px solid var(--th-light);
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
      position: relative;
    }
    .v-initials {
      font-family: 'EB Garamond', serif;
      font-size: 3.8rem;
      font-weight: 700;
      color: var(--th-light);
      opacity: .25;
    }
    .v-type {
      font-family: 'Fira Sans', sans-serif;
      font-size: .54rem;
      letter-spacing: .18em;
      text-transform: uppercase;
      color: var(--th-light);
      margin-bottom: .7rem;
      display: flex;
      align-items: center;
      gap: .5rem;
      font-weight: 600;
    }
    .v-type::before { content: ''; width: 14px; height: 1px; background: var(--th-light); }
    .v-nom {
      font-family: 'EB Garamond', serif;
      font-size: 2.8rem;
      font-weight: 800;
      color: var(--cream);
      margin-bottom: .3rem;
      line-height: 1;
      letter-spacing: -0.02em;
    }
    .v-dates {
      font-family: 'Fira Sans', sans-serif;
      font-size: .65rem;
      letter-spacing: .12em;
      text-transform: uppercase;
      color: var(--th-light);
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
      border-left: 2px solid var(--th-light);
      padding-left: 1.2rem;
      margin: 1.5rem 0;
    }
    .v-oeuvres-label {
      font-family: 'Fira Sans', sans-serif;
      font-size: .54rem;
      letter-spacing: .14em;
      text-transform: uppercase;
      color: var(--ink-faint);
      margin-bottom: .5rem;
      margin-top: 1.5rem;
      border-top: 1px solid #F0EAE5;
      padding-top: 1rem;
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

    /* Grille Artistes Dramatiques */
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
      color: var(--th-light);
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
      margin-bottom: 3rem;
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
      background: linear-gradient(135deg, var(--th), var(--th-light));
      display: flex; align-items: center; justify-content: center;
      margin-bottom: .8rem; color: #fff;
      font-family: 'EB Garamond', serif; font-size: 1.1rem; font-weight: 700;
    }
    .ac-type-pill {
      font-family: 'Fira Sans', sans-serif;
      font-size: .5rem; letter-spacing: .12em; text-transform: uppercase;
      padding: .14rem .5rem; margin-bottom: .5rem;
      display: inline-block; align-self: flex-start;
      border: 1px solid rgba(58,138,86,.3); color: var(--th-light);
      font-weight: 600;
    }
    .ac-nom {
      font-family: 'EB Garamond', serif;
      font-size: 1.05rem; font-weight: 700; color: var(--cream);
      margin-bottom: .15rem; line-height: 1.2;
    }
    .ac-card:hover .ac-nom { color: var(--th-light); }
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

    /* Repertoire Pièces Grille */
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
      background: linear-gradient(135deg, var(--th), var(--th-light));
      display: flex; align-items: center; justify-content: center;
      font-family: 'EB Garamond', serif; font-size: 1.8rem; font-weight: 700;
      color: rgba(255,255,255,.3);
    }
    .oc-type {
      font-family: 'Fira Sans', sans-serif;
      font-size: .51rem; letter-spacing: .14em; text-transform: uppercase;
      color: var(--th-light); margin-bottom: .25rem; font-weight: 600;
    }
    .oc-titre {
      font-family: 'EB Garamond', serif;
      font-size: 1.02rem; font-weight: 700; font-style: italic; color: var(--cream);
      margin-bottom: .18rem; line-height: 1.2;
    }
    .oeuvre-card:hover .oc-titre { color: var(--th-light); }
    .oc-auteur {
      font-family: 'Fira Sans', sans-serif;
      font-size: .6rem; color: var(--ink-faint);
    }

    /* Frise Chronologique */
    .frise { position: relative; padding: 1rem 0 2rem; margin-bottom: 3.5rem; }
    .frise::before {
      content: ''; position: absolute; top: 0; bottom: 0; left: 90px;
      width: 2px; background: linear-gradient(var(--th-light), rgba(58,138,86,.1));
    }
    .fi { display: flex; margin-bottom: 1.5rem; align-items: start; }
    .fi-year {
      width: 80px; flex-shrink: 0; font-family: 'EB Garamond', serif;
      font-size: .95rem; font-weight: 700; text-align: right;
      padding-right: 1.2rem; padding-top: .2rem; color: var(--th-light);
    }
    .fi-dot {
      width: 10px; height: 10px; border-radius: 50%; background: var(--th-light);
      border: 2px solid #fff; margin-top: .35rem; flex-shrink: 0; position: relative; z-index: 1;
    }
    .fi-content {
      flex: 1; margin-left: 1.3rem; background: #FFFFFF;
      border: 1px solid var(--border); padding: 1.2rem 1.5rem;
      box-shadow: 0 3px 10px rgba(0,0,0,0.01);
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
      padding: .11rem .42rem; margin-top: .6rem; border: 1px solid rgba(58,138,86,.3);
      color: var(--th-light); font-weight: 600;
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
      color: var(--th-light); margin-bottom: .4rem; font-weight: 600;
    }
    .fest-nom {
      font-family: 'EB Garamond', serif;
      font-size: 1.08rem; font-weight: 700; color: var(--cream);
      margin-bottom: .2rem; line-height: 1.2;
    }
    .fest-card:hover .fest-nom { color: var(--th-light); }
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
<div class="th-hero">
    <div class="hero-i">
      <div class="h-badge">Patrimoine dramatique</div>
      <h1 class="htit">Théâtre<em>amazigh</em></h1>
      <p class="hdesc">Du conte oral au plateau de théâtre — une dramaturgie qui naît dans les villages kabyles et traverse Molière, Brecht, Kafka. Un art de la langue, de la résistance et du rire.</p>
      <div class="hstats">
        <div class="hst"><span class="hst-num">48</span><span class="hst-label">Dramaturges répertoriés</span></div>
        <div class="hst"><span class="hst-num">180+</span><span class="hst-label">Pièces & adaptations</span></div>
        <div class="hst"><span class="hst-num">12</span><span class="hst-label">Compagnies actives</span></div>
        <div class="hst"><span class="hst-num">1946</span><span class="hst-label">Première pièce kabyle</span></div>
      </div>
    </div>
</div>

<main class="main-wrap">

    <!-- SECTION MOHIA -->
    <div class="sh">
      <div><h2>Mohia <em>— Le père du théâtre kabyle</em></h2></div>
    </div>

    <div class="resistance-band">
      <div class="r-quote">
        « Mohia a fait pour le théâtre kabyle ce que Mammeri a fait pour la poésie : il a prouvé que la langue pouvait tout dire. Molière en kabyle, c'est du kabyle qui rit de lui-même avec la plus grande élégance. »
        <br><br>— <strong>Idir Amer</strong>, Tangalt
      </div>
      <div class="r-source">Citation · Tangalt</div>
    </div>

    <div class="vedette">
      <div class="v-portrait">
        <div class="v-initials">MO</div>
      </div>
      <div class="v-body">
        <div class="v-type">Dramaturge fondateur · Taqbaylit</div>
        <div class="v-nom">Mohia</div>
        <div class="v-dates">Abdallah Hamadache dit Mohia · 1950 – 2004</div>
        <p class="v-desc">Le génie absolu du théâtre kabyle. Autodidacte, il adapte les grands textes de la dramaturgie mondiale — Molière, Brecht, Ionesco, Kafka, Camus, Beckett — dans une langue kabyle vivante, populaire, truculente. Ses adaptations ne sont pas des traductions : ce sont des recréations qui ancrent les universaux humains dans le terroir kabyle.</p>
        <div class="v-tags">
          <span class="vtag" style="color:var(--th-light); border-color:rgba(58,138,86,.3);">Taqbaylit</span>
          <span class="vtag" style="color:var(--th-light); border-color:rgba(58,138,86,.3);">Adaptation</span>
          <span class="vtag">Molière</span><span class="vtag">Brecht</span><span class="vtag">Kafka</span>
        </div>
        <div class="v-citation">
          Il a prouvé qu'on peut rire en kabyle avec la même profondeur qu'en français, en arabe ou en grec ancien. La comédie est universelle parce que la douleur est universelle.
        </div>
        <div class="v-oeuvres-label">Adaptations majeures</div>
        <div class="v-oeuvres">
          <strong>Lɛali Uqezzu</strong> (L'Avare de Molière) · <strong>Tiɣri n lkabus</strong> (Le Procès de Kafka) · <strong>Ccna n zzman</strong> · <strong>Lmut d lxiq</strong> · <strong>Aberrani</strong> (L'Étranger)
        </div>
      </div>
    </div>

    <!-- DRAMATURGES -->
    <div class="sh" style="margin-top:3rem;">
      <div><h2>Dramaturges <em>— Auteurs et metteurs en scène</em></h2></div>
      <a href="#" class="vp">Répertoire complet</a>
    </div>
    <div class="s-div"><h3>Kabyle & Algérie</h3></div>
    
    <div class="artistes-grid">
      <div class="ac-card">
        <div class="ac-av"><span>SB</span></div>
        <div class="ac-type-pill">Dramaturge · Algérie</div>
        <div class="ac-nom">Slimane Benaïssa</div>
        <div class="ac-meta">🇩🇿 Algérie · Né en 1943</div>
        <div class="ac-desc">Auteur de théâtre majeur. Ses pièces questionnent l'identité algérienne et la modernité. Babor Ellouh créée pendant la guerre civile.</div>
      </div>
      
      <div class="ac-card">
        <div class="ac-av"><span>AM</span></div>
        <div class="ac-type-pill">Directeur de théâtre</div>
        <div class="ac-nom">Azzeddine Medjoubi</div>
        <div class="ac-meta">🇩🇿 Algérie · 1947 – 1995</div>
        <div class="ac-desc">Directeur du Théâtre National d'Algérie, assassiné en 1995 pendant la décennie noire. Martyr du théâtre et de la liberté culturelle.</div>
      </div>
      
      <div class="ac-card">
        <div class="ac-av"><span>KH</span></div>
        <div class="ac-type-pill">Comédien · Auteur</div>
        <div class="ac-nom">Kader Hammoum</div>
        <div class="ac-meta">🇩🇿 Kabylie</div>
        <div class="ac-desc">Comédien kabyle. Interprète de plusieurs pièces de Mohia. Passeur de l'œuvre de Mohia auprès des nouvelles générations.</div>
      </div>

      <div class="ac-card">
        <div class="ac-av"><span>TA</span></div>
        <div class="ac-type-pill">Comédienne · Auteure</div>
        <div class="ac-nom">Taos Amrouche</div>
        <div class="ac-meta">🇩🇿 🇫🇷 Kabylie · 1913–1976</div>
        <div class="ac-desc">Romancière et comédienne. Figure majeure de la transmission féminine. A porté l'oralité kabyle sur les scènes mondiales.</div>
      </div>
    </div>

    <!-- RÉPERTOIRE -->
    <div class="sh">
      <div><h2>Répertoire des pièces <em>— Classiques & créations</em></h2></div>
      <a href="#" class="vp">Catalogue complet</a>
    </div>
    
    <div class="oeuvres-grid">
      <div class="oeuvre-card">
        <div class="album-cover">L</div>
        <div class="oc-body">
          <div class="oc-type">Comédie · Adaptation Molière</div>
          <div class="oc-titre">Lɛali Uqezzu</div>
          <div class="oc-auteur">Mohia · ~1975 · Taqbaylit</div>
        </div>
      </div>
      
      <div class="oeuvre-card">
        <div class="album-cover">T</div>
        <div class="oc-body">
          <div class="oc-type">Tragédie · Kafka</div>
          <div class="oc-titre">Tiɣri n lkabus</div>
          <div class="oc-auteur">Mohia · ~1978 · Taqbaylit</div>
        </div>
      </div>

      <div class="oeuvre-card">
        <div class="album-cover">B</div>
        <div class="oc-body">
          <div class="oc-type">Drame · Algérie</div>
          <div class="oc-titre">Babor Ellouh</div>
          <div class="oc-auteur">Slimane Benaïssa · 1993</div>
        </div>
      </div>

      <div class="oeuvre-card">
        <div class="album-cover">A</div>
        <div class="oc-body">
          <div class="oc-type">Drame · Camus</div>
          <div class="oc-titre">Aberrani</div>
          <div class="oc-auteur">Mohia · Taqbaylit</div>
        </div>
      </div>
    </div>

    <!-- CHRONOLOGIE -->
    <div class="sh">
      <div><h2>Chronologie <em>— Histoire du théâtre amazigh</em></h2></div>
    </div>
    
    <div class="frise">
      <div class="fi"><div class="fi-year">1946</div><div class="fi-dot"></div>
        <div class="fi-content">
          <div class="fi-titre">Première pièce de théâtre kabyle connue</div>
          <div class="fi-desc">Représentations au sein des associations culturelles kabyles en Algérie. L'art dramatique s'installe dans les villages de Kabylie sur fond de tradition orale.</div>
          <span class="fi-tag">Naissance</span>
        </div>
      </div>

      <div class="fi"><div class="fi-year">1970s</div><div class="fi-dot"></div>
        <div class="fi-content">
          <div class="fi-titre">Mohia commence ses adaptations — révolution dramatique</div>
          <div class="fi-desc">Abdallah Hamadache dit Mohia adapte Molière en kabyle. Lɛali Uqezzu révèle la capacité de la langue à porter la comédie universelle.</div>
          <span class="fi-tag">Mohia · Fondateur</span>
        </div>
      </div>

      <div class="fi"><div class="fi-year">1995</div><div class="fi-dot"></div>
        <div class="fi-content">
          <div class="fi-titre">Assassinat d'Azzeddine Medjoubi</div>
          <div class="fi-desc">Le directeur du Théâtre National d'Algérie est assassiné lors de la décennie noire. Le théâtre kabyle entre en résistance.</div>
          <span class="fi-tag" style="color:#D44A2A; border-color:rgba(212,74,42,.3);">Résistance</span>
        </div>
      </div>

      <div class="fi"><div class="fi-year">2004</div><div class="fi-dot"></div>
        <div class="fi-content">
          <div class="fi-titre">Disparition de Mohia — fin d'une ère</div>
          <div class="fi-desc">La mort de Mohia laisse un vide immense. Mais son œuvre — plus de 40 adaptations en taqbaylit — continue d'être jouée et transmise.</div>
          <span class="fi-tag">Héritage</span>
        </div>
      </div>
    </div>

    <!-- COMPAGNIES & FESTIVALS -->
    <div class="sh">
      <div><h2>Compagnies & Festivals <em>— La vie théâtrale</em></h2></div>
    </div>
    
    <div class="festivals-grid">
      <div class="fest-card">
        <div class="fest-pays">🇩🇿 Kabylie, Algérie</div>
        <div class="fest-nom">Théâtre Régional de Tizi Ouzou</div>
        <div class="fest-lieu">Tizi Ouzou · Programmation annuelle</div>
        <div class="fest-desc">La scène principale du théâtre kabyle en Algérie. Gardien historique de l'héritage dramaturgique de Kabylie.</div>
      </div>

      <div class="fest-card">
        <div class="fest-pays">🇩🇿 Béjaïa, Algérie</div>
        <div class="fest-nom">Festival International du Théâtre de Béjaïa</div>
        <div class="fest-lieu">Béjaïa · Annuel</div>
        <div class="fest-desc">Grand rendez-vous annuel rassemblant les troupes nationales et internationales avec une forte présence amazighe.</div>
      </div>

      <div class="fest-card">
        <div class="fest-pays">🇫🇷 Paris, France</div>
        <div class="fest-nom">Théâtre amazigh en diaspora</div>
        <div class="fest-lieu">Paris, Lyon · Tournées</div>
        <div class="fest-desc">Troupes kabyles de la diaspora qui font revivre les textes de Mohia sur les scènes de France.</div>
      </div>
      
      <div class="fest-card">
        <div class="fest-pays">🇨🇦 Montréal, Canada</div>
        <div class="fest-nom">Scènes amazighes de Montréal</div>
        <div class="fest-lieu">Montréal · Événements ponctuels</div>
        <div class="fest-desc">Représentations organisées par les cercles culturels amazighs du Québec (FAAN, etc.).</div>
      </div>
    </div>

    <!-- Loop dynamique Posts -->
    <?php
    $theatre_posts = new WP_Query(array('post_type'=>'post','posts_per_page'=>3, 'tag' => 'theatre'));
    if ($theatre_posts->have_posts()) : ?>
        <div class="sh" style="margin-top:4rem;"><div><h2>Derniers articles — Théâtre</h2></div></div>
        <div class="artistes-grid">
            <?php while ($theatre_posts->have_posts()) : $theatre_posts->the_post(); ?>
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
