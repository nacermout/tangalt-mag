/**
 * Tangalt Magazine — Theme Mode (Clair/Sombre)
 * Vanilla JS — pas de jQuery.
 * Gère le basculement du mode sombre via localStorage.
 */
(function() {
  'use strict';

  var STORAGE_KEY = 'tangalt-theme';
  var html = document.documentElement;

  // Initialisation : appliquer le mode sauvegardé
  function initTheme() {
    var saved = localStorage.getItem(STORAGE_KEY);
    if (saved === 'dark') {
      html.setAttribute('data-theme', 'dark');
    } else if (saved === 'light') {
      html.setAttribute('data-theme', 'light');
    }
    // Si rien de sauvegardé, laisser prefers-color-scheme gérer
  }

  // Basculer le mode
  function toggleTheme() {
    var current = html.getAttribute('data-theme');
    if (current === 'dark') {
      html.setAttribute('data-theme', 'light');
      localStorage.setItem(STORAGE_KEY, 'light');
    } else {
      html.setAttribute('data-theme', 'dark');
      localStorage.setItem(STORAGE_KEY, 'dark');
    }
  }

  // Écouter le bouton toggle
  function bindToggle() {
    var btn = document.querySelector('.mode-toggle');
    if (btn) {
      btn.addEventListener('click', function(e) {
        e.preventDefault();
        toggleTheme();
        // Mettre à jour l'icône SVG
        updateIcon();
      });
    }
  }

  // Mettre à jour l'icône lune/soleil
  function updateIcon() {
    var btn = document.querySelector('.mode-toggle');
    if (!btn) return;
    var isDark = html.getAttribute('data-theme') === 'dark';
    // Lune pour mode clair (cliquer pour passer en sombre), Soleil pour mode sombre
    if (isDark) {
      btn.innerHTML = '<svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/></svg>';
    } else {
      btn.innerHTML = '<svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z"/></svg>';
    }
  }

  // Lancement
  initTheme();
  document.addEventListener('DOMContentLoaded', function() {
    bindToggle();
    updateIcon();
  });
})();
