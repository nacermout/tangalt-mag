<?php
/**
 * Tangalt Magazine — 404.php
 * ----------------------------------------------------
 * Page d'erreur 404 conforme au design spécifié dans tangalt-pages-manquantes.html
 */

if (!defined('ABSPATH')) exit;
get_header();
?>

<style>
    .p404-wrap {
      min-height: 80vh;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      text-align: center;
      padding: 4rem 2rem;
      position: relative;
      overflow: hidden;
      background-color: var(--bg);
    }
    
    .p404-glyph {
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      font-family: 'EB Garamond', serif;
      font-size: clamp(15rem, 30vw, 28rem);
      font-weight: 800;
      color: var(--border);
      line-height: 1;
      pointer-events: none;
      z-index: 0;
      letter-spacing: -.05em;
      opacity: 0.3;
    }
    
    .p404-content {
      position: relative;
      z-index: 1;
      max-width: 720px;
    }
    
    .p404-badge {
      font-family: 'Fira Sans', sans-serif;
      font-size: .56rem;
      letter-spacing: .22em;
      text-transform: uppercase;
      color: var(--flame);
      margin-bottom: 1.5rem;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: .6rem;
    }
    .p404-badge::before, .p404-badge::after {
      content: '';
      width: 20px;
      height: 1px;
      background: var(--flame);
    }
    
    .p404-titre {
      font-family: 'EB Garamond', serif;
      font-size: clamp(1.8rem, 4vw, 3.5rem);
      font-weight: 800;
      color: var(--cream);
      line-height: 1.1;
      margin-bottom: 1.5rem;
    }
    
    .p404-proverbe {
      font-family: 'EB Garamond', serif;
      font-size: 1.3rem;
      font-style: italic;
      color: var(--tam-light);
      line-height: 1.65;
      border-left: 2px solid var(--tam-light);
      padding-left: 1.5rem;
      margin: 2rem auto;
      text-align: left;
      max-width: 580px;
    }
    
    .p404-trad {
      font-family: 'EB Garamond', serif;
      font-size: .92rem;
      font-style: italic;
      color: var(--ink-faint);
      padding-left: 1.5rem;
      margin-bottom: 2rem;
      text-align: left;
      max-width: 580px;
      margin-left: auto;
      margin-right: auto;
    }
    
    .p404-desc {
      font-family: 'EB Garamond', serif;
      font-size: 1.05rem;
      font-style: italic;
      line-height: 1.65;
      color: var(--ink-dim);
      margin-bottom: 2.5rem;
    }
    
    .p404-btns {
      display: flex;
      gap: .8rem;
      justify-content: center;
      flex-wrap: wrap;
    }
    
    .p404-btn {
      font-family: 'Fira Sans', sans-serif;
      font-size: .6rem;
      letter-spacing: .14em;
      text-transform: uppercase;
      padding: .75rem 1.6rem;
      cursor: pointer;
      transition: all .15s ease;
      display: inline-flex;
      align-items: center;
      gap: .4rem;
      text-decoration: none;
    }
    
    .p404-btn.primary {
      background: var(--flame);
      color: #fff;
      border: 1px solid var(--flame);
    }
    .p404-btn.primary:hover {
      background: var(--ember);
      border-color: var(--ember);
    }
    
    .p404-btn.secondary {
      background: transparent;
      border: 1px solid var(--border);
      color: var(--ink-dim);
    }
    .p404-btn.secondary:hover {
      border-color: var(--tam-light);
      color: var(--tam-light);
      background: rgba(200, 160, 82, 0.05);
    }
</style>

<div class="p404-wrap">
    <div class="p404-glyph">404</div>
    
    <div class="p404-content">
        <div class="p404-badge"><?php _e('Erreur 404', 'tangalt-mag'); ?></div>
        
        <h1 class="p404-titre">
            <?php _e('Cette page n\'existe pas.', 'tangalt-mag'); ?><br>
            <?php _e('Mais la littérature amazighe, elle, existe.', 'tangalt-mag'); ?>
        </h1>
        
        <div class="p404-proverbe">
            « Tutlayt d igenni, ma teɣli ur tkerrez. »
        </div>
        
        <div class="p404-trad">
            « La langue est comme le ciel — si elle tombe, elle ne laboure pas. »<br>
            <span style="font-size:.78rem;color:var(--ink-faint);">Proverbe kabyle · <span class="tam">taqbaylit</span></span>
        </div>
        
        <div class="p404-desc">
            <?php _e('La page que vous cherchez a peut-être été déplacée, renommée ou n\'a jamais existé. Revenez à l\'accueil ou explorez les archives de la revue.', 'tangalt-mag'); ?>
        </div>
        
        <div class="p404-btns">
            <a href="<?php echo esc_url(home_url('/')); ?>" class="p404-btn primary">
                <?php _e('Retour à l\'accueil', 'tangalt-mag'); ?>
            </a>
            <a href="<?php echo esc_url(home_url('/archives/')); ?>" class="p404-btn secondary">
                <?php _e('Explorer les archives', 'tangalt-mag'); ?>
            </a>
            <form role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>" style="display:inline-block;">
                <input type="hidden" name="s" value="">
                <button type="submit" class="p404-btn secondary" style="background:none;border:1px solid var(--border);">
                    <?php _e('Chercher un article', 'tangalt-mag'); ?>
                </button>
            </form>
        </div>
    </div>
</div>

<?php get_footer(); ?>
