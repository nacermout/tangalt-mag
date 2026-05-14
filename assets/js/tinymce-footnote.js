(function() {
    tinymce.PluginManager.add('tangalt_footnote', function(editor, url) {
        editor.addButton('tangalt_footnote_btn', {
            title: 'Insérer une Note de bas de page',
            text: '¹ Note',
            icon: false,
            onclick: function() {
                editor.windowManager.open({
                    title: 'Texte de la note de bas de page',
                    body: [
                        {
                            type: 'textbox',
                            name: 'note_text',
                            label: 'Texte',
                            multiline: true,
                            minWidth: 400,
                            minHeight: 150
                        }
                    ],
                    onsubmit: function(e) {
                        if (e.data.note_text) {
                            // On récupère ce qui est sélectionné pour ne PAS le supprimer
                            var currentSelection = editor.selection.getContent();
                            var cleanText = e.data.note_text.replace(/</g, '&lt;').replace(/>/g, '&gt;');
                            
                            // On réinsère la sélection originale, SUIVIE de la note
                            editor.insertContent(currentSelection + '<span class="tangalt-footnote">' + cleanText + '</span>');
                        }
                    }
                });
            }
        });
    });
})();
