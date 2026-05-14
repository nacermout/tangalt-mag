<?php
/**
 * Template Name: Mentions Légales
 * Tangalt Magazine — page-mentions-legales.php
 */

if (!defined('ABSPATH')) exit;
get_header();
?>

<style>
    .legal-wrap {
      max-width: 1280px;
      margin: 0 auto;
      padding: 4rem 2rem 6rem;
    }
    .legal-layout{
      display:grid;
      grid-template-columns:220px 1fr;
      gap:4rem;
      align-items:start;
      margin-top: 3rem;
    }
    .legal-nav{
      position:sticky;
      top:100px;
    }
    .legal-nav-item{
      display:block;
      font-family:'Fira Sans',sans-serif;
      font-size:.65rem;
      letter-spacing:.08em;
      color:var(--ink-dim);
      padding:.6rem .8rem;
      border-left:2px solid var(--border);
      cursor:pointer;
      transition:all .15s;
      margin-bottom:4px;
      text-decoration: none;
    }
    .legal-nav-item:hover{
      color:var(--ink);
      border-left-color:var(--ink-faint);
      background: rgba(0,0,0,0.02);
    }
    .legal-nav-item.active, .legal-nav-item:active {
      color:var(--flame);
      border-left-color:var(--flame);
      font-weight: 600;
    }
    .legal-section{
      margin-bottom:3.5rem;
      scroll-margin-top:120px;
    }
    .legal-h2{
      font-family:'EB Garamond',serif;
      font-size:1.5rem;
      font-weight:700;
      color:var(--cream);
      margin-bottom:1.2rem;
      padding-bottom:.6rem;
      border-bottom:1px solid var(--border);
    }
    .legal-h3{
      font-family:'EB Garamond',serif;
      font-size:1.1rem;
      font-weight:600;
      color:var(--cream);
      margin:1.5rem 0 .6rem;
    }
    .legal-p{
      font-family:'EB Garamond',serif;
      font-size:1.05rem;
      line-height:1.78;
      color:var(--ink-dim);
      margin-bottom:1rem;
    }
    .legal-table{
      width:100%;
      border-collapse:collapse;
      margin: 1.5rem 0;
      font-family:'Fira Sans',sans-serif;
      font-size:.7rem;
    }
    .legal-table th{
      background:var(--surface);
      padding:.7rem .9rem;
      text-align:left;
      font-weight:600;
      color:var(--ink-faint);
      letter-spacing:.08em;
      text-transform:uppercase;
      border:1px solid var(--border);
    }
    .legal-table td{
      padding:.7rem .9rem;
      border:1px solid var(--border);
      color:var(--ink-dim);
    }
    .legal-table tr:nth-child(even) td{
      background:var(--surface);
    }
    
    @media(max-width:900px){
      .legal-layout{grid-template-columns:1fr; gap: 2rem;}
      .legal-nav{position:static;}
    }
</style>

