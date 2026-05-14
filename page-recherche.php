<?php
/**
 * Template Name: Tangalt — Recherche avancée
 * ----------------------------------------------------
 * Implémentation HAUTE FIDÉLITÉ du moteur de recherche avancé.
 */

if (!defined('ABSPATH')) exit;
get_header();
?>

<style>
    .search-wrap {
      max-width: 900px;
      margin: 0 auto;
      padding: 5rem 2rem 6rem;
    }
    
    .search-header {
      text-align: center;
      margin-bottom: 3rem;
    }
    .search-badge {
      display: inline-flex;
      align-items: center;
      gap: .6rem;
      font-family: 'Fira Sans', sans-serif;
      font-size: .58rem;
      letter-spacing: .2em;
      text-transform: uppercase;
      color: var(--flame);
      margin-bottom: 1.2rem;
      font-weight: 600;
    }
    .search-badge svg { flex-shrink: 0; }
    
    .search-titre-page {
      font-family: 'EB Garamond', serif;
      font-size: clamp(2.5rem, 5vw, 3.8rem);
      font-weight: 800;
      color: var(--cream);
      margin-bottom: .8rem;
      line-height: .95;
    }
    
    /* SPEC SPECIFIC: RECHERCHE AVANCÉE */
    .search-advanced {
      background: var(--surface);
      border: 1px solid var(--border);
      padding: 2.5rem 3rem;
      margin-bottom: 4rem;
      box-shadow: 0 5px 30px rgba(0,0,0,0.02);
    }
    
    .search-big {
      display: flex;
      gap: 1px;
      background: var(--border);
      border: 1px solid var(--border);
      margin-bottom: 1.5rem;
    }
    .sb-input {
      flex: 1;
      background: #FFFFFF;
      border: none;
      outline: none;
      padding: 1.2rem 1.5rem;
      font-family: 'EB Garamond', serif;
      font-size: 1.25rem;
      color: var(--ink);
    }
    .sb-input::placeholder { color: var(--ink-faint); font-style: italic; }
    
    .sb-btn {
      background: var(--flame);
      color: #fff;
      border: none;
      padding: 0 2.5rem;
      font-family: 'Fira Sans', sans-serif;
      font-size: .65rem;
      letter-spacing: .14em;
      text-transform: uppercase;
      cursor: pointer;
      font-weight: 600;
      transition: background .15s;
    }
    .sb-btn:hover { background: var(--ember); }

    .search-filters {
      display: flex;
      flex-wrap: wrap;
      gap: 1rem;
      justify-content: space-between;
    }
    .sf-group {
      display: flex;
      flex-direction: column;
      gap: .5rem;
      flex: 1;
      min-width: 180px;
    }
    .sf-label {
      font-family: 'Fira Sans', sans-serif;
      font-size: .55rem;
      letter-spacing: .14em;
      text-transform: uppercase;
      color: var(--ink-dim);
      font-weight: 600;
    }
    .sf-select {
      background: #FFFFFF;
      border: 1px solid var(--border);
      padding: .6rem .8rem;
      font-family: 'Fira Sans', sans-serif;
      font-size: .7rem;
      color: var(--cream);
      outline: none;
      cursor: pointer;
      transition: border-color 0.15s;
    }
    .sf-select:focus { border-color: var(--flame); }

    .search-guide {
      text-align: center;
      padding: 4rem 2rem;
      border: 1px dashed var(--border);
      font-family: 'EB Garamond', serif;
      background: #FAFAFA;
    }
    .guide-icon {
      font-size: 2.5rem;
      margin-bottom: 1rem;
      opacity: 0.3;
    }
    .guide-text {
      font-size: 1.15rem;
      font-style: italic;
      color: var(--ink-dim);
      max-width: 500px;
      margin: 0 auto;
      line-height: 1.65;
    }
    
    @media(max-width: 600px) {
      .search-big { flex-direction: column; background: none; border: none; gap: 0.5rem; }
      .sb-input { border: 1px solid var(--border); }
      .sb-btn { padding: 1.2rem; }
      .search-advanced { padding: 1.5rem; }
    }
</style>

<main class="search-wrap">
    
    <header class="search-header">
        <div class="search-badge">
            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            Recherche transversale
        </div>
        <h1 class="search-titre-page">Exploration des archives</h1>
    </header>

    <div class="search-advanced">
        <form role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <div class="search-big">
                <input type="search" placeholder="Rechercher un titre, un auteur, un thème..." name="s" class="sb-input" required />
                <button type="submit" class="sb-btn">Lancer</button>
            </div>
            
            <div class="search-filters">
                <div class="sf-group">
                    <label class="sf-label">Filtre par Genre</label>
                    <select name="genre" class="sf-select">
                        <option value="">Tous les genres</option>
                        <?php
                        $genres = get_terms(array('taxonomy' => 'genre', 'hide_empty' => true));
                        if(!is_wp_error($genres)) {
                            foreach($genres as $g) {
                                echo '<option value="'.esc_attr($g->slug).'">'.esc_html($g->name).'</option>';
                            }
                        }
                        ?>
                    </select>
                </div>
                
                <div class="sf-group">
                    <label class="sf-label">Région / Thème</label>
                    <select name="pays" class="sf-select">
                        <option value="">Toutes zones</option>
                        <option value="kabylie">Kabylie (Algérie)</option>
                        <option value="quebec">Québec</option>
                        <option value="diaspora">Diaspora mondiale</option>
                    </select>
                </div>
                
                <div class="sf-group">
                    <label class="sf-label">Tri chronologique</label>
                    <select name="orderby" class="sf-select">
                        <option value="date">Le plus récent</option>
                        <option value="old">Le plus ancien</option>
                    </select>
                </div>
            </div>
        </form>
    </div>

    <!-- Content / Static guide if empty search -->
    <div class="search-guide">
        <div class="guide-icon">🔍</div>
        <p class="guide-text">Explorez plus de trois ans de publications, essais, chroniques et entretiens. Le moteur indexe les textes intégraux ainsi que les données d'auteurs.</p>
    </div>

</main>

<?php get_footer(); ?>
