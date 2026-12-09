<?php
/**
 * Title: Cadre – texte + image à droite
 * Slug: lesrenardieres/cadre_droite
 * Categories: lesrenardieres
 * Description: Titre, texte et photo à droite (Vie scolaire, Réfectoire…).
 */
?>
<!-- wp:group {"align":"full","className":"cadre cadre--image-droite","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull cadre cadre--image-droite">

<!-- wp:columns {"verticalAlignment":"center","className":"cadre__columns"} -->
<div class="wp-block-columns are-vertically-aligned-center cadre__columns">

<!-- wp:column {"verticalAlignment":"center","width":"60%","className":"cadre__contenu"} -->
<div class="wp-block-column is-vertically-aligned-center cadre__contenu" style="flex-basis:60%">

<!-- wp:heading {"level":3,"className":"cadre__title"} -->
<h3 class="wp-block-heading cadre__title">Vie scolaire</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"cadre__texte"} -->
<p class="cadre__texte">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed non risus. Suspendisse lectus tortor, dignissim sit amet, adipiscing nec, ultricies sed, dolor. Cras elementum ultrices diam. Maecenas ligula massa, varius a, semper congue, euismod non, mi. Proin porttitor, orci nec nonummy molestie, enim est eleifend mi, non fermentum diam nisl sit amet erat. Duis semper. Duis arcu massa, scelerisque vitae, consequat in, pretium a, enim. Pellentesque congue.</p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"40%","className":"cadre__media"} -->
<div class="wp-block-column is-vertically-aligned-center cadre__media" style="flex-basis:40%">

<!-- wp:image {"sizeSlug":"large","className":"cadre__visuel"} -->
<figure class="wp-block-image size-large cadre__visuel"><img src="<?php echo esc_url( content_url( 'uploads/2026/12/hall-scaled.jpg' ) ); ?>" alt=""/></figure>
<!-- /wp:image -->

</div>
<!-- /wp:column -->

</div>
<!-- /wp:columns -->

</div>
<!-- /wp:group -->
