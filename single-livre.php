<?php
/**
 * Template Name: Single — Livre (Étape 6)
 * Template Post Type: post
 * Gabarit de présentation d'œuvres littéraires standardisé.
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();

if (have_posts()) : while (have_posts()) : the_post();
    // Données bibliographiques ACF (Groupe 2 / Fallback Livre)
    $oeuvre_auteur      = get_field('oeuvre_auteur') ?: 'Auteur inconnu';
    $editeur            = get_field('editeur') ?: 'Non spécifié';
    $annee_parution     = get_field('annee_parution') ?: date('Y');
    $nombre_pages       = get_field('nombre_pages');
    $appreciation       = intval(get_field('appreciation') ?: 4); // 1 à 5
    $appreciation_mot   = get_field('appreciation_mot') ?: 'Recommandé';
    $isbn               = get_field('oeuvre_isbn');
    $oeuvre_couverture  = get_field('oeuvre_couverture');
    $citation_marquante = get_field('citation_marquante');

    $couv_url = '';
    if (!empty($oeuvre_couverture)) {
        $couv_url = is_array($oeuvre_couverture) ? $oeuvre_couverture['url'] : $oeuvre_couverture;
    }
?>

<article <?php post_class('tg-single-wrap'); ?>>
    <main class="tg-single-main" lang="fr">
        
        <!-- Fil d'Ariane -->
        <?php get_template_part('template-parts/components/component-breadcrumb'); ?>
        
        <!-- Badge Genre -->
        <?php get_template_part('template-parts/components/component-badge-genre'); ?>
        
        <!-- En-tête Livre : Simulation 3D + Infos -->
        <div class="tg-livre-hero">
            
            <!-- Simulation de dos de livre 3D premium -->
            <div class="tg-livre-cover-3d">
                <?php if (!empty($couv_url)) : ?>
                    <img src="<?php echo esc_url($couv_url); ?>" alt="<?php echo esc_attr(get_the_title()); ?>">
                <?php elseif (has_post_thumbnail()) : ?>
                    <?php the_post_thumbnail('large'); ?>
                <?php else : ?>
                    <div style="height:100%; background:linear-gradient(135deg, var(--card), var(--surface));"></div>
                <?php endif; ?>
            </div>
            
            <!-- Titres et Détails Techniques -->
            <div class="tg-livre-title-box">
                <?php get_template_part('template-parts/components/component-surtitre'); ?>
                
                <h1 class="tg-titre-xl" style="margin: 0;"><?php the_title(); ?></h1>
                
                <span class="tg-livre-author">de <?php echo esc_html($oeuvre_auteur); ?></span>
                
                <div class="tg-livre-tech">
                    <span>Éditeur : <?php echo esc_html($editeur); ?></span>
                    <span>Année : <?php echo esc_html($annee_parution); ?></span>
                    <?php if ($nombre_pages) : ?>
                        <span>Pages : <?php echo esc_html($nombre_pages); ?> p.</span>
                    <?php endif; ?>
                    <?php if ($isbn) : ?>
                        <span>ISBN : <?php echo esc_html($isbn); ?></span>
                    <?php endif; ?>
                </div>
                
                <!-- Appréciation Géométrique -->
                <div class="tg-livre-rating">
                    <span>Appréciation :</span>
                    <div class="tg-rating-dots">
                        <?php for ($i = 1; $i <= 5; $i++) : ?>
                            <span class="<?php echo ($i <= $appreciation) ? 'tg-dot-filled' : 'tg-dot-empty'; ?>">●</span>
                        <?php endfor; ?>
                    </div>
                    <?php if (!empty($appreciation_mot)) : ?>
                        <span style="color: var(--flame); font-weight: 600;"><?php echo esc_html($appreciation_mot); ?></span>
                    <?php endif; ?>
                </div>
            </div>
            
        </div>
        
        <!-- Métadonnées supplémentaires -->
        <div class="tg-meta-bar">
            <?php get_template_part('template-parts/components/component-etiquettes'); ?>
        </div>
        
        <!-- Zone de lecture rédactionnelle -->
        <div class="tg-body-wrap">
            
            <div class="tg-body">
                <?php the_content(); ?>
            </div>
            
            <!-- Citation Marquante Flottante -->
            <?php if (!empty($citation_marquante)) : ?>
                <div class="tg-livre-quote">
                    <p class="tg-livre-quote-txt"><?php echo esc_html($citation_marquante); ?></p>
                    <span class="tg-livre-quote-cite">— Extrait de « <?php the_title(); ?> »</span>
                </div>
            <?php endif; ?>
            
            <!-- Clôture Typographique ◆ + Initiales -->
            <?php get_template_part('template-parts/components/component-cloture-article'); ?>
            
        </div>
        
        <!-- Étiquettes de bas d'article (Section 8) -->
        <?php get_template_part('template-parts/components/component-etiquettes'); ?>

        <!-- Bloc Verdict (Section 8.1) -->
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

        <!-- Livres de l'écrivain (Section 7.6.1) -->
        <?php get_template_part('template-parts/components/component-livres-ecrivain'); ?>

        <!-- Barre de Partage (Section 7.9) -->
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
