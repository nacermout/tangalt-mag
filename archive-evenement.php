<?php
/**
 * Tangalt Magazine — archive-evenement.php
 * ----------------------------------------------------
 * Archive de l'agenda culturel.
 */

if (!defined('ABSPATH')) exit;
get_header();
?>

<div style="max-width: 1200px; margin: 0 auto; padding: 4rem 2rem; min-height: 60vh;">
    <header style="margin-bottom: 3.5rem; display: flex; flex-direction: column; gap: 0.8rem;">
        <div style="font-family: 'Fira Sans', sans-serif; font-size: 0.65rem; letter-spacing: 0.15em; text-transform: uppercase; color: var(--flame); font-weight: 600;">
            <?php echo tangalt_icon_geo('losange', 'var(--flame)', 10); ?> Agenda
        </div>
        <h1 style="font-family: 'EB Garamond', serif; font-size: clamp(2.5rem, 5vw, 4rem); font-weight: 800; color: var(--ink); margin: 0;">
            Événements & Rencontres
        </h1>
        <div style="width: 60px; height: 2px; background: var(--flame); margin-top: 1rem;"></div>
    </header>

    <div class="archive-content">
        <?php if (have_posts()) : ?>
            <div class="grid-3">
                <?php while (have_posts()) : the_post(); get_template_part('template-parts/cards/card-article'); endwhile; ?>
            </div>
        <?php else : ?>
            <div style="border: 1px dashed var(--border); padding: 5rem 2rem; text-align: center; background: var(--card);">
                <p style="font-family: 'EB Garamond', serif; font-size: 1.3rem; color: var(--ink-dim); margin: 0;">
                    Aucun événement à venir pour le moment.
                </p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php get_footer(); ?>
