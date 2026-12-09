<?php
/**
 * Title: Activité – texte + image à droite
 * Slug: lesrenardieres/activite-image-droite
 * Categories: lesrenardieres
 * Description: Titre, texte et photo à droite.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"bloc-media bloc-media--image-droite","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull bloc-media bloc-media--image-droite">

<!-- wp:columns {"verticalAlignment":"center","className":"bloc-media__columns"} -->
<div class="wp-block-columns are-vertically-aligned-center bloc-media__columns">

<!-- wp:column {"verticalAlignment":"center","width":"60%","className":"bloc-media__contenu"} -->
<div class="wp-block-column is-vertically-aligned-center bloc-media__contenu" style="flex-basis:60%">

<!-- wp:heading {"level":3,"className":"bloc-media__title"} -->
<h3 class="wp-block-heading bloc-media__title">Activité</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"bloc-media__texte"} -->
<p class="bloc-media__texte">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed non risus. Suspendisse lectus tortor, dignissim sit amet, adipiscing nec, ultricies sed, dolor. Cras elementum ultrices diam. Maecenas ligula massa, varius a, semper congue, euismod non, mi.</p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"40%","className":"bloc-media__media"} -->
<div class="wp-block-column is-vertically-aligned-center bloc-media__media" style="flex-basis:40%">

<!-- wp:image {"sizeSlug":"large","className":"bloc-media__visuel"} -->
<figure class="wp-block-image size-large bloc-media__visuel"><img src="<?php echo esc_url( content_url( 'uploads/2026/12/panier_basket-scaled.jpg' ) ); ?>" alt=""/></figure>
<!-- /wp:image -->

</div>
<!-- /wp:column -->

</div>
<!-- /wp:columns -->

</section>
<!-- /wp:group -->
