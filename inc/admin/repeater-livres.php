<?php
/**
 * Tangalt Native Repeater - Livres
 * Permet de créer des listes illimitées de livres via add_meta_box.
 */

// 1. Enregistrement via le hook ACF au lieu de add_meta_box pour l'encastrer
function tangalt_inject_books_repeater_into_acf($field) {
    global $post;
    tangalt_render_books_repeater($post);
}
// On accroche notre moteur de rendu directement dans le conteneur de ce champ ACF
add_action('acf/render_field/name=bibliographie_repeater', 'tangalt_inject_books_repeater_into_acf');

// 2. Rendu de l'interface (Adaptée pour être à l'intérieur d'un champ)
function tangalt_render_books_repeater($post) {
    if(!$post) return;
    // Récupération des données 
    $livres = get_post_meta($post->ID, '_tangalt_repeater_livres', true);
    if ( ! is_array($livres) ) { $livres = array(); }
    // Le nonce est inutile ici car ACF gère déjà la sécurisation globale du formulaire, 
    // mais on peut le laisser pour la sauvegarde custom.
    wp_nonce_field('tangalt_repeater_save', 'tangalt_repeater_nonce');
    ?>
    <div id="tangalt-repeater-container" class="tangalt-repeater-wrap">
        
        <div class="repeater-rows" id="repeater-rows-list">
            <?php 
            if (!empty($livres)) :
                foreach ($livres as $index => $livre) :
                    tangalt_render_repeater_row($index, $livre);
                endforeach;
            endif;
            ?>
        </div>

        <div class="repeater-footer" style="margin-top: 20px; padding: 15px; background: #f9f9f9; border: 1px dashed #ccc; text-align:center;">
            <button type="button" class="button button-primary button-hero" id="add-repeater-row">
                <span class="dashicons dashicons-plus-alt" style="margin-top: 8px;"></span> Ajouter un Livre à la liste
            </button>
        </div>

        <!-- TEMPLATE CACHÉ -->
        <script type="text/html" id="repeater-row-template">
            <?php tangalt_render_repeater_row('__INDEX__', array()); ?>
        </script>
    </div>

    <style>
        .repeater-row { background:#fff; border:1px solid #ccd0d4; padding:12px; margin-bottom:15px; position:relative; border-left:3px solid #FF7518; border-radius:3px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); }
        .repeater-fields-grid { display: flex; flex-wrap: wrap; gap: 12px; }
        .repeater-field { flex: 1 1 calc(50% - 12px); display:flex; flex-direction:column; min-width: 200px; }
        .repeater-field label { font-weight: 600; margin-bottom: 4px; font-size:12px; color: #1d2327; }
        .repeater-field input[type="text"] { width: 100%; height:32px; font-size:13px; }
        .repeater-actions { position:absolute; top: 12px; right:12px; }
        .remove-row-btn { color: #b32d2e; background: #fff; border:1px solid #ccc; cursor:pointer; border-radius:3px; padding: 2px 6px; font-size:11px; }
        .remove-row-btn:hover { background:#fcf2f2; border-color:#b32d2e; }
        
        .media-picker-wrapper { display: flex; align-items: center; gap: 10px; padding-top:5px; }
        .preview-img-wrapper { width: 45px; height: 60px; background: #f0f0f1; border:1px solid #ccc; display:block; background-size:cover; background-position:center; border-radius:2px; }
        .media-picker-wrapper button { font-size:11px; height:28px; line-height:26px; padding:0 8px; }
    </style>
    <?php
}

// Helper d'affichage d'une ligne
function tangalt_render_repeater_row($index, $data) {
    $titre = isset($data['titre']) ? esc_attr($data['titre']) : '';
    $editeur = isset($data['editeur']) ? esc_attr($data['editeur']) : '';
    $annee = isset($data['annee']) ? esc_attr($data['annee']) : '';
    $pages = isset($data['pages']) ? esc_attr($data['pages']) : '';
    $img_id = isset($data['img_id']) ? esc_attr($data['img_id']) : '';
    $img_url = '';
    if($img_id) { $img_url = wp_get_attachment_image_url($img_id, 'thumbnail'); }
    ?>
    <div class="repeater-row" data-index="<?php echo $index; ?>">
        <div class="repeater-actions">
            <button type="button" class="remove-row-btn" title="Supprimer"><span class="dashicons dashicons-trash" style="font-size:16px; height:16px; width:16px;"></span></button>
        </div>
        <div class="repeater-fields-grid">
            <div class="repeater-field">
                <label>Titre de l'œuvre</label>
                <input type="text" name="tangalt_livres[<?php echo $index; ?>][titre]" value="<?php echo $titre; ?>" placeholder="Ex: La grande maison...">
            </div>
            <div class="repeater-field">
                <label>Éditeur</label>
                <input type="text" name="tangalt_livres[<?php echo $index; ?>][editeur]" value="<?php echo $editeur; ?>" placeholder="Ex: Le Seuil...">
            </div>
            <div class="repeater-field">
                <label>Année de publication</label>
                <input type="text" name="tangalt_livres[<?php echo $index; ?>][annee]" value="<?php echo $annee; ?>" placeholder="Ex: 1952">
            </div>
            <div class="repeater-field">
                <label>Nombre de pages</label>
                <input type="text" name="tangalt_livres[<?php echo $index; ?>][pages]" value="<?php echo $pages; ?>" placeholder="Ex: 200">
            </div>
            <div class="repeater-field">
                <label>Couverture (Timbre)</label>
                <div class="media-picker-wrapper">
                    <div class="preview-img-wrapper" style="background-image: url('<?php echo $img_url; ?>'); <?php echo $img_id ? '' : 'display:none;'; ?>"></div>
                    <input type="hidden" class="img-id-input" name="tangalt_livres[<?php echo $index; ?>][img_id]" value="<?php echo $img_id; ?>">
                    <button type="button" class="button select-media-btn">📷 Choisir une image</button>
                    <button type="button" class="button remove-media-btn" style="<?php echo $img_id ? '' : 'display:none;'; ?>color:red;">✕ Effacer</button>
                </div>
            </div>
        </div>
    </div>
    <?php
}

// 3. Sauvegarde Sécurisée
function tangalt_save_books_repeater($post_id) {
    if ( ! isset($_POST['tangalt_repeater_nonce']) || ! wp_verify_nonce($_POST['tangalt_repeater_nonce'], 'tangalt_repeater_save') ) return;
    if ( defined('DOING_AUTOSAVE') && DOING_AUTOSAVE ) return;
    if ( ! current_user_can('edit_post', $post_id) ) return;

    if ( isset($_POST['tangalt_livres']) && is_array($_POST['tangalt_livres']) ) {
        $sanitized_data = array();
        foreach ( $_POST['tangalt_livres'] as $livre ) {
            // Valider au moins le titre
            if ( !empty(trim($livre['titre'])) ) {
                $sanitized_data[] = array(
                    'titre'   => sanitize_text_field($livre['titre']),
                    'editeur' => sanitize_text_field($livre['editeur']),
                    'annee'   => sanitize_text_field($livre['annee']),
                    'pages'   => sanitize_text_field($livre['pages']),
                    'img_id'  => sanitize_text_field($livre['img_id'])
                );
            }
        }
        update_post_meta($post_id, '_tangalt_repeater_livres', $sanitized_data);
    } else {
        delete_post_meta($post_id, '_tangalt_repeater_livres');
    }
}
add_action('save_post', 'tangalt_save_books_repeater');
