<?php
/**
 * Title: Présentation (titre, photo, texte)
 * Slug: lesrenardieres/presentation
 * Categories: lesrenardieres
 * Description: Grand titre avec des mots en orange, grande photo et texte centré.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"presentation","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull presentation">

<!-- wp:heading {"className":"presentation__title"} -->
<h2 class="wp-block-heading presentation__title">Un lieu adapté à <span class="hero-orange">toutes</span> et à <span class="hero-orange">tous</span></h2>
<!-- /wp:heading -->

<!-- wp:image {"sizeSlug":"large","className":"presentation__visuel"} -->
<figure class="wp-block-image size-large presentation__visuel"><img src="<?php echo esc_url( content_url( 'uploads/2026/12/hall_personnes.jpg' ) ); ?>" alt=""/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"align":"center","className":"presentation__texte"} -->
<p class="has-text-align-center presentation__texte">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed non risus. Suspendisse lectus tortor, dignissim sit amet, adipiscing nec, ultricies sed, dolor. Cras elementum ultrices diam. Maecenas ligula massa, varius a, semper congue, euismod non, mi. Proin porttitor, orci nec nonummy molestie, enim est eleifend mi, non fermentum diam nisl sit amet erat. Duis semper. Duis arcu massa, scelerisque vitae, consequat in, pretium a, enim. Pellentesque congue.</p>
<!-- /wp:paragraph -->

</section>
<!-- /wp:group -->
