<?php
/**
 * Template Name: Tangalt — Contribuer
 * ----------------------------------------------------
 * Implémentation HAUTE FIDÉLITÉ de la page Contribuer.
 */

if (!defined('ABSPATH')) exit;
get_header();
?>

<style>
    /* SPEC SPECIFIC: PAGE CONTRIBUER */
    .contrib-wrap {
      max-width: 1100px;
      margin: 0 auto;
      padding: 5rem 2rem 6rem;
    }
    
    .contrib-header {
      text-align: center;
      margin-bottom: 4rem;
    }
    .contrib-badge {
      font-family: 'Fira Sans', sans-serif;
      font-size: .58rem;
      letter-spacing: .22em;
      text-transform: uppercase;
      color: var(--flame);
      margin-bottom: 1.2rem;
      font-weight: 600;
    }
    .contrib-titre-page {
      font-family: 'EB Garamond', serif;
      font-size: clamp(2.5rem, 5vw, 4rem);
      font-weight: 800;
      color: var(--cream);
      margin-bottom: .8rem;
      line-height: .95;
    }
    .contrib-titre-page em { font-style: normal; color: var(--flame); }
    .contrib-intro {
      font-family: 'EB Garamond', serif;
      font-size: 1.2rem;
      font-style: italic;
      color: var(--ink-dim);
      max-width: 600px;
      margin: 0 auto;
      line-height: 1.7;
    }

    .sh {
      display: flex;
      align-items: baseline;
      justify-content: space-between;
      margin-bottom: 1.8rem;
      padding-bottom: .8rem;
      border-bottom: 1px solid var(--border);
      margin-top: 4rem;
    }
    .sh h2 { font-family: 'EB Garamond', serif; font-size: 1.6rem; font-weight: 700; color: var(--cream); }
    .sh em { font-style: italic; color: var(--ink-faint); font-size: 1.1rem; margin-left: .5rem; }

    .contrib-steps {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 1px;
      background: var(--border);
      border: 1px solid var(--border);
      margin-bottom: 3rem;
    }
    .step {
      background: #FFF;
      padding: 2rem 1.5rem;
      position: relative;
    }
    .step-num {
      font-family: 'EB Garamond', serif;
      font-size: 3rem;
      font-weight: 800;
      color: var(--flame);
      opacity: .15;
      line-height: 1;
      margin-bottom: .5rem;
    }
    .step-titre {
      font-family: 'EB Garamond', serif;
      font-size: 1.2rem;
      font-weight: 700;
      color: var(--cream);
      margin-bottom: .5rem;
    }
    .step-desc {
      font-family: 'Fira Sans', sans-serif;
      font-size: .72rem;
      line-height: 1.6;
      color: var(--ink-dim);
    }

    .contrib-genres {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
      gap: 1px;
      background: var(--border);
      border: 1px solid var(--border);
      margin-bottom: 3rem;
    }
    .cg {
      background: #FFF;
      padding: 1.5rem;
      transition: all .15s;
      border-top: 2px solid transparent;
      text-decoration: none;
    }
    .cg:hover {
      background: #FAFAFA;
      border-top-color: var(--flame);
    }
    .cg-icon {
      font-size: 1.6rem;
      margin-bottom: .6rem;
    }
    .cg-nom {
      font-family: 'EB Garamond', serif;
      font-size: 1.1rem;
      font-weight: 700;
      color: var(--cream);
      margin-bottom: .3rem;
    }
    .cg:hover .cg-nom { color: var(--flame); }
    .cg-desc {
      font-family: 'Fira Sans', sans-serif;
      font-size: .7rem;
      line-height: 1.5;
      color: var(--ink-dim);
    }
    .cg-req {
      font-family: 'Fira Sans', sans-serif;
      font-size: .6rem;
      font-weight: 600;
      color: var(--flame);
      margin-top: .6rem;
    }

    .contrib-form-zone {
      background: var(--surface);
      border: 1px solid var(--border);
      padding: 3rem;
    }
    
    .form-label {
      font-family: 'Fira Sans', sans-serif;
      font-size: .65rem;
      letter-spacing: .12em;
      text-transform: uppercase;
      color: var(--ink-dim);
      font-weight: 600;
      display: block;
      margin-bottom: .5rem;
      margin-top: 1.5rem;
    }
    .form-label:first-child { margin-top: 0; }
    
    .form-input, .form-select, .form-textarea {
      width: 100%;
      background: #FFF;
      border: 1px solid var(--border);
      padding: .8rem 1.2rem;
      font-family: 'EB Garamond', serif;
      font-size: 1.05rem;
      color: var(--cream);
      outline: none;
      transition: border-color 0.15s;
    }
    .form-input:focus, .form-select:focus, .form-textarea:focus {
      border-color: var(--flame);
    }
    .form-textarea {
      min-height: 140px;
      resize: vertical;
    }
    
    .form-row {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 1.5rem;
    }
    
    .form-submit {
      background: var(--flame);
      border: none;
      color: #fff;
      padding: 1rem 3rem;
      font-family: 'Fira Sans', sans-serif;
      font-size: .65rem;
      letter-spacing: .14em;
      text-transform: uppercase;
      font-weight: 600;
      cursor: pointer;
      transition: background 0.15s;
      margin-top: 2rem;
    }
    .form-submit:hover { background: var(--ember); }
    
    .form-note {
      font-family: 'Fira Sans', sans-serif;
      font-size: .65rem;
      color: var(--ink-faint);
      margin-top: 1rem;
      font-style: italic;
    }

    @media (max-width: 600px) {
      .form-row { grid-template-columns: 1fr; }
      .contrib-form-zone { padding: 1.5rem; }
    }
</style>

