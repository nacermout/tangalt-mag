/**
 * Tangalt Magazine — PDF Generate (placeholder)
 * Vanilla JS — pas de jQuery.
 * Ce script gère la redirection vers le endpoint PDF.
 */
(function() {
  'use strict';

  document.addEventListener('DOMContentLoaded', function() {
    // Intercepter les clics sur les boutons PDF qui pointent vers '#'
    var pdfBtns = document.querySelectorAll('.pdf-btn, .pdf-btn-primary');
    for (var i = 0; i < pdfBtns.length; i++) {
      pdfBtns[i].addEventListener('click', function(e) {
        var href = this.getAttribute('href');
        if (href === '#' || !href) {
          e.preventDefault();
          // Essayer de construire l'URL de redirection PDF
          var postId = this.getAttribute('data-post-id');
          if (postId) {
            window.location.href = window.location.origin + window.location.pathname + '?action=tangalt_pdf&post_id=' + postId;
          }
        }
        // Sinon, laisser le lien normal fonctionner (téléchargement direct)
      });
    }
  });
})();
