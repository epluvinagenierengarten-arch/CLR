<?php
/**
 * Title: Enseignement – image à gauche + texte
 * Slug: lesrenardieres/enseignement-image-gauche
 * Categories: lesrenardieres
 * Description: Photo avec bouton Découvrir, puis titre, étiquette de cycle et texte.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"bloc-media bloc-media--image-gauche","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull bloc-media bloc-media--image-gauche">

<!-- wp:columns {"verticalAlignment":"center","className":"bloc-media__columns"} -->
<div class="wp-block-columns are-vertically-aligned-center bloc-media__columns">

<!-- wp:column {"verticalAlignment":"center","width":"40%","className":"bloc-media__media"} -->
<div class="wp-block-column is-vertically-aligned-center bloc-media__media" style="flex-basis:40%">

<!-- wp:cover {"url":"<?php echo esc_url( content_url( 'uploads/2026/12/recree01-scaled.jpg' ) ); ?>","dimRatio":0,"minHeight":260,"minHeightUnit":"px","contentPosition":"bottom center","className":"bloc-media__visuel"} -->
<div class="wp-block-cover has-custom-content-position is-position-bottom-center bloc-media__visuel" style="min-height:260px"><span aria-hidden="true" class="wp-block-cover__background has-background-dim-0 has-background-dim"></span><img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url( content_url( 'uploads/2026/12/recree01-scaled.jpg' ) ); ?>" data-object-fit="cover"/><div class="wp-block-cover__inner-container">

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"},"className":"bloc-media__buttons"} -->
<div class="wp-block-buttons bloc-media__buttons">
<!-- wp:button {"className":"bloc-media__btn"} -->
<div class="wp-block-button bloc-media__btn"><a class="wp-block-button__link wp-element-button" href="#">Découvrir</a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->

</div></div>
<!-- /wp:cover -->

</div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"60%","className":"bloc-media__contenu"} -->
<div class="wp-block-column is-vertically-aligned-center bloc-media__contenu" style="flex-basis:60%">

<!-- wp:heading {"textAlign":"right","level":3,"className":"bloc-media__title"} -->
<h3 class="wp-block-heading has-text-align-right bloc-media__title">La 5e, la 4e et la 3e</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"right","className":"bloc-media__badge"} -->
<p class="has-text-align-right bloc-media__badge">cycle 4</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"align":"right","className":"bloc-media__texte"} -->
<p class="has-text-align-right bloc-media__texte">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed non risus. Suspendisse lectus tortor, dignissim sit amet, adipiscing nec, ultricies sed, dolor. Cras elementum ultrices diam. Maecenas ligula massa, varius a, semper congue, euismod non, mi.</p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:column -->

</div>
<!-- /wp:columns -->

</section>
<!-- /wp:group -->
