<?php
/**
 * Component: Article Header Master (Definitive V3)
 * ----------------------------------------------------
 * Reconstruit pour l'architecture définitive Tangalt.
 * Ordre strict : Surtitre -> Titre H1 -> Badge Genre (pill sous titre).
 */

if (!defined('ABSPATH')) {
    exit;
}

$chapo = get_field('chapo');
$custom_title = isset($args['custom_title']) ? $args['custom_title'] : get_the_title();
$alignment = isset($args['alignment']) ? $args['alignment'] : 'left';
$hide_chapo = isset($args['hide_chapo']) ? $args['hide_chapo'] : false;

$text_align_style = ($alignment === 'center') ? 'text-align: center; align-items: center;' : 'text-align: left; align-items: flex-start;';
?>

<header class="article-header-master" style="display: flex; flex-direction: column; gap: 0.8rem; margin-bottom: 2.5rem; width: 100%; <?php echo esc_attr($text_align_style); ?>">
    
    <!-- Genre Badge en HAUT -->
    <div style="display: flex; align-items: center; <?php echo esc_attr($alignment === 'center' ? 'justify-content: center;' : ''); ?>">
        <?php get_template_part('template-parts/components/component-badge-genre'); ?>
    </div>

    <!-- Surtitre faisant partie du Titre -->
    <?php get_template_part('template-parts/components/component-surtitre'); ?>

 
    <!-- 2. Titre Principal H1 -->
    <h1 class="article-main-title" style="font-family: 'EB Garamond', serif; font-size: clamp(2.2rem, 4.5vw, 3.8rem); font-weight: 800; line-height: 1.05; color: var(--ink); margin: 0.3rem 0 0.6rem 0;">
        <?php echo $custom_title; ?>
    </h1>
 
    <!-- 3. Étiquettes SOUS le titre -->
    <div style="width: 100%;">
        <?php get_template_part('template-parts/components/component-etiquettes'); ?>
    </div>



    <!-- 4. Chapô optionnel -->
    <?php if ($chapo && !$hide_chapo) : ?>
        <div class="article-chapo" style="font-family: 'EB Garamond', serif; font-size: 1.2rem; font-style: italic; line-height: 1.6; color: var(--ink-dim); margin-top: 1.5rem; max-width: 740px;">
            <?php echo wp_kses_post($chapo); ?>
        </div>
    <?php endif; ?>

</header>
