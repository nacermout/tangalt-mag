<?php
/**
 * Template Name: Single — Grand Entretien (Étape 6)
 * Template Post Type: post
 * Gabarit Grand Entretien réintégré dans l'architecture sémantique officielle.
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();

if (have_posts()) : while (have_posts()) : the_post();
    // Données ACF Spécifiques (Groupe Grand Entretien préservé)
    $interviewe_nom    = get_field('interviewe_nom') ?: get_the_title();
    $interviewe_role   = get_field('interviewe_fonction') ?: get_field('interviewe_role') ?: 'Invité';
    $interviewe_photo  = get_field('interviewe_photo');
    $interviewe_caption = get_field('interviewe_caption') ?: ($interviewe_nom . ', ' . get_the_date('Y') . '.');
    $lieu_date         = get_field('lieu_date') ?: get_the_date('F Y');
    $chapo             = get_field('chapo') ?: get_the_excerpt();
    $interviewe_bio    = get_field('interviewe_bio');
    $qr                = get_field('qr'); // Répéteur Q&A
    $exergues          = get_field('exergues'); // Répéteur Exergues

    // Initiales
    $guest_initials = tangalt_get_initials($interviewe_nom);
    $author_name    = get_the_author();
?>

<article <?php post_class('tg-single-wrap tg-entretien-v2'); ?>>
    <main class="tg-single-main" lang="fr">
        
        <!-- Fil d'Ariane (Section 7.1) -->
        <?php get_template_part('template-parts/components/component-breadcrumb'); ?>
        
        <!-- Badge Genre (Section 7.3) -->
        <?php get_template_part('template-parts/components/component-badge-genre'); ?>

        <!-- Zone Surtitre (Section 7.7) -->
        <?php get_template_part('template-parts/components/component-surtitre'); ?>
        
        <!-- Titre & Rôle de l'Invité (Identité Visuelle Grand Entretien) -->
        <h1 class="tg-entretien-iname"><?php echo esc_html($interviewe_nom); ?></h1>
        <p class="tg-entretien-isub"><?php echo esc_html($interviewe_role); ?></p>
        
        <!-- Zone Intro Grid : Portrait / Chapô / Repères -->
        <div class="tg-entretien-igrid">
            <!-- Bloc Gauche : Portrait Cadre -->
            <div>
                <div class="tg-entretien-pframe">
                    <?php if ($interviewe_photo) : ?>
                        <img src="<?php echo esc_url($interviewe_photo['url']); ?>" alt="<?php echo esc_attr($interviewe_nom); ?>" />
                    <?php elseif (has_post_thumbnail()) : ?>
                        <?php the_post_thumbnail('large'); ?>
                    <?php else : ?>
                        <div class="tg-entretien-pph">
                            <div class="tg-entretien-pini"><?php echo esc_html($guest_initials); ?></div>
                        </div>
                    <?php endif; ?>
                </div>
                <p class="tg-entretien-pcap">
                    <?php echo esc_html($interviewe_caption); ?><br>
                    © Tangalt / <?php echo esc_html($author_name); ?>
                </p>
            </div>

            <!-- Bloc Droite : Chapô & Bio Box -->
            <div class="tg-entretien-iright">
                <div class="tg-entretien-chapo">
                    <?php echo wp_kses_post($chapo); ?>
                </div>
                
                <?php if (!empty($interviewe_bio)) : ?>
                    <div class="tg-entretien-bio-box">
                        <div class="tg-entretien-biolbl">Repères</div>
                        <div class="tg-entretien-biotxt">
                            <?php echo wp_kses_post($interviewe_bio); ?>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="tg-entretien-meta-line">
                    <time><?php echo esc_html($lieu_date); ?></time>
                </div>
            </div>
        </div>
        
        <!-- Zone de Contenu Conversationnel -->
        <div class="tg-body-wrap" style="margin-top: 3.5rem;">
            
            <?php if ($qr && is_array($qr)) : ?>
                <?php foreach ($qr as $index => $item) : 
                    $intertitre = !empty($item['intertitre']) ? $item['intertitre'] : '';
                    $question   = !empty($item['question']) ? $item['question'] : '';
                    $reponse    = !empty($item['reponse']) ? $item['reponse'] : '';
                    $ex_data    = ($exergues && isset($exergues[$index])) ? $exergues[$index] : null;
                ?>
                    <?php if (!empty($intertitre)) : ?>
                        <div class="tg-entretien-itiit"><?php echo esc_html($intertitre); ?></div>
                    <?php endif; ?>

                    <div class="tg-entretien-qr-group tg-clearfix">
                        <?php if (!empty($question)) : ?>
                            <div class="tg-entretien-q-row">
                                <span class="tg-entretien-qm">T.</span>
                                <span class="tg-entretien-qt"><?php echo esc_html($question); ?></span>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($reponse)) : ?>
                            <div class="tg-entretien-r-row">
                                <span class="tg-entretien-rm"><?php echo esc_html($guest_initials); ?></span>
                                <div class="tg-entretien-rt tg-body">
                                    <?php if ($ex_data) : 
                                        $ex_pos = ($ex_data['position'] === 'gauche') ? 'tg-pos-left' : 'tg-pos-right';
                                    ?>
                                        <div class="tg-entretien-exergue-card <?php echo esc_attr($ex_pos); ?>">
                                            <p><?php echo esc_html($ex_data['texte']); ?></p>
                                            <cite>— <?php echo esc_html($interviewe_nom); ?></cite>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <?php echo wp_kses_post($reponse); ?>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            <?php else : ?>
                <!-- Fallback Contenu WordPress standard -->
                <div class="tg-body">
                    <?php the_content(); ?>
                </div>
            <?php endif; ?>
            
            <!-- Clôture Typographique ◆ + Initiales (Section 7.4) -->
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
