<?php
/**
 * Template: Critique Littéraire (Étape 5 — Gabarit de Référence)
 * Template Post Type: post
 * Structure sémantique stricte, zéro style inline, conforme à la spec complète.
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();

if (have_posts()) : while (have_posts()) : the_post();
    // Récupération ACF Groupe 2 - Critique Littéraire (Section 6.2)
    $livre_titre      = get_field('tg_crit_livre_titre');
    $livre_auteur     = get_field('tg_crit_livre_auteur');
    $livre_editeur    = get_field('tg_crit_livre_editeur');
    $livre_annee      = get_field('tg_crit_livre_annee');
    $livre_pages      = get_field('tg_crit_livre_pages');
    $livre_isbn       = get_field('tg_crit_livre_isbn');
    $livre_couverture = get_field('tg_crit_livre_couverture');
    
    $couv_url = '';
    if (!empty($livre_couverture)) {
        $couv_url = is_array($livre_couverture) ? $livre_couverture['url'] : $livre_couverture;
    }

    // Chapô & Éléments de l'image mise en avant (Section 4.3)
    $chapo    = get_field('chapo');
    $thumb_id = get_post_thumbnail_id();
    $caption  = get_field('thumbnail_caption') ?: wp_get_attachment_caption($thumb_id);
    $credit   = get_field('thumbnail_credit') ?: get_field('tg_img_credit', $thumb_id);
?>

<article <?php post_class('tg-single-wrap'); ?>>
    <main class="tg-single-main" lang="fr">
        
        <!-- Fil d'Ariane (Section 7.1) -->
        <?php get_template_part('template-parts/components/component-breadcrumb'); ?>
        
        <!-- Badge Genre (Section 7.3) -->
        <?php get_template_part('template-parts/components/component-badge-genre'); ?>

        <!-- Surtitre (Section 7.7) -->
        <?php get_template_part('template-parts/components/component-surtitre'); ?>
        
        <!-- Titre Principal (EB Garamond XL) -->
        <h1 class="tg-titre-xl"><?php the_title(); ?></h1>
        
        <!-- Barre de métadonnées : Étiquettes -->
        <div class="tg-meta-bar">
            <?php get_template_part('template-parts/components/component-etiquettes'); ?>
        </div>
        
        <!-- Zone Hero Split (Section 4.3) -->
        <?php if (has_post_thumbnail() || !empty($chapo)) : ?>
            <div class="tg-hero-split">
                <?php if (has_post_thumbnail()) : ?>
                    <figure class="tg-hero-fig">
                        <div class="tg-hero-img-wrap">
                            <?php the_post_thumbnail('large', array('class' => 'tg-hero-img')); ?>
                            
                            <!-- Filigrane Logo Tangalt discret -->
                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/logo-filigrane.png'); ?>" 
                                 class="tg-filigrane" 
                                 alt="Watermark" 
                                 aria-hidden="true">
                        </div>
                        <?php if (!empty($caption) || !empty($credit)) : ?>
                            <figcaption class="tg-hero-caption">
                                <span class="tg-caption-text"><?php echo esc_html($caption); ?></span>
                                <?php if (!empty($credit)) : ?>
                                    <span class="tg-caption-credit">— <?php echo esc_html($credit); ?></span>
                                <?php endif; ?>
                            </figcaption>
                        <?php endif; ?>
                    </figure>
                <?php endif; ?>
                
                <?php if (!empty($chapo)) : ?>
                    <div class="tg-hero-chapo">
                        <?php echo wp_kses_post($chapo); ?>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
        
        <!-- Zone de contenu rédactionnel -->
        <div class="tg-body-wrap">
            
            <!-- Encadré Fiche Technique (Section 5.2) -->
            <?php if (!empty($livre_titre) || !empty($livre_auteur)) : ?>
                <div class="tg-crit-fiche">
                    <?php if (!empty($couv_url)) : ?>
                        <img src="<?php echo esc_url($couv_url); ?>" 
                             alt="<?php echo esc_attr($livre_titre); ?>" 
                             class="tg-crit-couv">
                    <?php endif; ?>
                    
                    <div class="tg-crit-details">
                        <div class="tg-crit-label">Fiche technique</div>
                        
                        <?php if (!empty($livre_titre)) : ?>
                            <div class="tg-crit-item">
                                <span class="tg-crit-item-lbl">Titre :</span> <?php echo esc_html($livre_titre); ?>
                            </div>
                        <?php endif; ?>
                        
                        <?php if (!empty($livre_auteur)) : ?>
                            <div class="tg-crit-item">
                                <span class="tg-crit-item-lbl">Auteur :</span> <?php echo esc_html($livre_auteur); ?>
                            </div>
                        <?php endif; ?>
                        
                        <?php if (!empty($livre_editeur)) : ?>
                            <div class="tg-crit-item">
                                <span class="tg-crit-item-lbl">Éditeur :</span> <?php echo esc_html($livre_editeur); ?>
                            </div>
                        <?php endif; ?>
                        
                        <?php if (!empty($livre_annee)) : ?>
                            <div class="tg-crit-item">
                                <span class="tg-crit-item-lbl">Année :</span> <?php echo esc_html($livre_annee); ?>
                            </div>
                        <?php endif; ?>
                        
                        <?php if (!empty($livre_pages)) : ?>
                            <div class="tg-crit-item">
                                <span class="tg-crit-item-lbl">Pages :</span> <?php echo esc_html($livre_pages); ?> p.
                            </div>
                        <?php endif; ?>
                        
                        <?php if (!empty($livre_isbn)) : ?>
                            <div class="tg-crit-item">
                                <span class="tg-crit-item-lbl">ISBN :</span> <?php echo esc_html($livre_isbn); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>
            
            <!-- Corps de l'article proprement dit -->
            <div class="tg-body">
                <?php the_content(); ?>
            </div>
            
            <!-- Clôture Typographique ◆ + Initiales (Section 7.4) -->
            <?php get_template_part('template-parts/components/component-cloture-article'); ?>
            
        </div>
        
        <!-- Étiquettes de bas d'article (Section 8) -->
        <?php get_template_part('template-parts/components/component-etiquettes'); ?>

        <!-- Bloc Verdict (Spécifique Critique - Section 8.1) -->
        <?php 
        $verdict = get_field('verdict');
        if (!empty($verdict)) : 
        ?>
            <div class="tg-crit-verdict">
                <div class="tg-crit-verdict-label">Le Verdict</div>
                <div class="tg-crit-verdict-content tg-body">
                    <?php echo wp_kses_post($verdict); ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- Notes de bas de page (Section 7.8) -->
        <?php get_template_part('template-parts/components/component-notes'); ?>

        <!-- Livres de l'écrivain (Section 7.6.1) -->
        <?php get_template_part('template-parts/components/component-livres-ecrivain'); ?>

        <!-- Barre de Partage (Section 7.9) -->
        <?php get_template_part('template-parts/components/component-partage'); ?>
    </main>
    
    <!-- Barre Latérale Fixée (Sticky Sidebar) -->
    <aside class="tg-single-sidebar">
        <!-- Composant Carte Profil Auteur (Section 7.2) -->
        <?php get_template_part('template-parts/singles/portrait-sidebar'); ?>
        <?php get_template_part('template-parts/components/component-semaine-editoriale'); ?>

    </aside>
</article>

<?php
endwhile; endif;

get_footer();
