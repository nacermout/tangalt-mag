/**
 * Tangalt Magazine — Barre de progression de lecture
 * Vanilla JS — pas de jQuery.
 */
(function() {
  'use strict';

  document.addEventListener('DOMContentLoaded', function() {
    var bar = document.querySelector('.tg-reading-progress-bar');
    if (!bar) return;

    // Calculer la progression de lecture au scroll
    function updateProgress() {
      var scrollTop = window.pageYOffset || document.documentElement.scrollTop;
      var docHeight = document.documentElement.scrollHeight - window.innerHeight;
      var progress = docHeight > 0 ? (scrollTop / docHeight) * 100 : 0;
      bar.style.width = Math.min(progress, 100) + '%';
    }

    window.addEventListener('scroll', updateProgress, { passive: true });
    updateProgress(); // Initial
  });
})();
