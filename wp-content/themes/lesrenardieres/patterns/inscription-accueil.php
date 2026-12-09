<?php
/**
 * Title: Inscription – image + texte
 * Slug: lesrenardieres/inscription-accueil
 * Categories: lesrenardieres
 * Description: Photo à gauche et texte de présentation à droite.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"inscription-accueil","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull inscription-accueil">

<!-- wp:columns {"className":"inscription-accueil__columns"} -->
<div class="wp-block-columns inscription-accueil__columns">

<!-- wp:column {"className":"inscription-accueil__media"} -->
<div class="wp-block-column inscription-accueil__media">

<!-- wp:image {"sizeSlug":"large","className":"inscription-accueil__visuel"} -->
<figure class="wp-block-image size-large inscription-accueil__visuel"><img src="<?php echo esc_url( content_url( 'uploads/2026/12/hall_personnes.jpg' ) ); ?>" alt=""/></figure>
<!-- /wp:image -->

</div>
<!-- /wp:column -->

<!-- wp:column {"className":"inscription-accueil__contenu"} -->
<div class="wp-block-column inscription-accueil__contenu">

<!-- wp:paragraph {"className":"inscription-accueil__texte"} -->
<p class="inscription-accueil__texte">Notre établissement accueille les élèves dans un environnement propice aux apprentissages et à l’épanouissement personnel.<br>Nous accordons une attention particulière à chaque élève afin de l’accompagner dans sa réussite scolaire et son développement.</p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:column -->

</div>
<!-- /wp:columns -->

</section>
<!-- /wp:group -->
