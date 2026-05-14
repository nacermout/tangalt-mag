<?php
/**
 0
 * Template Post Type: post, page
 * ----------------------------------------------------
 * Gabarit V2 "Pixel-Perfect" pour les grands entretiens.
 * Aligné rigoureusement sur tangalt-grand-entretien-v2.html
 * No emoji.
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();

if (have_posts()) : while (have_posts()) : the_post();
    // Données ACF
    $interviewe_nom = get_field('interviewe_nom') ?: get_the_title();
    $interviewe_role = get_field('interviewe_role') ?: 'Invité';
    $interviewe_photo = get_field('interviewe_photo');
    $interviewe_caption = get_field('interviewe_caption') ?: ($interviewe_nom . ', ' . get_the_date('Y') . '.');
    $lieu_date = get_field('lieu_date') ?: get_the_date('F Y');
    $chapo = get_field('chapo') ?: get_the_excerpt();
    $interviewe_bio = get_field('interviewe_bio');
    $qr = get_field('qr'); // Repeater [intertitre, question, reponse]
    $exergues = get_field('exergues'); // Repeater [texte, position]

    // Calcul initiales
    $guest_initials = tangalt_get_initials($interviewe_nom);
    
    // Auteur pour signature
    $author_id = get_the_author_meta('ID');
    $author_name = get_the_author();
    $author_role = get_user_meta($author_id, 'author_role', true) ?: 'Directeur de publication · Tangalt';
    $author_initials = tangalt_get_initials($author_name);
?>

<!-- Wrapper spécifique V2 pour scoped CSS -->
<article id="post-<?php the_ID(); ?>" <?php post_class('entretien-v2'); ?>>
    
    <!-- Barre de progression lecture -->
    <div id="prog"></div>

    <!-- SECTION HERO -->
    <div class="hero">
        <?php get_template_part('template-parts/components/component-badge-genre'); ?>
        <?php get_template_part('template-parts/components/component-surtitre'); ?>
        <h1 class="iname"><?php echo esc_html($interviewe_nom); ?></h1>
        <p class="isub"><?php echo esc_html($interviewe_role); ?></p>

        <div class="igrid">
            <!-- Bloc Gauche : Portrait -->
            <div>
                <div class="pframe">
                    <?php if ($interviewe_photo) : ?>
                        <img src="<?php echo esc_url($interviewe_photo['url']); ?>" alt="<?php echo esc_attr($interviewe_nom); ?>" />
                    <?php elseif (has_post_thumbnail()) : ?>
                        <?php the_post_thumbnail('tangalt-portrait'); ?>
                    <?php else : ?>
                        <div class="pph">
                            <div class="pini"><?php echo esc_html($guest_initials); ?></div>
                            <div style="font-family:'Fira Sans',sans-serif;font-size:.58rem;letter-spacing:.15em;text-transform:uppercase;color:rgba(255,117,24,.25);">Portrait</div>
                        </div>
                    <?php endif; ?>
                </div>
                <p class="pcap">
                    <?php echo esc_html($interviewe_caption); ?><br>
                    © Tangalt / <?php echo esc_html($author_name); ?>
                </p>
            </div>

            <!-- Bloc Droite : Chapô & Bio -->
            <div class="iright">
                <div class="chapo">
                    <?php echo wp_kses_post($chapo); ?>
                </div>
                
                <?php if (!empty($interviewe_bio)) : ?>
                <div class="bio-box">
                    <div class="biolbl">Repères</div>
                    <div class="biotxt">
                        <?php echo wp_kses_post($interviewe_bio); ?>
                    </div>
                </div>
                <?php endif; ?>

                <div class="meta-line">
                    <div>Entretien mené par&nbsp;<span class="by"><?php echo esc_html($author_name); ?></span></div>
                    <time><?php echo esc_html($lieu_date); ?></time>
                </div>
            </div>
        </div>
    </div>

    <!-- CORPS DE L'ENTRETIEN -->
    <div class="body-content">
        
        <?php if ($qr && is_array($qr)) : ?>
            <?php foreach ($qr as $index => $item) : 
                $intertitre = !empty($item['intertitre']) ? $item['intertitre'] : '';
                $question = !empty($item['question']) ? $item['question'] : '';
                $reponse = !empty($item['reponse']) ? $item['reponse'] : '';
                
                // Y-a-t-il un exergue associé à ce bloc ?
                $exergue_data = ($exergues && isset($exergues[$index])) ? $exergues[$index] : null;
            ?>
                <!-- Intertitre Séparateur -->
                <?php if (!empty($intertitre)) : ?>
                    <div class="itiit"><?php echo esc_html($intertitre); ?></div>
                <?php endif; ?>

                <!-- Bloc Question/Réponse -->
                <div class="qr-group clearfix">
                    
                    <?php if (!empty($question)) : ?>
                    <div class="q-row">
                        <span class="qm">T.</span>
                        <span class="qt"><?php echo esc_html($question); ?></span>
                    </div>
                    <?php endif; ?>

                    <?php if (!empty($reponse)) : ?>
                    <div class="r-row">
                        <span class="rm"><?php echo esc_html($guest_initials); ?></span>
                        <div class="rt">
                            <!-- Injection de l'Exergue Flottant au début de la réponse si configuré -->
                            <?php if ($exergue_data) : 
                                $ex_pos = ($exergue_data['position'] === 'gauche') ? 'pos-left' : 'pos-right';
                            ?>
                                <div class="exergue-card <?php echo esc_attr($ex_pos); ?>">
                                    <p><?php echo esc_html($exergue_data['texte']); ?></p>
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
            <!-- Fallback Contenu WordPress Standard -->
            <div class="rt">
                <?php the_content(); ?>
            </div>
        <?php endif; ?>

        <!-- Lexique Inline (Design Update) -->
        <?php get_template_part('template-parts/components/lexique-inline'); ?>

        <!-- Séparateur final -->
        <div class="sep-end"><span>✦</span></div>

        <!-- Footer de signature final compatible V2 -->
        <div class="ft-sign">
            <div class="fti-sign">
                <div class="av-sign">
                    <span><?php echo esc_html(substr($author_initials, 0, 2)); ?></span>
                </div>
                <div>
                    <p class="ftn-sign"><?php echo esc_html($author_name); ?></p>
                    <p class="ftr-sign"><?php echo esc_html($author_role); ?></p>
                </div>
            </div>
            
            <!-- Module PDF Tangalt existant réutilisé -->
            <div class="actions-pdf">
                <?php echo tangalt_pdf_button('simple', 'Sauvegarder en PDF', get_the_ID()); ?>
            </div>
        </div>

    </div>

    <!-- Bouton Scroll to Top -->
    <button id="topb-v2" onclick="window.scrollTo({top:0,behavior:'smooth'})" aria-label="Retour en haut">
        <svg width="15" height="15" fill="none" stroke="white" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="18 15 12 9 6 15"/></svg>
    </button>

</article>

<!-- Script dynamique V2 pour scroll progress et button appearance -->
<script type="text/javascript">
    document.addEventListener('DOMContentLoaded', function() {
        const prog = document.getElementById('prog');
        const topb = document.getElementById('topb-v2');
        
        if (prog || topb) {
            window.addEventListener('scroll', function() {
                const st = document.documentElement.scrollTop;
                const sh = document.documentElement.scrollHeight - document.documentElement.clientHeight;
                
                if (prog) {
                    const scrollPercent = (sh > 0 ? (st / sh) * 100 : 0);
                    prog.style.width = scrollPercent + '%';
                }
                
                if (topb) {
                    if (st > 400) {
                        topb.classList.add('on');
                    } else {
                        topb.classList.remove('on');
                    }
                }
            });
        }
    });
</script>

<?php 
endwhile; endif; 

get_footer();
