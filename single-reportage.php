<?php
/**
 * Template Name: Single — Reportage (Étape 6)
 * Template Post Type: post
 * Gabarit immersif pour les reportages de terrain, standardisé en format premium.
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();

if (have_posts()) : while (have_posts()) : the_post();
    // Données de géolocalisation et repères de terrain
    $rep_ville       = get_field('rep_ville') ?: '';
    $rep_pays        = get_field('rep_pays') ?: '';
    $reperes_terrain = get_field('reperes_terrain'); // Repeater [titre, valeur]
    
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

        <!-- Zone Surtitre (Section 7.7) -->
        <?php get_template_part('template-parts/components/component-surtitre'); ?>
        
        <!-- Titre Principal -->
        <h1 class="tg-titre-xl"><?php the_title(); ?></h1>
        
        <!-- Dateline géolocalisée premium -->
        <?php if (!empty($rep_ville) || !empty($rep_pays)) : ?>
            <div class="tg-rep-dateline">
                <svg class="tg-rep-pin" viewBox="0 0 24 24">
                    <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/>
                </svg>
                <span><?php echo esc_html(trim($rep_ville . ', ' . $rep_pays, ', ')); ?></span>
                <span style="opacity: 0.3;">&middot;</span>
                <span class="tg-rep-date"><?php echo esc_html(get_the_date('j F Y')); ?></span>
            </div>
        <?php endif; ?>
        
        <!-- Métadonnées : Étiquettes -->
        <div class="tg-meta-bar">
            <?php get_template_part('template-parts/components/component-etiquettes'); ?>
        </div>
        
        <!-- Bannière large panoramique 16/7 avec légende -->
        <?php if (has_post_thumbnail()) : ?>
            <figure class="tg-hero-fig" style="margin-bottom: 3.5rem;">
                <div class="tg-rep-banner">
                    <?php the_post_thumbnail('large'); ?>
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
        
        <!-- Zone de contenu rédactionnel -->
        <div class="tg-body-wrap">
            
            <!-- Encadré "Repères terrain" flottant (Similaire à la Fiche Critique) -->
            <?php if ($reperes_terrain && is_array($reperes_terrain)) : ?>
                <div class="tg-rep-box">
                    <div class="tg-rep-box-lbl">Repères terrain</div>
                    <?php foreach ($reperes_terrain as $rep) : ?>
                        <div class="tg-rep-item">
                            <span class="tg-rep-item-key"><?php echo esc_html($rep['titre']); ?></span>
                            <span class="tg-rep-item-val"><?php echo esc_html($rep['valeur']); ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            
            <!-- Chapô à bordure ocre -->
            <?php if (!empty($chapo)) : ?>
                <div class="tg-hero-chapo" style="margin-bottom: 2.5rem; border-left-color: var(--tam-light);">
                    <?php echo wp_kses_post($chapo); ?>
                </div>
            <?php endif; ?>
            
            <!-- Corps du reportage -->
            <div class="tg-body">
                <?php the_content(); ?>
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
