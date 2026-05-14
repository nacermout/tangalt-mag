<?php
/**
 * Template Part — Bandeau Infolettre (Newsletter)
 * ----------------------------------------------------
 * Permet l'inscription discrète et élégante des lecteurs.
 * Alignement strict sur le Design System (zéro arrondi).
 * No emoji.
 */

if (!defined('ABSPATH')) {
    exit;
}
?>

<div class="newsletter-band" style="background-color: var(--surface); border-top: 1px solid var(--border); border-bottom: 1px solid var(--border); padding: 2.5rem 2rem; margin: 4rem 0 2rem 0;">
  <div class="newsletter-inner" style="max-width: 1000px; margin: 0 auto; display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; align-items: center;">
    
    <!-- Texte d'appel -->
    <div class="newsletter-text">
      <div class="newsletter-label" style="font-family: 'Fira Sans', sans-serif; font-size: 0.58rem; letter-spacing: 0.22em; text-transform: uppercase; color: var(--flame); margin-bottom: 0.5rem;">
        Infolettre hebdomadaire
      </div>
      <h3 class="newsletter-title" style="font-family: 'EB Garamond', serif; font-size: 1.5rem; font-weight: 700; color: var(--ink); margin-bottom: 0.4rem; line-height: 1.2;">
        Gardez le fil des mots chaque lundi
      </h3>
      <p class="newsletter-desc" style="font-family: 'EB Garamond', serif; font-size: 0.95rem; font-style: italic; color: var(--ink-dim); line-height: 1.4;">
        Recevez l'édition hebdomadaire de Tangalt Magazine directement dans votre boîte aux lettres.
      </p>
    </div>
    
    <!-- Formulaire d'inscription -->
    <div class="newsletter-form-container">
      <form class="newsletter-form" style="display: flex; gap: 0;" onsubmit="event.preventDefault(); alert('Merci de votre intérêt !');">
        <input type="email" placeholder="Votre adresse courriel" aria-label="Adresse courriel" required style="flex: 1; padding: 0.8rem 1.2rem; background-color: var(--bg); border: 1px solid var(--border); color: var(--ink); font-family: 'EB Garamond', serif; font-size: 1rem; border-right: none;" />
        <button type="submit" style="background-color: var(--flame); color: #fff; border: 1px solid var(--flame); padding: 0.8rem 1.8rem; font-family: 'Fira Sans', sans-serif; font-size: 0.65rem; font-weight: 600; letter-spacing: 0.15em; text-transform: uppercase; cursor: pointer; transition: background-color 0.15s ease;">
          S'abonner
        </button>
      </form>
    </div>
    
  </div>
</div>

<!-- Règles CSS additionnelles pour le responsive du bandeau -->
<style>
  @media (max-width: 768px) {
    .newsletter-inner {
      grid-template-columns: 1fr !important;
      gap: 1.5rem !important;
      text-align: center;
    }
    .newsletter-form {
      flex-direction: column;
    }
    .newsletter-form input {
      border-right: 1px solid var(--border) !important;
      border-bottom: none !important;
    }
  }
</style>
