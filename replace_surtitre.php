<?php
$files = array(
    'front-page.php',
    'page-revue.php',
    'single-critique.php',
    'template-parts/cards/card-article.php',
    'single-chronique.php',
    'single-breves.php',
    'single-billet.php',
    'single-reportage.php',
    'single-poesie.php',
    'single-dossier.php',
    'single-livre.php',
    'page-numero.php',
    'assets/css/templates.css',
    'assets/css/base.css'
);

foreach ($files as $f) {
    $path = "/Applications/MAMP/htdocs/tangalt-mag/wp-content/themes/tangalt-mag/$f";
    if (!file_exists($path)) continue;
    
    $content = file_get_contents($path);
    $original = $content;
    
    // target inline styles near 'surtitre' or 'letter-spacing: 0.22em' which are the kickers
    // For specific known values:
    $content = str_replace('font-size:0.6rem; font-weight:600; letter-spacing:0.12em; text-transform:uppercase; color:var(--flame); margin-bottom:0.2rem;"', 'font-size:0.9rem; font-weight:600; letter-spacing:0.12em; text-transform:uppercase; color:var(--flame); margin-bottom:0.3rem;"', $content); // front-page
    
    $content = str_replace('font-size:0.58rem; font-weight:600; letter-spacing:0.12em; text-transform:uppercase; color:var(--flame); margin-bottom:0.1rem;"', 'font-size:0.85rem; font-weight:600; letter-spacing:0.12em; text-transform:uppercase; color:var(--flame); margin-bottom:0.2rem;"', $content); // page-revue
    
    $content = str_replace('font-size: 0.58rem; font-weight: 600; letter-spacing: 0.15em; text-transform: uppercase; color: var(--flame); margin-bottom: -0.5rem;"', 'font-size: 0.85rem; font-weight: 600; letter-spacing: 0.15em; text-transform: uppercase; color: var(--flame); margin-bottom: -0.5rem;"', $content); // card-article
    
    $content = str_replace('font-size:.75rem;letter-spacing:.15em;text-transform:uppercase;color:var(--flame);font-weight:600;margin-bottom:.6rem;"', 'font-size:1.1rem;letter-spacing:.15em;text-transform:uppercase;color:var(--flame);font-weight:600;margin-bottom:.8rem;"', $content); // single-critique
    
    $content = str_replace("font-size: 0.58rem; letter-spacing: 0.22em; text-transform: uppercase; color: var(--flame);", "font-size: 0.85rem; letter-spacing: 0.22em; text-transform: uppercase; color: var(--flame);", $content); // single reportage/billet/etc
    
    $content = str_replace("font-size: 0.58rem; letter-spacing: 0.22em; text-transform: uppercase; color: var(--in-light);", "font-size: 0.85rem; letter-spacing: 0.22em; text-transform: uppercase; color: var(--in-light);", $content); // single livre
    
    // CSS replacements
    $content = preg_replace('/(\.nh-surtitre\s*\{[^}]*font-size:\s*)0\.56rem/s', '${1}0.85rem', $content);
    $content = preg_replace('/(\.dossier-label\s*\{[^}]*font-size:\s*)\.78rem/s', '${1}1.1rem', $content);
    
    if ($content !== $original) {
        file_put_contents($path, $content);
        echo "Updated $f\n";
    }
}
