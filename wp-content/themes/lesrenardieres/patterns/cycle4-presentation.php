<?php
/**
 * Title: Cycle 4 – présentation
 * Slug: lesrenardieres/cycle4-presentation
 * Categories: lesrenardieres
 * Description: Titre, texte de présentation, photo à droite et trait de séparation.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"classe-presentation","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull classe-presentation">

<!-- wp:columns {"className":"classe-presentation__columns"} -->
<div class="wp-block-columns classe-presentation__columns">

<!-- wp:column {"className":"classe-presentation__contenu"} -->
<div class="wp-block-column classe-presentation__contenu">

<!-- wp:heading {"className":"classe-presentation__title"} -->
<h2 class="wp-block-heading classe-presentation__title">Présentation des classes de <span class="hero-orange">5e, 4e et 3e</span></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"classe-presentation__texte"} -->
<p class="classe-presentation__texte">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed non risus. Suspendisse lectus tortor, dignissim sit amet, adipiscing nec, ultricies sed, dolor. Cras elementum ultrices diam. Maecenas ligula massa, varius a, semper congue, euismod non, mi. Proin porttitor, orci nec nonummy molestie, enim est eleifend mi, non fermentum diam nisl sit amet erat.</p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:column -->

<!-- wp:column {"className":"classe-presentation__media"} -->
<div class="wp-block-column classe-presentation__media">

<!-- wp:image {"sizeSlug":"large","className":"classe-presentation__visuel"} -->
<figure class="wp-block-image size-large classe-presentation__visuel"><img src="<?php echo esc_url( content_url( 'uploads/2026/12/escaliers-scaled.jpg' ) ); ?>" alt=""/></figure>
<!-- /wp:image -->

</div>
<!-- /wp:column -->

</div>
<!-- /wp:columns -->

<!-- wp:separator {"className":"classe-presentation__trait"} -->
<hr class="wp-block-separator has-alpha-channel-opacity classe-presentation__trait"/>
<!-- /wp:separator -->

</section>
<!-- /wp:group -->
