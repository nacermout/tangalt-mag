<?php
/**
 * Template Name: Single — Poésie (Étape 6)
 * Template Post Type: post
 * Gabarit immersif pour la poésie bilingue réintégré sémantiquement.
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();

if (have_posts()) : while (have_posts()) : the_post();
    // Données ACF Spécifiques
    $titre_tam       = get_field('titre_tam') ?: '';
    $separateur_tifi = get_field('separateur_tifi'); // Boolean
    $strophes        = get_field('strophes'); // Repeater [vers_tam, vers_fr]
?>

<article <?php post_class('tg-single-wrap'); ?>>
    <main class="tg-single-main" lang="fr">
        
        <!-- Fil d'Ariane -->
        <?php get_template_part('template-parts/components/component-breadcrumb'); ?>
        
        <!-- Badge Genre -->
        <?php get_template_part('template-parts/components/component-badge-genre'); ?>

        <!-- Zone Surtitre -->
        <?php get_template_part('template-parts/components/component-surtitre'); ?>
        
        <!-- Titre Tamazight optionnel -->
        <?php if (!empty($titre_tam)) : ?>
            <h2 class="tg-poesie-tam-title"><?php echo esc_html($titre_tam); ?></h2>
        <?php endif; ?>
        
        <!-- Titre Principal -->
        <h1 class="tg-titre-xl"><?php the_title(); ?></h1>
        
        <!-- Métadonnées -->
        <div class="tg-meta-bar">
            <?php get_template_part('template-parts/components/component-etiquettes'); ?>
        </div>
        
        <!-- Zone de Lecture Immersive -->
        <div class="tg-body-wrap">
            
            <?php if ($strophes && is_array($strophes)) : ?>
                <div class="tg-poesie-verses">
                    <?php 
                    foreach ($strophes as $index => $item) : 
                        $vers_tam = isset($item['vers_tam']) ? $item['vers_tam'] : '';
                        $vers_fr  = isset($item['vers_fr']) ? $item['vers_fr'] : '';
                    ?>
                        <!-- Strophe -->
                        <div class="tg-poesie-strophe">
                            
                            <!-- Vers Tamazight (italique ocre) -->
                            <?php if (!empty($vers_tam)) : ?>
                                <p class="tg-vers-tam"><?php echo esc_html($vers_tam); ?></p>
                            <?php endif; ?>

                            <!-- Vers Français (estompé et indenté) -->
                            <?php if (!empty($vers_fr)) : ?>
                                <p class="tg-vers-fr"><?php echo esc_html($vers_fr); ?></p>
                            <?php endif; ?>
                        </div>

                        <!-- Séparateur Tifinagh optionnel -->
                        <?php if ($separateur_tifi && $index < count($strophes) - 1) : ?>
                            <div class="tg-poesie-tifi-sep">◆ ◆ ◆</div>
                        <?php endif; ?>
                        
                    <?php endforeach; ?>
                </div>
            <?php else : ?>
                <!-- Fallback Contenu WordPress standard -->
                <div class="tg-body" style="white-space: pre-line; text-align: left; padding-left: 10%;">
                    <?php the_content(); ?>
                </div>
            <?php endif; ?>
            
            <!-- Clôture Typographique -->
            <?php get_template_part('template-parts/components/component-cloture-article'); ?>
            
        </div>
        
        <!-- Étiquettes de bas d'article (Section 8) -->
        <?php get_template_part('template-parts/components/component-etiquettes'); ?>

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
