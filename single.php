<?php
/**
 * Template: Gabarit Article Fallback (Étape 6)
 * Template Post Type: post
 * Structure premium unifiée, conforme à la spécification complète.
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();

if (have_posts()) : while (have_posts()) : the_post();
    // Chapô & Éléments de l'image mise en avant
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
        
        <!-- Titre Principal -->
        <h1 class="tg-titre-xl"><?php the_title(); ?></h1>
        
        <!-- Métadonnées : Étiquettes -->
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
            <div class="tg-body">
                <?php the_content(); ?>
            </div>
            
            <!-- Clôture Typographique ◆ + Initiales (Section 7.4) -->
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
