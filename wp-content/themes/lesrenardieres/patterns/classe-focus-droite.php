<?php
/**
 * Title: Classe – texte + bouton, image à droite
 * Slug: lesrenardieres/classe-focus-droite
 * Categories: lesrenardieres
 * Description: Titre, texte, bouton « En découvrir plus » et photo à droite.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"classe-focus classe-focus--image-droite","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull classe-focus classe-focus--image-droite">

<!-- wp:columns {"className":"classe-focus__columns"} -->
<div class="wp-block-columns classe-focus__columns">

<!-- wp:column {"className":"classe-focus__contenu"} -->
<div class="wp-block-column classe-focus__contenu">

<!-- wp:heading {"className":"classe-focus__title"} -->
<h2 class="wp-block-heading classe-focus__title">L’anglais au quotidien</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"classe-focus__texte"} -->
<p class="classe-focus__texte">L’apprentissage de l’anglais occupe une place importante dans notre programme.<br>À travers des activités variées et des échanges oraux, les élèves développent leur compréhension, leur expression et leur confiance à l’oral.<br>L’objectif est de rendre l’apprentissage vivant, interactif et accessible à tous.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"className":"classe-focus__buttons"} -->
<div class="wp-block-buttons classe-focus__buttons">

<!-- wp:button {"className":"classe-focus__btn"} -->
<div class="wp-block-button classe-focus__btn"><a class="wp-block-button__link wp-element-button" href="#">En découvrir plus</a></div>
<!-- /wp:button -->

</div>
<!-- /wp:buttons -->

</div>
<!-- /wp:column -->

<!-- wp:column {"className":"classe-focus__media"} -->
<div class="wp-block-column classe-focus__media">

<!-- wp:image {"sizeSlug":"large","className":"classe-focus__visuel"} -->
<figure class="wp-block-image size-large classe-focus__visuel"><img src="<?php echo esc_url( content_url( 'uploads/2026/12/section_americaine_classe-scaled.jpg' ) ); ?>" alt=""/></figure>
<!-- /wp:image -->

</div>
<!-- /wp:column -->

</div>
<!-- /wp:columns -->

</section>
<!-- /wp:group -->
