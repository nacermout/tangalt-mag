(function($) {
    if (typeof wp === 'undefined' || typeof wp.mce === 'undefined') {
        return;
    }

    wp.mce.views.register('exergue', {
        // Expression régulière pour capturer le shortcode
        loader: true,

        // Fonction qui génère l'aperçu visuel dans l'éditeur
        getContent: function() {
            var content = this.shortcode.get('content') || 'Texte de la citation';
            var pos = this.shortcode.get('position') || 'droite';
            
            // Génération du markup identique au front-end
            return '<div style="border-left: 3px solid #FF7518; font-family: \'EB Garamond\', serif; font-size: 1.25rem; font-style: italic; padding: 0.5rem 1rem; margin: 1rem 0; color: #1A1410; background: #fafafa;">' +
                   '<small style="display:block; color:#666; font-family: sans-serif; font-size: 0.7rem; font-style: normal; text-transform: uppercase;">[Exergue ' + pos + ']</small>' +
                   content +
                   '</div>';
        },

        // Permet d'éditer en double-cliquant (ouvre la vue texte)
        edit: function(node) {
            // Pour l'instant, on repasse simplement en mode texte brut pour modifier
            var self = this;
            var text = this.shortcode.string();
            // On simule le clic pour passer à l'édition brute ou on utilise le workflow natif WP
        }
    });
})(jQuery);
