<?php
/**
 * Tangalt Magazine — archive-year.php
 * Gabarit premium des archives annuelles.
 */

if (!defined('ABSPATH')) exit;
get_header();

$year = get_query_var('year') ?: get_the_date('Y');
?>

<!-- Section HERO Premium -->
<section style="background: linear-gradient(135deg, #1A1208 0%, #0E0A04 100%); padding: 5rem 2rem 4rem; color: #FFF; position: relative; overflow: hidden;">
    <div style="max-width: 1280px; margin: 0 auto; position: relative; z-index: 2;">
        <div style="font-family: 'Fira Sans', sans-serif; font-size: 0.75rem; letter-spacing: 0.2em; text-transform: uppercase; color: #C8A052; margin-bottom: 1rem; display: flex; align-items: center; gap: 0.8rem;">
            <span style="width: 20px; height: 1px; background: #C8A052;"></span> Chronologie
        </div>
        <h1 style="font-family: 'EB Garamond', serif; font-size: clamp(3rem, 6vw, 5.5rem); font-weight: 800; line-height: 1; margin-bottom: 1rem;">
            Archives <span style="color: #C8A052;"><?php echo esc_html($year); ?></span>
        </h1>
        <p style="font-family: 'EB Garamond', serif; font-size: 1.25rem; font-style: italic; color: rgba(255,255,255,0.4); max-width: 600px; line-height: 1.6;">
            Parcourez l'ensemble des publications, réflexions et créations littéraires parues durant l'année <?php echo esc_html($year); ?>.
        </p>
    </div>
    <div style="position: absolute; right: -5%; top: 50%; transform: translateY(-50%); font-size: 25rem; color: rgba(200,160,82,0.03); font-family: 'EB Garamond', serif; pointer-events: none;">
        <?php echo esc_html($year); ?>
    </div>
</section>

<!-- Section Grille Articles -->
<main style="background: #F7F3EF; padding: 5rem 2rem 6rem;">
    <div style="max-width: 1280px; margin: 0 auto;">
        <?php if (have_posts()) : ?>
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 3rem 2rem;">
                <?php while (have_posts()) : the_post(); ?>
                    <?php get_template_part('template-parts/cards/card-article'); ?>
                <?php endwhile; ?>
            </div>
            <nav style="margin-top: 5rem; display: flex; justify-content: center;">
                <?php the_posts_pagination(array('mid_size' => 2, 'prev_text' => '&larr;', 'next_text' => '&rarr;')); ?>
            </nav>
        <?php else : ?>
            <div style="text-align: center; padding: 6rem 2rem; border: 1px dashed #D5C9BC;">
                <p style="font-family: 'EB Garamond', serif; font-size: 1.2rem; font-style: italic; color: #6B5744;">
                    Aucun article n'a été trouvé pour cette période.
                </p>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php get_footer(); ?>
