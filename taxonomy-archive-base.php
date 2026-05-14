<?php
/**
 * Tangalt Magazine — taxonomy-archive-base.php
 * ----------------------------------------------------
 * Rendu des archives de base (ex: /genre/ ou /pays/) 
 * Affiche la liste de tous les termes du vocabulaire concerné.
 */

if (!defined('ABSPATH')) exit;

get_header();

// Récupération de la taxonomie ciblée
$tax_slug = get_query_var('tangalt_tax_base');
$taxonomy_obj = get_taxonomy($tax_slug);

$title = $taxonomy_obj ? $taxonomy_obj->labels->name : 'Collection';
$desc = "Explorez notre répertoire complet par " . strtolower($title) . ".";

// Glyphes de décoration luxury
$glyph = 'ⵣ';
if ($tax_slug === 'genre') $glyph = '✦';
if ($tax_slug === 'pays') $glyph = '🌍';

// Récupérer tous les termes non vides (ou tous pour tests)
$terms = get_terms(array(
    'taxonomy'   => $tax_slug,
    'hide_empty' => false,
));
?>

<style>
    .lux-hero-base {
      background: linear-gradient(135deg, #1C140D 0%, #0E0A07 100%);
      position: relative;
      overflow: hidden;
      color: #FFFFFF;
    }
    
    .lux-hero-base::before {
      content: '';
      position: absolute;
      inset: 0;
      background:
        repeating-linear-gradient(60deg, transparent, transparent 24px, rgba(200,160,82,.02) 24px, rgba(200,160,82,.02) 25px),
        repeating-linear-gradient(-60deg, transparent, transparent 24px, rgba(200,160,82,.02) 24px, rgba(200,160,82,.02) 25px);
    }
    
    .lux-hero-base::after {
      content: '<?php echo esc_attr($glyph); ?>';
      position: absolute;
      right: 5%;
      top: 50%;
      transform: translateY(-50%);
      font-size: 25rem;
      color: rgba(200,160,82,0.03);
      line-height: 1;
      pointer-events: none;
    }

    .lux-inner {
      max-width: 1280px;
      margin: 0 auto;
      padding: 5rem 2rem;
      position: relative;
      z-index: 2;
    }

    .lux-base-badge {
      display: inline-flex;
      align-items: center;
      gap: .6rem;
      font-family: 'Fira Sans', sans-serif;
      font-size: .6rem;
      letter-spacing: .22em;
      text-transform: uppercase;
      color: #D4A017;
      border-bottom: 1px solid rgba(212, 160, 23, 0.3);
      padding-bottom: 0.3rem;
      margin-bottom: 1.5rem;
    }

    .lux-base-titre {
      font-family: 'EB Garamond', serif;
      font-size: clamp(3rem, 8vw, 6rem);
      font-weight: 800;
      letter-spacing: -0.02em;
      line-height: 0.9;
      margin: 0 0 1.5rem;
    }

    .lux-base-titre span {
      display: block;
      color: rgba(255, 255, 255, 0.4);
      font-style: italic;
      font-weight: 400;
      font-size: 0.6em;
    }

    .base-grid-wrap {
      background: #F7F3EF;
      padding: 5rem 2rem;
      min-height: 50vh;
    }

    .term-grid {
      max-width: 1280px;
      margin: 0 auto;
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
      gap: 1px;
      background: #D5C9BC;
      border: 1px solid #D5C9BC;
    }

    .term-card {
      background: #FFFFFF;
      padding: 2.5rem 2rem;
      transition: all 0.25s ease;
      display: flex;
      flex-direction: column;
      text-decoration: none;
    }

    .term-card:hover {
      background: #EFE7DC;
      transform: translateY(-2px);
      box-shadow: 0 10px 30px rgba(0,0,0,0.05);
      z-index: 10;
    }

    .term-count {
      font-family: 'Fira Sans', sans-serif;
      font-size: 0.55rem;
      letter-spacing: 0.12em;
      text-transform: uppercase;
      color: #C8A052;
      margin-bottom: 0.8rem;
    }

    .term-name {
      font-family: 'EB Garamond', serif;
      font-size: 1.8rem;
      font-weight: 700;
      color: #1A1410;
      line-height: 1.2;
      margin-bottom: 1rem;
      transition: color 0.2s;
    }

    .term-card:hover .term-name {
      color: #FF7518; /* Accent orange flame */
    }

    .term-desc {
      font-family: 'EB Garamond', serif;
      font-size: 0.95rem;
      font-style: italic;
      color: #6B5744;
      flex: 1;
      line-height: 1.6;
    }

    .term-cta {
      margin-top: 2rem;
      font-family: 'Fira Sans', sans-serif;
      font-size: 0.6rem;
      text-transform: uppercase;
      letter-spacing: 0.1em;
      color: #A8917E;
      display: flex;
      align-items: center;
      gap: 0.5rem;
      transition: gap 0.2s, color 0.2s;
    }
    
    .term-card:hover .term-cta {
      color: #FF7518;
      gap: 0.8rem;
    }

    /* NATIVE DARK MODE OVERRIDES */
    [data-theme="dark"] .base-grid-wrap {
      background: var(--bg);
    }
    [data-theme="dark"] .term-grid {
      background: var(--border);
      border-color: var(--border);
    }
    [data-theme="dark"] .term-card {
      background: var(--card);
    }
    [data-theme="dark"] .term-card:hover {
      background: var(--surface);
    }
    [data-theme="dark"] .term-name {
      color: var(--ink);
    }
    [data-theme="dark"] .term-desc {
      color: var(--ink-dim);
    }
</style>

<!-- Hero Aggregate -->
<section class="lux-hero-base">
    <div class="lux-inner">
        <div class="lux-base-badge">Répertoire Structurel</div>
        <h1 class="lux-base-titre">
            <?php echo esc_html($title); ?>
            <span>Exploration Globale</span>
        </h1>
        <p style="color: rgba(255,255,255,0.5); font-family: 'EB Garamond', serif; font-style: italic; font-size: 1.2rem; max-width: 600px;">
            <?php echo esc_html($desc); ?>
        </p>
    </div>
</section>

<!-- Main Grid displaying all terms -->
<main class="base-grid-wrap">
    <?php if (!empty($terms) && !is_wp_error($terms)) : ?>
        <div class="term-grid">
            <?php foreach ($terms as $term) : 
                $link = get_term_link($term);
                // Harmoniser les liens pour les 9 genres si l'on veut forcer la racine (optionnel)
                // Pour plus de sécurité on garde le lien standard fourni par WP
                ?>
                <a href="<?php echo esc_url($link); ?>" class="term-card">
                    <div class="term-count"><?php echo $term->count; ?> Articles</div>
                    <h2 class="term-name"><?php echo esc_html($term->name); ?></h2>
                    <p class="term-desc">
                        <?php echo esc_html($term->description ?: 'Parcourez cette collection d\'articles.'); ?>
                    </p>
                    <div class="term-cta">Parcourir →</div>
                </a>
            <?php endforeach; ?>
        </div>
    <?php else : ?>
        <div style="text-align: center; padding: 4rem 0; border: 1px dashed #D5C9BC;">
            <p style="font-family: 'EB Garamond', serif; color: #6B5744; font-style: italic;">Aucune donnée disponible pour cette taxonomie.</p>
        </div>
    <?php endif; ?>
</main>

<?php get_footer(); ?>
