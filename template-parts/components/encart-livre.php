<?php
/**
 * Template Part — Encart Livre
 * ----------------------------------------------------
 * Affiche une carte bibliographique en fin d'article.
 * Compatible avec 'critique' et 'livre'.
 */

if (!defined('ABSPATH')) {
    exit;
}

// Récupération normalisée des champs (tente les deux conventions de nommage)
$titre = get_field('oeuvre_titre') ?: get_the_title();
$auteur = get_field('oeuvre_auteur') ?: get_field('auteur_livre'); // fallback
if (empty($auteur)) {
    // Sur une fiche livre standard, l'auteur pourrait être la taxonomie ou meta, on récupère le meta si existant sinon string vide
    $auteur = get_field('auteur') ?: '';
}

$editeur = get_field('oeuvre_editeur') ?: get_field('editeur');
$annee = get_field('oeuvre_annee') ?: get_field('annee_parution');
$pages = get_field('oeuvre_pages') ?: get_field('nb_pages');
$langue = get_field('langue_livre') ?: 'Tamazight';
$isbn = get_field('oeuvre_isbn') ?: get_field('isbn');
$couverture = get_field('oeuvre_couverture') ?: get_field('couverture');

// Ne rien afficher si on n'a pas d'informations minimales
if (empty($editeur) && empty($couverture)) {
    return;
}
?>

<div class="encart-livre">
    <!-- Couverture simulée -->
    <div class="el-cover">
        <?php if (!empty($couverture) && isset($couverture['url'])) : ?>
            <img src="<?php echo esc_url($couverture['url']); ?>" alt="Couverture de <?php echo esc_attr($titre); ?>" style="width:100%; height:100%; object-fit:cover;" />
        <?php else : ?>
            <div class="el-cover-title"><?php echo esc_html($titre); ?></div>
        <?php endif; ?>
    </div>
    
    <div class="el-body">
        <div class="el-label">L'ouvrage analysé</div>
        <h4 class="el-titre"><?php echo esc_html($titre); ?></h4>
        <?php if (!empty($auteur)) : ?>
            <div class="el-auteur"><?php echo esc_html($auteur); ?></div>
        <?php endif; ?>
        
        <div class="el-bib">
            <?php if (!empty($editeur)) : ?>
            <div class="el-bib-item">
                <span class="el-bib-label">Éditeur</span>
                <span class="el-bib-val"><?php echo esc_html($editeur); ?></span>
            </div>
            <?php endif; ?>

            <?php if (!empty($annee)) : ?>
            <div class="el-bib-item">
                <span class="el-bib-label">Année</span>
                <span class="el-bib-val"><?php echo esc_html($annee); ?></span>
            </div>
            <?php endif; ?>

            <?php if (!empty($pages)) : ?>
            <div class="el-bib-item">
                <span class="el-bib-label">Pages</span>
                <span class="el-bib-val"><?php echo esc_html($pages); ?> p.</span>
            </div>
            <?php endif; ?>

            <div class="el-bib-item">
                <span class="el-bib-label">Langue</span>
                <span class="el-bib-val lang"><?php echo esc_html($langue); ?></span>
            </div>

            <?php if (!empty($isbn)) : ?>
            <div class="el-bib-item">
                <span class="el-bib-label">ISBN</span>
                <span class="el-bib-val" style="font-size:0.75rem;"><?php echo esc_html($isbn); ?></span>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>
