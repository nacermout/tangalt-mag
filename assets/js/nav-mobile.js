/**
 * Tangalt Magazine — Navigation mobile (Hamburger)
 * Vanilla JS — pas de jQuery.
 */
(function() {
  'use strict';

  document.addEventListener('DOMContentLoaded', function() {
    var burger = document.querySelector('.nav-burger');
    var navInner = document.querySelector('.nav-inner');
    if (!burger || !navInner) return;

    burger.addEventListener('click', function(e) {
      e.preventDefault();
      navInner.classList.toggle('open');

      // Animer l'icône hamburger
      var isOpen = navInner.classList.contains('open');
      if (isOpen) {
        burger.innerHTML = '<svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>';
        burger.setAttribute('aria-expanded', 'true');
      } else {
        burger.innerHTML = '<svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>';
        burger.setAttribute('aria-expanded', 'false');
      }
    });

    // Fermer le menu au clic sur un lien
    var navLinks = navInner.querySelectorAll('.nav-link');
    for (var i = 0; i < navLinks.length; i++) {
      navLinks[i].addEventListener('click', function() {
        if (window.innerWidth <= 768) {
          navInner.classList.remove('open');
          burger.innerHTML = '<svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>';
          burger.setAttribute('aria-expanded', 'false');
        }
      });
    }

    // Fermer le menu si on redimensionne vers desktop
    window.addEventListener('resize', function() {
      if (window.innerWidth > 768) {
        navInner.classList.remove('open');
      }
    });
  });
})();
