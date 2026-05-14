<?php
/**
 * Template Name: Single — Dossier (Étape 6)
 * Template Post Type: dossier, post
 * Gabarit sémantique premium pour les dossiers thématiques regroupant plusieurs articles.
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();

if (have_posts()) : while (have_posts()) : the_post();
    $articles_associes = get_field('dossier_articles') ?: get_field('articles_associes'); // Relationnel ACF Groupe 6 (Dossier, Section 6.4)
    $chapo             = get_field('chapo');
?>

<article <?php post_class('tg-single-wrap'); ?>>
    <main class="tg-single-main" lang="fr">
        
        <!-- Fil d'Ariane -->
        <?php get_template_part('template-parts/components/component-breadcrumb'); ?>
        
        <!-- Badge Genre -->
        <?php get_template_part('template-parts/components/component-badge-genre'); ?>

        <!-- Zone Surtitre -->
        <?php get_template_part('template-parts/components/component-surtitre'); ?>
        
        <!-- Titre Principal du Dossier -->
        <h1 class="tg-titre-xl"><?php the_title(); ?></h1>
        
        <!-- Métadonnées -->
        <div class="tg-meta-bar">
            <?php get_template_part('template-parts/components/component-etiquettes'); ?>
        </div>
        
        <!-- Chapô Descriptif / Éditorial -->
        <?php if (!empty($chapo)) : ?>
            <div class="tg-hero-chapo" style="margin-bottom: 3rem; border-left-color: var(--flame);">
                <?php echo wp_kses_post($chapo); ?>
            </div>
        <?php endif; ?>
        
        <!-- Corps de l'article éditorial du dossier -->
        <div class="tg-body-wrap">
            
            <div class="tg-body">
                <?php the_content(); ?>
            </div>
            
            <!-- Sommaire & Grille des Articles du Dossier -->
            <?php if ($articles_associes && is_array($articles_associes)) : ?>
                <div class="tg-dossier-articles-section" style="margin-top: 4.5rem; border-top: 1px solid var(--border-light); padding-top: 3rem;">
                    
                    <h2 class="tg-dossier-section-lbl">Articles du dossier</h2>
                    
                    <div class="tg-dossier-grid">
                        <?php 
                        global $post;
                        foreach ($articles_associes as $post) : setup_postdata($post);
                            // Charge le composant card standardisé
                            get_template_part('template-parts/cards/card-article');
                        endforeach; 
                        wp_reset_postdata(); 
                        ?>
                    </div>
                    
                </div>
            <?php endif; ?>
            
            <!-- Clôture Typographique ◆ + Initiales -->
            <?php get_template_part('template-parts/components/component-cloture-article'); ?>
            
        </div>
        
        <!-- Étiquettes de bas d'article (Section 8) -->
        <?php get_template_part('template-parts/components/component-etiquettes'); ?>

        <!-- Notes de bas de page (Section 7.8 & 8) -->
        <?php get_template_part('template-parts/components/component-notes'); ?>

        <!-- Barre de Partage (Section 7.9 & 8) -->
        <?php get_template_part('template-parts/components/component-partage'); ?>
    </main>
    
    <!-- Barre Latérale Fixée -->
    <aside class="tg-single-sidebar">
        <?php get_template_part('template-parts/singles/portrait-sidebar'); ?>
        <?php get_template_part('template-parts/components/component-semaine-editoriale'); ?>
    </aside>
</article>

<?php
endwhile; endif;

get_footer();
