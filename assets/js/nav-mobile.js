(function() {
  'use strict';

  document.addEventListener('DOMContentLoaded', function() {
    var burger = document.querySelector('.nav-burger');
    var navInner = document.querySelector('.nav-inner');
    
    // Créer l'overlay s'il n'existe pas
    var overlay = document.querySelector('.nav-overlay');
    if (!overlay) {
      overlay = document.createElement('div');
      overlay.className = 'nav-overlay';
      document.body.appendChild(overlay);
    }

    if (!burger || !navInner) return;

    function closeMenu() {
      navInner.classList.remove('open');
      overlay.classList.remove('active');
      document.body.style.overflow = ''; // Restaurer le scroll
      burger.innerHTML = '<svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>';
      burger.setAttribute('aria-expanded', 'false');
    }

    function openMenu() {
      navInner.classList.add('open');
      overlay.classList.add('active');
      document.body.style.overflow = 'hidden'; // Bloquer le scroll
      burger.innerHTML = '<svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>';
      burger.setAttribute('aria-expanded', 'true');
    }

    burger.addEventListener('click', function(e) {
      e.preventDefault();
      var isOpen = navInner.classList.contains('open');
      if (isOpen) {
        closeMenu();
      } else {
        openMenu();
      }
    });

    // Fermer au clic sur l'overlay
    overlay.addEventListener('click', closeMenu);

    // Fermer au clic sur un lien
    var navLinks = navInner.querySelectorAll('.nav-link, .submenu a');
    navLinks.forEach(function(link) {
      link.addEventListener('click', closeMenu);
    });

    // Fermer si on redimensionne vers desktop
    window.addEventListener('resize', function() {
      if (window.innerWidth > 768 && navInner.classList.contains('open')) {
        closeMenu();
      }
    });
  });
})();
