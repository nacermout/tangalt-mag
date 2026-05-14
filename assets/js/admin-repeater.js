jQuery(document).ready(function($) {
    
    // 1. GESTION AJOUT DE LIGNE
    $('#add-repeater-row').on('click', function(e) {
        e.preventDefault();
        var container = $('#repeater-rows-list');
        var template = $('#repeater-row-template').html();
        
        // Utilisation du timestamp actuel pour garantir l'unicité
        var newIndex = new Date().getTime();
        
        // Remplacement global du marqueur template
        var html = template.replace(/__INDEX__/g, newIndex);
        
        var $newRow = $(html).hide();
        container.append($newRow);
        $newRow.slideDown(200);
    });

    // 2. SUPPRESSION DE LIGNE
    $(document).on('click', '.remove-row-btn', function(e) {
        e.preventDefault();
        if(confirm("Supprimer définitivement cet ouvrage de la liste ?")) {
            $(this).closest('.repeater-row').slideUp(200, function() {
                $(this).remove();
            });
        }
    });

    // 3. INTÉGRATION MÉDIATHÈQUE NATIVE WP
    var file_frame;
    $(document).on('click', '.select-media-btn', function(e) {
        e.preventDefault();
        var $button = $(this);
        var $wrapper = $button.closest('.media-picker-wrapper');
        var $inputId = $wrapper.find('.img-id-input');
        var $preview = $wrapper.find('.preview-img-wrapper');
        var $removeBtn = $wrapper.find('.remove-media-btn');

        // Créer la frame media de WordPress
        file_frame = wp.media.frames.file_frame = wp.media({
            title: 'Sélectionner une Couverture',
            button: { text: 'Associer cette image' },
            multiple: false
        });

        // Callback lors de la sélection
        file_frame.on('select', function() {
            var attachment = file_frame.state().get('selection').first().toJSON();
            // On préfère le format thumbnail pour la preview
            var imgUrl = attachment.sizes.thumbnail ? attachment.sizes.thumbnail.url : attachment.url;
            
            $inputId.val(attachment.id);
            $preview.css('background-image', 'url(' + imgUrl + ')').fadeIn();
            $removeBtn.fadeIn();
        });

        file_frame.open();
    });

    // Vider uniquement l'image
    $(document).on('click', '.remove-media-btn', function(e) {
        e.preventDefault();
        var $wrapper = $(this).closest('.media-picker-wrapper');
        $wrapper.find('.img-id-input').val('');
        $wrapper.find('.preview-img-wrapper').css('background-image', 'none').fadeOut();
        $(this).fadeOut();
    });

});
