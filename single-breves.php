<?php
/**
 * Template Name: Single — Brèves (Étape 6)
 * Template Post Type: post
 * Gabarit de lecture pour le flux condensé des brèves, modernisé en format premium.
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();

if (have_posts()) : while (have_posts()) : the_post();
    // Brèves associées (ACF Repeater préservé pour rétro-compatibilité complète)
    $flux_breves = get_field('flux_breves'); 
    
    $chapo    = get_field('chapo');
    $thumb_id = get_post_thumbnail_id();
    $caption  = get_field('thumbnail_caption') ?: wp_get_attachment_caption($thumb_id);
    $credit   = get_field('thumbnail_credit') ?: get_field('tg_img_credit', $thumb_id);
?>

<article <?php post_class('tg-single-wrap'); ?>>
    <main class="tg-single-main" lang="fr">
        
        <!-- Fil d'Ariane -->
        <?php get_template_part('template-parts/components/component-breadcrumb'); ?>
        
        <!-- Badge Genre -->
        <?php get_template_part('template-parts/components/component-badge-genre'); ?>

        <!-- Surtitre -->
        <?php get_template_part('template-parts/components/component-surtitre'); ?>
        
        <!-- Titre Principal -->
        <h1 class="tg-titre-xl"><?php the_title(); ?></h1>
        
        <!-- Métadonnées : Étiquettes -->
        <div class="tg-meta-bar">
            <?php get_template_part('template-parts/components/component-etiquettes'); ?>
        </div>
        
        <!-- Zone Hero Split -->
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
        
        <!-- Zone de contenu rédactionnel Timeline -->
        <div class="tg-body-wrap">
            <div class="tg-breves-timeline">
                <?php if ($flux_breves && is_array($flux_breves)) : ?>
                    <?php foreach ($flux_breves as $item) : 
                        $breve_date = isset($item['date']) ? $item['date'] : get_the_date('j F Y');
                        $breve_titre = isset($item['titre']) ? $item['titre'] : '';
                        $breve_contenu = isset($item['contenu']) ? $item['contenu'] : '';
                    ?>
                        <div class="tg-breve-item">
                            <div class="tg-breve-meta"><?php echo esc_html($breve_date); ?></div>
                            
                            <?php if (!empty($breve_titre)) : ?>
                                <h3 class="tg-breve-title"><?php echo esc_html($breve_titre); ?></h3>
                            <?php endif; ?>
                            
                            <div class="tg-breve-content tg-body">
                                <?php echo wp_kses_post($breve_contenu); ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else : ?>
                    <!-- Fallback si flux simple -->
                    <div class="tg-breve-item">
                        <div class="tg-breve-meta"><?php echo esc_html(get_the_date('j F Y')); ?></div>
                        <div class="tg-breve-content tg-body">
                            <?php the_content(); ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- Clôture Typographique ◆ + Initiales -->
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
