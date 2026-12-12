<?php
/**
 * Title: Classe – image à gauche, texte + bouton
 * Slug: lesrenardieres/classe-focus-gauche
 * Categories: lesrenardieres
 * Description: Photo à gauche, puis titre, texte et bouton « En découvrir plus ».
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"classe-focus classe-focus--image-gauche","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull classe-focus classe-focus--image-gauche">

<!-- wp:columns {"className":"classe-focus__columns"} -->
<div class="wp-block-columns classe-focus__columns">

<!-- wp:column {"className":"classe-focus__media"} -->
<div class="wp-block-column classe-focus__media">

<!-- wp:image {"sizeSlug":"large","className":"classe-focus__visuel"} -->
<figure class="wp-block-image size-large classe-focus__visuel"><img src="<?php echo esc_url( content_url( 'uploads/2026/12/salle_techno_01-scaled.jpg' ) ); ?>" alt=""/></figure>
<!-- /wp:image -->

</div>
<!-- /wp:column -->

<!-- wp:column {"className":"classe-focus__contenu"} -->
<div class="wp-block-column classe-focus__contenu">

<!-- wp:heading {"className":"classe-focus__title"} -->
<h2 class="wp-block-heading classe-focus__title">Les sections internationales</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"classe-focus__texte"} -->
<p class="classe-focus__texte">Les sections internationales offrent aux élèves l’opportunité d’approfondir leur maîtrise d’une langue étrangère et de découvrir différentes cultures.<br>Grâce à un enseignement adapté et à une ouverture sur le monde, les élèves développent leurs compétences linguistiques et interculturelles tout au long de leur parcours.</p>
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

</div>
<!-- /wp:columns -->

</section>
<!-- /wp:group -->
