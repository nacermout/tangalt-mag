<?php
/**
 * Template Name: Sommaire de la Revue
 * ----------------------------------------------------
 * Page d'atterrissage principale de la Revue.
 * Affiche les derniers articles classés par genre éditorial.
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>

<style>
/* CSS spécifique au sommaire de la revue (Inspiré du Kit V2) */
.revue-hero {
    background: linear-gradient(135deg, #1A0A04, #0E0804);
    padding: 6rem 2rem;
    text-align: center;
    border-bottom: 1px solid var(--border);
    position: relative;
    overflow: hidden;
}
.revue-hero::before {
    content:'';
    position:absolute;
    inset:0;
    background:repeating-linear-gradient(45deg,transparent,transparent 16px,rgba(245,128,39,.03) 16px,rgba(245,128,39,.03) 17px);
}
.revue-hero-inner {
    position: relative;
    z-index: 2;
    max-width: 800px;
    margin: 0 auto;
}
.revue-badge {
    display: inline-flex;
    align-items: center;
    gap: .6rem;
    font-family: 'Fira Sans', sans-serif;
    font-size: .65rem;
    letter-spacing: .24em;
    text-transform: uppercase;
    color: var(--flame);
    border: 1px solid var(--ember);
    padding: .3rem 1rem;
    margin-bottom: 1.8rem;
}
.revue-title {
    font-family: 'EB Garamond', serif;
    font-size: clamp(3rem, 6vw, 5rem);
    font-weight: 800;
    line-height: 1;
    color: var(--cream);
    margin-bottom: 1.2rem;
}
.revue-desc {
    font-family: 'EB Garamond', serif;
    font-size: 1.25rem;
    font-style: italic;
    color: var(--ink-dim);
    line-height: 1.6;
}

/* Grille des genres */
.revue-body {
    max-width: 1280px;
    margin: 0 auto;
    padding: 4rem 2rem;
}
.genre-section {
    margin-bottom: 5rem;
}
.genre-header {
    display: flex;
    align-items: baseline;
    justify-content: space-between;
    margin-bottom: 2rem;
    padding-bottom: 0.8rem;
    border-bottom: 2px solid var(--ember);
}
.genre-title {
    font-family: 'EB Garamond', serif;
    font-size: 2.2rem;
    font-weight: 800;
    color: var(--ink);
}
.genre-link {
    font-family: 'Fira Sans', sans-serif;
    font-size: 0.65rem;
    letter-spacing: 0.15em;
    text-transform: uppercase;
    color: var(--flame);
    display: flex;
    align-items: center;
    gap: 0.4rem;
    transition: gap 0.2s;
    text-decoration: none;
}
.genre-link:hover {
    gap: 0.6rem;
    color: var(--ember);
}

/* Grille d'articles (style Dossier du V2) */
.revue-articles-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
    gap: 1px;
    background: var(--border-light);
    border: 1px solid var(--border-light);
}
.revue-card {
    background: var(--bg);
    padding: 2rem;
    display: flex;
    flex-direction: column;
    transition: background 0.15s;
    cursor: pointer;
}
.revue-card:hover {
    background: var(--surface);
}
.rc-date {
    font-family: 'Fira Sans', sans-serif;
    font-size: 0.55rem;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    color: var(--ink-faint);
    margin-bottom: 0.8rem;
}
.rc-title {
    font-family: 'EB Garamond', serif;
    font-size: 1.4rem;
    font-weight: 700;
    line-height: 1.2;
    color: var(--ink);
    margin-bottom: 0.6rem;
    transition: color 0.15s;
}
.revue-card:hover .rc-title {
    color: var(--flame);
}
.rc-author {
    font-family: 'Fira Sans', sans-serif;
    font-size: 0.65rem;
    color: var(--ink-dim);
    margin-bottom: 1.2rem;
}
.rc-excerpt {
    font-family: 'EB Garamond', serif;
    font-size: 1rem;
    font-style: italic;
    line-height: 1.6;
    color: var(--ink-dim);
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
    margin-top: auto;
}

/* Mode sombre ajustements auto */
[data-theme="dark"] .revue-card { background: var(--card); }
[data-theme="dark"] .revue-card:hover { background: var(--surface); }
[data-theme="dark"] .genre-title { color: var(--cream); }
[data-theme="dark"] .rc-title { color: var(--cream); }
</style>

<div class="page-revue">
    
    <div class="revue-hero">
        <div class="revue-hero-inner">
            <div class="revue-badge">Sommaire & Éditions</div>
            <h1 class="revue-title">La Revue</h1>
            <p class="revue-desc">Explorez nos publications à travers les genres éditoriaux de Tangalt. Des chroniques aux grands entretiens, la littérature amazighe en mouvement.</p>
        </div>
    </div>

    <div class="revue-body">
        <?php
        // Ordre manuel des genres pour avoir les plus prestigieux en premier
        $ordered_slugs = array(
            'grand-entretien', 
            'dossier', 
            'critique-etude', 
            'livre',
            'poesie', 
            'chronique', 
            'reportage', 
            'billet', 
            'rencontre', 
            'breves'
        );
        
        foreach ($ordered_slugs as $slug) :
            $term = get_term_by('slug', $slug, 'genre');
            
            // Si le terme n'existe pas ou s'il est vide, on saute
            if (!$term || is_wp_error($term) || $term->count === 0) {
                continue;
            }

            // Récupérer les 3 derniers articles de ce genre
            $genre_query = new WP_Query(array(
                'post_type'      => 'post',
                'posts_per_page' => 3,
                'tax_query'      => array(
                    array(
                        'taxonomy' => 'genre',
                        'field'    => 'slug',
                        'terms'    => $slug,
                    ),
                ),
            ));

            if ($genre_query->have_posts()) :
        ?>
            
            <section class="genre-section">
                <header class="genre-header">
                    <h2 class="genre-title"><?php echo esc_html($term->name); ?></h2>
                    <a href="<?php echo esc_url(get_term_link($term)); ?>" class="genre-link">
                        Explorer le genre <span>&rarr;</span>
                    </a>
                </header>
                
                <div class="revue-articles-grid">
                    <?php while ($genre_query->have_posts()) : $genre_query->the_post(); ?>
                        <div class="revue-card" onclick="window.location='<?php the_permalink(); ?>';">
                            <div class="rc-date"><?php echo get_the_date('j F Y'); ?></div>
                            
                            <?php 
                            $revue_surtitre = tangalt_get_surtitre();
                            if (!empty($revue_surtitre)) : 
                            ?>
                                <div class="rc-surtitre" style="font-family:'Fira Sans', sans-serif; font-size:0.85rem; font-weight:600; letter-spacing:0.12em; text-transform:uppercase; color:var(--flame); margin-bottom:0.2rem;">
                                    <?php echo esc_html($revue_surtitre); ?>
                                </div>
                            <?php endif; ?>

                            <h3 class="rc-title"><?php echo esc_html(get_the_title()); ?></h3>
                            <div class="rc-author">Par <?php the_author(); ?></div>
                            <div class="rc-excerpt">
                                <?php 
                                    if(has_excerpt()){
                                        echo wp_trim_words(get_the_excerpt(), 25);
                                    } else {
                                        echo wp_trim_words(wp_strip_all_tags(get_the_content()), 25);
                                    }
                                ?>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            </section>
            
        <?php 
            endif; 
            wp_reset_postdata();
        endforeach; 
        ?>
    </div>
</div>

<?php get_footer(); ?>
