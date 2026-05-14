(function() {
    tinymce.PluginManager.add('tangalt_tamazight', function(editor, url) {
        // Liste des glyphes les plus utilisés en kabyle/tamazight (minuscules et majuscules si nécessaire)
        var chars = [
            { label: 'ⵣ (Yaz)', value: 'ⵣ' },
            { label: 'ɣ (Gamma)', value: 'ɣ' },
            { label: 'Ɛ (Ay)', value: 'Ɛ' },
            { label: 'ɛ (ay)', value: 'ɛ' },
            { label: 'ḥ (h point)', value: 'ḥ' },
            { label: 'ḍ (d point)', value: 'ḍ' },
            { label: 'ṭ (t point)', value: 'ṭ' },
            { label: 'ẓ (z point)', value: 'ẓ' },
            { label: 'ṣ (s point)', value: 'ṣ' },
            { label: 'ṛ (r point)', value: 'ṛ' },
            { label: 'č (tch)', value: 'č' },
            { label: 'ǧ (dj)', value: 'ǧ' },
            { label: 'ř (roulé)', value: 'ř' },
            { label: 'ɔ (ouvert)', value: 'ɔ' }
        ];

        var menuItems = [];

        chars.forEach(function(item) {
            menuItems.push({
                text: item.label,
                onclick: function() {
                    editor.insertContent(item.value);
                }
            });
        });

        // Ajout du bouton au menu de l'éditeur
        editor.addButton('tangalt_tamazight_btn', {
            type: 'menubutton',
            text: 'ⵣ Tamazight',
            tooltip: 'Insérer un caractère spécial Amazigh',
            icon: false,
            menu: menuItems
        });
    });
})();