<main class="contrib-wrap">
    
    <header class="contrib-header">
        <div class="contrib-badge">Politique éditoriale</div>
        <h1 class="contrib-titre-page">Publier dans <em>Tangalt</em></h1>
        <p class="contrib-intro">Tangalt est ouvert à toute contribution liée à la littérature et la culture amazighes. Voici comment soumettre un texte.</p>
    </header>

    <div class="sh"><div><h2>Processus de publication <em>— 4 étapes</em></h2></div></div>
    
    <div class="contrib-steps">
      <div class="step">
          <div class="step-num">1</div>
          <div class="step-titre">Soumission</div>
          <div class="step-desc">Envoyez votre texte par formulaire ou par courriel à redaction@tangalt.com — avec une notice biographique courte.</div>
      </div>
      <div class="step">
          <div class="step-num">2</div>
          <div class="step-titre">Lecture</div>
          <div class="step-desc">Le comité de lecture examine chaque soumission sous 3 semaines. Critères : qualité littéraire et pertinence.</div>
      </div>
      <div class="step">
          <div class="step-num">3</div>
          <div class="step-titre">Échange</div>
          <div class="step-desc">En cas d'intérêt, la rédaction entre en contact avec l'auteur pour discuter du texte, proposer des ajustements.</div>
      </div>
      <div class="step">
          <div class="step-num">4</div>
          <div class="step-titre">Publication</div>
          <div class="step-desc">Le texte accepté est édité, mis en page selon son genre, et publié dans l'édition hebdomadaire.</div>
      </div>
    </div>

    <div class="sh"><div><h2>Genres acceptés <em>— Ce que nous publions</em></h2></div></div>
    
    <div class="contrib-genres">
      <div class="cg">
          <div class="cg-icon">✍</div>
          <div class="cg-nom">Poème · Tamedyazt</div>
          <div class="cg-desc">En tamazight (toute variante) ou en français. Bilingue encouragé. Longueur libre.</div>
          <div class="cg-req">Langue tamazight fortement valorisée</div>
      </div>
      <div class="cg">
          <div class="cg-icon">📖</div>
          <div class="cg-nom">Critique · Étude</div>
          <div class="cg-desc">Analyse d'une œuvre, étude thématique, essai sur la littérature amazighe. Avec notes.</div>
          <div class="cg-req">1 500 – 5 000 mots</div>
      </div>
      <div class="cg">
          <div class="cg-icon">🗣</div>
          <div class="cg-nom">Chronique · Billet</div>
          <div class="cg-desc">Texte de réflexion, opinion argumentée sur un sujet culturel, littéraire ou linguistique.</div>
          <div class="cg-req">500 – 1 500 mots</div>
      </div>
      <div class="cg">
          <div class="cg-icon">📚</div>
          <div class="cg-nom">Recension de livre</div>
          <div class="cg-desc">Présentation d'une parution en lien avec la culture amazighe. Fiche complète requise.</div>
          <div class="cg-req">800 – 2 000 mots</div>
      </div>
      <div class="cg">
          <div class="cg-icon">🌍</div>
          <div class="cg-nom">Reportage</div>
          <div class="cg-desc">Terrain, rencontre, lieu. Correspondants bienvenus en Kabylie, Maroc, Libye, Sahel.</div>
          <div class="cg-req">Avec photos si possible</div>
      </div>
      <div class="cg">
          <div class="cg-icon">📝</div>
          <div class="cg-nom">Nouvelle · Tullist</div>
          <div class="cg-desc">Fiction courte en tamazight ou en français. Le genre tullist particulièrement bienvenu.</div>
          <div class="cg-req">1 000 – 4 000 mots</div>
      </div>
    </div>

    <div class="sh"><div><h2>Formulaire de soumission</h2></div></div>
    
    <div class="contrib-form-zone">
      <form action="#" method="POST">
          <div class="form-row">
            <div>
                <label class="form-label">Prénom et nom</label>
                <input class="form-input" type="text" placeholder="Votre nom complet" required />
            </div>
            <div>
                <label class="form-label">Courriel</label>
                <input class="form-input" type="email" placeholder="votre@courriel.com" required />
            </div>
          </div>
          
          <div class="form-row">
            <div>
              <label class="form-label">Genre du texte</label>
              <select class="form-select">
                <option>Poème / Tamedyazt</option>
                <option>Critique littéraire / Étude</option>
                <option>Chronique / Billet</option>
                <option>Présentation de livre</option>
                <option>Reportage</option>
                <option>Nouvelle / Tullist</option>
                <option>Autre</option>
              </select>
            </div>
            <div>
              <label class="form-label">Langue du texte</label>
              <select class="form-select">
                <option>Taqbaylit (kabyle)</option>
                <option>Français</option>
                <option>Bilingue taqbaylit / français</option>
                <option>Tachelhit</option>
                <option>Tarifit</option>
                <option>Autre variante tamazight</option>
              </select>
            </div>
          </div>
          
          <label class="form-label">Titre du texte</label>
          <input class="form-input" type="text" placeholder="Titre de votre soumission" required />
          
          <label class="form-label">Notice biographique (3–5 lignes)</label>
          <textarea class="form-textarea" placeholder="Qui êtes-vous ? Votre lien avec la littérature et la culture amazighes…" style="min-height:80px;"></textarea>
          
          <label class="form-label">Texte complet ou extrait</label>
          <textarea class="form-textarea" placeholder="Collez votre texte ici ou décrivez l'intention…" required></textarea>
          
          <button type="submit" class="form-submit">Soumettre à la rédaction</button>
          <p class="form-note">Délai de réponse : 3 semaines. Toute soumission reçoit un accusé de réception. La rédaction se réserve le droit de décliner sans justification détaillée.</p>
      </form>
    </div>

</main>

<?php get_footer(); ?>