<main class="legal-wrap">
    <div style="margin-bottom:2rem;">
      <div style="font-family:'Fira Sans',sans-serif;font-size:.58rem;letter-spacing:.2em;text-transform:uppercase;color:var(--flame);margin-bottom:.5rem; font-weight: 600;">
          Document officiel & légal
      </div>
      <h1 style="font-family:'EB Garamond',serif;font-size:clamp(2.5rem,5vw,3.5rem);font-weight:800;color:var(--cream);margin-bottom:.5rem; line-height: 1.1;">
          Mentions légales &amp;<br>Politique de confidentialité
      </h1>
      <div style="font-family:'Fira Sans',sans-serif;font-size:.65rem;color:var(--ink-faint); letter-spacing: 0.05em;">
          Dernière mise à jour : <?php echo date_i18n('F Y'); ?>
      </div>
    </div>

    <div class="legal-layout">

      <!-- Navigation Latérale Scriptable -->
      <nav class="legal-nav">
        <a href="#editeur" class="legal-nav-item">Éditeur responsable</a>
        <a href="#publication" class="legal-nav-item">Informations de publication</a>
        <a href="#hebergement" class="legal-nav-item">Hébergement</a>
        <a href="#propriete" class="legal-nav-item">Propriété intellectuelle</a>
        <a href="#confidentialite" class="legal-nav-item">Politique de confidentialité</a>
        <a href="#cookies" class="legal-nav-item">Cookies</a>
        <a href="#contact" class="legal-nav-item">Contact</a>
      </nav>

      <!-- Contenu Textuel Complet -->
      <div class="legal-content-stream">

        <div class="legal-section" id="editeur">
          <h2 class="legal-h2">Éditeur responsable</h2>
          <div class="legal-p">Tangalt est une revue littéraire numérique publiée sous la responsabilité éditoriale de <strong>Nacer Mouterfi</strong>, fondateur de <strong>Scriptaweb</strong>, agence de contenu éditorial enregistrée au Québec, Canada.</div>
          <table class="legal-table">
            <thead><tr><th>Champ</th><th>Information</th></tr></thead>
            <tbody>
                <tr><td>Éditeur</td><td>Nacer Mouterfi</td></tr>
                <tr><td>Agence</td><td>Scriptaweb</td></tr>
                <tr><td>Province</td><td>Québec, Canada</td></tr>
                <tr><td>Directeur de publication</td><td>Tahar Ould Amar</td></tr>
                <tr><td>Courriel éditorial</td><td>redaction@tangalt.com</td></tr>
            </tbody>
          </table>
        </div>

        <div class="legal-section" id="publication">
          <h2 class="legal-h2">Informations de publication</h2>
          <h3 class="legal-h3">Identification de la revue</h3>
          <table class="legal-table">
            <thead><tr><th>Champ</th><th>Information</th></tr></thead>
            <tbody>
                <tr><td>Titre</td><td>Tangalt — Magazine littéraire amazigh</td></tr>
                <tr><td>ISSN</td><td>En cours d'attribution — Bibliothèque nationale du Québec</td></tr>
                <tr><td>Fréquence</td><td>Hebdomadaire — chaque lundi</td></tr>
                <tr><td>Langues principales</td><td>Français · Tamazight (alphabet latin)</td></tr>
                <tr><td>Fondation</td><td>Octobre 2022</td></tr>
                <tr><td>Accès</td><td>Gratuit et libre — aucun péage de lecture</td></tr>
            </tbody>
          </table>
          <h3 class="legal-h3">Subventions et soutiens institutionnels</h3>
          <div class="legal-p">Tangalt sollicite un soutien auprès du <strong>Conseil des arts et des lettres du Québec (CALQ)</strong> dans le cadre du programme de soutien aux périodiques culturels, et auprès de la <strong>Société de développement des entreprises culturelles (SODEC)</strong>. La revue répond aux critères de publication régulière, de contenu littéraire et de présence de contenus québécois (minimum 10 % du contenu total).</div>
        </div>

        <div class="legal-section" id="hebergement">
          <h2 class="legal-h2">Hébergement</h2>
          <table class="legal-table">
            <thead><tr><th>Champ</th><th>Information</th></tr></thead>
            <tbody>
                <tr><td>Hébergeur</td><td>WHC — Web Hosting Canada</td></tr>
                <tr><td>Localisation</td><td>Canada</td></tr>
                <tr><td>Site officiel</td><td>whc.ca</td></tr>
                <tr><td>Protection</td><td>Serveurs certifiés localisés au Canada</td></tr>
            </tbody>
          </table>
        </div>

        <div class="legal-section" id="propriete">
          <h2 class="legal-h2">Propriété intellectuelle</h2>
          <div class="legal-p">L'ensemble des contenus publiés dans Tangalt — textes, traductions, analyses, images, icônes — sont la propriété de leurs auteurs respectifs. Toute reproduction, même partielle, est soumise à l'autorisation préalable écrite de l'auteur concerné et de la direction de Tangalt.</div>
          <div class="legal-p">Les textes publiés en tamazight sont protégés au même titre que les textes en français. Tangalt est particulièrement vigilant quant au respect des droits des auteurs écrivant en langue amazighe, souvent peu protégés par les circuits éditoriaux classiques.</div>
          <div class="legal-p">Le nom <strong>Tangalt</strong>, le logotype unique et les éléments architecturaux du design de la revue sont la propriété exclusive de Nacer Mouterfi / Scriptaweb.</div>
        </div>

        <div class="legal-section" id="confidentialite">
          <h2 class="legal-h2">Politique de confidentialité</h2>
          <h3 class="legal-h3">Données collectées</h3>
          <div class="legal-p">Tangalt collecte uniquement les données strictement nécessaires à son fonctionnement interne :</div>
          <table class="legal-table">
            <thead><tr><th>Donnée</th><th>Finalité</th><th>Durée de conservation</th></tr></thead>
            <tbody>
                <tr><td>Adresse courriel (infolettre)</td><td>Envoi de l'édition hebdomadaire</td><td>Jusqu'à désinscription volontaire</td></tr>
                <tr><td>Nom et courriel (formulaire contribuer)</td><td>Traitement des soumissions éditoriales</td><td>2 ans à compter de la soumission</td></tr>
                <tr><td>Données de navigation (analytics)</td><td>Statistiques de lectorat globales anonymisées</td><td>13 mois maximum</td></tr>
            </tbody>
          </table>
          <h3 class="legal-h3">Exercice de vos droits</h3>
          <div class="legal-p">Conformément à la <strong>Loi 25 du Québec</strong> relative à la protection des renseignements personnels et au RGPD européen, vous disposez d'un droit d'accès, de rectification et de suppression définitive de vos données nominatives. Pour exercer ces droits, contactez-nous à : <strong>privacy@tangalt.com</strong>.</div>
        </div>

        <div class="legal-section" id="cookies">
          <h2 class="legal-h2">Politique relative aux Cookies</h2>
          <div class="legal-p">Tangalt utilise un nombre minimal de cookies pour assurer l'expérience utilisateur :</div>
          <table class="legal-table">
            <thead><tr><th>Cookie</th><th>Finalité</th><th>Type de cookie</th></tr></thead>
            <tbody>
                <tr><td>tangalt-theme</td><td>Mémoriser le mode d'affichage clair ou sombre</td><td>Technique / Fonctionnel</td></tr>
                <tr><td>wordpress_logged_in</td><td>Vérification de la session utilisateur connectée</td><td>Technique indispensable</td></tr>
                <tr><td>_ga, _gid</td><td>Mesure d'audience anonymisée</td><td>Analytique interne</td></tr>
            </tbody>
          </table>
          <div class="legal-p">Nous ne déployons **aucun cookie publicitaire** traceur. Aucune de vos données n'est monétisée, vendue ou partagée avec des entités commerciales tierces.</div>
        </div>

        <div class="legal-section" id="contact">
          <h2 class="legal-h2">Points de Contact</h2>
          <table class="legal-table">
            <thead><tr><th>Objet de la demande</th><th>Courriel de contact</th></tr></thead>
            <tbody>
                <tr><td>Rédaction en chef et soumissions</td><td><strong>redaction@tangalt.com</strong></td></tr>
                <tr><td>Données personnelles et confidentialité</td><td><strong>privacy@tangalt.com</strong></td></tr>
                <tr><td>Partenariats culturels et institutionnels</td><td><strong>direction@tangalt.com</strong></td></tr>
                <tr><td>Rapport d'erreurs ou technique</td><td><strong>tech@tangalt.com</strong></td></tr>
            </tbody>
          </table>
        </div>

      </div>
    </div>
</main>

<?php get_footer(); ?>
