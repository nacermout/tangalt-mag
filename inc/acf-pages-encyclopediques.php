<?php
/**
 * Tangalt — Champs ACF pour les pages encyclopédiques
 * Répertoire Tamazight, Québec, Afrique du Nord
 * Zéro contenu en dur. Tout est éditable depuis l'admin.
 */
if (!defined('ABSPATH')) exit;

add_action('acf/init', 'tangalt_register_pages_encyclopediques_fields');
function tangalt_register_pages_encyclopediques_fields() {
    if (!function_exists('acf_add_local_field_group')) return;

    /* ══════════════════════════════════════
       RÉPERTOIRE TAMAZIGHT
       ══════════════════════════════════════ */
    acf_add_local_field_group(array(
        'key' => 'group_tangalt_repertoire_tamazight',
        'title' => 'Tangalt — Répertoire Tamazight',
        'fields' => array(
            // ── TAB HERO ──
            array('key'=>'field_tam_tab_hero','label'=>'Hero','name'=>'','type'=>'tab'),
            array('key'=>'field_tam_hero_badge','label'=>'Badge','name'=>'tam_hero_badge','type'=>'text','placeholder'=>'Répertoire universel'),
            array('key'=>'field_tam_hero_titre_l1','label'=>'Titre — Ligne 1','name'=>'tam_hero_titre_l1','type'=>'text','placeholder'=>'Auteurs & Œuvres'),
            array('key'=>'field_tam_hero_titre_l2','label'=>'Titre — Ligne 2 (doré)','name'=>'tam_hero_titre_l2','type'=>'text','placeholder'=>'de/sur Tamazight'),
            array('key'=>'field_tam_hero_tifinagh','label'=>'Texte Tifinagh','name'=>'tam_hero_tifinagh','type'=>'text','placeholder'=>'ⵜⴰⵎⴰⵣⵉⵖⵜ · ⵉⵎⵓⵔⴰ · ⵉⴷⵍⵉⵙⴻⵏ'),
            array('key'=>'field_tam_hero_desc','label'=>'Description hero','name'=>'tam_hero_desc','type'=>'textarea','rows'=>3),
            array('key'=>'field_tam_hero_stats','label'=>'Statistiques','name'=>'tam_hero_stats','type'=>'repeater','layout'=>'table','button_label'=>'+ Statistique','sub_fields'=>array(
                array('key'=>'field_tam_hs_num','label'=>'Nombre','name'=>'num','type'=>'text','wrapper'=>array('width'=>'30')),
                array('key'=>'field_tam_hs_label','label'=>'Label','name'=>'label','type'=>'text','wrapper'=>array('width'=>'70')),
            )),

            // ── TAB VARIANTES ──
            array('key'=>'field_tam_tab_variantes','label'=>'Variantes','name'=>'','type'=>'tab'),
            array('key'=>'field_tam_variantes','label'=>'Variantes linguistiques','name'=>'tam_variantes','type'=>'repeater','layout'=>'table','button_label'=>'+ Variante','sub_fields'=>array(
                array('key'=>'field_tam_var_nom','label'=>'Nom','name'=>'nom','type'=>'text'),
            )),

            // ── TAB VEDETTES ──
            array('key'=>'field_tam_tab_vedettes','label'=>'Auteurs vedettes','name'=>'','type'=>'tab'),
            array('key'=>'field_tam_vedettes','label'=>'Auteurs vedettes (grand format)','name'=>'tam_vedettes','type'=>'repeater','layout'=>'block','button_label'=>'+ Auteur vedette','sub_fields'=>array(
                array('key'=>'field_tam_av_initials','label'=>'Initiales','name'=>'initials','type'=>'text','wrapper'=>array('width'=>'15')),
                array('key'=>'field_tam_av_type','label'=>'Badge type','name'=>'type_badge','type'=>'text','wrapper'=>array('width'=>'35')),
                array('key'=>'field_tam_av_nom','label'=>'Nom complet','name'=>'nom','type'=>'text','wrapper'=>array('width'=>'50')),
                array('key'=>'field_tam_av_dates','label'=>'Dates & lieu','name'=>'dates','type'=>'text'),
                array('key'=>'field_tam_av_desc','label'=>'Biographie','name'=>'desc','type'=>'wysiwyg','toolbar'=>'basic','media_upload'=>0,'tabs'=>'visual'),
                array('key'=>'field_tam_av_variantes','label'=>'Variantes (séparées par virgule)','name'=>'variantes','type'=>'text','instructions'=>'Ex: Taqbaylit, Français'),
                array('key'=>'field_tam_av_oeuvres_label','label'=>'Label œuvres','name'=>'oeuvres_label','type'=>'text'),
                array('key'=>'field_tam_av_oeuvres_list','label'=>'Liste œuvres','name'=>'oeuvres_list','type'=>'wysiwyg','toolbar'=>'basic','media_upload'=>0),
            )),

            // ── TAB AUTEURS CONTEMPORAINS ──
            array('key'=>'field_tam_tab_auteurs','label'=>'Auteurs','name'=>'','type'=>'tab'),
            array('key'=>'field_tam_auteurs_titre','label'=>'Titre section','name'=>'tam_auteurs_titre','type'=>'text','default_value'=>'Auteurs contemporains — Taqbaylit'),
            array('key'=>'field_tam_auteurs','label'=>'Auteurs contemporains','name'=>'tam_auteurs','type'=>'repeater','layout'=>'block','button_label'=>'+ Auteur','sub_fields'=>array(
                array('key'=>'field_tam_ac_initials','label'=>'Initiales','name'=>'initials','type'=>'text','wrapper'=>array('width'=>'10')),
                array('key'=>'field_tam_ac_type_label','label'=>'Type (label)','name'=>'type_label','type'=>'text','wrapper'=>array('width'=>'30')),
                array('key'=>'field_tam_ac_type_class','label'=>'Type (style)','name'=>'type_class','type'=>'select','choices'=>array('auteur'=>'Auteur (doré)','rechercheur'=>'Chercheur (bleu)','traducteur'=>'Traducteur (violet)','collecteur'=>'Collecteur (vert)'),'wrapper'=>array('width'=>'20')),
                array('key'=>'field_tam_ac_nom','label'=>'Nom','name'=>'nom','type'=>'text','wrapper'=>array('width'=>'40')),
                array('key'=>'field_tam_ac_meta','label'=>'Méta (pays, dates)','name'=>'meta','type'=>'text'),
                array('key'=>'field_tam_ac_variantes','label'=>'Variantes','name'=>'variantes','type'=>'text','instructions'=>'Ex: Taqbaylit, Français'),
                array('key'=>'field_tam_ac_desc','label'=>'Description','name'=>'desc','type'=>'textarea','rows'=>2),
                array('key'=>'field_tam_ac_count','label'=>'Décompte','name'=>'count','type'=>'text'),
            )),

            // ── TAB TOUAREG ──
            array('key'=>'field_tam_tab_touareg','label'=>'Touareg','name'=>'','type'=>'tab'),
            array('key'=>'field_tam_touareg','label'=>'Auteurs Touareg','name'=>'tam_touareg','type'=>'repeater','layout'=>'block','button_label'=>'+ Auteur Touareg','sub_fields'=>array(
                array('key'=>'field_tam_tg_initials','label'=>'Initiales','name'=>'initials','type'=>'text','wrapper'=>array('width'=>'15')),
                array('key'=>'field_tam_tg_type','label'=>'Type','name'=>'type_label','type'=>'text','wrapper'=>array('width'=>'35')),
                array('key'=>'field_tam_tg_nom','label'=>'Nom','name'=>'nom','type'=>'text','wrapper'=>array('width'=>'50')),
                array('key'=>'field_tam_tg_meta','label'=>'Méta','name'=>'meta','type'=>'text'),
                array('key'=>'field_tam_tg_variantes','label'=>'Variantes','name'=>'variantes','type'=>'text'),
                array('key'=>'field_tam_tg_desc','label'=>'Description','name'=>'desc','type'=>'textarea','rows'=>2),
                array('key'=>'field_tam_tg_count','label'=>'Décompte','name'=>'count','type'=>'text'),
            )),

            // ── TAB CHERCHEURS ──
            array('key'=>'field_tam_tab_chercheurs','label'=>'Chercheurs','name'=>'','type'=>'tab'),
            array('key'=>'field_tam_chercheurs_note','label'=>'Note éditoriale','name'=>'tam_chercheurs_note','type'=>'wysiwyg','toolbar'=>'basic','media_upload'=>0,'instructions'=>'Encart bleu en haut de la section'),
            array('key'=>'field_tam_chercheurs','label'=>'Chercheurs & Linguistes','name'=>'tam_chercheurs','type'=>'repeater','layout'=>'block','button_label'=>'+ Chercheur','sub_fields'=>array(
                array('key'=>'field_tam_ch_initials','label'=>'Initiales','name'=>'initials','type'=>'text','wrapper'=>array('width'=>'10')),
                array('key'=>'field_tam_ch_type','label'=>'Type','name'=>'type_label','type'=>'text','wrapper'=>array('width'=>'30')),
                array('key'=>'field_tam_ch_nom','label'=>'Nom','name'=>'nom','type'=>'text','wrapper'=>array('width'=>'30')),
                array('key'=>'field_tam_ch_meta','label'=>'Méta','name'=>'meta','type'=>'text','wrapper'=>array('width'=>'30')),
                array('key'=>'field_tam_ch_variantes','label'=>'Variantes','name'=>'variantes','type'=>'text'),
                array('key'=>'field_tam_ch_desc','label'=>'Description','name'=>'desc','type'=>'textarea','rows'=>2),
                array('key'=>'field_tam_ch_count','label'=>'Affiliation','name'=>'count','type'=>'text'),
            )),

            // ── TAB TRADUCTEURS ──
            array('key'=>'field_tam_tab_traducteurs','label'=>'Traducteurs','name'=>'','type'=>'tab'),
            array('key'=>'field_tam_traducteurs','label'=>'Traducteurs','name'=>'tam_traducteurs','type'=>'repeater','layout'=>'block','button_label'=>'+ Traducteur','sub_fields'=>array(
                array('key'=>'field_tam_tr_initials','label'=>'Initiales','name'=>'initials','type'=>'text','wrapper'=>array('width'=>'15')),
                array('key'=>'field_tam_tr_type','label'=>'Type','name'=>'type_label','type'=>'text','wrapper'=>array('width'=>'35')),
                array('key'=>'field_tam_tr_nom','label'=>'Nom','name'=>'nom','type'=>'text','wrapper'=>array('width'=>'50')),
                array('key'=>'field_tam_tr_meta','label'=>'Méta','name'=>'meta','type'=>'text'),
                array('key'=>'field_tam_tr_variantes','label'=>'Variantes','name'=>'variantes','type'=>'text'),
                array('key'=>'field_tam_tr_desc','label'=>'Description','name'=>'desc','type'=>'textarea','rows'=>2),
                array('key'=>'field_tam_tr_count','label'=>'Décompte','name'=>'count','type'=>'text'),
            )),

            // ── TAB COLLECTEURS ──
            array('key'=>'field_tam_tab_collecteurs','label'=>'Collecteurs','name'=>'','type'=>'tab'),
            array('key'=>'field_tam_collecteurs','label'=>'Collecteurs de la tradition orale','name'=>'tam_collecteurs','type'=>'repeater','layout'=>'block','button_label'=>'+ Collecteur','sub_fields'=>array(
                array('key'=>'field_tam_co_initials','label'=>'Initiales','name'=>'initials','type'=>'text','wrapper'=>array('width'=>'15')),
                array('key'=>'field_tam_co_type','label'=>'Type','name'=>'type_label','type'=>'text','wrapper'=>array('width'=>'35')),
                array('key'=>'field_tam_co_nom','label'=>'Nom','name'=>'nom','type'=>'text','wrapper'=>array('width'=>'50')),
                array('key'=>'field_tam_co_meta','label'=>'Méta','name'=>'meta','type'=>'text'),
                array('key'=>'field_tam_co_variantes','label'=>'Variantes','name'=>'variantes','type'=>'text'),
                array('key'=>'field_tam_co_desc','label'=>'Description','name'=>'desc','type'=>'textarea','rows'=>2),
                array('key'=>'field_tam_co_count','label'=>'Décompte','name'=>'count','type'=>'text'),
            )),

            // ── TAB OEUVRES ──
            array('key'=>'field_tam_tab_oeuvres','label'=>'Œuvres','name'=>'','type'=>'tab'),
            array('key'=>'field_tam_oeuvres_roman','label'=>'Romans & Prose','name'=>'tam_oeuvres_roman','type'=>'repeater','layout'=>'block','button_label'=>'+ Roman','sub_fields'=>array(
                array('key'=>'field_tam_or_genre','label'=>'Genre','name'=>'genre','type'=>'text','wrapper'=>array('width'=>'30')),
                array('key'=>'field_tam_or_titre','label'=>'Titre','name'=>'titre','type'=>'text','wrapper'=>array('width'=>'40')),
                array('key'=>'field_tam_or_auteur','label'=>'Auteur · Éditeur · Année','name'=>'auteur','type'=>'text','wrapper'=>array('width'=>'30')),
                array('key'=>'field_tam_or_tags','label'=>'Tags','name'=>'tags','type'=>'text','instructions'=>'Ex: Taqbaylit, Roman, Tangalt'),
                array('key'=>'field_tam_or_spine','label'=>'Classe spine','name'=>'spine_class','type'=>'select','choices'=>array(''=>'Tamazight (doré)','fr'=>'Français (bleu)','bilingue'=>'Bilingue'),'wrapper'=>array('width'=>'50')),
                array('key'=>'field_tam_or_spine_style','label'=>'Style spine custom','name'=>'spine_style','type'=>'text','wrapper'=>array('width'=>'50')),
            )),
            array('key'=>'field_tam_oeuvres_poesie','label'=>'Poésie & Tradition orale','name'=>'tam_oeuvres_poesie','type'=>'repeater','layout'=>'block','button_label'=>'+ Poème/Anthologie','sub_fields'=>array(
                array('key'=>'field_tam_op_genre','label'=>'Genre','name'=>'genre','type'=>'text','wrapper'=>array('width'=>'30')),
                array('key'=>'field_tam_op_titre','label'=>'Titre','name'=>'titre','type'=>'text','wrapper'=>array('width'=>'40')),
                array('key'=>'field_tam_op_auteur','label'=>'Auteur','name'=>'auteur','type'=>'text','wrapper'=>array('width'=>'30')),
                array('key'=>'field_tam_op_tags','label'=>'Tags','name'=>'tags','type'=>'text'),
                array('key'=>'field_tam_op_spine','label'=>'Classe spine','name'=>'spine_class','type'=>'select','choices'=>array(''=>'Tamazight','fr'=>'Français','bilingue'=>'Bilingue'),'wrapper'=>array('width'=>'50')),
                array('key'=>'field_tam_op_spine_style','label'=>'Style spine custom','name'=>'spine_style','type'=>'text','wrapper'=>array('width'=>'50')),
            )),
            array('key'=>'field_tam_oeuvres_ref','label'=>'Grammaires & Dictionnaires','name'=>'tam_oeuvres_ref','type'=>'repeater','layout'=>'block','button_label'=>'+ Ouvrage','sub_fields'=>array(
                array('key'=>'field_tam_orf_genre','label'=>'Genre','name'=>'genre','type'=>'text','wrapper'=>array('width'=>'30')),
                array('key'=>'field_tam_orf_titre','label'=>'Titre','name'=>'titre','type'=>'text','wrapper'=>array('width'=>'40')),
                array('key'=>'field_tam_orf_auteur','label'=>'Auteur','name'=>'auteur','type'=>'text','wrapper'=>array('width'=>'30')),
                array('key'=>'field_tam_orf_tags','label'=>'Tags','name'=>'tags','type'=>'text'),
            )),

            // ── TAB CHRONOLOGIE ──
            array('key'=>'field_tam_tab_frise','label'=>'Chronologie','name'=>'','type'=>'tab'),
            array('key'=>'field_tam_frise','label'=>'Événements chronologiques','name'=>'tam_frise','type'=>'repeater','layout'=>'block','button_label'=>'+ Événement','sub_fields'=>array(
                array('key'=>'field_tam_fr_year','label'=>'Année / Période','name'=>'year','type'=>'text','wrapper'=>array('width'=>'20')),
                array('key'=>'field_tam_fr_titre','label'=>'Titre','name'=>'titre','type'=>'text','wrapper'=>array('width'=>'80')),
                array('key'=>'field_tam_fr_desc','label'=>'Description','name'=>'desc','type'=>'textarea','rows'=>2),
                array('key'=>'field_tam_fr_tag','label'=>'Tag','name'=>'tag','type'=>'text'),
            )),

            // ── TAB GÉO ──
            array('key'=>'field_tam_tab_geo','label'=>'Géographie','name'=>'','type'=>'tab'),
            array('key'=>'field_tam_geo','label'=>'Pays & Territoires','name'=>'tam_geo','type'=>'repeater','layout'=>'table','button_label'=>'+ Pays','sub_fields'=>array(
                array('key'=>'field_tam_geo_flag','label'=>'Drapeau','name'=>'flag','type'=>'text','wrapper'=>array('width'=>'10')),
                array('key'=>'field_tam_geo_pays','label'=>'Pays','name'=>'pays','type'=>'text','wrapper'=>array('width'=>'20')),
                array('key'=>'field_tam_geo_var','label'=>'Variantes','name'=>'variantes','type'=>'text','wrapper'=>array('width'=>'30')),
                array('key'=>'field_tam_geo_auteurs','label'=>'Nb auteurs','name'=>'nb_auteurs','type'=>'text','wrapper'=>array('width'=>'20')),
                array('key'=>'field_tam_geo_oeuvres','label'=>'Nb œuvres','name'=>'nb_oeuvres','type'=>'text','wrapper'=>array('width'=>'20')),
            )),

            // ── TAB REFS ──
            array('key'=>'field_tam_tab_refs','label'=>'Références','name'=>'','type'=>'tab'),
            array('key'=>'field_tam_references','label'=>'Références essentielles','name'=>'tam_references','type'=>'repeater','layout'=>'block','button_label'=>'+ Référence','sub_fields'=>array(
                array('key'=>'field_tam_ref_type','label'=>'Type','name'=>'type','type'=>'text','wrapper'=>array('width'=>'30')),
                array('key'=>'field_tam_ref_titre','label'=>'Titre','name'=>'titre','type'=>'text','wrapper'=>array('width'=>'40')),
                array('key'=>'field_tam_ref_auteur','label'=>'Auteur · Éditeur · Année','name'=>'auteur','type'=>'text','wrapper'=>array('width'=>'30')),
                array('key'=>'field_tam_ref_desc','label'=>'Description','name'=>'desc','type'=>'textarea','rows'=>2),
            )),

            // ── TAB CTA ──
            array('key'=>'field_tam_tab_cta','label'=>'CTA Contribuer','name'=>'','type'=>'tab'),
            array('key'=>'field_tam_cta_label','label'=>'Label','name'=>'tam_cta_label','type'=>'text'),
            array('key'=>'field_tam_cta_titre','label'=>'Titre','name'=>'tam_cta_titre','type'=>'wysiwyg','toolbar'=>'basic','media_upload'=>0),
            array('key'=>'field_tam_cta_desc','label'=>'Description','name'=>'tam_cta_desc','type'=>'textarea','rows'=>2),
            array('key'=>'field_tam_cta_btn1_text','label'=>'Bouton 1 — Texte','name'=>'tam_cta_btn1_text','type'=>'text','wrapper'=>array('width'=>'50')),
            array('key'=>'field_tam_cta_btn1_url','label'=>'Bouton 1 — URL','name'=>'tam_cta_btn1_url','type'=>'url','wrapper'=>array('width'=>'50')),
            array('key'=>'field_tam_cta_btn2_text','label'=>'Bouton 2 — Texte','name'=>'tam_cta_btn2_text','type'=>'text','wrapper'=>array('width'=>'50')),
            array('key'=>'field_tam_cta_btn2_url','label'=>'Bouton 2 — URL','name'=>'tam_cta_btn2_url','type'=>'url','wrapper'=>array('width'=>'50')),
        ),
        'location' => array(array(array('param'=>'page_template','operator'=>'==','value'=>'page-tamazight.php'))),
        'position' => 'normal',
        'style' => 'default',
    ));

    /* ══════════════════════════════════════
       LITTÉRATURE QUÉBÉCOISE
       ══════════════════════════════════════ */
    acf_add_local_field_group(array(
        'key' => 'group_tangalt_page_quebec',
        'title' => 'Tangalt — Littérature québécoise',
        'fields' => array(
            // ── TAB HERO ──
            array('key'=>'field_qc_tab_hero','label'=>'Hero','name'=>'','type'=>'tab'),
            array('key'=>'field_qc_hero_badge','label'=>'Badge','name'=>'qc_hero_badge','type'=>'text','placeholder'=>'Section québécoise'),
            array('key'=>'field_qc_hero_titre','label'=>'Titre','name'=>'qc_hero_titre','type'=>'wysiwyg','toolbar'=>'basic','media_upload'=>0),
            array('key'=>'field_qc_hero_sous_titre','label'=>'Sous-titre','name'=>'qc_hero_sous_titre','type'=>'textarea','rows'=>3),
            array('key'=>'field_qc_hero_stats','label'=>'Statistiques','name'=>'qc_hero_stats','type'=>'repeater','layout'=>'table','button_label'=>'+ Statistique','sub_fields'=>array(
                array('key'=>'field_qc_hs_num','label'=>'Nombre','name'=>'num','type'=>'text','wrapper'=>array('width'=>'30')),
                array('key'=>'field_qc_hs_label','label'=>'Label','name'=>'label','type'=>'text','wrapper'=>array('width'=>'70')),
            )),
            array('key'=>'field_qc_hero_subvention','label'=>'Texte subvention','name'=>'qc_hero_subvention','type'=>'wysiwyg','toolbar'=>'basic','media_upload'=>0,'instructions'=>'Bandeau info subvention CALQ/SODEC'),

            // ── TAB FRISE ──
            array('key'=>'field_qc_tab_frise','label'=>'Histoire','name'=>'','type'=>'tab'),
            array('key'=>'field_qc_frise_intro','label'=>'Intro section','name'=>'qc_frise_intro','type'=>'textarea','rows'=>2),
            array('key'=>'field_qc_frise','label'=>'Périodes historiques','name'=>'qc_frise','type'=>'repeater','layout'=>'block','button_label'=>'+ Période','sub_fields'=>array(
                array('key'=>'field_qc_fr_annees','label'=>'Années','name'=>'annees','type'=>'text','wrapper'=>array('width'=>'25')),
                array('key'=>'field_qc_fr_titre','label'=>'Titre','name'=>'titre','type'=>'text','wrapper'=>array('width'=>'75')),
                array('key'=>'field_qc_fr_desc','label'=>'Description','name'=>'desc','type'=>'textarea','rows'=>2),
                array('key'=>'field_qc_fr_auteurs','label'=>'Auteurs clés','name'=>'auteurs','type'=>'text'),
            )),

            // ── TAB AUTEURS ──
            array('key'=>'field_qc_tab_auteurs','label'=>'Auteurs','name'=>'','type'=>'tab'),
            array('key'=>'field_qc_auteurs','label'=>'Auteurs québécois','name'=>'qc_auteurs','type'=>'repeater','layout'=>'block','button_label'=>'+ Auteur','sub_fields'=>array(
                array('key'=>'field_qc_au_initials','label'=>'Initiales','name'=>'initials','type'=>'text','wrapper'=>array('width'=>'10')),
                array('key'=>'field_qc_au_nom','label'=>'Nom','name'=>'nom','type'=>'text','wrapper'=>array('width'=>'30')),
                array('key'=>'field_qc_au_dates','label'=>'Dates','name'=>'dates','type'=>'text','wrapper'=>array('width'=>'20')),
                array('key'=>'field_qc_au_genres','label'=>'Genres (virgule)','name'=>'genres','type'=>'text','wrapper'=>array('width'=>'40')),
                array('key'=>'field_qc_au_desc','label'=>'Description','name'=>'desc','type'=>'textarea','rows'=>2),
                array('key'=>'field_qc_au_count','label'=>'Décompte','name'=>'count','type'=>'text','wrapper'=>array('width'=>'50')),
                array('key'=>'field_qc_au_color','label'=>'Couleur initiales','name'=>'color','type'=>'text','wrapper'=>array('width'=>'50'),'instructions'=>'CSS, ex: var(--flame)'),
            )),

            // ── TAB REVUES ──
            array('key'=>'field_qc_tab_revues','label'=>'Revues','name'=>'','type'=>'tab'),
            array('key'=>'field_qc_revues','label'=>'Revues littéraires','name'=>'qc_revues','type'=>'repeater','layout'=>'block','button_label'=>'+ Revue','sub_fields'=>array(
                array('key'=>'field_qc_rv_nom','label'=>'Nom','name'=>'nom','type'=>'text','wrapper'=>array('width'=>'30')),
                array('key'=>'field_qc_rv_fondee','label'=>'Fondée en…','name'=>'fondee','type'=>'text','wrapper'=>array('width'=>'20')),
                array('key'=>'field_qc_rv_desc','label'=>'Description','name'=>'desc','type'=>'textarea','rows'=>2),
                array('key'=>'field_qc_rv_tags','label'=>'Tags (virgule)','name'=>'tags','type'=>'text','wrapper'=>array('width'=>'50')),
                array('key'=>'field_qc_rv_spine_color','label'=>'Couleur spine','name'=>'spine_color','type'=>'text','wrapper'=>array('width'=>'50'),'instructions'=>'CSS optionnel'),
            )),

            // ── TAB PRIX ──
            array('key'=>'field_qc_tab_prix','label'=>'Prix','name'=>'','type'=>'tab'),
            array('key'=>'field_qc_prix','label'=>'Prix littéraires','name'=>'qc_prix','type'=>'repeater','layout'=>'block','button_label'=>'+ Prix','sub_fields'=>array(
                array('key'=>'field_qc_px_annee','label'=>'Année','name'=>'annee','type'=>'text','wrapper'=>array('width'=>'15')),
                array('key'=>'field_qc_px_nom','label'=>'Nom','name'=>'nom','type'=>'text','wrapper'=>array('width'=>'35')),
                array('key'=>'field_qc_px_desc','label'=>'Description','name'=>'desc','type'=>'textarea','rows'=>2),
                array('key'=>'field_qc_px_laureat','label'=>'Dernier lauréat','name'=>'laureat','type'=>'text','wrapper'=>array('width'=>'50')),
            )),

            // ── TAB PONT ──
            array('key'=>'field_qc_tab_pont','label'=>'Pont QC↔Amazigh','name'=>'','type'=>'tab'),
            array('key'=>'field_qc_pont_titre','label'=>'Titre section','name'=>'qc_pont_titre','type'=>'text'),
            array('key'=>'field_qc_pont_desc','label'=>'Description','name'=>'qc_pont_desc','type'=>'textarea','rows'=>3),
            array('key'=>'field_qc_pont_articles','label'=>'Articles du Pont','name'=>'qc_pont_articles','type'=>'repeater','layout'=>'block','button_label'=>'+ Article','sub_fields'=>array(
                array('key'=>'field_qc_pa_genre','label'=>'Genre','name'=>'genre','type'=>'text','wrapper'=>array('width'=>'20')),
                array('key'=>'field_qc_pa_titre','label'=>'Titre','name'=>'titre','type'=>'text','wrapper'=>array('width'=>'50')),
                array('key'=>'field_qc_pa_auteur','label'=>'Auteur · Date','name'=>'auteur','type'=>'text','wrapper'=>array('width'=>'30')),
            )),
        ),
        'location' => array(array(array('param'=>'page_template','operator'=>'==','value'=>'page-quebec.php'))),
        'position' => 'normal',
        'style' => 'default',
    ));

    /* ══════════════════════════════════════
       AFRIQUE DU NORD
       ══════════════════════════════════════ */
    acf_add_local_field_group(array(
        'key' => 'group_tangalt_page_afn',
        'title' => 'Tangalt — Afrique du Nord',
        'fields' => array(
            // ── TAB HERO ──
            array('key'=>'field_afn_tab_hero','label'=>'Hero','name'=>'','type'=>'tab'),
            array('key'=>'field_afn_hero_badge','label'=>'Badge','name'=>'afn_hero_badge','type'=>'text','placeholder'=>'Littératures du Maghreb'),
            array('key'=>'field_afn_hero_titre','label'=>'Titre','name'=>'afn_hero_titre','type'=>'wysiwyg','toolbar'=>'basic','media_upload'=>0),
            array('key'=>'field_afn_hero_sous_titre','label'=>'Sous-titre','name'=>'afn_hero_sous_titre','type'=>'textarea','rows'=>3),
            array('key'=>'field_afn_langues','label'=>'Langues (pills)','name'=>'afn_langues','type'=>'repeater','layout'=>'table','button_label'=>'+ Langue','sub_fields'=>array(
                array('key'=>'field_afn_lg_nom','label'=>'Nom','name'=>'nom','type'=>'text','wrapper'=>array('width'=>'70')),
                array('key'=>'field_afn_lg_class','label'=>'Classe CSS','name'=>'class','type'=>'text','wrapper'=>array('width'=>'30'),'instructions'=>'Ex: tam, ar'),
            )),
            array('key'=>'field_afn_hero_stats','label'=>'Statistiques','name'=>'afn_hero_stats','type'=>'repeater','layout'=>'table','button_label'=>'+ Statistique','sub_fields'=>array(
                array('key'=>'field_afn_hs_num','label'=>'Nombre','name'=>'num','type'=>'text','wrapper'=>array('width'=>'30')),
                array('key'=>'field_afn_hs_label','label'=>'Label','name'=>'label','type'=>'text','wrapper'=>array('width'=>'70')),
            )),

            // ── TAB PANORAMA ──
            array('key'=>'field_afn_tab_panorama','label'=>'Panorama','name'=>'','type'=>'tab'),
            array('key'=>'field_afn_panorama','label'=>'Pays du panorama','name'=>'afn_panorama','type'=>'repeater','layout'=>'block','button_label'=>'+ Pays','sub_fields'=>array(
                array('key'=>'field_afn_pn_nom','label'=>'Nom (avec drapeau)','name'=>'nom','type'=>'text','wrapper'=>array('width'=>'30')),
                array('key'=>'field_afn_pn_langues','label'=>'Langues','name'=>'langues','type'=>'text','instructions'=>'Format: Arabe|ar, Français|, Amazigh|tam','wrapper'=>array('width'=>'70')),
                array('key'=>'field_afn_pn_nb_auteurs','label'=>'Nb auteurs','name'=>'nb_auteurs','type'=>'text','wrapper'=>array('width'=>'20')),
                array('key'=>'field_afn_pn_nb_revues','label'=>'Nb revues','name'=>'nb_revues','type'=>'text','wrapper'=>array('width'=>'20')),
                array('key'=>'field_afn_pn_nb_oeuvres','label'=>'Nb œuvres','name'=>'nb_oeuvres','type'=>'text','wrapper'=>array('width'=>'20')),
                array('key'=>'field_afn_pn_auteurs_phares','label'=>'Auteurs phares','name'=>'auteurs_phares','type'=>'text','wrapper'=>array('width'=>'40')),
                array('key'=>'field_afn_pn_note','label'=>'Note pied','name'=>'note','type'=>'text'),
                array('key'=>'field_afn_pn_slug','label'=>'Slug URL','name'=>'slug','type'=>'text','instructions'=>'Ex: algerie'),
            )),

            // ── TAB HISTOIRE ──
            array('key'=>'field_afn_tab_histoire','label'=>'Histoire','name'=>'','type'=>'tab'),
            array('key'=>'field_afn_histoire','label'=>'Périodes historiques','name'=>'afn_histoire','type'=>'repeater','layout'=>'block','button_label'=>'+ Période','sub_fields'=>array(
                array('key'=>'field_afn_hi_epoque','label'=>'Époque','name'=>'epoque','type'=>'text','wrapper'=>array('width'=>'25')),
                array('key'=>'field_afn_hi_titre','label'=>'Titre','name'=>'titre','type'=>'text','wrapper'=>array('width'=>'75')),
                array('key'=>'field_afn_hi_desc','label'=>'Description','name'=>'desc','type'=>'textarea','rows'=>2),
                array('key'=>'field_afn_hi_noms','label'=>'Noms clés','name'=>'noms','type'=>'text'),
            )),

            // ── TAB AUTEURS ──
            array('key'=>'field_afn_tab_auteurs','label'=>'Auteurs','name'=>'','type'=>'tab'),
            array('key'=>'field_afn_auteurs','label'=>'Auteurs vedettes','name'=>'afn_auteurs','type'=>'repeater','layout'=>'block','button_label'=>'+ Auteur','sub_fields'=>array(
                array('key'=>'field_afn_au_initials','label'=>'Initiales','name'=>'initials','type'=>'text','wrapper'=>array('width'=>'10')),
                array('key'=>'field_afn_au_nom','label'=>'Nom','name'=>'nom','type'=>'text','wrapper'=>array('width'=>'30')),
                array('key'=>'field_afn_au_meta','label'=>'Méta','name'=>'meta','type'=>'text','wrapper'=>array('width'=>'30')),
                array('key'=>'field_afn_au_langues','label'=>'Langues','name'=>'langues','type'=>'text','wrapper'=>array('width'=>'30'),'instructions'=>'Ex: Français|fr, Arabe|ar'),
                array('key'=>'field_afn_au_desc','label'=>'Description','name'=>'desc','type'=>'textarea','rows'=>2),
                array('key'=>'field_afn_au_avatar_style','label'=>'Style avatar CSS','name'=>'avatar_style','type'=>'text','instructions'=>'Ex: background:linear-gradient(...)'),
            )),

            // ── TAB REVUES ──
            array('key'=>'field_afn_tab_revues','label'=>'Revues','name'=>'','type'=>'tab'),
            array('key'=>'field_afn_revues','label'=>'Revues AFN','name'=>'afn_revues','type'=>'repeater','layout'=>'block','button_label'=>'+ Revue','sub_fields'=>array(
                array('key'=>'field_afn_rv_pays','label'=>'Pays','name'=>'pays','type'=>'text','wrapper'=>array('width'=>'25')),
                array('key'=>'field_afn_rv_nom','label'=>'Nom','name'=>'nom','type'=>'text','wrapper'=>array('width'=>'25')),
                array('key'=>'field_afn_rv_langue','label'=>'Langues + dates','name'=>'langue','type'=>'text','wrapper'=>array('width'=>'25')),
                array('key'=>'field_afn_rv_desc','label'=>'Description','name'=>'desc','type'=>'textarea','rows'=>2),
                array('key'=>'field_afn_rv_class','label'=>'Classe CSS','name'=>'class','type'=>'text','wrapper'=>array('width'=>'25'),'instructions'=>'Ex: tam'),
            )),

            // ── TAB DIASPORA ──
            array('key'=>'field_afn_tab_diaspora','label'=>'Diaspora','name'=>'','type'=>'tab'),
            array('key'=>'field_afn_diaspora_label','label'=>'Label','name'=>'afn_diaspora_label','type'=>'text'),
            array('key'=>'field_afn_diaspora_titre','label'=>'Titre','name'=>'afn_diaspora_titre','type'=>'wysiwyg','toolbar'=>'basic','media_upload'=>0),
            array('key'=>'field_afn_diaspora_desc','label'=>'Description','name'=>'afn_diaspora_desc','type'=>'textarea','rows'=>3),
            array('key'=>'field_afn_diaspora_items','label'=>'Items diaspora','name'=>'afn_diaspora_items','type'=>'repeater','layout'=>'block','button_label'=>'+ Item','sub_fields'=>array(
                array('key'=>'field_afn_di_pays','label'=>'Pays','name'=>'pays','type'=>'text','wrapper'=>array('width'=>'20')),
                array('key'=>'field_afn_di_titre','label'=>'Titre','name'=>'titre','type'=>'text','wrapper'=>array('width'=>'50')),
                array('key'=>'field_afn_di_auteur','label'=>'Auteur / Source','name'=>'auteur','type'=>'text','wrapper'=>array('width'=>'30')),
            )),
        ),
        'location' => array(array(array('param'=>'page_template','operator'=>'==','value'=>'page-afrique-du-nord.php'))),
        'position' => 'normal',
        'style' => 'default',
    ));
}
